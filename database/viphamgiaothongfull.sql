-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 16, 2026 lúc 07:01 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `viphamgiaothong`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chu_xe`
--

CREATE TABLE `chu_xe` (
  `ma_chu_xe` varchar(20) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `cccd` varchar(12) NOT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `gioi_tinh` varchar(10) DEFAULT NULL,
  `so_dien_thoai` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `dia_chi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chu_xe`
--

INSERT INTO `chu_xe` (`ma_chu_xe`, `ho_ten`, `cccd`, `ngay_sinh`, `gioi_tinh`, `so_dien_thoai`, `email`, `dia_chi`) VALUES
('CX001', 'Nguyễn Minh Anh', '099090000001', '1988-04-12', 'Nam', '0901000001', 'minhanh@example.com', 'Ba Đình, Hà Nội'),
('CX002', 'Trần Thu Hà', '099090000002', '1992-09-23', 'Nữ', '0901000002', 'thuha@example.com', 'Cầu Giấy, Hà Nội'),
('CX003', 'Lê Quang Huy', '099090000003', '1985-01-16', 'Nam', '0901000003', 'quanghuy@example.com', 'Đống Đa, Hà Nội'),
('CX004', 'Phạm Ngọc Lan', '099090000004', '1995-06-08', 'Nữ', '0901000004', 'ngoclan@example.com', 'Hà Đông, Hà Nội'),
('CX005', 'Võ Thành Nam', '099090000005', '1989-11-30', 'Nam', '0901000005', 'thanhnam@example.com', 'Hải Châu, Đà Nẵng'),
('CX006', 'Đặng Thị Mai', '099090000006', '1993-02-14', 'Nữ', '0901000006', 'thimai@example.com', 'Ninh Kiều, Cần Thơ'),
('CX007', 'Bùi Đức Long', '099090000007', '1982-08-19', 'Nam', '0901000007', 'duclong@example.com', 'Quận 3, TP. Hồ Chí Minh'),
('CX008', 'Hoàng Khánh Vy', '099090000008', '1998-12-05', 'Nữ', '0901000008', 'khanhvy@example.com', 'Thủ Đức, TP. Hồ Chí Minh');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giao_dich_thanh_toan`
--

