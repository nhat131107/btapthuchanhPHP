<?php
// Chuẩn hóa chuỗi cơ bản: bỏ khoảng trắng 2 đầu, chuẩn hóa xuống dòng
function normalizeText(?string $value): string
{
    $v = $value ?? '';
    $v = str_replace(["\r\n", "\r"], "\n", $v);
    return trim($v);
}

// Mã hóa an toàn trước khi xuất ra HTML (chống XSS)
function esc(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Kiểm tra định dạng ngày hợp lệ (dd/mm/yyyy hoặc yyyy-mm-dd)
function isValidDateInput(string $dateStr): bool
{
    if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $dateStr, $m)) {
        return checkdate((int)$m[2], (int)$m[1], (int)$m[3]);
    }
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $dateStr, $m)) {
        return checkdate((int)$m[2], (int)$m[3], (int)$m[1]);
    }
    return false;
}

// Trạng thái đăng nhập và view hiện tại
$loggedIn = isset($_GET['app']) && $_GET['app'] === '1';
$view = $_GET['view'] ?? 'phong';
if (!in_array($view, ['phong', 'thietbi', 'muonphong', 'themphong'], true)) {
    $view = 'phong';
}

// Dữ liệu mặc định cho dropdown
$allowedRooms = [
    'PTH-301' => 'PTH-301 - Phòng Máy tính 1',
    'PTH-302' => 'PTH-302 - Phòng Máy tính 2',
    'PTH-401' => 'PTH-401 - Phòng Thí nghiệm',
];
$allowedShifts = [
    'Ca 1' => 'Ca 1 (07:00 - 09:30)',
    'Ca 2' => 'Ca 2 (09:30 - 12:00)',
    'Ca 3' => 'Ca 3 (13:00 - 15:30)',
    'Ca 4' => 'Ca 4 (15:30 - 18:00)',
];
$allowedRoomStatuses = ['Sẵn sàng', 'Đang sử dụng', 'Bảo trì'];
$allowedReturnStatuses = ['Bình thường', 'Có thiết bị hỏng'];

// Biến lưu lỗi, dữ liệu giữ lại và thông báo kết quả
$loginData = ['username' => ''];
$loginErrors = ['username' => '', 'password' => ''];

$borrowData = ['nguoi_muon' => '', 'phong' => '', 'ngay_muon' => '', 'ca_hoc' => '', 'ly_do' => ''];
$borrowErrors = ['nguoi_muon' => '', 'phong' => '', 'ngay_muon' => '', 'ca_hoc' => '', 'ly_do' => ''];
$borrowSuccess = '';

$returnData = ['phong_tra' => '', 'ngay_tra' => '', 'tinh_trang_tra' => '', 'ghi_chu_tra' => ''];
$returnErrors = ['phong_tra' => '', 'ngay_tra' => '', 'tinh_trang_tra' => '', 'ghi_chu_tra' => ''];
$returnSuccess = '';

$addRoomData = ['ma_phong' => '', 'ten_phong' => '', 'vi_tri' => '', 'suc_chua' => '', 'trang_thai' => ''];
$addRoomErrors = ['ma_phong' => '', 'ten_phong' => '', 'vi_tri' => '', 'suc_chua' => '', 'trang_thai' => ''];
$roomSuccess = '';
$addedRooms = [];

