<?php
require_once 'includes/config.php';

$page_title = 'Đăng ký mượn phòng thực hành';
$cta_label  = 'Đăng ký';
$cta_link   = 'form1_dangky_phong.php';

$message = '';
$errors  = [];
$old = [
    'ho_ten'   => '',
    'ma_sv'    => '',
    'phong'    => '',
    'ngay'     => date('Y-m-d'),
    'ca_hoc'   => $CA_THUC_HANH[0],
    'muc_dich' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors['form'] = 'Phiên làm việc không hợp lệ, vui lòng tải lại trang.';
    } else {
        $old['ho_ten']   = normalize_text((string)($_POST['ho_ten'] ?? ''));
        $old['ma_sv']    = mb_strtoupper(normalize_text((string)($_POST['ma_sv'] ?? '')), 'UTF-8');
        $old['phong']    = normalize_text((string)($_POST['phong'] ?? ''));
        $old['ngay']     = trim((string)($_POST['ngay'] ?? ''));
        $old['ca_hoc']   = normalize_text((string)($_POST['ca_hoc'] ?? ''));
        $old['muc_dich'] = normalize_text((string)($_POST['muc_dich'] ?? ''));

        if ($old['ho_ten'] === '') {
            $errors['ho_ten'] = 'Vui lòng nhập họ và tên.';
        } elseif (mb_strlen($old['ho_ten'], 'UTF-8') < 3 || mb_strlen($old['ho_ten'], 'UTF-8') > 80) {
            $errors['ho_ten'] = 'Họ và tên phải từ 3 đến 80 ký tự.';
        }

        if ($old['ma_sv'] === '') {
            $errors['ma_sv'] = 'Vui lòng nhập mã sinh viên hoặc mã cán bộ.';
        } elseif (!preg_match('/^[A-Z0-9_-]{5,15}$/', $old['ma_sv'])) {
            $errors['ma_sv'] = 'Mã SV/CB gồm 5–15 ký tự chữ, số, dấu gạch ngang hoặc gạch dưới.';
        }

        if ($old['phong'] === '' || !in_array($old['phong'], $DANH_SACH_PHONG, true)) {
            $errors['phong'] = 'Vui lòng chọn phòng thực hành hợp lệ.';
        }

        $dateObj = DateTime::createFromFormat('Y-m-d', $old['ngay']);
        if (!$dateObj || $dateObj->format('Y-m-d') !== $old['ngay']) {
            $errors['ngay'] = 'Ngày mượn không đúng định dạng.';
        } elseif ($old['ngay'] < date('Y-m-d')) {
            $errors['ngay'] = 'Ngày mượn không được nhỏ hơn ngày hiện tại.';
        }

        if (!in_array($old['ca_hoc'], $CA_THUC_HANH, true)) {
            $errors['ca_hoc'] = 'Ca thực hành không hợp lệ.';
        }

        if ($old['muc_dich'] !== '' && mb_strlen($old['muc_dich'], 'UTF-8') > 300) {
            $errors['muc_dich'] = 'Mục đích sử dụng tối đa 300 ký tự.';
        }

        if (empty($errors)) {
            $_SESSION['dangky_phong'][] = [
                'ho_ten'   => $old['ho_ten'],
                'ma_sv'    => $old['ma_sv'],
                'phong'    => $old['phong'],
                'ngay_ca'  => $old['ngay'] . ' — ' . $old['ca_hoc'],
                'muc_dich' => $old['muc_dich'] !== '' ? $old['muc_dich'] : 'Thực hành môn học',
                'created'  => date('d/m/Y H:i'),
            ];
            $message = 'Đã gửi yêu cầu đăng ký ' . $old['phong'] . ' cho ' . $old['ho_ten'] . ' thành công.';
            $old['ho_ten'] = '';
            $old['ma_sv'] = '';
            $old['muc_dich'] = '';
        }
    }
}

