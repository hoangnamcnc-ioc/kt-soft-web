<?php
$pageTitle = 'Hướng dẫn sử dụng QLBH-SOFT | KT-SOFT';
$pageDesc = 'Hướng dẫn sử dụng chi tiết QLBH-SOFT: Quản lý bán hàng cho tạp hóa, siêu thị mini, chạy trên máy tính tại cửa hàng.';
require_once __DIR__ . '/inc_header.php';
?>

<section class="hero" style="padding-bottom:28px;">
  <div class="container">
    <span class="eyebrow" style="background:var(--qlbh-bg);color:var(--qlbh);">🏪 Hướng dẫn sử dụng · QLBH-SOFT</span>
    <h1>Hướng dẫn sử dụng QLBH-SOFT</h1>
    <p class="lead">Quản lý bán hàng cho tạp hóa, siêu thị mini, chạy trên máy tính tại cửa hàng.</p>
    <div class="cta-row">
      <a href="san-pham-qlbh-soft.php" class="btn btn-ghost">Giới thiệu QLBH-SOFT</a>
      <a href="huong-dan.php" class="btn btn-ghost">Hướng dẫn các phần mềm khác</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container hd-wrap">
    <aside class="hd-toc" id="hdToc">
      <input type="search" id="hdQ" placeholder="Tìm trong hướng dẫn…" autocomplete="off" aria-label="Tìm trong hướng dẫn">
      <div class="hd-count" id="hdN"></div>
      <nav>
        <a href="#bat-dau">Bắt đầu nhanh</a>
        <a href="#hang-hoa">Hàng hóa và kho</a>
        <a href="#ban-hang">Bán hàng và đơn hàng</a>
        <a href="#mua-hang">Mua hàng và nhà cung cấp</a>
        <a href="#khach-hang">Khách hàng</a>
        <a href="#nhan-vien-quy">Nhân viên và sổ quỹ</a>
        <a href="#bao-cao">Báo cáo</a>
        <a href="#dien-thoai">Dùng trên điện thoại, máy tính bảng</a>
      </nav>
    </aside>
    <article class="hd-body" id="hdBody">
      <section class="hd-sec" id="bat-dau">
        <h2>Bắt đầu nhanh</h2>
<p>Khi cửa hàng chưa bán đơn nào, màn hình <b>Tổng quan</b> hiện khung hướng dẫn 3 bước và tự ẩn khi bạn đã bán được đơn đầu tiên.</p>
<ol>
<li><b>Thêm hàng hóa bạn đang bán</b>: vào <b>Hàng hóa → Danh sách hàng hóa → + Tạo mới</b>. Nếu đã có danh mục trong file Excel, bấm <b>Nhập Excel</b> để thêm cả loạt.</li>
<li><b>Nhập số lượng tồn kho đang có</b>: điền ô <b>Tồn kho ban đầu</b> lúc tạo hàng, hoặc vào <b>Mua hàng → Nhập hàng</b> để lập phiếu nhập.</li>
<li><b>Bán thử một đơn</b>: bấm nút <b>Bán hàng</b> màu xanh ở góc trên bên phải.</li>
</ol>
<p>Màn hình đầu tiên khi vào phần mềm là <b>Sơ đồ chức năng</b>: bấm vào ô để mở chức năng. Menu bên trái có các nhóm: Tổng quan, Hàng hóa, Mua hàng, Đơn hàng, Khách hàng, Nhân viên, Sổ quỹ, Báo cáo, Cài đặt.</p>
      </section>
      <section class="hd-sec" id="hang-hoa">
        <h2>Hàng hóa và kho</h2>
<ul>
<li><b>Danh sách hàng hóa</b>: tạo, sửa, xóa hàng; nhập hoặc xuất danh mục bằng Excel.</li>
<li><b>Thiết lập giá</b>: đổi giá bán hàng loạt; <b>Điều chỉnh giá vốn</b> khi cần sửa giá vốn.</li>
<li><b>In tem giá / mã vạch</b>: in tem dán lên hàng.</li>
<li><b>Kiểm kho</b>: đối chiếu số tồn trên máy với số đếm thực tế. <b>Xuất kho (nội bộ / hủy)</b>: ghi hàng dùng nội bộ hoặc hủy.</li>
<li><b>Kiểm tra dữ liệu</b>: phần mềm tự tìm các điểm bất thường trong dữ liệu hàng hóa.</li>
</ul>
      </section>
      <section class="hd-sec" id="ban-hang">
        <h2>Bán hàng và đơn hàng</h2>
