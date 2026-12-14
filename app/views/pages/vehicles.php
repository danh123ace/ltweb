<div class="container content-wrap page-content">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div><span class="dashboard-kicker">QUẢN TRỊ PHƯƠNG TIỆN</span><h1 class="h2 mb-1">Quản lý phương tiện</h1><p class="text-muted mb-0">Thêm, cập nhật chủ sở hữu và thông tin phương tiện.</p></div>
        <a class="btn btn-outline-primary" href="<?= escapeHtml($homeUrl) ?>?page=admin">Về tổng quan</a>
    </div>
    <?php if ($flashMessage): ?><div class="alert alert-<?= escapeHtml($flashMessage['type']) ?>"><?= escapeHtml($flashMessage['message']) ?></div><?php endif; ?>
    <?php if ($adminError !== ''): ?><div class="alert alert-danger"><?= escapeHtml($adminError) ?></div><?php endif; ?>

    <section class="info-card p-4 mb-4">
        <h2 class="h5 mb-3">Thêm phương tiện</h2>
        <form method="post" action="<?= escapeHtml($homeUrl) ?>?page=admin_vehicles" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>"><input type="hidden" name="action" value="create_vehicle">
            <div class="col-12 col-md-4"><label class="form-label" for="new-plate">Biển số *</label><input class="form-control" id="new-plate" name="bien_so" maxlength="20" placeholder="30A-123.45" required></div>
            <div class="col-12 col-md-4"><label class="form-label" for="new-type">Loại phương tiện *</label><select class="form-select" id="new-type" name="loai_xe" required><option value="">Chọn loại xe</option><?php foreach (['Ô tô', 'Xe máy', 'Xe đạp điện', 'Xe tải', 'Khác'] as $type): ?><option><?= escapeHtml($type) ?></option><?php endforeach; ?></select></div>
            <div class="col-12 col-md-4"><label class="form-label" for="new-owner">Chủ xe</label><select class="form-select" id="new-owner" name="ma_chu_xe"><option value="">Chưa gán chủ xe</option><?php foreach ($vehicleOwners as $owner): ?><option value="<?= escapeHtml($owner['ma_chu_xe']) ?>"><?= escapeHtml($owner['ma_chu_xe'] . ' · ' . $owner['ho_ten']) ?></option><?php endforeach; ?></select></div>
            <div class="col-12 col-md-3"><label class="form-label" for="new-brand">Hãng xe</label><input class="form-control" id="new-brand" name="hang_xe" maxlength="50"></div>
            <div class="col-12 col-md-3"><label class="form-label" for="new-color">Màu xe</label><input class="form-control" id="new-color" name="mau_xe" maxlength="30"></div>
            <div class="col-12 col-md-3"><label class="form-label" for="new-vin">Số khung</label><input class="form-control" id="new-vin" name="so_khung" maxlength="50"></div>
            <div class="col-12 col-md-3"><label class="form-label" for="new-engine">Số máy</label><input class="form-control" id="new-engine" name="so_may" maxlength="50"></div>
            <div class="col-12"><button class="btn btn-primary" type="submit">Thêm phương tiện</button></div>
        </form>
    </section>

    <section class="info-card overflow-hidden">
        <div class="p-3 border-bottom d-flex justify-content-between"><h2 class="h5 mb-0">Danh sách phương tiện</h2><span class="records-count"><?= count($managedVehicles) ?> xe</span></div>
        <?php if (!$managedVehicles): ?><p class="p-4 mb-0 text-muted">Chưa có phương tiện.</p><?php else: ?>
        <div class="table-responsive"><table class="table dashboard-table align-middle mb-0"><thead><tr><th>Mã</th><th>Biển số</th><th>Loại xe</th><th>Thông tin xe</th><th>Chủ xe</th><th>Thao tác</th></tr></thead><tbody>
        <?php foreach ($managedVehicles as $vehicle): $key = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$vehicle['ma_xe']); ?>
            <tr><td><?= escapeHtml($vehicle['ma_xe']) ?></td><td><strong class="plate-tag small-plate"><?= escapeHtml(formatPlateForDisplay($vehicle['bien_so'])) ?></strong></td><td><?= escapeHtml($vehicle['loai_xe']) ?></td><td><?= escapeHtml(trim(($vehicle['hang_xe'] ?? '') . ' · ' . ($vehicle['mau_xe'] ?? ''), ' ·')) ?><small class="table-subline">Khung: <?= escapeHtml($vehicle['so_khung'] ?? '—') ?> · Máy: <?= escapeHtml($vehicle['so_may'] ?? '—') ?></small></td><td><?= escapeHtml($vehicle['ten_chu_xe'] ?? 'Chưa gán') ?></td><td class="text-nowrap"><details><summary class="btn btn-sm btn-outline-primary">Sửa</summary>
                <form method="post" action="<?= escapeHtml($homeUrl) ?>?page=admin_vehicles" class="row g-2 mt-2" style="min-width:280px"><input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>"><input type="hidden" name="action" value="update_vehicle"><input type="hidden" name="ma_xe" value="<?= escapeHtml($vehicle['ma_xe']) ?>">
                    <div class="col-12"><label class="form-label" for="plate-<?= $key ?>">Biển số</label><input class="form-control" id="plate-<?= $key ?>" name="bien_so" value="<?= escapeHtml($vehicle['bien_so']) ?>" required></div>
                    <div class="col-12"><label class="form-label" for="type-<?= $key ?>">Loại xe</label><input class="form-control" id="type-<?= $key ?>" name="loai_xe" value="<?= escapeHtml($vehicle['loai_xe']) ?>" required></div>
                    <div class="col-12"><label class="form-label" for="owner-<?= $key ?>">Chủ xe</label><select class="form-select" id="owner-<?= $key ?>" name="ma_chu_xe"><option value="">Chưa gán</option><?php foreach ($vehicleOwners as $owner): ?><option value="<?= escapeHtml($owner['ma_chu_xe']) ?>" <?= $vehicle['ma_chu_xe'] === $owner['ma_chu_xe'] ? 'selected' : '' ?>><?= escapeHtml($owner['ma_chu_xe'] . ' · ' . $owner['ho_ten']) ?></option><?php endforeach; ?></select></div>
                    <?php foreach (['hang_xe'=>'Hãng xe','mau_xe'=>'Màu xe','so_khung'=>'Số khung','so_may'=>'Số máy'] as $field=>$label): ?><div class="col-12"><label class="form-label" for="<?= $field ?>-<?= $key ?>"><?= $label ?></label><input class="form-control" id="<?= $field ?>-<?= $key ?>" name="<?= $field ?>" value="<?= escapeHtml($vehicle[$field] ?? '') ?>"></div><?php endforeach; ?>
                    <div class="col-12"><button class="btn btn-primary btn-sm" type="submit">Lưu sửa</button></div>
                </form></details>
                <form method="post" action="<?= escapeHtml($homeUrl) ?>?page=admin_vehicles" class="d-inline" onsubmit="return confirm('Xóa phương tiện này? Xe đã có lịch sử vi phạm sẽ không thể xóa.');"><input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>"><input type="hidden" name="action" value="delete_vehicle"><input type="hidden" name="ma_xe" value="<?= escapeHtml($vehicle['ma_xe']) ?>"><button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button></form></td></tr>
        <?php endforeach; ?></tbody></table></div><?php endif; ?>
    </section>
</div>