<?php
require_once __DIR__ . '/inc_download.php';

$pageTitle = 'QLCV — Phần mềm quản lý công việc theo phòng ban | KT-SOFT';
$pageDesc = 'QLCV giúp đội nhóm giao việc, theo dõi tiến độ, chấm điểm KPI theo phòng ban và xếp lịch trực — chạy local hoặc trên máy chủ nội bộ.';
require_once __DIR__ . '/inc_header.php';

$luotTai = doc_luot_tai('qlcv');
$danhGia = doc_danh_gia('qlcv');
$daDanhGia = !empty($_COOKIE['danhgia_qlcv']);
?>

<section class="hero" style="padding-bottom:0;">
  <div class="container">
    <span class="eyebrow" style="background:var(--qlcv-bg);color:var(--qlcv);">📋 QLCV · Quản lý công việc nội bộ</span>
    <h1>Giao việc rõ ràng, đánh giá công bằng bằng điểm KPI</h1>
    <p class="lead">
      Một nơi duy nhất để Trưởng phòng giao việc, nhân viên báo cáo tiến độ, và Ban Giám đốc theo
      dõi hiệu suất từng phòng ban — không cần trao đổi qua nhiều nhóm chat rời rạc.
    </p>
    <div class="cta-row">
      <a href="download.php?p=qlcv" class="btn" style="background:var(--qlcv);">⬇️ Tải về dùng thử</a>
      <a href="lien-he.php" class="btn btn-ghost">Yêu cầu triển khai</a>
    </div>

    <div class="rating-block">
      <div class="download-count">⬇️ <b><?= number_format($luotTai, 0, ',', '.') ?></b> lượt tải</div>
      <div class="rating-summary">
        <span class="stars"><?= str_repeat('★', (int) round($danhGia['trung_binh'])) . str_repeat('☆', 5 - (int) round($danhGia['trung_binh'])) ?></span>
        <?php if ($danhGia['so_luot'] > 0): ?>
          <span><?= $danhGia['trung_binh'] ?>/5</span>
          <span class="muted">(<?= $danhGia['so_luot'] ?> đánh giá)</span>
        <?php else: ?>
          <span class="muted">Chưa có đánh giá</span>
        <?php endif; ?>
      </div>
      <?php if (isset($_GET['danhgia'])): ?>
        <span class="rated-thanks">Cảm ơn bạn đã đánh giá!</span>
      <?php elseif (!$daDanhGia): ?>
        <form method="post" action="danh-gia.php" class="rate-form">
          <input type="hidden" name="p" value="qlcv">
          <input type="hidden" name="back" value="san-pham-qlcv.php">
          <span class="rate-label">Bạn thấy phần mềm thế nào?</span>
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <button type="submit" name="diem" value="<?= $i ?>" title="<?= $i ?> sao"><?= str_repeat('★', $i) ?></button>
          <?php endfor; ?>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="product-detail" style="border-top:none;">
  <div class="container">
    <div class="grid">
      <div>
        <span class="tag" style="--card-accent: var(--qlcv); --card-bg: var(--qlcv-bg);">Giao việc &amp; Theo dõi</span>
        <h2>Việc được giao, có người nhận, có thời hạn — không thất lạc</h2>
        <p class="desc">
          Trưởng/Phó phòng giao việc cho nhân viên trong phòng, hoặc nhân viên tự tạo việc và xin
          duyệt. Mọi nhiệm vụ đều có trạng thái rõ ràng, dễ theo dõi ai đang làm gì.
        </p>
        <ul class="feature-list" style="--card-accent: var(--qlcv);">
          <li>Giao việc theo phòng ban, phân quyền theo vai trò (Trưởng phòng, Nhân viên, Ban Giám đốc)</li>
          <li>Nhân viên tự tạo nhiệm vụ khác, chờ trưởng/phó phòng duyệt</li>
          <li>Từ chối nhiệm vụ bắt buộc phải nêu lý do, lưu lại làm bằng chứng</li>
          <li>Đính kèm tài liệu trực tiếp vào từng công việc</li>
        </ul>
      </div>
      <div class="mock" style="--card-bg: var(--qlcv-bg); --card-accent: var(--qlcv);">
        <div class="mock-title">Nhiệm vụ phòng Kinh doanh</div>
        <div class="mock-row"><span>Báo cáo doanh số tuần</span><span class="badge">Đang làm</span></div>
        <div class="mock-row"><span>Gọi lại khách hàng VIP</span><span class="badge">Chờ duyệt</span></div>
        <div class="mock-row"><span>Cập nhật bảng giá mới</span><span class="badge">Hoàn thành</span></div>
      </div>
    </div>
  </div>
