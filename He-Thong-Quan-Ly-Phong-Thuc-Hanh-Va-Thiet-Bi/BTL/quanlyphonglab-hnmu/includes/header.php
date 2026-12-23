<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'form1_dangky_phong.php');
$ctaLabel = $cta_label ?? 'Đăng ký';
$ctaLink  = $cta_link  ?? 'form1_dangky_phong.php';
$hasLogo  = file_exists(__DIR__ . '/../assets/logo-hnmu.png');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? e($page_title) . ' | HNMU Lab' : 'Hệ thống Quản lý Phòng thực hành & Thiết bị'; ?></title>
    <link rel="stylesheet" href="assets/style.css?v=3">
</head>
<body>
<div class="app-window">
    <header class="navbar">
        <div class="nav-left">
            <a href="form1_dangky_phong.php" class="brand">
                <?php if ($hasLogo): ?>
                    <img src="assets/logo-hnmu.png" alt="Logo Trường Đại học Thủ đô Hà Nội">
                <?php else: ?>
                    <span class="brand-fallback">HNMU</span>
                <?php endif; ?>
                <span>ĐH THỦ ĐÔ HÀ NỘI</span>
            </a>
            <ul class="nav-links">
                <li><a href="form1_dangky_phong.php" class="<?php echo $currentPage === 'form1_dangky_phong.php' ? 'active' : ''; ?>">Phòng thực hành</a></li>
                <li><a href="form2_bao_hong.php" class="<?php echo $currentPage === 'form2_bao_hong.php' ? 'active' : ''; ?>">Báo hỏng</a></li>
                <li><a href="form3_them_thietbi.php" class="<?php echo $currentPage === 'form3_them_thietbi.php' ? 'active' : ''; ?>">Thiết bị</a></li>
                <li><a href="form4_muon_tra.php" class="<?php echo $currentPage === 'form4_muon_tra.php' ? 'active' : ''; ?>">Mượn trả</a></li>
                <li><a href="form5_danh_gia.php" class="<?php echo $currentPage === 'form5_danh_gia.php' ? 'active' : ''; ?>">Đánh giá</a></li>
            </ul>
        </div>
        <div class="nav-right">
            <a href="<?php echo e($ctaLink); ?>" class="btn-pill"><?php echo e($ctaLabel); ?></a>
        </div>
    </header>
    <main class="content-grid">