    <div class="container content-wrap">
        <section class="search-card" aria-labelledby="search-title">
            <div class="section-heading">
                <div class="heading-icon" aria-hidden="true">⌕</div>
                <div><h2 id="search-title">Thông tin tra cứu</h2><p>Vui lòng nhập chính xác biển kiểm soát phương tiện.</p></div>
            </div>
            <form method="get" action="<?= escapeHtml($homeUrl) ?>" class="search-form">
                <div class="search-field">
                    <label for="bien_so" class="form-label">Biển kiểm soát <span class="required">*</span></label>
                    <input
                        class="form-control"
                        id="bien_so"
                        name="bien_so"
                        value="<?= escapeHtml($plateInput) ?>"
                        placeholder="Ví dụ: 30A-123.45"
                        maxlength="20" required
                        autocomplete="off">
                </div>
                <div class="search-field">
                    <label for="loai_xe" class="form-label">Loại phương tiện <span class="required">*</span></label>
                    <select class="form-select" name="loai_xe" id="loai_xe" required>
                        <option value="">-- Chọn loại phương tiện --</option>
                        <?php foreach (VEHICLE_TYPES as $type): ?>
                            <option value="<?= escapeHtml($type) ?>" <?= $vehicleType === $type ? 'selected' : '' ?>><?= escapeHtml($type) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="search-action">
                    <button class="btn btn-primary search-button" type="submit">Tra cứu <span aria-hidden="true">→</span></button>
                </div>
            </form>
            <div class="privacy-note"><span aria-hidden="true">ⓘ</span> Thông tin được sử dụng để tra cứu vi phạm theo biển kiểm soát.</div>
        </section>