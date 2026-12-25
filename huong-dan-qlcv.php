<?php
$pageTitle = 'Hướng dẫn sử dụng QLCV | KT-SOFT';
$pageDesc = 'Hướng dẫn sử dụng chi tiết QLCV: Giao việc, theo dõi tiến độ, chấm điểm KPI theo phòng ban.';
require_once __DIR__ . '/inc_header.php';
?>

<section class="hero" style="padding-bottom:28px;">
  <div class="container">
    <span class="eyebrow" style="background:var(--qlcv-bg);color:var(--qlcv);">📋 Hướng dẫn sử dụng · QLCV</span>
    <h1>Hướng dẫn sử dụng QLCV</h1>
    <p class="lead">Giao việc, theo dõi tiến độ, chấm điểm KPI theo phòng ban.</p>
    <div class="cta-row">
      <a href="san-pham-qlcv.php" class="btn btn-ghost">Giới thiệu QLCV</a>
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
        <a href="#gioi-thieu">Giới thiệu</a>
        <a href="#1-gioi-thieu-chung">Giới thiệu chung</a>
        <a href="#2-dang-nhap-bao-mat-tai-khoan">Đăng nhập &amp; bảo mật tài khoản</a>
        <a href="#3-giao-dien-chung">Giao diện chung</a>
        <a href="#4-tong-quan-dashboard">Tổng quan (Dashboard)</a>
        <a href="#5-nhiem-vu">Nhiệm vụ</a>
        <a href="#6-nhiem-vu-ngan-sach">Nhiệm vụ ngân sách</a>
        <a href="#7-nhiem-vu-khac">Nhiệm vụ khác</a>
        <a href="#8-lich-truc">Lịch trực</a>
        <a href="#9-van-ban">Văn bản</a>
        <a href="#10-bao-cao">Báo cáo</a>
        <a href="#11-nhan-vien">Nhân viên</a>
        <a href="#12-gop-y">Góp ý</a>
        <a href="#13-nhat-ky">Nhật ký</a>
        <a href="#14-bao-mat">Bảo mật</a>
        <a href="#15-bang-phan-quyen-tong-hop">Bảng phân quyền tổng hợp</a>
        <a href="#16-meo-su-dung-cau-hoi-thuong-gap">Mẹo sử dụng &amp; Câu hỏi thường gặp</a>
      </nav>
    </aside>
    <article class="hd-body" id="hdBody">
      <section class="hd-sec" id="gioi-thieu">
        <h2>Giới thiệu</h2>
<p><b>TRUNG TÂM GIÁM SÁT, ĐIỀU HÀNH ĐÔ THỊ THÔNG MINH TỈNH ĐẮK LẮK</b></p>
<p><b>DAK LAK IOC</b></p>
<p><b>HƯỚNG DẪN SỬ DỤNG</b></p>
<p>Hệ thống Quản lý Giao việc (QLCV)</p>
<p>Phiên bản tài liệu: 1.0</p>
<p>Cập nhật: 07/2026</p>
      </section>
      <section class="hd-sec" id="1-gioi-thieu-chung">
        <h2>Giới thiệu chung</h2>
<p>Phần mềm Quản lý Giao việc (QLCV) giúp Trung tâm IOC theo dõi, phân công và đánh giá công việc của 3 phòng: **HCTH**, **QL-KTDL**, **HT-NTS**. Phần mềm chạy trực tiếp trên trình duyệt web, dùng được trên máy tính và điện thoại.</p>
<h3>1.1. Các nhóm vai trò trong hệ thống</h3>
<table><tr><th>Vai trò</th><th>Mô tả</th><th>Quyền hạn chính</th></tr><tr><td>Quản trị viên (admin)</td><td>Quản trị toàn hệ thống</td><td>Toàn quyền: mọi phòng ban, tài khoản, bảo mật</td></tr><tr><td>Ban Giám đốc (director)</td><td>Lãnh đạo Trung tâm</td><td>Xem/duyệt toàn bộ đơn vị, không giới hạn phòng ban</td></tr><tr><td>TP. HCTH (manager_hcth)</td><td>Trưởng phòng HCTH kiêm quản lý chung</td><td>Như Trưởng phòng + xem toàn đơn vị</td></tr><tr><td>Trưởng phòng (manager)</td><td>Quản lý 1 phòng ban</td><td>Giao việc, duyệt hoàn thành, đánh giá trong phòng mình</td></tr><tr><td>Phó trưởng phòng (deputy_manager)</td><td>Hỗ trợ trưởng phòng</td><td>Tương tự Trưởng phòng, trong phòng mình</td></tr><tr><td>Nhân viên (staff)</td><td>Người trực tiếp thực hiện việc</td><td>Xem việc được giao, cập nhật tiến độ, yêu cầu duyệt hoàn thành</td></tr></table>
<p><i>💡 Trưởng phòng/Phó trưởng phòng chỉ thao tác được trong phạm vi phòng ban của mình. Ban Giám đốc và Quản trị viên thao tác được trên toàn bộ 3 phòng.</i></p>
      </section>
      <section class="hd-sec" id="2-dang-nhap-bao-mat-tai-khoan">
        <h2>Đăng nhập &amp; bảo mật tài khoản</h2>
