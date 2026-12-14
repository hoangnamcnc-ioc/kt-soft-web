<?php
$pageTitle = 'Quản lý doanh nghiệp — Phần mềm kế toán và quản lý doanh nghiệp trên web | KT-SOFT';
$pageDesc = 'Phần mềm quản lý doanh nghiệp chạy trên trình duyệt: bán hàng, mua hàng, kho, sản xuất, lương, sổ kép theo Thông tư 133, Thông tư 99, Thông tư 58, báo cáo tài chính và lịch thuế. Dùng thử ngay bằng dữ liệu mẫu.';
require_once __DIR__ . '/inc_header.php';
$c = '#1d4ed8';
$bg = '#eff6ff';
?>

<section class="hero" style="padding-bottom:0;">
  <div class="container">
    <span class="eyebrow" style="background:<?= $bg ?>;color:<?= $c ?>;">🏢 Quản lý doanh nghiệp · Đang vận hành tại ktdn.kt-soft.vn</span>
    <h1>Bán hàng, kho, lương và sổ kế toán của doanh nghiệp ở một nơi</h1>
    <p class="lead">
      Chứng từ nhập một lần, tự vào kho, công nợ, quỹ tiền và sổ kế toán. Chọn chế độ theo Thông tư 133,
      Thông tư 99 hoặc Thông tư 58 (doanh nghiệp siêu nhỏ), hộ kinh doanh cũng dùng được.
      Chạy trên trình duyệt, không cần cài đặt.
    </p>
    <div class="cta-row">
      <a href="https://ktdn.kt-soft.vn/login" class="btn" style="background:<?= $c ?>;" target="_blank" rel="noopener">Dùng thử bằng dữ liệu mẫu →</a>
      <a href="lien-he.php" class="btn btn-ghost">Yêu cầu tư vấn</a>
    </div>
    <p class="muted" style="font-size:13px;margin:10px 0 0;">Trang đăng nhập có sẵn 4 đơn vị mẫu, không cần đăng ký. Dữ liệu mẫu là giả lập, dùng chung nên có thể bị người khác sửa.</p>
    <figure class="shot hero-shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/dn-tong-quan.jpg" alt="Màn hình tổng quan của phần mềm Quản lý doanh nghiệp: doanh thu, công nợ, hạn thuế" width="1366" height="800" loading="lazy"><figcaption>Tổng quan: doanh thu, chi phí, tiền hiện có, công nợ, nợ quá hạn và hạn thuế sắp tới (dữ liệu mẫu).</figcaption></figure>
  </div>
</section>

<section class="product-detail">
  <div class="container">
    <div class="grid">
      <div>
        <span class="tag" style="--card-accent: <?= $c ?>; --card-bg: <?= $bg ?>;">Công việc hằng ngày</span>
        <h2>Làm theo sơ đồ nghiệp vụ, bấm thẳng vào việc cần làm</h2>
        <p class="desc">Mỗi mảng việc có sơ đồ từng bước, chỉ hiện những chức năng người đang đăng nhập được phép dùng.</p>
        <ul class="feature-list" style="--card-accent: <?= $c ?>;">
          <li>Hợp đồng kinh tế, hợp đồng với cá nhân, đơn hàng, phiếu bán, bán hàng nhanh</li>
          <li>Mua hàng, nhập kho, kho hàng; sản xuất và tính giá thành theo tháng hoặc theo đơn</li>
          <li>Chi phí, thu chi tiền, đối chiếu ngân hàng, kiểm kê quỹ, công nợ phải thu phải trả</li>
          <li>Nhân sự, chấm công, bảng lương; nhập nhanh bằng câu tiếng Việt</li>
        </ul>
      </div>
      <figure class="shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/dn-so-do.jpg" alt="Sơ đồ nghiệp vụ kế toán trong phần mềm Quản lý doanh nghiệp" width="1366" height="800" loading="lazy"><figcaption>Sơ đồ nghiệp vụ kế toán: chi phí định kỳ, thu chi, kiểm kê quỹ và đối chiếu ngân hàng.</figcaption></figure>
    </div>
  </div>
