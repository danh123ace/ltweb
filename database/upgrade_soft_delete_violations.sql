-- Ẩn hồ sơ vi phạm khỏi các danh sách đang hoạt động nhưng vẫn giữ quyết định và giao dịch lịch sử.
ALTER TABLE VI_PHAM
    ADD COLUMN da_xoa TINYINT(1) NOT NULL DEFAULT 0 AFTER ghi_chu;

CREATE INDEX idx_vi_pham_da_xoa ON VI_PHAM (da_xoa);
