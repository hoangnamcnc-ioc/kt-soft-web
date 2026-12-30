<?php
require_once __DIR__ . '/inc_download.php';

$pageTitle = 'QLNH-SOFT — Phần mềm quản lý nhà hàng, quán ăn | KT-SOFT';
$pageDesc = 'QLNH-SOFT là phần mềm quản lý nhà hàng, quán ăn: sơ đồ bàn theo khu và phòng VIP, đặt bàn có tiền cọc, ra món theo lượt, màn hình bếp và bar, kho nguyên liệu, khách quen, nhiều chi nhánh. Cài trên máy Windows.';
require_once __DIR__ . '/inc_header.php';

$luotTai = doc_luot_tai('qlnh-soft');
$danhGia = doc_danh_gia('qlnh-soft');
$daDanhGia = !empty($_COOKIE['danhgia_qlnh-soft']);
?>

<section class="hero" style="padding-bottom:0;">
  <div class="container">
    <span class="eyebrow" style="background:var(--qlnh-bg);color:var(--qlnh);">🍽️ QLNH-SOFT · Cài trên máy Windows</span>
    <h1>Phần mềm quản lý nhà hàng, quán ăn — bàn, phòng VIP, bếp và kho trong một màn hình</h1>
    <p class="lead">
      Sơ đồ bàn theo khu (trong nhà, sân vườn, phòng VIP), đặt bàn có tiền cọc, gọi món và ra món theo lượt,
      màn hình bếp và bar, kho nguyên liệu có hạn dùng, chăm sóc khách quen. Dùng được cho một nhà hàng
      hoặc cả chuỗi nhiều chi nhánh.
    </p>
    <div class="cta-row">
      <a href="download.php?p=qlnh-soft" class="btn">⬇️ Miễn phí 1 năm</a>
      <a href="lien-he.php" class="btn btn-ghost">Yêu cầu tư vấn</a>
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
          <input type="hidden" name="p" value="qlnh-soft">
          <input type="hidden" name="back" value="san-pham-qlnh-soft.php">
          <span class="rate-label">Bạn thấy phần mềm thế nào?</span>
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <button type="submit" name="diem" value="<?= $i ?>" title="<?= $i ?> sao"><?= str_repeat('★', $i) ?></button>
          <?php endfor; ?>
        </form>
      <?php endif; ?>
    </div>
    <figure class="shot hero-shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/nh-tong-quan.jpg" alt="Màn hình tổng quan của QLNH-SOFT" width="1366" height="800" loading="lazy"><figcaption>Tổng quan, việc cần làm và dự báo hôm nay (dữ liệu mẫu)</figcaption></figure>
  </div>
</section>

<section class="product-detail" style="border-top:none;">
  <div class="container">
    <div class="grid">
      <div>
        <span class="tag" style="--card-accent: var(--qlnh); --card-bg: var(--qlnh-bg);">Bàn, phòng &amp; ra món</span>
        <h2>Từ đặt bàn đến lúc khách thanh toán, mọi bước đều rõ ràng</h2>
        <p class="desc">
          Mỗi khu có phí phục vụ, phí phòng và mức chi tối thiểu riêng. Món được gọi theo lượt
          (khai vị, món chính, tráng miệng) để bếp ra món đúng lúc khách sẵn sàng.
        </p>
        <ul class="feature-list" style="--card-accent: var(--qlnh);">
          <li>Sơ đồ bàn theo khu; chuyển, gộp bàn, tách bill; cảnh báo khi số khách vượt sức chứa</li>
          <li>Đặt bàn có tiền cọc: cọc tự trừ vào hoá đơn khi khách nhận bàn, hoàn cọc có phiếu chi</li>
          <li>Phòng VIP: phí phòng cố định, mức chi tối thiểu tự thu bù phần chênh</li>
          <li>Set / combo giá trọn gói; khách quét QR tự gọi món</li>
          <li>Màn hình bếp và quầy bar theo lượt; xoá món đã gửi bếp thì bếp nhận thông báo "DỪNG LÀM"</li>
        </ul>
      </div>
      <figure class="shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/nh-so-do-ban.jpg" alt="Sơ đồ bàn và đặt bàn của QLNH-SOFT" width="1366" height="800" loading="lazy"><figcaption>Sơ đồ bàn theo khu, đặt bàn có tiền cọc</figcaption></figure>
    </div>
  </div>
</section>

