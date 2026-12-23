<?php
require_once 'includes/config.php';

$page_title = 'Phiếu mượn trả thiết bị thực hành';
$cta_label  = 'Mượn thiết bị';
$cta_link   = 'form4_muon_tra.php';

$message = '';
$errors  = [];
$old = [
    'nguoi_muon' => '',
    'thiet_bi'   => '',
    'so_luong'   => '1',
    'ngay_muon'  => date('Y-m-d'),
    'han_tra'    => date('Y-m-d', strtotime('+7 days')),
    'ghi_chu'    => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors['form'] = 'Phiên làm việc không hợp lệ, vui lòng tải lại trang.';
    } else {
        $old['nguoi_muon'] = normalize_text((string)($_POST['nguoi_muon'] ?? ''));
        $old['thiet_bi']   = normalize_text((string)($_POST['thiet_bi'] ?? ''));
        $old['so_luong']   = trim((string)($_POST['so_luong'] ?? ''));
        $old['ngay_muon']  = trim((string)($_POST['ngay_muon'] ?? ''));
        $old['han_tra']    = trim((string)($_POST['han_tra'] ?? ''));
        $old['ghi_chu']    = normalize_text((string)($_POST['ghi_chu'] ?? ''));

        if ($old['nguoi_muon'] === '') {
            $errors['nguoi_muon'] = 'Vui lòng nhập họ và tên người mượn.';
        } elseif (mb_strlen($old['nguoi_muon'], 'UTF-8') < 3 || mb_strlen($old['nguoi_muon'], 'UTF-8') > 80) {
            $errors['nguoi_muon'] = 'Tên người mượn phải từ 3 đến 80 ký tự.';
        }

        if ($old['thiet_bi'] === '') {
            $errors['thiet_bi'] = 'Vui lòng nhập thiết bị cần mượn.';
        } elseif (mb_strlen($old['thiet_bi'], 'UTF-8') < 2 || mb_strlen($old['thiet_bi'], 'UTF-8') > 100) {
            $errors['thiet_bi'] = 'Tên thiết bị phải từ 2 đến 100 ký tự.';
        }

        $soLuongInt = filter_var($old['so_luong'], FILTER_VALIDATE_INT);
        if ($soLuongInt === false || $soLuongInt < 1 || $soLuongInt > 100) {
            $errors['so_luong'] = 'Số lượng phải là số nguyên từ 1 đến 100.';
        }

        $dMuon = DateTime::createFromFormat('Y-m-d', $old['ngay_muon']);
        $dTra  = DateTime::createFromFormat('Y-m-d', $old['han_tra']);
        if (!$dMuon || $dMuon->format('Y-m-d') !== $old['ngay_muon']) {
            $errors['ngay_muon'] = 'Ngày mượn không hợp lệ.';
        }
        if (!$dTra || $dTra->format('Y-m-d') !== $old['han_tra']) {
            $errors['han_tra'] = 'Hạn trả không hợp lệ.';
        } elseif (empty($errors['ngay_muon']) && $old['han_tra'] < $old['ngay_muon']) {
            $errors['han_tra'] = 'Hạn trả không được nhỏ hơn ngày mượn.';
        }

        if ($old['ghi_chu'] !== '' && mb_strlen($old['ghi_chu'], 'UTF-8') > 300) {
            $errors['ghi_chu'] = 'Ghi chú tối đa 300 ký tự.';
        }

        if (empty($errors)) {
            $_SESSION['muon_tra'][] = [
                'nguoi_muon' => $old['nguoi_muon'],
                'thiet_bi'   => $old['thiet_bi'],
                'so_luong'   => (int)$soLuongInt,
                'thoi_gian'  => $old['ngay_muon'] . ' → ' . $old['han_tra'],
                'ghi_chu'    => $old['ghi_chu'] !== '' ? $old['ghi_chu'] : 'Phục vụ thực hành',
            ];
            $message = 'Tạo phiếu mượn thành công cho ' . $old['nguoi_muon'] . ' (' . $soLuongInt . ' × ' . $old['thiet_bi'] . ').';
            $old['nguoi_muon'] = '';
            $old['thiet_bi'] = '';
            $old['so_luong'] = '1';
            $old['ghi_chu'] = '';
        }
    }
}

