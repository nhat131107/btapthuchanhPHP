<?php
$tenDeTai = "Hệ Thống Quản Lý Phòng Thực Hành Và Thiết Bị";
$maDeTai = "Đề tài 04";
$moTaDeTai = "Hệ thống hỗ trợ theo dõi lịch sử dụng phòng thực hành, quản lý danh mục và trạng thái thiết bị, ghi nhận mượn trả và báo hỏng thiết bị.";

$thanhVien = [
    ["stt" => 1, "hoTen" => "Phạm Tiến Thành", "maSv" => "225002037", "lop" => "CNTTD2025A", "vaiTro" => "Nhóm trưởng, CSDL & phân quyền"],
    ["stt" => 2, "hoTen" => "Trần Thành Tài",  "maSv" => "225002035", "lop" => "CNTTD2025A", "vaiTro" => "Quản lý phòng thực hành & lịch"],
    ["stt" => 3, "hoTen" => "Trần Tuấn Vương", "maSv" => "225002058", "lop" => "CNTTD2025A", "vaiTro" => "Quản lý danh mục & trạng thái thiết bị"],
    ["stt" => 4, "hoTen" => "Phạm Văn Nhật",   "maSv" => "225002020", "lop" => "CNTTD2025A", "vaiTro" => "Mượn trả & báo hỏng thiết bị"],
    ["stt" => 5, "hoTen" => "Bùi Quang Anh",   "maSv" => "225001968", "lop" => "CNTTD2025A", "vaiTro" => "Giao diện & báo cáo thống kê"],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu - <?php echo htmlspecialchars($tenDeTai); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 860px;
            margin: 32px auto;
            padding: 0 16px;
            line-height: 1.5;
            color: #222;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        a {
            color: #0b57d0;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <p><a href="index.php">Quay lại trang chủ</a></p>

    <h1>Giới thiệu đề tài</h1>
    <p><strong>Tên đề tài:</strong> <?php echo htmlspecialchars($tenDeTai); ?> (<?php echo htmlspecialchars($maDeTai); ?>)</p>
    <p><strong>Mô tả dự kiến:</strong> <?php echo htmlspecialchars($moTaDeTai); ?></p>

    <h2>Danh sách thành viên nhóm (5 thành viên)</h2>
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Họ và tên</th>
                <th>Mã sinh viên</th>
                <th>Lớp</th>
                <th>Nhiệm vụ dự kiến</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($thanhVien as $tv): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string)$tv["stt"]); ?></td>
                    <td><?php echo htmlspecialchars($tv["hoTen"]); ?></td>
                    <td><?php echo htmlspecialchars($tv["maSv"]); ?></td>
                    <td><?php echo htmlspecialchars($tv["lop"]); ?></td>
                    <td><?php echo htmlspecialchars($tv["vaiTro"]); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>