</section>
<section class="product-detail reverse">
  <div class="container">
    <div class="grid">
      <figure class="shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/dn-so-sach.jpg" alt="Mục Sổ và báo cáo của phần mềm Quản lý doanh nghiệp" width="1366" height="800" loading="lazy"><figcaption>Sổ &amp; báo cáo: danh mục sổ, báo cáo tài chính và gói hồ sơ cho cơ quan thuế.</figcaption></figure>
      <div>
        <span class="tag" style="--card-accent: <?= $c ?>; --card-bg: <?= $bg ?>;">Sổ &amp; báo cáo</span>
        <h2>Sổ kép và báo cáo tài chính theo chế độ đã chọn</h2>
        <p class="desc">Doanh nghiệp nhỏ và vừa dùng Thông tư 133/2016/TT-BTC, doanh nghiệp theo chế độ đầy đủ dùng Thông tư 99/2025/TT-BTC, doanh nghiệp siêu nhỏ dùng Thông tư 58/2026/TT-BTC.</p>
        <ul class="feature-list" style="--card-accent: <?= $c ?>;">
          <li>Nhật ký chứng từ, bảng cân đối số phát sinh, đối chiếu sổ cái và sổ chi tiết</li>
          <li>Báo cáo tài chính B01, B02, B03 và thuyết minh B09</li>
          <li>Kết chuyển cuối năm, khấu hao và phân bổ, ngoại tệ, vay và lãi vay, công trình dự án</li>
          <li>Đóng gói hồ sơ một kỳ thành tệp zip để gửi cơ quan thuế, kế toán ngoài hoặc kiểm toán</li>
        </ul>
      </div>
    </div>
  </div>
</section>
<section class="product-detail">
  <div class="container">
    <div class="grid">
      <div>
        <span class="tag" style="--card-accent: <?= $c ?>; --card-bg: <?= $bg ?>;">Thuế</span>
        <h2>Nhắc hạn khai và nộp thuế</h2>
        <p class="desc">Lịch nghĩa vụ thuế cho biết kỳ nào đã nộp, kỳ nào còn bao nhiêu ngày. Phần mềm chỉ hỗ trợ ghi sổ và nhắc việc, không thay cho hướng dẫn của cơ quan thuế hay kế toán.</p>
        <ul class="feature-list" style="--card-accent: <?= $c ?>;">
          <li>Hạn khai, nộp thuế GTGT, TNDN, thuế thu nhập cá nhân khấu trừ từ lương</li>
          <li>Tờ khai GTGT, thuế TNDN, sổ hóa đơn bán ra và mua vào</li>
          <li>Phân quyền theo vai trò, nhật ký thao tác, sao lưu dữ liệu tải về</li>
        </ul>
      </div>
      <figure class="shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/dn-thue.jpg" alt="Lịch nghĩa vụ thuế trong phần mềm Quản lý doanh nghiệp" width="1366" height="800" loading="lazy"><figcaption>Lịch nghĩa vụ thuế: hạn từng tờ khai và tình trạng đã nộp.</figcaption></figure>
    </div>
  </div>
</section>

<section class="section" style="background:#f8fafc;">
  <div class="container" style="display:flex;gap:20px;align-items:center;justify-content:space-between;flex-wrap:wrap;">
    <div>
      <h2 style="margin:0 0 6px;">Dùng thử ngay, không cần cài đặt</h2>
      <p style="margin:0;">Mở bằng trình duyệt, hoặc liên hệ để được tư vấn thiết lập cho doanh nghiệp của bạn.</p>
    </div>
    <div class="cta-row" style="margin:0;">
      <a href="https://ktdn.kt-soft.vn/login" class="btn" style="background:<?= $c ?>;" target="_blank" rel="noopener">Dùng thử →</a>
      <a href="lien-he.php" class="btn btn-ghost">Liên hệ</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
