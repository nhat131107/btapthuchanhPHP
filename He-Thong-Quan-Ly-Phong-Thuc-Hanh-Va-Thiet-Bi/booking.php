<?php
session_start();

$errors = [];
$success = "";

$room = "";
$start = "";
$end = "";
$purpose = "";

// Tao CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Kiem tra CSRF
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $errors[] = "Yeu cau khong hop le!";
    }

    $room = trim($_POST["room"] ?? "");
    $start = trim($_POST["start"] ?? "");
    $end = trim($_POST["end"] ?? "");
    $purpose = trim($_POST["purpose"] ?? "");

    if ($room == "") {
        $errors[] = "Vui long chon phong!";
    }

    if ($start == "" || $end == "") {
        $errors[] = "Vui long nhap day du thoi gian!";
    } elseif (strtotime($end) <= strtotime($start)) {
        $errors[] = "Thoi gian ket thuc phai lon hon bat dau!";
    }

    if ($purpose == "") {
        $errors[] = "Vui long nhap muc dich su dung!";
    } elseif (mb_strlen($purpose) > 500) {
        $errors[] = "Muc dich toi da 500 ky tu!";
    }

    if (empty($errors)) {
        $success = "Du lieu hop le! Co the chuyen sang buoc luu booking.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dat phong thuc hanh</title>
</head>
<body>

<h2>FORM DAT PHONG THUC HANH</h2>

<?php foreach ($errors as $error): ?>
    <p style="color:red">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endforeach; ?>

<?php if ($success): ?>
    <p style="color:green">
        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

    <label>Chon phong:</label><br>
    <select name="room">
        <option value="">-- Chon phong --</option>
        <option value="P101">Phong P101</option>
        <option value="P102">Phong P102</option>
        <option value="P103">Phong P103</option>
    </select>
    <br><br>

    <label>Thoi gian bat dau:</label><br>
    <input type="datetime-local" name="start"
           value="<?= htmlspecialchars($start) ?>">
    <br><br>

    <label>Thoi gian ket thuc:</label><br>
    <input type="datetime-local" name="end"
           value="<?= htmlspecialchars($end) ?>">
    <br><br>

    <label>Muc dich su dung:</label><br>
    <textarea name="purpose"><?= htmlspecialchars($purpose) ?></textarea>
    <br><br>

    <button type="submit">Gui yeu cau</button>
</form>

</body>
</html