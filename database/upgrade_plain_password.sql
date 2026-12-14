USE viphamgiaothong;

-- Chạy một lần sau khi sao lưu database.
ALTER TABLE TAI_KHOAN
    CHANGE COLUMN mat_khau_hash mat_khau VARCHAR(255) NOT NULL;

-- Đặt lại các tài khoản demo dùng bcrypt mẫu thành mật khẩu thường "password".
UPDATE TAI_KHOAN
SET mat_khau = 'password'
WHERE LEFT(mat_khau, 4) IN ('$2y$', '$2a$', '$2b$');

-- Đổi mật khẩu demo ngay sau khi đăng nhập bằng câu lệnh tương tự:
-- UPDATE TAI_KHOAN SET mat_khau = 'mat_khau_moi' WHERE ten_dang_nhap = 'admin';