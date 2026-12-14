USE viphamgiaothong;

-- Chạy một lần trên database đã có bảng XU_LY_VI_PHAM.
ALTER TABLE XU_LY_VI_PHAM
    ADD COLUMN trang_thai_khieu_nai ENUM('Không khiếu nại', 'Đang khiếu nại', 'Chấp nhận khiếu nại', 'Từ chối') NOT NULL DEFAULT 'Không khiếu nại',
    ADD COLUMN ly_do_khieu_nai TEXT NULL,
    ADD COLUMN duong_dan_minh_chung VARCHAR(255) NULL,
    ADD COLUMN ngay_khieu_nai DATETIME NULL,
    ADD COLUMN ngay_phan_hoi DATETIME NULL,
    ADD COLUMN admin_phan_hoi TEXT NULL,
    ADD COLUMN trang_thai_chot_nguoi_dung ENUM('Chưa xác nhận', 'Chấp nhận nộp phạt') NOT NULL DEFAULT 'Chưa xác nhận',
    ADD COLUMN ngay_chot_nguoi_dung DATETIME NULL,
    ADD COLUMN so_tien_thuc_te DECIMAL(15,2) NULL,
    ADD INDEX idx_xu_ly_trang_thai_khieu_nai (trang_thai_khieu_nai);