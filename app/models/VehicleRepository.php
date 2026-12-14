<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/functions.php';

/** CRUD phương tiện dành riêng cho khu vực quản trị. */
final class VehicleRepository
{
    public function findAll(): array
    {
        return databaseConnection()->query(
            'SELECT x.ma_xe, x.bien_so, x.loai_xe, x.hang_xe, x.mau_xe, x.so_khung, x.so_may,
                    x.ma_chu_xe, c.ho_ten AS ten_chu_xe
             FROM PHUONG_TIEN x LEFT JOIN CHU_XE c ON c.ma_chu_xe = x.ma_chu_xe
             ORDER BY x.ma_xe ASC'
        )->fetchAll();
    }

    public function findOwners(): array
    {
        return databaseConnection()->query('SELECT ma_chu_xe, ho_ten FROM CHU_XE ORDER BY ho_ten ASC')->fetchAll();
    }

    public function save(?string $vehicleId, array $input): string
    {
        $plate = strtoupper(trim((string)($input['bien_so'] ?? '')));
        $type = trim((string)($input['loai_xe'] ?? ''));
        $brand = trim((string)($input['hang_xe'] ?? ''));
        $color = trim((string)($input['mau_xe'] ?? ''));
        $vin = trim((string)($input['so_khung'] ?? ''));
        $engine = trim((string)($input['so_may'] ?? ''));
        $ownerId = trim((string)($input['ma_chu_xe'] ?? ''));

        if (!isValidPlateInput($plate) || $type === '' || mb_strlen($type) > 50) {
            throw new RuntimeException('Biển số hoặc loại phương tiện không hợp lệ.');
        }
        foreach ([$brand => 50, $color => 30, $vin => 50, $engine => 50] as $value => $maxLength) {
            if ($value !== '' && mb_strlen($value) > $maxLength) {
                throw new RuntimeException('Thông tin hãng xe, màu xe, số khung hoặc số máy quá dài.');
            }
        }
        $pdo = databaseConnection();
        if ($ownerId !== '' && !$this->ownerExists($pdo, $ownerId)) {
            throw new RuntimeException('Chủ xe được chọn không tồn tại.');
        }

        $params = [
            ':bien_so' => $plate, ':loai_xe' => $type, ':hang_xe' => $brand ?: null,
            ':mau_xe' => $color ?: null, ':so_khung' => $vin ?: null,
            ':so_may' => $engine ?: null, ':ma_chu_xe' => $ownerId ?: null,
        ];
        if ($vehicleId === null || $vehicleId === '') {
            $vehicleId = $this->nextId($pdo);
            $params[':ma_xe'] = $vehicleId;
            $sql = 'INSERT INTO PHUONG_TIEN (ma_xe, bien_so, loai_xe, hang_xe, mau_xe, so_khung, so_may, ma_chu_xe)
                    VALUES (:ma_xe, :bien_so, :loai_xe, :hang_xe, :mau_xe, :so_khung, :so_may, :ma_chu_xe)';
        } else {
            $params[':ma_xe'] = $vehicleId;
            $sql = 'UPDATE PHUONG_TIEN SET bien_so=:bien_so, loai_xe=:loai_xe, hang_xe=:hang_xe,
                    mau_xe=:mau_xe, so_khung=:so_khung, so_may=:so_may, ma_chu_xe=:ma_chu_xe WHERE ma_xe=:ma_xe';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute($params);
        if ($statement->rowCount() === 0 && $this->findById($pdo, $vehicleId) === null) {
            throw new RuntimeException('Không tìm thấy phương tiện cần cập nhật.');
        }
        return $vehicleId;
    }

    public function remove(string $vehicleId): void
    {
        $pdo = databaseConnection();
        $check = $pdo->prepare('SELECT COUNT(*) FROM VI_PHAM WHERE ma_xe = :id');
        $check->execute([':id' => $vehicleId]);
        if ((int)$check->fetchColumn() > 0) {
            throw new RuntimeException('Phương tiện đã có lịch sử vi phạm nên không thể xóa.');
        }
        $delete = $pdo->prepare('DELETE FROM PHUONG_TIEN WHERE ma_xe = :id');
        $delete->execute([':id' => $vehicleId]);
        if ($delete->rowCount() === 0) {
            throw new RuntimeException('Không tìm thấy phương tiện cần xóa.');
        }
    }

    private function nextId(PDO $pdo): string
    {
        $rows = $pdo->query("SELECT ma_xe FROM PHUONG_TIEN WHERE ma_xe REGEXP '^XE[0-9]+$'")->fetchAll(PDO::FETCH_COLUMN);
        $max = 0;
        foreach ($rows as $id) { $max = max($max, (int)substr((string)$id, 2)); }
        do { $candidate = 'XE' . str_pad((string)++$max, 3, '0', STR_PAD_LEFT); }
        while ($this->findById($pdo, $candidate) !== null);
        return $candidate;
    }

    private function ownerExists(PDO $pdo, string $id): bool
    {
        $statement = $pdo->prepare('SELECT 1 FROM CHU_XE WHERE ma_chu_xe = :id');
        $statement->execute([':id' => $id]);
        return (bool)$statement->fetchColumn();
    }

    private function findById(PDO $pdo, string $id): ?array
    {
        $statement = $pdo->prepare('SELECT ma_xe FROM PHUONG_TIEN WHERE ma_xe=:id');
        $statement->execute([':id' => $id]);
        return $statement->fetch() ?: null;
    }
}