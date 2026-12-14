<?php
declare(strict_types=1);

// Thư mục public là điểm vào web: chứa bộ điều phối request và các tài nguyên trình duyệt được phép truy cập.
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/models/ViolationRepository.php';
require_once __DIR__ . '/../app/models/ViolationTypeRepository.php';
require_once __DIR__ . '/../app/models/VehicleRepository.php';
require_once __DIR__ . '/../app/models/OwnerRepository.php';
require_once __DIR__ . '/../app/models/ViolationManagementRepository.php';
require_once __DIR__ . '/../app/controllers/ViolationController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/FineWorkflowController.php';

// LUỒNG KHỞI ĐỘNG: mở session để giữ đăng nhập, CSRF token và thông báo giữa các lần chuyển trang.
startAppSession();

// TẠO URL: xác định thư mục chạy để link trang và CSS đúng khi truy cập /b3LTW/ hoặc /b3LTW/public/.
$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$assetBase = rtrim($scriptDirectory, '/');
if (basename($assetBase) !== 'public') {
    $assetBase .= '/public';
}
$assetBase = $assetBase === '' ? '/public' : $assetBase;
$homeUrl = rtrim(dirname($assetBase), '/') . '/';
if ($homeUrl === '//') {
    $homeUrl = '/';
}
$loginUrl = $homeUrl . '?page=login';

$account = currentAccount();
$loginError = '';
$workflow = new FineWorkflowController();
// LUỒNG POST: chỉ đọc action khi form gửi POST; từng action dưới đây sẽ xử lý nghiệp vụ rồi chuyển hướng.
$requestAction = $_SERVER['REQUEST_METHOD'] === 'POST' ? (string)($_POST['action'] ?? '') : '';

