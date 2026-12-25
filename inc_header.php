<?php
require_once __DIR__ . '/inc_track.php';
ghi_luot_xem();

$currentPage = basename($_SERVER['SCRIPT_NAME']);
$pageTitle = $pageTitle ?? 'KT-SOFT — Phần mềm quản lý cho cửa hàng và doanh nghiệp nhỏ';
$pageDesc = $pageDesc ?? 'KT-SOFT phát triển phần mềm quản lý bán hàng, kế toán và công việc cho cửa hàng, hộ kinh doanh và doanh nghiệp nhỏ tại Việt Nam.';
?><!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDesc, ENT_QUOTES, 'UTF-8') ?>">
<?php $canonicalUrl = 'https://kt-soft.vn/' . $currentPage; ?>
<link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="KT-SOFT">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDesc, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:locale" content="vi_VN">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($pageDesc, ENT_QUOTES, 'UTF-8') ?>">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/img/logo-32.png">
<link rel="icon" type="image/png" sizes="64x64" href="/assets/img/logo-64.png">
<link rel="apple-touch-icon" href="/assets/img/logo.png">
<link rel="shortcut icon" href="/assets/img/logo-32.png">
<meta property="og:image" content="https://kt-soft.vn/assets/img/logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<?php
$ldApps = [
    'san-pham-qlbh2.php' => ['QLBH-CLOUD', 'BusinessApplication', 'Web'],
    'san-pham-qlbh-soft.php' => ['QLBH-SOFT', 'BusinessApplication', 'Windows'],
    'san-pham-qlcf-soft.php' => ['QLCF-SOFT', 'BusinessApplication', 'Windows'],
    'san-pham-qlnh-soft.php' => ['QLNH-SOFT', 'BusinessApplication', 'Windows'],
    'san-pham-qlcv.php' => ['QLCV', 'BusinessApplication', 'Windows'],
    'san-pham-ke-toan.php' => ['KT-SOFT Kế toán', 'FinanceApplication', 'Windows'],
    'san-pham-hkd.php' => ['Kế toán HKD', 'FinanceApplication', 'Web'],
    'san-pham-ktdn.php' => ['Quản lý doanh nghiệp', 'BusinessApplication', 'Web'],
];
if ($currentPage === 'index.php') {
    $ld = ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'KT-SOFT', 'url' => 'https://kt-soft.vn/',
        'logo' => 'https://kt-soft.vn/assets/img/logo.png', 'email' => 'hoangnamcnc@gmail.com'];
} elseif (isset($ldApps[$currentPage])) {
    [$ldName, $ldCat, $ldOs] = $ldApps[$currentPage];
    $ld = ['@context' => 'https://schema.org', '@type' => 'SoftwareApplication', 'name' => $ldName, 'applicationCategory' => $ldCat,
        'operatingSystem' => $ldOs, 'description' => $pageDesc, 'url' => $canonicalUrl,
        'publisher' => ['@type' => 'Organization', 'name' => 'KT-SOFT', 'url' => 'https://kt-soft.vn/']];
}
if (!empty($ld)): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endif; ?>
<link rel="stylesheet" href="assets/style.css?v=22">
</head>
<body>

<header class="site-header">
  <div class="container bar">
    <a href="index.php" class="brand">
      <img src="assets/img/logo-64.png" alt="KT-SOFT" class="logo-img" width="38" height="38">
      <span>KT-SOFT</span>
    </a>
    <nav class="nav" id="mainNav">
      <a href="index.php"<?= $currentPage === 'index.php' ? ' class="active"' : '' ?>>Trang chủ</a>
      <a href="index.php#san-pham">Sản phẩm</a>
      <div class="nav-dd<?= strpos($currentPage, 'huong-dan') === 0 ? ' active' : '' ?>">
        <a href="huong-dan.php" class="nav-dd-btn" onclick="if(window.innerWidth<=1180){event.preventDefault();this.parentNode.classList.toggle('open');}">Hướng dẫn sử dụng <span class="caret">▾</span></a>
        <div class="nav-dd-menu">
          <a href="huong-dan.php" class="all">Tất cả hướng dẫn</a>
          <a href="huong-dan-qlbh2.php">QLBH-CLOUD</a>
          <a href="huong-dan-qlbh-soft.php">QLBH-SOFT</a>
          <a href="huong-dan-qlcf-soft.php">QLCF-SOFT</a>
          <a href="huong-dan-qlnh-soft.php">QLNH-SOFT</a>
          <a href="huong-dan-qlcv.php">QLCV</a>
          <a href="huong-dan-ke-toan.php">KT-SOFT Kế toán</a>
          <a href="huong-dan-hkd.php">Kế toán HKD</a>
          <a href="huong-dan-ktdn.php">Quản lý doanh nghiệp</a>
        </div>
      </div>
      <a href="bang-gia.php"<?= $currentPage === 'bang-gia.php' ? ' class="active"' : '' ?>>Bảng giá</a>
      <a href="danh-gia.php"<?= $currentPage === 'danh-gia.php' ? ' class="active"' : '' ?>>Đánh giá</a>
      <a href="lien-he.php"<?= $currentPage === 'lien-he.php' ? ' class="active"' : '' ?>>Liên hệ</a>
    </nav>
    <button type="button" class="nav-toggle" onclick="document.getElementById('mainNav').classList.toggle('open');this.classList.toggle('open');" aria-label="Mở menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>
