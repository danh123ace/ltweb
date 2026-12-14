<!-- Thư mục views/violations chứa giao diện tra cứu; file này trình bày lỗi, trạng thái và phân trang kết quả. -->
        <section class="results-section" aria-live="polite">
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= escapeHtml($error) ?></div>
            <?php elseif (!$searched): ?>
                <div class="empty-state">
                    <div class="empty-icon" aria-hidden="true">⌕</div>
                    <h2>Sẵn sàng tra cứu</h2>
                    <p>Nhập biển kiểm soát và loại phương tiện để xem thông tin vi phạm.</p>
                    </div>
            <?php elseif ($totalViolations === 0): ?>
                <div class="results-heading"><h2>Kết quả tra cứu</h2></div>
                <div class="success-panel" role="status">
                    <div class="success-check" aria-hidden="true">✓</div>
                    <h3>Không có vi phạm!</h3>
                    <div class="searched-plate">Biển số <strong><?= escapeHtml(formatPlateForDisplay($plateInput)) ?></strong></div>
                    <div class="success-message">Chúc mừng bạn!</div>
                </div>
            <?php else: ?>
                <div class="results-heading"><h2>Kết quả tra cứu</h2><span class="result-count"><?= $totalViolations ?> vi phạm</span></div>
                <div class="table-responsive result-table-wrap">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Biển số</th><th>Thời gian</th><th>Địa điểm</th><th>Hành vi vi phạm</th><th>Trạng thái</th></tr></thead>
                        <tbody>
                        <?php foreach ($violations as $row): $resolved = !empty($row['ma_xu_ly']); ?>
                            <tr>
                                <td class="plate-cell"><?= escapeHtml(formatPlateForDisplay($row['bien_so'])) ?><small><?= escapeHtml($row['loai_xe']) ?></small></td>
                                <td><?= escapeHtml(formatDateTime($row['thoi_gian'])) ?></td>
                                <td><?= escapeHtml($row['dia_diem']) ?></td>
                                <td><?= escapeHtml($row['hanh_vi']) ?></td>
                                <td><span class="status-badge <?= $resolved ? 'status-done' : 'status-pending' ?>"><?= $resolved ? 'Đã xử lý' : 'Chưa xử lý' ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($totalPages > 1): ?>
                    <?php $paginationQuery = http_build_query(['bien_so' => $plateInput, 'loai_xe' => $vehicleType]); ?>
                    <nav class="result-pagination" aria-label="Phân trang kết quả">
                        <span>Trang <?= $page ?> / <?= $totalPages ?></span>
                        <div class="pagination-links">
                            <?php if ($page > 1): ?>
                                <a class="page-link" href="?<?= escapeHtml($paginationQuery) ?>&amp;page=<?= $page - 1 ?>" rel="prev">Trước</a>
                            <?php endif; ?>
                            <?php if ($page < $totalPages): ?>
                                <a class="page-link" href="?<?= escapeHtml($paginationQuery) ?>&amp;page=<?= $page + 1 ?>" rel="next">Tiếp</a>
                            <?php endif; ?>
                        </div>
                    </nav>
                <?php endif; ?>
                <p class="result-footnote">Trạng thái “Đã xử lý” nghĩa là đã có hồ sơ xử lý trong hệ thống.</p>
            <?php endif; ?>
        </section>
    </div>