if ($requestAction !== '') {
    // BẢO VỆ FORM: xác minh CSRF trước khi thực hiện bất kỳ thay đổi dữ liệu nào.
    verifyCsrfToken($_POST['csrf_token'] ?? null);
    try {
        // ĐĂNG NHẬP: xác thực tài khoản, tạo session; điều hướng admin đến dashboard, user đến hồ sơ.
        if ($requestAction === 'login') {
            $auth = new AuthController();
            if ($auth->authenticate((string)($_POST['ten_dang_nhap'] ?? ''), (string)($_POST['mat_khau'] ?? ''))) {
                $account = currentAccount();
                $destination = ($account['role'] ?? '') === 'admin' ? 'admin' : 'account';
                header('Location: ' . $homeUrl . '?page=' . $destination);
                exit;
            }
            $loginError = 'Tên đăng nhập hoặc mật khẩu không đúng, hoặc tài khoản đã bị khóa.';
        // ĐĂNG XUẤT: xóa session/cookie phiên rồi quay về trang tra cứu công khai.
        } elseif ($requestAction === 'logout') {
            (new AuthController())->logout();
            header('Location: ' . $homeUrl);
            exit;
        // CHỐT TIỀN: chỉ user mới được xác nhận khoản phạt của hồ sơ thuộc chủ xe trong session.
        } elseif ($requestAction === 'accept_fine') {
            requireRole('user', $loginUrl);
            $amount = $workflow->acceptPayment((string)($_POST['case_id'] ?? ''), (string)$account['owner_id']);
            setFlash('success', 'Đã ghi nhận chấp nhận nộp phạt. Tổng tiền được chốt lúc xác nhận: ' . formatMoney($amount) . '.');
            header('Location: ' . $homeUrl . '?page=user_violations');
            exit;
        // THANH TOÁN: kiểm tra user, hồ sơ và phương thức; ghi nhận giao dịch rồi quay lại lịch sử vi phạm.
        } elseif ($requestAction === 'complete_payment') {
            requireRole('user', $loginUrl);
            $payment = $workflow->completeSimulatedPayment(
                (string)($_POST['case_id'] ?? ''),
                (string)$account['owner_id'],
                (string)($_POST['payment_method'] ?? '')
            );
            setFlash('success', 'Thanh toán thành công ' . formatMoney((float)$payment['amount']) . '.');
            header('Location: ' . $homeUrl . '?page=user_violations');
            exit;
        // GỬI KHIẾU NẠI: lấy lý do và tệp minh chứng từ form, giao controller lưu hồ sơ khiếu nại.
        } elseif ($requestAction === 'submit_complaint') {
            requireRole('user', $loginUrl);
            $upload = isset($_FILES['evidence']) ? $_FILES['evidence'] : null;
            $workflow->submitComplaint((string)($_POST['case_id'] ?? ''), (string)$account['owner_id'], (string)($_POST['reason'] ?? ''), $upload);
            setFlash('success', 'Đã gửi khiếu nại. Hồ sơ đang chờ Admin xem xét.');
            header('Location: ' . $homeUrl . '?page=user_violations');
            exit;
        // DUYỆT KHIẾU NẠI: chỉ admin được chấp nhận/từ chối và lưu phản hồi vào hồ sơ.
        } elseif ($requestAction === 'review_complaint') {
            requireRole('admin', $loginUrl);
            $workflow->reviewComplaint((string)($_POST['case_id'] ?? ''), (string)($_POST['decision'] ?? ''), (string)($_POST['admin_response'] ?? ''));
            $decision = (string)($_POST['decision'] ?? '');
            setFlash('success', $decision === 'accept' ? 'Đã chấp nhận khiếu nại và hủy khoản phạt.' : 'Đã từ chối khiếu nại; khoản phạt được giữ nguyên.');
            header('Location: ' . $homeUrl . '?page=admin_complaints');
            exit;
        } elseif (in_array($requestAction, ['create_violation_type', 'update_violation_type', 'delete_violation_type'], true)) {
            // CRUD DANH MỤC LỖI: chỉ Admin được thêm/sửa/xóa mềm; repository kiểm tra dữ liệu và quan hệ khóa ngoại.
            requireRole('admin', $loginUrl);
            $typeRepository = new ViolationTypeRepository();
            if ($requestAction === 'create_violation_type') {
                $newTypeId = $typeRepository->save(null, $_POST);
                setFlash('success', 'Đã thêm loại vi phạm với mã ' . $newTypeId . '.');
            } elseif ($requestAction === 'update_violation_type') {
                $typeId = (string)($_POST['ma_loi'] ?? '');
                $typeRepository->save($typeId, $_POST);
                setFlash('success', 'Đã cập nhật loại vi phạm ' . $typeId . '.');
            } else {
                $result = $typeRepository->remove((string)($_POST['ma_loi'] ?? ''));
                setFlash('success', $result === 'deactivated'
                    ? 'Loại vi phạm đã được dùng; hệ thống chuyển sang Ngừng áp dụng để giữ lịch sử.'
                    : 'Đã xóa loại vi phạm chưa được sử dụng.');
            }
            header('Location: ' . $homeUrl . '?page=admin_types');
            exit;
        } elseif (in_array($requestAction, ['create_vehicle', 'update_vehicle', 'delete_vehicle'], true)) {
            // CRUD PHƯƠNG TIỆN: chỉ Admin được thêm/sửa/xóa; repository kiểm tra dữ liệu và khóa ngoại.
            requireRole('admin', $loginUrl);
            $repository = new VehicleRepository();
            if ($requestAction === 'create_vehicle') {
                $id = $repository->save(null, $_POST);
                setFlash('success', 'Đã thêm phương tiện với mã ' . $id . '.');
            } elseif ($requestAction === 'update_vehicle') {
                $id = (string)($_POST['ma_xe'] ?? '');
                $repository->save($id, $_POST);
                setFlash('success', 'Đã cập nhật phương tiện ' . $id . '.');
            } else {
                $repository->remove((string)($_POST['ma_xe'] ?? ''));
                setFlash('success', 'Đã xóa phương tiện.');
            }
            header('Location: ' . $homeUrl . '?page=admin_vehicles');
            exit;
        } elseif (in_array($requestAction, ['create_owner', 'update_owner', 'delete_owner'], true)) {
            // CRUD CHỦ XE: chỉ Admin được quản lý; không xóa khi chủ xe còn xe hoặc tài khoản liên kết.
            requireRole('admin', $loginUrl);
            $repository = new OwnerRepository();
            if ($requestAction === 'create_owner') {
                $id = $repository->save(null, $_POST);
                setFlash('success', 'Đã thêm chủ xe với mã ' . $id . '.');
            } elseif ($requestAction === 'update_owner') {
                $id = (string)($_POST['ma_chu_xe'] ?? '');
                $repository->save($id, $_POST);
                setFlash('success', 'Đã cập nhật chủ xe ' . $id . '.');
            } else {
                $repository->remove((string)($_POST['ma_chu_xe'] ?? ''));
                setFlash('success', 'Đã xóa chủ xe.');
            }
            header('Location: ' . $homeUrl . '?page=admin_owners');
            exit;
        } elseif (in_array($requestAction, ['create_violation', 'update_violation', 'delete_violation'], true)) {
            // CRUD HỒ SƠ VI PHẠM: chỉ Admin; repository khóa xóa/sửa khi đã có quyết định xử phạt.
            requireRole('admin', $loginUrl);
            $repository = new ViolationManagementRepository();
            if ($requestAction === 'create_violation') {
                $id = $repository->save(null, $_POST);
                setFlash('success', 'Đã tạo hồ sơ vi phạm ' . $id . '.');
            } elseif ($requestAction === 'update_violation') {
                $id = (string)($_POST['ma_vi_pham'] ?? '');
                $repository->save($id, $_POST);
                setFlash('success', 'Đã cập nhật hồ sơ vi phạm ' . $id . '.');
            } else {
                $repository->remove((string)($_POST['ma_vi_pham'] ?? ''));
                setFlash('success', 'Đã xóa hồ sơ vi phạm.');
            }
            header('Location: ' . $homeUrl . '?page=admin_cases');
            exit;
        } else {
            http_response_code(400);
            exit('Yêu cầu không hợp lệ.');
        }
    // LUỒNG LỖI: ghi chi tiết vào log máy chủ; thông báo an toàn được đưa vào flash rồi chuyển về trang phù hợp.
    } catch (Throwable $exception) {
        error_log('Xử lý tài khoản/vi phạm: ' . $exception->getMessage());
        $message = $exception instanceof PDOException
            ? 'Không thể xử lý yêu cầu lúc này. Vui lòng kiểm tra cấu hình cơ sở dữ liệu.'
            : ($exception instanceof RuntimeException ? $exception->getMessage() : 'Không thể xử lý yêu cầu lúc này.');
        if ($requestAction === 'login') {
            $loginError = $message;
        } else {
            setFlash('danger', $message);
            $destination = match (true) {
                $requestAction === 'review_complaint' => 'admin_complaints',
                in_array($requestAction, ['create_violation_type', 'update_violation_type', 'delete_violation_type'], true) => 'admin_types',
                in_array($requestAction, ['create_vehicle', 'update_vehicle', 'delete_vehicle'], true) => 'admin_vehicles',
                in_array($requestAction, ['create_owner', 'update_owner', 'delete_owner'], true) => 'admin_owners',
                in_array($requestAction, ['create_violation', 'update_violation', 'delete_violation'], true) => 'admin_cases',
                in_array($requestAction, ['accept_fine', 'complete_payment', 'submit_complaint'], true) => 'user_violations',
                default => 'account',
            };
            header('Location: ' . $homeUrl . '?page=' . $destination);
            exit;
        }
    }
}

