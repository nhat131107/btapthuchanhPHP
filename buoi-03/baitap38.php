<?php
// Khởi tạo biến dữ liệu và thông báo
$hoTen = '';
$email = '';
$chuDe = 'Hỗ trợ kỹ thuật';
$noiDung = '';
$avatarPath = '';

$errors = [];
$fieldErrors = [
    'ho_ten' => '',
    'email' => '',
    'noi_dung' => '',
    'avatar' => '',
];
$successMessage = '';
$submittedData = null;

$danhSachChuDe = [
    'Hỗ trợ kỹ thuật',
    'Tư vấn dịch vụ',
    'Góp ý & Phản hồi',
    'Hợp tác',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy và làm sạch dữ liệu text
    $hoTen = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $chuDe = trim($_POST['chu_de'] ?? 'Hỗ trợ kỹ thuật');
    $noiDung = trim($_POST['noi_dung'] ?? '');

    if (!in_array($chuDe, $danhSachChuDe, true)) {
        $chuDe = 'Hỗ trợ kỹ thuật';
    }

    // 1. Validate Họ tên (không được rỗng)
    if ($hoTen === '') {
        $fieldErrors['ho_ten'] = 'Họ tên không được để trống.';
        $errors[] = $fieldErrors['ho_ten'];
    }

    // 2. Validate Email (đúng định dạng)
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fieldErrors['email'] = 'Email không đúng định dạng.';
        $errors[] = $fieldErrors['email'];
    }

    // 3. Validate Nội dung (không rỗng, từ 10 đến 500 ký tự)
    $doDaiNoiDung = mb_strlen($noiDung, 'UTF-8');
    if ($noiDung === '') {
        $fieldErrors['noi_dung'] = 'Nội dung không được để trống.';
        $errors[] = $fieldErrors['noi_dung'];
    } elseif ($doDaiNoiDung < 10 || $doDaiNoiDung > 500) {
        $fieldErrors['noi_dung'] = 'Nội dung phải từ 10 đến 500 ký tự.';
        $errors[] = $fieldErrors['noi_dung'];
    }

    // 4. Validate & xử lý upload Ảnh đại diện (nếu có chọn file)
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $fileError = $_FILES['avatar']['error'];
        if ($fileError !== UPLOAD_ERR_OK) {
            $fieldErrors['avatar'] = 'Tải ảnh đại diện thất bại (mã lỗi: ' . $fileError . ').';
            $errors[] = $fieldErrors['avatar'];
        } else {
            $maxSize = 2 * 1024 * 1024; // 2MB
            $fileSize = (int) $_FILES['avatar']['size'];
            $tmpName = $_FILES['avatar']['tmp_name'];

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($tmpName);

            $allowedMimeToExt = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
            ];

            if (!isset($allowedMimeToExt[$mimeType])) {
                $fieldErrors['avatar'] = 'Ảnh đại diện chỉ hỗ trợ định dạng JPG, PNG hoặc WEBP.';
                $errors[] = $fieldErrors['avatar'];
            } elseif ($fileSize > $maxSize) {
                $fieldErrors['avatar'] = 'Dung lượng ảnh đại diện không được vượt quá 2MB.';
                $errors[] = $fieldErrors['avatar'];
            }
        }
    }

    // Nếu không có lỗi -> lưu file ảnh và hiển thị thông báo thành công
    if (empty($errors)) {
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/uploads/avatars/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($_FILES['avatar']['tmp_name']);
            $allowedMimeToExt = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
            ];
            $ext = $allowedMimeToExt[$mimeType] ?? 'jpg';
            $fileName = 'avatar_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
                $avatarPath = 'uploads/avatars/' . $fileName;
            } else {
                $fieldErrors['avatar'] = 'Không thể lưu ảnh lên thư mục máy chủ.';
                $errors[] = $fieldErrors['avatar'];
            }
        }

        if (empty($errors)) {
            $successMessage = 'Gửi liên hệ thành công! Cảm ơn bạn đã gửi thông tin.';
            $submittedData = [
                'ho_ten' => $hoTen,
                'email' => $email,
                'chu_de' => $chuDe,
                'noi_dung' => $noiDung,
                'avatar' => $avatarPath,
            ];

            // Reset dữ liệu form sau khi gửi thành công
            $hoTen = '';
            $email = '';
            $chuDe = 'Hỗ trợ kỹ thuật';
            $noiDung = '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 32px 16px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f6f9;
            color: #1f2937;
        }
        .contact-card {
            max-width: 560px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 0;
            padding: 32px 36px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }
        .contact-title {
            margin: 0 0 8px;
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            color: #164b78;
        }
        .contact-subtitle {
            margin: 0 0 24px;
            text-align: center;
            font-size: 14px;
            color: #6b7280;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #111827;
        }
        .form-control {
            width: 100%;
            padding: 11px 14px;
            font-size: 15px;
            line-height: 1.4;
            color: #111827;
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 0;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .form-control.is-invalid {
            border-color: #e11d48;
            background-color: #fff5f5;
        }
        .form-control.is-invalid:focus {
            border-color: #e11d48;
            box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.15);
        }
        textarea.form-control {
            min-height: 130px;
            resize: vertical;
        }
        .file-input {
            width: 100%;
            padding: 9px 12px;
            font-size: 14px;
            border: 1px dashed #cbd5e1;
            border-radius: 0;
            background-color: #f9fafb;
        }
        .error-text {
            margin-top: 6px;
            font-size: 13px;
            color: #dc2626;
        }
        .alert-success {
            padding: 16px;
            margin-bottom: 20px;
            border-radius: 0;
            background-color: #ecfdf5;
            border: 1px solid #10b981;
            color: #065f46;
            font-size: 14px;
        }
        .submitted-summary {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #a7f3d0;
        }
        .submitted-summary p {
            margin: 4px 0;
        }
        .avatar-preview {
            margin-top: 10px;
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 0;
            border: 2px solid #10b981;
        }
        .btn-submit {
            width: 100%;
            padding: 13px 16px;
            margin-top: 6px;
            font-size: 16px;
            font-weight: 600;
            color: #ffffff;
            background-color: #1d70b8;
            border: none;
            border-radius: 0;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .btn-submit:hover {
            background-color: #155892;
        }
    </style>
</head>
<body>
    <div class="contact-card">
        <h1 class="contact-title">Liên hệ</h1>
        <p class="contact-subtitle">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

        <?php if ($successMessage !== ''): ?>
            <div class="alert-success">
                <strong><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></strong>
                <?php if ($submittedData !== null): ?>
                    <div class="submitted-summary">
                        <p><strong>Họ tên:</strong> <?= htmlspecialchars($submittedData['ho_ten'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php if ($submittedData['email'] !== ''): ?>
                            <p><strong>Email:</strong> <?= htmlspecialchars($submittedData['email'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                        <p><strong>Chủ đề:</strong> <?= htmlspecialchars($submittedData['chu_de'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Nội dung:</strong> <?= nl2br(htmlspecialchars($submittedData['noi_dung'], ENT_QUOTES, 'UTF-8')) ?></p>
                        <?php if ($submittedData['avatar'] !== ''): ?>
                            <p><strong>Ảnh đại diện:</strong></p>
                            <img src="<?= htmlspecialchars($submittedData['avatar'], ENT_QUOTES, 'UTF-8') ?>" alt="Ảnh đại diện" class="avatar-preview">
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" novalidate>
            <div class="form-group">
                <label for="ho_ten" class="form-label">Họ tên</label>
                <input
                    type="text"
                    id="ho_ten"
                    name="ho_ten"
                    class="form-control <?= $fieldErrors['ho_ten'] !== '' ? 'is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($hoTen, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Nhập họ và tên"
                >
                <?php if ($fieldErrors['ho_ten'] !== ''): ?>
                    <div class="error-text"><?= htmlspecialchars($fieldErrors['ho_ten'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control <?= $fieldErrors['email'] !== '' ? 'is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="example@domain.com"
                >
                <?php if ($fieldErrors['email'] !== ''): ?>
                    <div class="error-text"><?= htmlspecialchars($fieldErrors['email'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="chu_de" class="form-label">Chủ đề</label>
                <select id="chu_de" name="chu_de" class="form-control">
                    <?php foreach ($danhSachChuDe as $itemChuDe): ?>
                        <option value="<?= htmlspecialchars($itemChuDe, ENT_QUOTES, 'UTF-8') ?>" <?= $chuDe === $itemChuDe ? 'selected' : '' ?>>
                            <?= htmlspecialchars($itemChuDe, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="avatar" class="form-label">Ảnh đại diện (JPG, PNG, WEBP - tối đa 2MB)</label>
                <input
                    type="file"
                    id="avatar"
                    name="avatar"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="file-input <?= $fieldErrors['avatar'] !== '' ? 'is-invalid' : '' ?>"
                >
                <?php if ($fieldErrors['avatar'] !== ''): ?>
                    <div class="error-text"><?= htmlspecialchars($fieldErrors['avatar'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="noi_dung" class="form-label">Nội dung</label>
                <textarea
                    id="noi_dung"
                    name="noi_dung"
                    class="form-control <?= $fieldErrors['noi_dung'] !== '' ? 'is-invalid' : '' ?>"
                    placeholder="Nhập nội dung liên hệ..."
                ><?= htmlspecialchars($noiDung, ENT_QUOTES, 'UTF-8') ?></textarea>
                <?php if ($fieldErrors['noi_dung'] !== ''): ?>
                    <div class="error-text"><?= htmlspecialchars($fieldErrors['noi_dung'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit">Gửi liên hệ</button>
        </form>
    </div>
</body>
</html>