$records = $_SESSION['dangky_phong'] ?? [];
include 'includes/header.php';
?>
<section class="info-side">
    <h1>Đăng ký mượn<br>phòng thực hành</h1>
    <p class="subtitle">Sinh viên và giảng viên đăng ký sử dụng phòng máy, phòng thực hành phục vụ học tập và nghiên cứu khoa học tại Trường Đại học Thủ đô Hà Nội.</p>
    <div class="meta-list">
        <div class="meta-item"><span class="meta-icon">✉</span><span>lab@hnmu.edu.vn</span></div>
        <div class="meta-item"><span class="meta-icon">📍</span><span>Số 98 Dương Quảng Hàm, Cầu Giấy, Hà Nội</span></div>
        <div class="meta-item"><span class="meta-icon">📞</span><span>(024) 3833-0708</span></div>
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
            <label for="ho_ten">Họ và tên sinh viên / giảng viên <span class="req">*</span></label>
            <input type="text" id="ho_ten" name="ho_ten" class="form-control<?php echo input_invalid_class($errors, 'ho_ten'); ?>" value="<?php echo e($old['ho_ten']); ?>" placeholder="Nhập họ và tên đầy đủ">
            <?php echo field_error($errors, 'ho_ten'); ?>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="ma_sv">Mã sinh viên / Mã cán bộ <span class="req">*</span></label>
                <input type="text" id="ma_sv" name="ma_sv" class="form-control<?php echo input_invalid_class($errors, 'ma_sv'); ?>" value="<?php echo e($old['ma_sv']); ?>" placeholder="VD: 225002035">
                <?php echo field_error($errors, 'ma_sv'); ?>
            </div>
            <div class="form-group">
                <label for="phong">Chọn phòng thực hành <span class="req">*</span></label>
                <select id="phong" name="phong" class="form-control<?php echo input_invalid_class($errors, 'phong'); ?>">
                    <option value="">-- Chọn phòng --</option>
                    <?php foreach ($DANH_SACH_PHONG as $phong): ?>
                        <option value="<?php echo e($phong); ?>" <?php echo ($old['phong'] === $phong) ? 'selected' : ''; ?>><?php echo e($phong); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php echo field_error($errors, 'phong'); ?>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="ngay">Ngày mượn <span class="req">*</span></label>
                <input type="date" id="ngay" name="ngay" class="form-control<?php echo input_invalid_class($errors, 'ngay'); ?>" value="<?php echo e($old['ngay']); ?>">
                <?php echo field_error($errors, 'ngay'); ?>
            </div>
            <div class="form-group">
                <label for="ca_hoc">Ca thực hành</label>
                <select id="ca_hoc" name="ca_hoc" class="form-control<?php echo input_invalid_class($errors, 'ca_hoc'); ?>">
                    <?php foreach ($CA_THUC_HANH as $ca): ?>
                        <option value="<?php echo e($ca); ?>" <?php echo ($old['ca_hoc'] === $ca) ? 'selected' : ''; ?>><?php echo e($ca); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php echo field_error($errors, 'ca_hoc'); ?>
            </div>
        </div>
        <div class="form-group">
            <label for="muc_dich">Mục đích sử dụng</label>
            <textarea id="muc_dich" name="muc_dich" class="form-control<?php echo input_invalid_class($errors, 'muc_dich'); ?>" placeholder="Nhập mục đích sử dụng phòng thực hành..."><?php echo e($old['muc_dich']); ?></textarea>
            <?php echo field_error($errors, 'muc_dich'); ?>
        </div>
        <button type="submit" class="btn-submit">Gửi yêu cầu →</button>
    </form>
</section>
</main>

<section class="records-section">
    <div class="records-header">
        <h2>Danh sách yêu cầu đăng ký phòng</h2>
        <span class="count-badge"><?php echo count($records); ?> bản ghi</span>
    </div>
    <div class="table-wrap">
        <?php if (empty($records)): ?>
            <div class="empty-state">Chưa có yêu cầu đăng ký nào trong phiên này.</div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Người đăng ký</th>
                        <th>Mã SV/CB</th>
                        <th>Phòng</th>
                        <th>Ngày & Ca</th>
                        <th>Mục đích</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $i => $row): ?>
                    <tr>
                        <td><strong><?php echo e($row['ho_ten']); ?></strong></td>
                        <td><?php echo e($row['ma_sv']); ?></td>
                        <td><?php echo e($row['phong']); ?></td>
                        <td><?php echo e($row['ngay_ca']); ?></td>
                        <td><?php echo e($row['muc_dich']); ?></td>
                        <td><a class="btn-del" href="?delete=dangky_phong&key=<?php echo (int)$i; ?>" onclick="return confirm('Xóa bản ghi này?');">Xóa</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>