<h3>2.1. Đăng nhập</h3>
<ul>
<li>Truy cập địa chỉ web của phần mềm (do quản trị viên cung cấp).</li>
<li>Nhập <b>Tên đăng nhập</b> và <b>Mật khẩu</b> được cấp.</li>
<li>Bấm <b>Đăng nhập</b>.</li>
</ul>
<p>Sau khi đăng nhập, nếu bạn có việc mới được giao hoặc việc đang trễ hạn, hệ thống sẽ hiện popup nhắc nhở ngay khi vào phần mềm.</p>
<h3>2.2. Đổi mật khẩu</h3>
<p>Bấm biểu tượng 🔑 ở góc trên (máy tính: cạnh tên tài khoản; điện thoại: trên thanh tiêu đề) → nhập mật khẩu hiện tại và mật khẩu mới (tối thiểu 6 ký tự).</p>
<h3>2.3. Quên mật khẩu</h3>
<p>Liên hệ Quản trị viên để được đặt lại mật khẩu về mặc định (abc123), sau đó tự đổi lại mật khẩu riêng.</p>
      </section>
      <section class="hd-sec" id="3-giao-dien-chung">
        <h2>Giao diện chung</h2>
<h3>3.1. Menu điều hướng</h3>
<p>Trên máy tính, menu nằm dọc bên trái. Trên điện thoại, menu nằm ngang cố định ở đáy màn hình, luôn hiển thị khi cuộn trang.</p>
<h3>3.2. Thanh công cụ trên cùng</h3>
<table><tr><th>Biểu tượng</th><th>Chức năng</th></tr><tr><td>🌙 / ☀️</td><td>Chuyển đổi giao diện Tối / Sáng</td></tr><tr><td>Aa</td><td>Phóng to/thu nhỏ cỡ chữ toàn bộ giao diện (80%–140%)</td></tr><tr><td>🔔</td><td>Thông báo: việc mới giao, việc trễ hạn, cần đánh giá, chờ duyệt hoàn thành</td></tr><tr><td>📤 Xuất CSV</td><td>Xuất danh sách nhiệm vụ ra file Excel/CSV (chỉ dành cho vai trò quản lý)</td></tr><tr><td>🔑</td><td>Đổi mật khẩu</td></tr><tr><td>⏏</td><td>Đăng xuất</td></tr></table>
<h3>3.3. Thông báo</h3>
<p>Bấm chuông 🔔 để xem danh sách: việc mới giao cho bạn, việc cần đánh giá, việc hoàn thành đột ngột cần kiểm tra, nhiệm vụ sắp/đã quá hạn, và các yêu cầu đang chờ bạn duyệt hoàn thành (nếu bạn là Trưởng/Phó phòng hoặc Ban Giám đốc).</p>
      </section>
      <section class="hd-sec" id="4-tong-quan-dashboard">
        <h2>Tổng quan (Dashboard)</h2>
