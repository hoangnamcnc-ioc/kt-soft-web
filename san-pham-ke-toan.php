<?php
require_once __DIR__ . '/inc_download.php';

$pageTitle = 'KT-SOFT Kế toán — Phần mềm kế toán theo Thông tư 133/2016/TT-BTC';
$pageDesc = 'Phần mềm kế toán desktop cho hộ kinh doanh và doanh nghiệp nhỏ, theo đúng Thông tư 133/2016/TT-BTC. Có hóa đơn điện tử, tải hóa đơn từ Tổng cục Thuế, báo cáo tài chính.';
require_once __DIR__ . '/inc_header.php';

$luotTai = doc_luot_tai('ke-toan');
$danhGia = doc_danh_gia('ke-toan');
$daDanhGia = !empty($_COOKIE['danhgia_ke-toan']);
?>

<section class="hero" style="padding-bottom:0;">
  <div class="container">
    <span class="eyebrow" style="background:var(--ketoan-bg);color:var(--ketoan);">🧾 KT-SOFT Kế toán · Theo Thông tư 133/2016/TT-BTC</span>
    <h1>Phần mềm kế toán cho hộ kinh doanh và doanh nghiệp nhỏ</h1>
    <p class="lead">
      Sổ sách, hóa đơn điện tử, kê khai đúng chuẩn Thông tư 133/2016/TT-BTC — chạy trên máy tính cá nhân,
      không cần thuê kế toán dịch vụ cho những nghiệp vụ cơ bản hàng ngày.
    </p>
    <div class="cta-row">
      <a href="download.php?p=ke-toan" class="btn" style="background:var(--ketoan);">⬇️ Miễn phí 1 năm</a>
      <a href="https://hocketoanthue.vn/phan-mem" class="btn btn-ghost" target="_blank" rel="noopener">Xem tại hocketoanthue.vn →</a>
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
          <input type="hidden" name="p" value="ke-toan">
          <input type="hidden" name="back" value="san-pham-ke-toan.php">
          <span class="rate-label">Bạn thấy phần mềm thế nào?</span>
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <button type="submit" name="diem" value="<?= $i ?>" title="<?= $i ?> sao"><?= str_repeat('★', $i) ?></button>
          <?php endfor; ?>
        </form>
      <?php endif; ?>
    </div>
    <figure class="shot hero-shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/kt-tong-quan.jpg" alt="Màn hình tổng quan của KT-SOFT" width="1366" height="800" loading="lazy"><figcaption></figcaption></figure>
  </div>
</section>

<section class="product-detail" style="border-top:none;">
  <div class="container">
    <div class="grid">
      <div>
        <span class="tag" style="--card-accent: var(--ketoan); --card-bg: var(--ketoan-bg);">Sổ sách &amp; Hóa đơn</span>
        <h2>Ghi sổ đúng chuẩn, không cần thuộc lòng nghiệp vụ kế toán</h2>
        <p class="desc">
          Phần mềm hướng dẫn từng bước theo đúng biểu mẫu Thông tư 133/2016/TT-BTC, phù hợp với
          hộ kinh doanh và doanh nghiệp nhỏ tự làm sổ sách mà không cần thuê ngoài.
        </p>
        <ul class="feature-list" style="--card-accent: var(--ketoan);">
          <li>Sổ sách kế toán theo đúng mẫu Thông tư 133/2016/TT-BTC</li>
          <li>Quản lý hóa đơn đầu vào/đầu ra, bảng kê theo kỳ</li>
          <li>Tải hóa đơn điện tử (mua vào &amp; bán ra) trực tiếp từ Tổng cục Thuế, tự đối chiếu với sổ sách</li>
          <li>Phát hành hóa đơn điện tử qua Viettel S-Invoice ngay trong phần mềm</li>
          <li>Hỗ trợ lập tờ khai thuế GTGT, TNCN, TNDN theo mẫu mới nhất</li>
          <li>Xuất báo cáo, bảng kê dạng Excel/XML để nộp cơ quan thuế</li>
        </ul>
        <div class="cta-row">
          <a href="download.php?p=ke-toan" class="btn" style="background:var(--ketoan);">⬇️ Miễn phí 1 năm</a>
        </div>
      </div>
      <figure class="shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/kt-bao-cao-tc.jpg" alt="Báo cáo tài chính trong KT-SOFT" width="1366" height="800" loading="lazy"><figcaption>Bảng cân đối số phát sinh và báo cáo tài chính</figcaption></figure>
    </div>
  </div>
</section>