CREATE TABLE `giao_dich_thanh_toan` (
  `ma_giao_dich` varchar(40) NOT NULL,
  `ma_xu_ly` varchar(20) NOT NULL,
  `so_tien` decimal(15,2) NOT NULL,
  `phuong_thuc` varchar(50) NOT NULL,
  `trang_thai` varchar(30) NOT NULL,
  `ngay_thanh_toan` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `giao_dich_thanh_toan`
--

INSERT INTO `giao_dich_thanh_toan` (`ma_giao_dich`, `ma_xu_ly`, `so_tien`, `phuong_thuc`, `trang_thai`, `ngay_thanh_toan`) VALUES
('GD20261104195034A48F6F7F', 'XL006', 4713750.00, 'Chuyển khoản mô phỏng', 'Thành công', '2026-11-05 01:50:34');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loai_vi_pham`
--

CREATE TABLE `loai_vi_pham` (
  `ma_loi` varchar(20) NOT NULL,
  `ten_loi` varchar(255) NOT NULL,
  `muc_phat_min` decimal(15,2) DEFAULT NULL,
  `muc_phat_max` decimal(15,2) DEFAULT NULL,
  `hinh_thuc_phat` varchar(100) DEFAULT NULL,
  `thoi_han_tuoc` int(11) DEFAULT NULL,
  `mo_ta` text DEFAULT NULL,
  `trang_thai` varchar(20) NOT NULL DEFAULT 'Đang áp dụng'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `loai_vi_pham`
--

INSERT INTO `loai_vi_pham` (`ma_loi`, `ten_loi`, `muc_phat_min`, `muc_phat_max`, `hinh_thuc_phat`, `thoi_han_tuoc`, `mo_ta`, `trang_thai`) VALUES
('LVP001', 'Ô tô chạy quá tốc độ quy định', 850000.00, 1000000.00, 'Phạt tiền', 0, 'Điều khiển ô tô vượt quá tốc độ cho phép ở mức thấp.', 'Đang áp dụng'),
('LVP002', 'Ô tô không chấp hành tín hiệu đèn giao thông', 18000000.00, 20000000.00, 'Phạt tiền, trừ điểm giấy phép lái xe', 0, 'Điều khiển ô tô vượt đèn đỏ tại nút giao.', 'Đang áp dụng'),
('LVP003', 'Ô tô đi không đúng làn đường quy định', 4000000.00, 6000000.00, 'Phạt tiền, trừ điểm giấy phép lái xe', 0, 'Điều khiển ô tô đi sai làn đường tại khu vực đô thị.', 'Đang áp dụng'),
('LVP004', 'Ô tô vi phạm nồng độ cồn mức thấp', 6000000.00, 8000000.00, 'Phạt tiền, trừ điểm giấy phép lái xe', 0, 'Kết quả kiểm tra nồng độ cồn thuộc mức thấp trong dữ liệu giả lập.', 'Đang áp dụng'),
('LVP005', 'Xe máy chạy quá tốc độ quy định', 400000.00, 600000.00, 'Phạt tiền', 0, 'Điều khiển xe máy vượt quá tốc độ cho phép ở mức thấp.', 'Đang áp dụng'),
('LVP006', 'Xe máy không chấp hành tín hiệu đèn giao thông', 4000000.00, 6000000.00, 'Phạt tiền, trừ điểm giấy phép lái xe', 0, 'Điều khiển xe máy vượt đèn đỏ tại nút giao.', 'Đang áp dụng'),
('LVP007', 'Xe máy đi không đúng làn đường quy định', 600000.00, 800000.00, 'Phạt tiền', 0, 'Điều khiển xe máy đi sai làn đường.', 'Đang áp dụng'),
('LVP008', 'Người điều khiển xe máy không đội mũ bảo hiểm', 400000.00, 600000.00, 'Phạt tiền', 0, 'Không đội mũ bảo hiểm khi điều khiển xe máy.', 'Đang áp dụng');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phuong_tien`
--

CREATE TABLE `phuong_tien` (
  `ma_xe` varchar(20) NOT NULL,
  `bien_so` varchar(20) NOT NULL,
  `loai_xe` varchar(50) NOT NULL,
  `hang_xe` varchar(50) DEFAULT NULL,
  `mau_xe` varchar(30) DEFAULT NULL,
  `so_khung` varchar(50) DEFAULT NULL,
  `so_may` varchar(50) DEFAULT NULL,
  `ma_chu_xe` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phuong_tien`
--

INSERT INTO `phuong_tien` (`ma_xe`, `bien_so`, `loai_xe`, `hang_xe`, `mau_xe`, `so_khung`, `so_may`, `ma_chu_xe`) VALUES
('XE001', '30A-123.45', 'Ô tô', 'Toyota', 'Trắng', 'RL4XXXXXXXX000001', '2ZRXXXXXXXX000001', 'CX001'),
('XE002', '30A-678.90', 'Ô tô', 'Honda', 'Đen', 'RL4XXXXXXXX000002', 'L15XXXXXXXX000002', 'CX002'),
('XE003', '43A-246.80', 'Ô tô', 'Mazda', 'Đỏ', 'RL4XXXXXXXX000003', 'PEXXXXXXXXX000003', 'CX003'),
('XE004', '51K-135.79', 'Ô tô', 'Hyundai', 'Bạc', 'RL4XXXXXXXX000004', 'G4XXXXXXXXX000004', 'CX004'),
('XE005', '29H1-678.90', 'Xe máy', 'Honda', 'Xanh', 'RLHXXXXXXXX000005', 'JFXXXXXXXXX000005', 'CX005'),
('XE006', '59X3-246.80', 'Xe máy', 'Yamaha', 'Đen', 'RLHXXXXXXXX000006', 'G3XXXXXXXXX000006', 'CX006'),
('XE007', '65B1-135.79', 'Xe máy', 'Honda', 'Đỏ', 'RLHXXXXXXXX000007', 'JFXXXXXXXXX000007', 'CX007'),
('XE008', '50MD-123.45', 'Xe đạp điện', 'VinFast', 'Trắng', 'RLHXXXXXXXX000008', 'EVXXXXXXXXX000008', 'CX008'),
('XE009', '30A-456.78', 'Ô tô', 'Toyota', 'Đen', 'RL4XXXXXXXXX000009', '2ZRXXXXXXXXX000009', 'CX001'),
('XE010', '30A-789.01', 'Ô tô', 'Honda', 'Trắng', 'RL4XXXXXXXXX000010', 'L15XXXXXXXXX000010', 'CX002'),
('XE011', '43A-357.91', 'Ô tô', 'Mazda', 'Bạc', 'RL4XXXXXXXXX000011', 'PEXXXXXXXXXX000011', 'CX003'),
('XE012', '51K-246.80', 'Ô tô', 'Hyundai', 'Đỏ', 'RL4XXXXXXXXX000012', 'G4XXXXXXXXXX000012', 'CX004'),
('XE013', '29H1-579.13', 'Xe máy', 'Honda', 'Đen', 'RLHXXXXXXXXX000013', 'JFXXXXXXXXXX000013', 'CX005'),
('XE014', '59X3-468.02', 'Xe máy', 'Yamaha', 'Xanh', 'RLHXXXXXXXXX000014', 'G3XXXXXXXXXX000014', 'CX006'),
('XE015', '65B1-357.91', 'Xe máy', 'Honda', 'Trắng', 'RLHXXXXXXXXX000015', 'JFXXXXXXXXXX000015', 'CX007'),
('XE016', '50MD-246.80', 'Xe máy', 'VinFast', 'Đen', 'RLHXXXXXXXXX000016', 'EVXXXXXXXXXX000016', 'CX008');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tai_khoan`
--

CREATE TABLE `tai_khoan` (
  `ma_tai_khoan` varchar(20) NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `vai_tro` varchar(20) NOT NULL,
  `ma_chu_xe` varchar(20) DEFAULT NULL,
  `trang_thai` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tai_khoan`
--

INSERT INTO `tai_khoan` (`ma_tai_khoan`, `ten_dang_nhap`, `mat_khau`, `vai_tro`, `ma_chu_xe`, `trang_thai`) VALUES
('TK001', 'admin', 'password', 'admin', NULL, 'Đang hoạt động'),
('TK002', 'minhanh', 'password', 'user', 'CX001', 'Đang hoạt động'),
('TK003', 'thuha', 'password', 'user', 'CX002', 'Đang hoạt động'),
('TK004', 'quanghuy', 'password', 'user', 'CX003', 'Đang hoạt động'),
('TK005', 'ngoclan', 'password', 'user', 'CX004', 'Đang hoạt động'),
('TK006', 'thanhnam', 'password', 'user', 'CX005', 'Đang hoạt động'),
('TK007', 'thimai', 'password', 'user', 'CX006', 'Đang hoạt động'),
('TK008', 'duclong', 'password', 'user', 'CX007', 'Đang hoạt động');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vi_pham`
--

CREATE TABLE `vi_pham` (
  `ma_vi_pham` varchar(20) NOT NULL,
  `ma_xe` varchar(20) NOT NULL,
  `ma_loi` varchar(20) NOT NULL,
  `thoi_gian` datetime NOT NULL,
  `dia_diem` varchar(255) NOT NULL,
  `co_quan_phat_hien` varchar(150) DEFAULT NULL,
  `tinh_trang_xu_ly` varchar(30) DEFAULT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `ghi_chu` text DEFAULT NULL,
  `da_xoa` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vi_pham`
--

INSERT INTO `vi_pham` (`ma_vi_pham`, `ma_xe`, `ma_loi`, `thoi_gian`, `dia_diem`, `co_quan_phat_hien`, `tinh_trang_xu_ly`, `hinh_anh`, `ghi_chu`, `da_xoa`) VALUES
('VP001', 'XE001', 'LVP001', '2026-01-12 08:15:00', 'Đường Võ Chí Công, quận Tây Hồ, Hà Nội', 'Đội CSGT số 2 - Hà Nội', 'Đã xử lý', 'uploads/violations/VP001.jpg', 'Ghi nhận qua hệ thống camera giám sát.', 0),
('VP002', 'XE002', 'LVP002', '2026-02-03 17:42:00', 'Nút giao Nguyễn Trãi - Khuất Duy Tiến, Hà Nội', 'Đội CSGT số 7 - Hà Nội', 'Đã xử lý', 'uploads/violations/VP002.jpg', 'Phương tiện vượt đèn đỏ tại nút giao.', 0),
('VP003', 'XE003', 'LVP003', '2026-03-21 10:08:00', 'Đường Điện Biên Phủ, quận Thanh Khê, Đà Nẵng', 'Phòng CSGT Đà Nẵng', 'Đã xử lý', 'uploads/violations/VP003.jpg', 'Đi sai làn đường theo vạch kẻ đường.', 0),
('VP004', 'XE004', 'LVP004', '2026-04-10 22:30:00', 'Đường Quang Trung, quận Hà Đông, Hà Nội', 'Đội CSGT số 10 - Hà Nội', 'Chưa xử lý', 'uploads/violations/VP004.jpg', 'Vi phạm được ghi nhận trong đợt kiểm tra chuyên đề.', 0),
('VP005', 'XE005', 'LVP005', '2026-05-16 07:55:00', 'Đường Nguyễn Trãi, quận Thanh Xuân, Hà Nội', 'Đội CSGT số 7 - Hà Nội', 'Đã xử lý', 'uploads/violations/VP005.jpg', 'Chạy quá tốc độ theo dữ liệu camera.', 0),
('VP006', 'XE006', 'LVP006', '2026-06-28 19:12:00', 'Đường Lê Duẩn, quận Ninh Kiều, Cần Thơ', 'Phòng CSGT Cần Thơ', 'Chờ nộp phạt', 'uploads/violations/VP006.jpg', 'Vượt đèn đỏ tại nút giao có camera.', 0),
('VP007', 'XE007', 'LVP007', '2026-07-09 14:25:00', 'Đường Điện Biên Phủ, Quận 3, TP. Hồ Chí Minh', 'Đội CSGT Bàn Cờ', 'Đã xử lý', 'uploads/violations/VP007.jpg', 'Đi sai làn đường trong khu vực đô thị.', 0),
('VP008', 'XE008', 'LVP008', '2026-08-19 16:40:00', 'Đường Võ Văn Ngân, TP. Thủ Đức, TP. Hồ Chí Minh', 'Đội CSGT Thủ Đức', 'Chưa xử lý', NULL, 'Hồ sơ đang chờ xác minh.', 0),
('VP009', 'XE009', 'LVP003', '2026-09-10 08:25:00', 'Đường Nguyễn Trãi, quận Thanh Xuân, Hà Nội', 'Đội CSGT số 7 - Hà Nội', 'Đã xử lý', 'uploads/violations/VP009.jpg', 'Đi sai làn đường theo vạch kẻ đường.', 0),
('VP010', 'XE009', 'LVP001', '2026-10-02 17:50:00', 'Đường Võ Chí Công, quận Tây Hồ, Hà Nội', 'Đội CSGT số 2 - Hà Nội', 'Chưa xử lý', 'uploads/violations/VP010.jpg', 'Chạy quá tốc độ theo dữ liệu camera.', 0),
('VP011', 'XE010', 'LVP002', '2026-09-14 12:10:00', 'Nút giao Nguyễn Trãi - Khuất Duy Tiến, Hà Nội', 'Đội CSGT số 7 - Hà Nội', 'Đã xử lý', 'uploads/violations/VP011.jpg', 'Phương tiện vượt đèn đỏ tại nút giao.', 0),
('VP012', 'XE010', 'LVP003', '2026-10-05 09:35:00', 'Đường Trần Duy Hưng, quận Cầu Giấy, Hà Nội', 'Đội CSGT số 6 - Hà Nội', 'Chưa xử lý', 'uploads/violations/VP012.jpg', 'Đi sai làn đường trong khu vực đô thị.', 0),
('VP013', 'XE011', 'LVP001', '2026-09-17 07:45:00', 'Đường Điện Biên Phủ, quận Thanh Khê, Đà Nẵng', 'Phòng CSGT Đà Nẵng', 'Đã xử lý', 'uploads/violations/VP013.jpg', 'Vượt quá tốc độ cho phép.', 0),
('VP014', 'XE011', 'LVP004', '2026-10-08 22:15:00', 'Đường 2 Tháng 9, quận Hải Châu, Đà Nẵng', 'Phòng CSGT Đà Nẵng', 'Chưa xử lý', 'uploads/violations/VP014.jpg', 'Vi phạm nồng độ cồn theo dữ liệu kiểm tra.', 0),
('VP015', 'XE012', 'LVP002', '2026-09-20 18:05:00', 'Đường Quang Trung, quận Hà Đông, Hà Nội', 'Đội CSGT số 10 - Hà Nội', 'Đã xử lý', 'uploads/violations/VP015.jpg', 'Không chấp hành tín hiệu đèn giao thông.', 0),
('VP016', 'XE012', 'LVP003', '2026-10-11 15:20:00', 'Đường Tố Hữu, quận Hà Đông, Hà Nội', 'Đội CSGT số 10 - Hà Nội', 'Chưa xử lý', 'uploads/violations/VP016.jpg', 'Đi không đúng làn đường quy định.', 0),
('VP017', 'XE013', 'LVP005', '2026-09-23 08:40:00', 'Phố Trần Phú, Hà Đông, Hà Nội', 'Đội CSGT Hà Đông', 'Đã xử lý', 'uploads/violations/VP017.jpg', 'Xe máy chạy quá tốc độ theo dữ liệu camera.', 0),
('VP018', 'XE013', 'LVP006', '2026-10-14 19:05:00', 'Đường Lê Duẩn, quận Hoàn Kiếm, Hà Nội', 'Đội CSGT số 1 - Hà Nội', 'Chờ nộp phạt', 'uploads/violations/VP018.jpg', 'Xe máy vượt đèn đỏ tại nút giao.', 0),
('VP019', 'XE014', 'LVP007', '2026-09-26 14:30:00', 'Đường Lê Duẩn, quận Ninh Kiều, Cần Thơ', 'Phòng CSGT Cần Thơ', 'Đã xử lý', 'uploads/violations/VP019.jpg', 'Đi sai làn đường theo vạch chỉ dẫn.', 0),
('VP020', 'XE014', 'LVP008', '2026-10-17 07:55:00', 'Đường 30 Tháng 4, quận Ninh Kiều, Cần Thơ', 'Phòng CSGT Cần Thơ', 'Chưa xử lý', 'uploads/violations/VP020.jpg', 'Người điều khiển xe máy không đội mũ bảo hiểm.', 0),
('VP021', 'XE015', 'LVP005', '2026-09-29 09:15:00', 'Đường Điện Biên Phủ, quận 3, TP. Hồ Chí Minh', 'Đội CSGT Bàn Cờ', 'Đã xử lý', 'uploads/violations/VP021.jpg', 'Xe máy chạy quá tốc độ quy định.', 0),
('VP022', 'XE015', 'LVP006', '2026-10-20 20:10:00', 'Đường Võ Văn Ngân, TP. Thủ Đức, TP. Hồ Chí Minh', 'Đội CSGT Thủ Đức', 'Chờ nộp phạt', 'uploads/violations/VP022.jpg', 'Không chấp hành tín hiệu đèn giao thông.', 0),
('VP023', 'XE016', 'LVP007', '2026-10-01 16:45:00', 'Đường Lê Hồng Phong, Hải Phòng', 'Phòng CSGT Hải Phòng', 'Đã xử lý', 'uploads/violations/VP023.jpg', 'Đi không đúng làn đường quy định.', 0),
('VP024', 'XE016', 'LVP008', '2026-10-23 08:05:00', 'Đường Tô Hiệu, Hải Phòng', 'Phòng CSGT Hải Phòng', 'Chưa xử lý', NULL, 'Người điều khiển xe không đội mũ bảo hiểm.', 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `xu_ly_vi_pham`
--

CREATE TABLE `xu_ly_vi_pham` (
  `ma_xu_ly` varchar(20) NOT NULL,
  `ma_vi_pham` varchar(20) NOT NULL,
  `so_tien_phat` decimal(15,2) NOT NULL,
  `trang_thai_thanh_toan` varchar(30) NOT NULL,
  `ngay_xu_ly` date DEFAULT NULL,
  `han_nop_phat` date DEFAULT NULL,
  `ngay_nop_phat` date DEFAULT NULL,
  `hinh_thuc_thanh_toan` varchar(50) DEFAULT NULL,
  `ghi_chu` text DEFAULT NULL,
  `trang_thai_khieu_nai` enum('Không khiếu nại','Đang khiếu nại','Chấp nhận khiếu nại','Từ chối') NOT NULL DEFAULT 'Không khiếu nại',
  `ly_do_khieu_nai` text DEFAULT NULL,
  `duong_dan_minh_chung` varchar(255) DEFAULT NULL,
  `ngay_khieu_nai` datetime DEFAULT NULL,
  `ngay_phan_hoi` datetime DEFAULT NULL,
  `admin_phan_hoi` text DEFAULT NULL,
  `trang_thai_chot_nguoi_dung` enum('Chưa xác nhận','Chấp nhận nộp phạt') NOT NULL DEFAULT 'Chưa xác nhận',
  `ngay_chot_nguoi_dung` datetime DEFAULT NULL,
  `so_tien_thuc_te` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `xu_ly_vi_pham`
--

INSERT INTO `xu_ly_vi_pham` (`ma_xu_ly`, `ma_vi_pham`, `so_tien_phat`, `trang_thai_thanh_toan`, `ngay_xu_ly`, `han_nop_phat`, `ngay_nop_phat`, `hinh_thuc_thanh_toan`, `ghi_chu`, `trang_thai_khieu_nai`, `ly_do_khieu_nai`, `duong_dan_minh_chung`, `ngay_khieu_nai`, `ngay_phan_hoi`, `admin_phan_hoi`, `trang_thai_chot_nguoi_dung`, `ngay_chot_nguoi_dung`, `so_tien_thuc_te`) VALUES
('XL001', 'VP001', 900000.00, 'Đã thanh toán', '2026-01-20', '2026-02-19', '2026-01-25', 'Chuyển khoản', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL002', 'VP002', 18000000.00, 'Đã thanh toán', '2026-02-12', '2026-03-14', '2026-02-18', 'Nộp trực tuyến', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL003', 'VP003', 5000000.00, 'Đã thanh toán', '2026-03-29', '2026-04-28', '2026-04-02', 'Chuyển khoản', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL004', 'VP004', 7000000.00, 'Chưa thanh toán', '2026-04-18', '2026-05-18', NULL, NULL, 'Đã lập hồ sơ, đang chờ người vi phạm nộp phạt.', 'Đang khiếu nại', 'ko chap nhan', NULL, '2026-11-04 18:29:07', NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL005', 'VP005', 500000.00, 'Đã thanh toán', '2026-05-22', '2026-06-21', '2026-05-25', 'Nộp trực tiếp', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL006', 'VP006', 4500000.00, 'Đã thanh toán', '2026-07-02', '2026-08-01', '2026-11-05', 'Chuyển khoản mô phỏng', 'Đã gửi thông báo xử lý vi phạm.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-11-05 01:42:09', 4713750.00),
('XL007', 'VP007', 700000.00, 'Đã thanh toán', '2026-07-15', '2026-08-14', '2026-07-19', 'Chuyển khoản', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL009', 'VP009', 4500000.00, 'Đã thanh toán', '2026-09-11', '2026-10-11', '2026-09-20', 'Chuyển khoản', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-09-18 10:00:00', 4500000.00),
('XL010', 'VP010', 900000.00, 'Chưa thanh toán', '2026-10-03', '2026-11-02', NULL, NULL, 'Đã lập hồ sơ, chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL011', 'VP011', 19000000.00, 'Đã thanh toán', '2026-09-15', '2026-10-15', '2026-09-25', 'Nộp trực tuyến', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-09-22 11:30:00', 19000000.00),
('XL012', 'VP012', 5000000.00, 'Chưa thanh toán', '2026-10-06', '2026-11-05', NULL, NULL, 'Hồ sơ đang chờ xem xét khiếu nại.', 'Đang khiếu nại', 'Tôi đề nghị kiểm tra lại hình ảnh camera của phương tiện.', NULL, '2026-11-04 18:29:07', NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL013', 'VP013', 900000.00, 'Đã thanh toán', '2026-09-18', '2026-10-18', '2026-09-28', 'Chuyển khoản', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-09-25 09:15:00', 900000.00),
('XL014', 'VP014', 7000000.00, 'Chưa thanh toán', '2026-10-09', '2026-11-08', NULL, NULL, 'Chờ người vi phạm xác nhận quyết định.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL015', 'VP015', 19000000.00, 'Đã thanh toán', '2026-09-21', '2026-10-21', '2026-10-01', 'Nộp trực tiếp', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-09-28 15:20:00', 19000000.00),
('XL016', 'VP016', 5000000.00, 'Chờ thanh toán', '2026-10-12', '2026-11-11', NULL, NULL, 'Đã lập hồ sơ, đang chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-11-04 09:00:00', 5000000.00),
('XL017', 'VP017', 500000.00, 'Đã thanh toán', '2026-09-24', '2026-10-24', '2026-10-02', 'Chuyển khoản', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-09-30 12:45:00', 500000.00),
('XL018', 'VP018', 5000000.00, 'Chưa thanh toán', '2026-10-15', '2026-11-14', NULL, NULL, 'Đã lập hồ sơ, chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL019', 'VP019', 700000.00, 'Đã thanh toán', '2026-09-27', '2026-10-27', '2026-10-05', 'Nộp trực tuyến', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-10-02 10:10:00', 700000.00),
('XL020', 'VP020', 500000.00, 'Chưa thanh toán', '2026-10-18', '2026-11-17', NULL, NULL, 'Đã lập hồ sơ, chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL021', 'VP021', 500000.00, 'Đã thanh toán', '2026-09-30', '2026-10-30', '2026-10-08', 'Chuyển khoản', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-10-05 08:30:00', 500000.00),
('XL022', 'VP022', 5000000.00, 'Chưa thanh toán', '2026-10-21', '2026-11-20', NULL, NULL, 'Đã lập hồ sơ, chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL),
('XL023', 'VP023', 700000.00, 'Đã thanh toán', '2026-10-02', '2026-11-01', '2026-10-10', 'Nộp trực tiếp', 'Đã hoàn tất nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chấp nhận nộp phạt', '2026-10-07 14:00:00', 700000.00),
('XL024', 'VP024', 500000.00, 'Chưa thanh toán', '2026-10-24', '2026-11-23', NULL, NULL, 'Đã lập hồ sơ, chờ người vi phạm nộp phạt.', 'Không khiếu nại', NULL, NULL, NULL, NULL, NULL, 'Chưa xác nhận', NULL, NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chu_xe`
--
ALTER TABLE `chu_xe`
  ADD PRIMARY KEY (`ma_chu_xe`),
  ADD UNIQUE KEY `cccd` (`cccd`);

--
-- Chỉ mục cho bảng `giao_dich_thanh_toan`
--
ALTER TABLE `giao_dich_thanh_toan`
  ADD PRIMARY KEY (`ma_giao_dich`),
  ADD UNIQUE KEY `ma_xu_ly` (`ma_xu_ly`),
  ADD KEY `idx_giao_dich_ngay_thanh_toan` (`ngay_thanh_toan`);

--
-- Chỉ mục cho bảng `loai_vi_pham`
--
ALTER TABLE `loai_vi_pham`
  ADD PRIMARY KEY (`ma_loi`);

--
-- Chỉ mục cho bảng `phuong_tien`
--
ALTER TABLE `phuong_tien`
  ADD PRIMARY KEY (`ma_xe`),
  ADD UNIQUE KEY `bien_so` (`bien_so`),
  ADD KEY `fk_phuong_tien_chu_xe` (`ma_chu_xe`),
  ADD KEY `idx_phuong_tien_loai_xe` (`loai_xe`);

--
-- Chỉ mục cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD PRIMARY KEY (`ma_tai_khoan`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`),
  ADD UNIQUE KEY `ma_chu_xe` (`ma_chu_xe`);

--
-- Chỉ mục cho bảng `vi_pham`
--
ALTER TABLE `vi_pham`
  ADD PRIMARY KEY (`ma_vi_pham`),
  ADD KEY `fk_vi_pham_loai` (`ma_loi`),
  ADD KEY `idx_vi_pham_ma_xe_thoi_gian` (`ma_xe`,`thoi_gian`),
  ADD KEY `idx_vi_pham_da_xoa` (`da_xoa`);

--
-- Chỉ mục cho bảng `xu_ly_vi_pham`
--
ALTER TABLE `xu_ly_vi_pham`
  ADD PRIMARY KEY (`ma_xu_ly`),
  ADD UNIQUE KEY `ma_vi_pham` (`ma_vi_pham`),
  ADD KEY `idx_xu_ly_trang_thai_khieu_nai` (`trang_thai_khieu_nai`);

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `giao_dich_thanh_toan`
--
ALTER TABLE `giao_dich_thanh_toan`
  ADD CONSTRAINT `fk_giao_dich_xu_ly` FOREIGN KEY (`ma_xu_ly`) REFERENCES `xu_ly_vi_pham` (`ma_xu_ly`);

--
-- Các ràng buộc cho bảng `phuong_tien`
--
ALTER TABLE `phuong_tien`
  ADD CONSTRAINT `fk_phuong_tien_chu_xe` FOREIGN KEY (`ma_chu_xe`) REFERENCES `chu_xe` (`ma_chu_xe`);

--
-- Các ràng buộc cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD CONSTRAINT `fk_tai_khoan_chu_xe` FOREIGN KEY (`ma_chu_xe`) REFERENCES `chu_xe` (`ma_chu_xe`);

--
-- Các ràng buộc cho bảng `vi_pham`
--
ALTER TABLE `vi_pham`
  ADD CONSTRAINT `fk_vi_pham_loai` FOREIGN KEY (`ma_loi`) REFERENCES `loai_vi_pham` (`ma_loi`),
  ADD CONSTRAINT `fk_vi_pham_phuong_tien` FOREIGN KEY (`ma_xe`) REFERENCES `phuong_tien` (`ma_xe`);

--
-- Các ràng buộc cho bảng `xu_ly_vi_pham`
--
ALTER TABLE `xu_ly_vi_pham`
  ADD CONSTRAINT `fk_xu_ly_vi_pham` FOREIGN KEY (`ma_vi_pham`) REFERENCES `vi_pham` (`ma_vi_pham`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
