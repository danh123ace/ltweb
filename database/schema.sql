-- Thư mục database chứa SQL tạo schema, nâng cấp cấu trúc và dữ liệu mẫu của ứng dụng.
CREATE DATABASE IF NOT EXISTS viphamgiaothong
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE viphamgiaothong;

CREATE TABLE IF NOT EXISTS CHU_XE (
    ma_chu_xe VARCHAR(20) PRIMARY KEY,
    ho_ten VARCHAR(100) NOT NULL,
    cccd VARCHAR(12) NOT NULL UNIQUE,
    ngay_sinh DATE NULL,
    gioi_tinh VARCHAR(10) NULL,
    so_dien_thoai VARCHAR(15) NULL,
    email VARCHAR(100) NULL,
    dia_chi VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS TAI_KHOAN (
    ma_tai_khoan VARCHAR(20) PRIMARY KEY,
    ten_dang_nhap VARCHAR(50) NOT NULL UNIQUE,
    mat_khau VARCHAR(255) NOT NULL,
    vai_tro VARCHAR(20) NOT NULL,
    ma_chu_xe VARCHAR(20) NULL UNIQUE,
    trang_thai VARCHAR(20) NOT NULL,
    CONSTRAINT fk_tai_khoan_chu_xe FOREIGN KEY (ma_chu_xe)
        REFERENCES CHU_XE(ma_chu_xe)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS PHUONG_TIEN (
    ma_xe VARCHAR(20) PRIMARY KEY,
    bien_so VARCHAR(20) NOT NULL UNIQUE,
    loai_xe VARCHAR(50) NOT NULL,
    hang_xe VARCHAR(50) NULL,
    mau_xe VARCHAR(30) NULL,
    so_khung VARCHAR(50) NULL,
    so_may VARCHAR(50) NULL,
    ma_chu_xe VARCHAR(20) NULL,
    CONSTRAINT fk_phuong_tien_chu_xe FOREIGN KEY (ma_chu_xe)
        REFERENCES CHU_XE(ma_chu_xe),
    INDEX idx_phuong_tien_loai_xe (loai_xe)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS LOAI_VI_PHAM (
    ma_loi VARCHAR(20) PRIMARY KEY,
    ten_loi VARCHAR(255) NOT NULL,
    muc_phat_min DECIMAL(15,2) NULL,
    muc_phat_max DECIMAL(15,2) NULL,
    hinh_thuc_phat VARCHAR(100) NULL,
    thoi_han_tuoc INT NULL,
    mo_ta TEXT NULL,
    trang_thai VARCHAR(20) NOT NULL DEFAULT 'Đang áp dụng'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS VI_PHAM (
    ma_vi_pham VARCHAR(20) PRIMARY KEY,
    ma_xe VARCHAR(20) NOT NULL,
    ma_loi VARCHAR(20) NOT NULL,
    thoi_gian DATETIME NOT NULL,
    dia_diem VARCHAR(255) NOT NULL,
    co_quan_phat_hien VARCHAR(150) NULL,
    tinh_trang_xu_ly VARCHAR(30) NULL,
    hinh_anh VARCHAR(255) NULL,
    ghi_chu TEXT NULL,
    da_xoa TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_vi_pham_phuong_tien FOREIGN KEY (ma_xe)
        REFERENCES PHUONG_TIEN(ma_xe),
    CONSTRAINT fk_vi_pham_loai FOREIGN KEY (ma_loi)
        REFERENCES LOAI_VI_PHAM(ma_loi),
    INDEX idx_vi_pham_ma_xe_thoi_gian (ma_xe, thoi_gian)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS XU_LY_VI_PHAM (
    ma_xu_ly VARCHAR(20) PRIMARY KEY,
    ma_vi_pham VARCHAR(20) NOT NULL UNIQUE,
    so_tien_phat DECIMAL(15,2) NOT NULL,
    trang_thai_thanh_toan VARCHAR(30) NOT NULL,
    ngay_xu_ly DATE NULL,
    han_nop_phat DATE NULL,
    ngay_nop_phat DATE NULL,
    hinh_thuc_thanh_toan VARCHAR(50) NULL,
    ghi_chu TEXT NULL,
    CONSTRAINT fk_xu_ly_vi_pham FOREIGN KEY (ma_vi_pham)
        REFERENCES VI_PHAM(ma_vi_pham)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
