<?php
declare(strict_types=1);

// Thư mục models chứa truy vấn MySQL; lớp này đọc danh mục mức phạt và tìm vi phạm bằng PDO.
require_once __DIR__ . '/../config/database.php';

final class ViolationRepository
{
    private const PLATE_SQL = "UPPER(REPLACE(REPLACE(REPLACE(pt.bien_so, ' ', ''), '-', ''), '.', ''))";

    /** Lấy danh mục lỗi vi phạm và mức phạt tham khảo để hiển thị. */
    public function findViolationTypes(): array
    {
        $pdo = databaseConnection();
        $statement = $pdo->query(
            "SELECT ma_loi, ten_loi, muc_phat_min, muc_phat_max, hinh_thuc_phat, thoi_han_tuoc, mo_ta
             FROM LOAI_VI_PHAM
             WHERE trang_thai = 'Đang áp dụng'
             ORDER BY ma_loi ASC"
        );
        return $statement->fetchAll();
    }

    /** Đếm số hồ sơ vi phạm khớp biển số đã chuẩn hóa và loại phương tiện. */
    public function countByPlateAndType(string $normalizedPlate, string $vehicleType): int
    {
        $pdo = databaseConnection();
        $sql = 'SELECT COUNT(*)
                FROM PHUONG_TIEN pt
                INNER JOIN VI_PHAM vp ON vp.ma_xe = pt.ma_xe
                WHERE ' . self::PLATE_SQL . ' = :bien_so
                  AND vp.da_xoa = 0
                  AND pt.loai_xe = :loai_xe';

        $statement = $pdo->prepare($sql);
        $statement->execute([
            'bien_so' => $normalizedPlate,
            'loai_xe' => $vehicleType,
        ]);

        return (int)$statement->fetchColumn();
    }

    /** Lấy một trang kết quả tra cứu bằng PDO prepared statement. */
    public function findByPlateAndType(string $normalizedPlate, string $vehicleType, int $limit, int $offset): array
    {
        $pdo = databaseConnection();
        $sql = "SELECT pt.bien_so, pt.loai_xe, vp.thoi_gian, vp.dia_diem,
                       lvp.ten_loi AS hanh_vi, xl.ma_xu_ly
                FROM PHUONG_TIEN pt
                INNER JOIN VI_PHAM vp ON vp.ma_xe = pt.ma_xe
                LEFT JOIN LOAI_VI_PHAM lvp ON lvp.ma_loi = vp.ma_loi
                LEFT JOIN XU_LY_VI_PHAM xl ON xl.ma_vi_pham = vp.ma_vi_pham
                WHERE " . self::PLATE_SQL . " = :bien_so
                  AND vp.da_xoa = 0
                  AND pt.loai_xe = :loai_xe
                ORDER BY vp.thoi_gian DESC
                LIMIT :limit OFFSET :offset";

        $statement = $pdo->prepare($sql);
        $statement->bindValue(':bien_so', $normalizedPlate, PDO::PARAM_STR);
        $statement->bindValue(':loai_xe', $vehicleType, PDO::PARAM_STR);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}