<p>Trang đầu tiên sau khi đăng nhập, hiển thị bức tranh chung về công việc:</p>
<ul>
<li><b>Tổng hợp điều hành theo phòng ban</b>: tỷ lệ hoàn thành, số việc quá hạn, cảnh báo quá tải của từng phòng (chỉ Ban Giám đốc/Quản trị viên/TP.HCTH nhìn thấy đủ 3 phòng).</li>
<li><b>Thẻ thống kê nhanh</b>: Tổng số việc, Trong hạn, Sắp hết hạn, Quá hạn, Chờ duyệt, HT quá hạn, Hoàn thành — bấm vào từng thẻ để lọc danh sách chi tiết ngay bên dưới.</li>
<li><b>Biểu đồ theo phòng ban</b> và <b>Tỷ lệ trạng thái</b> (dạng tròn).</li>
<li><b>Cảnh báo quá tải</b>: liệt kê nhân viên đang có số việc active vượt ngưỡng cho phép (ngưỡng có thể chỉnh).</li>
<li><b>Nhiệm vụ định kỳ</b>: danh sách mẫu việc lặp lại (hàng tuần/tháng...) và thời điểm tạo tiếp theo.</li>
<li><b>Việc của tôi</b> và biểu đồ tiến bộ 6 tháng gần nhất (dành cho nhân viên).</li>
</ul>
      </section>
      <section class="hd-sec" id="5-nhiem-vu">
        <h2>Nhiệm vụ</h2>
<p>Đây là màn hình chính để giao việc, theo dõi tiến độ và quản lý vòng đời của từng nhiệm vụ hằng ngày.</p>
<h3>5.1. Tạo nhiệm vụ mới</h3>
<p>Bấm **+ Tạo việc** (góc trên). Điền các thông tin:</p>
<ul>
<li><b>Tiêu đề, Mô tả</b> công việc.</li>
<li><b>Phòng ban</b> và <b>Giao cho</b> (chọn nhân viên thực hiện chính).</li>
<li><b>Ưu tiên</b> (Cao/Trung bình/Thấp) và <b>Hạn chót</b>.</li>
<li><b>Phối hợp</b>: chọn thêm người cùng tham gia hỗ trợ (không phải người chịu trách nhiệm chính).</li>
<li><b>Đính kèm file</b> hoặc dán <b>link tài liệu</b> liên quan (iDesk, Drive…).</li>
</ul>
<h3>5.2. Tìm kiếm &amp; lọc</h3>
<p>Dùng ô tìm kiếm (theo tên việc, mô tả, người thực hiện, số văn bản) và các bộ lọc: Trạng thái, Phòng ban, Nhân viên, và cách Sắp xếp (Ưu tiên / Hạn gần nhất / Hạn xa nhất / Mới nhất).</p>
<h3>5.3. Cập nhật tiến độ</h3>
<p>Bấm vào thanh phần trăm tiến độ (hoặc nút **% TĐ**) để chọn nhanh mức tiến độ 0–100%. Người được giao, người phối hợp, và người quản lý phòng đều cập nhật được.</p>
<h3>5.4. Quy trình hoàn thành việc — Yêu cầu duyệt</h3>
<p><i>💡 Kể từ phiên bản hiện tại, nhân viên **không tự đánh dấu hoàn thành** được nữa. Mọi việc hoàn thành đều phải qua bước duyệt của cấp quản lý.</i></p>
<ul>
<li>Người thực hiện bấm <b>📨 Yêu cầu hoàn thành</b>, nhập mô tả kết quả công việc (tối thiểu 20 ký tự) rồi bấm <b>Gửi yêu cầu duyệt</b>.</li>
<li>Nhiệm vụ chuyển sang trạng thái <b>⏳ Chờ duyệt</b>.</li>
<li>Trưởng phòng/Phó trưởng phòng (đúng phòng ban) hoặc Ban Giám đốc sẽ thấy yêu cầu này (trong danh sách, trong modal chi tiết, và trong thông báo 🔔).</li>
<li>Người duyệt bấm <b>✅ Duyệt &amp; đánh giá</b>: chọn mức đánh giá (🏆 Xuất sắc / 🌟 Tốt / ⚡ Trung bình / ❌ Kém), có thể ghi nhận xét, rồi xác nhận.</li>
<li>Nhiệm vụ chính thức chuyển trạng thái <b>Hoàn thành (đã đánh giá)</b>.</li>
</ul>
<p>Nếu kết quả chưa đạt, người duyệt có thể bấm **↩ Từ chối** để trả nhiệm vụ về trạng thái đang thực hiện, người thực hiện làm lại và gửi yêu cầu duyệt lần nữa.</p>
<p><i>💡 Nếu nhiệm vụ đã quá hạn mà chưa khai báo nguyên nhân trễ, hệ thống sẽ yêu cầu chọn nguyên nhân trễ hạn trước khi gửi yêu cầu duyệt.</i></p>
<h3>5.5. Chuyển tiếp nhiệm vụ</h3>
<p>Trưởng/Phó phòng có thể **↪ Chuyển tiếp** một nhiệm vụ cho nhân viên khác thực hiện. Người chuyển tiếp trở thành người phụ trách, nhân viên được chọn trở thành người thực hiện — nhiệm vụ không bị nhân đôi.</p>
<h3>5.6. Xóa và khôi phục</h3>
<p>Nhiệm vụ bị xóa sẽ chuyển vào **Thùng rác** (không mất ngay), có thể khôi phục lại hoặc xóa vĩnh viễn.</p>
      </section>
      <section class="hd-sec" id="6-nhiem-vu-ngan-sach">
        <h2>Nhiệm vụ ngân sách</h2>
