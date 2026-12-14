<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/** Truy vấn và quản lý danh mục loại vi phạm/mức phạt dành cho Admin. */
final class ViolationTypeRepository
{
    /** Lấy cả loại đang áp dụng và đã ngừng để Admin quản lý/khôi phục. */
    public function findAll(): array
    {
        $statement = databaseConnection()->query(
            "SELECT ma_loi, ten_loi, muc_phat_min, muc_phat_max, hinh_thuc_phat,
                    thoi_han_tuoc, mo_ta, trang_thai
             FROM LOAI_VI_PHAM
             ORDER BY ma_loi ASC"
        );

        return $statement->fetchAll();
    }

    /** Thêm loại mới hoặc cập nhật nội dung và trạng thái của loại hiện có. */
    public function save(?string $typeId, array $input): string
    {
        $data = $this->validate($input);
        $pdo = databaseConnection();

        if ($typeId === null || $typeId === '') {
            $typeId = $this->nextTypeId($pdo);
            $statement = $pdo->prepare(
                'INSERT INTO LOAI_VI_PHAM
                    (ma_loi, ten_loi, muc_phat_min, muc_phat_max, hinh_thuc_phat, thoi_han_tuoc, mo_ta, trang_thai)
                 VALUES (:ma_loi, :ten_loi, :muc_phat_min, :muc_phat_max, :hinh_thuc_phat, :thoi_han_tuoc, :mo_ta, :trang_thai)'
            );
            $statement->execute($data + ['ma_loi' => $typeId]);
            return $typeId;
        }

        $statement = $pdo->prepare(
            'UPDATE LOAI_VI_PHAM
             SET ten_loi = :ten_loi,
                 muc_phat_min = :muc_phat_min,
                 muc_phat_max = :muc_phat_max,
                 hinh_thuc_phat = :hinh_thuc_phat,
                 thoi_han_tuoc = :thoi_han_tuoc,
                 mo_ta = :mo_ta,
                 trang_thai = :trang_thai
             WHERE ma_loi = :ma_loi'
        );
        $statement->execute($data + ['ma_loi' => $typeId]);
        if ($statement->rowCount() === 0 && !$this->exists($pdo, $typeId)) {
            throw new RuntimeException('Không tìm thấy loại vi phạm cần cập nhật.');
        }

        return $typeId;
    }

    /** Xóa hẳn loại chưa được dùng; nếu đã gắn với vi phạm thì chỉ ngừng áp dụng. */
    public function remove(string $typeId): string
    {
        $pdo = databaseConnection();
        $pdo->beginTransaction();
        try {
            $check = $pdo->prepare('SELECT ma_loi FROM LOAI_VI_PHAM WHERE ma_loi = :ma_loi FOR UPDATE');
            $check->execute(['ma_loi' => $typeId]);
            if (!$check->fetchColumn()) {
                throw new RuntimeException('Không tìm thấy loại vi phạm cần xóa.');
            }

            $usage = $pdo->prepare('SELECT COUNT(*) FROM VI_PHAM WHERE ma_loi = :ma_loi');
            $usage->execute(['ma_loi' => $typeId]);
            if ((int)$usage->fetchColumn() > 0) {
                $update = $pdo->prepare("UPDATE LOAI_VI_PHAM SET trang_thai = 'Ngừng áp dụng' WHERE ma_loi = :ma_loi");
                $update->execute(['ma_loi' => $typeId]);
                $pdo->commit();
                return 'deactivated';
            }

            $delete = $pdo->prepare('DELETE FROM LOAI_VI_PHAM WHERE ma_loi = :ma_loi');
            $delete->execute(['ma_loi' => $typeId]);
            $pdo->commit();
            return 'deleted';
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    /** Chuẩn hóa và kiểm tra các trường trước khi ghi database. */
    private function validate(array $input): array
    {
        $name = trim((string)($input['ten_loi'] ?? ''));
        $minimum = trim((string)($input['muc_phat_min'] ?? ''));
        $maximum = trim((string)($input['muc_phat_max'] ?? ''));
        $form = trim((string)($input['hinh_thuc_phat'] ?? ''));
        $days = trim((string)($input['thoi_han_tuoc'] ?? ''));
        $description = trim((string)($input['mo_ta'] ?? ''));
        $status = trim((string)($input['trang_thai'] ?? 'Đang áp dụng'));

        if ($name === '' || mb_strlen($name, 'UTF-8') > 255) {
            throw new RuntimeException('Tên lỗi là bắt buộc và tối đa 255 ký tự.');
        }
        foreach (['mức phạt thấp nhất' => $minimum, 'mức phạt cao nhất' => $maximum] as $label => $amount) {
            if ($amount !== '' && (!is_numeric($amount) || (float)$amount < 0)) {
                throw new RuntimeException('Giá trị ' . $label . ' phải là số không âm.');
            }
        }
        if ($minimum !== '' && $maximum !== '' && (float)$minimum > (float)$maximum) {
            throw new RuntimeException('Mức phạt thấp nhất không được lớn hơn mức phạt cao nhất.');
        }
        if ($days !== '' && (!ctype_digit($days) || (int)$days > 2147483647)) {
            throw new RuntimeException('Thời hạn tước GPLX phải là số ngày nguyên không âm.');
        }
        if (!in_array($status, ['Đang áp dụng', 'Ngừng áp dụng'], true)) {
            throw new RuntimeException('Trạng thái loại vi phạm không hợp lệ.');
        }

        return [
            'ten_loi' => $name,
            'muc_phat_min' => $minimum === '' ? null : (float)$minimum,
            'muc_phat_max' => $maximum === '' ? null : (float)$maximum,
            'hinh_thuc_phat' => $form === '' ? null : $form,
            'thoi_han_tuoc' => $days === '' ? null : (int)$days,
            'mo_ta' => $description === '' ? null : $description,
            'trang_thai' => $status,
        ];
    }

    /** Sinh mã LVP tăng dần theo các mã dạng LVP001 đang có trong danh mục. */
    private function nextTypeId(PDO $pdo): string
    {
        $ids = $pdo->query('SELECT ma_loi FROM LOAI_VI_PHAM')->fetchAll(PDO::FETCH_COLUMN);
        $maximum = 0;
        foreach ($ids as $id) {
            if (preg_match('/^LVP(\d+)$/i', (string)$id, $matches) === 1) {
                $maximum = max($maximum, (int)$matches[1]);
            }
        }
        return 'LVP' . str_pad((string)($maximum + 1), 3, '0', STR_PAD_LEFT);
    }

    /** Kiểm tra mã có tồn tại, dùng để phân biệt cập nhật không đổi với mã sai. */
    private function exists(PDO $pdo, string $typeId): bool
    {
        $statement = $pdo->prepare('SELECT 1 FROM LOAI_VI_PHAM WHERE ma_loi = :ma_loi');
        $statement->execute(['ma_loi' => $typeId]);
        return (bool)$statement->fetchColumn();
    }
}
