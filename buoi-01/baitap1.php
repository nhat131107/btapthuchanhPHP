<?php
// 1. Tạo mảng gồm 5 sinh viên
$students = [
    ["name" => "Nguyễn Văn An",  "class" => "CNTT1", "a11" => 8.5, "a12" => 8.0, "a2" => 9.0],
    ["name" => "Trần Thị Bình",  "class" => "CNTT1", "a11" => 7.0, "a12" => 7.5, "a2" => 7.0],
    ["name" => "Lê Minh Châu",   "class" => "CNTT2", "a11" => 6.0, "a12" => 5.5, "a2" => 6.0],
    ["name" => "Phạm Quốc Dũng", "class" => "CNTT2", "a11" => 4.0, "a12" => 5.0, "a2" => 4.5],
    ["name" => "Hoàng Thu Hà",   "class" => "CNTT3", "a11" => 9.0, "a12" => 8.5, "a2" => 8.5],
];

// 2. Hàm tính điểm tổng kết học phần (A11: 30%, A12: 30%, A2: 40%)
function tinhDiemTongKet($a11, $a12, $a2) {
    $diem = $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
    return round($diem, 2);
}

// 3. Hàm phân loại kết quả (>=8: Giỏi, >=6.5: Khá, >=5: Trung bình, <5: Yếu/Kém)
function phanLoai($diemTongKet) {
    if ($diemTongKet >= 8) {
        return "Giỏi";
    } elseif ($diemTongKet >= 6.5) {
        return "Khá";
    } elseif ($diemTongKet >= 5) {
        return "Trung bình";
    } else {
        return "Yếu";
    }
}

// 4. Xử lý và validate form (Yêu cầu 2)
$errors = [];
$ketQuaForm = null;

$nameInput  = trim($_POST["name"] ?? "");
$classInput = trim($_POST["class"] ?? "");
$a11Input   = $_POST["a11"] ?? "";
$a12Input   = $_POST["a12"] ?? "";
$a2Input    = $_POST["a2"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($nameInput === "") {
        $errors[] = "Vui lòng nhập tên sinh viên.";
    }
    if ($classInput === "") {
        $errors[] = "Vui lòng nhập lớp.";
    }

    // Kiểm tra điểm phải là số và nằm trong khoảng 0 - 10
    foreach (["a11" => "Điểm A11", "a12" => "Điểm A12", "a2" => "Điểm A2"] as $key => $label) {
        $val = $_POST[$key] ?? "";
        if ($val === "" || !is_numeric($val) || $val < 0 || $val > 10) {
            $errors[] = "$label phải là số từ 0 đến 10.";
        }
    }

    if (empty($errors)) {
        $tk = tinhDiemTongKet((float)$a11Input, (float)$a12Input, (float)$a2Input);
        $ketQuaForm = [
            "name"     => $nameInput,
            "tong_ket" => $tk,
            "xep_loai" => phanLoai($tk)
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; line-height: 1.5; }
        table { border-collapse: collapse; width: 100%; max-width: 750px; margin-bottom: 25px; }
        th, td { border: 1px solid #999; padding: 8px 10px; text-align: center; }
        th { background: #f0f0f0; }
        td.left { text-align: left; }
        form { max-width: 420px; padding: 15px; border: 1px solid #ccc; border-radius: 6px; }
        .row { margin-bottom: 10px; }
        label { display: inline-block; width: 100px; }
        input { padding: 5px; width: 220px; }
        .error { color: red; margin-bottom: 10px; }
        .result { margin-top: 15px; padding: 12px; background: #eef7ee; border: 1px solid #8bc38b; max-width: 420px; }
    </style>
</head>
<body>

    <!-- YÊU CẦU 1 -->
    <h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Tên</th>
                <th>Lớp</th>
                <th>A11 (30%)</th>
                <th>A12 (30%)</th>
                <th>A2 (40%)</th>
                <th>Tổng kết</th>
                <th>Phân loại</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $index => $sv): ?>
                <?php $tk = tinhDiemTongKet($sv["a11"], $sv["a12"], $sv["a2"]); ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td class="left"><?= htmlspecialchars($sv["name"]) ?></td>
                    <td><?= htmlspecialchars($sv["class"]) ?></td>
                    <td><?= $sv["a11"] ?></td>
                    <td><?= $sv["a12"] ?></td>
                    <td><?= $sv["a2"] ?></td>
                    <td><strong><?= $tk ?></strong></td>
                    <td><?= phanLoai($tk) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- YÊU CẦU 2 -->
    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $err): ?>
                <div>- <?= htmlspecialchars($err) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="row">
            <label for="name">Tên:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($nameInput) ?>">
        </div>
        <div class="row">
            <label for="class">Lớp:</label>
            <input type="text" id="class" name="class" value="<?= htmlspecialchars($classInput) ?>">
        </div>
        <div class="row">
            <label for="a11">Điểm A11:</label>
            <input type="number" step="0.1" id="a11" name="a11" value="<?= htmlspecialchars($a11Input) ?>">
        </div>
        <div class="row">
            <label for="a12">Điểm A12:</label>
            <input type="number" step="0.1" id="a12" name="a12" value="<?= htmlspecialchars($a12Input) ?>">
        </div>
        <div class="row">
            <label for="a2">Điểm A2:</label>
            <input type="number" step="0.1" id="a2" name="a2" value="<?= htmlspecialchars($a2Input) ?>">
        </div>
        <button type="submit">Tính điểm & Phân loại</button>
    </form>

    <?php if ($ketQuaForm !== null): ?>
        <div class="result">
            <strong>Kết quả sinh viên:</strong><br>
            Tên: <?= htmlspecialchars($ketQuaForm["name"]) ?><br>
            Điểm tổng kết: <strong><?= $ketQuaForm["tong_ket"] ?></strong><br>
            Phân loại: <strong><?= htmlspecialchars($ketQuaForm["xep_loai"]) ?></strong>
        </div>
    <?php endif; ?>

</body>
</html>
