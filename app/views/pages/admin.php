<?php if ((currentAccount()['role'] ?? null) !== 'admin') { http_response_code(403); exit('Forbidden'); } ?>
    <div class="container-fluid dashboard-page">
        <div class="dashboard-shell">
            <aside class="dashboard-sidebar">
                <span class="sidebar-caption">QUẢN TRỊ HỆ THỐNG</span>
                <a class="sidebar-link <?= $activePage === 'admin' ? 'active' : '' ?>" href="<?= escapeHtml($homeUrl) ?>?page=admin">▦ <span>Tổng quan</span></a>
                <a class="sidebar-link <?= $activePage === 'admin_cases' ? 'active' : '' ?>" href="<?= escapeHtml($homeUrl) ?>?page=admin_cases">⚠ <span>Vi phạm & xử lý</span></a>
                <a class="sidebar-link" href="<?= escapeHtml($homeUrl) ?>?page=admin_vehicles">▣ <span>Phương tiện</span></a>
                <a class="sidebar-link" href="<?= escapeHtml($homeUrl) ?>?page=admin_owners">♙ <span>Chủ xe</span></a>
                <a
                    class="sidebar-link <?= $activePage === 'admin_complaints' ? 'active' : '' ?>"
                    href="<?= escapeHtml($homeUrl) ?>?page=admin_complaints">▤ <span>Khiếu nại <b
                    class="sidebar-count">
                    <?= (int)$adminMetrics['complaints'] ?>
                    </b>
                    </span>
                    </a>
                <a class="sidebar-link" href="<?= escapeHtml($homeUrl) ?>">⌕ <span>Tra cứu công khai</span></a>
                <div class="sidebar-help">
                    <strong>Quản lý hồ sơ</strong>
                    <p>Mở danh sách vi phạm hoặc khiếu nại đang chờ.</p>
                    <a href="<?= escapeHtml($homeUrl) ?>?page=admin_cases">Mở danh sách →</a>
                    </div>
            </aside>
            <div class="dashboard-main" id="overview">
        <?php if ($flashMessage): ?><div class="alert alert-<?= escapeHtml($flashMessage['type']) ?>" role="status"><?= escapeHtml($flashMessage['message']) ?></div><?php endif; ?>
        <?php if ($adminError !== ''): ?><div class="alert alert-danger" role="alert"><?= escapeHtml($adminError) ?></div><?php endif; ?>
        <?php if ($activePage === 'admin'): ?>
        <div class="dashboard-heading">
            <div>
            <span class="dashboard-kicker">TRUNG TÂM ĐIỀU HÀNH</span>
            <h2>Tổng quan quản trị</h2>
            <p>Theo dõi vi phạm, thu phạt và các hồ sơ cần xử lý.</p>
            </div>
            </div>
        <section class="metric-grid admin-metrics" aria-label="Thống kê quản trị">
            <article class="metric-card metric-accent-blue">
                <div>
                <span class="metric-label">Vụ vi phạm</span>
                <strong>
                <?= (int)$adminMetrics['violations'] ?>
                </strong>
                </div>
                </article>
            <article class="metric-card metric-accent-green">
                <div>
                <span class="metric-label">Số tiền đã thu</span>
                <strong class="metric-money">
                <?= formatMoney((float)$adminMetrics['collected']) ?>
                </strong>
                </div>
                </article>
            <article class="metric-card metric-accent-amber"><div><span class="metric-label">Chưa nộp</span><strong><?= (int)$adminMetrics['unpaid'] ?></strong></div></article>
            <article class="metric-card metric-accent-red"><div><span class="metric-label">Quá hạn</span><strong><?= (int)$adminMetrics['overdue'] ?></strong></div></article>
            <article class="metric-card metric-accent-gray">
                <div>
                <span class="metric-label">Khiếu nại chờ</span>
                <strong>
                <?= (int)$adminMetrics['complaints'] ?>
                </strong>
                </div>
                </article>
        </section>
        <section class="profile-section admin-table-section">
            <div class="profile-section-heading">
            <div>
            <span class="dashboard-kicker">CẦN THEO DÕI</span>
            <h2>Danh sách chưa nộp / quá hạn</h2>
            </div>
            <span class="records-count">
            <?= count($adminOutstanding) ?> hồ sơ</span>
            </div>
            <?php if (!$adminOutstanding): ?>
                <div class="profile-empty">Không có khoản phạt nào đang chờ thanh toán.</div>
                <?php else: ?>
                <div class="table-responsive">
                <table class="table dashboard-table mb-0">
                <thead>
                <tr>
                <th>Biển số</th>
                <th>Chủ xe</th>
                <th>Lỗi</th>
                <th>Trạng thái</th>
                <th>Hạn nộp</th>
                <th>Quá hạn</th>
                <th>Tổng phải nộp</th>
                </tr>
                </thead>
                <tbody>