<section class="product-detail reverse">
  <div class="container">
    <div class="grid">
      <figure class="shot"><div class="shot-bar"><i></i><i></i><i></i></div><img src="assets/img/shots/nh-bep.jpg" alt="Màn hình bếp và bar của QLNH-SOFT" width="1366" height="800" loading="lazy"><figcaption>Màn hình bếp theo lượt món, báo bàn chờ lâu</figcaption></figure>
      <div>
        <span class="tag" style="--card-accent: var(--qlnh); --card-bg: var(--qlnh-bg);">Kho, khách quen &amp; thông minh</span>
        <h2>Kiểm soát thất thoát, nhớ khẩu vị khách, biết trước để chuẩn bị</h2>
        <p class="desc">
          Kho trừ theo công thức và tỷ lệ thành phẩm, theo dõi lô và hạn dùng. Phần mềm tự tổng hợp
          từ dữ liệu có sẵn để nhắc việc, gợi ý đặt hàng và cảnh báo bất thường.
        </p>
        <ul class="feature-list" style="--card-accent: var(--qlnh);">
          <li>Lô &amp; hạn dùng, hủy hàng có lý do, đơn đặt hàng nhà cung cấp, kiểm kê luân phiên, báo cáo thất thoát</li>
          <li>Khách quen: dị ứng, kiêng, món yêu thích, sinh nhật — hiện ở bàn và phiếu bếp (chỉ lưu khi khách đồng ý)</li>
          <li>Dự báo ngày, dự báo tiêu thụ nguyên liệu, gợi ý món gọi kèm, phân tích thực đơn và giờ cao điểm</li>
          <li>Mở ca/đóng ca đối chiếu tiền mặt, chấm công, lương theo giờ; phân quyền chủ / quản lý / thu ngân / bếp</li>
          <li>Sao lưu và khôi phục ngay trong phần mềm; dữ liệu lưu trên máy của bạn</li>
        </ul>
        <div class="cta-row">
          <a href="download.php?p=qlnh-soft" class="btn">⬇️ Miễn phí 1 năm</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" style="border-top:1px solid #eee;">
  <div class="container">
    <h2 style="margin-bottom:6px;">Lịch sử cập nhật</h2>
    <p class="desc" style="margin-top:0;margin-bottom:24px;">
      Cài bản mới đè lên bản cũ (không cần gỡ cài đặt) — dữ liệu của bạn được giữ nguyên.
      Xem <a href="#huong-dan-cai-dat">hướng dẫn cài đặt và cập nhật</a> bên dưới.
    </p>
    <div class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
      <div style="display:flex; align-items:baseline; gap:10px; flex-wrap:wrap;">
        <h3 style="margin:0;">Phiên bản 1.14.5 <span style="font-size:12px;font-weight:700;color:var(--qlnh);background:var(--qlnh-bg);padding:2px 8px;border-radius:10px;vertical-align:middle;">Mới nhất</span></h3>
        <span class="muted" style="font-size:13px;">30/12/2026</span>
      </div>
      <p style="font-weight:600; margin:8px 0 4px;">Bản sửa lỗi quan trọng, nên cập nhật: món, kho, tiền cọc, màn hình bếp; quy định thuế 2026–2027</p>
      <ul class="feature-list" style="--card-accent: var(--qlnh);">
        <li>Bấm "Tạm hết" hoặc "Có hàng", nhập thực đơn từ Excel không còn làm đổi quầy/bếp, lượt ra món, nhóm hay giá của món</li>
        <li>Số lượng có phần lẻ và đơn vị quy đổi được hiểu đúng: gõ 1,5 hay 1.5 đều là một rưỡi; ô tiền tự chấm hàng nghìn, gõ 50.000 là năm mươi nghìn</li>
        <li>Tiền cọc đặt bàn không còn trừ nhầm vào hóa đơn của khách vãng lai; sửa được lượt đặt, chặn hai lượt đặt trùng bàn</li>
        <li>Màn hình bếp hiện đủ món trong ngày, tính đúng thời gian chờ; phục vụ tự báo đã mang món ra</li>
        <li>Nhập hàng: thấy đủ phiếu còn nợ cũ, ghi số hóa đơn, ngày nhận, tiền nhà cung cấp trả lại khi hủy phiếu</li>
        <li>Thuế và sổ sách cập nhật theo quy định 2026–2027: giảm 20% mức tỷ lệ GTGT đến hết 31/12/2026, lịch hạn nộp dời khi trùng ngày nghỉ, tiền cọc dư và đơn hủy vào đúng sổ</li>
        <li>Bảng lương nhắc khi lương giờ thấp hơn mức tối thiểu từ 01/01/2027; điền chi phí lương không tính hai lần phần đã ứng từ két</li>
        <li>Bấm đúp hay mất mạng giữa chừng không còn ghi hai lần; màn hình báo rõ khi không tải được dữ liệu và có nút thử lại</li>
        <li>Đổi chi nhánh không còn lẫn dữ liệu chi nhánh cũ; hỏi lại trước khi bỏ món đang sửa</li>
        <li>Khôi phục dữ liệu hiện rõ khi đang chờ và hủy được; nhật ký ghi thêm việc đổi giá, voucher, tài khoản ngân hàng, quyền nhân viên</li>
        <li>Nhẹ hơn cho máy chủ của quán khi nhiều máy cùng dùng; bộ cài gọn hơn</li>
      </ul>
      <p style="margin:8px 0 4px;"><strong>Sau khi cập nhật, nên xem lại:</strong> quầy/bếp, lượt ra món, nhóm và giá của các món từng bấm "Tạm hết" hoặc cập nhật bằng Excel; công thức có số lẻ và đơn vị quy đổi (hệ số kg/lít sai sẽ hiện màu đỏ); các hóa đơn có trừ tiền cọc đặt bàn.</p>
    </div>
    <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
      <summary><strong>Phiên bản 1.14.3</strong> <span class="muted" style="font-size:13px;">· 25/12/2026</span></summary>
      <div class="changelog-body">
      <p style="font-weight:600; margin:8px 0 4px;">Bán hàng khi mất mạng chắc chắn hơn, giữ nguyên số liệu kỳ cũ</p>
      <ul class="feature-list" style="--card-accent: var(--qlnh);">
        <li>Bán hàng khi mất mạng chắc chắn hơn: tính đúng giá theo giờ bán, đơn không bị kẹt vì món vừa hết, báo rõ nếu giá đã đổi trước khi gửi lại</li>
        <li>Nhiều máy thao tác cùng lúc trên một bàn hoặc một đơn không còn ghi tiền hay trừ kho hai lần</li>
        <li>Đổi mức lương không làm thay đổi bảng lương các ca đã làm; gỡ nhân viên khỏi chi nhánh vẫn giữ đúng số liệu thuế các tháng cũ</li>
        <li>Không cho xóa hoặc đổi đơn vị nguyên liệu đã có phát sinh, tránh làm sai sổ kho cũ</li>
        <li>Nhập thực đơn, nguyên liệu từ Excel phân biệt đúng các tên chỉ khác nhau ở dấu</li>
        <li>Màn hình báo ngay khi chưa lưu được thay đổi</li>
        <li>Cập nhật phiên bản an toàn hơn: mất điện giữa chừng thì lần mở sau tự làm tiếp, tự sao lưu trước khi nâng cấp</li>
        <li>Thu ngân được báo ngay khi tổng tiền của bàn vừa đổi ở máy khác, tránh thu nhầm số cũ</li>
        <li>Sửa bố cục trên điện thoại và máy tính bảng: không còn trang tràn ngang, bảng dễ đọc hơn, chữ rõ khi máy bật chế độ tối</li>
        <li>Sửa biểu đồ doanh thu theo giờ hiển thị sai chiều cao</li>
        <li>Cập nhật các thư viện để vá lỗ hổng bảo mật</li>
      </ul>
      </div>
    </details>
    <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
      <summary><strong>Phiên bản 1.14.2</strong> <span class="muted" style="font-size:13px;">· 22/12/2026</span></summary>
      <div class="changelog-body">
      <p style="font-weight:600; margin:8px 0 4px;">Sửa tờ khai thuế quý cho hộ dưới 1 tỷ, chặn bán món tạm hết</p>
      <ul class="feature-list" style="--card-accent: var(--qlnh);">
        <li>Sửa tờ khai quý 01/CNKD: hộ chưa vượt ngưỡng doanh thu 1 tỷ đồng không còn bị tính thuế TNCN trên toàn bộ doanh thu (trước đây tờ khai có thể hiện số phải nộp trong khi thực tế bằng 0)</li>
        <li>Món đang "tạm hết" không bán được nữa, kể cả khi máy POS chưa tải lại thực đơn</li>
        <li>Thanh trên cùng không còn bị tràn ngang trên điện thoại khi có khách gọi qua mã QR</li>
        <li>Phiếu in ghi rõ từng khoản giảm giá: voucher, đổi điểm, ưu đãi sinh nhật, giảm giá khác</li>
      </ul>
      </div>
    </details>
    <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
      <summary><strong>Phiên bản 1.14.1</strong> <span class="muted" style="font-size:13px;">· 10/12/2026</span></summary>
      <div class="changelog-body">
      <p style="font-weight:600; margin:8px 0 4px;">Cập nhật nhỏ: sửa các điểm nhỏ</p>
      <ul class="feature-list" style="--card-accent: var(--qlnh);">
        <li>Gồm chế biến bán thành phẩm, vật tư đi kèm đơn, cảnh báo hủy hàng bất thường, trợ lý AI và phân khúc khách; sửa các điểm nhỏ</li>
      </ul>
      </div>
    </details>
    <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
      <summary><strong>Phiên bản 1.14.0</strong> <span class="muted" style="font-size:13px;">· 04/12/2026</span></summary>
      <div class="changelog-body">
      <p style="font-weight:600; margin:8px 0 4px;">Chặn gọi món thiếu nguyên liệu, vật tư theo món, giá vốn bán thành phẩm, nhật ký dùng AI</p>
      <ul class="feature-list" style="--card-accent: var(--qlnh);">
        <li>Tùy chọn chặn gọi món khi thiếu nguyên liệu (công tắc ở Kho và công thức); mặc định vẫn chỉ cảnh báo</li>
        <li>Vật tư đi kèm có thể nhân theo số món</li>
        <li>Giá vốn bán thành phẩm trong sổ S2d tính lại theo giá bình quân tháng của nguyên liệu đầu vào</li>
        <li>Nhật ký dùng trợ lý AI (không lưu nội dung câu hỏi), giới hạn 30 lượt mỗi giờ mỗi người không mất khi khởi động lại; chủ quán xem thống kê ở Cài đặt, Trợ lý AI</li>
      </ul>
      </div>
    </details>
    <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
      <summary><strong>Phiên bản 1.13.0</strong> <span class="muted" style="font-size:13px;">· 04/12/2026</span></summary>
      <p style="font-weight:600; margin:8px 0 4px;">Chế biến bán thành phẩm, vật tư đi kèm đơn, cảnh báo hủy hàng</p>
      <ul class="feature-list" style="--card-accent: var(--qlnh);">
        <li>Chế biến bán thành phẩm: công thức sơ chế, ghi mẻ với sản lượng thực tế, giá vốn bình quân và hao hụt; nguyên liệu dùng chế biến chỉ chuyển giá trị, không tính vào chi phí</li>
        <li>Vật tư đi kèm đơn (hộp, túi, ly...) tự trừ kho khi bán</li>
        <li>Cảnh báo hủy hàng bất thường: so với doanh thu và nền 4 tuần, dồn vào một nguyên liệu, suất ăn và tặng, hao hụt chế biến</li>
      </ul>
      <div class="patch-notes">
        <p class="patch-title">Cập nhật nhỏ sau đó</p>
        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.13.1</strong> <span class="muted" style="font-size:13px;">· 04/12/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Màn hình bếp ghi mẻ chế biến</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Màn hình bếp có khung "Nên nấu hôm nay": bán thành phẩm sắp hết theo mức dùng dự báo, gợi ý số mẻ đủ cho hôm nay và ngày mai; cũng hiện trong Việc cần làm</li>
            <li>Bếp ghi mẻ chế biến ngay trên màn hình bếp, không thấy giá vốn</li>
          </ul>
        </details>
      </div>
    </details>

    <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
      <summary><strong>Phiên bản 1.12.0</strong> <span class="muted" style="font-size:13px;">· 02/12/2026</span></summary>
      <p style="font-weight:600; margin:8px 0 4px;">Phân khúc khách và trợ lý AI</p>
      <ul class="feature-list" style="--card-accent: var(--qlnh);">
        <li>Phân khúc khách theo mức mua gần đây, tần suất và chi tiêu (RFM) ngay ở trang Khách hàng</li>
        <li>Trợ lý AI ở trang Tổng quan: hỏi đáp số liệu, soạn khuyến mãi, trả lời phản hồi của khách. AI chỉ nhận bản tóm tắt theo quyền người dùng, đã che số điện thoại, email, tên nhân viên</li>
        <li>Chủ quán cài nhiều khóa AI xoay vòng, ưu tiên khóa miễn phí; khóa lỗi hoặc hết hạn mức tự nghỉ rồi thử lại; khóa được mã hóa khi lưu</li>
      </ul>
      <div class="patch-notes">
        <p class="patch-title">Cập nhật nhỏ sau đó</p>
        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.12.1</strong> <span class="muted" style="font-size:13px;">· 03/12/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Cảnh báo chi vượt két, điểm thưởng, loại chi phí</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Chi tiền két vượt số đang có thì hỏi lại trước khi ghi (sổ quỹ, trả nợ nhà cung cấp, phiếu nhập)</li>
            <li>Điểm thưởng chỉ cộng cho phần đã thu tiền; phần ghi nợ cộng khi khách trả nợ, hủy đơn thu hồi cả hai</li>
            <li>Loại chi phí bắt buộc chọn, không còn mặc định "Nguyên vật liệu"; trang Hệ thống không còn tràn ngang trên điện thoại</li>
          </ul>
        </details>
      </div>
    </details>

    <details class="old-versions">
      <summary>Xem các bản cũ hơn (12 bản)</summary>
      <div class="old-versions-body">
        <details class="month-group">
          <summary>Tháng 11/2026 <span class="muted">· 10 bản</span></summary>
        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.11.0</strong> <span class="muted" style="font-size:13px;">· 27/11/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Tờ khai 05/KK-TNCN, in phiếu thu chi nhập xuất, tài sản và dụng cụ</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Tờ khai 05/KK-TNCN (Thông tư 89/2026/TT-BTC) cho thuế thu nhập cá nhân của người lao động</li>
            <li>In phiếu thu, phiếu chi, phiếu nhập kho, phiếu xuất kho; số tiền ghi bằng chữ</li>
            <li>Khấu hao tài sản mới tính theo số ngày; tài sản dưới 30 triệu đồng phải xác nhận</li>
            <li>Tùy chọn không trừ chi phí thiếu số chứng từ; ghi xuất dùng dụng cụ</li>
          </ul>
          <div class="patch-notes">
            <p class="patch-title">Cập nhật nhỏ sau đó</p>
            <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
              <summary><strong>Phiên bản 1.11.2</strong> <span class="muted" style="font-size:13px;">· 02/12/2026</span></summary>
              <p style="font-weight:600; margin:8px 0 4px;">Sửa các điểm nhỏ sau kiểm thử</p>
              <ul class="feature-list" style="--card-accent: var(--qlnh);">
                <li>Màn bếp không còn giữ món của bàn đã thanh toán ở "Chờ phục vụ"</li>
                <li>Hủy đơn ghi nợ mà khách đã trả thì báo ngay số tiền cần hoàn</li>
                <li>Ô số điện thoại ở quầy tự xóa sau khi chọn khách; lỗi đặt bàn hiện ngay trong biểu mẫu</li>
              </ul>
            </details>
            <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
              <summary><strong>Phiên bản 1.11.1</strong> <span class="muted" style="font-size:13px;">· 01/12/2026</span></summary>
              <p style="font-weight:600; margin:8px 0 4px;">Sửa lỗi tìm được khi kiểm thử thao tác</p>
              <ul class="feature-list" style="--card-accent: var(--qlnh);">
                <li>Thanh trạng thái ca cập nhật ngay khi mở hoặc đóng ca; trả nợ nhà cung cấp và thanh lý tài sản có nút Hủy chạy đúng</li>
                <li>Thực đơn khách quét QR và tab Nhập hàng không còn tràn ngang trên điện thoại</li>
              </ul>
            </details>
          </div>
        </details>

        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.10.0</strong> <span class="muted" style="font-size:13px;">· 27/11/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Sửa số liệu sổ sách kế toán</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Sổ tiền ghi đủ và đúng ngày: khách trả nợ, trả nhà cung cấp, chi phí tiền mặt, nộp thuế, đơn qua sàn, hoàn cọc, chuyển tiền nội bộ</li>
            <li>Chi phí nguyên liệu tính theo lượng xuất dùng, giá bình quân tháng</li>
            <li>Không trừ khoản chi tiền mặt từ 5 triệu đồng và lương chủ hộ; bổ sung doanh thu khác</li>
            <li>Bỏ lệ phí môn bài; hóa đơn in không tách thuế; khóa sổ chặn cả hủy thu chi và hủy phiếu hủy hàng</li>
            <li>Số liệu sổ lập bằng bản cũ có thể khác: sau khi cập nhật hãy xem lại các sổ đã in trước khi kê khai</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.9.0</strong> <span class="muted" style="font-size:13px;">· 23/11/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Trang Kê khai thuế cho hộ kinh doanh</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Trang Kê khai thuế mới: lịch hạn nộp, danh sách sẵn sàng kê khai, tổng hợp thuế theo quý, đối chiếu thông báo thuế, dự báo ngưỡng doanh thu</li>
            <li>Giảm 30% thuế TNCN theo Nghị quyết 43/2026/QH16 (Nghị định 398/2026), sàn giao hàng</li>
            <li>Tính thuế theo Nghị định 68/2026</li>
          </ul>
          <div class="patch-notes">
            <p class="patch-title">Cập nhật nhỏ sau đó</p>
            <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
              <summary><strong>Phiên bản 1.9.4</strong> <span class="muted" style="font-size:13px;">· 25/11/2026</span></summary>
              <p style="font-weight:600; margin:8px 0 4px;">Quyết toán TNCN theo mẫu mới, thêm mẫu thông báo doanh thu vào thư viện</p>
              <ul class="feature-list" style="--card-accent: var(--qlnh);">
                <li>Tờ khai quyết toán 02/CNKD-TNCN-QTT lập theo mẫu của Thông tư 18/2026/TT-BTC: phần đầu và phần D (đề nghị xử lý khoản nộp thừa)</li>
                <li>Thư viện mẫu có thêm bản PDF mẫu 01/TKN-CNKD (Thông tư 89/2026/TT-BTC)</li>
              </ul>
            </details>
            <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
              <summary><strong>Phiên bản 1.9.3</strong> <span class="muted" style="font-size:13px;">· 25/11/2026</span></summary>
              <p style="font-weight:600; margin:8px 0 4px;">Thư viện mẫu trắng</p>
              <ul class="feature-list" style="--card-accent: var(--qlnh);">
                <li>Thư viện 31 file mẫu trắng dạng Word ngay trong trang Kê khai thuế: tải về, điền và in</li>
              </ul>
            </details>
            <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
              <summary><strong>Phiên bản 1.9.2</strong> <span class="muted" style="font-size:13px;">· 25/11/2026</span></summary>
              <p style="font-weight:600; margin:8px 0 4px;">Bảng cân đối giản lược, hướng dẫn lưu trữ sổ</p>
              <ul class="feature-list" style="--card-accent: var(--qlnh);">
                <li>Bảng cân đối giản lược; hướng dẫn lưu trữ sổ sách 5 năm</li>
              </ul>
            </details>
            <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
              <summary><strong>Phiên bản 1.9.1</strong> <span class="muted" style="font-size:13px;">· 25/11/2026</span></summary>
              <p style="font-weight:600; margin:8px 0 4px;">Đối chiếu sổ theo mẫu Thông tư 152/2025/TT-BTC</p>
              <ul class="feature-list" style="--card-accent: var(--qlnh);">
                <li>Các sổ S2d, S2a/S2b, S2c, S2e, S3a đối chiếu lại cột, khối ký tên và căn cứ ban hành theo mẫu của Thông tư 152/2025/TT-BTC</li>
                <li>Trang Kê khai thuế có mục Căn cứ pháp lý (Nghị định 68/2026, Nghị định 141/2026, Luật 09/2026/QH16, Luật Thuế TNCN 109/2025, Phụ lục I Thông tư 69/2025)</li>
              </ul>
            </details>
          </div>
        </details>

        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.8.0</strong> <span class="muted" style="font-size:13px;">· 18/11/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Chứng từ nghiệp vụ điền sẵn</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Báo cáo doanh thu cuối ca, bảng định mức nguyên liệu, biên bản kiểm kê, biên bản tiêu hủy hàng</li>
            <li>Biên bản đặt cọc, bảng kê thu mua không có hóa đơn, biên bản đối chiếu công nợ; điền sẵn từ dữ liệu quán, in được</li>
          </ul>
          <div class="patch-notes">
            <p class="patch-title">Cập nhật nhỏ sau đó</p>
            <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
              <summary><strong>Phiên bản 1.8.1</strong> <span class="muted" style="font-size:13px;">· 18/11/2026</span></summary>
              <p style="font-weight:600; margin:8px 0 4px;">Bảng kê hàng hóa mua vào theo mẫu mới</p>
              <ul class="feature-list" style="--card-accent: var(--qlnh);">
                <li>Mẫu 01/BK-HTK lập theo đúng mẫu của Thông tư 18/2026/TT-BTC: các cột [03] đến [07], phần I và II, dòng tổng cộng</li>
              </ul>
            </details>
          </div>
        </details>

        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.7.0</strong> <span class="muted" style="font-size:13px;">· 18/11/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Sổ thuế đúng cột, nhập quy tắc giá từ Excel</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Sổ nghĩa vụ thuế khác S3a đúng các cột theo mẫu; thông báo 01/TB-DDKD; mã địa điểm kinh doanh in trên hóa đơn</li>
            <li>Nhập quy tắc giá từ Excel; cảnh báo khi doanh thu sắp chạm ngưỡng thuế</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.6.0</strong> <span class="muted" style="font-size:13px;">· 18/11/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Nhập Excel, tích điểm, luồng món và lịch ca</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Nhập thực đơn và bán hàng loạt từ Excel hoặc CSV; sổ vật liệu S2d theo từng nguyên liệu</li>
            <li>Tích điểm cấu hình được: đổi điểm, hạng khách, ưu đãi sinh nhật</li>
            <li>Luồng món bốn trạng thái (mới, đang làm, xong, đã phục vụ), tự gọi lượt kế tiếp</li>
            <li>Lịch ca, đổi ca, danh sách mở và đóng quầy, bảng tin nội bộ; ước tính thuế TNCN tiền lương</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.5.0</strong> <span class="muted" style="font-size:13px;">· 17/11/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Đối chiếu văn bản gốc về thuế và sổ sách</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Thuế suất TNCN 15%, 17%, 20% theo doanh thu; sổ doanh thu chi phí S2c theo nhóm a đến e; sổ tiền S2e theo mẫu</li>
            <li>Tờ khai 01/CNKD, 01/TKN-CNKD, 02/QTT và bảng kê 01/BK-STK có mã chỉ tiêu và mã địa điểm</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.4.0</strong> <span class="muted" style="font-size:13px;">· 17/11/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Duyệt giảm giá bằng PIN, mã QR bàn bí mật</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>PIN quản lý duyệt giảm giá vượt trần</li>
            <li>Mã QR gọi món của bàn dùng mã bí mật, cấp lại được; có tuỳ chọn chỉ nhận mã bí mật</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.3.0</strong> <span class="muted" style="font-size:13px;">· 16/11/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Sơ đồ nghiệp vụ, nhóm Kế toán riêng</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Sơ đồ nghiệp vụ theo nhóm menu; nhóm Kế toán tách riêng</li>
            <li>Tài sản cố định và khấu hao, chi phí trả trước, tờ khai và bảng kê điền sẵn, gói hồ sơ cả năm</li>
            <li>Rà soát: hóa đơn không lập nhầm khi mã đơn trùng, đặt cọc chuyển khoản vào số tiền, gợi ý tên khoản thuế</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.2.0</strong> <span class="muted" style="font-size:13px;">· 16/11/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Sổ sách và thuế hộ kinh doanh</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Sổ S1a đến S3a tự động, thuế tạm tính theo quý, chi phí, nghĩa vụ thuế khác, khóa sổ, đối chiếu</li>
            <li>Khung hóa đơn điện tử; ghi nhận ngưỡng miễn thuế 1 tỷ đồng</li>
          </ul>
        </details>
        </details>
        <details class="month-group">
          <summary>Tháng 10/2026 <span class="muted">· 2 bản</span></summary>
        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.1.0</strong> <span class="muted" style="font-size:13px;">· 30/10/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Dùng liền mạch hơn, kho chặt chẽ hơn</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Điều chỉnh kho phải ghi lý do, có nhật ký và theo lô</li>
            <li>Thêm nhanh nguyên liệu ngay trong công thức, tạo nhanh khu vực; thực đơn nối thẳng với công thức, cảnh báo món chưa có công thức</li>
            <li>Mở ca ngay tại chỗ; mở bàn nhận ra khách quen khi đặt bàn; gợi ý tiền khách đưa và thối tiền ở màn hình bán hàng</li>
            <li>Các chức năng gộp thành cụm có thanh tab; cảnh báo bất thường ghi vào nhật ký</li>
          </ul>
        </details>
        <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
          <summary><strong>Phiên bản 1.0.0</strong> <span class="muted" style="font-size:13px;">· 26/10/2026</span></summary>
          <p style="font-weight:600; margin:8px 0 4px;">Bản đầu tiên</p>
          <ul class="feature-list" style="--card-accent: var(--qlnh);">
            <li>Quản lý bàn, phòng VIP, đặt bàn có cọc, ra món theo lượt, màn hình bếp và bar</li>
            <li>Kho nguyên liệu có lô &amp; hạn dùng, hủy hàng, đặt hàng nhà cung cấp</li>
            <li>Khách quen và sở thích, chốt ca, nhân sự, các gợi ý và cảnh báo thông minh</li>
          </ul>
          <div class="patch-notes">
            <p class="patch-title">Cập nhật nhỏ sau đó</p>
            <details class="changelog-item" style="border-left:3px solid var(--qlnh, #be123c); padding-left:16px; margin-bottom:22px;">
              <summary><strong>Phiên bản 1.0.1</strong> <span class="muted" style="font-size:13px;">· 29/10/2026</span></summary>
              <p style="font-weight:600; margin:8px 0 4px;">Lập phiếu nhanh hơn</p>
              <ul class="feature-list" style="--card-accent: var(--qlnh);">
                <li>Phiếu nhập hàng và đơn đặt hàng: thêm nhanh nhà cung cấp và nguyên liệu mới ngay trên phiếu; nhập Excel có nút tạo nguyên liệu chưa có trong kho</li>
                <li>Nhà cung cấp bắt buộc có tên, mã số thuế và địa chỉ</li>
                <li>Cài đè an toàn: phần mềm tự sao lưu rồi nâng cấp cấu trúc dữ liệu, không mất dữ liệu</li>
              </ul>
            </details>
          </div>
        </details>

        </details>
      </div>
    </details>


  </div>
