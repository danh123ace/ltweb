<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class FineWorkflowController
{
    /** Lấy các hồ sơ vi phạm của chủ xe đang đăng nhập. */
    public function userCases(string $ownerId): array
    {
        $pdo = databaseConnection();
        $statement = $pdo->prepare($this->caseSelect() . ' WHERE vp.da_xoa = 0 AND pt.ma_chu_xe = :owner_id ORDER BY vp.thoi_gian DESC');
        $statement->execute(['owner_id' => $ownerId]);
        return $statement->fetchAll();
    }

    /** Đếm số phương tiện thuộc về một chủ xe. */
    public function userVehicleCount(string $ownerId): int
    {
        $statement = databaseConnection()->prepare('SELECT COUNT(*) FROM PHUONG_TIEN WHERE ma_chu_xe = :owner_id');
        $statement->execute(['owner_id' => $ownerId]);
        return (int)$statement->fetchColumn();
    }

    /** Lấy danh sách phương tiện của chủ xe để hiển thị trong hồ sơ cá nhân. */
    public function userVehicles(string $ownerId): array
    {
        $statement = databaseConnection()->prepare(
            'SELECT ma_xe, bien_so, loai_xe, hang_xe, mau_xe FROM PHUONG_TIEN WHERE ma_chu_xe = :owner_id ORDER BY bien_so'
        );
        $statement->execute(['owner_id' => $ownerId]);
        return $statement->fetchAll();
    }

    /** Lấy tổng số chủ xe và phương tiện phục vụ dashboard Admin. */
    public function adminEntityCounts(): array
    {
        $row = databaseConnection()->query(
            'SELECT (SELECT COUNT(*) FROM CHU_XE) AS owners, (SELECT COUNT(*) FROM PHUONG_TIEN) AS vehicles'
        )->fetch();
        return ['owners' => (int)($row['owners'] ?? 0), 'vehicles' => (int)($row['vehicles'] ?? 0)];
    }

    /** Lấy toàn bộ hồ sơ cho Admin, tùy chọn lọc các hồ sơ đang khiếu nại. */
    public function adminCases(string $filter): array
    {
        $pdo = databaseConnection();
        $sql = $this->caseSelect();
        $sql .= ' WHERE vp.da_xoa = 0';
        if ($filter === 'complaints') {
            $sql .= " AND xl.trang_thai_khieu_nai = 'Đang khiếu nại'";
        }
        $sql .= ' ORDER BY vp.thoi_gian DESC';
        return $pdo->query($sql)->fetchAll();
    }

    /** Tạo phần SELECT/JOIN dùng chung để truy vấn thông tin vi phạm và xử lý. */
    private function caseSelect(): string
    {
        return "SELECT xl.ma_xu_ly, xl.so_tien_phat, xl.trang_thai_thanh_toan,
                       xl.ngay_xu_ly, xl.han_nop_phat, xl.ngay_nop_phat,
                       xl.trang_thai_khieu_nai, xl.ly_do_khieu_nai, xl.duong_dan_minh_chung,
                       xl.ngay_khieu_nai, xl.ngay_phan_hoi, xl.admin_phan_hoi,
                       xl.trang_thai_chot_nguoi_dung, xl.ngay_chot_nguoi_dung, xl.so_tien_thuc_te,
                       gt.ma_giao_dich, gt.phuong_thuc AS phuong_thuc_giao_dich, gt.ngay_thanh_toan AS thoi_gian_giao_dich,
                       vp.ma_vi_pham, vp.ma_xe, vp.ma_loi, vp.thoi_gian, vp.dia_diem,
                       vp.co_quan_phat_hien, vp.tinh_trang_xu_ly, vp.hinh_anh, vp.ghi_chu,
                       pt.bien_so, pt.loai_xe, lvp.ten_loi, cx.ho_ten AS ten_chu_xe
                FROM VI_PHAM vp
                INNER JOIN PHUONG_TIEN pt ON pt.ma_xe = vp.ma_xe
                LEFT JOIN LOAI_VI_PHAM lvp ON lvp.ma_loi = vp.ma_loi
                LEFT JOIN CHU_XE cx ON cx.ma_chu_xe = pt.ma_chu_xe
                LEFT JOIN XU_LY_VI_PHAM xl ON xl.ma_vi_pham = vp.ma_vi_pham
                LEFT JOIN GIAO_DICH_THANH_TOAN gt ON gt.ma_xu_ly = xl.ma_xu_ly";
    }

    /** Chốt số tiền User đồng ý nộp, lưu số tiền thực tế và chuyển sang chờ thanh toán. */
    public function acceptPayment(string $caseId, string $ownerId): float
    {
        $pdo = databaseConnection();
        $pdo->beginTransaction();
        try {
            $case = $this->ownedCaseForUpdate($pdo, $caseId, $ownerId);/**Hàm này nối hồ sơ xử lý với vi phạm và phương tiện, rồi yêu cầu cả mã hồ sơ lẫn ma_chu_xe phải khớp */
            $this->assertPayable($case);/**từ chối thanh toán */
            $amount = calculateLateFee((float)$case['so_tien_phat'], $case['han_nop_phat'], DAILY_LATE_RATE)['total'];

            $update = $pdo->prepare(
                "UPDATE XU_LY_VI_PHAM
                 SET trang_thai_chot_nguoi_dung = 'Chấp nhận nộp phạt',
                     ngay_chot_nguoi_dung = NOW(),
                     so_tien_thuc_te = :amount,
                     trang_thai_thanh_toan = 'Chờ thanh toán'
                 WHERE ma_xu_ly = :case_id"
            );
            $update->execute(['amount' => $amount, 'case_id' => $caseId]);
            $pdo->commit();  /**hàm trả số tiền đã chốt về index.php. */
            return $amount;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    /** Ghi nhận thanh toán đã chọn, tạo mã giao dịch và cập nhật trạng thái hồ sơ. */
    public function completeSimulatedPayment(string $caseId, string $ownerId, string $method): array
    {
        $allowedMethods = ['Thanh toán online', 'Thanh toán trực tiếp'];
        if (!in_array($method, $allowedMethods, true)) {
            throw new RuntimeException('Phương thức thanh toán không hợp lệ.');
        }

        $pdo = databaseConnection();
        $pdo->beginTransaction();
        try {
            $case = $this->ownedCaseForUpdate($pdo, $caseId, $ownerId);
            if (isPaidStatus($case['trang_thai_thanh_toan'] ?? null, $case['ngay_nop_phat'] ?? null)) {
                throw new RuntimeException('Khoản phạt này đã được thanh toán.');
            }
            if (($case['trang_thai_chot_nguoi_dung'] ?? '') !== 'Chấp nhận nộp phạt'
                || in_array(($case['trang_thai_khieu_nai'] ?? ''), ['Đang khiếu nại', 'Chấp nhận khiếu nại'], true)) {
                throw new RuntimeException('Hãy chấp nhận khoản phạt và đảm bảo hồ sơ không đang khiếu nại trước khi thanh toán.');
            }

            $amount = $case['so_tien_thuc_te'] !== null
                ? (float)$case['so_tien_thuc_te']
                : calculateLateFee((float)$case['so_tien_phat'], $case['han_nop_phat'] ?? null, DAILY_LATE_RATE)['total'];
            if ($amount <= 0) {
                throw new RuntimeException('Số tiền thanh toán không hợp lệ.');
            }

            $reference = 'GD' . date('YmdHis') . strtoupper(bin2hex(random_bytes(4)));
            $insert = $pdo->prepare(
                "INSERT INTO GIAO_DICH_THANH_TOAN
                    (ma_giao_dich, ma_xu_ly, so_tien, phuong_thuc, trang_thai, ngay_thanh_toan)
                 VALUES (:reference, :case_id, :amount, :method, 'Thành công', NOW())"
            );
            $insert->execute(['reference' => $reference, 'case_id' => $caseId, 'amount' => $amount, 'method' => $method]);

            $update = $pdo->prepare(
                "UPDATE XU_LY_VI_PHAM
                 SET so_tien_thuc_te = :amount,
                     trang_thai_thanh_toan = 'Đã thanh toán',
                     ngay_nop_phat = CURDATE(),
                     hinh_thuc_thanh_toan = :method
                 WHERE ma_xu_ly = :case_id"
            );
            $update->execute(['amount' => $amount, 'method' => $method, 'case_id' => $caseId]);
            $pdo->commit();
            return ['amount' => $amount, 'reference' => $reference];
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    /** Gửi khiếu nại của chủ xe, lưu lý do/tệp minh chứng và chuyển trạng thái chờ duyệt. */
    public function submitComplaint(string $caseId, string $ownerId, string $reason, ?array $upload): void
    {
        $reason = trim($reason);
        if ($reason === '' || strlen($reason) > 20000) {
            throw new RuntimeException('Vui lòng nhập lý do khiếu nại (tối đa 20.000 ký tự).');
        }

        $pdo = databaseConnection();
        $pdo->beginTransaction();
        $storedPath = null;
        try {
            $case = $this->ownedCaseForUpdate($pdo, $caseId, $ownerId);
            $this->assertPayable($case);
            if (!in_array(($case['trang_thai_khieu_nai'] ?? ''), ['Không khiếu nại', 'Từ chối'], true)) {
                throw new RuntimeException('Hồ sơ này đã có khiếu nại hoặc đã được xem xét.');
            }
            if ($upload !== null && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $storedPath = $this->storeEvidence($upload);
            }

            $update = $pdo->prepare(
                "UPDATE XU_LY_VI_PHAM
                 SET trang_thai_khieu_nai = 'Đang khiếu nại',
                     ly_do_khieu_nai = :reason,
                     duong_dan_minh_chung = :evidence,
                     ngay_khieu_nai = NOW(),
                     admin_phan_hoi = NULL,
                     ngay_phan_hoi = NULL
                 WHERE ma_xu_ly = :case_id"
            );
            $update->execute(['reason' => $reason, 'evidence' => $storedPath, 'case_id' => $caseId]);
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($storedPath !== null) {
                $this->deleteEvidence($storedPath);
            }
            throw $exception;
        }
    }

    /** Admin chấp nhận hoặc từ chối khiếu nại và lưu phản hồi vào hồ sơ. */
    public function reviewComplaint(string $caseId, string $decision, string $adminResponse): void
    {
        if (!in_array($decision, ['accept', 'reject'], true)) {
            throw new RuntimeException('Lựa chọn xử lý khiếu nại không hợp lệ.');
        }
        $pdo = databaseConnection();
        $pdo->beginTransaction();
        try {
            $select = $pdo->prepare('SELECT * FROM XU_LY_VI_PHAM WHERE ma_xu_ly = :case_id FOR UPDATE');
            $select->execute(['case_id' => $caseId]);
            $case = $select->fetch();
            if (!$case || $case['trang_thai_khieu_nai'] !== 'Đang khiếu nại') {
                throw new RuntimeException('Không tìm thấy khiếu nại đang chờ duyệt.');
            }

            if ($decision === 'accept') {
                $update = $pdo->prepare(
                    "UPDATE XU_LY_VI_PHAM
                     SET trang_thai_khieu_nai = 'Chấp nhận khiếu nại',
                         admin_phan_hoi = :response,
                         ngay_phan_hoi = NOW(),
                         so_tien_thuc_te = 0,
                         trang_thai_thanh_toan = 'Đã hủy'
                     WHERE ma_xu_ly = :case_id"
                );
            } else {
                $update = $pdo->prepare(
                    "UPDATE XU_LY_VI_PHAM
                     SET trang_thai_khieu_nai = 'Từ chối',
                         admin_phan_hoi = :response,
                         ngay_phan_hoi = NOW(),
                         so_tien_thuc_te = NULL
                     WHERE ma_xu_ly = :case_id"
                );
            }
            $update->execute(['response' => trim($adminResponse), 'case_id' => $caseId]);
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    /** Kiểm tra đường dẫn an toàn và trả về file minh chứng có thể tải. */
    public function evidencePath(string $caseId): ?string
    {
        $statement = databaseConnection()->prepare(
            'SELECT duong_dan_minh_chung FROM XU_LY_VI_PHAM WHERE ma_xu_ly = :case_id'
        );
        $statement->execute(['case_id' => $caseId]);
        $relative = $statement->fetchColumn();
        if (!is_string($relative) || $relative === '') {
            return null;
        }

        $root = dirname(__DIR__, 2);
        $base = realpath($root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'evidence');
        $path = realpath($root . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relative));
        if ($base === false || $path === false || strpos($path, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($path)) {
            return null;
        }
        return $path;
    }

    /** Lấy khóa hồ sơ thuộc chủ xe và khóa dòng để tránh cập nhật đồng thời sai lệch. */
    private function ownedCaseForUpdate(PDO $pdo, string $caseId, string $ownerId): array
    {
        $statement = $pdo->prepare(
            'SELECT xl.* FROM XU_LY_VI_PHAM xl
             INNER JOIN VI_PHAM vp ON vp.ma_vi_pham = xl.ma_vi_pham
             INNER JOIN PHUONG_TIEN pt ON pt.ma_xe = vp.ma_xe
             WHERE xl.ma_xu_ly = :case_id AND pt.ma_chu_xe = :owner_id AND vp.da_xoa = 0
             FOR UPDATE'
        );
        $statement->execute(['case_id' => $caseId, 'owner_id' => $ownerId]);
        $case = $statement->fetch();
        if (!$case) {
            throw new RuntimeException('Không tìm thấy hồ sơ thuộc tài khoản của bạn.');
        }
        return $case;
    }

    /** Chặn chốt tiền/khiếu nại nếu hồ sơ đã thanh toán hoặc không còn hợp lệ. */
    private function assertPayable(array $case): void
    {
        if (isPaidStatus($case['trang_thai_thanh_toan'] ?? null, $case['ngay_nop_phat'] ?? null)
            || ($case['trang_thai_khieu_nai'] ?? '') === 'Đang khiếu nại'
            || ($case['trang_thai_khieu_nai'] ?? '') === 'Chấp nhận khiếu nại'
            || ($case['trang_thai_chot_nguoi_dung'] ?? '') === 'Chấp nhận nộp phạt') {
            throw new RuntimeException('Hồ sơ này không còn ở trạng thái có thể chốt hoặc khiếu nại.');
        }
    }

    /** Kiểm tra MIME/dung lượng và lưu tệp minh chứng với tên ngẫu nhiên. */
    private function storeEvidence(array $upload): string
    {
        if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Tệp minh chứng tải lên không hợp lệ.');
        }
        if ((int)($upload['size'] ?? 0) < 1 || (int)$upload['size'] > 5 * 1024 * 1024 || !is_uploaded_file((string)$upload['tmp_name'])) {
            throw new RuntimeException('Minh chứng phải nhỏ hơn 5 MB.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file((string)$upload['tmp_name']);
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
        if (!isset($extensions[$mime])) {
            throw new RuntimeException('Chỉ nhận minh chứng JPG, PNG hoặc PDF.');
        }

        $root = dirname(__DIR__, 2);
        $directory = $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'evidence';
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException('Không thể tạo thư mục lưu minh chứng.');
        }
        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        if (!move_uploaded_file((string)$upload['tmp_name'], $directory . DIRECTORY_SEPARATOR . $filename)) {
            throw new RuntimeException('Không thể lưu tệp minh chứng.');
        }
        return 'storage/evidence/' . $filename;
    }

    /** Xóa tệp minh chứng tạm nếu giao dịch gửi khiếu nại thất bại. */
    private function deleteEvidence(string $relative): void
    {
        $root = dirname(__DIR__, 2);
        $path = $root . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relative);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
