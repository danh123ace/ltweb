<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/** CRUD chủ xe; chỉ cho xóa khi chưa phát sinh xe hoặc tài khoản liên kết. */
final class OwnerRepository
{
    public function findAll(): array
    {
        return databaseConnection()->query(
            'SELECT c.ma_chu_xe, c.ho_ten, c.cccd, c.ngay_sinh, c.gioi_tinh, c.so_dien_thoai,
                    c.email, c.dia_chi, COUNT(DISTINCT x.ma_xe) AS so_phuong_tien
             FROM CHU_XE c LEFT JOIN PHUONG_TIEN x ON x.ma_chu_xe=c.ma_chu_xe
             GROUP BY c.ma_chu_xe, c.ho_ten, c.cccd, c.ngay_sinh, c.gioi_tinh,
                      c.so_dien_thoai, c.email, c.dia_chi ORDER BY c.ma_chu_xe ASC'
        )->fetchAll();
    }

    public function save(?string $ownerId, array $input): string
    {
        $name = trim((string)($input['ho_ten'] ?? ''));
        $cccd = trim((string)($input['cccd'] ?? ''));
        $birthDate = trim((string)($input['ngay_sinh'] ?? ''));
        $gender = trim((string)($input['gioi_tinh'] ?? ''));
        $phone = trim((string)($input['so_dien_thoai'] ?? ''));
        $email = trim((string)($input['email'] ?? ''));
        $address = trim((string)($input['dia_chi'] ?? ''));

        if ($name === '' || mb_strlen($name) > 100 || !preg_match('/^\d{12}$/', $cccd)) {
            throw new RuntimeException('Họ tên không được để trống và CCCD phải gồm đúng 12 chữ số.');
        }
        if ($birthDate !== '' && !$this->validDate($birthDate)) {
            throw new RuntimeException('Ngày sinh không hợp lệ.');
        }
        if ($gender !== '' && !in_array($gender, ['Nam', 'Nữ', 'Khác'], true)) {
            throw new RuntimeException('Vui lòng chọn giới tính hợp lệ.');
        }
        if ($phone !== '' && (!preg_match('/^[0-9+() .-]{7,15}$/', $phone))) {
            throw new RuntimeException('Số điện thoại không hợp lệ.');
        }
        if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100)) {
            throw new RuntimeException('Email không hợp lệ.');
        }
        if (mb_strlen($address) > 255) {
            throw new RuntimeException('Địa chỉ không được vượt quá 255 ký tự.');
        }

        $pdo = databaseConnection();
        $params = [':ho_ten'=>$name, ':cccd'=>$cccd, ':ngay_sinh'=>$birthDate ?: null,
            ':gioi_tinh'=>$gender ?: null, ':so_dien_thoai'=>$phone ?: null,
            ':email'=>$email ?: null, ':dia_chi'=>$address ?: null];
        if ($ownerId === null || $ownerId === '') {
            $ownerId = $this->nextId($pdo);
            $params[':ma_chu_xe'] = $ownerId;
            $sql = 'INSERT INTO CHU_XE (ma_chu_xe, ho_ten, cccd, ngay_sinh, gioi_tinh, so_dien_thoai, email, dia_chi)
                    VALUES (:ma_chu_xe, :ho_ten, :cccd, :ngay_sinh, :gioi_tinh, :so_dien_thoai, :email, :dia_chi)';
        } else {
            $params[':ma_chu_xe'] = $ownerId;
            $sql = 'UPDATE CHU_XE SET ho_ten=:ho_ten, cccd=:cccd, ngay_sinh=:ngay_sinh,
                    gioi_tinh=:gioi_tinh, so_dien_thoai=:so_dien_thoai, email=:email, dia_chi=:dia_chi
                    WHERE ma_chu_xe=:ma_chu_xe';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute($params);
        if ($statement->rowCount() === 0 && !$this->exists($pdo, $ownerId)) {
            throw new RuntimeException('Không tìm thấy chủ xe cần cập nhật.');
        }
        return $ownerId;
    }

    public function remove(string $ownerId): void
    {
        $pdo = databaseConnection();
        foreach ([['PHUONG_TIEN', 'phương tiện'], ['TAI_KHOAN', 'tài khoản']] as [$table, $label]) {
            $statement = $pdo->prepare("SELECT COUNT(*) FROM {$table} WHERE ma_chu_xe=:id");
            $statement->execute([':id'=>$ownerId]);
            if ((int)$statement->fetchColumn() > 0) {
                throw new RuntimeException("Chủ xe đang có {$label} liên kết nên không thể xóa.");
            }
        }
        $delete = $pdo->prepare('DELETE FROM CHU_XE WHERE ma_chu_xe=:id');
        $delete->execute([':id'=>$ownerId]);
        if ($delete->rowCount() === 0) {
            throw new RuntimeException('Không tìm thấy chủ xe cần xóa.');
        }
    }

    private function nextId(PDO $pdo): string
    {
        $rows = $pdo->query("SELECT ma_chu_xe FROM CHU_XE WHERE ma_chu_xe REGEXP '^CX[0-9]+$'")->fetchAll(PDO::FETCH_COLUMN);
        $max = 0;
        foreach ($rows as $id) { $max = max($max, (int)substr((string)$id, 2)); }
        do { $candidate = 'CX' . str_pad((string)++$max, 3, '0', STR_PAD_LEFT); }
        while ($this->exists($pdo, $candidate));
        return $candidate;
    }

    private function exists(PDO $pdo, string $id): bool
    {
        $statement = $pdo->prepare('SELECT 1 FROM CHU_XE WHERE ma_chu_xe=:id');
        $statement->execute([':id'=>$id]);
        return (bool)$statement->fetchColumn();
    }

    private function validDate(string $date): bool
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date && $parsed <= new DateTimeImmutable('today');
    }
}