// Xử lý khi submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? '';

    // 1. Form Đăng nhập
    if ($formType === 'login') {
        $loginData['username'] = normalizeText($_POST['username'] ?? '');
        $password = normalizeText($_POST['password'] ?? '');

        if ($loginData['username'] === '') {
            $loginErrors['username'] = 'Vui lòng nhập tài khoản.';
        } elseif (mb_strlen($loginData['username'], 'UTF-8') < 3 || mb_strlen($loginData['username'], 'UTF-8') > 30) {
            $loginErrors['username'] = 'Tài khoản phải từ 3 đến 30 ký tự.';
        } elseif (!preg_match('/^[a-zA-Z0-9_.-]+$/', $loginData['username'])) {
            $loginErrors['username'] = 'Tài khoản chỉ gồm chữ, số, dấu chấm, gạch dưới hoặc gạch ngang.';
        }

        if ($password === '') {
            $loginErrors['password'] = 'Vui lòng nhập mật khẩu.';
        } elseif (mb_strlen($password, 'UTF-8') < 4 || mb_strlen($password, 'UTF-8') > 64) {
            $loginErrors['password'] = 'Mật khẩu phải từ 4 đến 64 ký tự.';
        }

        if (array_filter($loginErrors) === []) {
            header('Location: baikethuabuoi2.php?app=1');
            exit;
        }
    }

    // 2. Form Đăng ký mượn phòng
    if ($formType === 'borrow') {
        $loggedIn = true;
        $view = 'muonphong';

        $borrowData['nguoi_muon'] = preg_replace('/\s+/u', ' ', normalizeText($_POST['nguoi_muon'] ?? ''));
        $borrowData['phong'] = normalizeText($_POST['phong'] ?? '');
        $borrowData['ngay_muon'] = normalizeText($_POST['ngay_muon'] ?? '');
        $borrowData['ca_hoc'] = normalizeText($_POST['ca_hoc'] ?? '');
        $borrowData['ly_do'] = normalizeText($_POST['ly_do'] ?? '');

        if ($borrowData['nguoi_muon'] === '') {
            $borrowErrors['nguoi_muon'] = 'Vui lòng nhập tên người mượn.';
        } elseif (mb_strlen($borrowData['nguoi_muon'], 'UTF-8') < 2 || mb_strlen($borrowData['nguoi_muon'], 'UTF-8') > 80) {
            $borrowErrors['nguoi_muon'] = 'Tên người mượn phải từ 2 đến 80 ký tự.';
        }

        if ($borrowData['phong'] === '') {
            $borrowErrors['phong'] = 'Vui lòng chọn phòng thực hành.';
        } elseif (!array_key_exists($borrowData['phong'], $allowedRooms)) {
            $borrowErrors['phong'] = 'Phòng được chọn không hợp lệ.';
        }

        if ($borrowData['ngay_muon'] === '') {
            $borrowErrors['ngay_muon'] = 'Vui lòng nhập ngày mượn.';
        } elseif (!isValidDateInput($borrowData['ngay_muon'])) {
            $borrowErrors['ngay_muon'] = 'Ngày mượn không hợp lệ (dùng dd/mm/yyyy hoặc yyyy-mm-dd).';
        }

        if ($borrowData['ca_hoc'] === '') {
            $borrowErrors['ca_hoc'] = 'Vui lòng chọn ca học / giờ mượn.';
        } elseif (!array_key_exists($borrowData['ca_hoc'], $allowedShifts)) {
            $borrowErrors['ca_hoc'] = 'Ca học được chọn không hợp lệ.';
        }

        if ($borrowData['ly_do'] === '') {
            $borrowErrors['ly_do'] = 'Vui lòng nhập lý do / mục đích mượn.';
        } elseif (mb_strlen($borrowData['ly_do'], 'UTF-8') < 5 || mb_strlen($borrowData['ly_do'], 'UTF-8') > 300) {
            $borrowErrors['ly_do'] = 'Lý do / mục đích phải từ 5 đến 300 ký tự.';
        }

        if (array_filter($borrowErrors) === []) {
            $borrowSuccess = 'Đăng ký mượn phòng ' . $borrowData['phong'] . ' ngày ' . $borrowData['ngay_muon'] . ' (' . $borrowData['ca_hoc'] . ') hợp lệ.';
            $borrowData = ['nguoi_muon' => '', 'phong' => '', 'ngay_muon' => '', 'ca_hoc' => '', 'ly_do' => ''];
        }
    }

    // 3. Form Trả phòng
    if ($formType === 'return_room') {
        $loggedIn = true;
        $view = 'muonphong';

        $returnData['phong_tra'] = normalizeText($_POST['phong_tra'] ?? '');
        $returnData['ngay_tra'] = normalizeText($_POST['ngay_tra'] ?? '');
        $returnData['tinh_trang_tra'] = normalizeText($_POST['tinh_trang_tra'] ?? '');
        $returnData['ghi_chu_tra'] = normalizeText($_POST['ghi_chu_tra'] ?? '');

        if ($returnData['phong_tra'] === '') {
            $returnErrors['phong_tra'] = 'Vui lòng chọn phòng trả.';
        } elseif (!array_key_exists($returnData['phong_tra'], $allowedRooms)) {
            $returnErrors['phong_tra'] = 'Phòng trả không hợp lệ.';
        }

        if ($returnData['ngay_tra'] === '') {
            $returnErrors['ngay_tra'] = 'Vui lòng nhập ngày trả.';
        } elseif (!isValidDateInput($returnData['ngay_tra'])) {
            $returnErrors['ngay_tra'] = 'Ngày trả không hợp lệ (dùng dd/mm/yyyy hoặc yyyy-mm-dd).';
        }

        if ($returnData['tinh_trang_tra'] === '') {
            $returnErrors['tinh_trang_tra'] = 'Vui lòng chọn tình trạng phòng.';
        } elseif (!in_array($returnData['tinh_trang_tra'], $allowedReturnStatuses, true)) {
            $returnErrors['tinh_trang_tra'] = 'Tình trạng phòng không hợp lệ.';
        }

        if ($returnData['tinh_trang_tra'] === 'Có thiết bị hỏng' && $returnData['ghi_chu_tra'] === '') {
            $returnErrors['ghi_chu_tra'] = 'Vui lòng nhập ghi chú thiết bị hỏng.';
        } elseif (mb_strlen($returnData['ghi_chu_tra'], 'UTF-8') > 300) {
            $returnErrors['ghi_chu_tra'] = 'Ghi chú tối đa 300 ký tự.';
        }

        if (array_filter($returnErrors) === []) {
            $returnSuccess = 'Xác nhận trả phòng ' . $returnData['phong_tra'] . ' ngày ' . $returnData['ngay_tra'] . ' (' . $returnData['tinh_trang_tra'] . ') hợp lệ.';
            $returnData = ['phong_tra' => '', 'ngay_tra' => '', 'tinh_trang_tra' => '', 'ghi_chu_tra' => ''];
        }
    }

    // 4. Form Thêm mới phòng thực hành
    if ($formType === 'add_room') {
        $loggedIn = true;

        $addRoomData['ma_phong'] = strtoupper(normalizeText($_POST['ma_phong'] ?? ''));
        $addRoomData['ten_phong'] = preg_replace('/\s+/u', ' ', normalizeText($_POST['ten_phong'] ?? ''));
        $addRoomData['vi_tri'] = preg_replace('/\s+/u', ' ', normalizeText($_POST['vi_tri'] ?? ''));
        $addRoomData['suc_chua'] = normalizeText($_POST['suc_chua'] ?? '');
        $addRoomData['trang_thai'] = normalizeText($_POST['trang_thai'] ?? '');

        if ($addRoomData['ma_phong'] === '') {
            $addRoomErrors['ma_phong'] = 'Vui lòng nhập mã phòng.';
        } elseif (!preg_match('/^[A-Z0-9_-]{2,20}$/', $addRoomData['ma_phong'])) {
            $addRoomErrors['ma_phong'] = 'Mã phòng gồm 2-20 ký tự chữ in hoa, số, _ hoặc -.';
        }

        if ($addRoomData['ten_phong'] === '') {
            $addRoomErrors['ten_phong'] = 'Vui lòng nhập tên phòng.';
        } elseif (mb_strlen($addRoomData['ten_phong'], 'UTF-8') < 2 || mb_strlen($addRoomData['ten_phong'], 'UTF-8') > 100) {
            $addRoomErrors['ten_phong'] = 'Tên phòng phải từ 2 đến 100 ký tự.';
        }

        if ($addRoomData['vi_tri'] === '') {
            $addRoomErrors['vi_tri'] = 'Vui lòng nhập vị trí / tầng.';
        } elseif (mb_strlen($addRoomData['vi_tri'], 'UTF-8') < 2 || mb_strlen($addRoomData['vi_tri'], 'UTF-8') > 100) {
            $addRoomErrors['vi_tri'] = 'Vị trí / tầng phải từ 2 đến 100 ký tự.';
        }

        if ($addRoomData['suc_chua'] === '') {
            $addRoomErrors['suc_chua'] = 'Vui lòng nhập sức chứa.';
        } elseif (!preg_match('/^\d+$/', $addRoomData['suc_chua'])) {
            $addRoomErrors['suc_chua'] = 'Sức chứa phải là số nguyên dương.';
        } else {
            $cap = (int)$addRoomData['suc_chua'];
            if ($cap < 1 || $cap > 500) {
                $addRoomErrors['suc_chua'] = 'Sức chứa phải trong khoảng từ 1 đến 500 chỗ.';
            }
        }

        if ($addRoomData['trang_thai'] === '') {
            $addRoomErrors['trang_thai'] = 'Vui lòng chọn trạng thái.';
        } elseif (!in_array($addRoomData['trang_thai'], $allowedRoomStatuses, true)) {
            $addRoomErrors['trang_thai'] = 'Trạng thái không hợp lệ.';
        }

        if (array_filter($addRoomErrors) === []) {
            $addedRooms[] = $addRoomData;
            $roomSuccess = 'Đã thêm phòng ' . $addRoomData['ma_phong'] . ' - ' . $addRoomData['ten_phong'] . '.';
            $addRoomData = ['ma_phong' => '', 'ten_phong' => '', 'vi_tri' => '', 'suc_chua' => '', 'trang_thai' => ''];
            $view = 'phong';
        } else {
            $view = 'themphong';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Phòng thực hành & Thiết bị</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background-color: #f4f5f7;
            color: #222;
            font-size: 14px;
        }

        /* --- Màn hình Đăng nhập --- */
        .center-page {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card-form {
            background: #fff;
            border: 1px solid #d9d9d9;
            border-radius: 6px;
            padding: 32px 36px;
            width: 100%;
            max-width: 460px;
        }

        .card-form h2 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 24px;
            font-weight: 700;
        }

        .field-group {
            margin-bottom: 14px;
        }

        .form-row {
            display: flex;
            align-items: center;
        }

        .form-row label {
            width: 145px;
            font-size: 14px;
            color: #333;
            flex-shrink: 0;
        }

        .form-row input,
        .form-row select,
        .form-row textarea {
            flex: 1;
            padding: 8px 10px;
            border: 1px solid #cccccc;
            border-radius: 3px;
            font-size: 14px;
            outline: none;
            background: #fff;
        }

        .form-row input:focus,
        .form-row select:focus,
        .form-row textarea:focus {
            border-color: #3b82f6;
        }

        .input-error {
            border-color: #dc2626 !important;
        }

        .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 4px;
            padding-left: 145px;
        }

        .msg-success {
            background: #ecfdf5;
            border: 1px solid #86efac;
            color: #166534;
            padding: 9px 12px;
            border-radius: 4px;
            margin-bottom: 14px;
            font-size: 13px;
        }

        .form-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        /* --- Nút bấm --- */
        .btn {
            padding: 7px 16px;
            border: 1px solid #cfcfcf;
            border-radius: 4px;
            background: #fff;
            color: #222;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #f0f0f0;
        }

        .btn-primary {
            background: #3b82f6;
            color: #fff;
            border-color: #3b82f6;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: #e5e7eb;
            border-color: #d1d5db;
            color: #222;
        }

        /* --- Layout chính (có Sidebar) --- */
        .app-header {
            background: #fff;
            border-bottom: 1px solid #e0e0e0;
            padding: 14px 20px;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .app-body {
            display: flex;
            min-height: calc(100vh - 53px);
        }

        .sidebar {
            width: 220px;
            background: #f8f9fa;
            border-right: 1px solid #e0e0e0;
            padding: 12px 10px;
            flex-shrink: 0;
        }

        .nav-btn {
            display: block;
            width: 100%;
            text-align: left;
            background: transparent;
            border: 0;
            padding: 10px 14px;
            color: #333;
            border-radius: 4px;
            margin-bottom: 4px;
            font-size: 14px;
            cursor: pointer;
        }

        .nav-btn:hover {
            background: #eceef1;
        }

        .nav-btn.active {
            background: #e5e7eb;
            font-weight: 600;
        }

        .main-content {
            flex: 1;
            background: #fff;
            padding: 20px 24px;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }

        .content-header h3 {
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .toolbar {
            display: flex;
            gap: 8px;
        }

        /* --- Bảng dữ liệu --- */
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #d4d4d4;
        }

        th, td {
            border: 1px solid #e2e2e2;
            padding: 9px 12px;
            text-align: left;
            height: 34px;
        }

        th {
            background: #fafafa;
            font-weight: 600;
            font-size: 13px;
        }

        /* --- Form đăng ký mượn phòng & trả phòng --- */
        .center-form-box {
            max-width: 500px;
            margin: 24px auto 0;
        }

        .center-form-box .btn-full {
            width: 100%;
            text-align: center;
            padding: 9px;
        }

        /* --- Màn hình Thêm mới phòng riêng --- */
        .add-room-page {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 93px);
        }
    </style>
