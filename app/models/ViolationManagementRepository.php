<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/functions.php';

/** Quản lý nội dung biên bản VI_PHAM, tách biệt với quyết định và thanh toán tiền phạt. */
final class ViolationManagementRepository
{
    public function findVehicles(): array
    {
        return databaseConnection()->query('SELECT ma_xe, bien_so, loai_xe FROM PHUONG_TIEN ORDER BY bien_so')->fetchAll();
    }

    public function findViolationTypes(): array
    {
        return databaseConnection()->query("SELECT ma_loi, ten_loi FROM LOAI_VI_PHAM WHERE trang_thai='Đang áp dụng' ORDER BY ma_loi")->fetchAll();
    }

    public function save(?string $violationId, array $input): string
    {
        $pdo = databaseConnection();
        if ($violationId !== null && $violationId !== '' && !$this->exists($pdo, $violationId)) {
            throw new RuntimeException('Hồ sơ vi phạm không tồn tại hoặc đã được xóa.');
        }
        $hasProcessing = $violationId !== null && $this->hasProcessing($pdo, $violationId);
        $vehicleId = trim((string)($input['ma_xe'] ?? ''));
        $typeId = trim((string)($input['ma_loi'] ?? ''));
        $time = trim((string)($input['thoi_gian'] ?? ''));
        $location = trim((string)($input['dia_diem'] ?? ''));
        $agency = trim((string)($input['co_quan_phat_hien'] ?? ''));
        $status = trim((string)($input['tinh_trang_xu_ly'] ?? 'Chưa xử lý'));
        $image = trim((string)($input['hinh_anh'] ?? ''));
        $note = trim((string)($input['ghi_chu'] ?? ''));

        if ((!$hasProcessing && ($vehicleId === '' || $typeId === '')) || !$this->validDateTime($time) || $location === '') {
            throw new RuntimeException('Vui lòng chọn xe, loại vi phạm, thời gian và nhập địa điểm hợp lệ.');
        }
        if (mb_strlen($location) > 255 || mb_strlen($agency) > 150 || mb_strlen($image) > 255 || mb_strlen($note) > 10000) {
            throw new RuntimeException('Một số nội dung vượt quá độ dài cho phép.');
        }
        if (!$hasProcessing && !in_array($status, ['Chưa xử lý', 'Đã xử lý', 'Chờ nộp phạt'], true)) {
            throw new RuntimeException('Trạng thái xử lý không hợp lệ.');
        }

        if (!$hasProcessing && (!$this->referenceExists($pdo, 'PHUONG_TIEN', 'ma_xe', $vehicleId)
            || !$this->referenceExists($pdo, 'LOAI_VI_PHAM', 'ma_loi', $typeId))) {
            throw new RuntimeException('Phương tiện hoặc loại vi phạm được chọn không tồn tại/đang ngừng áp dụng.');
        }
        if ($hasProcessing) {
            // Hồ sơ đã lập quyết định: chỉ sửa thông tin biên bản, giữ nguyên xe, lỗi và số tiền đã quyết định.
            $statement = $pdo->prepare(
                'UPDATE VI_PHAM SET thoi_gian=:thoi_gian, dia_diem=:dia_diem,
                 co_quan_phat_hien=:co_quan_phat_hien, hinh_anh=:hinh_anh, ghi_chu=:ghi_chu
                 WHERE ma_vi_pham=:ma_vi_pham AND da_xoa=0'
            );
            $statement->execute([
                ':thoi_gian'=>str_replace('T', ' ', $time), ':dia_diem'=>$location,
                ':co_quan_phat_hien'=>$agency ?: null, ':hinh_anh'=>$image ?: null,
                ':ghi_chu'=>$note ?: null, ':ma_vi_pham'=>$violationId,
            ]);
            return $violationId;
        }

        $params = [':ma_xe'=>$vehicleId, ':ma_loi'=>$typeId, ':thoi_gian'=>str_replace('T', ' ', $time),
            ':dia_diem'=>$location, ':co_quan_phat_hien'=>$agency ?: null, ':tinh_trang_xu_ly'=>$status,
            ':hinh_anh'=>$image ?: null, ':ghi_chu'=>$note ?: null];
        if ($violationId === null || $violationId === '') {
            $violationId = $this->nextId($pdo);
            $params[':ma_vi_pham'] = $violationId;
            $sql = 'INSERT INTO VI_PHAM (ma_vi_pham, ma_xe, ma_loi, thoi_gian, dia_diem, co_quan_phat_hien, tinh_trang_xu_ly, hinh_anh, ghi_chu)
                    VALUES (:ma_vi_pham, :ma_xe, :ma_loi, :thoi_gian, :dia_diem, :co_quan_phat_hien, :tinh_trang_xu_ly, :hinh_anh, :ghi_chu)';
        } else {
            $params[':ma_vi_pham'] = $violationId;
            $sql = 'UPDATE VI_PHAM SET ma_xe=:ma_xe, ma_loi=:ma_loi, thoi_gian=:thoi_gian, dia_diem=:dia_diem,
                    co_quan_phat_hien=:co_quan_phat_hien, tinh_trang_xu_ly=:tinh_trang_xu_ly,
                    hinh_anh=:hinh_anh, ghi_chu=:ghi_chu WHERE ma_vi_pham=:ma_vi_pham AND da_xoa=0';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute($params);
        if ($statement->rowCount() === 0 && !$this->exists($pdo, $violationId)) {
            throw new RuntimeException('Không tìm thấy hồ sơ vi phạm cần cập nhật.');
        }
        return $violationId;
    }

    public function remove(string $violationId): void
    {
        $pdo = databaseConnection();
        // Xóa mềm để hồ sơ biến mất khỏi hệ thống hoạt động nhưng giao dịch/lịch sử vẫn còn lưu.
        $statement = $pdo->prepare('UPDATE VI_PHAM SET da_xoa=1 WHERE ma_vi_pham=:id AND da_xoa=0');
        $statement->execute([':id'=>$violationId]);
        if ($statement->rowCount() === 0) {
            throw new RuntimeException('Không tìm thấy hồ sơ hoặc hồ sơ đã được xóa trước đó.');
        }
    }

    private function validDateTime(string $value): bool
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);
        return $date !== false && $date->format('Y-m-d\TH:i') === $value && $date <= new DateTimeImmutable();
    }

    private function nextId(PDO $pdo): string
    {
        $ids = $pdo->query("SELECT ma_vi_pham FROM VI_PHAM WHERE ma_vi_pham REGEXP '^VP[0-9]+$'")->fetchAll(PDO::FETCH_COLUMN);
        $max = 0;
        foreach ($ids as $id) { $max = max($max, (int)substr((string)$id, 2)); }
        do { $candidate = 'VP' . str_pad((string)++$max, 3, '0', STR_PAD_LEFT); }
        while ($this->exists($pdo, $candidate));
        return $candidate;
    }

    private function hasProcessing(PDO $pdo, string $id): bool
    {
        $statement = $pdo->prepare('SELECT 1 FROM XU_LY_VI_PHAM WHERE ma_vi_pham=:id');
        $statement->execute([':id'=>$id]);
        return (bool)$statement->fetchColumn();
    }

    private function exists(PDO $pdo, string $id): bool
    {
        $statement = $pdo->prepare('SELECT 1 FROM VI_PHAM WHERE ma_vi_pham=:id AND da_xoa=0');
        $statement->execute([':id'=>$id]);
        return (bool)$statement->fetchColumn();
    }

    private function referenceExists(PDO $pdo, string $table, string $column, string $id): bool
    {
        // Tên bảng/cột chỉ nhận các hằng số nội bộ; giá trị do người dùng nhập luôn dùng placeholder.
        $statement = $pdo->prepare("SELECT 1 FROM {$table} WHERE {$column}=:id");
        $statement->execute([':id'=>$id]);
        return (bool)$statement->fetchColumn();
    }
}
