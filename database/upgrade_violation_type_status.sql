USE viphamgiaothong;

-- Chạy một lần trên database hiện có để hỗ trợ ngừng áp dụng loại vi phạm đã được dùng.
ALTER TABLE LOAI_VI_PHAM
    ADD COLUMN trang_thai VARCHAR(20) NOT NULL DEFAULT 'Đang áp dụng';
