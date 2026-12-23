<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Ho_Chi_Minh');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
}

function verify_csrf(): bool
{
    return isset($_POST['csrf_token'])
        && is_string($_POST['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

/**
 * Chuẩn hóa chuỗi đầu vào: cắt khoảng trắng đầu/cuối và gộp khoảng trắng thừa.
 * Không mã hóa HTML tại đây để tránh double-encoding.
 */
function normalize_text(string $value): string
{
    $value = trim($value);
    $normalized = preg_replace('/\s+/u', ' ', $value);
    return $normalized !== null ? $normalized : $value;
}

/**
 * Mã hóa dữ liệu trước khi xuất ra HTML để phòng chống XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function input_invalid_class(array $errors, string $key): string
{
    return empty($errors[$key]) ? '' : ' is-invalid';
}

function field_error(array $errors, string $key): string
{
    if (empty($errors[$key])) {
        return '';
    }
    return '<small class="field-error">' . e($errors[$key]) . '</small>';
}

$DANH_SACH_PHONG = [
    'Lab 301 - Lập trình (Tòa B, Cầu Giấy)',
    'Lab 302 - Mạng máy tính (Tòa B, Cầu Giấy)',
    'Lab 405 - IoT & Nhúng (Tòa B, Cầu Giấy)',
    'Lab 201 - Cơ sở dữ liệu (Cơ sở Ba Vì)',
];

$CA_THUC_HANH = [
    'Ca 1 (07:00 - 09:30)',
    'Ca 2 (09:30 - 12:00)',
    'Ca 3 (13:00 - 15:30)',
    'Ca 4 (15:30 - 18:00)',
];

$LOAI_THIET_BI = [
    'Máy tính để bàn',
    'Thiết bị mạng (Switch/Router)',
    'Máy chiếu & Âm thanh',
    'Kit IoT / Arduino',
];

// Xóa bản ghi trong SESSION theo bucket và chỉ số
if (isset($_GET['delete'], $_GET['key'])) {
    $bucket = (string)$_GET['delete'];
    $index = filter_var($_GET['key'], FILTER_VALIDATE_INT);
    $allowedBuckets = ['dangky_phong', 'bao_hong', 'thiet_bi', 'muon_tra', 'danh_gia'];

    if ($index !== false && $index >= 0 && in_array($bucket, $allowedBuckets, true) && isset($_SESSION[$bucket][$index])) {
        unset($_SESSION[$bucket][$index]);
        $_SESSION[$bucket] = array_values($_SESSION[$bucket]);
    }

    $redirect = strtok($_SERVER['REQUEST_URI'] ?? '', '?') ?: 'form1_dangky_phong.php';
    header('Location: ' . $redirect);
    exit;
}