<p>Quản lý các dự án/gói việc có liên quan đến ngân sách, đầu tư, mua sắm, đấu thầu... theo từng bước quy trình rõ ràng.</p>
<h3>6.1. Tạo dự án</h3>
<ul>
<li>Đặt <b>Tên dự án</b>, chọn <b>Lãnh đạo phụ trách</b>, <b>Nguồn vốn</b>, <b>Tổng mức đầu tư/Đã chi</b>.</li>
<li>Chọn <b>mẫu quy trình</b> có sẵn (Đầu tư công, 03 báo giá, Chỉ định thầu rút gọn/thông thường, Chào hàng cạnh tranh, Đấu thầu rộng rãi, Nghiệm thu–thanh toán…) để nạp sẵn các bước, hoặc tự tạo bước riêng.</li>
<li>Gán <b>Phụ trách chính</b> và <b>Thành viên dự án</b>.</li>
</ul>
<h3>6.2. Theo dõi các bước thực hiện</h3>
<p>Mỗi bước có: nội dung, điều kiện áp dụng, sản phẩm đầu ra, người chủ trì, người phối hợp, thời hạn, file đính kèm và mục **Trao đổi** (bình luận riêng cho từng bước).</p>
<h3>6.3. Yêu cầu hoàn thành bước — Duyệt</h3>
<ul>
<li>Người chủ trì bước bấm <b>📨 Yêu cầu hoàn thành</b>.</li>
<li>Bước chuyển sang <b>Chờ duyệt</b>.</li>
<li><b>Ban Giám đốc hoặc Trưởng/Phó phòng đúng đơn vị của dự án</b> (không phải chính người chủ trì) bấm <b>✅ Duyệt &amp; đánh giá</b>, chọn mức chất lượng (★ Đạt / ★★ Tốt / ★★★ Xuất sắc), ghi chú nếu cần.</li>
<li>Bước chuyển thành <b>Hoàn thành (đã đánh giá)</b>, hiển thị người duyệt và ngày duyệt.</li>
</ul>
<p>Có thể **↩ Từ chối, làm lại** nếu kết quả bước chưa đạt yêu cầu.</p>
<h3>6.4. Nghiệm thu tổng thể dự án</h3>
<p>Khi tất cả các bước đã hoàn thành, Ban Giám đốc sẽ thấy banner **📋 Nghiệm thu** để đánh giá tổng thể dự án: chấm 1–5 sao, xác nhận đúng tiến độ/trong ngân sách, và ghi nhận xét kết luận.</p>
<h3>6.5. Báo cáo</h3>
<p>Bấm **📊 Báo cáo** để xem tổng hợp tiến độ, ngân sách của tất cả dự án và xuất PDF/CSV.</p>
      </section>
      <section class="hd-sec" id="7-nhiem-vu-khac">
        <h2>Nhiệm vụ khác</h2>
