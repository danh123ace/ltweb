<div class="container content-wrap page-content">
    <div class="dashboard-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <span class="dashboard-kicker">QUẢN TRỊ DANH MỤC</span>
            <h2>Quản lý lỗi và mức phạt</h2>
            <p>Thêm mới, chỉnh sửa hoặc ngừng áp dụng loại vi phạm.</p>
        </div>
        <a class="btn btn-outline-primary" href="<?= escapeHtml($homeUrl) ?>?page=admin">Về tổng quan</a>
    </div>

    <?php if ($flashMessage): ?>
        <div class="alert alert-<?= escapeHtml($flashMessage['type']) ?>" role="status">
            <?= escapeHtml($flashMessage['message']) ?>
        </div>
    <?php endif; ?>
    <?php if ($adminError !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= escapeHtml($adminError) ?></div>
    <?php endif; ?>

    <section class="info-card p-4 mb-4" aria-labelledby="add-type-title">
        <h3 id="add-type-title" class="h5 mb-3">Thêm loại vi phạm</h3>
        <form method="post" action="<?= escapeHtml($homeUrl) ?>?page=admin_types" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
            <input type="hidden" name="action" value="create_violation_type">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="new-ten-loi">Tên lỗi <span class="text-danger">*</span></label>
                <input class="form-control" id="new-ten-loi" name="ten_loi" maxlength="255" required>
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label" for="new-muc-phat-min">Mức phạt thấp nhất</label>
                <input class="form-control" id="new-muc-phat-min" name="muc_phat_min" type="number" min="0" step="1000">
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label" for="new-muc-phat-max">Mức phạt cao nhất</label>
                <input class="form-control" id="new-muc-phat-max" name="muc_phat_max" type="number" min="0" step="1000">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="new-hinh-thuc">Hình thức phạt</label>
                <input class="form-control" id="new-hinh-thuc" name="hinh_thuc_phat" maxlength="100" placeholder="Ví dụ: Phạt tiền, trừ điểm GPLX">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="new-thoi-han">Thời hạn tước GPLX (ngày)</label>
                <input class="form-control" id="new-thoi-han" name="thoi_han_tuoc" type="number" min="0" step="1">
            </div>
            <div class="col-12">
                <label class="form-label" for="new-mo-ta">Mô tả</label>
                <textarea class="form-control" id="new-mo-ta" name="mo_ta" rows="2"></textarea>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Thêm loại vi phạm</button>
            </div>
        </form>
    </section>

    <section aria-labelledby="type-list-title">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 id="type-list-title" class="h5 mb-0">Danh mục hiện có</h3>
            <span class="records-count"><?= count($managedViolationTypes) ?> loại</span>
        </div>

        <?php if (!$managedViolationTypes): ?>
            <div class="empty-state info-card"><p class="mb-0">Chưa có loại vi phạm nào.</p></div>
        <?php else: ?>
            <div class="d-grid gap-3">
                <?php foreach ($managedViolationTypes as $type):
                    $safeTypeId = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$type['ma_loi']);
                    $typeStatus = $type['trang_thai'] ?? 'Đang áp dụng';
                ?>
                    <article class="info-card p-3 p-md-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <span class="plate-tag small-plate"><?= escapeHtml($type['ma_loi']) ?></span>
                                    <span class="status-badge <?= $typeStatus === 'Đang áp dụng' ? 'status-done' : 'status-neutral' ?>">
                                        <?= escapeHtml($typeStatus) ?>
                                    </span>
                                </div>
                                <h4 class="h6 mb-2"><?= escapeHtml($type['ten_loi']) ?></h4>
                                <p class="mb-1">
                                    <strong>Mức phạt:</strong>
                                    <?php if ($type['muc_phat_min'] !== null || $type['muc_phat_max'] !== null): ?>
                                        <?= $type['muc_phat_min'] !== null ? formatMoney((float)$type['muc_phat_min']) : '—' ?>
                                        –
                                        <?= $type['muc_phat_max'] !== null ? formatMoney((float)$type['muc_phat_max']) : '—' ?>
                                    <?php else: ?>
                                        Chưa cập nhật
                                    <?php endif; ?>
                                </p>
                                <p class="text-muted mb-0">
                                    <?= escapeHtml($type['hinh_thuc_phat'] ?? 'Chưa có hình thức phạt') ?>
                                    · Tước GPLX: <?= $type['thoi_han_tuoc'] ? (int)$type['thoi_han_tuoc'] . ' ngày' : 'Không' ?>
                                </p>
                            </div>
                            <form method="post" action="<?= escapeHtml($homeUrl) ?>?page=admin_types"
                                  onsubmit="return confirm('Xóa loại này nếu chưa được sử dụng; nếu đã gắn với vi phạm, hệ thống sẽ ngừng áp dụng. Tiếp tục?');">
                                <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
                                <input type="hidden" name="action" value="delete_violation_type">
                                <input type="hidden" name="ma_loi" value="<?= escapeHtml($type['ma_loi']) ?>">
                                <button class="btn btn-outline-danger btn-sm" type="submit">Xóa / ngừng áp dụng</button>
                            </form>
                        </div>

                        <details class="mt-3">
                            <summary class="btn btn-outline-primary btn-sm">Sửa thông tin</summary>
                            <form method="post" action="<?= escapeHtml($homeUrl) ?>?page=admin_types" class="row g-3 mt-1">
                                <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
                                <input type="hidden" name="action" value="update_violation_type">
                                <input type="hidden" name="ma_loi" value="<?= escapeHtml($type['ma_loi']) ?>">
                                <div class="col-12 col-lg-6">
                                    <label class="form-label" for="name-<?= escapeHtml($safeTypeId) ?>">Tên lỗi</label>
                                    <input class="form-control" id="name-<?= escapeHtml($safeTypeId) ?>" name="ten_loi" maxlength="255" value="<?= escapeHtml($type['ten_loi']) ?>" required>
                                </div>
                                <div class="col-6 col-lg-3">
                                    <label class="form-label" for="min-<?= escapeHtml($safeTypeId) ?>">Mức phạt thấp nhất</label>
                                    <input class="form-control" id="min-<?= escapeHtml($safeTypeId) ?>" name="muc_phat_min" type="number" min="0" step="1000" value="<?= escapeHtml((string)($type['muc_phat_min'] ?? '')) ?>">
                                </div>
                                <div class="col-6 col-lg-3">
                                    <label class="form-label" for="max-<?= escapeHtml($safeTypeId) ?>">Mức phạt cao nhất</label>
                                    <input class="form-control" id="max-<?= escapeHtml($safeTypeId) ?>" name="muc_phat_max" type="number" min="0" step="1000" value="<?= escapeHtml((string)($type['muc_phat_max'] ?? '')) ?>">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label" for="form-<?= escapeHtml($safeTypeId) ?>">Hình thức phạt</label>
                                    <input class="form-control" id="form-<?= escapeHtml($safeTypeId) ?>" name="hinh_thuc_phat" maxlength="100" value="<?= escapeHtml((string)($type['hinh_thuc_phat'] ?? '')) ?>">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label" for="days-<?= escapeHtml($safeTypeId) ?>">Thời hạn tước GPLX (ngày)</label>
                                    <input class="form-control" id="days-<?= escapeHtml($safeTypeId) ?>" name="thoi_han_tuoc" type="number" min="0" step="1" value="<?= escapeHtml((string)($type['thoi_han_tuoc'] ?? '')) ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="description-<?= escapeHtml($safeTypeId) ?>">Mô tả</label>
                                    <textarea class="form-control" id="description-<?= escapeHtml($safeTypeId) ?>" name="mo_ta" rows="2"><?= escapeHtml((string)($type['mo_ta'] ?? '')) ?></textarea>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label" for="status-<?= escapeHtml($safeTypeId) ?>">Trạng thái</label>
                                    <select class="form-select" id="status-<?= escapeHtml($safeTypeId) ?>" name="trang_thai">
                                        <option value="Đang áp dụng" <?= $typeStatus === 'Đang áp dụng' ? 'selected' : '' ?>>Đang áp dụng</option>
                                        <option value="Ngừng áp dụng" <?= $typeStatus === 'Ngừng áp dụng' ? 'selected' : '' ?>>Ngừng áp dụng</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary btn-sm" type="submit">Lưu thay đổi</button>
                                </div>
                            </form>
                        </details>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
