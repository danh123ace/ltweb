USE viphamgiaothong;

-- Chỉ bổ sung vi phạm cho 8 phương tiện mới XE009-XE016.
-- Mỗi xe có thêm 2 vi phạm và hồ sơ xử lý tương ứng (16 vi phạm tổng cộng).
-- Cần tạo XE009-XE016 trước và có sẵn mã loại lỗi LVP001-LVP008.
-- Nếu đã chạy bản trước gán nhầm vào XE001-XE008, script sẽ thay VP009-VP024
-- bằng dữ liệu gắn đúng với XE009-XE016.

START TRANSACTION;

DELETE FROM GIAO_DICH_THANH_TOAN
WHERE ma_xu_ly IN ('XL009','XL010','XL011','XL012','XL013','XL014','XL015','XL016',
                   'XL017','XL018','XL019','XL020','XL021','XL022','XL023','XL024');
DELETE FROM XU_LY_VI_PHAM
WHERE ma_xu_ly IN ('XL009','XL010','XL011','XL012','XL013','XL014','XL015','XL016',
                   'XL017','XL018','XL019','XL020','XL021','XL022','XL023','XL024');
DELETE FROM VI_PHAM
WHERE ma_vi_pham IN ('VP009','VP010','VP011','VP012','VP013','VP014','VP015','VP016',
                     'VP017','VP018','VP019','VP020','VP021','VP022','VP023','VP024');

INSERT INTO VI_PHAM
(ma_vi_pham, ma_xe, ma_loi, thoi_gian, dia_diem, co_quan_phat_hien, tinh_trang_xu_ly, hinh_anh, ghi_chu)
VALUES
('VP009', 'XE009', 'LVP003', '2026-09-10 08:25:00', 'Đường Nguyễn Trãi, quận Thanh Xuân, Hà Nội', 'Đội CSGT số 7 - Hà Nội', 'Đã xử lý', 'uploads/violations/VP009.jpg', 'Đi sai làn đường theo vạch kẻ đường.'),
('VP010', 'XE009', 'LVP001', '2026-10-02 17:50:00', 'Đường Võ Chí Công, quận Tây Hồ, Hà Nội', 'Đội CSGT số 2 - Hà Nội', 'Chưa xử lý', 'uploads/violations/VP010.jpg', 'Chạy quá tốc độ theo dữ liệu camera.'),
('VP011', 'XE010', 'LVP002', '2026-09-14 12:10:00', 'Nút giao Nguyễn Trãi - Khuất Duy Tiến, Hà Nội', 'Đội CSGT số 7 - Hà Nội', 'Đã xử lý', 'uploads/violations/VP011.jpg', 'Phương tiện vượt đèn đỏ tại nút giao.'),
('VP012', 'XE010', 'LVP003', '2026-10-05 09:35:00', 'Đường Trần Duy Hưng, quận Cầu Giấy, Hà Nội', 'Đội CSGT số 6 - Hà Nội', 'Chưa xử lý', 'uploads/violations/VP012.jpg', 'Đi sai làn đường trong khu vực đô thị.'),
('VP013', 'XE011', 'LVP001', '2026-09-17 07:45:00', 'Đường Điện Biên Phủ, quận Thanh Khê, Đà Nẵng', 'Phòng CSGT Đà Nẵng', 'Đã xử lý', 'uploads/violations/VP013.jpg', 'Vượt quá tốc độ cho phép.'),
('VP014', 'XE011', 'LVP004', '2026-10-08 22:15:00', 'Đường 2 Tháng 9, quận Hải Châu, Đà Nẵng', 'Phòng CSGT Đà Nẵng', 'Chưa xử lý', 'uploads/violations/VP014.jpg', 'Vi phạm nồng độ cồn theo dữ liệu kiểm tra.'),
('VP015', 'XE012', 'LVP002', '2026-09-20 18:05:00', 'Đường Quang Trung, quận Hà Đông, Hà Nội', 'Đội CSGT số 10 - Hà Nội', 'Đã xử lý', 'uploads/violations/VP015.jpg', 'Không chấp hành tín hiệu đèn giao thông.'),
('VP016', 'XE012', 'LVP003', '2026-10-11 15:20:00', 'Đường Tố Hữu, quận Hà Đông, Hà Nội', 'Đội CSGT số 10 - Hà Nội', 'Chưa xử lý', 'uploads/violations/VP016.jpg', 'Đi không đúng làn đường quy định.'),
('VP017', 'XE013', 'LVP005', '2026-09-23 08:40:00', 'Phố Trần Phú, Hà Đông, Hà Nội', 'Đội CSGT Hà Đông', 'Đã xử lý', 'uploads/violations/VP017.jpg', 'Xe máy chạy quá tốc độ theo dữ liệu camera.'),
('VP018', 'XE013', 'LVP006', '2026-10-14 19:05:00', 'Đường Lê Duẩn, quận Hoàn Kiếm, Hà Nội', 'Đội CSGT số 1 - Hà Nội', 'Chờ nộp phạt', 'uploads/violations/VP018.jpg', 'Xe máy vượt đèn đỏ tại nút giao.'),
('VP019', 'XE014', 'LVP007', '2026-09-26 14:30:00', 'Đường Lê Duẩn, quận Ninh Kiều, Cần Thơ', 'Phòng CSGT Cần Thơ', 'Đã xử lý', 'uploads/violations/VP019.jpg', 'Đi sai làn đường theo vạch chỉ dẫn.'),
('VP020', 'XE014', 'LVP008', '2026-10-17 07:55:00', 'Đường 30 Tháng 4, quận Ninh Kiều, Cần Thơ', 'Phòng CSGT Cần Thơ', 'Chưa xử lý', 'uploads/violations/VP020.jpg', 'Người điều khiển xe máy không đội mũ bảo hiểm.'),
('VP021', 'XE015', 'LVP005', '2026-09-29 09:15:00', 'Đường Điện Biên Phủ, quận 3, TP. Hồ Chí Minh', 'Đội CSGT Bàn Cờ', 'Đã xử lý', 'uploads/violations/VP021.jpg', 'Xe máy chạy quá tốc độ quy định.'),
('VP022', 'XE015', 'LVP006', '2026-10-20 20:10:00', 'Đường Võ Văn Ngân, TP. Thủ Đức, TP. Hồ Chí Minh', 'Đội CSGT Thủ Đức', 'Chờ nộp phạt', 'uploads/violations/VP022.jpg', 'Không chấp hành tín hiệu đèn giao thông.'),
('VP023', 'XE016', 'LVP007', '2026-10-01 16:45:00', 'Đường Lê Hồng Phong, Hải Phòng', 'Phòng CSGT Hải Phòng', 'Đã xử lý', 'uploads/violations/VP023.jpg', 'Đi không đúng làn đường quy định.'),
('VP024', 'XE016', 'LVP008', '2026-10-23 08:05:00', 'Đường Tô Hiệu, Hải Phòng', 'Phòng CSGT Hải Phòng', 'Chưa xử lý', NULL, 'Người điều khiển xe không đội mũ bảo hiểm.');