</head>
<body>
<?php if (!$loggedIn): ?>
    <!-- MÀN HÌNH 1: ĐĂNG NHẬP -->
    <div class="center-page">
        <div class="card-form">
            <h2>ĐĂNG NHẬP</h2>
            <form method="POST" action="baikethuabuoi2.php" novalidate>
                <input type="hidden" name="form_type" value="login">

                <div class="field-group">
                    <div class="form-row">
                        <label for="username">Tài khoản:</label>
                        <input type="text" id="username" name="username"
                               value="<?= esc($loginData['username']) ?>"
                               class="<?= $loginErrors['username'] !== '' ? 'input-error' : '' ?>">
                    </div>
                    <?php if ($loginErrors['username'] !== ''): ?>
                        <div class="field-error"><?= esc($loginErrors['username']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="field-group">
                    <div class="form-row">
                        <label for="password">Mật khẩu:</label>
                        <input type="password" id="password" name="password"
                               class="<?= $loginErrors['password'] !== '' ? 'input-error' : '' ?>">
                    </div>
                    <?php if ($loginErrors['password'] !== ''): ?>
                        <div class="field-error"><?= esc($loginErrors['password']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Đăng nhập</button>
                </div>
            </form>
        </div>
    </div>

<?php else: ?>
    <!-- GIAO DIỆN CHÍNH -->
    <header class="app-header">
        HỆ THỐNG QUẢN LÝ PHÒNG THỰC HÀNH VÀ THIẾT BỊ
    </header>

    <div class="app-body">
        <nav class="sidebar">
            <button type="button" class="nav-btn <?= ($view === 'phong' || $view === 'themphong') ? 'active' : '' ?>" onclick="switchView('phong')">
                Phòng thực hành
            </button>
            <button type="button" class="nav-btn <?= $view === 'thietbi' ? 'active' : '' ?>" onclick="switchView('thietbi')">
                Thiết bị
            </button>
            <button type="button" class="nav-btn <?= $view === 'muonphong' ? 'active' : '' ?>" onclick="switchView('muonphong')">
                Mượn phòng / Trả phòng
            </button>
        </nav>

        <main class="main-content">
            <!-- MÀN HÌNH 2: DANH SÁCH PHÒNG THỰC HÀNH -->
            <section id="view-phong" style="<?= $view === 'phong' ? '' : 'display:none;' ?>">
                <div class="content-header">
                    <h3>DANH SÁCH PHÒNG THỰC HÀNH</h3>
                    <div class="toolbar">
                        <button type="button" class="btn" onclick="switchView('themphong')">+ Thêm phòng</button>
                        <button type="button" class="btn">× Xóa</button>
                    </div>
                </div>

                <?php if ($roomSuccess !== ''): ?>
                    <div class="msg-success"><?= esc($roomSuccess) ?></div>
                <?php endif; ?>

                <table>
                    <thead>
                        <tr>
                            <th>Mã phòng</th>
                            <th>Tên phòng</th>
                            <th>Vị trí</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($addedRooms as $r): ?>
                            <tr>
                                <td><?= esc($r['ma_phong']) ?></td>
                                <td><?= esc($r['ten_phong']) ?></td>
                                <td><?= esc($r['vi_tri']) ?></td>
                                <td><?= esc($r['trang_thai']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php $emptyRows = max(0, 14 - count($addedRooms)); ?>
                        <?php for ($i = 0; $i < $emptyRows; $i++): ?>
                            <tr><td></td><td></td><td></td><td></td></tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </section>

            <!-- MÀN HÌNH 3: DANH SÁCH THIẾT BỊ -->
            <section id="view-thietbi" style="<?= $view === 'thietbi' ? '' : 'display:none;' ?>">
                <div class="content-header">
                    <h3>DANH SÁCH THIẾT BỊ</h3>
                    <div class="toolbar">
                        <button type="button" class="btn">+ Thêm thiết bị</button>
                        <button type="button" class="btn">× Xóa</button>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Mã thiết bị</th>
                            <th>Tên thiết bị</th>
                            <th>Phòng</th>
                            <th>Tình trạng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for ($i = 0; $i < 14; $i++): ?>
                            <tr><td></td><td></td><td></td><td></td></tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </section>

            <!-- MÀN HÌNH 4: ĐĂNG KÝ MƯỢN PHÒNG & TRẢ PHÒNG -->
            <section id="view-muonphong" style="<?= $view === 'muonphong' ? '' : 'display:none;' ?>">
                <h2 style="text-align: center; margin-top: 10px; font-size: 20px;">ĐĂNG KÝ MƯỢN PHÒNG</h2>
                <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 16px 0;">

                <?php if ($borrowSuccess !== ''): ?>
                    <div class="msg-success center-form-box" style="margin-bottom: 14px;"><?= esc($borrowSuccess) ?></div>
                <?php endif; ?>

                <form method="POST" action="baikethuabuoi2.php?app=1&view=muonphong" class="center-form-box" novalidate>
                    <input type="hidden" name="form_type" value="borrow">

                    <div class="field-group">
                        <div class="form-row">
                            <label for="nguoi_muon">Người mượn:</label>
                            <input type="text" id="nguoi_muon" name="nguoi_muon"
                                   value="<?= esc($borrowData['nguoi_muon']) ?>"
                                   class="<?= $borrowErrors['nguoi_muon'] !== '' ? 'input-error' : '' ?>">
                        </div>
                        <?php if ($borrowErrors['nguoi_muon'] !== ''): ?>
                            <div class="field-error"><?= esc($borrowErrors['nguoi_muon']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="field-group">
                        <div class="form-row">
                            <label for="phong">Chọn phòng:</label>
                            <select id="phong" name="phong" class="<?= $borrowErrors['phong'] !== '' ? 'input-error' : '' ?>">
                                <option value=""></option>
                                <?php foreach ($allowedRooms as $code => $label): ?>
                                    <option value="<?= esc($code) ?>" <?= $borrowData['phong'] === $code ? 'selected' : '' ?>>
                                        <?= esc($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if ($borrowErrors['phong'] !== ''): ?>
                            <div class="field-error"><?= esc($borrowErrors['phong']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="field-group">
                        <div class="form-row">
                            <label for="ngay_muon">Ngày mượn:</label>
                            <input type="text" id="ngay_muon" name="ngay_muon"
                                   value="<?= esc($borrowData['ngay_muon']) ?>"
                                   class="<?= $borrowErrors['ngay_muon'] !== '' ? 'input-error' : '' ?>">
                        </div>
                        <?php if ($borrowErrors['ngay_muon'] !== ''): ?>
                            <div class="field-error"><?= esc($borrowErrors['ngay_muon']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="field-group">
                        <div class="form-row">
                            <label for="ca_hoc">Ca học / Giờ mượn:</label>
                            <select id="ca_hoc" name="ca_hoc" class="<?= $borrowErrors['ca_hoc'] !== '' ? 'input-error' : '' ?>">
                                <option value=""></option>
                                <?php foreach ($allowedShifts as $code => $label): ?>
                                    <option value="<?= esc($code) ?>" <?= $borrowData['ca_hoc'] === $code ? 'selected' : '' ?>>
                                        <?= esc($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if ($borrowErrors['ca_hoc'] !== ''): ?>
                            <div class="field-error"><?= esc($borrowErrors['ca_hoc']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="field-group">
                        <div class="form-row" style="align-items: flex-start;">
                            <label for="ly_do" style="padding-top: 6px;">Lý do / Mục đích:</label>
                            <textarea id="ly_do" name="ly_do" rows="3"
                                      class="<?= $borrowErrors['ly_do'] !== '' ? 'input-error' : '' ?>"><?= esc($borrowData['ly_do']) ?></textarea>
                        </div>
                        <?php if ($borrowErrors['ly_do'] !== ''): ?>
                            <div class="field-error"><?= esc($borrowErrors['ly_do']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-full">Xác nhận đăng ký</button>
                    </div>
                </form>

                <h2 style="text-align: center; margin-top: 40px; font-size: 20px;">TRẢ PHÒNG</h2>
                <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 16px 0;">

                <?php if ($returnSuccess !== ''): ?>
                    <div class="msg-success center-form-box" style="margin-bottom: 14px;"><?= esc($returnSuccess) ?></div>
                <?php endif; ?>

                <form method="POST" action="baikethuabuoi2.php?app=1&view=muonphong" class="center-form-box" novalidate>
                    <input type="hidden" name="form_type" value="return_room">

                    <div class="field-group">
                        <div class="form-row">
                            <label for="phong_tra">Chọn phòng trả:</label>
                            <select id="phong_tra" name="phong_tra" class="<?= $returnErrors['phong_tra'] !== '' ? 'input-error' : '' ?>">
                                <option value=""></option>
                                <?php foreach ($allowedRooms as $code => $label): ?>
                                    <option value="<?= esc($code) ?>" <?= $returnData['phong_tra'] === $code ? 'selected' : '' ?>>
                                        <?= esc($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if ($returnErrors['phong_tra'] !== ''): ?>
                            <div class="field-error"><?= esc($returnErrors['phong_tra']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="field-group">
                        <div class="form-row">
                            <label for="ngay_tra">Ngày trả:</label>
                            <input type="text" id="ngay_tra" name="ngay_tra"
                                   value="<?= esc($returnData['ngay_tra']) ?>"
                                   class="<?= $returnErrors['ngay_tra'] !== '' ? 'input-error' : '' ?>">
                        </div>
                        <?php if ($returnErrors['ngay_tra'] !== ''): ?>
                            <div class="field-error"><?= esc($returnErrors['ngay_tra']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="field-group">
                        <div class="form-row">
                            <label for="tinh_trang_tra">Tình trạng phòng:</label>
                            <select id="tinh_trang_tra" name="tinh_trang_tra" class="<?= $returnErrors['tinh_trang_tra'] !== '' ? 'input-error' : '' ?>">
                                <option value=""></option>
                                <?php foreach ($allowedReturnStatuses as $st): ?>
                                    <option value="<?= esc($st) ?>" <?= $returnData['tinh_trang_tra'] === $st ? 'selected' : '' ?>>
                                        <?= esc($st) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if ($returnErrors['tinh_trang_tra'] !== ''): ?>
                            <div class="field-error"><?= esc($returnErrors['tinh_trang_tra']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="field-group">
                        <div class="form-row" style="align-items: flex-start;">
                            <label for="ghi_chu_tra" style="padding-top: 6px;">Ghi chú:</label>
                            <textarea id="ghi_chu_tra" name="ghi_chu_tra" rows="2"
                                      class="<?= $returnErrors['ghi_chu_tra'] !== '' ? 'input-error' : '' ?>"><?= esc($returnData['ghi_chu_tra']) ?></textarea>
                        </div>
                        <?php if ($returnErrors['ghi_chu_tra'] !== ''): ?>
                            <div class="field-error"><?= esc($returnErrors['ghi_chu_tra']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-full">Xác nhận trả phòng</button>
                    </div>
                </form>
            </section>

            <!-- MÀN HÌNH 5: THÊM MỚI PHÒNG THỰC HÀNH -->
            <section id="view-themphong" class="add-room-page" style="<?= $view === 'themphong' ? '' : 'display:none;' ?>">
                <div class="card-form">
                    <h2>THÊM MỚI PHÒNG THỰC HÀNH</h2>
                    <form method="POST" action="baikethuabuoi2.php?app=1&view=phong" novalidate>
                        <input type="hidden" name="form_type" value="add_room">

                        <div class="field-group">
                            <div class="form-row">
                                <label for="ma_phong">Mã phòng:</label>
                                <input type="text" id="ma_phong" name="ma_phong"
                                       value="<?= esc($addRoomData['ma_phong']) ?>"
                                       class="<?= $addRoomErrors['ma_phong'] !== '' ? 'input-error' : '' ?>">
                            </div>
                            <?php if ($addRoomErrors['ma_phong'] !== ''): ?>
                                <div class="field-error"><?= esc($addRoomErrors['ma_phong']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="field-group">
                            <div class="form-row">
                                <label for="ten_phong">Tên phòng:</label>
                                <input type="text" id="ten_phong" name="ten_phong"
                                       value="<?= esc($addRoomData['ten_phong']) ?>"
                                       class="<?= $addRoomErrors['ten_phong'] !== '' ? 'input-error' : '' ?>">
                            </div>
                            <?php if ($addRoomErrors['ten_phong'] !== ''): ?>
                                <div class="field-error"><?= esc($addRoomErrors['ten_phong']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="field-group">
                            <div class="form-row">
                                <label for="vi_tri">Vị trí / Tầng:</label>
                                <input type="text" id="vi_tri" name="vi_tri"
                                       value="<?= esc($addRoomData['vi_tri']) ?>"
                                       class="<?= $addRoomErrors['vi_tri'] !== '' ? 'input-error' : '' ?>">
                            </div>
                            <?php if ($addRoomErrors['vi_tri'] !== ''): ?>
                                <div class="field-error"><?= esc($addRoomErrors['vi_tri']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="field-group">
                            <div class="form-row">
                                <label for="suc_chua">Sức chứa (số chỗ):</label>
                                <input type="text" id="suc_chua" name="suc_chua"
                                       value="<?= esc($addRoomData['suc_chua']) ?>"
                                       class="<?= $addRoomErrors['suc_chua'] !== '' ? 'input-error' : '' ?>">
                            </div>
                            <?php if ($addRoomErrors['suc_chua'] !== ''): ?>
                                <div class="field-error"><?= esc($addRoomErrors['suc_chua']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="field-group">
                            <div class="form-row">
                                <label for="trang_thai">Trạng thái:</label>
                                <select id="trang_thai" name="trang_thai" class="<?= $addRoomErrors['trang_thai'] !== '' ? 'input-error' : '' ?>">
                                    <option value=""></option>
                                    <?php foreach ($allowedRoomStatuses as $st): ?>
                                        <option value="<?= esc($st) ?>" <?= $addRoomData['trang_thai'] === $st ? 'selected' : '' ?>>
                                            <?= esc($st) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php if ($addRoomErrors['trang_thai'] !== ''): ?>
                                <div class="field-error"><?= esc($addRoomErrors['trang_thai']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Lưu</button>
                            <button type="button" class="btn btn-secondary" onclick="switchView('phong')">Hủy</button>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <script>
        function switchView(name) {
            ['phong', 'thietbi', 'muonphong', 'themphong'].forEach(function (v) {
                const sec = document.getElementById('view-' + v);
                if (sec) sec.style.display = (v === name) ? '' : 'none';
            });
            const navButtons = document.querySelectorAll('.nav-btn');
            const activeTab = (name === 'themphong') ? 'phong' : name;
            const keys = ['phong', 'thietbi', 'muonphong'];
            navButtons.forEach(function (btn, idx) {
                btn.classList.toggle('active', keys[idx] === activeTab);
            });
            history.replaceState(null, '', 'baikethuabuoi2.php?app=1&view=' + name);
        }
    </script>
<?php endif; ?>
</body>
</html>
