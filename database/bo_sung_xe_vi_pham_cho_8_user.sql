USE viphamgiaothong;

-- XE001-XE008 trong dữ liệu hiện có lần lượt thuộc CX001-CX008.
-- Script này chỉ thêm XE009-XE016, mỗi chủ xe thêm đúng 1 phương tiện.
-- Chạy sau schema.sql và upgrade_payments.sql.
-- Sau đó chạy bo_sung_vi_pham_cho_8_xe.sql để thêm vi phạm và hồ sơ xử lý.

START TRANSACTION;

-- Dọn các bản ghi do phiên bản script bổ sung cũ tạo ra, nếu có.
DELETE FROM GIAO_DICH_THANH_TOAN
WHERE ma_xu_ly IN ('XL009','XL010','XL011','XL012','XL013','XL014','XL015','XL016',
                   'XL017','XL018','XL019','XL020','XL021','XL022','XL023','XL024');
DELETE FROM XU_LY_VI_PHAM
WHERE ma_xu_ly IN ('XL009','XL010','XL011','XL012','XL013','XL014','XL015','XL016',
                   'XL017','XL018','XL019','XL020','XL021','XL022','XL023','XL024')
   OR ma_xu_ly LIKE 'BSXL%';
DELETE FROM VI_PHAM
WHERE ma_vi_pham IN ('VP009','VP010','VP011','VP012','VP013','VP014','VP015','VP016',
                     'VP017','VP018','VP019','VP020','VP021','VP022','VP023','VP024')
   OR ma_vi_pham LIKE 'BSVP%';
DELETE FROM PHUONG_TIEN
WHERE ma_xe IN ('XE009','XE010','XE011','XE012','XE013','XE014','XE015','XE016')
   OR ma_xe LIKE 'BSXE%';

INSERT INTO PHUONG_TIEN
(ma_xe, bien_so, loai_xe, hang_xe, mau_xe, so_khung, so_may, ma_chu_xe)
VALUES
('XE009', '30A-456.78', 'Ô tô', 'Toyota', 'Đen',   'RL4XXXXXXXXX000009', '2ZRXXXXXXXXX000009', 'CX001'),
('XE010', '30A-789.01', 'Ô tô', 'Honda',  'Trắng', 'RL4XXXXXXXXX000010', 'L15XXXXXXXXX000010', 'CX002'),
('XE011', '43A-357.91', 'Ô tô', 'Mazda',  'Bạc',   'RL4XXXXXXXXX000011', 'PEXXXXXXXXXX000011', 'CX003'),
('XE012', '51K-246.80', 'Ô tô', 'Hyundai','Đỏ',    'RL4XXXXXXXXX000012', 'G4XXXXXXXXXX000012', 'CX004'),
('XE013', '29H1-579.13','Xe máy','Honda', 'Đen',   'RLHXXXXXXXXX000013', 'JFXXXXXXXXXX000013', 'CX005'),
('XE014', '59X3-468.02','Xe máy','Yamaha','Xanh',  'RLHXXXXXXXXX000014', 'G3XXXXXXXXXX000014', 'CX006'),
('XE015', '65B1-357.91','Xe máy','Honda', 'Trắng', 'RLHXXXXXXXXX000015', 'JFXXXXXXXXXX000015', 'CX007'),
('XE016', '50MD-246.80','Xe máy','VinFast','Đen',  'RLHXXXXXXXXX000016', 'EVXXXXXXXXXX000016', 'CX008');

COMMIT;
