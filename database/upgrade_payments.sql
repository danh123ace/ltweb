USE viphamgiaothong;

-- Chạy một lần sau khi bảng XU_LY_VI_PHAM đã được tạo.
CREATE TABLE IF NOT EXISTS GIAO_DICH_THANH_TOAN (
    ma_giao_dich VARCHAR(40) PRIMARY KEY,
    ma_xu_ly VARCHAR(20) NOT NULL UNIQUE,
    so_tien DECIMAL(15,2) NOT NULL,
    phuong_thuc VARCHAR(50) NOT NULL,
    trang_thai VARCHAR(30) NOT NULL,
    ngay_thanh_toan DATETIME NOT NULL,
    CONSTRAINT fk_giao_dich_xu_ly FOREIGN KEY (ma_xu_ly)
        REFERENCES XU_LY_VI_PHAM(ma_xu_ly),
    INDEX idx_giao_dich_ngay_thanh_toan (ngay_thanh_toan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
