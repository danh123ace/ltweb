<?php
declare(strict_types=1);

/** Mã hóa chuỗi HTML trước khi xuất ra trình duyệt để hạn chế XSS. */
function escapeHtml(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Chuẩn hóa biển số để so khớp, bỏ khoảng trắng, dấu chấm và dấu gạch ngang. */
function normalizePlate(string $plate): string
{
    return strtoupper((string)preg_replace('/[\s.\-]+/u', '', trim($plate)));
}

/** Kiểm tra độ dài và tập ký tự hợp lệ của biển số do người dùng nhập. */
function isValidPlateInput(string $plate): bool
{
    return preg_match('/^[A-Za-z0-9.\-\s]{5,20}$/', trim($plate)) === 1
        && strlen(normalizePlate($plate)) >= 5;
}

/** Định dạng biển số để dễ đọc trên giao diện. */
function formatPlateForDisplay(string $plate): string
{
    $normalized = normalizePlate($plate);
    if (preg_match('/^(\d{2}[A-Z]{1,2}\d?)(\d)(\d{2})(\d{2})$/', $normalized, $matches) === 1) {
        return $matches[1] . '-' . $matches[2] . $matches[3] . '.' . $matches[4];
    }
    return trim($plate);
}

/** Tính lãi đơn 0,05%/ngày trên tiền gốc đến hôm nay hoặc ngày thanh toán. */
function calculateLateFee(
    float $principal,
    ?string $dueDate,
    float $dailyRate = 0.0005,
    ?string $paidDate = null,
    ?DateTimeImmutable $asOfDate = null
): array {
    $principal = max(0, $principal);
    if ($dueDate === null || $dueDate === '') {
        return ['principal' => $principal, 'late_days' => 0, 'interest' => 0.0, 'total' => $principal];
    }

    try {
        $due = new DateTimeImmutable(substr($dueDate, 0, 10));
        $end = $paidDate !== null && $paidDate !== ''
            ? new DateTimeImmutable(substr($paidDate, 0, 10))
            : ($asOfDate ?? new DateTimeImmutable('today'));
    } catch (Throwable $exception) {
        return ['principal' => $principal, 'late_days' => 0, 'interest' => 0.0, 'total' => $principal];
    }

    $lateDays = $end > $due ? (int)$due->diff($end)->days : 0;
    $interest = round($principal * max(0, $dailyRate) * $lateDays, 2);
    return [
        'principal' => $principal,
        'late_days' => $lateDays,
        'interest' => $interest,
        'total' => round($principal + $interest, 2),
    ];
}

/** Định dạng số tiền theo quy ước hiển thị Việt Nam. */
function formatMoney(float $amount): string
{
    return number_format($amount, 0, ',', '.') . ' ₫';
}

/** Xác định hồ sơ đã thanh toán dựa vào trạng thái hoặc ngày nộp phạt. */
function isPaidStatus(?string $status, ?string $paidDate = null): bool
{
    if ($paidDate !== null && $paidDate !== '') {
        return true;
    }
    return in_array(trim((string)$status), ['Đã thanh toán', 'Đã nộp', 'Đã hoàn tất', 'Paid'], true);
}

/** Định dạng ngày giờ lưu trong database để hiển thị trên giao diện. */
function formatDateTime(?string $value): string
{
    if (!$value) {
        return '—';
    }
    $timestamp = strtotime($value);
    return $timestamp ? date('H:i, d/m/Y', $timestamp) : escapeHtml($value);
}

/** Tổng hợp số vụ, khoản đã thu/chưa nộp, quá hạn và khiếu nại cho dashboard. */
function summarizeViolationCases(array $cases): array
{
    $today = new DateTimeImmutable('today');
    $stats = [
        'violations' => count($cases),
        'unresolved' => 0,
        'overdue' => 0,
        'complaints' => 0,
        'paid' => 0,
        'collected' => 0.0,
        'unpaid' => 0,
        'no_processing' => 0,
        'cancelled' => 0,
        'amount_due' => 0.0,
        'monthly' => [],
    ];

    for ($offset = 5; $offset >= 0; $offset--) {
        $month = $today->modify('first day of this month')->modify('-' . $offset . ' months');
        $key = $month->format('Y-m');
        $stats['monthly'][$key] = ['label' => $month->format('m/Y'), 'count' => 0];
    }

    foreach ($cases as $case) {
        $status = trim((string)($case['tinh_trang_xu_ly'] ?? ''));
        $complaintStatus = $case['trang_thai_khieu_nai'] ?? '';
        $cancelled = $complaintStatus === 'Chấp nhận khiếu nại';
        $paid = isPaidStatus($case['trang_thai_thanh_toan'] ?? null, $case['ngay_nop_phat'] ?? null);
        if ($cancelled) {
            $stats['cancelled']++;
        }
        if (empty($case['ma_xu_ly'])) {
            $stats['no_processing']++;
        }
        if ($status !== 'Đã xử lý' && !$cancelled) {
            $stats['unresolved']++;
        }
        if ($complaintStatus === 'Đang khiếu nại') {
            $stats['complaints']++;
        }
        if ($paid) {
            $stats['paid']++;
            $stats['collected'] += isset($case['so_tien_thuc_te']) && $case['so_tien_thuc_te'] !== null
                ? (float)$case['so_tien_thuc_te']
                : (float)($case['so_tien_phat'] ?? 0);
        }

        if (!empty($case['ma_xu_ly']) && !$paid && !$cancelled) {
            $stats['unpaid']++;
            $amount = calculateLateFee((float)$case['so_tien_phat'], $case['han_nop_phat'] ?? null, DAILY_LATE_RATE);
            $stats['amount_due'] += $amount['total'];
            if (!empty($case['han_nop_phat'])) {
                try {
                    if (new DateTimeImmutable(substr((string)$case['han_nop_phat'], 0, 10)) < $today) {
                        $stats['overdue']++;
                    }
                } catch (Throwable $exception) {
                    // Bỏ qua ngày hạn không hợp lệ trong dữ liệu cũ.
                }
            }
        }

        $timestamp = strtotime((string)($case['thoi_gian'] ?? ''));
        if ($timestamp !== false) {
            $monthKey = date('Y-m', $timestamp);
            if (isset($stats['monthly'][$monthKey])) {
                $stats['monthly'][$monthKey]['count']++;
            }
        }
    }

    $stats['violations'] -= $stats['cancelled'];
    $stats['amount_due'] = round($stats['amount_due'], 2);
    $stats['collected'] = round($stats['collected'], 2);
    return $stats;
}

/** Tạo danh sách thông báo User từ trạng thái khiếu nại và thanh toán hiện có. */
function userActivityNotifications(array $cases): array
{
    $notifications = [];
    foreach ($cases as $case) {
        $plate = (string)($case['bien_so'] ?? 'Phương tiện');
        $complaintStatus = (string)($case['trang_thai_khieu_nai'] ?? '');
        if ($complaintStatus === 'Đang khiếu nại' && !empty($case['ngay_khieu_nai'])) {
            $notifications[] = [
                'title' => 'Đã tiếp nhận khiếu nại',
                'body' => 'Khiếu nại cho phương tiện ' . $plate . ' đang chờ Admin xem xét.',
                'date' => (string)$case['ngay_khieu_nai'],
                'kind' => 'Khiếu nại',
                'tone' => 'warning',
            ];
        } elseif (in_array($complaintStatus, ['Chấp nhận khiếu nại', 'Từ chối'], true) && !empty($case['ngay_phan_hoi'])) {
            $decision = $complaintStatus === 'Từ chối' ? 'Từ chối' : 'được chấp nhận';
            $body = 'Khiếu nại cho phương tiện ' . $plate . ' đã được Admin ' . $decision . '.';
            if (!empty($case['admin_phan_hoi'])) {
                $body .= ' Phản hồi: ' . (string)$case['admin_phan_hoi'];
            }
            $notifications[] = [
                'title' => 'Kết quả khiếu nại',
                'body' => $body,
                'date' => (string)$case['ngay_phan_hoi'],
                'kind' => 'Khiếu nại',
                'tone' => $complaintStatus === 'Từ chối' ? 'danger' : 'success',
            ];
        }

        if (isPaidStatus($case['trang_thai_thanh_toan'] ?? null, $case['ngay_nop_phat'] ?? null) && !empty($case['ngay_nop_phat'])) {
            $paidAmount = isset($case['so_tien_thuc_te']) && $case['so_tien_thuc_te'] !== null
                ? (float)$case['so_tien_thuc_te']
                : (float)($case['so_tien_phat'] ?? 0);
            $notifications[] = [
                'title' => 'Thanh toán thành công',
                'body' => 'Đã ghi nhận thanh toán ' . formatMoney($paidAmount) . ' cho phương tiện ' . $plate
                    . (!empty($case['ma_giao_dich']) ? '. Mã tham chiếu: ' . (string)$case['ma_giao_dich'] : '') . '.',
                'date' => (string)($case['thoi_gian_giao_dich'] ?? $case['ngay_nop_phat']),
                'kind' => 'Thanh toán',
                'tone' => 'success',
            ];
        }
    }

    usort($notifications, static fn(array $a, array $b): int => strtotime($b['date']) <=> strtotime($a['date']));
    return $notifications;
}
