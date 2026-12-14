<?php
declare(strict_types=1);

// Cấu hình chung của ứng dụng: tên website, loại phương tiện, phân trang và tỷ lệ lãi.
const APP_NAME = 'Cổng tra cứu vi phạm giao thông';
const VEHICLE_TYPES = ['Ô tô', 'Xe máy', 'Xe đạp điện'];
const RESULTS_PER_PAGE = 10;
const DAILY_LATE_RATE = 0.0005; // 0,05% mỗi ngày