<section class="product-detail reverse">
  <div class="container">
    <div class="grid">
      <figure class="shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/kt-cong-no.jpg" alt="Danh mục đối tượng công nợ trong KT-SOFT" width="1366" height="800" loading="lazy"><figcaption>Danh mục khách hàng, nhà cung cấp, hạn mức công nợ</figcaption></figure>
      <div>
        <span class="tag" style="--card-accent: var(--ketoan); --card-bg: var(--ketoan-bg);">Báo cáo tài chính</span>
        <h2>Bảng kiểm trước khi kết chuyển, không sợ bỏ sót</h2>
        <p class="desc">
          Trước khi khóa sổ cuối kỳ, phần mềm tự rà soát và cảnh báo nếu còn thiếu bút toán khấu hao,
          phân bổ công cụ dụng cụ, lương, khấu trừ thuế GTGT hoặc tạm tính thuế TNDN.
        </p>
        <ul class="feature-list" style="--card-accent: var(--ketoan);">
          <li>Tự động bù trừ thuế GTGT đầu vào/đầu ra, tạm tính và hạch toán thuế TNDN</li>
          <li>Bảng cân đối kế toán, kết quả kinh doanh theo đúng mẫu Thông tư 133</li>
          <li>Công cụ ước tính thuế TNCN/GTGT hộ kinh doanh theo Luật 109/2025</li>
          <li>Mật khẩu người dùng được mã hóa, toàn bộ dữ liệu lưu trên máy của bạn</li>
        </ul>
        <div class="cta-row">
          <a href="download.php?p=ke-toan" class="btn" style="background:var(--ketoan);">⬇️ Miễn phí 1 năm</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" style="border-top:1px solid #eee;">
  <div class="container">
    <h2 style="margin-bottom:6px;">Lịch sử cập nhật</h2>
    <p class="desc" style="margin-top:0;margin-bottom:24px;">
      Cài bản mới đè lên bản cũ (không cần gỡ cài đặt) — toàn bộ dữ liệu sổ sách, chứng từ, hóa đơn
      của bạn được giữ nguyên. Xem <a href="#huong-dan-cap-nhat">hướng dẫn cập nhật an toàn</a> bên dưới.
    </p>

    <div class="changelog-item" style="border-left:3px solid var(--ketoan, #d97706); padding-left:16px; margin-bottom:22px;">
      <div style="display:flex; align-items:baseline; gap:10px; flex-wrap:wrap;">
        <h3 style="margin:0;">Phiên bản 1.2.23</h3>
        <span class="muted" style="font-size:13px;">30/12/2026</span>
      </div>
      <p style="font-weight:600; margin:8px 0 4px;">Sẵn sàng cho quy định mới từ 01/01/2027; thêm Thuyết minh báo cáo tài chính và nhiều nghiệp vụ</p>
      <ul class="feature-list" style="--card-accent: var(--ketoan);">
        <li>Cập nhật quy định áp dụng từ năm 2027: thuế GTGT 8% trở lại 10% từ 01/01/2027, lương tối thiểu vùng mới, mức đóng quỹ tai nạn lao động từ 01/02/2027; phần mềm tự áp dụng theo ngày chứng từ, kỳ lương và hỏi lại khi chọn 8% ngoài thời gian giảm thuế</li>
        <li>Thêm Bản thuyết minh báo cáo tài chính (B09-DNN) cho doanh nghiệp theo Thông tư 133: số liệu lấy từ sổ, phần chữ có sẵn gợi ý, xuất PDF và Excel</li>
        <li>Mua hàng nhập khẩu: thuế nhập khẩu cộng vào giá nhập kho, thuế GTGT hàng nhập khẩu theo tờ khai hải quan</li>
        <li>Tách hàng không chịu thuế GTGT với thuế suất 0%; tổng hợp số liệu theo chỉ tiêu tờ khai 01/GTGT; nhắc khoản trả tiền mặt từ 5 triệu đồng khi mua hàng</li>
        <li>Công trình nghiệm thu được từng phần; lương, khấu hao, hóa đơn đã ghi TK 154 được tính cho công trình, lệnh sản xuất mà không ghi sổ hai lần</li>
        <li>Tài sản cố định: ghi nâng cấp, thay đổi nguyên giá và thời gian khấu hao, tự tính lại mức khấu hao; bán thanh lý có tiền thu</li>
        <li>Đầu năm chuyển lợi nhuận năm trước từ TK 4212 sang TK 4211; bổ sung tài khoản theo danh mục Thông tư 133; sổ sách và phiếu in đúng số hiệu mẫu</li>
        <li>Kiểm tra dữ liệu đối chiếu thêm thẻ tài sản, chi phí trả trước, tồn kho và chi phí dở dang với sổ cái</li>
        <li>Gợi ý thuế suất, đơn giá theo hóa đơn gần nhất; tìm chứng từ theo số hóa đơn hoặc số tiền; chọn nhanh tháng, quý, năm trên báo cáo</li>
        <li>Nhận dữ liệu chi nhánh báo rõ chứng từ trùng số nhưng khác số tiền</li>
      </ul>
      <p class="muted" style="font-size:13px;">Chứng từ đã lưu không tự thay đổi. Sau khi cập nhật nên vào Hệ thống &gt; Kiểm tra dữ liệu để xem các khoản cần đối chiếu; hóa đơn hàng không chịu thuế lập trước đây đang ghi 0% thì mở lại, chọn KCT rồi lưu. Nên sao lưu dữ liệu trước khi cập nhật.</p>
    </div>
    <details class="changelog-item" style="border-left:3px solid var(--ketoan, #d97706); padding-left:16px; margin-bottom:22px;">
      <summary><strong>Phiên bản 1.2.22</strong> <span class="muted" style="font-size:13px;">27/12/2026</span></summary>
      <p style="font-weight:600; margin:8px 0 4px;">Báo cáo tài chính đủ mã số và cột so sánh; nhập số liệu an toàn hơn</p>
      <ul class="feature-list" style="--card-accent: var(--ketoan);">
        <li>Báo cáo tình hình tài chính (B01a, B01b), kết quả kinh doanh (B02) và lưu chuyển tiền tệ (B03) có đủ chỉ tiêu, mã số và cột số liệu so sánh</li>
        <li>Lưu chuyển tiền tệ: tiền gửi có kỳ hạn chuyển sang hoạt động đầu tư, chia lợi nhuận chuyển sang hoạt động tài chính</li>
        <li>Gõ số lẻ bằng dấu phẩy hoặc dấu chấm đều hiểu đúng, không phụ thuộc cài đặt vùng của Windows; dán được số kèm khoảng trắng hoặc chữ đ</li>
        <li>Số chứng từ tự động theo tháng của ngày chứng từ: tháng 1 nhập bù phiếu tháng 12 vẫn ra số tháng 12</li>
        <li>Phiếu bị trả về chờ duyệt giữ nguyên số chứng từ; nhắc phiếu còn chờ duyệt trước khi kết chuyển và khóa sổ</li>
        <li>Hỏi lại trước khi thoát lúc còn số liệu chưa lưu và trước khi xóa danh mục; phím Enter không còn bấm nhầm nút Xóa</li>
        <li>Khoảng ngày bị ngược (từ ngày sau đến ngày) được tô đỏ; lịch chọn ngày hiển thị tiếng Việt</li>
        <li>Xuất PDF không còn bị treo khi máy in mạng không phản hồi; phiếu thu, chi có thêm địa chỉ</li>
        <li>Hiển thị rõ ô tích và mũi tên khi Windows đang để chế độ tối</li>
      </ul>
      <p class="muted" style="font-size:13px;">Một số báo cáo sẽ có số liệu khác bản cũ do đã sửa cách phân loại. Chứng từ đã lưu không tự thay đổi; nên xem lại phiếu cũ có số lượng hoặc đơn giá lẻ. Nên sao lưu dữ liệu trước khi cập nhật.</p>
    </details>
    <details class="changelog-item" style="border-left:3px solid var(--ketoan, #d97706); padding-left:16px; margin-bottom:22px;">
      <summary><strong>Phiên bản 1.2.21</strong> <span class="muted" style="font-size:13px;">25/12/2026</span></summary>
      <p style="font-weight:600; margin:8px 0 4px;">Sửa sổ sách, báo cáo theo Thông tư 133; màn hình gọn và dễ dùng hơn</p>
      <ul class="feature-list" style="--card-accent: var(--ketoan);">
        <li>Số dư đầu kỳ, bảng cân đối số phát sinh, lưu chuyển tiền tệ, kết quả kinh doanh và hệ thống tài khoản được sửa theo Thông tư 133; sổ chi tiết khớp sổ cái</li>
        <li>Bảng kê thuế GTGT tách riêng từng mức thuế suất trên cùng một hóa đơn; hóa đơn bổ sung điều chỉnh cả tiền thuế</li>
        <li>Sửa lại chứng từ không còn làm đổi số liệu; lỗi giữa chừng thì hoàn lại toàn bộ, không để lại chứng từ ghi dở</li>
        <li>Chặn phiếu ghi lùi ngày làm âm kho, trùng số chứng từ, số lượng và đơn giá không hợp lệ</li>
        <li>Xóa được chứng từ tự động (khấu hao, phân bổ, kết chuyển) để lập lại</li>
        <li>Đối chiếu ngân hàng nhập được sao kê có hai cột Ghi nợ và Ghi có</li>
        <li>Màn hình vừa với laptop, kể cả khi dùng cỡ chữ lớn; ô nhập có nhãn, nút bấm và ngày tháng theo kiểu Việt Nam</li>
        <li>Lăn chuột không còn vô tình làm đổi số, ngày hoặc lựa chọn trong phiếu</li>
        <li>Báo cáo và màn hình Tổng quan nhanh hơn nhiều khi có hàng chục nghìn chứng từ</li>
      </ul>
      <p class="muted" style="font-size:13px;">Một số báo cáo sẽ có số liệu khác bản cũ do đã sửa cách tính. Nên sao lưu dữ liệu trước khi cập nhật và đối chiếu lại báo cáo của kỳ đang làm.</p>
    </details>
    <details class="changelog-item" style="border-left:3px solid var(--ketoan, #d97706); padding-left:16px; margin-bottom:22px;">
      <summary><strong>Phiên bản 1.2.19</strong> <span class="muted" style="font-size:13px;">30/10/2026</span></summary>
      <p style="font-weight:600; margin:8px 0 4px;">Nhập liệu liền mạch hơn, gọn hơn</p>
      <ul class="feature-list" style="--card-accent: var(--ketoan);">
        <li>Khách hàng, nhà cung cấp, hàng hóa mới thêm ở bất kỳ đâu (menu Danh mục, nhập từ Excel) tự hiện trong các phiếu đang mở khi chuyển màn hình, không phải khởi động lại phần mềm</li>
        <li>Thêm nhanh kho (ở phiếu nhập/xuất kho) và hợp đồng (ở phiếu nhập mua) ngay tại phiếu đang lập</li>
        <li>Gộp chức năng trùng: phần hành "Nhập chứng từ" chỉ còn phiếu kế toán; phiếu thu, chi nằm ở "Kế toán tiền mặt, tiền gửi"; danh sách phiếu nhập/xuất kho nằm cạnh nghiệp vụ kho</li>
        <li>Khóa sổ và cấu hình Hóa đơn điện tử Viettel chỉ dành cho quản trị viên</li>
      </ul>
    </details>
    <details class="changelog-item" style="border-left:3px solid var(--ketoan, #d97706); padding-left:16px; margin-bottom:22px;">
      <summary><strong>Phiên bản 1.2.17</strong> <span class="muted" style="font-size:13px;">29/10/2026</span></summary>
      <p style="font-weight:600; margin:8px 0 4px;">Thêm nhanh danh mục ngay khi nhập chứng từ</p>
      <ul class="feature-list" style="--card-accent: var(--ketoan);">
        <li>Thêm nhanh khách hàng, nhà cung cấp, hàng hóa ngay tại đơn mua hàng, báo giá, phiếu thu/chi, nhập kho, tạo công trình</li>
        <li>Khi thêm đối tượng, tên, mã số thuế và địa chỉ là bắt buộc; khách cá nhân không có mã số thuế thì tích "Cá nhân, không có MST"</li>
      </ul>
    </details>
    <details class="changelog-item" style="border-left:3px solid var(--ketoan, #d97706); padding-left:16px; margin-bottom:22px;">
      <summary><strong>Phiên bản 1.2.16</strong> <span class="muted" style="font-size:13px;">28/10/2026</span></summary>
      <p style="font-weight:600; margin:8px 0 4px;">Cập nhật ngưỡng miễn thuế hộ kinh doanh</p>
      <ul class="feature-list" style="--card-accent: var(--ketoan);">
        <li>Công cụ tính thuế hộ kinh doanh dùng ngưỡng doanh thu 1 tỷ đồng/năm (trước đây 200 triệu): doanh thu từ 1 tỷ trở xuống được miễn thuế GTGT và TNCN</li>
        <li>Căn cứ: Luật 09/2026/QH16, Nghị định 68/2026/NĐ-CP đã được Nghị định 141/2026/NĐ-CP sửa đổi</li>
        <li>Thuế TNCN theo phương án tính tỷ lệ phần trăm được tính trên phần doanh thu vượt 1 tỷ</li>
        <li>Có lời nhắc đối chiếu mức trừ 500 triệu ở Điều 5 Nghị định 68 (cá nhân nhiều ngành nghề, địa điểm hoặc hợp đồng thuê)</li>
      </ul>
    </details>
    <details class="old-versions">
      <summary>Xem các bản cũ hơn (21 bản)</summary>
      <div class="old-versions-body">
        <details class="month-group">
          <summary>Tháng 10/2026 <span class="muted">· 13 bản</span></summary>
        <details class="changelog-item" style="border-left:3px solid var(--ketoan, #d97706); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.15</strong> <span class="muted" style="font-size:13px;">26/10/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Thông minh hơn khi theo dõi tiền và hàng</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Dự báo dòng tiền: ước tính tiền vào / ra các tuần tới từ công nợ và thói quen thanh toán</li>
            <li>Cảnh báo hàng sắp hết theo tốc độ bán thực tế, không chỉ theo mức tồn tối thiểu</li>
            <li>Cảnh báo bất thường khi nhập chứng từ (số tiền, giá lệch hẳn so với thường lệ)</li>
            <li>Gợi ý số tiền thu / chi theo lịch sử của từng khách hàng, nhà cung cấp</li>
            <li>Hỏi nhanh ngay trên màn hình Tổng quan</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid var(--ketoan, #d97706); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.14</strong> <span class="muted" style="font-size:13px;">21/10/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Tính năng mới</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Trợ lý thông minh ngay trên màn hình Tổng quan: nhắc việc cần làm và truy cập nhanh các thao tác hay dùng</li>
            <li>Gợi ý giá bán, gợi ý định khoản khi nhập chứng từ và gợi ý hạn thanh toán theo thói quen từng khách hàng</li>
            <li>Tra cứu mã số thuế khi lập hồ sơ khách hàng / nhà cung cấp</li>
            <li>Hạn mức công nợ từng khách: cảnh báo khi lập hóa đơn bán làm vượt hạn mức</li>
            <li>Thu / trả tiền ngay khi lập hóa đơn bán hoặc nhập mua: tự lập phiếu thu / phiếu chi tương ứng</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid var(--ketoan, #d97706); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.13</strong> <span class="muted" style="font-size:13px;">15/10/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Tính năng mới</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Thông báo khi có bản cập nhật mới: phần mềm tự kiểm tra và báo kèm nút tải về, không cần theo dõi website</li>
            <li>Tín hiệu ẩn danh đếm số máy đang dùng (không gửi dữ liệu sổ sách hay thông tin đơn vị), tắt được trong menu Hệ thống; chính sách quyền riêng tư đã cập nhật nội dung này</li>
          </ul>
          <p style="font-weight:600; margin:12px 0 4px;">Cải thiện &amp; sửa lỗi</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Kiểm tra vai trò và mật khẩu ngay ở tầng đăng nhập; nhắc đổi mật khẩu khi còn dùng tài khoản quản trị mặc định; vai trò chỉ xem không sửa được dự toán công trình</li>
            <li>Dữ liệu mẫu không còn bị tính hạn dùng thử, nạp lại từ đơn sạch sẽ hơn</li>
            <li>Sửa nhiều lỗi nghiệp vụ liên quan tồn kho, thuế và lương</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.12</strong> <span class="muted" style="font-size:13px;">14/10/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Tính năng mới</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Dữ liệu mẫu 1 tuần bán hàng: hỏi khi mở lần đầu, nạp hoặc xóa trong "Thông tin đơn vị" — chỉ xóa phần dữ liệu mẫu, giữ nguyên dữ liệu thật của bạn</li>
            <li>Pháp lý: Điều khoản sử dụng hiển thị khi cài đặt, miễn trừ trách nhiệm, quyền riêng tư, giấy phép thư viện bên thứ ba; đồng ý khi gửi góp ý; bản quyền cập nhật 2026</li>
          </ul>
          <p style="font-weight:600; margin:12px 0 4px;">Cải thiện</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Dữ liệu mẫu cho phép sử dụng lại nhiều lần và không còn cảnh báo giá sai lệch; bỏ cảnh báo tài khoản 632 với hàng bán bị trả lại; kiểm thử mở mọi màn hình với dữ liệu mẫu</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.11</strong> <span class="muted" style="font-size:13px;">12/10/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Vá lỗi và hoàn thiện nghiệp vụ</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Tồn kho tính theo ngày và gộp các dòng cùng mặt hàng; giá vốn bình quân tính đúng tại ngày xuất</li>
            <li>Trả hàng cho nhà cung cấp giảm công nợ theo đúng giá trả; bảng kê GTGT đã trừ hàng trả lại và giảm giá</li>
            <li>Chặn xóa/sửa phiếu nhập làm tồn kho âm (vẫn cho sửa ký hiệu hóa đơn khi số lượng và ngày giữ nguyên)</li>
            <li>Khấu hao và lương làm tròn về đồng; kiểm tồn kho trước khi xóa bản cũ khi sửa hóa đơn bán hàng</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.10</strong> <span class="muted" style="font-size:13px;">07/10/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Cải thiện</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Bộ nhận dạng thương hiệu KT mới: biểu tượng trên file chạy, bộ cài đặt và shortcut — đồng nhất với hocketoanthue.vn</li>
            <li>Khi nâng cấp, các bút toán cũ còn số lẻ được làm tròn về đồng một lần (bỏ qua kỳ đã khóa sổ)</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.8</strong> <span class="muted" style="font-size:13px;">06/10/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Vá lỗi</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Bảng cân đối kế toán luôn cân đối ở mọi thời điểm: lãi/lỗ chưa kết chuyển được tính vào vốn chủ sở hữu (trước đây chưa khóa sổ thì bị báo lệch đúng bằng số lãi/lỗ kỳ đó)</li>
            <li>Rà soát dữ liệu phát hiện thêm hóa đơn nhập trùng khi bị gắn nhầm nhà cung cấp (cùng số hóa đơn, cùng số tiền nhưng khác nhà cung cấp/ký hiệu)</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.7</strong> <span class="muted" style="font-size:13px;">06/10/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Tính năng mới</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Nút <b>"Sửa phiếu nhập cũ từ file XML"</b> ở màn hình Đối chiếu hóa đơn điện tử: tự sửa ký hiệu hóa đơn và nhà cung cấp của các phiếu đã lập sai bằng bản cũ, không đụng số tiền hay kho</li>
            <li>Màn hình Kết chuyển có danh sách <b>"Việc cần làm cuối kỳ"</b> (khấu hao, phân bổ CCDC, lương, rà soát dữ liệu, khấu trừ GTGT, tạm tính TNDN, kết chuyển, khóa sổ) - việc nào đã làm/chưa làm, làm ở đâu</li>
            <li>Rà soát dữ liệu mở rộng: phát hiện phiếu nhập thiếu nhà cung cấp/số hóa đơn, ký hiệu hóa đơn đáng ngờ, hóa đơn bị nhập trùng, công nợ sai chiều</li>
            <li>Tự sao lưu nguyên file dữ liệu mỗi khi nâng cấp lên phiên bản mới, trước khi cập nhật cấu trúc dữ liệu</li>
            <li>Thêm hướng dẫn tải hóa đơn từ Tổng cục Thuế từng bước trong phần Hướng dẫn sử dụng</li>
          </ul>
          <p style="font-weight:600; margin:12px 0 4px;">Cải thiện</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Mọi bút toán mới đều được làm tròn về đồng nguyên, số sổ khớp hóa đơn, không tích lũy sai số lẻ</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.6</strong> <span class="muted" style="font-size:13px;">05/10/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Cải thiện</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Phiếu nhập mua từ hóa đơn điện tử: giá vốn nhập kho tính bằng thành tiền chia số lượng nên giá trị tồn kho khớp tuyệt đối với sổ cái, còn cột "Đơn giá" vẫn hiển thị đúng như trên hóa đơn gốc (lưu riêng, không bị làm tròn ảnh hưởng đến kho)</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.5</strong> <span class="muted" style="font-size:13px;">05/10/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Vá lỗi &amp; cải thiện</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Nhập phiếu nhập mua từ file XML hóa đơn điện tử tải về từ Tổng cục Thuế: phiếu ghi đúng từng con số như hóa đơn gốc — thành tiền từng dòng, thuế GTGT theo từng thuế suất và tổng thanh toán — không còn lệch vài đồng đến vài chục đồng khi đối chiếu</li>
            <li>Ô "Đơn giá" trong phiếu nhập mua, hóa đơn bán hàng và các phiếu trả hàng cho nhập số lẻ (tối đa 4 chữ số thập phân) như trên hóa đơn, không còn bị làm tròn về đồng</li>
            <li>Xem chi tiết phiếu nhập mua có thêm các dòng Cộng tiền hàng, Thuế GTGT và Tổng cộng ở cuối</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.4</strong> <span class="muted" style="font-size:13px;">05/10/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Cải thiện giao diện</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Dòng đang được chọn trong các bảng luôn tô màu cam đậm, chữ đậm, dễ nhìn — kể cả sau khi bấm sang nút khác (trước đây chuyển sang xám nhạt rất khó thấy)</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.3</strong> <span class="muted" style="font-size:13px;">05/10/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Cải thiện giao diện</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Tất cả các bảng trong phần mềm tự động giãn cột vừa nội dung và lấp đầy chiều ngang màn hình, không còn phải kéo chỉnh từng cột bằng tay</li>
            <li>Chữ dài tự xuống dòng thay vì bị che hoặc phải cuộn ngang; vẫn kéo chỉnh tay được, và bảng nào bạn đã tự chỉnh thì phần mềm giữ nguyên</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.2</strong> <span class="muted" style="font-size:13px;">05/10/2026</span> <span class="badge" style="background:#fee2e2;color:#991b1b;">Khuyến nghị cập nhật</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Vá lỗi quan trọng</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Sửa lỗi nhập hóa đơn điện tử (XML) đọc nhầm <b>ký hiệu hóa đơn</b> thành mẫu số ("1" thay vì "C26TKK"), khiến phiếu nhập mua lưu sai ký hiệu và chức năng Đối chiếu hóa đơn điện tử luôn báo "CHƯA NHẬP"</li>
            <li>Sửa lỗi nhập hàng loạt nhiều hóa đơn của các người bán khác nhau: từ hóa đơn thứ 2 trở đi bị gán nhầm nhà cung cấp của hóa đơn trước. Nếu bạn đã nhập hàng loạt bằng bản cũ, nên xóa các phiếu nhập mua đó và nhập lại bằng bản này</li>
          </ul>
          </div>
        </details>
        </details>
        <details class="month-group">
          <summary>Tháng 09/2026 <span class="muted">· 7 bản</span></summary>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.1</strong> <span class="muted" style="font-size:13px;">30/09/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Vá lỗi</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Sửa lỗi "Đối chiếu hóa đơn điện tử" báo TẤT CẢ hóa đơn là "CHƯA NHẬP" dù đã lập đúng Phiếu nhập mua: số hóa đơn trong file XML gốc đệm đủ 8 chữ số (ví dụ "12357" ghi thành "00012357") nhưng file Excel/màn hình tra cứu của GDT lại hiển thị không đệm số 0, khiến so sánh bị lệch</li>
            <li>Sửa cảnh báo trùng hóa đơn khi nhập không nhận ra hóa đơn đã có sẵn nếu số hóa đơn đệm số 0 khác nhau giữa 2 lần nhập</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.0</strong> <span class="muted" style="font-size:13px;">30/09/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Tính năng mới</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Gửi email đối chiếu công nợ cuối kỳ/cuối năm cho khách hàng và nhà cung cấp ngay trong phần mềm — chỉ cần khai báo email trong Danh mục đối tượng công nợ</li>
            <li>In hàng loạt nhiều Phiếu thu/Phiếu chi cùng lúc, không phải in từng phiếu một</li>
            <li>Bù trừ công nợ: cho phép chọn thủ công cặp khách hàng/nhà cung cấp khi không tự động khớp được mã số thuế</li>
          </ul>
          <p style="font-weight:600; margin:12px 0 4px;">Cải thiện</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Ẩn menu "Hệ thống báo cáo HKD và DNSSN" khi đơn vị là Doanh nghiệp thông thường (không áp dụng)</li>
            <li>Viết lại hoàn toàn cách tải hóa đơn từ Tổng cục Thuế: bạn tự tra cứu trên chính trình duyệt (đúng như thao tác quen thuộc), phần mềm chỉ gom kết quả và tự động bấm tải từng hóa đơn - khắc phục dứt điểm lỗi bị chặn/tải nhầm file trước đây</li>
            <li>Áp trần đóng BHXH/BHYT/BHTN theo lương cơ sở/lương tối thiểu vùng khi tính bảng lương</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.1.5</strong> <span class="muted" style="font-size:13px;">29/09/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Cải thiện</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Tải hóa đơn từ Tổng cục Thuế: tự động chờ và thử lại khi bị chặn tạm thời (lỗi "Hệ thống phát hiện hành vi không hợp lệ"), kèm hướng dẫn xử lý rõ hơn nếu vẫn không tải được</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.1.4</strong> <span class="muted" style="font-size:13px;">28/09/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Vá lỗi quan trọng</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Sửa lỗi kết chuyển cuối kỳ tính sai khi có "Giảm giá hàng bán" hoặc "Hàng bán bị trả lại": trước đây khoản giảm trừ bị cộng nhầm vào doanh thu thay vì trừ đi, làm lợi nhuận ghi sổ sau khi khóa sổ bị sai lệch. Nếu bạn đã khóa sổ kỳ có dùng 1 trong 2 chức năng này bằng bản cũ hơn, vào <b>Khóa sổ → Bỏ khóa sổ</b> kỳ đó, xóa phiếu kết chuyển đã lập, cập nhật lên bản này rồi khóa sổ lại</li>
            <li>Sửa lỗi giảm giá hàng mua luôn ghi vào tài khoản Hàng hóa (156) bất kể mặt hàng thực tế là nguyên vật liệu hay công cụ dụng cụ</li>
          </ul>
          <p style="font-weight:600; margin:12px 0 4px;">Tính năng mới</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Gửi góp ý / báo lỗi ngay trong phần mềm (menu Hệ thống), gửi thẳng về bộ phận hỗ trợ kèm ảnh chụp màn hình nếu cần</li>
            <li>Bỏ đóng gói riêng trình duyệt Chromium (giảm dung lượng bộ cài từ ~200MB xuống còn ~55MB) - dùng Chrome/Edge có sẵn trên máy để tải hóa đơn từ Tổng cục Thuế, đồng thời sửa lỗi trang trắng do bị nhận nhầm là bot</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.1.2</strong> <span class="muted" style="font-size:13px;">26/09/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Vá lỗi</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Sửa lỗi bù trừ công nợ khi 1 đối tác vừa là khách hàng vừa là nhà cung cấp (cùng mã số thuế): trước đây công nợ phải trả bên nhà cung cấp không giảm đúng sau khi bù trừ</li>
            <li>Sửa lỗi số phiếu báo giá / đơn mua hàng tự động sinh bị trùng nhau</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.1.1</strong> <span class="muted" style="font-size:13px;">26/09/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Tính năng mới</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Màn hình rà soát hóa đơn sau khi tải từ Tổng cục Thuế: xem danh sách (đối tác, MST, số tiền, đã có/chưa có trong sổ sách), tích chọn hóa đơn cần cập nhật trước khi ghi sổ</li>
            <li>Tùy chọn tải kèm bản thể hiện PDF của hóa đơn để xem/in, mở nhanh PDF hoặc XML từng hóa đơn</li>
          </ul>
          <p style="font-weight:600; margin:12px 0 4px;">Vá lỗi</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Sửa lỗi "HTTP 403 – Hệ thống phát hiện hành vi không hợp lệ" khi tải hóa đơn từ hoadondientu.gdt.gov.vn</li>
          </ul>
          </div>
        </details>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.1.0</strong> <span class="muted" style="font-size:13px;">23/09/2026</span></summary>
          <div class="changelog-body">
          <p style="font-weight:600; margin:8px 0 4px;">Tính năng mới</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Tải hóa đơn điện tử bán ra từ Tổng cục Thuế (giống chức năng tải hóa đơn mua vào đã có), tự đối chiếu với hóa đơn đã lập trong phần mềm</li>
            <li>Đồng bộ hóa đơn bán ra: bỏ qua hóa đơn đã có (kèm cảnh báo), tự lập phiếu cho hóa đơn cũ chưa có trong sổ sách</li>
            <li>Ghi nhớ tài khoản đăng nhập tra cứu hóa đơn Tổng cục Thuế — lần sau chỉ cần nhập mã captcha</li>
            <li>Phát hành hóa đơn điện tử qua Viettel S-Invoice ngay trong màn hình hóa đơn bán hàng</li>
            <li>Cảnh báo hóa đơn trùng cho phép mở ngay phiếu đã có để đối chiếu chi tiết (nhà cung cấp, mã số thuế, số hóa đơn, hàng hóa...)</li>
            <li>Bảng kiểm trước khi kết chuyển cuối kỳ: cảnh báo thiếu khấu hao, phân bổ CCDC, lương, khấu trừ thuế GTGT, tạm tính thuế TNDN</li>
            <li>Tự động bù trừ thuế GTGT đầu vào/đầu ra và tạm tính, hạch toán thuế TNDN cuối kỳ</li>
            <li>Công cụ ước tính thuế TNCN/GTGT cho hộ kinh doanh theo Luật 109/2025</li>
            <li>Thêm nút thu nhỏ, phóng lớn cho tất cả các màn hình; thống nhất định dạng ngày dd/mm/yyyy</li>
            <li>Mã hóa mật khẩu lưu trên máy (DPAPI); hiển thị số phiên bản đang dùng</li>
          </ul>
          <p style="font-weight:600; margin:12px 0 4px;">Vá lỗi &amp; nâng cao độ tin cậy</p>
          <ul class="feature-list" style="--card-accent: var(--ketoan);">
            <li>Sửa lỗi Bảng cân đối kế toán không cân khi có khấu hao TSCĐ</li>
            <li>Sửa lỗi Kết quả kinh doanh ra 0 sau khi kết chuyển cuối kỳ</li>
            <li>Sửa lỗi bù trừ công nợ phải thu/phải trả sai khi cấn trừ theo đối tác</li>
            <li>Sửa lỗi bỏ sót bút toán ghi thẳng vào tài khoản cha khi kết chuyển</li>
            <li>Cập nhật thuế TNCN theo Luật 109/2025 (biểu thuế, mức giảm trừ mới)</li>
            <li>Sửa lỗi danh sách phiếu không hiển thị ngay sau khi lưu, phải thoát vào lại mới thấy</li>
          </ul>
          </div>
        </details>
        </details>
        <details class="month-group">
          <summary>Bản đầu tiên <span class="muted">· 1 bản</span></summary>
        <details class="changelog-item" style="border-left:3px solid #cbd5e1; padding-left:16px;">
          <summary><strong>Phiên bản 1.0.0</strong> <span class="muted" style="font-size:13px;">Phát hành lần đầu</span></summary>
          <div class="changelog-body">
          <p class="desc" style="margin:8px 0 0;">
            Sổ sách kế toán theo Thông tư 133/2016/TT-BTC, quản lý hóa đơn đầu vào/đầu ra, tải hóa đơn
            mua vào từ Tổng cục Thuế, bảng cân đối kế toán và kết quả kinh doanh, khấu hao TSCĐ, tiền
            lương, sao lưu dữ liệu.
          </p>
          </div>
        </details>
        </details>
      </div>
    </details>


  </div>
</section>

<section class="section" id="huong-dan-cap-nhat" style="border-top:1px solid #eee; background:#f8fafc;">
  <div class="container">
    <h2 style="margin-bottom:6px;">Cách cập nhật lên bản mới nhất — không mất dữ liệu</h2>
    <p class="desc" style="margin-top:0;">
      Dữ liệu của bạn (sổ sách, chứng từ, hóa đơn...) nằm tách biệt với chương trình. Cài đè bản
      mới sẽ <b>không đụng đến dữ liệu này</b>.
    </p>
    <ol class="feature-list" style="--card-accent: var(--ketoan); list-style:decimal; padding-left:20px;">
      <li>Tải bản cài mới nhất bằng nút bên dưới.</li>
      <li>Chạy file <code>KT-SOFT-Setup.exe</code> vừa tải — <b>không cần gỡ bản cũ trước</b>. Nếu phần mềm đang mở, trình cài đặt sẽ tự đóng lại giúp bạn.</li>
      <li>Bộ cài nhận ra bạn đã cài trước đó và tự động cài đè lên đúng vị trí cũ — chỉ thay chương trình, giữ nguyên toàn bộ dữ liệu.</li>
      <li>Mở lại phần mềm, đăng nhập như bình thường — dữ liệu, tài khoản, mật khẩu đều giữ nguyên.</li>
    </ol>
    <p class="desc">
      Cẩn thận hơn thì trước khi cập nhật, vào chức năng <b>Sao lưu dữ liệu</b> trong phần mềm để
      có thêm 1 bản sao lưu tay, phòng trường hợp máy tính gặp sự cố khi đang cài.
    </p>
    <div class="cta-row">
      <a href="download.php?p=ke-toan" class="btn" style="background:var(--ketoan);">⬇️ Tải bản 1.2.23 mới nhất</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Muốn xem chi tiết tính năng và bảng giá?</h2>
        <p>Trang riêng hocketoanthue.vn có đầy đủ tài liệu, mẫu tờ khai và hướng dẫn sử dụng.</p>
      </div>
      <a href="https://hocketoanthue.vn/phan-mem" class="btn" target="_blank" rel="noopener">Truy cập hocketoanthue.vn →</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