<ul>
<li>Nút <b>Bán hàng</b> ở góc trên bên phải mở màn hình bán tại quầy.</li>
<li>Nhóm <b>Đơn hàng</b> gồm: <b>Hóa đơn</b>, <b>Báo giá</b>, <b>Trả hàng</b>, <b>Giao hàng và đơn chờ giao</b>, <b>Đối tác giao hàng</b>, <b>Vận đơn</b> và <b>Đơn hàng online</b>.</li>
<li>Đơn bán hàng có thể gắn khách hàng, mã giảm giá và điểm tích lũy (xem phần Khách hàng).</li>
</ul>
      </section>
      <section class="hd-sec" id="mua-hang">
        <h2>Mua hàng và nhà cung cấp</h2>
<ul>
<li><b>Nhà cung cấp</b>: lưu thông tin và công nợ nhà cung cấp.</li>
<li><b>Đặt hàng nhập</b> → <b>Nhập hàng</b>: đặt hàng rồi lập phiếu nhập khi hàng về. Hàng nhập sai thì dùng <b>Trả hàng nhập</b>.</li>
<li><b>Hóa đơn đầu vào</b> và <b>Mua dịch vụ</b>: ghi nhận hóa đơn mua vào và chi phí dịch vụ.</li>
</ul>
      </section>
      <section class="hd-sec" id="khach-hang">
        <h2>Khách hàng</h2>
<ul>
<li><b>Khách hàng</b>, <b>Nhóm khách hàng</b> và <b>Giá theo nhóm</b>: phân nhóm để áp giá riêng.</li>
<li><b>Nhắc nợ</b>: xem khách đang nợ và gửi nhắc (có nút mở Zalo để gửi).</li>
<li><b>Điểm tích lũy</b> và <b>Mã giảm giá</b>: chương trình chăm sóc khách quen.</li>
<li><b>Cửa hàng online trên Zalo</b>: bán hàng qua Zalo.</li>
</ul>
      </section>
      <section class="hd-sec" id="nhan-vien-quy">
        <h2>Nhân viên và sổ quỹ</h2>
<ul>
<li><b>Danh sách nhân viên</b>, <b>Lịch làm việc</b>, <b>Bảng chấm công</b>, <b>Bảng lương</b>, <b>Bảng hoa hồng</b>.</li>
<li><b>Sổ quỹ</b>: ghi thu chi tiền mặt, tiền gửi trong ngày.</li>
</ul>
      </section>
      <section class="hd-sec" id="bao-cao">
        <h2>Báo cáo</h2>
<p>Nhóm <b>Báo cáo</b> có: <b>Cuối ngày</b>, <b>Bán hàng</b>, <b>Đặt hàng</b>, <b>Kênh bán hàng</b>, <b>Lãi lỗ và tài chính</b>, <b>Hàng hóa</b> (kể cả hàng chậm bán, vốn chôn, tổn thất hàng hóa), <b>Nhà cung cấp</b>, <b>Khách hàng</b>, <b>Nhân viên</b> và <b>Bán online</b>. Hầu hết báo cáo có nút <b>Xuất Excel</b>.</p>
      </section>
      <section class="hd-sec" id="dien-thoai">
        <h2>Dùng trên điện thoại, máy tính bảng</h2>
<ol>
<li>Máy chạy phần mềm và điện thoại phải cùng mạng Wi-Fi.</li>
<li>Trên máy chạy phần mềm, mở màn hình <b>Tổng quan</b> để xem địa chỉ truy cập qua mạng nội bộ (có mã QR).</li>
<li>Trên điện thoại, mở địa chỉ đó hoặc quét mã QR. Thiết bị mới sẽ ở trạng thái <b>Chờ duyệt</b>.</li>
<li>Trên máy chủ, chủ cửa hàng bấm <b>Duyệt</b> và đặt tên thiết bị (ví dụ "Điện thoại thu ngân Lan"). Có thể <b>Thu hồi</b> hoặc <b>Xóa</b> thiết bị bất cứ lúc nào.</li>
</ol>
      </section>
    </article>
  </div>
</section>

<script>
(function () {
  var q = document.getElementById('hdQ'), n = document.getElementById('hdN');
  var secs = [].slice.call(document.querySelectorAll('.hd-sec')), links = [].slice.call(document.querySelectorAll('#hdToc nav a'));
  q.addEventListener('input', function () {
    var t = q.value.trim().toLowerCase(), shown = 0;
    secs.forEach(function (s, i) {
      var hit = !t || s.textContent.toLowerCase().indexOf(t) >= 0;
      s.style.display = hit ? '' : 'none';
      if (links[i]) links[i].style.display = hit ? '' : 'none';
      if (hit) shown++;
    });
    n.textContent = t ? (shown ? 'Có ' + shown + ' mục phù hợp' : 'Không thấy mục nào, thử từ khóa khác') : '';
  });
})();
</script>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