// TẢI MINH CHỨNG: chỉ admin được tải; kiểm tra hồ sơ, đường dẫn và MIME trước khi gửi tệp về trình duyệt.
if (($_GET['action'] ?? '') === 'download_evidence') {
    requireRole('admin', $loginUrl);
    try {
        $path = $workflow->evidencePath((string)($_GET['case_id'] ?? ''));
        if ($path === null) {
            http_response_code(404);
            exit('Không tìm thấy minh chứng.');
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'application/octet-stream';
        if (!in_array($mime, ['image/jpeg', 'image/png', 'application/pdf'], true)) {
            http_response_code(415);
            exit('Loại tệp không được phép.');
        }
        header('Content-Type: ' . $mime);
        header('X-Content-Type-Options: nosniff');
        header('Content-Disposition: attachment; filename="minh-chung-' . preg_replace('/[^A-Za-z0-9_-]/', '', (string)($_GET['case_id'] ?? 'ho-so')) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    } catch (Throwable $exception) {
        error_log('Tải minh chứng: ' . $exception->getMessage());
        http_response_code(500);
        exit('Không thể tải minh chứng.');
    }
}

// ĐỊNH TUYẾN: ánh xạ page trên URL sang tiêu đề/giới thiệu dùng chung; page lạ quay về trang chủ.
$routes = [
    'home' => [
        'title' => 'Tra cứu phương tiện vi phạm giao thông',
        'eyebrow' => 'TRA CỨU THÔNG TIN',
        'description' => 'Nhập thông tin phương tiện để kiểm tra các vi phạm được ghi nhận trong hệ thống.',
    ],
    'about' => ['title' => 'Giới thiệu', 'eyebrow' => 'VỀ HỆ THỐNG', 'description' => 'Thông tin về chức năng và phạm vi dữ liệu của cổng tra cứu.'],
    'fines' => ['title' => 'Danh mục lỗi và mức phạt', 'eyebrow' => 'TRA CỨU QUY ĐỊNH', 'description' => ''],
    'contact' => ['title' => 'Liên hệ và góp ý', 'eyebrow' => 'KẾT NỐI VỚI CHÚNG TÔI', 'description' => 'Thông tin dành cho việc phản ánh và cập nhật dữ liệu hệ thống.'],
    'login' => ['title' => 'Đăng nhập', 'eyebrow' => 'TÀI KHOẢN', 'description' => 'Đăng nhập để xem hồ sơ và các chức năng theo vai trò.'],
    'account' => ['title' => 'Hồ sơ của tôi', 'eyebrow' => 'KHU VỰC CHỦ PHƯƠNG TIỆN', 'description' => 'Theo dõi vi phạm, tiền phạt và tình trạng khiếu nại.'],
    'admin' => ['title' => 'Quản trị vi phạm', 'eyebrow' => 'KHU VỰC CÁN BỘ XỬ LÝ', 'description' => 'Xem hồ sơ và xử lý các khiếu nại đang chờ.'],
    'user_violations' => ['title' => 'Lịch sử vi phạm', 'eyebrow' => 'HỒ SƠ CỦA TÔI', 'description' => 'Các vi phạm gắn với phương tiện của bạn.'],
    'admin_cases' => ['title' => 'Vi phạm & xử lý', 'eyebrow' => 'QUẢN TRỊ HỆ THỐNG', 'description' => 'Danh sách hồ sơ vi phạm trong hệ thống.'],
    'admin_complaints' => ['title' => 'Khiếu nại', 'eyebrow' => 'QUẢN TRỊ HỆ THỐNG', 'description' => 'Các hồ sơ khiếu nại đang chờ Admin xem xét.'],
    'admin_types' => ['title' => 'Quản lý lỗi và mức phạt', 'eyebrow' => 'QUẢN TRỊ DANH MỤC', 'description' => 'Thêm, cập nhật hoặc ngừng áp dụng loại vi phạm.'],
    'admin_vehicles' => ['title' => 'Quản lý phương tiện', 'eyebrow' => 'QUẢN TRỊ PHƯƠNG TIỆN', 'description' => 'Thêm, cập nhật và quản lý phương tiện trong hệ thống.'],
    'admin_owners' => ['title' => 'Quản lý chủ xe', 'eyebrow' => 'QUẢN TRỊ CHỦ XE', 'description' => 'Thêm, cập nhật và quản lý thông tin chủ phương tiện.'],
];
$activePage = (string)($_GET['page'] ?? 'home');
if (!array_key_exists($activePage, $routes)) {
    $activePage = 'home';
}
// PHÂN QUYỀN TRANG: hồ sơ cá nhân chỉ dành cho user; các trang quản trị chỉ dành cho admin.
if (in_array($activePage, ['account', 'user_violations'], true)) {
    requireRole('user', $loginUrl);
}
if (in_array($activePage, ['admin', 'admin_cases', 'admin_complaints', 'admin_types', 'admin_vehicles', 'admin_owners'], true)) {
    requireRole('admin', $loginUrl);
}
if ($activePage === 'login' && $account !== null) {
    $destination = ($account['role'] ?? '') === 'admin' ? 'admin' : 'account';
    header('Location: ' . $homeUrl . '?page=' . $destination);
    exit;
}

// CHUẨN BỊ DỮ LIỆU VIEW: khởi tạo biến mặc định để giao diện không gặp undefined khi không có dữ liệu/lỗi.
$pageTitle = $routes[$activePage]['title'];
$heroEyebrow = $routes[$activePage]['eyebrow'];
$heroDescription = $routes[$activePage]['description'];
$error = '';
$violationTypes = [];
$managedViolationTypes = [];
$managedVehicles = [];
$managedOwners = [];
$vehicleOwners = [];
$violationVehicles = [];
$violationTypesAdmin = [];
$accountError = '';
$adminError = '';
$userCases = [];
$userVehicles = [];
$userNotifications = [];
$adminCases = [];
$adminOutstanding = [];
$adminPayments = [];
$userMetrics = summarizeViolationCases([]);
$adminMetrics = summarizeViolationCases([]);
$userVehicleCount = 0;
$adminOwnerCount = 0;
$adminVehicleCount = 0;
$adminFilter = (($_GET['filter'] ?? '') === 'complaints') ? 'complaints' : 'all';
// LUỒNG DỮ LIỆU TRANG: tùy page, gọi controller/repository để lấy dữ liệu trước khi render giao diện.
if ($activePage === 'home') {
    // Tra cứu công khai: controller kiểm tra input, gọi repository tìm theo biển số và loại xe.
    $controller = new ViolationController();
    $pageData = $controller->search($_GET);
    extract($pageData, EXTR_SKIP);
} elseif ($activePage === 'fines') {
    // Danh mục lỗi: đọc các mức phạt từ LOAI_VI_PHAM để view fines.php hiển thị.
    try {
        $violationTypes = (new ViolationRepository())->findViolationTypes();
    } catch (PDOException $exception) {
        error_log('Tải danh mục vi phạm: ' . $exception->getMessage());
        $error = 'Hiện chưa thể tải danh mục. Vui lòng kiểm tra cấu hình cơ sở dữ liệu.';
    }
} elseif ($activePage === 'admin_types') {
    // Danh mục Admin: lấy mọi loại, kể cả loại đã ngừng áp dụng để có thể sửa hoặc kích hoạt lại.
    try {
        $managedViolationTypes = (new ViolationTypeRepository())->findAll();
    } catch (Throwable $exception) {
        error_log('Tải danh mục Admin: ' . $exception->getMessage());
        $adminError = 'Không thể tải danh mục loại vi phạm.';
    }
} elseif ($activePage === 'admin_vehicles') {
    try {
        $repository = new VehicleRepository();
        $managedVehicles = $repository->findAll();
        $vehicleOwners = $repository->findOwners();
    } catch (Throwable $exception) {
        error_log('Tải danh sách phương tiện: ' . $exception->getMessage());
        $adminError = 'Không thể tải danh sách phương tiện.';
    }
} elseif ($activePage === 'admin_owners') {
    try {
        $managedOwners = (new OwnerRepository())->findAll();
    } catch (Throwable $exception) {
        error_log('Tải danh sách chủ xe: ' . $exception->getMessage());
        $adminError = 'Không thể tải danh sách chủ xe.';
    }
} elseif (in_array($activePage, ['account', 'user_violations'], true)) {
    // Hồ sơ user: chỉ tải xe/vi phạm theo owner_id trong session; sau đó tổng hợp thống kê và thông báo.
    try {
        $userCases = $workflow->userCases((string)$account['owner_id']);
        $userVehicleCount = $workflow->userVehicleCount((string)$account['owner_id']);
        $userVehicles = $workflow->userVehicles((string)$account['owner_id']);
        $userMetrics = summarizeViolationCases($userCases);
        $userNotifications = userActivityNotifications($userCases);
    } catch (Throwable $exception) {
        error_log('Tải hồ sơ User: ' . $exception->getMessage());
        $accountError = 'Không thể tải hồ sơ. Vui lòng kiểm tra cơ sở dữ liệu đã chạy file nâng cấp chưa.';
    }
} elseif (in_array($activePage, ['admin', 'admin_cases', 'admin_complaints'], true)) {
    // Hồ sơ admin: lấy toàn bộ vụ việc, tính thống kê, lọc khoản chưa nộp/giao dịch và lọc khiếu nại chờ.
    try {
        $adminCases = $workflow->adminCases('all');
        if ($activePage === 'admin_cases') {
            $violationRepository = new ViolationManagementRepository();
            $violationVehicles = $violationRepository->findVehicles();
            $violationTypesAdmin = $violationRepository->findViolationTypes();
        }
        $adminMetrics = summarizeViolationCases($adminCases);
        $adminOutstanding = array_values(array_filter($adminCases, static function (array $case): bool {
            return !empty($case['ma_xu_ly'])
                && !isPaidStatus($case['trang_thai_thanh_toan'] ?? null, $case['ngay_nop_phat'] ?? null)
                && ($case['trang_thai_khieu_nai'] ?? '') !== 'Chấp nhận khiếu nại';
        }));
        $adminPayments = array_values(array_filter($adminCases, static fn(array $case): bool =>
            !empty($case['ma_xu_ly']) && isPaidStatus($case['trang_thai_thanh_toan'] ?? null, $case['ngay_nop_phat'] ?? null)
        ));
        usort($adminPayments, static fn(array $a, array $b): int =>
            strtotime((string)($b['ngay_nop_phat'] ?? '')) <=> strtotime((string)($a['ngay_nop_phat'] ?? ''))
        );
        $adminPayments = array_slice($adminPayments, 0, 8);
        $entityCounts = $workflow->adminEntityCounts();
        $adminOwnerCount = $entityCounts['owners'];
        $adminVehicleCount = $entityCounts['vehicles'];
        if ($activePage === 'admin_complaints' || ($activePage === 'admin' && $adminFilter === 'complaints')) {
            $adminFilter = 'complaints';
            $adminCases = array_values(array_filter($adminCases, static fn(array $case): bool => ($case['trang_thai_khieu_nai'] ?? '') === 'Đang khiếu nại'));
        } elseif ($activePage === 'admin_cases') {
            $adminFilter = 'all';
        }
    } catch (Throwable $exception) {
        error_log('Tải hồ sơ Admin: ' . $exception->getMessage());
        $adminError = 'Không thể tải hồ sơ. Vui lòng kiểm tra cơ sở dữ liệu đã chạy file nâng cấp chưa.';
    }
}
// PHÂN TRANG ADMIN: danh sách vi phạm chỉ hiển thị tối đa 10 hồ sơ mỗi trang.
$adminCasesTotal = count($adminCases);
$adminPerPage = 10;
$adminPage = 1;
$adminPageCount = 1;
if ($activePage === 'admin_cases') {
    $requestedPage = filter_var($_GET['p'] ?? 1, FILTER_VALIDATE_INT);
    $adminPage = max(1, $requestedPage === false ? 1 : $requestedPage);
    $adminPageCount = max(1, (int)ceil($adminCasesTotal / $adminPerPage));
    $adminPage = min($adminPage, $adminPageCount);
    $adminCases = array_slice($adminCases, ($adminPage - 1) * $adminPerPage, $adminPerPage);
}
// FLASH MESSAGE: lấy thông báo thành công/lỗi từ session một lần rồi xóa để không lặp ở lần tải sau.
$flashMessage = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// RENDER VIEW: nạp header chung, view đúng route (một số route dùng chung file), rồi nạp footer.
require __DIR__ . '/../app/includes/header.php';
if ($activePage === 'home') {
    require __DIR__ . '/../app/views/violations/search-form.php';
    require __DIR__ . '/../app/views/violations/results.php';
} else {
    $pageView = match ($activePage) {
        'user_violations' => 'account',
        'admin_cases', 'admin_complaints' => 'admin',
        'admin_types' => 'violation-types',
        'admin_vehicles' => 'vehicles',
        'admin_owners' => 'owners',
        default => $activePage,
    };
    require __DIR__ . '/../app/views/pages/' . $pageView . '.php';
}
require __DIR__ . '/../app/includes/footer.php';

