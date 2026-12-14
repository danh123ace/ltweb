<?php
if ((currentAccount()['role'] ?? null) !== 'user') {
    http_response_code(403);
    exit('Forbidden');
}
$monthlyMax = max(1, max(array_column($userMetrics['monthly'], 'count')));
?>
    <div class="container-fluid dashboard-page">
        <div class="dashboard-shell">
            <aside class="dashboard-sidebar">
                <span class="sidebar-caption">KHÔNG GIAN CÁ NHÂN</span>
                <a class="sidebar-link <?= $activePage === 'account' ? 'active' : '' ?>" href="<?= escapeHtml($homeUrl) ?>?page=account">▦ <span>Tổng quan</span></a>
                <a
                    class="sidebar-link <?= $activePage === 'user_violations' ? 'active' : '' ?>"
                    href="<?= escapeHtml($homeUrl) ?>?page=user_violations">⚠ <span>Hồ sơ vi phạm</span>
                    </a>
                <a class="sidebar-link" href="<?= escapeHtml($homeUrl) ?>">⌕ <span>Tra cứu công khai</span></a>
                <div class="sidebar-help">
                    <strong>Tra cứu phương tiện</strong>
                    <p>Kiểm tra nhanh trạng thái theo biển số.</p>
                    <a href="<?= escapeHtml($homeUrl) ?>">Mở tra cứu →</a>
                    </div>
            </aside>
            <div class="dashboard-main" id="overview">
        <?php if ($flashMessage): ?><div class="alert alert-<?= escapeHtml($flashMessage['type']) ?>" role="status"><?= escapeHtml($flashMessage['message']) ?></div><?php endif; ?>
        <?php if ($accountError !== ''): ?><div class="alert alert-danger" role="alert"><?= escapeHtml($accountError) ?></div><?php endif; ?>
        <?php if ($activePage === 'account'): ?>
        <div class="dashboard-heading">
            <div>
            <span class="dashboard-kicker">HỒ SƠ CHỦ PHƯƠNG TIỆN</span>
            <h2>Hồ sơ phương tiện</h2>
            <p>Theo dõi xe, quyết định xử phạt và khiếu nại của <?= escapeHtml($account['username']) ?>.</p>
            </div>
            </div>
        <section class="profile-section notification-section">
            <div class="profile-section-heading"><h2>Thông báo <span class="notification-count"><?= count($userNotifications) ?></span></h2></div>
            <?php if (!$userNotifications): ?><div class="profile-empty">Chưa có thông báo mới.</div><?php else: ?>
                <?php foreach (array_slice($userNotifications, 0, 6) as $notification): ?>
                    <article class="user-notification">
                        <span class="notification-mark <?= escapeHtml($notification['tone']) ?>">
                        </span>
                        <div>
                        <strong>
                        <?= escapeHtml($notification['title']) ?>
                        </strong>
                        <p>
                        <?= escapeHtml($notification['body']) ?>
                        </p>
                        <small>
                        <?= escapeHtml(formatDateTime($notification['date'])) ?> · <?= escapeHtml($notification['kind']) ?>
                        </small>
                        </div>
                        </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
        <section class="profile-section"><div class="profile-section-heading"><h2>Phương tiện của tôi</h2><span class="records-count"><?= count($userVehicles) ?> xe</span></div>
            <?php if (!$userVehicles): ?><div class="profile-empty">Tài khoản chưa được liên kết với phương tiện nào.</div><?php else: ?><div class="vehicle-grid">
                <?php foreach ($userVehicles as $vehicle): ?>
                    <article class="vehicle-card">
                    <strong class="plate-tag">
                    <?= escapeHtml(formatPlateForDisplay((string)$vehicle['bien_so'])) ?>
                    </strong>
                    <h3>
                    <?= escapeHtml(trim((string)($vehicle['hang_xe'] ?? '') . ' ' . (string)($vehicle['mau_xe'] ?? '')) ?: 'Phương tiện') ?>
                    </h3>
                    <p>
                    <?= escapeHtml($vehicle['loai_xe']) ?>
                    <?= !empty($vehicle['mau_xe']) ? ' · ' . escapeHtml($vehicle['mau_xe']) : '' ?>
                    </p>
                    </article>
                    <?php endforeach; ?>
            </div><?php endif; ?>
        </section>
        <?php
        $complaintCases = array_values(array_filter(
            $userCases,
            static fn(array $case): bool => !in_array(
                ($case['trang_thai_khieu_nai'] ?? 'Không khiếu nại'),
                ['', 'Không khiếu nại'],
                true
            )
        ));
        ?>
        <section class="profile-section"><div class="profile-section-heading"><h2>Lịch sử khiếu nại</h2><span class="records-count"><?= count($complaintCases) ?> hồ sơ</span></div>
            <?php if (!$complaintCases): ?><div class="profile-empty">Bạn chưa gửi khiếu nại nào.</div><?php else: ?>
                <?php foreach ($complaintCases as $complaint): ?>
                    <article class="complaint-history-card">
                    <div class="complaint-history-heading">
                    <div>
                    <strong class="plate-tag small-plate">
                    <?= escapeHtml(formatPlateForDisplay((string)$complaint['bien_so'])) ?>
                    </strong>
                    <strong>
                    <?= escapeHtml($complaint['ten_loi'] ?? 'Vi phạm giao thông') ?>
                    </strong>
                    </div>
                    <span
                        class="status-badge <?=
                            ($complaint['trang_thai_khieu_nai'] ?? '') === 'Từ chối'
                                ? 'status-rejected'
                                : ((($complaint['trang_thai_khieu_nai'] ?? '') === 'Chấp nhận khiếu nại')
                                    ? 'status-done'
                                    : 'status-pending')
                        ?>">
                    <?= escapeHtml($complaint['trang_thai_khieu_nai']) ?>
                    </span>
                    </div>
                    <?php if (!empty($complaint['ly_do_khieu_nai'])): ?><p><strong>Lý do của bạn:</strong> <?= escapeHtml($complaint['ly_do_khieu_nai']) ?></p><?php endif; ?>
                    <?php if (!empty($complaint['admin_phan_hoi'])): ?>
                        <div class="complaint-response <?= ($complaint['trang_thai_khieu_nai'] ?? '') === 'Từ chối' ? 'rejected' : '' ?>">
                        <strong>Phản hồi của Admin:</strong> <?= escapeHtml($complaint['admin_phan_hoi']) ?>
                        </div>
                        <?php endif; ?>
                </article><?php endforeach; ?>
            <?php endif; ?>
        </section>
        <div class="records-heading profile-history-heading">
            <div>
            <span class="dashboard-kicker">THEO DÕI XỬ LÝ</span>
            <h2>Lịch sử vi phạm</h2>
            </div>
            <a class="panel-link" href="<?= escapeHtml($homeUrl) ?>?page=user_violations">Xem tất cả →</a>
            </div>
        <?php else: ?>
            <div class="dashboard-heading">
                <div>
                <span class="dashboard-kicker">HỒ SƠ CỦA BẠN</span>
                <h2>Lịch sử vi phạm</h2>
                <p>Các vi phạm gắn với phương tiện của bạn.</p>
                </div>
                </div>
        <?php endif; ?>
        <?php if (in_array($activePage, ['account', 'user_violations'], true)): ?>
        <?php $displayCases = $activePage === 'account' ? array_slice($userCases, 0, 5) : $userCases; ?>
        <?php if (!$userCases && $accountError === ''): ?>
            <div class="empty-state info-card"><h2>Chưa có hồ sơ vi phạm</h2><p>Hồ sơ sẽ xuất hiện khi dữ liệu phương tiện của bạn được cập nhật.</p></div>
        <?php else: ?>
            <section id="violations" class="dashboard-records">
                <?php if ($activePage === 'account'): ?>
                <div class="records-count mb-3">
                <?= min(5, count($userCases)) ?> hồ sơ gần đây</div>
                <?php else: ?>
                <div class="records-count mb-3">
                <?= count($userCases) ?> hồ sơ</div>
                <?php endif; ?>
            <div class="row g-3">
            <?php foreach ($displayCases as $case):
                $hasFine = !empty($case['ma_xu_ly']);
                $paid = $hasFine && isPaidStatus($case['trang_thai_thanh_toan'] ?? null, $case['ngay_nop_phat'] ?? null);
                $complaintStatus = $case['trang_thai_khieu_nai'] ?? 'Không khiếu nại';
                $cancelled = $complaintStatus === 'Chấp nhận khiếu nại';
                $principal = $hasFine ? (float)$case['so_tien_phat'] : 0.0;
                $amount = $cancelled ? ['late_days' => 0, 'interest' => 0.0, 'total' => 0.0]
                    : calculateLateFee($principal, $case['han_nop_phat'] ?? null, DAILY_LATE_RATE, $paid ? ($case['ngay_nop_phat'] ?? null) : null);
                if (!$paid && !$cancelled && ($case['trang_thai_chot_nguoi_dung'] ?? '') === 'Chấp nhận nộp phạt' && $case['so_tien_thuc_te'] !== null) {
                    $lockedAmount = (float)$case['so_tien_thuc_te'];
                    $lockedLateFee = calculateLateFee($principal, $case['han_nop_phat'] ?? null, DAILY_LATE_RATE, $case['ngay_chot_nguoi_dung'] ?? null);
                    $amount = ['late_days' => $lockedLateFee['late_days'], 'interest' => max(0, $lockedAmount - $principal), 'total' => $lockedAmount];
                }
                $canAct = $hasFine && !$paid && !$cancelled && $complaintStatus !== 'Đang khiếu nại'
                    && ($case['trang_thai_chot_nguoi_dung'] ?? '') !== 'Chấp nhận nộp phạt';
                $canPay = $hasFine && !$paid && !$cancelled && $complaintStatus !== 'Đang khiếu nại'
                    && ($case['trang_thai_chot_nguoi_dung'] ?? '') === 'Chấp nhận nộp phạt';
                $modalId = 'complaint-' . preg_replace('/[^A-Za-z0-9_-]/', '', (string)($case['ma_xu_ly'] ?? $case['ma_vi_pham']));
            ?>
                <div class="col-12">
                    <article class="info-card case-card">
                        <div class="case-heading">
                            <div>
                            <span class="page-kicker">
                            <?= escapeHtml($case['bien_so']) ?> · <?= escapeHtml($case['loai_xe']) ?>
                            </span>
                            <h3>
                            <?= escapeHtml($case['ten_loi'] ?? 'Vi phạm giao thông') ?>
                            </h3>
                            </div>
                            <span class="status-badge <?= $paid || $cancelled ? 'status-done' : 'status-pending' ?>">
                            <?= escapeHtml($case['trang_thai_thanh_toan'] ?? 'Chưa có hồ sơ xử lý') ?>
                            </span>
                            </div>
                        <div class="case-meta">
                            <span>
                            <strong>Thời gian:</strong> <?= escapeHtml($case['thoi_gian']) ?>
                            </span>
                            <span>
                            <strong>Địa điểm:</strong> <?= escapeHtml($case['dia_diem']) ?>
                            </span>
                            <span>
                            <strong>Tình trạng:</strong> <?= escapeHtml($case['tinh_trang_xu_ly'] ?? 'Chưa cập nhật') ?>
                            </span>
                            </div>
                        <?php if ($hasFine): ?>
                            <div class="amount-summary">
                                <span>Tiền gốc: <?= formatMoney($principal) ?>
                                </span>
                                <span>Lãi chậm nộp (<?= (int)$amount['late_days'] ?> ngày): <?= formatMoney((float)$amount['interest']) ?>
                                </span>
                                <strong>Tổng phải nộp: <?= formatMoney((float)$amount['total']) ?>
                                </strong>
                                </div>
                            <p class="mb-2">Khiếu nại: <span class="status-badge status-neutral"><?= escapeHtml($complaintStatus) ?></span></p>
                            <?php if ($complaintStatus === 'Từ chối' && $case['admin_phan_hoi']): ?>
                                <p class="small text-muted">Phản hồi Admin: <?= escapeHtml($case['admin_phan_hoi']) ?>
                                </p>
                                <?php endif; ?>
                            <?php if ($complaintStatus === 'Đang khiếu nại'): ?><p class="small text-info">Hồ sơ đang chờ Admin xem xét; chưa thể chốt nộp phạt.</p><?php endif; ?>
                            <?php if ($cancelled): ?><p class="text-success fw-semibold">Khiếu nại đã được chấp nhận; khoản phạt đã hủy.</p><?php endif; ?>
                            <?php if ($paid): ?><p class="text-success fw-semibold mb-0">Hồ sơ đã thanh toán.</p><?php elseif ($canPay): ?>
                                <div class="payment-box">
                                    <div><strong>Khoản phạt đã được chốt.</strong><small>Chọn thanh toán online hoặc xác nhận sau khi đã nộp tiền trực tiếp.</small></div>
                                    <form
                                        method="post"
                                        action="<?= escapeHtml($homeUrl) ?>?page=user_violations"
                                        onsubmit="return confirm('Xác nhận phương thức thanh toán đã chọn?');">
                                        <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
                                        <input type="hidden" name="action" value="complete_payment">
                                        <input type="hidden" name="case_id" value="<?= escapeHtml($case['ma_xu_ly']) ?>">
                                        <label class="visually-hidden" for="payment-method-<?= escapeHtml($modalId) ?>">Phương thức thanh toán</label>
                                        <select class="form-select form-select-sm" id="payment-method-<?= escapeHtml($modalId) ?>" name="payment_method" required>
                                            <option value="">Chọn phương thức thanh toán</option>
                                            <option value="Thanh toán online">Thanh toán online</option>
                                            <option value="Thanh toán trực tiếp">Thanh toán trực tiếp</option>
                                        </select>
                                        <button
                                            class="btn btn-success btn-sm"
                                            type="submit">Xác nhận thanh toán <?= formatMoney((float)($case['so_tien_thuc_te'] ?? $amount['total'])) ?>
                                            </button>
                                    </form>
                                </div>
                            <?php elseif ($canAct): ?>
                                <div class="case-actions">
                                    <form
                                        method="post"
                                        action="<?= escapeHtml($homeUrl) ?>?page=account"
                                        onsubmit="return confirm('Xác nhận chấp nhận nộp phạt với số tiền hiện tại?');">
                                        <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
                                            <input type="hidden" name="action" value="accept_fine">
                                            <input type="hidden" name="case_id" value="<?= escapeHtml($case['ma_xu_ly']) ?>">
                                        <button class="btn btn-primary btn-sm" type="submit">Chấp nhận nộp phạt</button>
                                    </form>
                                    <?php if ($complaintStatus === 'Không khiếu nại' || $complaintStatus === 'Từ chối'): ?>
                                        <button
                                            class="btn btn-outline-danger btn-sm"
                                            type="button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#<?= escapeHtml($modalId) ?>">Khiếu nại</button>
                                    <?php endif; ?>
                                </div>
                                <?php if ($complaintStatus === 'Không khiếu nại' || $complaintStatus === 'Từ chối'): ?>
                                    <div class="modal fade" id="<?= escapeHtml($modalId) ?>" tabindex="-1" aria-labelledby="<?= escapeHtml($modalId) ?>-label" aria-hidden="true">
                                        <div class="modal-dialog"><div class="modal-content">
                                            <form method="post" enctype="multipart/form-data" action="<?= escapeHtml($homeUrl) ?>?page=account">
                                                <div class="modal-header">
                                                    <h2 class="modal-title fs-5" id="<?= escapeHtml($modalId) ?>-label">Gửi khiếu nại</h2>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng">
                                                    </button>
                                                    </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
                                                    <input type="hidden" name="action" value="submit_complaint">
                                                    <input type="hidden" name="case_id" value="<?= escapeHtml($case['ma_xu_ly']) ?>">
                                                    <div class="mb-3">
                                                    <label class="form-label" for="reason-<?= escapeHtml($modalId) ?>">Lý do khiếu nại</label>
                                                    <textarea class="form-control" id="reason-<?= escapeHtml($modalId) ?>" name="reason" rows="4" maxlength="20000" required>
                                                    </textarea>
                                                    </div>
                                                    <div>
                                                    <label class="form-label" for="evidence-<?= escapeHtml($modalId) ?>">Minh chứng (JPG, PNG, PDF; tối đa 5 MB)</label>
                                                    <input
                                                        class="form-control"
                                                        id="evidence-<?= escapeHtml($modalId) ?>"
                                                        name="evidence"
                                                        type="file"
                                                        accept="image/jpeg,image/png,application/pdf">
                                                    </div>
                                                    </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                    <button class="btn btn-danger" type="submit">Gửi khiếu nại</button>
                                                    </div>
                                            </form>
                                        </div></div>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="text-muted mb-0">Chưa có quyết định xử phạt hoặc hồ sơ nộp phạt cho vi phạm này.</p>
                        <?php endif; ?>
                    </article>
                </div>
            <?php endforeach; ?>
            </div>
            </section>
        <?php endif; ?>
        <?php endif; ?>
            </div>
        </div>
    </div>