$records = $_SESSION['muon_tra'] ?? [];
include 'includes/header.php';
?>
<section class="info-side">
    <h1>Phiếu mượn trả<br>thiết bị thực hành</h1>
    <p class="subtitle">Sinh viên và giảng viên đăng ký mượn dụng cụ, thiết bị rời phục vụ thực hành tại các phòng máy Trường Đại học Thủ đô Hà Nội.</p>
    <div class="meta-list">
        <div class="meta-item"><span class="meta-icon">📋</span><span>Quy định: Trả thiết bị đúng hiện trạng ban đầu</span></div>
        <div class="meta-item"><span class="meta-icon">📅</span><span>Thời gian mượn: Tối đa 7 ngày làm việc</span></div>
        <div class="meta-item"><span class="meta-icon">📞</span><span>Hotline quản lý thiết bị: (024) 3833-0708</span></div>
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
            <label for="nguoi_muon">Họ và tên người mượn <span class="req">*</span></label>
            <input type="text" id="nguoi_muon" name="nguoi_muon" class="form-control<?php echo input_invalid_class($errors, 'nguoi_muon'); ?>" value="<?php echo e($old['nguoi_muon']); ?>" placeholder="Nhập họ tên người mượn">
            <?php echo field_error($errors, 'nguoi_muon'); ?>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="thiet_bi">Thiết bị cần mượn <span class="req">*</span></label>
                <input type="text" id="thiet_bi" name="thiet_bi" class="form-control<?php echo input_invalid_class($errors, 'thiet_bi'); ?>" value="<?php echo e($old['thiet_bi']); ?>" placeholder="VD: Bộ kit Arduino Uno">
                <?php echo field_error($errors, 'thiet_bi'); ?>
            </div>
            <div class="form-group">
                <label for="so_luong">Số lượng <span class="req">*</span></label>
                <input type="number" id="so_luong" name="so_luong" class="form-control<?php echo input_invalid_class($errors, 'so_luong'); ?>" value="<?php echo e($old['so_luong']); ?>" min="1" max="100">
                <?php echo field_error($errors, 'so_luong'); ?>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="ngay_muon">Ngày mượn</label>
                <input type="date" id="ngay_muon" name="ngay_muon" class="form-control<?php echo input_invalid_class($errors, 'ngay_muon'); ?>" value="<?php echo e($old['ngay_muon']); ?>">
                <?php echo field_error($errors, 'ngay_muon'); ?>
            </div>
            <div class="form-group">
                <label for="han_tra">Hạn trả</label>
                <input type="date" id="han_tra" name="han_tra" class="form-control<?php echo input_invalid_class($errors, 'han_tra'); ?>" value="<?php echo e($old['han_tra']); ?>">
                <?php echo field_error($errors, 'han_tra'); ?>
            </div>
        </div>
        <div class="form-group">
            <label for="ghi_chu">Ghi chú kèm theo</label>
            <textarea id="ghi_chu" name="ghi_chu" class="form-control<?php echo input_invalid_class($errors, 'ghi_chu'); ?>" placeholder="Lý do mượn, mục đích học tập/nghiên cứu..."><?php echo e($old['ghi_chu']); ?></textarea>
            <?php echo field_error($errors, 'ghi_chu'); ?>
        </div>
        <button type="submit" class="btn-submit">Xác nhận mượn →</button>
    </form>
</section>
</main>

<section class="records-section">
    <div class="records-header">
        <h2>Danh sách phiếu mượn đang mở</h2>
        <span class="count-badge"><?php echo count($records); ?> phiếu</span>
    </div>
    <div class="table-wrap">
        <?php if (empty($records)): ?>
            <div class="empty-state">Chưa có phiếu mượn thiết bị nào trong phiên này.</div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Người mượn</th>
                        <th>Thiết bị</th>
                        <th>Số lượng</th>
                        <th>Thời gian</th>
                        <th>Ghi chú</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $i => $row): ?>
                    <tr>
                        <td><strong><?php echo e($row['nguoi_muon']); ?></strong></td>
                        <td><?php echo e($row['thiet_bi']); ?></td>
                        <td><?php echo (int)$row['so_luong']; ?></td>
                        <td><?php echo e($row['thoi_gian']); ?></td>
                        <td><?php echo e($row['ghi_chu']); ?></td>
                        <td><a class="btn-del" href="?delete=muon_tra&key=<?php echo (int)$i; ?>" onclick="return confirm('Xóa phiếu mượn này?');">Xóa</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>