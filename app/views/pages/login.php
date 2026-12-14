    <div class="container content-wrap page-content">
        <section class="info-card auth-card">
            <h2>Đăng nhập</h2>
            <p class="mb-3">Đăng nhập bằng tài khoản đã được cấp.</p>
            <?php if ($loginError !== ''): ?><div class="alert alert-danger" role="alert"><?= escapeHtml($loginError) ?></div><?php endif; ?>
            <form method="post" action="<?= escapeHtml($homeUrl) ?>?page=login" autocomplete="on">
                <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
                <input type="hidden" name="action" value="login">
                <div class="mb-3">
                    <label class="form-label" for="username">Tên đăng nhập</label>
                    <input class="form-control" id="username" name="ten_dang_nhap" required maxlength="50" autocomplete="username">
                    </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Mật khẩu</label>
                    <input class="form-control" id="password" name="mat_khau" type="password" required autocomplete="current-password">
                    </div>
                <button class="btn btn-primary w-100" type="submit">Đăng nhập</button>
            </form>
        </section>
    </div>