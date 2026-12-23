<?php
require_once 'includes/config.php';

$page_title = 'Đánh giá & Phản hồi chất lượng';
$cta_label  = 'Đánh giá';
$cta_link   = 'form5_danh_gia.php';

$message = '';
$errors  = [];
$old = [
    'phong'  => '',
    'muc_do' => '5',
    'email'  => '',
    'gop_y'  => '',
];

$MUC_SAO = [
    '5' => '5 sao - Rất hài lòng',
    '4' => '4 sao - Hài lòng',
    '3' => '3 sao - Bình thường',
    '2' => '2 sao - Cần cải thiện',
    '1' => '1 sao - Kém',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors['form'] = 'Phiên làm việc không hợp lệ, vui lòng tải lại trang.';
    } else {
        $old['phong']  = normalize_text((string)($_POST['phong'] ?? ''));
        $old['muc_do'] = trim((string)($_POST['muc_do'] ?? '5'));
        $old['email']  = normalize_text((string)($_POST['email'] ?? ''));
        $old['gop_y']  = normalize_text((string)($_POST['gop_y'] ?? ''));

        if ($old['phong'] === '') {
            $errors['phong'] = 'Vui lòng nhập phòng thực hành.';
        } elseif (mb_strlen($old['phong'], 'UTF-8') < 2 || mb_strlen($old['phong'], 'UTF-8') > 60) {
            $errors['phong'] = 'Tên phòng phải từ 2 đến 60 ký tự.';
        }

        if (!array_key_exists($old['muc_do'], $MUC_SAO)) {
            $errors['muc_do'] = 'Mức độ hài lòng không hợp lệ.';
        }

        if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email liên hệ không đúng định dạng.';
        }

        if ($old['gop_y'] === '') {
            $errors['gop_y'] = 'Vui lòng nhập nội dung góp ý.';
        } elseif (mb_strlen($old['gop_y'], 'UTF-8') < 10 || mb_strlen($old['gop_y'], 'UTF-8') > 600) {
            $errors['gop_y'] = 'Nội dung góp ý phải từ 10 đến 600 ký tự.';
        }

        if (empty($errors)) {
            $_SESSION['danh_gia'][] = [
                'phong'   => $old['phong'],
                'muc_do'  => $old['muc_do'],
                'email'   => $old['email'] !== '' ? $old['email'] : 'Ẩn danh',
                'gop_y'   => $old['gop_y'],
                'created' => date('d/m/Y H:i'),
            ];
            $message = 'Cảm ơn bạn đã gửi đánh giá (' . $old['muc_do'] . ' sao) cho ' . $old['phong'] . '.';
            $old['phong'] = '';
            $old['email'] = '';
            $old['gop_y'] = '';
        }
    }
}

$records = $_SESSION['danh_gia'] ?? [];
include 'includes/header.php';
?>
<section class="info-side">
    <h1>Đánh giá &<br>Phản hồi chất lượng</h1>
    <p class="subtitle">Ý kiến phản hồi từ sinh viên và giảng viên giúp Trường Đại học Thủ đô Hà Nội nâng cao chất lượng phòng máy, cơ sở vật chất và thiết bị.</p>
    <div class="meta-list">
        <div class="meta-item"><span class="meta-icon">⭐</span><span>Đánh giá ẩn danh được bảo mật an toàn</span></div>
        <div class="meta-item"><span class="meta-icon">📧</span><span>phanhoi.lab@hnmu.edu.vn</span></div>
        <div class="meta-item"><span class="meta-icon">🕒</span><span>Thời gian phản hồi trong vòng 24 giờ</span></div>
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
        <div class="form-row">
            <div class="form-group">
                <label for="phong">Phòng thực hành <span class="req">*</span></label>
                <input type="text" id="phong" name="phong" class="form-control<?php echo input_invalid_class($errors, 'phong'); ?>" value="<?php echo e($old['phong']); ?>" placeholder="VD: Lab 302 - Cầu Giấy">
                <?php echo field_error($errors, 'phong'); ?>
            </div>
            <div class="form-group">
                <label for="muc_do">Mức độ hài lòng</label>
                <select id="muc_do" name="muc_do" class="form-control<?php echo input_invalid_class($errors, 'muc_do'); ?>">
                    <?php foreach ($MUC_SAO as $val => $label): ?>
                        <option value="<?php echo e($val); ?>" <?php echo ($old['muc_do'] === $val) ? 'selected' : ''; ?>><?php echo e($label); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php echo field_error($errors, 'muc_do'); ?>
            </div>
        </div>
        <div class="form-group">
            <label for="email">Email liên hệ (không bắt buộc)</label>
            <input type="email" id="email" name="email" class="form-control<?php echo input_invalid_class($errors, 'email'); ?>" value="<?php echo e($old['email']); ?>" placeholder="Nhập email nếu muốn nhận phản hồi">
            <?php echo field_error($errors, 'email'); ?>
        </div>
        <div class="form-group">
            <label for="gop_y">Nội dung góp ý chi tiết <span class="req">*</span></label>
            <textarea id="gop_y" name="gop_y" class="form-control<?php echo input_invalid_class($errors, 'gop_y'); ?>" placeholder="Chia sẻ về vệ sinh, tốc độ mạng, chất lượng máy, máy chiếu..."><?php echo e($old['gop_y']); ?></textarea>
            <?php echo field_error($errors, 'gop_y'); ?>
        </div>
        <button type="submit" class="btn-submit">Gửi đánh giá →</button>
    </form>
</section>
</main>

<section class="records-section">
    <div class="records-header">
        <h2>Danh sách phản hồi đã gửi</h2>
        <span class="count-badge"><?php echo count($records); ?> đánh giá</span>
    </div>
    <div class="table-wrap">
        <?php if (empty($records)): ?>
            <div class="empty-state">Chưa có phản hồi nào được gửi trong phiên này.</div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Phòng</th>
                        <th>Đánh giá</th>
                        <th>Người gửi</th>
                        <th>Nội dung góp ý</th>
                        <th>Thời gian</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $i => $row):
                        $stars = (int)$row['muc_do'];
                        $cls = $stars >= 4 ? 'badge-low' : ($stars === 3 ? 'badge-mid' : 'badge-high');
                    ?>
                    <tr>
                        <td><strong><?php echo e($row['phong']); ?></strong></td>
                        <td><span class="badge <?php echo $cls; ?>"><?php echo $stars; ?> sao</span></td>
                        <td><?php echo e($row['email']); ?></td>
                        <td><?php echo e($row['gop_y']); ?></td>
                        <td><?php echo e($row['created']); ?></td>
                        <td><a class="btn-del" href="?delete=danh_gia&key=<?php echo (int)$i; ?>" onclick="return confirm('Xóa đánh giá này?');">Xóa</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>