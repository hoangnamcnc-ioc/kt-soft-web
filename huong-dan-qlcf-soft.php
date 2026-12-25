<?php
$pageTitle = 'Hướng dẫn sử dụng QLCF-SOFT | KT-SOFT';
$pageDesc = 'Hướng dẫn sử dụng chi tiết QLCF-SOFT: Quản lý quán cà phê, trà sữa: sơ đồ bàn, pha chế, thu ngân, sổ sách hộ kinh doanh.';
require_once __DIR__ . '/inc_header.php';
?>

<section class="hero" style="padding-bottom:28px;">
  <div class="container">
    <span class="eyebrow" style="background:var(--qlcf-bg);color:var(--qlcf);">☕ Hướng dẫn sử dụng · QLCF-SOFT</span>
    <h1>Hướng dẫn sử dụng QLCF-SOFT</h1>
    <p class="lead">Quản lý quán cà phê, trà sữa: sơ đồ bàn, pha chế, thu ngân, sổ sách hộ kinh doanh.</p>
    <div class="cta-row">
      <a href="san-pham-qlcf-soft.php" class="btn btn-ghost">Giới thiệu QLCF-SOFT</a>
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
        <a href="#start">Bắt đầu nhanh</a>
        <a href="#owner">Chủ quán / Quản lý</a>
        <a href="#seller">Thu ngân / Nhân viên phục vụ</a>
        <a href="#barista">Pha chế</a>
        <a href="#accountant">Dành cho kế toán</a>
        <a href="#trouble">Xử lý sự cố thường gặp</a>
      </nav>
    </aside>
    <article class="hd-body" id="hdBody">
      <section class="hd-sec" id="start">
        <h2>Bắt đầu nhanh</h2>
