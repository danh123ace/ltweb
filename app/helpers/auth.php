<?php
declare(strict_types=1);

// Thư mục helpers chứa hàm dùng chung; file này phụ trách session, CSRF, đăng nhập và phân quyền.
/** Khởi động session an toàn để lưu trạng thái đăng nhập và CSRF token. */
function startAppSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** Tạo hoặc lấy CSRF token dùng trong các form POST. */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['csrf_token'];
}

/** Đối chiếu token gửi từ form; từ chối yêu cầu nếu token sai hoặc hết hạn. */
function verifyCsrfToken($submittedToken): void
{
    $stored = $_SESSION['csrf_token'] ?? '';
    if (!is_string($submittedToken) || !is_string($stored) || $stored === '' || !hash_equals($stored, $submittedToken)) {
        http_response_code(419);
        exit('Phiên gửi biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.');
    }
}

/** Trả về thông tin tài khoản hiện tại trong session, hoặc null nếu chưa đăng nhập. */
function currentAccount(): ?array
{
    return isset($_SESSION['account']) && is_array($_SESSION['account']) ? $_SESSION['account'] : null;
}

/** Bắt buộc đăng nhập đúng vai trò; chuyển hướng khách hoặc trả HTTP 403 nếu sai quyền. */
function requireRole(string $requiredRole, string $loginUrl): void
{
    $account = currentAccount();
    if ($account === null) {
        header('Location: ' . $loginUrl);
        exit;
    }

    if (($account['role'] ?? '') !== $requiredRole) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập trang này.');
    }
}

/** Lưu thông báo một lần vào session để hiển thị sau khi chuyển hướng. */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