<p>Dành cho các nhiệm vụ theo tổ công tác, có thành viên từ nhiều phòng ban khác nhau, không thuộc luồng ngân sách.</p>
<h3>7.1. Tạo nhiệm vụ</h3>
<ul>
<li>Đặt <b>Tên nhiệm vụ</b> và <b>Nội dung</b>.</li>
<li>Chọn <b>thành viên thực hiện</b> từ toàn bộ nhân viên các phòng ban, gán vai trò: ⭐ <b>Tổ trưởng</b> (1 người), 🔹 <b>Tổ phó</b> (1 người), 👤 <b>Thành viên</b> (nhiều người).</li>
<li>Thêm <b>Trình tự các bước</b>: mỗi bước có nội dung, hạn hoàn thành, người chủ trì, người phối hợp (chỉ chọn được trong số thành viên đã thêm ở trên).</li>
</ul>
<h3>7.2. Yêu cầu hoàn thành — Duyệt</h3>
<p>Tương tự Nhiệm vụ ngân sách: người chủ trì bước bấm **Yêu cầu hoàn thành** → **Tổ trưởng/Tổ phó** của chính tổ đó duyệt và đánh giá → bước chuyển **Hoàn thành (đã đánh giá)**. Có thể **Từ chối** để làm lại.</p>
      </section>
      <section class="hd-sec" id="8-lich-truc">
        <h2>Lịch trực</h2>
<p>Gồm 2 tab con:</p>
<ul>
<li><b>📅 Nhiệm vụ</b>: xem nhiệm vụ theo từng ngày trong tháng dạng lịch, bấm vào 1 ngày để xem chi tiết các việc có hạn chót ngày đó.</li>
<li><b>🗓️ Trực</b>: xếp lịch trực (ca trực, người trực) theo ngày/tuần cho các phòng ban.</li>
</ul>
      </section>
      <section class="hd-sec" id="9-van-ban">
        <h2>Văn bản</h2>
<p>Quản lý văn bản đến/đi: số văn bản, trích yếu, nơi gửi/nhận, ngày văn bản, file đính kèm.</p>
<ul>
<li>Tìm kiếm theo số văn bản, trích yếu, nơi gửi.</li>
<li>Lọc theo loại: Văn bản đến / Văn bản đi.</li>
<li>Có thể <b>liên kết văn bản với một nhiệm vụ</b> đã tạo, hoặc tạo nhiệm vụ mới trực tiếp từ văn bản.</li>
</ul>
<p><i>💡 Văn bản đến có thể được đồng bộ tự động từ hệ thống iOffice thông qua công cụ hỗ trợ riêng (liên hệ Quản trị viên nếu cần).</i></p>
      </section>
      <section class="hd-sec" id="10-bao-cao">
        <h2>Báo cáo</h2>
<h3>10.1. Báo cáo theo tháng</h3>
<p>Thống kê số việc, tỷ lệ hoàn thành, quá hạn theo từng phòng ban/nhân viên trong tháng được chọn.</p>
<h3>10.2. Hiệu suất nhân viên &amp; Bảng xếp hạng</h3>
<p>Mỗi nhân viên có **Điểm hiệu suất** (0–100) tính theo công thức:</p>
<ul>
<li><b>Điểm thời hạn</b> (tối đa 60đ): dựa trên tỷ lệ việc hoàn thành đúng hạn / trễ hạn trong số việc đã đến hạn xử lý.</li>
<li><b>Điểm chất lượng</b> (tối đa 40đ): dựa trên mức đánh giá (Xuất sắc/Tốt/Trung bình/Kém) của các việc đã duyệt hoàn thành.</li>
<li><b>Phạt trễ &amp; quá hạn</b>: trừ 2 điểm cho mỗi việc trễ hạn hoặc còn quá hạn.</li>
<li><b>Thưởng khối lượng</b>: +1 điểm cho mỗi việc vượt mốc 5 việc/tháng, tối đa +10.</li>
<li><b>Thưởng phối hợp</b>: cộng thêm nếu tham gia hỗ trợ (phối hợp) hoàn thành việc của người khác.</li>
</ul>
<p>Chỉ nhân viên có **từ 5 việc trở lên trong tháng** mới được tính điểm (đủ điều kiện đánh giá).</p>
<p><i>💡 Bấm biểu tượng ℹ️ cạnh điểm số của từng nhân viên để xem chi tiết &quot;Vì sao điểm này?&quot; — giải thích từng thành phần điểm.</i></p>
<h3>10.3. Xuất báo cáo</h3>
<p>Có thể xuất báo cáo ra **PDF** (để in) hoặc **CSV** (mở bằng Excel).</p>
      </section>
      <section class="hd-sec" id="11-nhan-vien">
        <h2>Nhân viên</h2>