INSERT INTO XU_LY_VI_PHAM
(ma_xu_ly, ma_vi_pham, so_tien_phat, trang_thai_thanh_toan, ngay_xu_ly, han_nop_phat,
 ngay_nop_phat, hinh_thuc_thanh_toan, ghi_chu, trang_thai_khieu_nai, ly_do_khieu_nai,
 duong_dan_minh_chung, ngay_khieu_nai, ngay_phan_hoi, admin_phan_hoi,
 trang_thai_chot_nguoi_dung, ngay_chot_nguoi_dung, so_tien_thuc_te)
VALUES
('XL009', 'VP009', 4500000, 'Đã thanh toán', '2026-09-11', '2026-10-11', '2026-09-20', 'Chuyển khoản', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-09-18 10:00:00', 4500000),
('XL010', 'VP010', 900000, 'Chưa thanh toán', '2026-10-03', '2026-11-02', NULL, NULL, 'Đã lập hồ sơ, chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL011', 'VP011', 19000000, 'Đã thanh toán', '2026-09-15', '2026-10-15', '2026-09-25', 'Nộp trực tuyến', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-09-22 11:30:00', 19000000),
('XL012', 'VP012', 5000000, 'Chưa thanh toán', '2026-10-06', '2026-11-05', NULL, NULL, 'Hồ sơ đang chờ xem xét khiếu nại.', 'Đang khiếu nại', 'Tôi đề nghị kiểm tra lại hình ảnh camera của phương tiện.', NULL, '2026-11-04 18:29:07', NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL013', 'VP013', 900000, 'Đã thanh toán', '2026-09-18', '2026-10-18', '2026-09-28', 'Chuyển khoản', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-09-25 09:15:00', 900000),
('XL014', 'VP014', 7000000, 'Chưa thanh toán', '2026-10-09', '2026-11-08', NULL, NULL, 'Chờ người vi phạm xác nhận quyết định.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL015', 'VP015', 19000000, 'Đã thanh toán', '2026-09-21', '2026-10-21', '2026-10-01', 'Nộp trực tiếp', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-09-28 15:20:00', 19000000),
('XL016', 'VP016', 5000000, 'Chờ thanh toán', '2026-10-12', '2026-11-11', NULL, NULL, 'Đã lập hồ sơ, đang chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-11-04 09:00:00', 5000000),
('XL017', 'VP017', 500000, 'Đã thanh toán', '2026-09-24', '2026-10-24', '2026-10-02', 'Chuyển khoản', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-09-30 12:45:00', 500000),
('XL018', 'VP018', 5000000, 'Chưa thanh toán', '2026-10-15', '2026-11-14', NULL, NULL, 'Đã lập hồ sơ, chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL019', 'VP019', 700000, 'Đã thanh toán', '2026-09-27', '2026-10-27', '2026-10-05', 'Nộp trực tuyến', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-10-02 10:10:00', 700000),
('XL020', 'VP020', 500000, 'Chưa thanh toán', '2026-10-18', '2026-11-17', NULL, NULL, 'Đã lập hồ sơ, chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL021', 'VP021', 500000, 'Đã thanh toán', '2026-09-30', '2026-10-30', '2026-10-08', 'Chuyển khoản', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-10-05 08:30:00', 500000),
('XL022', 'VP022', 5000000, 'Chưa thanh toán', '2026-10-21', '2026-11-20', NULL, NULL, 'Đã lập hồ sơ, chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL023', 'VP023', 700000, 'Đã thanh toán', '2026-10-02', '2026-11-01', '2026-10-10', 'Nộp trực tiếp', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-10-07 14:00:00', 700000),
('XL024', 'VP024', 500000, 'Chưa thanh toán', '2026-10-24', '2026-11-23', NULL, NULL, 'Đã lập hồ sơ, chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL);

COMMIT;
