    <div class="container content-wrap page-content">

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= escapeHtml($error) ?></div>
        <?php elseif (!$violationTypes): ?>
            <div class="empty-state info-card"><h2>Chưa có danh mục vi phạm</h2><p>Thêm dữ liệu vào bảng loại vi phạm để hiển thị tại đây.</p></div>
        <?php else: ?>
            <div class="table-responsive result-table-wrap">
                <table class="table align-middle mb-0 fines-table">
                    <thead><tr><th>Mã lỗi</th><th>Hành vi vi phạm</th><th>Mức phạt tham khảo</th><th>Hình thức</th><th>Tước GPLX</th><th>Mô tả</th></tr></thead>
                    <tbody>
                    <?php foreach ($violationTypes as $type): ?>
                        <tr>
                            <td><?= escapeHtml($type['ma_loi']) ?></td>
                            <td class="fine-name"><?= escapeHtml($type['ten_loi']) ?></td>
                            <td><?= $type['muc_phat_min'] !== null && $type['muc_phat_max'] !== null
                                ? number_format((float)$type['muc_phat_min'], 0, ',', '.') . ' – ' . number_format((float)$type['muc_phat_max'], 0, ',', '.') . ' ₫'
                                : 'Chưa cập nhật' ?></td>
                            <td><?= escapeHtml($type['hinh_thuc_phat'] ?? '—') ?></td>
                            <td><?= $type['thoi_han_tuoc'] ? (int)$type['thoi_han_tuoc'] . ' ngày' : '—' ?></td>
                            <td><?= escapeHtml($type['mo_ta'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>