<?php foreach ($adminOutstanding as $case): $lateAmount = calculateLateFee((float)$case['so_tien_phat'], $case['han_nop_phat'] ?? null, DAILY_LATE_RATE);
                    $isOverdue = (int)$lateAmount['late_days'] > 0; ?>
                    <tr>
                        <td>
                        <strong class="plate-tag small-plate">
                        <?= escapeHtml(formatPlateForDisplay((string)$case['bien_so'])) ?>
                        </strong>
                        </td>
                        <td>
                        <?= escapeHtml($case['ten_chu_xe'] ?? 'Chưa rõ') ?>
                        </td>
                        <td>
                        <?= escapeHtml($case['ten_loi'] ?? 'Vi phạm giao thông') ?>
                        </td>
                        <td>
                        <span
                            class="status-badge <?=
                                ($case['trang_thai_khieu_nai'] ?? '') === 'Đang khiếu nại'
                                    ? 'status-neutral'
                                    : ($isOverdue ? 'status-rejected' : 'status-pending')
                            ?>">
                        <?= escapeHtml(($case['trang_thai_khieu_nai'] ?? '') === 'Đang khiếu nại' ? 'Đang khiếu nại' : (string)($case['trang_thai_thanh_toan'] ?? 'Chưa nộp')) ?>
                        </span>
                        </td>
                        <td>
                        <?= !empty($case['han_nop_phat']) ? escapeHtml(date('d/m/Y', strtotime((string)$case['han_nop_phat']))) : '—' ?>
                        </td>
                        <td>
                        <?= $isOverdue ? '<strong class="overdue-text">' . (int)$lateAmount['late_days'] . ' ngày</strong>' : '—' ?>
                        </td>
                        <td>
                        <strong>
                        <?= formatMoney((float)$lateAmount['total']) ?>
                        </strong>
                        </td>
                        </tr>
                <?php endforeach; ?>
            </tbody></table></div><?php endif; ?>
        </section>
        <section class="profile-section admin-table-section">
            <div class="profile-section-heading">
            <div>
            <span class="dashboard-kicker">GIAO DỊCH</span>
            <h2>Thanh toán gần đây</h2>
            </div>
            <span class="records-count">
            <?= count($adminPayments) ?> giao dịch</span>
            </div>
            <?php if (!$adminPayments): ?>
                <div class="profile-empty">Chưa có khoản thanh toán được ghi nhận.</div>
                <?php else: ?>
                <div class="table-responsive">
                <table class="table dashboard-table mb-0">
                <thead>
                <tr>
                <th>Mã hồ sơ</th>
                <th>Biển số</th>
                <th>Người nộp</th>
                <th>Phương thức</th>
                <th>Thời gian</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($adminPayments as $payment):
                    $paidAmount = $payment['so_tien_thuc_te'] !== null
                        ? (float)$payment['so_tien_thuc_te']
                        : (float)$payment['so_tien_phat'];
                ?>
                    <tr>
                        <td>
                        <span class="reference-code">
                        <?= escapeHtml($payment['ma_xu_ly']) ?>
                        </span>
                        </td>
                        <td>
                        <strong class="plate-tag small-plate">
                        <?= escapeHtml(formatPlateForDisplay((string)$payment['bien_so'])) ?>
                        </strong>
                        </td>
                        <td>
                        <?= escapeHtml($payment['ten_chu_xe'] ?? '—') ?>
                        </td>
                        <td>
                        <?= escapeHtml($payment['hinh_thuc_thanh_toan'] ?? 'Chưa cập nhật') ?>
                        </td>
                        <td>
                        <?= !empty($payment['thoi_gian_giao_dich'])
                            ? escapeHtml(date('d/m/Y H:i', strtotime((string)$payment['thoi_gian_giao_dich'])))
                            : (!empty($payment['ngay_nop_phat'])
                                ? escapeHtml(date('d/m/Y', strtotime((string)$payment['ngay_nop_phat'])))
                                : '—') ?>
                        </td>
                        <td>
                        <strong>
                        <?= formatMoney($paidAmount) ?>
                        </strong>
                        </td>
                        <td>
                        <span class="status-badge status-done">Đã nộp</span>
                        </td>
                        </tr>
                <?php endforeach; ?>
            </tbody></table></div><?php endif; ?>
        </section>
        <?php else: ?>
        <div class="dashboard-heading">
            <div>
            <span class="dashboard-kicker">QUẢN TRỊ HỆ THỐNG</span>
            <h2>
            <?= $activePage === 'admin_complaints' ? 'Khiếu nại đang chờ' : 'Vi phạm & xử lý' ?>
            </h2>
            <p>
            <?= $activePage === 'admin_complaints' ? 'Xem xét và ra quyết định đối với khiếu nại.' : 'Danh sách hồ sơ vi phạm trong hệ thống.' ?>
            </p>
            </div>
            </div>
        <?php endif; ?>
        <?php if ($activePage !== 'admin'): ?>
        <?php if (!$adminCases && $adminError === ''): ?><div class="empty-state info-card"><h2>Không có hồ sơ phù hợp</h2></div><?php endif; ?>
        <?php $adminListCount = $activePage === 'admin_cases' ? $adminCasesTotal : count($adminCases); ?>
        <section id="cases" class="dashboard-records">
            <div class="records-heading">
            <div>
            <span class="dashboard-kicker">HỒ SƠ HỆ THỐNG</span>
            <h2>
            <?= $adminFilter === 'complaints' ? 'Khiếu nại đang chờ' : 'Vi phạm & xử lý' ?>
            </h2>
            </div>
            <span class="records-count">
            <?= $adminListCount ?> hồ sơ</span>
            </div>
        <section class="info-card mb-3 admin-list-tools">
            <div class="case-heading">
                <div>
                <h2>
                <?= $activePage === 'admin_complaints' ? 'Hồ sơ cần xem xét' : 'Danh sách hồ sơ' ?>
                </h2>
                <p class="mb-0">Số lượng: <?= $adminListCount ?> hồ sơ.</p>
                </div>
                <?php if ($activePage === 'admin_complaints'): ?>
                <a class="btn btn-outline-primary btn-sm" href="<?= escapeHtml($homeUrl) ?>?page=admin_cases">Xem tất cả vi phạm</a>
                <?php else: ?>
                <a class="btn btn-outline-danger btn-sm" href="<?= escapeHtml($homeUrl) ?>?page=admin_complaints">Khiếu nại đang chờ (<?= (int)$adminMetrics['complaints'] ?>)</a>
                <?php endif; ?>
                </div>
        </section>
        <?php if ($activePage === 'admin_cases'): ?>
            <details class="info-card p-3 p-md-4 mb-3">
                <summary class="btn btn-primary">+ Thêm hồ sơ vi phạm</summary>
                <form method="post" action="<?= escapeHtml($homeUrl) ?>?page=admin_cases" class="row g-3 mt-1">
                    <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
                    <input type="hidden" name="action" value="create_violation">
                    <div class="col-12 col-md-6"><label class="form-label" for="new-violation-vehicle">Phương tiện *</label><select class="form-select" id="new-violation-vehicle" name="ma_xe" required><option value="">Chọn phương tiện</option><?php foreach ($violationVehicles as $vehicle): ?><option value="<?= escapeHtml($vehicle['ma_xe']) ?>"><?= escapeHtml($vehicle['bien_so'] . ' · ' . $vehicle['loai_xe']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-12 col-md-6"><label class="form-label" for="new-violation-type">Hành vi vi phạm *</label><select class="form-select" id="new-violation-type" name="ma_loi" required><option value="">Chọn lỗi vi phạm</option><?php foreach ($violationTypesAdmin as $type): ?><option value="<?= escapeHtml($type['ma_loi']) ?>"><?= escapeHtml($type['ma_loi'] . ' · ' . $type['ten_loi']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-12 col-md-6"><label class="form-label" for="new-violation-time">Thời gian *</label><input class="form-control" id="new-violation-time" name="thoi_gian" type="datetime-local" max="<?= date('Y-m-d\TH:i') ?>" required></div>
                    <div class="col-12 col-md-6"><label class="form-label" for="new-violation-location">Địa điểm *</label><input class="form-control" id="new-violation-location" name="dia_diem" maxlength="255" required></div>
                    <div class="col-12 col-md-6"><label class="form-label" for="new-violation-agency">Cơ quan phát hiện</label><input class="form-control" id="new-violation-agency" name="co_quan_phat_hien" maxlength="150"></div>
                    <div class="col-12 col-md-6"><label class="form-label" for="new-violation-status">Tình trạng</label><select class="form-select" id="new-violation-status" name="tinh_trang_xu_ly"><option>Chưa xử lý</option><option>Đã xử lý</option><option>Chờ nộp phạt</option></select></div>
                    <div class="col-12 col-md-6"><label class="form-label" for="new-violation-image">Đường dẫn hình ảnh</label><input class="form-control" id="new-violation-image" name="hinh_anh" maxlength="255" placeholder="uploads/violations/....jpg"></div>
                    <div class="col-12"><label class="form-label" for="new-violation-note">Ghi chú</label><textarea class="form-control" id="new-violation-note" name="ghi_chu" rows="2" maxlength="10000"></textarea></div>
                    <div class="col-12"><button class="btn btn-primary" type="submit">Lưu hồ sơ vi phạm</button></div>
                </form>
            </details>
            <div class="table-responsive admin-table-section">
                <table class="table dashboard-table admin-case-table mb-0">
                <thead>
                <tr>
                <th>Mã</th>
                <th>Biển số</th>
                <th>Lỗi</th>
                <th>Thời gian / địa điểm</th>
                <th>Trạng thái</th>
                <th>Quyết định</th>
                <th>Thao tác</th>
                </tr>
                </thead>
                <tbody>
<?php foreach ($adminCases as $case): $hasFine = !empty($case['ma_xu_ly']);
                    $paid = $hasFine && isPaidStatus($case['trang_thai_thanh_toan'] ?? null, $case['ngay_nop_phat'] ?? null);
                    $complaintStatusForEdit = (string)($case['trang_thai_khieu_nai'] ?? 'Không khiếu nại');
                    $caseKey = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$case['ma_vi_pham']); ?>
                    <tr>
                        <td>
                        <?= escapeHtml($case['ma_vi_pham']) ?>
                        </td>
                        <td>
                        <strong class="plate-tag small-plate">
                        <?= escapeHtml(formatPlateForDisplay((string)$case['bien_so'])) ?>
                        </strong>
                        </td>
                        <td>
                        <?= escapeHtml($case['ten_loi'] ?? 'Vi phạm giao thông') ?>
                        </td>
                        <td>
                        <?= escapeHtml(formatDateTime($case['thoi_gian'])) ?>
                        <small class="table-subline">
                        <?= escapeHtml($case['dia_diem']) ?>
                        </small>
                        </td>
                        <td>
                        <span class="status-badge <?= ($case['tinh_trang_xu_ly'] ?? '') === 'Đã xử lý' ? 'status-done' : 'status-pending' ?>">
                        <?= escapeHtml($case['tinh_trang_xu_ly'] ?? 'Chờ xử lý') ?>
                        </span>
                        <?php if ($complaintStatusForEdit !== '' && $complaintStatusForEdit !== 'Không khiếu nại'): ?>
                        <small class="table-subline">Khiếu nại: <?= escapeHtml($complaintStatusForEdit) ?></small>
                        <?php endif; ?>
                        </td>
                        <td>
                        <?php if ($hasFine): ?>
                        <strong>
                        <?= formatMoney((float)$case['so_tien_phat']) ?>
                        </strong>
                        <small class="table-subline">
                        <?= $paid ? 'Đã nộp' : escapeHtml($case['trang_thai_thanh_toan']) ?>
                        </small>
                        <?php else: ?>
                        <span class="text-muted">Chưa lập</span>
                        <?php endif; ?>
                        </td>
                        <td class="text-nowrap">
                        <div class="d-flex flex-column align-items-start gap-1">
                            <details>
                                <summary class="btn btn-outline-primary btn-sm">Sửa</summary>
                                <form method="post" action="<?= escapeHtml($homeUrl) ?>?page=admin_cases" class="row g-2 mt-2" style="min-width:280px">
                                    <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>"><input type="hidden" name="action" value="update_violation"><input type="hidden" name="ma_vi_pham" value="<?= escapeHtml($case['ma_vi_pham']) ?>">
                                    <?php if ($hasFine): ?>
                                    <div class="col-12"><div class="alert alert-info py-2 mb-1"><strong>Biển số:</strong> <?= escapeHtml(formatPlateForDisplay((string)$case['bien_so'])) ?><br><strong>Lỗi:</strong> <?= escapeHtml($case['ten_loi'] ?? '') ?><br><small>Đã lập quyết định nên các thông tin này và số tiền phạt được giữ nguyên.</small></div></div>
                                    <?php else: ?>
                                    <div class="col-12"><label class="form-label" for="edit-vehicle-<?= $caseKey ?>">Phương tiện</label><select class="form-select" id="edit-vehicle-<?= $caseKey ?>" name="ma_xe" required><?php foreach ($violationVehicles as $vehicle): ?><option value="<?= escapeHtml($vehicle['ma_xe']) ?>" <?= $case['ma_xe'] === $vehicle['ma_xe'] ? 'selected' : '' ?>><?= escapeHtml($vehicle['bien_so'] . ' · ' . $vehicle['loai_xe']) ?></option><?php endforeach; ?></select></div>
                                    <div class="col-12"><label class="form-label" for="edit-type-<?= $caseKey ?>">Loại vi phạm</label><select class="form-select" id="edit-type-<?= $caseKey ?>" name="ma_loi" required><?php foreach ($violationTypesAdmin as $type): ?><option value="<?= escapeHtml($type['ma_loi']) ?>" <?= $case['ma_loi'] === $type['ma_loi'] ? 'selected' : '' ?>><?= escapeHtml($type['ma_loi'] . ' · ' . $type['ten_loi']) ?></option><?php endforeach; ?></select></div>
                                    <?php endif; ?>
                                    <div class="col-12"><label class="form-label" for="edit-time-<?= $caseKey ?>">Thời gian</label><input class="form-control" id="edit-time-<?= $caseKey ?>" name="thoi_gian" type="datetime-local" value="<?= escapeHtml(date('Y-m-d\TH:i', strtotime((string)$case['thoi_gian']))) ?>" required></div>
                                    <div class="col-12"><label class="form-label" for="edit-location-<?= $caseKey ?>">Địa điểm</label><input class="form-control" id="edit-location-<?= $caseKey ?>" name="dia_diem" maxlength="255" value="<?= escapeHtml($case['dia_diem']) ?>" required></div>
                                    <div class="col-12"><label class="form-label" for="edit-agency-<?= $caseKey ?>">Cơ quan phát hiện</label><input class="form-control" id="edit-agency-<?= $caseKey ?>" name="co_quan_phat_hien" maxlength="150" value="<?= escapeHtml($case['co_quan_phat_hien'] ?? '') ?>"></div>
                                    <?php if (!$hasFine): ?>
                                    <div class="col-12"><label class="form-label" for="edit-status-<?= $caseKey ?>">Tình trạng</label><select class="form-select" id="edit-status-<?= $caseKey ?>" name="tinh_trang_xu_ly"><?php foreach (['Chưa xử lý', 'Đã xử lý', 'Chờ nộp phạt'] as $status): ?><option <?= ($case['tinh_trang_xu_ly'] ?? '') === $status ? 'selected' : '' ?>><?= escapeHtml($status) ?></option><?php endforeach; ?></select></div>
                                    <?php endif; ?>
                                    <div class="col-12"><label class="form-label" for="edit-image-<?= $caseKey ?>">Đường dẫn hình ảnh</label><input class="form-control" id="edit-image-<?= $caseKey ?>" name="hinh_anh" maxlength="255" value="<?= escapeHtml($case['hinh_anh'] ?? '') ?>"></div>
                                    <div class="col-12"><label class="form-label" for="edit-note-<?= $caseKey ?>">Ghi chú</label><textarea class="form-control" id="edit-note-<?= $caseKey ?>" name="ghi_chu" rows="2" maxlength="10000"><?= escapeHtml($case['ghi_chu'] ?? '') ?></textarea></div>
                                    <div class="col-12"><button class="btn btn-primary btn-sm" type="submit">Lưu sửa</button></div>
                                </form>
                            </details>
                        <form method="post" action="<?= escapeHtml($homeUrl) ?>?page=admin_cases" class="d-inline" onsubmit="return confirm('Ẩn hồ sơ này khỏi các danh sách đang hoạt động? Lịch sử quyết định và giao dịch vẫn được lưu.');"><input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>"><input type="hidden" name="action" value="delete_violation"><input type="hidden" name="ma_vi_pham" value="<?= escapeHtml($case['ma_vi_pham']) ?>"><button class="btn btn-outline-danger btn-sm" type="submit">Xóa</button></form>
                        </div>
                        </td>
                        </tr>
                <?php endforeach; ?>
            </tbody></table></div>
            <?php if ($adminPageCount > 1): ?><nav class="dashboard-pagination" aria-label="Phân trang danh sách vi phạm"><ul class="pagination pagination-sm mb-0">
                <li class="page-item <?= $adminPage <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= escapeHtml($homeUrl) ?>?page=admin_cases&amp;p=<?= max(1, $adminPage - 1) ?>" aria-label="Trang trước">‹</a>
                    </li>
                <?php for ($pageNumber = 1; $pageNumber <= $adminPageCount; $pageNumber++): ?>
                    <li class="page-item <?= $pageNumber === $adminPage ? 'active' : '' ?>">
                    <a
                        class="page-link"
                        href="<?= escapeHtml($homeUrl) ?>?page=admin_cases&amp;p=<?= $pageNumber ?>" <?= $pageNumber === $adminPage ? 'aria-current="page"' : '' ?>>
                    <?= $pageNumber ?>
                    </a>
                    </li>
                    <?php endfor; ?>
                <li class="page-item <?= $adminPage >= $adminPageCount ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= escapeHtml($homeUrl) ?>?page=admin_cases&amp;p=<?= min($adminPageCount, $adminPage + 1) ?>" aria-label="Trang sau">›</a>
                    </li>
            </ul><small>Trang <?= $adminPage ?> / <?= $adminPageCount ?></small></nav><?php endif; ?>
        <?php else: ?>
        <div class="row g-3">
        <?php foreach ($adminCases as $case):
            $hasFine = !empty($case['ma_xu_ly']);
            $paid = $hasFine && isPaidStatus($case['trang_thai_thanh_toan'] ?? null, $case['ngay_nop_phat'] ?? null);
            $complaintStatus = $case['trang_thai_khieu_nai'] ?? 'Không khiếu nại';
            $cancelled = $complaintStatus === 'Chấp nhận khiếu nại';
            $principal = $hasFine ? (float)$case['so_tien_phat'] : 0.0;
            $amount = $cancelled ? ['late_days' => 0, 'interest' => 0.0, 'total' => 0.0]
                : calculateLateFee($principal, $case['han_nop_phat'] ?? null, DAILY_LATE_RATE, $paid ? ($case['ngay_nop_phat'] ?? null) : null);
        ?>
            <div class="col-12">
                <article class="info-card case-card">
                    <div class="case-heading">
                        <div>
                        <span class="page-kicker">
                        <?= escapeHtml($case['bien_so']) ?> · <?= escapeHtml($case['loai_xe']) ?> · <?= escapeHtml($case['ten_chu_xe'] ?? 'Chưa rõ chủ xe') ?>
                        </span>
                        <h3>
                        <?= escapeHtml($case['ten_loi'] ?? 'Vi phạm giao thông') ?>
                        </h3>
                        </div>
                        <span class="status-badge <?= $complaintStatus === 'Đang khiếu nại' ? 'status-pending' : 'status-neutral' ?>">
                        <?= escapeHtml($complaintStatus) ?>
                        </span>
                        </div>
                    <div class="case-meta">
                        <span>
                        <strong>Mã vi phạm:</strong> <?= escapeHtml($case['ma_vi_pham']) ?>
                        </span>
                        <span>
                        <strong>Mã hồ sơ xử lý:</strong> <?= escapeHtml($case['ma_xu_ly'] ?? 'Chưa lập') ?>
                        </span>
                        <span>
                        <strong>Thời gian:</strong> <?= escapeHtml(formatDateTime($case['thoi_gian'])) ?>
                        </span>
                        <span>
                        <strong>Địa điểm:</strong> <?= escapeHtml($case['dia_diem']) ?>
                        </span>
                        </div>
                    <?php if ($hasFine): ?>
                        <div class="amount-summary">
                            <span>Tiền gốc: <?= formatMoney($principal) ?>
                            </span>
                            <span>Lãi (<?= (int)$amount['late_days'] ?> ngày): <?= formatMoney((float)$amount['interest']) ?>
                            </span>
                            <strong>Tổng: <?= formatMoney((float)$amount['total']) ?>
                            </strong>
                            <span>Thanh toán: <?= escapeHtml($case['trang_thai_thanh_toan']) ?>
                            </span>
                            </div>
                    <?php else: ?><p class="text-muted mt-3">Chưa có hồ sơ xử lý hoặc số tiền phạt.</p><?php endif; ?>
                    <?php if ($case['ly_do_khieu_nai']): ?>
                        <div class="complaint-detail">
                        <strong>Lý do khiếu nại:</strong>
                        <p>
                        <?= nl2br(escapeHtml($case['ly_do_khieu_nai'])) ?>
                        </p>
                        <?php if ($case['duong_dan_minh_chung']): ?>
                        <a href="<?= escapeHtml($homeUrl) ?>?action=download_evidence&amp;case_id=<?= rawurlencode((string)$case['ma_xu_ly']) ?>">Tải minh chứng</a>
                        <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    <?php if ($case['admin_phan_hoi']): ?>
                        <div class="complaint-detail">
                        <strong>Phản hồi:</strong>
                        <p>
                        <?= nl2br(escapeHtml($case['admin_phan_hoi'])) ?>
                        </p>
                        </div>
                        <?php endif; ?>
                    <?php if ($hasFine && $complaintStatus === 'Đang khiếu nại'): ?>
                        <form method="post" action="<?= escapeHtml($homeUrl) ?>?page=admin" class="review-form">
                            <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
                            <input type="hidden" name="action" value="review_complaint">
                            <input type="hidden" name="case_id" value="<?= escapeHtml($case['ma_xu_ly']) ?>">
                            <label class="form-label" for="response-<?= escapeHtml((string)$case['ma_xu_ly']) ?>">Phản hồi (không bắt buộc)</label>
                            <textarea class="form-control mb-2" id="response-<?= escapeHtml((string)$case['ma_xu_ly']) ?>" name="admin_response" rows="2" maxlength="5000">
                            </textarea>
                            <div class="case-actions">
                            <button class="btn btn-success btn-sm" name="decision" value="accept" type="submit">Chấp nhận khiếu nại (hủy phạt)</button>
                            <button class="btn btn-outline-danger btn-sm" name="decision" value="reject" type="submit">Từ chối (giữ phạt)</button>
                            </div>
                            </form>
                    <?php endif; ?>
                </article>
            </div>
        <?php endforeach; ?>
        </div>
        <?php endif; ?>
        </section>
        <?php endif; ?>
            </div>
        </div>
    </div>