<p>Danh sách nhân viên theo từng phòng ban, kèm số việc đang xử lý, số việc phối hợp đang tham gia.</p>
<ul>
<li>Thêm/sửa nhân viên: họ tên, phòng ban, chức vụ.</li>
<li>Cột <b>Phối hợp</b> hiển thị số việc nhân viên đang hỗ trợ người khác.</li>
</ul>
      </section>
      <section class="hd-sec" id="12-gop-y">
        <h2>Góp ý</h2>
<p>Nơi mọi người gửi phản hồi, đề xuất cải tiến phần mềm hoặc quy trình làm việc trực tiếp trong ứng dụng.</p>
      </section>
      <section class="hd-sec" id="13-nhat-ky">
        <h2>Nhật ký</h2>
<p>Chỉ hiển thị với Ban Giám đốc/Quản trị viên/TP.HCTH. Ghi lại toàn bộ lịch sử thao tác trên các nhiệm vụ: ai tạo, ai cập nhật, ai đánh giá, thời gian thực hiện.</p>
      </section>
      <section class="hd-sec" id="14-bao-mat">
        <h2>Bảo mật</h2>
<p>Chỉ hiển thị với Quản trị viên. Theo dõi lịch sử đăng nhập thành công/thất bại của toàn bộ tài khoản, phục vụ kiểm tra an toàn hệ thống.</p>
      </section>
      <section class="hd-sec" id="15-bang-phan-quyen-tong-hop">
        <h2>Bảng phân quyền tổng hợp</h2>
<table><tr><th>Chức năng</th><th>Nhân viên</th><th>Trưởng/Phó phòng</th><th>TP.HCTH/BGĐ/Admin</th></tr><tr><td>Xem việc của mình</td><td>✅</td><td>✅</td><td>✅</td></tr><tr><td>Xem việc cả phòng ban</td><td>❌</td><td>✅ (phòng mình)</td><td>✅ (toàn đơn vị)</td></tr><tr><td>Tạo/giao nhiệm vụ</td><td>❌</td><td>✅</td><td>✅</td></tr><tr><td>Yêu cầu hoàn thành việc</td><td>✅</td><td>✅</td><td>✅</td></tr><tr><td>Duyệt hoàn thành &amp; đánh giá</td><td>❌</td><td>✅ (phòng mình)</td><td>✅</td></tr><tr><td>Chuyển tiếp nhiệm vụ</td><td>❌</td><td>✅</td><td>✅</td></tr><tr><td>Xóa nhiệm vụ</td><td>❌</td><td>✅ (phòng mình)</td><td>✅</td></tr><tr><td>Quản lý tài khoản</td><td>❌</td><td>❌</td><td>✅ (Admin)</td></tr><tr><td>Xem Nhật ký / Bảo mật</td><td>❌</td><td>❌</td><td>✅</td></tr></table>
      </section>
      <section class="hd-sec" id="16-meo-su-dung-cau-hoi-thuong-gap">
        <h2>Mẹo sử dụng &amp; Câu hỏi thường gặp</h2>
<h3>16.1. Sử dụng trên điện thoại</h3>
<ul>
<li>Menu chính nằm cố định ở đáy màn hình, luôn hiển thị khi cuộn.</li>
<li>Bấm <b>Aa</b> trên thanh tiêu đề để chỉnh cỡ chữ phù hợp với mắt bạn.</li>
</ul>
<h3>16.2. Vì sao tôi không hoàn thành được nhiệm vụ ngay?</h3>
<p>Từ nay mọi nhiệm vụ hoàn thành đều cần được Trưởng/Phó phòng hoặc Ban Giám đốc duyệt và đánh giá chất lượng, để đảm bảo tính minh bạch và chính xác trong đánh giá hiệu suất.</p>
<h3>16.3. Vì sao điểm hiệu suất của tôi hiển thị trống hoặc thấp?</h3>
<ul>
<li>Cần có <b>từ 5 việc trở lên</b> trong tháng mới đủ điều kiện tính điểm.</li>
<li>Điểm chỉ tính trên các việc <b>đã đến hạn xử lý</b> (đã hoàn thành hoặc đã quá hạn) — việc còn đang chờ duyệt hoặc chưa tới hạn sẽ chưa được tính vào công thức tháng đó.</li>
</ul>
<h3>16.4. Cần hỗ trợ thêm?</h3>
<p>Liên hệ Quản trị viên hệ thống hoặc gửi phản hồi qua mục **Góp ý** trong phần mềm.</p>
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
