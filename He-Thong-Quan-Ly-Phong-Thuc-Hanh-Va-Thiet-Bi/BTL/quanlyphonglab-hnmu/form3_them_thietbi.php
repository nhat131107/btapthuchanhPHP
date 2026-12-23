<?php
require_once 'includes/config.php';

$page_title = 'Quản lý thêm thiết bị mới';
$cta_label  = 'Thêm mới';
$cta_link   = 'form3_them_thietbi.php';

$message = '';
$errors  = [];
$old = [
    'ten_tb'     => '',
    'ma_ts'      => '',
    'loai_tb'    => $LOAI_THIET_BI[0],
    'phong_bt'   => '',
    'tinh_trang' => 'Hoạt động tốt / Mới 100%',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors['form'] = 'Phiên làm việc không hợp lệ, vui lòng tải lại trang.';
    } else {
        $old['ten_tb']     = normalize_text((string)($_POST['ten_tb'] ?? ''));
        $old['ma_ts']      = mb_strtoupper(normalize_text((string)($_POST['ma_ts'] ?? '')), 'UTF-8');
        $old['loai_tb']    = normalize_text((string)($_POST['loai_tb'] ?? ''));
        $old['phong_bt']   = normalize_text((string)($_POST['phong_bt'] ?? ''));
        $old['tinh_trang'] = normalize_text((string)($_POST['tinh_trang'] ?? ''));

        if ($old['ten_tb'] === '') {
            $errors['ten_tb'] = 'Vui lòng nhập tên thiết bị.';
        } elseif (mb_strlen($old['ten_tb'], 'UTF-8') < 3 || mb_strlen($old['ten_tb'], 'UTF-8') > 100) {
            $errors['ten_tb'] = 'Tên thiết bị phải từ 3 đến 100 ký tự.';
        }

        if ($old['ma_ts'] === '') {
            $errors['ma_ts'] = 'Vui lòng nhập mã tài sản.';
        } elseif (!preg_match('/^[A-Z0-9_-]{4,25}$/', $old['ma_ts'])) {
            $errors['ma_ts'] = 'Mã tài sản gồm 4–25 ký tự chữ, số, gạch ngang hoặc gạch dưới.';
        }

        if (!in_array($old['loai_tb'], $LOAI_THIET_BI, true)) {
            $errors['loai_tb'] = 'Loại thiết bị không hợp lệ.';
        }

        if ($old['phong_bt'] === '') {
            $errors['phong_bt'] = 'Vui lòng nhập phòng bố trí.';
        } elseif (mb_strlen($old['phong_bt'], 'UTF-8') < 2 || mb_strlen($old['phong_bt'], 'UTF-8') > 60) {
            $errors['phong_bt'] = 'Phòng bố trí phải từ 2 đến 60 ký tự.';
        }

        if ($old['tinh_trang'] === '') {
            $errors['tinh_trang'] = 'Vui lòng nhập tình trạng ban đầu.';
        }

        if (empty($errors)) {
            $_SESSION['thiet_bi'][] = [
                'ten_tb'     => $old['ten_tb'],
                'ma_ts'      => $old['ma_ts'],
                'loai_tb'    => $old['loai_tb'],
                'phong_bt'   => $old['phong_bt'],
                'tinh_trang' => $old['tinh_trang'],
            ];
            $message = 'Đã thêm thiết bị ' . $old['ten_tb'] . ' (' . $old['ma_ts'] . ') vào kho HNMU.';
            $old['ten_tb'] = '';
            $old['ma_ts'] = '';
            $old['phong_bt'] = '';
        }
    }
}

$records = $_SESSION['thiet_bi'] ?? [];
include 'includes/header.php';
?>
<section class="info-side">
    <h1>Quản lý thêm<br>thiết bị mới</h1>
    <p class="subtitle">Cập nhật, bổ sung và lưu trữ thông tin thiết bị, máy móc thực hành mới vào kho tài sản của Trường Đại học Thủ đô Hà Nội.</p>
    <div class="meta-list">
        <div class="meta-item"><span class="meta-icon">📦</span><span><?php echo 3420 + count($records); ?> thiết bị trong kho HNMU</span></div>
        <div class="meta-item"><span class="meta-icon">🏢</span><span>14 phòng máy thực hành (Cơ sở Cầu Giấy & Ba Vì)</span></div>
        <div class="meta-item"><span class="meta-icon">🕒</span><span>Hệ thống cập nhật: Thời gian thực</span></div>
    </div>
