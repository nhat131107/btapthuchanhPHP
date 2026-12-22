<?php
// Mặc định mở màn hình đăng nhập; bấm Đăng nhập sẽ chuyển sang giao diện chính
$loggedIn = isset($_GET['app']) && $_GET['app'] === '1';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    header('Location: baitap.php?app=1');
    exit;
}

// Mặc định hiển thị view: phong | thietbi | muonphong | themphong
$view = $_GET['view'] ?? 'phong';
if (!in_array($view, ['phong', 'thietbi', 'muonphong', 'themphong'], true)) {
    $view = 'phong';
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
            max-width: 440px;
        }

        .card-form h2 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 24px;
            font-weight: 700;
        }

        .form-row {
            display: flex;
            align-items: center;
            margin-bottom: 14px;
        }

        .form-row label {
            width: 140px;
            font-size: 14px;
            color: #333;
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

        .form-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 22px;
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

        /* --- Form đăng ký mượn phòng --- */
        .center-form-box {
            max-width: 480px;
            margin: 50px auto 0;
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
            <form method="POST" action="baitap.php">
                <input type="hidden" name="action" value="login">
                <div class="form-row">
                    <label for="username">Tài khoản:</label>
                    <input type="text" id="username" name="username">
                </div>
                <div class="form-row">
                    <label for="password">Mật khẩu:</label>
                    <input type="password" id="password" name="password">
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
                        <?php for ($i = 0; $i < 14; $i++): ?>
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

            <!-- MÀN HÌNH 4: ĐĂNG KÝ MƯỢN PHÒNG -->
            <section id="view-muonphong" style="<?= $view === 'muonphong' ? '' : 'display:none;' ?>">
                <h2 style="text-align: center; margin-top: 10px; font-size: 20px;">ĐĂNG KÝ MƯỢN PHÒNG</h2>
                <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 16px 0;">

                <form method="POST" action="baitap.php?app=1&view=muonphong" class="center-form-box">
                    <div class="form-row">
                        <label for="nguoi_muon">Người mượn:</label>
                        <input type="text" id="nguoi_muon" name="nguoi_muon">
                    </div>
                    <div class="form-row">
                        <label for="phong">Chọn phòng:</label>
                        <select id="phong" name="phong">
                            <option value=""></option>
                            <option value="PTH-301">PTH-301 - Phòng Máy tính 1</option>
                            <option value="PTH-302">PTH-302 - Phòng Máy tính 2</option>
                            <option value="PTH-401">PTH-401 - Phòng Thí nghiệm</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <label for="ngay_muon">Ngày mượn:</label>
                        <input type="text" id="ngay_muon" name="ngay_muon">
                    </div>
                    <div class="form-row">
                        <label for="ca_hoc">Ca học / Giờ mượn:</label>
                        <select id="ca_hoc" name="ca_hoc">
                            <option value=""></option>
                            <option value="Ca 1">Ca 1 (07:00 - 09:30)</option>
                            <option value="Ca 2">Ca 2 (09:30 - 12:00)</option>
                            <option value="Ca 3">Ca 3 (13:00 - 15:30)</option>
                            <option value="Ca 4">Ca 4 (15:30 - 18:00)</option>
                        </select>
                    </div>
                    <div class="form-row" style="align-items: flex-start;">
                        <label for="ly_do" style="padding-top: 6px;">Lý do / Mục đích:</label>
                        <textarea id="ly_do" name="ly_do" rows="3"></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-full">Xác nhận đăng ký</button>
                    </div>
                </form>
            </section>

            <!-- MÀN HÌNH 5: THÊM MỚI PHÒNG THỰC HÀNH -->
            <section id="view-themphong" class="add-room-page" style="<?= $view === 'themphong' ? '' : 'display:none;' ?>">
                <div class="card-form">
                    <h2>THÊM MỚI PHÒNG THỰC HÀNH</h2>
                    <form method="POST" action="baitap.php?app=1&view=phong">
                        <div class="form-row">
                            <label for="ma_phong">Mã phòng:</label>
                            <input type="text" id="ma_phong" name="ma_phong">
                        </div>
                        <div class="form-row">
                            <label for="ten_phong">Tên phòng:</label>
                            <input type="text" id="ten_phong" name="ten_phong">
                        </div>
                        <div class="form-row">
                            <label for="vi_tri">Vị trí / Tầng:</label>
                            <input type="text" id="vi_tri" name="vi_tri">
                        </div>
                        <div class="form-row">
                            <label for="suc_chua">Sức chứa (số chỗ):</label>
                            <input type="number" id="suc_chua" name="suc_chua">
                        </div>
                        <div class="form-row">
                            <label for="trang_thai">Trạng thái:</label>
                            <select id="trang_thai" name="trang_thai">
                                <option value=""></option>
                                <option value="Sẵn sàng">Sẵn sàng</option>
                                <option value="Đang sử dụng">Đang sử dụng</option>
                                <option value="Bảo trì">Bảo trì</option>
                            </select>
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
            history.replaceState(null, '', 'baitap.php?app=1&view=' + name);
        }
    </script>
<?php endif; ?>
</body>
</html>