<p class="hd-who">Dành cho: <b>Mọi người</b></p>
<h3>Đăng nhập và màn hình chính</h3>
<ol><li>Mở phần mềm bằng biểu tượng QLCF-SOFT trên Desktop. Trình duyệt tự mở trang đăng nhập (máy khác trong quán: gõ địa chỉ do chủ quán đưa, vd http://192.168.1.10:3000).</li><li>Đăng nhập bằng email và mật khẩu chủ quán cấp. Sau khi vào, màn hình đầu tiên là Sơ đồ chức năng: bấm vào ô để mở chức năng. Bạn chỉ thấy những ô mình được phép dùng.</li><li>Menu bên trái có đủ các mục; trên điện thoại / tablet, menu là dải nút cuộn ngang ở đầu trang.</li></ol>
<p class="hd-note">💡 Nhập sai mật khẩu 5 lần liên tiếp tài khoản bị khoá tạm 10 phút. Quên mật khẩu: nhờ chủ quán đặt lại.</p>
<h3>Đổi mật khẩu của mình</h3>
<ol><li>Bấm vào tên của bạn ở góc trên bên phải (Tài khoản của tôi).</li><li>Nhập mật khẩu hiện tại, mật khẩu mới (tối thiểu 6 ký tự) hai lần, bấm Đổi mật khẩu.</li></ol>
      </section>
      <section class="hd-sec" id="owner">
        <h2>Chủ quán / Quản lý</h2>
<p class="hd-who">Dành cho: <b>Chủ quán, Quản lý</b></p>
<h3>Thiết lập lần đầu (làm một lần)</h3>
<ol><li>Quản lý bàn: kiểm tra 6 bàn mẫu, đổi tên hoặc thêm bàn (+ Thêm bàn). Có nhiều khu (sân vườn, phòng lạnh): vào Khu vực &amp; giá theo ca để tạo khu và phụ phí, rồi gán bàn vào khu bằng nút Đổi tên.</li><li>Thực đơn: sửa 3 món mẫu, thêm món, nhóm tuỳ chọn (size, đường, đá, topping) và chọn trạm làm (Quầy pha chế / Bếp / Bán thẳng).</li><li>Kho &amp; công thức: sửa giá vốn các nguyên liệu mẫu, thêm nguyên liệu của quán, rồi khai công thức từng món để phần mềm tự trừ kho khi bán.</li><li>Nhập tồn kho ban đầu: Nhập hàng &amp; kiểm kê → tạo phiếu nhập (hoặc nhập từ Excel, có file mẫu), hoặc Kiểm kê để khai số đang có.</li><li>Nhân viên &amp; phân quyền (chỉ chủ quán): tạo tài khoản cho từng người, chọn vai trò và chi nhánh; bấm Quyền chi tiết để cấp thêm hoặc rút bớt quyền, đặt trần giảm giá.</li><li>Thanh toán (VietQR): nhập tài khoản ngân hàng để phiếu tạm tính và hóa đơn có mã QR chuyển khoản đúng số tiền.</li></ol>
<h3>Giá, khuyến mãi, voucher</h3>
<ol><li>Khu vực &amp; giá theo ca: phụ phí khu vực (cố định và/hoặc %), quy tắc giá theo giờ vàng, theo ngày trong tuần, theo món hoặc nhóm món (giá cố định, tăng giảm % hoặc tiền).</li><li>Voucher &amp; khuyến mãi: tạo mã giảm % (có trần giảm) hoặc giảm tiền, đơn tối thiểu, ngày hiệu lực, số lượt dùng; tick Dùng cho mọi chi nhánh nếu muốn. Thu ngân nhập mã ở bước thanh toán.</li></ol>
<h3>Vận hành chuẩn: bàn giao ca, việc đầu/cuối ca, lịch làm việc</h3>
<ol><li>Bàn giao ca: khi đóng ca ở POS, ghi chú việc dở / nguyên liệu sắp hết / sự cố cho ca sau. Ca sau mở POS sẽ thấy khung xanh &quot;Bàn giao từ ca trước&quot;.</li><li>Việc đầu ca / cuối ca (menu Vận hành): nhân viên tick từng việc rồi bấm Hoàn tất. Chủ quán / quản lý bấm Sửa danh sách để đổi việc, và xem lịch sử 14 ngày (ai làm, thiếu việc nào).</li><li>Lịch làm việc &amp; đổi ca: chủ quán / quản lý xếp ca theo tuần (có nút sao chép từ tuần trước). Nhân viên bấm Xin đổi ca ở ca của mình (phải trước giờ bắt đầu ít nhất 24 giờ), chọn người nhận; quản lý duyệt ở cùng trang.</li><li>Thưởng / phạt: Chấm công &amp; lương → Bảng lương theo kỳ → mục Thưởng / phạt trong kỳ. Thực nhận = lương giờ làm + thưởng − phạt.</li></ol>
<h3>Nguyên liệu tăng giá và báo thiếu người giờ cao điểm</h3>
<ol><li>Khi giá nhập một nguyên liệu tăng, Tổng quan nêu rõ món nào dùng nguyên liệu đó đã mỏng lãi và nên bán giá bao nhiêu để đạt biên khoảng 60%. Món còn lãi tốt thì chỉ cần theo dõi.</li><li>Tổng quan báo Giờ cao điểm hôm nay / ngày mai có thể thiếu người khi lịch làm việc chưa đủ ca cho lượng đơn thường có (tính 8 đơn mỗi giờ cho mỗi người). Cần xếp lịch làm việc theo tuần thì phần mềm mới tính được; chưa xếp lịch thì phần mềm chỉ nhắc xếp lịch.</li><li>Đóng ca: kết quả hiện trong khung riêng, có Gợi ý nguyên nhân khi két lệch (xem mục bên dưới).</li></ol>
<h3>Hỗ trợ lúc đang bán: số ly còn lại, bán kèm, két lệch</h3>
<ol><li>Thẻ món ở POS hiện Còn ~N ly hoặc HẾT NGUYÊN LIỆU khi nguyên liệu trong công thức sắp hết theo sổ kho. Đây chỉ là cảnh báo, bạn vẫn bán được; nếu hết thật thì đánh dấu món Hết.</li><li>Khi giỏ đã có món, phần mềm gợi ý Khách thường gọi kèm (tính từ các đơn 4 tuần gần nhất). Bấm vào món gợi ý rồi bấm Thêm ly vào đơn.</li><li>Khi đóng ca mà két lệch, hộp thoại kết quả có Gợi ý nguyên nhân: số lệch trùng đúng một đơn, một khoản thu hoặc chi trong ca. Hãy kiểm tra các đơn / khoản đó trước khi kết luận thiếu hay thừa tiền.</li></ol>
<h3>Chăm sóc khách quen và nhắc sao lưu</h3>
<ol><li>Tổng quan → khách sắp sinh nhật hoặc lâu không ghé: bấm Chép lời nhắn rồi dán vào Zalo / tin nhắn (hoặc bấm Mở Zalo). Phần mềm chỉ soạn sẵn, bạn tự bấm gửi.</li><li>Với khách sắp sinh nhật, bấm Voucher + lời nhắn: phần mềm tạo mã giảm giá dùng 1 lần (giảm 15%, tối đa 30.000đ, hạn 14 ngày) và chép sẵn lời chúc kèm mã. Khách đọc mã cho thu ngân, nhập ở ô Voucher khi thanh toán.</li><li>Trợ lý thiết lập nhắc chọn nơi sao lưu ngoài máy (USB hoặc thư mục đồng bộ Google Drive / OneDrive) và cảnh báo khi bản sao lưu quá vài ngày chưa mới. Vào Hệ thống &amp; sao lưu để chọn.</li></ol>
<h3>WiFi cho khách và trợ lý hỗ trợ</h3>
<ol><li>Khách quét mã QR thực đơn phải dùng cùng WiFi với máy của quán. Vào Bàn → Mã QR thực đơn → nhập WiFi dành cho khách: phần mềm tạo thêm mã Nối WiFi, in kèm trên thẻ bàn. Khách quét ① để tự nối WiFi, rồi quét ② để xem thực đơn. Nên dùng WiFi riêng cho khách.</li><li>Tổng quan có thẻ Trợ lý thiết lập: chỉ ra chỗ còn thiếu (món chưa có công thức, nguyên liệu chưa có giá vốn, chưa kiểm kê, quên đóng ca...) kèm liên kết để sửa. Làm đủ thì các báo cáo và gợi ý chính xác hơn.</li><li>Khi đóng ca ở POS, bấm Soạn nháp bàn giao tự động: phần mềm điền sẵn việc ca sau cần biết (sắp hết hàng, cận date, bàn chưa thanh toán...). Bạn xem lại và sửa trước khi đóng ca.</li><li>Trang Phân tích thông minh có cột Giá gợi ý cho món biên lãi còn mỏng (đạt biên khoảng 60%).</li></ol>
<h3>Gợi ý và phân tích thông minh</h3>
<ol><li>Tổng quan có thẻ Gợi ý thông minh hôm nay: so với mọi tuần cùng thứ bạn đang bán nhanh hay chậm, nguyên liệu nào sắp hết thật sự, giá nhập nào tăng, món nào nên đẩy.</li><li>Báo cáo → Phân tích thông minh xem đầy đủ: dự báo hôm nay và ngày mai, giờ cao điểm, doanh thu theo thứ, hiệu quả từng món (ngôi sao, bán chạy lãi thấp, lãi cao bán chậm...), món hay mua cùng nhau.</li><li>Chủ quán nhiều chi nhánh: trang Phân tích có bảng So sánh các chi nhánh (doanh thu, TB/đơn, tỷ lệ huỷ đơn và giảm giá), chi nhánh bất thường được gắn cờ.</li><li>Nhập hàng: gợi ý đặt hàng giờ tính cả tốc độ dùng thật — nguyên liệu dùng nhanh sẽ được nhắc sớm (⚡) kèm số ngày còn đủ dùng, số lượng gợi ý đủ dùng khoảng 4 ngày.</li><li>Gợi ý chỉ hiện khi có đủ dữ liệu (khoảng vài chục đơn trở lên). Muốn giá vốn và biên lãi đúng thì khai báo công thức cho từng món.</li></ol>
<h3>Kho: sơ chế và kiểm tra hàng khi nhận</h3>
<ol><li>Nguyên liệu phải sơ chế (cam, trái cây, thịt...): Kho → Nguyên liệu → bấm Tỷ lệ thành phẩm, nhập phần dùng được sau sơ chế (vd mua 1000 g cam vắt được 600 g → 60). Công thức món vẫn ghi lượng đưa vào ly; kho tự trừ đúng lượng nguyên đã mua và giá vốn món tính đúng.</li><li>Khi nhận hàng, kiểm tra từng dòng: hàng ẩm mốc, cận date, sai quy cách thì tick Không đạt và ghi lý do. Dòng đó coi như trả lại nhà cung cấp: không nhập kho, không tính tiền.</li><li>Mua hàng bằng tiền két mà quên nhập phiếu: phần mềm nhắc ở trang Nhập hàng và Tổng quan (khoản chi &quot;Mua nguyên liệu&quot; chưa có phiếu cùng số tiền, hoặc nguyên liệu đang tồn âm). Hãy nhập phiếu ngay khi nhận hàng để kho và giá vốn luôn đúng.</li><li>Nhập hàng → tab Nhà cung cấp cho biết nhà cung cấp nào hay bị trả hàng (tỷ lệ trả lại 90 ngày) để làm việc lại hoặc đổi nơi mua.</li></ol>
<h3>Khách quen: ghi nhớ sở thích</h3>
<ol><li>Khách hàng → mở khách → Sửa: ghi Dị ứng / kiêng (vd không sữa, không đậu phộng), Sở thích (vd ít đường, nhiều đá) và Sinh nhật (chỉ ngày + tháng).</li><li>Khi bán, nhập SĐT khách ở POS: hiện khung vàng với thẻ đỏ dị ứng, sở thích, món hay gọi (tự tính từ lịch sử mua). Bấm Gọi lại như lần trước để thêm đúng các ly lần trước vào giỏ.</li><li>Dị ứng của khách được in trên tem pha chế (bán tại quầy) để người pha chế không nhầm.</li><li>Chủ quán / quản lý xem ở Tổng quan: khách sắp sinh nhật và khách quen lâu không ghé (≥ 30 ngày) để nhắn tin chăm sóc.</li></ol>
<h3>Nhập hàng, nhà cung cấp, kiểm kê</h3>
<ol><li>Gợi ý đặt hàng: ở Nhập hàng &amp; kiểm kê, khung vàng liệt kê nguyên liệu chạm mức tối thiểu kèm số lượng gợi ý; bấm Thêm vào phiếu nhập hoặc Sao chép danh sách gửi nhà cung cấp. Khi nhập có thể ghi Hạn sử dụng từng dòng — phần mềm nhắc lô sắp hết hạn (dùng lô cũ trước).</li><li>Đối soát kho: Báo cáo → Đối soát kho so tiêu hao lý thuyết với kết quả kiểm kê để thấy hao hụt từng nguyên liệu (vàng ≥ 3%, đỏ ≥ 8%). Nhớ kiểm kê cuối ngày hoặc cuối tuần.</li><li>Nhập hàng &amp; kiểm kê → Nhập hàng: chọn nhà cung cấp, thêm dòng nguyên liệu (số lượng, giá nhập). Lưu phiếu sẽ cộng kho và cập nhật giá vốn bình quân.</li><li>Mua theo đơn vị khác với đơn vị kho (vd kho tính g, mua theo kg/bao): vào Kho &amp; công thức → Nguyên liệu → Đơn vị quy đổi, khai báo dạng kg = 1000. Khi nhập hàng chọn đơn vị đó, kho tự quy đổi ra đơn vị gốc.</li><li>Có thể nhập các dòng từ Excel (.xlsx): bấm Tải file mẫu, điền, rồi chọn file; dòng lỗi được liệt kê để sửa.</li><li>Trả tiền mặt cho nhà cung cấp: tick Trả bằng tiền két để tự ghi khoản chi vào sổ quỹ (cần đang mở ca).</li><li>Kiểm kê kho: nhập số đếm thực tế, hệ thống điều chỉnh tồn và lưu chênh lệch kèm giá trị.</li></ol>
<h3>Báo cáo và theo dõi</h3>
<ol><li>Báo cáo: doanh thu, giá vốn, lợi nhuận gộp, doanh số theo bàn / khu vực / nhân viên, chốt ca; có nút Xuất Excel.</li><li>Nhật ký thao tác: ai huỷ đơn, giảm giá, xoá món lúc nào. Sổ quỹ: thu chi trong ca và theo ngày.</li><li>Tổng quan (/overview): doanh thu hôm nay, đơn huỷ, nguyên liệu sắp hết.</li></ol>
<h3>Nhiều chi nhánh (chủ quán)</h3>
<ol><li>Mục Chi nhánh: thêm chi nhánh với dữ liệu mẫu, sao chép thực đơn từ chi nhánh khác hoặc để trống.</li><li>Gán nhân viên vào chi nhánh ở Nhân viên &amp; phân quyền. Chủ quán tự thấy mọi chi nhánh; đổi chi nhánh bằng ô chọn ở đầu mỗi trang.</li></ol>
<h3>Máy tính bảng, điện thoại trong quán</h3>
<ol><li>Thiết bị khác mở địa chỉ phần mềm trong cùng mạng Wi-Fi. Lần đầu mỗi thiết bị phải được duyệt: vào Thiết bị truy cập (LAN) trên máy chính và bấm duyệt.</li><li>Lần đầu Windows có thể hỏi cho phép mạng — chọn Mạng riêng (Private).</li></ol>
<h3>Sao lưu, khôi phục, giấy phép (chủ quán)</h3>
<ol><li>Cập nhật phiên bản: khi có bản mới, đầu trang hiện thanh xanh &quot;Có phiên bản mới&quot; — bấm Tải về, chạy file cài đặt để cài đè (dữ liệu được giữ nguyên). Cũng bấm được &quot;Kiểm tra bản mới&quot; ở Hệ thống &amp; sao lưu. Ở đó có ô tick &quot;Gửi tín hiệu ẩn danh&quot; (chỉ mã ngẫu nhiên + số phiên bản, không có dữ liệu quán) — bỏ tick để tắt.</li><li>Hệ thống &amp; sao lưu: phần mềm tự sao lưu mỗi ngày trên máy. Hãy đặt thêm Thư mục sao lưu ngoài (USB hoặc thư mục đồng bộ Google Drive / OneDrive) để dữ liệu còn khi ổ cứng hỏng. Có thể Tải về từng bản và Sao lưu ngay.</li><li>Khôi phục: chọn bản sao lưu → Khôi phục → Khởi động lại. Dữ liệu hiện tại được tự sao lưu trước. Có thể khôi phục từ file đã cất ở USB.</li><li>Giấy phép: phần mềm dùng thử 30 ngày kể từ lúc cài. Gửi Mã cài đặt (trang Giấy phép) cho người bán để nhận khoá, dán vào ô Khoá giấy phép rồi Kích hoạt. Trước khi hết hạn 30 ngày sẽ có thanh nhắc.</li><li>Nhật ký hoạt động: khi có lỗi, tải file nhật ký ngày đó gửi người hỗ trợ.</li></ol>
<p class="hd-note">💡 Nên bật Tự chạy ngầm khi cài đặt để phần mềm tự mở khi bật máy và tự khởi động lại nếu gặp lỗi. Máy chủ của quán nên bật tự đăng nhập Windows.</p>
<h3>Khoá tài khoản, đặt lại mật khẩu</h3>
<ol><li>Nhân viên &amp; phân quyền → dòng của người đó: Đặt lại mật khẩu (đưa mật khẩu mới cho họ), Khoá tài khoản khi nghỉ việc (bị đăng xuất ngay, không đăng nhập lại được), Mở khoá khi cần.</li></ol>
      </section>
      <section class="hd-sec" id="seller">
        <h2>Thu ngân / Nhân viên phục vụ</h2>
<p class="hd-who">Dành cho: <b>Thu ngân, Nhân viên</b></p>
<h3>Khách gọi món qua mã QR</h3>
<ol><li>Quản lý / chủ quán: Quản lý bàn → Mã QR cho khách → chọn chế độ (chỉ xem thực đơn, hoặc cho khách gửi yêu cầu gọi món) → In tất cả mã QR rồi dán ở từng bàn. Khách phải dùng cùng WiFi với máy chạy phần mềm.</li><li>Muốn thực đơn khách có ảnh: Thực đơn → chọn món → Chọn ảnh (tự thu nhỏ, không cần chỉnh trước).</li><li>Khách quét mã, xem thực đơn và (nếu bật) chọn món rồi bấm Gửi. Trên thanh đầu trang hiện chuông 🔔 và ở Quản lý bàn hiện khung &quot;Khách gọi món qua mã QR&quot;.</li><li>Khách cũng có 2 nút &quot;Gọi nhân viên&quot; và &quot;Xin thanh toán&quot;: nhân viên thấy ở cùng khung, đến bàn rồi bấm Đã xử lý. Món nào hết nguyên liệu: Thực đơn → bấm Tạm hết ở món đó (khách thấy Hết hàng).</li><li>Nhân viên đọc yêu cầu rồi bấm Xác nhận: món vào đơn của bàn (mở bàn nếu bàn đang trống), trừ kho, hiện ở màn hình pha chế. Cần đang mở ca. Bấm Từ chối nếu không nhận được.</li></ol>
<p class="hd-note">💡 Yêu cầu chưa xử lý quá 2 giờ tự hết hạn. Mỗi bàn tối đa 3 yêu cầu chờ.</p>
<h3>Đầu ca và cuối ca</h3>
<ol><li>Bán hàng (POS) → Mở ca trước khi bán hoặc thu tiền. Không mở ca thì không thanh toán được.</li><li>Cuối ca: bấm Đóng ca, đếm tiền mặt trong két và nhập vào. Phần mềm so với tiền mặt hệ thống (bán hàng + thu − chi) và báo dư / thiếu.</li><li>Chi tiền mặt trong ca (mua đá, điện nước...) hoặc thu thêm: Sổ quỹ → chọn Thu / Chi, danh mục, số tiền → Ghi sổ.</li></ol>
<h3>Bán tại quầy (khách mang đi)</h3>
<ol><li>Bán hàng (POS): chọn món, chọn size / đường / đá / topping, ghi chú nếu có, bấm thêm vào giỏ.</li><li>Chọn khách (tuỳ chọn, gõ số điện thoại), nhập voucher hoặc giảm giá nếu được phép.</li><li>Bấm Thanh toán tiền mặt / chuyển khoản / Ghi nợ (cần chọn khách) / Chia nhiều hình thức. Hóa đơn tự mở hộp thoại in; vẫn in lại được bằng nút In hóa đơn. In tem dán ly bằng nút In tem.</li><li>Mất mạng: phần mềm vẫn bán được và lưu đơn, tự gửi lên khi có mạng lại (xem thanh trạng thái ở đầu trang).</li></ol>
<h3>Phục vụ tại bàn</h3>
<ol><li>Quản lý bàn: bàn xanh là trống, vàng là có khách, xanh dương là đã đặt trước, viền đỏ là khách đặt sắp / đã đến giờ. Bấm vào bàn để gọi món.</li><li>Gọi món → bấm Mở bàn (lần đầu) hoặc Gửi bếp thêm. Tem in theo từng lượt gọi. Gọi thêm bất cứ lúc nào khi khách còn ngồi.</li><li>Giảm giá một món: bấm Giảm cạnh món. Xoá món gọi nhầm: bấm Xoá (món đã pha xong chỉ quản lý xoá được).</li><li>Chuyển / gộp bàn: nút Chuyển / gộp bàn. Tách bill: tick các món khách muốn trả riêng rồi thanh toán.</li><li>Đưa khách xem tiền: bấm In phiếu tạm tính (có QR chuyển khoản). Khi khách trả: chọn hình thức thanh toán; hóa đơn tự mở hộp thoại in.</li><li>Khách bỏ đi hoặc mở nhầm bàn: nếu chưa món nào pha xong, bấm Huỷ đơn của bàn này. Đã có món pha xong thì nhờ quản lý.</li></ol>
<h3>Đặt bàn</h3>
<ol><li>Quản lý bàn → Đặt bàn: chọn bàn, tên khách, số điện thoại, số khách, giờ hẹn. Bàn được giữ tới 2 giờ sau giờ hẹn rồi tự nhả.</li><li>Khi khách đến, mở bàn bình thường — lượt đặt tự chuyển sang Đã nhận bàn. Khách không đến: bấm Không đến hoặc Huỷ.</li></ol>
<h3>Khách hàng và công nợ</h3>
<ol><li>Danh sách khách hàng: thêm khách, xem lịch sử, công nợ, điểm tích luỹ.</li><li>Khách trả nợ: vào trang khách → Thu nợ. Chọn Tiền mặt (vào két của ca đang mở của bạn, cần đang mở ca) hoặc Chuyển khoản.</li></ol>
      </section>
      <section class="hd-sec" id="barista">
        <h2>Pha chế</h2>
<p class="hd-who">Dành cho: <b>Pha chế (nhân viên phục vụ chỉ xem)</b></p>
<h3>Màn hình pha chế</h3>
<ol><li>Mở Màn hình pha chế: mỗi thẻ là một bàn / đơn, liệt kê các món cần làm kèm tuỳ chọn và ghi chú (chữ đỏ).</li><li>Làm xong ly nào bấm Đã xong cho ly đó; bấm nhầm thì bấm Hoàn tác. Thẻ chuyển màu theo thời gian chờ (đỏ khi chờ quá 5 phút).</li><li>Ba tab: Chưa pha, Đã pha hôm nay, Tất cả. Chọn Quầy pha chế hoặc Bếp để chỉ xem món của trạm mình. Bật Âm báo để nghe tiếng khi có món mới.</li><li>Tem dán ly: chọn In tem cho trạm của máy này (Quầy pha chế hoặc Bếp) để máy in chỉ in tem món của trạm đó.</li></ol>
<p class="hd-note">💡 Chỉ tài khoản Pha chế (hoặc người được chủ quán cấp quyền) mới bấm được Đã xong; nhân viên phục vụ chỉ xem.</p>
      </section>
      <section class="hd-sec" id="accountant">
        <h2>Dành cho kế toán</h2>
<p class="hd-who">Dành cho: <b>Kế toán</b></p>
<h3>Số liệu bán hàng và đối soát</h3>
<ol><li>Báo cáo → Báo cáo doanh thu: chọn khoảng ngày, xem doanh thu, giá vốn, lợi nhuận gộp, phân theo hình thức thanh toán, bàn, khu vực, nhân viên; bấm Xuất Excel để lấy số liệu.</li><li>Sổ quỹ: xem mọi khoản thu / chi tiền mặt theo ngày của cả chi nhánh (kế toán chỉ xem, không ghi vào ca của người khác).</li><li>Nhật ký thao tác: ai huỷ đơn, giảm giá, xoá món, đóng ca hộ — dùng để đối chiếu khi số liệu lệch.</li></ol>
<h3>Nhập hàng và công nợ nhà cung cấp</h3>
<ol><li>Nhập hàng &amp; kiểm kê → Nhà cung cấp: xem số còn nợ từng nhà cung cấp, ghi nhận trả tiền.</li><li>Phiếu nhập: có thể nhập từ Excel; chọn đơn vị quy đổi (kg, thùng...) nếu nguyên liệu đã khai báo.</li></ol>
<h3>Chấm công và lương</h3>
<ol><li>Nhân sự → Chấm công &amp; lương: xem bảng công theo ca, tính lương tạm tính theo kỳ.</li></ol>
<p class="hd-note">💡 Chủ quán có thể cấp thêm hoặc rút bớt quyền của kế toán ở Nhân viên &amp; phân quyền.</p>
      </section>
      <section class="hd-sec" id="trouble">
        <h2>Xử lý sự cố thường gặp</h2>
<p class="hd-who">Dành cho: <b>Mọi người</b></p>
<h3>Không vào được / trang trắng</h3>
<ol><li>Kiểm tra máy chủ của quán còn bật và phần mềm còn chạy (cửa sổ đen thu nhỏ hoặc chạy ngầm). Máy chủ vừa khởi động lại: chờ khoảng 30 giây.</li><li>Tablet không vào được: dùng đúng địa chỉ IP của máy chủ, cùng mạng Wi-Fi, và thiết bị đã được duyệt.</li><li>Vẫn không được: chủ quán vào Hệ thống &amp; sao lưu → Khởi động lại; hoặc tắt phần mềm bằng Dừng QLCF-SOFT trong menu Start rồi mở lại.</li></ol>
<h3>Máy in không in / in sai khổ</h3>
<ol><li>Hóa đơn khổ 80mm, tem 50×30mm. Trong hộp thoại in, chọn đúng máy in, bỏ Headers and footers, đặt lề (Margins) = None.</li><li>Muốn in thẳng không hỏi: tạo lối tắt Chrome / Edge với tham số --kiosk-printing.</li><li>Không muốn tự mở hộp thoại in sau thanh toán: bỏ tick Tự in hóa đơn.</li></ol>
<h3>Không thanh toán được</h3>
<ol><li>&quot;Chưa mở ca&quot;: vào Bán hàng (POS) và Mở ca.</li><li>&quot;Giảm giá vượt trần&quot;: nhờ quản lý, hoặc giảm ít hơn mức được phép.</li><li>Voucher báo lỗi: kiểm tra mã, ngày hiệu lực, đơn tối thiểu, số lượt còn lại.</li></ol>
<h3>Mất dữ liệu / hỏng máy</h3>
<ol><li>Chủ quán vào Hệ thống &amp; sao lưu, chọn bản sao lưu gần nhất, Khôi phục. Cài phần mềm trên máy mới rồi khôi phục từ file sao lưu đã cất ở USB.</li><li>Giấy phép gắn với Mã cài đặt của máy: đổi máy thì liên hệ người bán để cấp lại.</li></ol>
<h3>Cần hỗ trợ</h3>
<ol><li>Tải file nhật ký của ngày xảy ra lỗi (Hệ thống &amp; sao lưu → Nhật ký) và chụp màn hình lỗi, gửi cho người hỗ trợ kèm Mã cài đặt.</li></ol>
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