</section>

<section class="form-card">
    <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?php echo e($message); ?></div>
    <?php endif; ?>
    <?php if (!empty($errors['form'])): ?>
        <div class="alert alert-error"><?php echo e($errors['form']); ?></div>
    <?php endif; ?>

    <form method="POST" action="" novalidate>
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="ten_tb">Tên thiết bị <span class="req">*</span></label>
            <input type="text" id="ten_tb" name="ten_tb" class="form-control<?php echo input_invalid_class($errors, 'ten_tb'); ?>" value="<?php echo e($old['ten_tb']); ?>" placeholder="VD: Máy tính để bàn Dell OptiPlex">
            <?php echo field_error($errors, 'ten_tb'); ?>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="ma_ts">Mã tài sản <span class="req">*</span></label>
                <input type="text" id="ma_ts" name="ma_ts" class="form-control<?php echo input_invalid_class($errors, 'ma_ts'); ?>" value="<?php echo e($old['ma_ts']); ?>" placeholder="VD: HNMU-TS-2026-042">
                <?php echo field_error($errors, 'ma_ts'); ?>
            </div>
            <div class="form-group">
                <label for="loai_tb">Loại thiết bị</label>
                <select id="loai_tb" name="loai_tb" class="form-control<?php echo input_invalid_class($errors, 'loai_tb'); ?>">
                    <?php foreach ($LOAI_THIET_BI as $loai): ?>
                        <option value="<?php echo e($loai); ?>" <?php echo ($old['loai_tb'] === $loai) ? 'selected' : ''; ?>><?php echo e($loai); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php echo field_error($errors, 'loai_tb'); ?>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="phong_bt">Phòng bố trí <span class="req">*</span></label>
                <input type="text" id="phong_bt" name="phong_bt" class="form-control<?php echo input_invalid_class($errors, 'phong_bt'); ?>" value="<?php echo e($old['phong_bt']); ?>" placeholder="VD: Lab 405">
                <?php echo field_error($errors, 'phong_bt'); ?>
            </div>
            <div class="form-group">
                <label for="tinh_trang">Tình trạng ban đầu <span class="req">*</span></label>
                <input type="text" id="tinh_trang" name="tinh_trang" class="form-control<?php echo input_invalid_class($errors, 'tinh_trang'); ?>" value="<?php echo e($old['tinh_trang']); ?>">
                <?php echo field_error($errors, 'tinh_trang'); ?>
            </div>
        </div>
        <button type="submit" class="btn-submit">Lưu thiết bị →</button>
    </form>
</section>
</main>

<section class="records-section">
    <div class="records-header">
        <h2>Thiết bị vừa cập nhật</h2>
        <span class="count-badge"><?php echo count($records); ?> thiết bị</span>
    </div>
    <div class="table-wrap">
        <?php if (empty($records)): ?>
            <div class="empty-state">Chưa có thiết bị mới nào được thêm trong phiên này.</div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Mã tài sản</th>
                        <th>Tên thiết bị</th>
                        <th>Loại</th>
                        <th>Phòng bố trí</th>
                        <th>Tình trạng</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $i => $row): ?>
                    <tr>
                        <td><strong><?php echo e($row['ma_ts']); ?></strong></td>
                        <td><?php echo e($row['ten_tb']); ?></td>
                        <td><?php echo e($row['loai_tb']); ?></td>
                        <td><?php echo e($row['phong_bt']); ?></td>
                        <td><span class="badge badge-low"><?php echo e($row['tinh_trang']); ?></span></td>
                        <td><a class="btn-del" href="?delete=thiet_bi&key=<?php echo (int)$i; ?>" onclick="return confirm('Xóa thiết bị này?');">Xóa</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>