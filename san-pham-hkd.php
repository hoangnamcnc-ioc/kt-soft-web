<?php
$pageTitle = 'Kế toán HKD — Phần mềm kế toán hộ kinh doanh trên web | KT-SOFT';
$pageDesc = 'Kế toán HKD là phần mềm kế toán hộ kinh doanh chạy trên trình duyệt: sổ S2a–S2e, thuế GTGT/TNCN theo quý, hóa đơn, kho, công nợ, lương và nhắc hạn kê khai, dùng thử ngay bằng dữ liệu mẫu.';
require_once __DIR__ . '/inc_header.php';
$hkd = '#0f766e';
$hkdBg = '#f0fdfa';
?>

<section class="hero" style="padding-bottom:0;">
  <div class="container">
    <span class="eyebrow" style="background:<?= $hkdBg ?>;color:<?= $hkd ?>;">📒 Kế toán HKD · Đang vận hành tại hkd.kt-soft.vn</span>
    <h1>Sổ sách và thuế hộ kinh doanh, làm đúng ngay từ lúc bán hàng</h1>
    <p class="lead">
      Bán hàng, mua hàng, chi phí, thu chi tiền và kho cùng ghi vào một sổ. Phần mềm tự lên sổ S2a–S2e,
      tính thuế GTGT, TNCN theo quý và nhắc bạn trước khi doanh thu chạm các mốc 1 tỷ, 3 tỷ, 50 tỷ.
      Chạy trên trình duyệt, không cần cài đặt.
    </p>
    <div class="cta-row">
      <a href="https://hkd.kt-soft.vn/" class="btn" style="background:<?= $hkd ?>;" target="_blank" rel="noopener">Dùng thử bằng dữ liệu mẫu →</a>
      <a href="lien-he.php" class="btn btn-ghost">Yêu cầu tư vấn</a>
    </div>
    <p class="muted" style="font-size:13px;margin:10px 0 0;">Trang đăng nhập có sẵn nút dùng thử, không cần đăng ký. Dữ liệu mẫu dùng chung nên có thể bị người khác sửa; muốn dùng thật hãy đăng ký tài khoản riêng.</p>
    <figure class="shot hero-shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/hkd-tong-quan.jpg" alt="Màn hình tổng quan của Kế toán HKD: doanh thu, công nợ và cảnh báo của trợ lý" width="1366" height="800" loading="lazy"><figcaption>Tổng quan: doanh thu, tiền hiện có, công nợ và các cảnh báo của trợ lý (dữ liệu mẫu).</figcaption></figure>
  </div>
</section>

<section class="product-detail" style="border-top:none;">
  <div class="container">
    <div class="grid">
      <div>
        <span class="tag" style="--card-accent: <?= $hkd ?>; --card-bg: <?= $hkdBg ?>;">Ghi sổ hằng ngày</span>
        <h2>Một lần nhập, tự vào đủ các sổ</h2>
        <p class="desc">
          Mỗi phiếu bán, phiếu mua hay khoản chi chỉ cần nhập một lần. Tồn kho, sổ quỹ, công nợ và sổ kế toán
          tự cập nhật theo, không phải ghi lại ở nhiều nơi.
        </p>
        <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
          <li>Bán hàng nhanh tại quầy hoặc lập phiếu bán đầy đủ theo ngành nghề, khách hàng</li>
          <li>Mua hàng, nhập kho; đọc hóa đơn điện tử PDF, XML để tự lập phiếu mua</li>
          <li>Báo giá, đơn đặt hàng nhập, bán đại lý, bán trả góp, trả hàng và giảm giá</li>
          <li>Kho nhiều nơi, kiểm kê, xuất hủy, gợi ý nhập hàng và cảnh báo tồn chậm</li>
          <li>Chi phí được trừ và không được trừ, chi phí định kỳ, chi phí trả trước, doanh thu nhận trước</li>
          <li>Nhập danh mục và số liệu từ Excel, đính kèm chứng từ ngay trên từng phiếu</li>
        </ul>
      </div>
      <figure class="shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/hkd-ban-hang.jpg" alt="Màn hình bán hàng nhanh của Kế toán HKD" width="1366" height="800" loading="lazy"><figcaption>Bán hàng nhanh: tìm hàng, chọn tiền mặt, chuyển khoản hoặc ghi nợ, phiếu tự trừ kho và ghi sổ quỹ.</figcaption></figure>
    </div>
  </div>
</section>