</section>

<section class="product-detail reverse">
  <div class="container">
    <div class="grid">
      <div class="mock" style="--card-bg: var(--qlcv-bg); --card-accent: var(--qlcv);">
        <div class="mock-title">KPI theo phòng ban — Tháng này</div>
        <div class="mock-row"><span>Phòng Kinh doanh</span><b>92 điểm</b></div>
        <div class="mock-row"><span>Phòng Kế toán</span><b>88 điểm</b></div>
        <div class="mock-row"><span>Xu hướng 3 tháng</span><span class="badge">Tăng dần</span></div>
      </div>
      <div>
        <span class="tag" style="--card-accent: var(--qlcv); --card-bg: var(--qlcv-bg);">KPI &amp; Lịch trực</span>
        <h2>Đánh giá hiệu suất bằng số liệu, không cảm tính</h2>
        <p class="desc">
          Điểm số tính công bằng theo khối lượng và tiến độ hoàn thành việc, có biểu đồ xu hướng
          theo thời gian để nhìn ra ai đang cải thiện, ai đang chững lại.
        </p>
        <ul class="feature-list" style="--card-accent: var(--qlcv);">
          <li>Chấm điểm KPI tự động theo tiến độ hoàn thành công việc</li>
          <li>Trang xu hướng KPI theo tuần/tháng cho từng phòng ban</li>
          <li>Lịch trực tự động, nhận diện ngày lễ, nhập từ file Word/PDF có sẵn</li>
          <li>Chạy hoàn toàn trên máy chủ nội bộ, dữ liệu không rời khỏi công ty</li>
        </ul>
        <div class="cta-row">
          <a href="lien-he.php" class="btn" style="background:var(--qlcv);">Liên hệ triển khai cho đội nhóm →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" style="border-top:1px solid #eee;">
  <div class="container">
    <h2 style="margin-bottom:6px;">Lịch sử cập nhật</h2>
    <p class="desc" style="margin-top:0;margin-bottom:24px;">
      Cài bản mới đè lên bản cũ (không cần gỡ cài đặt) — việc, nhân sự và lịch sử đánh giá của bạn được giữ nguyên.
    </p>

    <div class="changelog-item" style="border-left:3px solid var(--qlcv, #7c3aed); padding-left:16px; margin-bottom:22px;">
      <div style="display:flex; align-items:baseline; gap:10px; flex-wrap:wrap;">
        <h3 style="margin:0;">Phiên bản 1.1.1 <span style="font-size:12px;font-weight:700;color:var(--qlcv);background:var(--qlcv-bg);padding:2px 8px;border-radius:10px;vertical-align:middle;">Mới nhất</span></h3>
        <span class="muted" style="font-size:13px;">10/12/2026</span>
      </div>
      <p style="font-weight:600; margin:8px 0 4px;">Cập nhật nhỏ: sửa lỗi và cải thiện độ ổn định</p>
      <ul class="feature-list" style="--card-accent: var(--qlcv);">
        <li>Sửa một số lỗi nhỏ và cải thiện độ ổn định khi sử dụng; cài đè lên bản cũ, dữ liệu được giữ nguyên</li>
      </ul>
      <p class="muted" style="font-size:12px;margin:6px 0 0;">Dung lượng 24,7 MB · SHA-256: <code style="word-break:break-all;">fb5dfcf74631c58ca7daab1708bf61ba24b650b1e88d8795aa75d8b7fe3d6428</code></p>
    </div>

    <div class="changelog-item" style="border-left:3px solid var(--qlcv, #7c3aed); padding-left:16px; margin-bottom:22px;">
      <div style="display:flex; align-items:baseline; gap:10px; flex-wrap:wrap;">
        <h3 style="margin:0;">Phiên bản 1.1.0</h3>
        <span class="muted" style="font-size:13px;">25/11/2026</span>
      </div>
      <p style="font-weight:600; margin:8px 0 4px;">KPI theo khung đơn vị, phiếu xếp loại, nhắc việc lãnh đạo và sao lưu dữ liệu</p>
      <ul class="feature-list" style="--card-accent: var(--qlcv);">
        <li>KPI theo khung của đơn vị: danh mục sản phẩm chuẩn có hệ số, điểm tính từ số lượng, tiến độ và chất lượng quy đổi cùng tiêu chí chung, ngưỡng xếp loại 90/70/50; chất lượng kết hợp số lần làm lại với mức nghiệm thu</li>
        <li>Việc ngoài danh mục (nhóm N1–N5, có đề xuất để duyệt), việc đột xuất, mẫu việc định kỳ gắn sản phẩm chuẩn; việc khác, dự án, hỗ trợ cũng được tính vào KPI theo hệ số</li>
        <li>Cân bằng khối lượng việc: điểm cộng khối lượng khi xếp hạng (so với trung vị cùng phòng), hiện khối lượng trong tháng ngay lúc giao việc kèm cảnh báo, báo cáo cân bằng khối lượng theo phòng</li>
        <li>Cấu hình hệ số điểm KPI chỉnh được ở Quản lý nhân sự, áp dụng từ tháng chọn, có lịch sử và xem thử; xếp hạng năm đưa người chưa đủ số tháng vào nhóm tạm tính</li>
        <li>Phiếu xếp loại chất lượng viên chức theo mẫu đơn vị: đủ 6 mục I–VI, tải Word hoặc in PDF cho từng người, cả phòng hoặc toàn đơn vị; chấm tiêu chí chung từng tiêu chí con</li>
        <li>Nhắc việc cho lãnh đạo (Trưởng phòng, Ban Giám đốc, Admin) khi đăng nhập: việc chờ duyệt, xin gia hạn, chấm mức, quá hạn, chấm tiêu chí chung, chốt sổ, đề xuất sản phẩm, mẫu định kỳ, cân bằng khối lượng</li>
        <li>Xử lý việc quá hạn thông minh (cụm "việc quá hạn cần cập nhật", leo thang từ 14 ngày), ẩn việc định kỳ hằng ngày khỏi danh sách để đỡ nhiễu; AI hỗ trợ soạn việc, tóm tắt bình luận và gợi ý hạn chót</li>
        <li>Email nhắc việc và nhắc lịch trực theo vai trò; cảnh báo khi lịch trực sắp hết; bắt buộc nhập email nhắc việc, mỗi lần mở app và mỗi 30 phút nếu còn thiếu, Giám đốc xem được ai còn thiếu</li>
        <li>Nhân viên nghỉ việc được đánh dấu thay vì xóa, giữ nguyên lịch sử, khóa tài khoản, cho phép đi làm lại; trưởng phòng đề nghị chuyển hoặc tạm dừng nhiệm vụ thường xuyên</li>
        <li>Sao lưu và khôi phục toàn bộ dữ liệu ngay trong ứng dụng: xuất JSON (có thể mã hóa), xuất CSV từng bảng, nhập trộn hoặc thay thế, tự lưu bản hiện tại trước khi thay thế</li>
        <li>Bộ công cụ chuyển hệ thống lên máy chủ riêng (VPS) không phụ thuộc dịch vụ ngoài: cài mới không cần dữ liệu cũ, nạp dữ liệu và tệp đính kèm từ hệ thống đang chạy, có hướng dẫn từng bước</li>
        <li>Giao diện tiếng Việt toàn bộ (ô chọn ngày tháng, hộp thoại xác nhận, nhập mật khẩu được che); bắt buộc đổi mật khẩu mặc định hoặc yếu khi đăng nhập; vá các lỗ hổng bảo mật mức cao của thư viện, kiểm tra an toàn thư viện không còn cảnh báo</li>
      </ul>
      <p class="muted" style="font-size:12px;margin:6px 0 0;">Dung lượng 24,7 MB · SHA-256: <code style="word-break:break-all;">8cebeb774b83cafcdc0ed664a2e19671ac1f99ffb1290206f612062a8c650e6a</code></p>
    </div>

    <div style="margin-top:18px;">
      <a href="download.php?p=qlcv" class="btn" style="background:var(--qlcv);">⬇️ Tải bản mới nhất</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Đội nhóm của bạn đang quản lý công việc qua đâu?</h2>
        <p>Nếu vẫn là chat nhóm và bảng Excel rời rạc, QLCV giúp gom mọi thứ về một nơi có phân quyền rõ ràng.</p>
      </div>
      <a href="lien-he.php" class="btn">Liên hệ tư vấn →</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
