USE viphamgiaothong;

-- Dữ liệu demo: 1 chủ xe sở hữu 3 phương tiện, mỗi phương tiện có nhiều vi phạm.
-- Tài khoản đăng nhập demo: demo_nhieuxe / demo123 (mật khẩu dạng chữ theo cấu hình hiện tại).
-- Chạy sau schema.sql, upgrade_complaints.sql và upgrade_payments.sql.

INSERT INTO CHU_XE
(ma_chu_xe, ho_ten, cccd, ngay_sinh, gioi_tinh, so_dien_thoai, email, dia_chi)
VALUES
('CXMULTI01', 'Nguyễn Minh An', '099999000001', '1992-04-18', 'Nam', '0900000001', 'minhan.demo@example.com', 'Số 10 Trần Phú, Hà Đông, Hà Nội');

INSERT INTO TAI_KHOAN
(ma_tai_khoan, ten_dang_nhap, mat_khau, vai_tro, ma_chu_xe, trang_thai)
VALUES
('TKMULTI01', 'demo_nhieuxe', 'demo123', 'user', 'CXMULTI01', 'Đang hoạt động');

INSERT INTO LOAI_VI_PHAM
(ma_loi, ten_loi, muc_phat_min, muc_phat_max, hinh_thuc_phat, thoi_han_tuoc, mo_ta)
VALUES
('LVPMULTI01', 'Ô tô không chấp hành tín hiệu đèn giao thông', 18000000, 20000000, 'Phạt tiền', 0, 'Dữ liệu minh họa cho chức năng tra cứu.'),
('LVPMULTI02', 'Ô tô chạy quá tốc độ quy định', 800000, 1000000, 'Phạt tiền', 0, 'Dữ liệu minh họa cho chức năng tra cứu.'),
('LVPMULTI03', 'Xe máy không đội mũ bảo hiểm', 400000, 600000, 'Phạt tiền', 0, 'Dữ liệu minh họa cho chức năng tra cứu.'),
('LVPMULTI04', 'Đi không đúng làn đường quy định', 600000, 6000000, 'Phạt tiền', 0, 'Dữ liệu minh họa cho chức năng tra cứu.'),
('LVPMULTI05', 'Dừng, đỗ xe sai quy định', 500000, 900000, 'Phạt tiền', 0, 'Dữ liệu minh họa cho chức năng tra cứu.');

INSERT INTO PHUONG_TIEN
(ma_xe, bien_so, loai_xe, hang_xe, mau_xe, so_khung, so_may, ma_chu_xe)
VALUES
('XEMULTI01', '30A-111.11', 'Ô tô', 'Toyota', 'Trắng', 'DEMOFRAME0001', 'DEMOMOTOR0001', 'CXMULTI01'),
('XEMULTI02', '29H1-222.22', 'Xe máy', 'Honda', 'Đỏ', 'DEMOFRAME0002', 'DEMOMOTOR0002', 'CXMULTI01'),
('XEMULTI03', '30A-333.33', 'Ô tô', 'Hyundai', 'Bạc', 'DEMOFRAME0003', 'DEMOMOTOR0003', 'CXMULTI01');

INSERT INTO VI_PHAM
(ma_vi_pham, ma_xe, ma_loi, thoi_gian, dia_diem, co_quan_phat_hien, tinh_trang_xu_ly, ghi_chu)
VALUES
('VPMULTI01', 'XEMULTI01', 'LVPMULTI01', '2026-10-12 08:20:00', 'Ngã tư Kim Mã - Liễu Giai, Hà Nội', 'Đội CSGT số 2 - Hà Nội', 'Đã xử lý', 'Dữ liệu demo.'),
('VPMULTI02', 'XEMULTI01', 'LVPMULTI02', '2026-10-22 17:45:00', 'Đường Nguyễn Trãi, Hà Nội', 'Đội CSGT số 7 - Hà Nội', 'Đã xử lý', 'Dữ liệu demo.'),
('VPMULTI03', 'XEMULTI02', 'LVPMULTI03', '2026-10-18 09:10:00', 'Phố Trần Phú, Hà Đông, Hà Nội', 'Đội CSGT Hà Đông', 'Đã xử lý', 'Dữ liệu demo.'),
('VPMULTI04', 'XEMULTI02', 'LVPMULTI04', '2026-10-28 14:05:00', 'Đường Quang Trung, Hà Đông, Hà Nội', 'Đội CSGT Hà Đông', 'Đã xử lý', 'Dữ liệu demo.'),
('VPMULTI05', 'XEMULTI03', 'LVPMULTI02', '2026-10-30 07:55:00', 'Đường Vành đai 3, Hà Nội', 'Đội CSGT số 6 - Hà Nội', 'Đã xử lý', 'Dữ liệu demo.'),
('VPMULTI06', 'XEMULTI03', 'LVPMULTI05', '2026-11-02 18:30:00', 'Phố Huỳnh Thúc Kháng, Hà Nội', 'Đội CSGT số 3 - Hà Nội', 'Đã xử lý', 'Dữ liệu demo.');

INSERT INTO XU_LY_VI_PHAM
(ma_xu_ly, ma_vi_pham, so_tien_phat, trang_thai_thanh_toan, ngay_xu_ly, han_nop_phat, ngay_nop_phat, hinh_thuc_thanh_toan, ghi_chu)
VALUES
('XLMULTI01', 'VPMULTI01', 18500000, 'Chưa nộp', '2026-10-13', '2026-11-12', NULL, NULL, 'Dữ liệu demo.'),
('XLMULTI02', 'VPMULTI02', 900000, 'Chưa nộp', '2026-10-23', '2026-10-30', NULL, NULL, 'Dữ liệu demo.'),
('XLMULTI03', 'VPMULTI03', 500000, 'Đã thanh toán', '2026-10-19', '2026-11-18', '2026-10-29', 'Chuyển khoản mô phỏng', 'Dữ liệu demo.'),
('XLMULTI04', 'VPMULTI04', 800000, 'Chưa nộp', '2026-10-29', '2026-11-28', NULL, NULL, 'Dữ liệu demo.'),
('XLMULTI05', 'VPMULTI05', 1000000, 'Chưa nộp', '2026-10-31', '2026-11-30', NULL, NULL, 'Dữ liệu demo.'),
('XLMULTI06', 'VPMULTI06', 600000, 'Chưa nộp', '2026-11-03', '2026-12-03', NULL, NULL, 'Dữ liệu demo.');

INSERT INTO GIAO_DICH_THANH_TOAN
(ma_giao_dich, ma_xu_ly, so_tien, phuong_thuc, trang_thai, ngay_thanh_toan)
VALUES
('GDMULTI202610290001', 'XLMULTI03', 500000, 'Chuyển khoản mô phỏng', 'Thành công', '2026-10-29 10:15:00');