<section class="product-detail reverse">
  <div class="container">
    <div class="grid">
      <figure class="shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/hkd-so-sach.jpg" alt="Danh sách sổ kế toán hộ kinh doanh S2a, S2d, S2e, S3a trong Kế toán HKD" width="1366" height="800" loading="lazy"><figcaption>Sổ kế toán hộ kinh doanh theo Thông tư 152/2025/TT-BTC: S2a, S2d, S2e, S3a.</figcaption></figure>
      <div>
        <span class="tag" style="--card-accent: <?= $hkd ?>; --card-bg: <?= $hkdBg ?>;">Sổ &amp; báo cáo</span>
        <h2>Sổ kế toán theo đúng mẫu hộ kinh doanh</h2>
        <p class="desc">
          Phần mềm chọn mẫu sổ theo chế độ thuế của hộ và ghi sổ tự động từ chứng từ đã nhập.
          Xuất Excel hoặc in để lưu hồ sơ và gửi kế toán, cơ quan thuế khi cần.
        </p>
        <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
          <li>Sổ doanh thu S2a, sổ chi tiết vật liệu, hàng hóa S2d, sổ tiền S2e, sổ nghĩa vụ thuế khác S3a</li>
          <li>Kết quả kinh doanh, bảng cân đối, tổng hợp thuế theo quý</li>
          <li>Hồ sơ gói sẵn cho cơ quan thuế; nhật ký ai đã làm gì, khi nào</li>
          <li>Đối chiếu sao kê ngân hàng, nhận giao dịch ngân hàng tự động, kiểm kê quỹ tiền mặt</li>
          <li>Khấu hao tài sản cố định, đóng sổ cuối tháng và khóa kỳ đã chốt để không ai sửa số cũ</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="product-detail">
  <div class="container">
    <div class="grid">
      <div>
        <span class="tag" style="--card-accent: <?= $hkd ?>; --card-bg: <?= $hkdBg ?>;">Thuế &amp; hóa đơn</span>
        <h2>Biết trước mốc thuế, không bỏ sót hạn kê khai</h2>
        <p class="desc">
          Phần mềm theo dõi doanh thu lũy kế, cảnh báo khi gần chạm mốc 1 tỷ, 3 tỷ, 50 tỷ và nhắc từng hạn
          kê khai, nộp thuế. Số liệu tính theo Nghị định 68/2026/NĐ-CP, phần mềm chỉ hỗ trợ ghi sổ và tính
          thuế, không thay cho hướng dẫn của cơ quan thuế hay kế toán.
        </p>
        <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
          <li>Chọn chế độ thuế theo doanh thu năm: không chịu thuế, theo % doanh thu, hoặc TNCN theo thu nhập</li>
          <li>Lịch và hạn nộp, danh sách việc cần làm trước khi kê khai, số liệu điền tờ khai, thông báo doanh thu năm</li>
          <li>Dự báo ngưỡng: doanh thu dự kiến cả năm có vượt mốc nào không</li>
          <li>Đối chiếu thông báo của cơ quan thuế với sổ; sổ hóa đơn bán ra, mua vào, phiếu đã hủy</li>
          <li>Trợ lý gợi ý, cảnh báo thiếu sót: phiếu bán chưa có hóa đơn, chưa lập bảng lương, số liệu bất thường</li>
        </ul>
        <div class="cta-row">
          <a href="https://hkd.kt-soft.vn/" class="btn" style="background:<?= $hkd ?>;" target="_blank" rel="noopener">Xem bản dùng thử →</a>
        </div>
      </div>
      <figure class="shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/hkd-thue.jpg" alt="Lịch nghĩa vụ thuế và doanh thu lũy kế so với các mốc 1 tỷ, 3 tỷ, 50 tỷ trong Kế toán HKD" width="1366" height="800" loading="lazy"><figcaption>Lịch nghĩa vụ thuế: doanh thu lũy kế so với các mốc và hạn nộp từng kỳ.</figcaption></figure>
    </div>
  </div>
</section>

<section class="product-detail reverse">
  <div class="container">
    <div class="grid">
      <div>
        <span class="tag" style="--card-accent: <?= $hkd ?>; --card-bg: <?= $hkdBg ?>;">Công nợ, nhân sự, nhiều ngành</span>
        <h2>Đủ cho hộ có người làm, có bán chịu, có quán</h2>
        <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
          <li>Công nợ phải thu, phải trả theo hạn, nhắc nợ, bù trừ công nợ</li>
          <li>Hồ sơ nhân viên, chấm công, nghỉ phép, bảng lương và thuế TNCN của người lao động</li>
          <li>Sản xuất và giá thành; bảo hành theo số sê-ri; khách thân thiết tích điểm</li>
          <li>Quán cà phê, nhà hàng: sơ đồ bàn, mã QR gọi món, màn hình bếp và pha chế</li>
          <li>Phân quyền theo vai trò (chủ hộ, kế toán, nhân viên), bảo mật 2 lớp, sao lưu tải về</li>
          <li>Chạy trên máy tính, điện thoại; cài như ứng dụng, không cần cài phần mềm riêng</li>
        </ul>
      </div>
      <div class="card" style="padding:22px;align-self:start;">
        <h3 style="margin:0 0 8px;">Thử trong 1 phút</h3>
        <ol style="margin:0;padding-left:18px;line-height:1.8;font-size:15px;">
          <li>Mở <a href="https://hkd.kt-soft.vn/" target="_blank" rel="noopener">hkd.kt-soft.vn</a></li>
          <li>Bấm vào hộ mẫu ở mục "Dùng thử ngay bằng dữ liệu mẫu"</li>
          <li>Xem Tổng quan, thử Bán hàng nhanh, mở Sổ kế toán và Kê khai thuế</li>
          <li>Hài lòng thì đăng ký tài khoản riêng cho hộ của bạn</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="section" style="background:#f8fafc;">
  <div class="container" style="display:flex;gap:20px;align-items:center;justify-content:space-between;flex-wrap:wrap;">
    <div>
      <h2 style="margin:0 0 6px;">Dùng thử ngay, không cần cài đặt</h2>
      <p style="margin:0;">Mở bằng trình duyệt, hoặc liên hệ để được tư vấn cách thiết lập cho hộ kinh doanh của bạn.</p>
    </div>
    <div class="cta-row" style="margin:0;">
      <a href="https://hkd.kt-soft.vn/" class="btn" style="background:<?= $hkd ?>;" target="_blank" rel="noopener">Dùng thử →</a>
      <a href="lien-he.php" class="btn btn-ghost">Liên hệ</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