</section>

<section class="section" id="huong-dan-cai-dat" style="border-top:1px solid #eee; background:#f8fafc;">
  <div class="container">
    <h2 style="margin-bottom:6px;">Cài đặt và cập nhật — không mất dữ liệu</h2>
    <p class="desc" style="margin-top:0;">
      Phần mềm cài vào thư mục riêng của người dùng Windows (không cần quyền quản trị). Dữ liệu của bạn
      nằm trong thư mục <code>data</code> bên trong thư mục cài, tách biệt với chương trình: cài đè bản mới
      <b>không đụng đến thư mục này</b>.
    </p>
    <ol class="feature-list" style="--card-accent: var(--qlnh); list-style:decimal; padding-left:20px;">
      <li>Tải bộ cài bằng nút bên dưới và chạy file <code>QLNH-SOFT-Setup.exe</code>.</li>
      <li>Đọc và chọn <b>Tôi đồng ý</b> ở trang Thỏa thuận sử dụng, bấm Cài đặt.</li>
      <li>Mở phần mềm từ biểu tượng QLNH-SOFT vừa cài, thiết lập cửa hàng và tạo tài khoản chủ nhà hàng ở lần đầu.</li>
      <li>Cập nhật bản mới: chạy bộ cài mới, không cần gỡ bản cũ; dữ liệu, tài khoản, mật khẩu đều giữ nguyên. Cẩn thận hơn, vào mục <b>Hệ thống &amp; sao lưu</b> tải một bản sao lưu trước khi cập nhật.</li>
    </ol>
    <div style="border:1px solid #fcd34d; background:#fffbeb; border-radius:10px; padding:14px 16px; margin:14px 0;">
      <b>Windows hoặc trình duyệt cảnh báo khi tải/cài đặt?</b>
      <p style="margin:6px 0 0;">
        Phần mềm chưa có chứng chỉ ký số của nhà phát hành nên Windows SmartScreen có thể hiện "Windows protected your PC"
        hoặc "Unknown publisher". Đây là cảnh báo thông thường với phần mềm chưa ký số, không phải do file bị lỗi. Bạn làm như sau:
      </p>
      <ol style="margin:8px 0 0; padding-left:20px;">
        <li>Trình duyệt (Chrome/Edge) hỏi giữ file: bấm <b>Giữ lại</b> (Keep).</li>
        <li>Windows hiện hộp xanh "Windows protected your PC": bấm <b>More info</b> (Thông tin thêm), rồi bấm <b>Run anyway</b> (Vẫn chạy).</li>
        <li>Không thấy nút "More info": bấm chuột phải vào file → Properties → tích <b>Unblock</b> → OK, rồi mở lại.</li>
        <li>Nếu phần mềm diệt virus chặn: cho phép/ngoại lệ với file <code>QLNH-SOFT-Setup.exe</code> rồi chạy lại.</li>
      </ol>
      <p style="margin:8px 0 0; font-size:13px; color:#666;">
        Chỉ tải bộ cài từ trang kt-soft.vn này. Nếu muốn kiểm tra thêm, có thể gửi file lên virustotal.com để quét trước khi cài.
      </p>
    </div>
    <div class="cta-row">
      <a href="download.php?p=qlnh-soft" class="btn">⬇️ Miễn phí 1 năm</a>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="container">
    <p class="muted" style="font-size:12.5px;margin:0;">
      <b>Quyền riêng tư:</b> dữ liệu bán hàng nằm hoàn toàn trên máy của bạn. Phần mềm chỉ gửi về kt-soft.vn một tín hiệu ẩn danh (mã cài đặt ngẫu nhiên và số phiên bản, tối đa 1 lần/ngày) để chúng tôi biết số máy đang dùng; bạn có thể tắt tại Hệ thống &amp; sao lưu. Phiếu in ghi "Phiếu thanh toán" — không thay thế hóa đơn giá trị gia tăng. Xem <a href="dieu-khoan.php">Điều khoản sử dụng</a> và <a href="quyen-rieng-tu.php">Chính sách quyền riêng tư</a>.
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Nhà hàng của bạn có phù hợp với QLNH-SOFT?</h2>
        <p>Phù hợp nhà hàng, quán ăn từ một đến nhiều chi nhánh. Quán cà phê, trà sữa nên xem QLCF-SOFT; cửa hàng bán lẻ nên xem QLBH-SOFT hoặc QLBH-CLOUD.</p>
      </div>
      <a href="download.php?p=qlnh-soft" class="btn">⬇️ Miễn phí 1 năm</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
