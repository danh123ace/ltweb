<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/ViolationRepository.php';

final class ViolationController
{
    /** Kiểm tra dữ liệu tra cứu, chuẩn hóa biển số, gọi repository và trả dữ liệu cho view. */
    public function search(array $query): array
    {
        $searched = isset($query['bien_so']) || isset($query['loai_xe']);
        $plateInput = trim((string)($query['bien_so'] ?? ''));
        $vehicleType = trim((string)($query['loai_xe'] ?? ''));
        $requestedPage = filter_var($query['page'] ?? 1, FILTER_VALIDATE_INT);
        $page = $requestedPage !== false && $requestedPage > 0 ? $requestedPage : 1;
        $violations = [];
        $totalViolations = 0;
        $totalPages = 1;
        $error = '';

        if ($searched) {
            if ($plateInput === '') {
                $error = 'Vui lòng nhập biển kiểm soát để tra cứu.';
            } elseif (!isValidPlateInput($plateInput)) {
                $error = 'Biển kiểm soát có ký tự không hợp lệ. Vui lòng nhập chữ cái, chữ số, dấu chấm hoặc dấu gạch ngang.';
            } elseif (!in_array($vehicleType, VEHICLE_TYPES, true)) {
                $error = 'Vui lòng chọn loại phương tiện.';
            } else {
                try {
                    $repository = new ViolationRepository();
                    $normalizedPlate = normalizePlate($plateInput);
                    $totalViolations = $repository->countByPlateAndType($normalizedPlate, $vehicleType);
                    $totalPages = max(1, (int)ceil($totalViolations / RESULTS_PER_PAGE));
                    $page = min($page, $totalPages);
                    $violations = $repository->findByPlateAndType(
                        $normalizedPlate,
                        $vehicleType,
                        RESULTS_PER_PAGE,
                        ($page - 1) * RESULTS_PER_PAGE
                    );
                } catch (PDOException $exception) {
                    error_log('Tra cứu vi phạm: ' . $exception->getMessage());
                    $error = 'Hiện chưa thể kết nối dữ liệu. Vui lòng kiểm tra cấu hình cơ sở dữ liệu.';
                }
            }
        }

        return compact('searched', 'plateInput', 'vehicleType', 'violations', 'totalViolations', 'page', 'totalPages', 'error');
    }
}
