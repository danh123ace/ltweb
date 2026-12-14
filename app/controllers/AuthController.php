<?php
declare(strict_types=1);

// Thư mục controllers chứa các lớp nhận yêu cầu, gọi nghiệp vụ và điều phối kết quả.
require_once __DIR__ . '/../config/database.php';

final class AuthController
{
    /** Xác thực thông tin đăng nhập, kiểm tra trạng thái/vai trò và tạo session tài khoản. */
    public function authenticate(string $username, string $password): bool
    {
        $pdo = databaseConnection();
        $statement = $pdo->prepare(
            'SELECT tk.ma_tai_khoan, tk.ten_dang_nhap, tk.mat_khau, tk.vai_tro, tk.ma_chu_xe, tk.trang_thai,
                    cx.ho_ten AS ten_hien_thi
             FROM TAI_KHOAN tk
             LEFT JOIN CHU_XE cx ON cx.ma_chu_xe = tk.ma_chu_xe
             WHERE tk.ten_dang_nhap = :ten_dang_nhap
             LIMIT 1'
        );
        $statement->execute(['ten_dang_nhap' => trim($username)]);
        $account = $statement->fetch();

        if (!$account || !hash_equals((string)$account['mat_khau'], $password)) {
            return false;
        }

        $role = strtolower(trim((string)$account['vai_tro']));
        $status = trim((string)$account['trang_thai']);
        if (!in_array($role, ['user', 'admin'], true)
            || !in_array($status, ['Đang hoạt động', 'active', 'Active'], true)
            || ($role === 'user' && empty($account['ma_chu_xe']))) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['account'] = [
            'id' => (string)$account['ma_tai_khoan'],
            'username' => (string)$account['ten_dang_nhap'],
            'display_name' => trim((string)($account['ten_hien_thi'] ?? '')) ?: (string)$account['ten_dang_nhap'],
            'role' => $role,
            'owner_id' => $account['ma_chu_xe'] !== null ? (string)$account['ma_chu_xe'] : null,
        ];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return true;
    }

    /** Xóa session và cookie phiên để đăng xuất tài khoản hiện tại. */
    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $parameters = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, [
                'path' => $parameters['path'],
                'domain' => $parameters['domain'],
                'secure' => $parameters['secure'],
                'httponly' => $parameters['httponly'],
                'samesite' => $parameters['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
    }
}
