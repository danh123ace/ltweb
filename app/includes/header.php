<?php
$dashboardPage = in_array($activePage, ['account', 'admin', 'user_violations', 'admin_cases', 'admin_complaints', 'admin_types', 'admin_vehicles', 'admin_owners'], true);
$styleDirectory = dirname(__DIR__, 2) . '/public/assets/css';
$styleFiles = ['base.css', 'tra-cuu.css', 'trang-thong-tin.css', 'tai-khoan.css', 'quan-tri.css', 'responsive.css'];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escapeHtml($pageTitle) ?> | <?= escapeHtml(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<?php foreach ($styleFiles as $styleFile): $stylePath = $styleDirectory . DIRECTORY_SEPARATOR . $styleFile;
        $styleVersion = is_file($stylePath) ? (string)filemtime($stylePath) : '1'; ?>
        <link href="<?= escapeHtml($assetBase) ?>/assets/css/<?= rawurlencode($styleFile) ?>?v=<?= rawurlencode($styleVersion) ?>" rel="stylesheet">
    <?php endforeach; ?>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= escapeHtml($homeUrl) ?>" aria-label="Trang chủ">
            <span class="brand-mark">GT</span>
            <span><strong>CỔNG TRA CỨU VI PHẠM</strong><small>Thông tin phương tiện giao thông</small></span>
        </a>
        <nav class="main-nav" aria-label="Điều hướng chính">
            <?php
            $navigation = ['home' => 'Tra cứu', 'fines' => 'Lỗi & mức phạt', 'contact' => 'Liên hệ'];
            if ($account !== null) {
                if ($account['role'] === 'admin') {
                    unset($navigation['contact']);
                    unset($navigation['fines']);
                    $navigation['admin'] = 'Tổng quan';
                    $navigation['admin_cases'] = 'Vi phạm';
                    $navigation['admin_complaints'] = 'Khiếu nại';
                    $navigation['admin_types'] = 'Lỗi & mức phạt';
                    $navigation['admin_vehicles'] = 'Phương tiện';
                    $navigation['admin_owners'] = 'Chủ xe';
                } else {
                    $navigation['account'] = 'Hồ sơ của tôi';
                }
            } else {
                $navigation['login'] = 'Đăng nhập';
            }
            foreach ($navigation as $route => $label):
                $url = $route === 'home' ? $homeUrl : $homeUrl . '?page=' . rawurlencode($route);
            ?>
                <a href="<?= escapeHtml($url) ?>" class="<?= $activePage === $route ? 'active' : '' ?>" <?= $activePage === $route ? 'aria-current="page"' : '' ?>>
                    <?= escapeHtml($label) ?>
                    </a>
            <?php endforeach; ?>
            <?php if ($account !== null): ?>
                <?php
                $displayName = (string)$account['username'];
                preg_match('/^./us', $displayName, $initialMatch);
                $avatarInitial = function_exists('mb_strtoupper')
                    ? mb_strtoupper($initialMatch[0] ?? '', 'UTF-8')
                    : ($initialMatch[0] ?? strtoupper(substr($displayName, 0, 1)));
                $roleLabel = ($account['role'] ?? '') === 'admin' ? 'Quản trị viên' : 'Người dùng';
                ?>
                <div class="dropdown account-menu">
                    <button class="account-menu-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="account-avatar"><?= escapeHtml($avatarInitial) ?></span>
                        <span class="account-identity"><strong><?= escapeHtml($displayName) ?></strong><small><?= escapeHtml($roleLabel) ?></small></span>
                        <span class="account-caret" aria-hidden="true"></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end account-dropdown">
                        <div class="account-dropdown-heading"><strong><?= escapeHtml($displayName) ?></strong><small><?= escapeHtml($roleLabel) ?></small></div>
                        <form method="post" action="<?= escapeHtml($homeUrl) ?>">
                            <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
                            <input type="hidden" name="action" value="logout">
                            <button class="dropdown-item account-logout" type="submit">Đăng xuất</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
    <?php if (!$dashboardPage): ?><section class="hero">
        <div class="container hero-content">
            <div class="eyebrow"><?= escapeHtml($heroEyebrow) ?></div>
            <h1><?= escapeHtml($pageTitle) ?></h1>
            <?php if ($heroDescription !== ''): ?><p><?= escapeHtml($heroDescription) ?></p><?php endif; ?>
        </div>
    </section><?php endif; ?>
