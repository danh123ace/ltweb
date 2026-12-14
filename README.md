# Website tra cứu phương tiện vi phạm giao thông

## Cài đặt tính năng tài khoản, khiếu nại và lãi chậm nộp
1. Sao lưu database trước khi cập nhật.
2. Chọn database `viphamgiaothong` trong phpMyAdmin và chạy `database/upgrade_complaints.sql` đúng một lần. Script thêm trường khiếu nại, minh chứng, trạng thái chốt, tổng tiền và chỉ mục lọc.
3. Nếu bảng tài khoản cũ có cột `mat_khau_hash`, chạy `database/upgrade_plain_password.sql` đúng một lần để đổi sang `mat_khau`; các hash bcrypt mẫu được đặt lại thành `password`. Database mới tạo bằng `database/schema.sql` đã dùng sẵn cột `mat_khau`, không chạy migration đổi cột này.
4. Bật Apache và MySQL; cấu hình `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` tại `app/config/database.php` hoặc qua biến môi trường.
5. Mở `http://localhost/b3LTW/?page=login`. Đăng nhập bằng tài khoản trong `TAI_KHOAN`; vai trò `user` cần liên kết `ma_chu_xe`, vai trò `admin` vào trang quản trị.
5. Dự án demo hiện lưu mật khẩu dạng chữ thường trong cột `mat_khau`. Các tài khoản demo có mật khẩu `password`; hãy đổi sau khi đăng nhập.
6. Lãi chậm nộp là lãi đơn 0,05% mỗi ngày trên tiền gốc, từ ngày sau hạn nộp đến ngày hiện tại (hoặc ngày nộp nếu đã thanh toán). Có thể đổi `DAILY_LATE_RATE` trong `app/config/config.php`.

User chỉ xem hồ sơ gắn với chủ xe trong session, gửi khiếu nại và chấp nhận nộp phạt. Admin xem toàn bộ hồ sơ, lọc khiếu nại đang chờ, tải minh chứng và duyệt/từ chối. Minh chứng JPG, PNG, PDF tối đa 5 MB được lưu ngoài thư mục công khai; nếu cần mức 5 MB, cấu hình `upload_max_filesize` và `post_max_size` của PHP tối thiểu 5M.

## Cấu trúc chính
- `public/`: điểm vào website và tài nguyên công khai.
- `app/config/`: cấu hình ứng dụng và PDO.
- `app/controllers/`: đăng nhập, tra cứu, chốt nộp phạt và duyệt khiếu nại.
- `app/models/`: các truy vấn tra cứu.
- `app/helpers/`: session, phân quyền, CSRF, chuẩn hóa và tính lãi.
- `app/views/pages/`: trang đăng nhập, hồ sơ User và quản trị Admin.
- `database/`: schema gốc và các migration nâng cấp. Chạy thêm `database/upgrade_plain_password.sql` một lần nếu database cũ còn cột `mat_khau_hash`.
- `storage/evidence/`: minh chứng tải lên, bị chặn truy cập trực tiếp.
