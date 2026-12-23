<?php
require_once 'includes/config.php';

$page_title = 'Báo cáo sự cố thiết bị phòng máy';
$cta_label  = 'Báo sự cố';
$cta_link   = 'form2_bao_hong.php';

$message = '';
$errors  = [];
$old = [
    'phong'  => '',
    'ma_tb'  => '',
    'muc_do' => 'Trung bình',
    'mo_ta'  => '',
];

$MUC_DO = ['Nhẹ', 'Trung bình', 'Khẩn cấp'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors['form'] = 'Phiên làm việc không hợp lệ, vui lòng tải lại trang.';
    } else {
        $old['phong']  = normalize_text((string)($_POST['phong'] ?? ''));
        $old['ma_tb']  = mb_strtoupper(normalize_text((string)($_POST['ma_tb'] ?? '')), 'UTF-8');
        $old['muc_do'] = normalize_text((string)($_POST['muc_do'] ?? ''));
        $old['mo_ta']  = normalize_text((string)($_POST['mo_ta'] ?? ''));

        if ($old['phong'] === '') {
            $errors['phong'] = 'Vui lòng nhập tên phòng thực hành.';
        } elseif (mb_strlen($old['phong'], 'UTF-8') < 2 || mb_strlen($old['phong'], 'UTF-8') > 60) {
            $errors['phong'] = 'Tên phòng phải từ 2 đến 60 ký tự.';
        }

        if ($old['ma_tb'] === '') {
            $errors['ma_tb'] = 'Vui lòng nhập mã thiết bị hoặc số máy.';
        } elseif (!preg_match('/^[A-Z0-9_-]{3,25}$/', $old['ma_tb'])) {
            $errors['ma_tb'] = 'Mã thiết bị gồm 3–25 ký tự chữ, số, dấu gạch ngang hoặc gạch dưới.';
        }

        if (!in_array($old['muc_do'], $MUC_DO, true)) {
            $errors['muc_do'] = 'Mức độ sự cố không hợp lệ.';
        }

        if ($old['mo_ta'] === '') {
            $errors['mo_ta'] = 'Vui lòng mô tả chi tiết tình trạng lỗi.';
        } elseif (mb_strlen($old['mo_ta'], 'UTF-8') < 10 || mb_strlen($old['mo_ta'], 'UTF-8') > 500) {
            $errors['mo_ta'] = 'Mô tả lỗi phải từ 10 đến 500 ký tự.';
        }

        if (empty($errors)) {
            $_SESSION['bao_hong'][] = [
                'phong'   => $old['phong'],
                'ma_tb'   => $old['ma_tb'],
                'muc_do'  => $old['muc_do'],
                'mo_ta'   => $old['mo_ta'],
                'created' => date('d/m/Y H:i'),
            ];
            $message = 'Đã tiếp nhận báo cáo sự cố cho thiết bị ' . $old['ma_tb'] . '.';
            $old['phong'] = '';
            $old['ma_tb'] = '';
            $old['mo_ta'] = '';
        }
    }
}

$records = $_SESSION['bao_hong'] ?? [];
include 'includes/header.php';
?>
<section class="info-side">
    <h1>Báo cáo sự cố<br>thiết bị phòng máy</h1>
    <p class="subtitle">Gửi thông báo về sự cố, hư hỏng thiết bị tại các phòng thực hành Trường Đại học Thủ đô Hà Nội để bộ phận kỹ thuật khắc phục.</p>
    <div class="meta-list">
        <div class="meta-item"><span class="meta-icon">✉</span><span>kythuat.lab@hnmu.edu.vn</span></div>
        <div class="meta-item"><span class="meta-icon">📍</span><span>Phòng Quản trị Thiết bị - Số 98 Dương Quảng Hàm, Cầu Giấy, Hà Nội</span></div>
        <div class="meta-item"><span class="meta-icon">📞</span><span>Hotline: (024) 3833-0708 (Máy lẻ 105)</span></div>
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
            <label for="phong">Phòng thực hành <span class="req">*</span></label>
            <input type="text" id="phong" name="phong" class="form-control<?php echo input_invalid_class($errors, 'phong'); ?>" value="<?php echo e($old['phong']); ?>" placeholder="VD: Lab 302 - Tòa B">
            <?php echo field_error($errors, 'phong'); ?>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="ma_tb">Mã thiết bị / Số máy <span class="req">*</span></label>
                <input type="text" id="ma_tb" name="ma_tb" class="form-control<?php echo input_invalid_class($errors, 'ma_tb'); ?>" value="<?php echo e($old['ma_tb']); ?>" placeholder="VD: HNMU-PC-024">
                <?php echo field_error($errors, 'ma_tb'); ?>
            </div>
            <div class="form-group">
                <label for="muc_do">Mức độ sự cố</label>
                <select id="muc_do" name="muc_do" class="form-control<?php echo input_invalid_class($errors, 'muc_do'); ?>">
                    <?php foreach ($MUC_DO as $m): ?>
                        <option value="<?php echo e($m); ?>" <?php echo ($old['muc_do'] === $m) ? 'selected' : ''; ?>><?php echo e($m); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php echo field_error($errors, 'muc_do'); ?>
            </div>
        </div>
        <div class="form-group">
            <label for="mo_ta">Mô tả chi tiết tình trạng lỗi <span class="req">*</span></label>
            <textarea id="mo_ta" name="mo_ta" class="form-control<?php echo input_invalid_class($errors, 'mo_ta'); ?>" placeholder="Màn hình không lên, lỗi mạng, chuột hỏng..."><?php echo e($old['mo_ta']); ?></textarea>
            <?php echo field_error($errors, 'mo_ta'); ?>
        </div>
        <button type="submit" class="btn-submit">Gửi báo cáo →</button>
    </form>
</section>
</main>

<section class="records-section">
    <div class="records-header">
        <h2>Danh sách sự cố đã báo cáo</h2>
        <span class="count-badge"><?php echo count($records); ?> báo cáo</span>
    </div>
    <div class="table-wrap">
        <?php if (empty($records)): ?>
            <div class="empty-state">Chưa có báo cáo sự cố nào trong phiên này.</div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Phòng</th>
                        <th>Mã thiết bị</th>
                        <th>Mức độ</th>
                        <th>Mô tả lỗi</th>
                        <th>Thời gian</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $i => $row):
                        $cls = $row['muc_do'] === 'Khẩn cấp' ? 'badge-high' : ($row['muc_do'] === 'Trung bình' ? 'badge-mid' : 'badge-low');
                    ?>
                    <tr>
                        <td><?php echo e($row['phong']); ?></td>
                        <td><strong><?php echo e($row['ma_tb']); ?></strong></td>
                        <td><span class="badge <?php echo $cls; ?>"><?php echo e($row['muc_do']); ?></span></td>
                        <td><?php echo e($row['mo_ta']); ?></td>
                        <td><?php echo e($row['created']); ?></td>
                        <td><a class="btn-del" href="?delete=bao_hong&key=<?php echo (int)$i; ?>" onclick="return confirm('Xóa báo cáo này?');">Xóa</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>