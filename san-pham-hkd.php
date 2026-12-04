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

<section class="section" style="border-top:1px solid #eee;">
  <div class="container">
    <h2 style="margin-bottom:6px;">Lịch sử cập nhật</h2>
    <p class="desc" style="margin-top:0;margin-bottom:24px;">
      Kế toán HKD chạy hoàn toàn trên trình duyệt: mọi bản cập nhật được áp dụng tự động
      ngay trên hkd.kt-soft.vn, bạn không cần cài đặt hay làm gì thêm.
    </p>

    <div class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
      <div style="display:flex; align-items:baseline; gap:10px; flex-wrap:wrap;">
        <h3 style="margin:0;">Cập nhật 18/11/2026</h3>
      </div>
      <p style="font-weight:600; margin:8px 0 4px;">Tờ khai và bảng kê theo mẫu mới của Thông tư 18/2026/TT-BTC</p>
      <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
        <li>Bảng kê hàng hóa mua vào 01/BK-HTK và bảng kê 01/BK-STK lập theo đúng mẫu: các cột chỉ tiêu, phần I và II, dòng tổng cộng</li>
        <li>Phần cuối tờ khai, bảng kê có khối người nộp thuế ký và khối nhân viên đại lý thuế (để trống khi hộ tự khai), lời cam đoan theo từng mẫu</li>
        <li>Xuất Excel các mẫu tờ khai, bảng kê khớp với bản in</li>
      </ul>
    </div>
    <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
      <summary><strong>Cập nhật 17/11/2026</strong></summary>
      <p style="font-weight:600; margin:8px 0 4px;">Sơ đồ nghiệp vụ theo nhóm, an toàn đăng ký</p>
      <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
        <li>Bấm vào tên một nhóm ở menu trái (Bán hàng, Mua hàng và kho, Kế toán, Thuế, Nhân sự...) mở sơ đồ nghiệp vụ của nhóm đó, bấm thẳng vào từng ô chức năng để làm việc</li>
        <li>Trang đăng ký chặn đăng ký tự động của robot (ô bẫy, gửi quá nhanh), người thật đăng ký bình thường</li>
        <li>Kiểm tra số liệu, đóng sổ kho và báo cáo tài chính chạy nhanh hơn; tự dọn các cửa hàng đăng ký rồi bỏ không dùng</li>
      </ul>
    </details>
    <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
      <summary><strong>Cập nhật 13/11/2026</strong></summary>
      <p style="font-weight:600; margin:8px 0 4px;">Quán cà phê, nhà hàng linh hoạt hơn</p>
      <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
        <li>Tuỳ chọn món và quy tắc giá (thêm topping, đổi cỡ), bán nhanh tại quầy, thanh toán nhiều hình thức trong một hóa đơn</li>
        <li>Nhập thực đơn, bàn và tuỳ chọn từ file Excel; quản lý quán có thêm cấu hình riêng trong phần thiết lập</li>
      </ul>
    </details>
    <details class="old-versions">
      <summary>Xem các bản cũ hơn (11 bản)</summary>
      <div class="old-versions-body">
        <details class="month-group">
          <summary>Tháng 11/2026 <span class="muted">· 8 bản</span></summary>
        <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Cập nhật 12/11/2026</strong></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Nhập Excel cho mọi nhóm dữ liệu, tiền đặt cọc, gộp trùng</p>
          <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
            <li>Nhập từ Excel cho hàng hóa, đối tác, chi phí, thu chi, tài sản, nhân viên, hợp đồng, chấm công, nghỉ phép, thực đơn quán...; file mẫu tải về nhập lại được nguyên vẹn</li>
            <li>Tiền đặt cọc theo từng khách: nhận cọc, hoàn cọc, trừ vào phiếu bán; cọc không ghi tên khách dùng bù cho khách bất kỳ</li>
            <li>Gộp khách hàng, nhà cung cấp trùng thành một; thu chi gắn được với đối tác</li>
            <li>Nhật ký thao tác không còn lưu mật khẩu, mã bí mật; sao lưu Excel đủ dữ liệu nhân sự và quán</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Cập nhật 10/11/2026</strong></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Tờ khai điền sẵn, thư viện biểu mẫu, nhập nhanh bằng câu</p>
          <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
            <li>Bản điền sẵn Mẫu 01/CNKD (theo quý) và 02/CNKD-TNCN-QTT (quyết toán TNCN) từ số liệu đã ghi sổ</li>
            <li>Thư viện biểu mẫu Word, Excel hay dùng của hộ kinh doanh: bảng kê, biên bản đối chiếu công nợ, biên bản kiểm kê hàng tồn kho, báo cáo cuối ca, bảng định mức nguyên liệu, cam kết nông sản tự sản xuất...</li>
            <li>Nhập nhanh bằng câu tiếng Việt, ví dụ "chi 200k tiền điện", "bán 3 cà phê 25k": hiểu số tiền, ngày, hàng, khách, xem trước rồi mới ghi, chống ghi trùng; có một nút duy nhất ở thanh trên cùng</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Cập nhật 09/11/2026</strong></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Bảng kê và sổ theo mẫu hộ kinh doanh</p>
          <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
            <li>Bảng kê theo mẫu cho hộ kinh doanh (bảng kê hàng hóa mua vào, bảng kê bán ra), bổ sung các trường theo yêu cầu tuân thủ ở phiếu mua, phiếu bán và xuất kho</li>
            <li>Số tiền viết bằng chữ trên chứng từ in; thông tin tài khoản ngân hàng của quỹ</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Cập nhật 06/11/2026</strong></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Chụp hóa đơn, đối chiếu ngân hàng thông minh, sửa số liệu hàng loạt</p>
          <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
            <li>Chụp ảnh hóa đơn: đọc chữ ngay trên trình duyệt, máy chủ tách thông tin và ghi chi phí kèm ảnh làm chứng từ</li>
            <li>Quy tắc đối chiếu ngân hàng tự phân loại giao dịch; đối chiếu sao kê khớp với sổ</li>
            <li>Kiểm tra số liệu có nút sửa hàng loạt các lỗi thường gặp; phát hiện chi tiêu cá nhân lẫn vào chi phí kinh doanh</li>
            <li>Nhắc việc thuế qua email theo lịch, lịch thuế cập nhật</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Cập nhật 05/11/2026</strong></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Hóa đơn điện tử, hóa đơn mua vào từ cổng thuế, xuất nhập Excel</p>
          <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
            <li>Khung kết nối phát hành hóa đơn điện tử qua nhà cung cấp (đã lập trình cho Viettel S-Invoice): phát hành từ sổ hóa đơn, theo dõi trạng thái, hủy; hóa đơn đã phát hành bị khóa sửa xóa. Đang chuẩn bị đưa vào dùng thật: cần đăng ký sử dụng hóa đơn điện tử với nhà cung cấp để có tài khoản kết nối</li>
            <li>Khung lấy hóa đơn mua vào từ cổng Tổng cục Thuế qua dịch vụ trung gian để đối chiếu và lập phiếu mua (đang chuẩn bị đưa vào dùng thật)</li>
            <li>Nút "Xuất Excel" trên các danh sách (thu chi, chi phí, tài sản, công nợ, kho, danh mục); file xuất ra nhập lại được; file mẫu nhập Excel cho hàng hóa, đối tác, bán, mua, chi phí, thu chi, tài sản, nhân viên</li>
            <li>Quy đổi đơn vị tính: nhập theo thùng, kho và giá vốn tính theo đơn vị nhỏ (1 thùng = 24 lon), phiếu hiện lại đúng đơn vị đã nhập</li>
            <li>Phiếu bán, phiếu mua, phiếu xuất kho in gọn hơn, gửi chứng từ qua email; sao lưu dữ liệu đầy đủ hơn</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Cập nhật 04/11/2026</strong></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Quét mã bằng camera, kiểm tra chứng từ chặt hơn, cài thành ứng dụng</p>
          <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
            <li>Quét mã vạch, mã QR bằng camera điện thoại hoặc máy tính ngay ở ô chọn hàng, bán hàng nhanh, kiểm kê kho, phiếu mua, xuất hủy; quét liên tiếp nhiều mã</li>
            <li>Cảnh báo đầu vào: trả nợ nhà cung cấp bằng tiền mặt từ 5 triệu, chia nhỏ khoản chi tiền mặt trong ngày, phiếu mua và chi phí còn thiếu chứng từ đính kèm</li>
            <li>In phiếu nhập kho, phiếu xuất kho có nhà cung cấp, kho và chỗ ký; gửi chứng từ qua email</li>
            <li>Các danh sách chi phí, thu chi, đặt hàng, tài sản, kho dùng chung nút "Thao tác" gọn hơn; thông báo lỗi nhập liệu bằng tiếng Việt</li>
            <li>Nhân sự: tổng quan hợp đồng, sinh nhật, xét lương; thuế TNCN và chứng nhận khấu trừ thuế cho người lao động</li>
            <li>Trang Cài ứng dụng cho máy tính, Android, iPhone/iPad; sơ đồ chức năng và hướng dẫn cập nhật theo menu mới</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Cập nhật 03/11/2026</strong></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Quán cà phê, bán hàng nâng cao và hồ sơ nhân sự</p>
          <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
            <li>Quán cà phê, nhà hàng: sơ đồ bàn, mã QR khách tự gọi món, màn hình bếp và pha chế, đặt bàn, khách quen, lịch ca và checklist mở quán</li>
            <li>Bảng giá theo nhóm khách, mã giảm giá, combo, khách thân thiết theo hạng và tích điểm, mã vạch và nhãn sản phẩm</li>
            <li>Giao hàng và thu hộ COD, phiếu bảo hành theo số sê-ri, đọc hóa đơn điện tử PDF để lập phiếu mua</li>
            <li>Hồ sơ nhân viên, khen thưởng kỷ luật, đánh giá, nghỉ việc; nhân viên xem phiếu lương của mình</li>
            <li>Tìm nhanh, góp ý có phản hồi từ người vận hành, khấu hao tài sản gắn với nhà cung cấp</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Cập nhật 02/11/2026</strong></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Chấm công, nghỉ phép, hợp đồng, bảo mật</p>
          <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
            <li>Chấm công, giờ làm thêm, ngày lễ, nghỉ phép và số ngày phép còn lại, hợp đồng lao động</li>
            <li>Lương tính bảo hiểm, thuế TNCN và làm thêm giờ theo quy định; một tài khoản đăng nhập quản lý nhiều hộ kinh doanh</li>
            <li>Bảo mật 2 lớp, nhắc việc qua email</li>
          </ul>
        </details>
        </details>
        <details class="month-group">
          <summary>Tháng 10/2026 <span class="muted">· 3 bản</span></summary>
        <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Cập nhật 29/10/2026</strong></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Báo giá, chi phí định kỳ, đóng sổ tháng</p>
          <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
            <li>Báo giá và đơn đặt hàng bán, đơn đặt hàng nhập; trả hàng, giảm giá điều chỉnh</li>
            <li>Chi phí định kỳ tạo cả loạt mỗi tháng, danh sách việc cuối tháng, lưu chứng từ gốc</li>
            <li>Hỏi nhanh bằng tiếng Việt về doanh thu, công nợ; dự báo doanh thu và phát hiện số liệu bất thường</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Cập nhật 28/10/2026</strong></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Ngân hàng, công nợ và kiểm soát</p>
          <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
            <li>Nhận giao dịch ngân hàng tự động, kiểm kê quỹ tiền mặt, bù trừ công nợ</li>
            <li>Kiểm tra sẵn sàng kê khai, dự báo ngưỡng 1 tỷ, 3 tỷ, 50 tỷ, hồ sơ gói sẵn cho cơ quan thuế</li>
            <li>Phiếu đã hủy lưu lại bản gốc, xuất hủy hàng, gợi ý nhập hàng và cảnh báo tồn chậm, đăng ký sử dụng và gia hạn</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid <?= $hkd ?>; padding-left:16px; margin-bottom:22px;">
          <summary><strong>Cập nhật 27/10/2026</strong></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Ra mắt Kế toán HKD</p>
          <ul class="feature-list" style="--card-accent: <?= $hkd ?>;">
            <li>Ghi sổ bán hàng, mua hàng, chi phí, thu chi tiền; sổ S2a, S2d, S2e, S3a và tổng hợp thuế theo quý</li>
            <li>Kho nhiều nơi, kiểm kê, sản xuất và giá thành, công nợ phải thu phải trả, hóa đơn bán ra mua vào</li>
            <li>Bảng lương, chi phí trả trước, doanh thu nhận trước, khấu hao tài sản cố định, khóa sổ, sao lưu, nhật ký thao tác</li>
          </ul>
        </details>
        </details>
      </div>
    </details>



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
