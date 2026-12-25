<?php
$pageTitle = 'Hướng dẫn sử dụng KT-SOFT Kế toán | KT-SOFT';
$pageDesc = 'Hướng dẫn sử dụng chi tiết KT-SOFT Kế toán: Phần mềm kế toán doanh nghiệp theo Thông tư 133: chứng từ, sổ sách, báo cáo tài chính.';
require_once __DIR__ . '/inc_header.php';
?>

<section class="hero" style="padding-bottom:28px;">
  <div class="container">
    <span class="eyebrow" style="background:var(--ketoan-bg);color:var(--ketoan);">📒 Hướng dẫn sử dụng · KT-SOFT Kế toán</span>
    <h1>Hướng dẫn sử dụng KT-SOFT Kế toán</h1>
    <p class="lead">Phần mềm kế toán doanh nghiệp theo Thông tư 133: chứng từ, sổ sách, báo cáo tài chính.</p>
    <div class="cta-row">
      <a href="san-pham-ke-toan.php" class="btn btn-ghost">Giới thiệu KT-SOFT Kế toán</a>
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
        <a href="#gioi-thieu-chung">Giới thiệu chung</a>
        <a href="#dang-nhap-tai-khoan">Đăng nhập &amp; Tài khoản</a>
        <a href="#dieu-huong-chinh">Điều hướng chính</a>
        <a href="#nhap-chung-tu">Nhập chứng từ</a>
        <a href="#so-sach-bao-cao">Sổ sách &amp; Báo cáo</a>
        <a href="#kho-hang-vat-tu">Kho hàng &amp; Vật tư</a>
        <a href="#san-xuat-cong-trinh-tai-san">Sản xuất, Công trình, Tài sản</a>
        <a href="#nhan-su-luong-hoa-don">Nhân sự, Lương &amp; Hóa đơn</a>
        <a href="#tai-hoa-don-tu-tong-cuc-thue">Tải hóa đơn từ Tổng cục Thuế</a>
        <a href="#ket-chuyen-khoa-so">Kết chuyển &amp; Khóa sổ</a>
        <a href="#menu-he-thong">Menu Hệ thống</a>
        <a href="#cau-hoi-thuong-gap">Câu hỏi thường gặp</a>
      </nav>
    </aside>
    <article class="hd-body" id="hdBody">
      <section class="hd-sec" id="gioi-thieu-chung">
        <h2>Giới thiệu chung</h2>
<p>Phiên bản: <b>1.2.21</b></p>
<p>KT-SOFT là phần mềm kế toán dành cho doanh nghiệp vừa và nhỏ, lập sổ sách và báo
cáo theo <b>Thông tư 133/2016/TT-BTC</b>.</p>
<p>Các nhóm chức năng chính:</p>
<ul>
<li><b>Nghiệp vụ hàng ngày</b>: nhập chứng từ, kế toán tiền mặt/ngân hàng, vật tư hàng
hóa, sản xuất - giá thành, công trình, tài sản/công cụ, nhân sự - tiền lương, hóa đơn
GTGT, đa tiền tệ.</li>
<li><b>Cuối kỳ</b>: kết chuyển doanh thu/chi phí xác định kết quả kinh doanh, khóa sổ
kỳ kế toán.</li>
<li><b>Sổ sách - Báo cáo</b>: sổ nhật ký chung, sổ cái, bảng cân đối tài khoản, báo cáo
tài chính (BCĐKT, KQKD), báo cáo công nợ/kho/tài sản/thuế...</li>
<li><b>Hệ thống</b>: quản lý người dùng, thông tin đơn vị, sao lưu/phục hồi, nhật ký
thao tác, kiểm tra dữ liệu.</li>
</ul>
<p>Dùng danh mục bên trái để xem hướng dẫn theo từng chủ đề.</p>
      </section>
      <section class="hd-sec" id="dang-nhap-tai-khoan">
        <h2>Đăng nhập &amp; Tài khoản</h2>
<h3>Đăng nhập</h3>
<p>Nhập <b>Tên đăng nhập</b> và <b>Mật khẩu</b>, bấm <b>Đăng nhập</b>. Sau khi đăng nhập
thành công, phần mềm sẽ báo hạn sử dụng còn lại (nếu tài khoản có hạn dùng hoặc là tài
khoản Demo).</p>
<h3>Quên mật khẩu?</h3>
<p>Nhập tên đăng nhập, mã xác nhận sẽ được gửi thẳng đến <b>email đã đăng ký</b> của tài
khoản đó. Nhập mã và mật khẩu mới để hoàn tất.</p>
<h3>Gia hạn tài khoản?</h3>
<p>Dùng khi tài khoản đã hết hạn/sắp hết hạn và cần gia hạn thêm. Nhập tên đăng nhập,
liên hệ nhận mã, thời hạn muốn gia hạn, và thông tin chuyển khoản kèm ảnh/PDF minh
chứng. Yêu cầu được gửi về hộp thư của chủ phần mềm để đối chiếu thanh toán, sau đó mã
xác nhận sẽ được gửi lại cho bạn để hoàn tất gia hạn.</p>
<h3>Đăng ký sử dụng?</h3>
<p>Dành cho khách hàng mới muốn đăng ký tài khoản trả phí ngay từ đầu. Điền đầy đủ
thông tin doanh nghiệp, tài khoản đăng nhập, thời hạn sử dụng và thông tin thanh toán
(kèm minh chứng chuyển khoản). Tài khoản sẽ ở trạng thái <i>chưa kích hoạt</i> cho đến
khi bạn nhập đúng mã xác nhận được gửi lại.</p>
<h3>Tạo tài khoản Demo riêng của bạn?</h3>
<p>Đăng ký tài khoản dùng thử <b>miễn phí 6 tháng</b>, kích hoạt ngay lập tức, không cần
chờ xác nhận thanh toán. Lưu ý: hạn 6 tháng <b>không tính từ ngày tạo tài khoản</b>, mà
tính từ ngày bạn nhập chứng từ đầu tiên trên phần mềm.</p>
<h3>Nâng cấp tài khoản Demo lên trả phí?</h3>
<p>Khi hết hạn dùng thử (hoặc muốn nâng cấp sớm), dùng chức năng này để chuyển tài
khoản Demo sang trả phí <b>mà vẫn giữ nguyên toàn bộ dữ liệu đã nhập</b> - vì là cùng 1
tài khoản, không cần tạo tài khoản mới hay di chuyển dữ liệu.</p>
<p><i>Có sẵn tài khoản Demo dùng chung (hiển thị ngay trên màn hình đăng nhập) để xem
thử phần mềm nhanh, nhưng khuyến khích tạo tài khoản Demo riêng nếu bạn muốn giữ lại dữ
liệu đã nhập.</i></p>
      </section>
      <section class="hd-sec" id="dieu-huong-chinh">
        <h2>Điều hướng chính</h2>
<p>Sau khi đăng nhập, màn hình <b>Tổng quan</b> hiển thị đầu tiên, tổng hợp các số liệu
chính (doanh thu, chi phí, công nợ, tồn kho...) để nắm nhanh tình hình.</p>
<p>Cột <b>NGHIỆP VỤ</b> bên trái liệt kê các phần hành chính: Kế toán tiền mặt/tiền gửi,
Vật tư hàng hóa, Nhập chứng từ, Đính kèm chứng từ gốc, Sản xuất - giá thành, Công trình,
Tài sản/công cụ/chi phí, Nhân sự - tiền lương, Hóa đơn GTGT, Kế toán tổng hợp, Quản lý
kho, Đa tiền tệ, Kết chuyển cuối kỳ, Khóa sổ.</p>
<p>Thanh menu ngang phía trên có các menu: <b>Danh mục</b> (các danh mục dùng chung),
<b>Báo cáo</b> (toàn bộ sổ sách/báo cáo), <b>Hệ thống</b> (quản trị, cấu hình). Vai trò
<b>Chỉ xem báo cáo (Viewer)</b> chỉ thấy menu Báo cáo và Hệ thống, không có quyền nhập
liệu.</p>
<p>Thanh công cụ phía trên cho phép chọn <b>Năm tài chính</b> đang làm việc - nhiều báo
cáo sẽ tự lọc theo năm đã chọn.</p>
      </section>
      <section class="hd-sec" id="nhap-chung-tu">
        <h2>Nhập chứng từ</h2>
<p>Thực hiện <b>một lần duy nhất</b> khi bắt đầu dùng phần mềm: menu ngang &gt;
<b>Nhập số dư đầu kỳ</b>, gồm số dư đầu kỳ tài khoản, tồn kho đầu kỳ, công nợ đầu kỳ.
Tab "Tồn kho đầu kỳ kế toán" tự lấy danh sách từ Danh mục hàng hóa - nếu bảng trống,
vào Danh mục hàng hóa thêm hàng trước.</p>
<h2>Nhập chứng từ (Phiếu thu/Phiếu chi/Phiếu kế toán)</h2>
<p><b>Phiếu thu, phiếu chi, báo có, báo nợ</b>: vào <b>Kế toán tiền mặt, tiền gửi</b>.
<b>Phiếu nhập kho, phiếu xuất kho</b> (có số lượng, tồn kho): vào <b>Kế toán vật tư, hàng hóa</b>
hoặc <b>Quản lý kho</b>; danh sách phiếu kho nằm ngay cạnh để xem hoặc xóa. Phần hành
<b>Nhập chứng từ</b> chỉ dành cho <b>Phiếu kế toán</b> định khoản tự do (nghiệp vụ khác).
Nhập ngày, số chứng từ, định khoản Nợ/Có, số tiền, diễn giải rồi lưu.</p>
<p>Chưa có khách hàng, nhà cung cấp, hàng hóa, kho hay hợp đồng trong danh mục? Bấm nút
<b>+ ... mới</b> ngay trên phiếu để thêm tại chỗ. Danh mục thêm ở nơi khác cũng tự hiện
trong các phiếu đang mở khi bạn chuyển màn hình.</p>
<p><b>Duyệt / Bỏ duyệt chứng từ</b>: chứng từ nhập tay được <b>ghi sổ ngay</b> khi lưu.
Quản trị viên có thể <b>Bỏ duyệt</b> một chứng từ đã ghi sổ để rút về kiểm tra; chứng từ đó
nằm ở mục <b>Chờ duyệt</b> cho tới khi được duyệt lại (ghi sổ lại) hoặc từ chối (xóa hẳn).</p>
<p>Có thể <b>đính kèm chứng từ gốc</b> (ảnh/PDF hóa đơn, biên lai) qua mục "Đính kèm
chứng từ gốc" để lưu trữ song song với số liệu.</p>
      </section>
      <section class="hd-sec" id="so-sach-bao-cao">
        <h2>Sổ sách &amp; Báo cáo</h2>
<p>Menu <b>Báo cáo</b> tổng hợp toàn bộ sổ sách và báo cáo:</p>
<ol>
<li>Sổ sách kế toán: Sổ nhật ký chung, Sổ cái, Bảng cân đối tài khoản, Sổ chi tiết
công nợ.</li>
<li>Báo cáo công nợ theo từng đối tượng.</li>
<li>Báo cáo vật tư hàng hóa: nhật ký mua/bán hàng.</li>
<li>Báo cáo công trình.</li>
<li>Báo cáo giá thành sản xuất.</li>
<li>Báo cáo tài sản, công cụ dụng cụ.</li>
<li>Báo cáo thuế.</li>
<li>Báo cáo tài chính: Bảng cân đối kế toán (BCĐKT), Kết quả kinh doanh (KQKD), Lưu
chuyển tiền tệ.</li>
<li>Báo cáo kho hàng: tồn kho, nhập-xuất-tồn.</li>
</ol>
<p>Mỗi báo cáo có nút <b>Xuất PDF</b> để in/lưu file, tự động điền tên đơn vị, MST, và
tên người ký (Giám đốc/Kế toán trưởng...) đã cấu hình ở "Thông tin đơn vị". Nếu chưa
cấu hình, phần đầu trang sẽ có cảnh báo nhắc điền thông tin.</p>
<p><b>Lưu ý quan trọng</b>: Bảng cân đối kế toán chỉ thực sự cân đối (Tổng Tài sản =
Tổng Nguồn vốn) <b>sau khi đã kết chuyển cuối kỳ</b> - nếu thấy chênh lệch, hãy kiểm
tra đã kết chuyển doanh thu/chi phí của kỳ đó chưa.</p>
      </section>
      <section class="hd-sec" id="kho-hang-vat-tu">
        <h2>Kho hàng &amp; Vật tư</h2>
<p>Quản lý danh mục hàng hóa, phiếu nhập/xuất kho, phiếu nhập nội bộ, phiếu xuất điều
chuyển giữa các kho, phiếu chi phí mua hàng (phân bổ vào giá vốn).</p>
<p>Danh mục kho và kệ hàng giúp theo dõi tồn kho chi tiết theo từng vị trí. Báo cáo kho
hàng cho biết tồn kho hiện tại, dưới mức tối thiểu/trên mức tối đa, tồn theo hạn dùng,
theo lô hàng.</p>
<p>Có thể so sánh <b>tồn kho sổ sách</b> với <b>tồn kho kiểm kê thực tế</b> để phát hiện
chênh lệch cần điều chỉnh.</p>
      </section>
      <section class="hd-sec" id="san-xuat-cong-trinh-tai-san">
        <h2>Sản xuất, Công trình, Tài sản</h2>
<p>Nhập định mức nguyên vật liệu, chi phí sản xuất, tính giá thành theo phương pháp hệ
số/tỷ lệ/định mức, xử lý sản phẩm dở dang cuối kỳ.</p>
<h2>Kế toán công trình</h2>
<p>Theo dõi chi phí, vật tư, so sánh dự toán - thực tế theo từng công trình/hạng mục.</p>
<h2>Tài sản, công cụ, chi phí</h2>
<p>Đăng ký, khấu hao tài sản cố định (TSCĐ) và phân bổ công cụ dụng cụ (CCDC); có thể
sửa thông tin đã đăng ký, ghi nhận thanh lý.</p>
      </section>
      <section class="hd-sec" id="nhan-su-luong-hoa-don">
        <h2>Nhân sự, Lương &amp; Hóa đơn</h2>
<p>Quản lý danh sách nhân viên, bảng lương theo kỳ, thẻ lương từng nhân viên.</p>
<h2>Kê khai hóa đơn GTGT</h2>
<p>Nhập hóa đơn đầu vào/đầu ra, lập bảng kê mua-bán hàng hóa dịch vụ, xử lý hóa đơn hủy/
hóa đơn bổ sung, hỗ trợ xuất XML để kê khai qua HTKK (ở mức hỗ trợ tốt nhất - cần đối
chiếu lại trước khi nộp chính thức).</p>
<h2>Đa tiền tệ</h2>
<p>Ghi nhận giao dịch bằng ngoại tệ, đánh giá lại chênh lệch tỷ giá cuối kỳ.</p>
      </section>
      <section class="hd-sec" id="tai-hoa-don-tu-tong-cuc-thue">
        <h2>Tải hóa đơn từ Tổng cục Thuế</h2>
<p>Trang Tổng cục Thuế chỉ cho tải từng hóa đơn một và chặn các công cụ tự tra cứu, nên
phần mềm làm theo cách <b>bạn tự tra cứu, phần mềm tự bấm tải hộ</b>:</p>
<ol>
<li>Vào <b>Kế toán vật tư, hàng hóa &gt; Phiếu nhập mua &gt; Nhập từ hóa đơn điện tử</b>
(hoặc nút tương ứng ở Hóa đơn bán hàng), bấm <b>Tải hóa đơn từ GDT</b>.</li>
<li>Bấm <b>Mở Chrome để đăng nhập</b>. Cửa sổ Chrome/Edge mở ra: nhập mã captcha rồi bấm
Đăng nhập (nếu đã tích "Ghi nhớ đăng nhập", tên/mật khẩu được điền sẵn). Đăng nhập xong
quay lại phần mềm bấm <b>Tôi đã đăng nhập xong</b>.</li>
<li>Trên chính cửa sổ Chrome đó, <b>tự chọn loại hóa đơn, khoảng ngày và bấm Tìm
kiếm</b> như bình thường. <u>Không đóng cửa sổ Chrome này</u> trong suốt quá trình.</li>
<li>Quay lại phần mềm, bấm <b>Lấy danh sách đã tra cứu</b> - danh sách hóa đơn hiện ra,
tích chọn những hóa đơn cần tải.</li>
<li>Bấm <b>Tải XML đã chọn</b>, chờ phần mềm tự bấm tải từng hóa đơn. Sau đó xem lại
danh sách (đã có/chưa có/lệch tiền) và bấm cập nhật vào sổ sách.</li>
</ol>
<p><b>Lưu ý:</b> cần máy có Google Chrome hoặc Microsoft Edge. Nếu cần tra cứu thêm đợt
khác, bấm <b>Bắt đầu đợt tra cứu mới</b> rồi lặp lại bước 3-5.</p>
<h2>Đối chiếu hóa đơn với Excel</h2>
<p>Ở trang tra cứu GDT bấm <b>Xuất Excel</b> để lấy file "Danh sách hóa đơn", rồi vào
<b>Đối chiếu hóa đơn điện tử</b> chọn file đó: phần mềm báo hóa đơn nào đã nhập, lệch tiền
hay chưa nhập. Nếu phiếu cũ bị sai ký hiệu/nhà cung cấp, dùng nút <b>Sửa phiếu nhập cũ
từ file XML</b> ngay tại màn hình đó.</p>
      </section>
      <section class="hd-sec" id="ket-chuyen-khoa-so">
        <h2>Kết chuyển &amp; Khóa sổ</h2>
<p>Màn hình có sẵn danh sách <b>Việc cần làm cuối kỳ</b> (✓ đã làm / ✗ chưa làm, kèm chỗ thực
hiện): khấu hao, phân bổ CCDC, lương, rà soát dữ liệu, khấu trừ GTGT, tạm tính TNDN, kết chuyển, khóa sổ.</p>
<p>Thực hiện <b>cuối mỗi kỳ</b> (tháng/quý/năm) sau khi đã hạch toán đầy đủ nghiệp vụ:
chọn khoảng thời gian, bấm <b>Xem trước bút toán kết chuyển</b> để phần mềm tự tính bút
toán kết chuyển doanh thu/chi phí về TK 911 và lãi/lỗ về TK 4212, sau đó bấm <b>Lập
chứng từ kết chuyển</b>. Chỉ thực hiện 1 lần cho mỗi kỳ.</p>
<h2>Khóa sổ</h2>
<p>Sau khi đã đối chiếu số liệu chính xác, khóa sổ đến một ngày nhất định để <b>ngăn
chỉnh sửa/thêm chứng từ</b> vào các ngày đã khóa - áp dụng cho toàn bộ nghiệp vụ (chứng
từ, kho, tài sản, lương, kết chuyển...). Muốn sửa dữ liệu trong kỳ đã khóa, cần mở khóa
trước (thận trọng vì sẽ ảnh hưởng đến số liệu đã báo cáo).</p>
      </section>
      <section class="hd-sec" id="menu-he-thong">
        <h2>Menu Hệ thống</h2>
<p><b>Đổi mật khẩu</b> / <b>Đăng xuất</b>: dùng khi cần đổi mật khẩu hoặc chuyển tài
khoản khác.</p>
<p><b>Tăng/Giảm/Mặc định cỡ chữ</b> (Ctrl+=, Ctrl+-, Ctrl+0): điều chỉnh cỡ chữ giao
diện cho dễ nhìn.</p>
<p><b>Thông tin đơn vị</b> (admin và người dùng thường): khai báo tên doanh nghiệp, địa
chỉ, mã số thuế, và người ký (Giám đốc/Tổng Giám đốc, Kế toán trưởng, Kế toán viên, Thủ
quỹ, Thủ kho) - các tên này sẽ tự điền vào khung ký tên khi xuất PDF. <i>Thông tin đơn
vị là RIÊNG theo từng tài khoản đăng nhập</i> - mỗi khách hàng dùng chung phần mềm sẽ
thấy đúng thông tin công ty của mình.</p>
<p>Các mục sau chỉ dành cho <b>Quản trị viên (admin)</b>:</p>
<ul>
<li><b>Quản lý người dùng</b>: tạo/khóa tài khoản, gia hạn thủ công, tạo tài khoản Demo
cho khách dùng thử. Email là bắt buộc khi tạo tài khoản (dùng để gửi mã quên mật khẩu).</li>
<li><b>Sao lưu - Phục hồi</b>: sao lưu dữ liệu định kỳ hoặc thủ công; khi phục hồi, phần
mềm sẽ <b>tự động sao lưu dữ liệu hiện tại trước</b> để phòng trường hợp phục hồi nhầm
file.</li>
<li><b>Cập nhật danh mục từ Excel</b>: nhập/cập nhật hàng loạt danh mục (hàng hóa, đối
tượng...) từ file Excel/CSV.</li>
<li><b>Nhật ký thao tác</b>: xem lịch sử ai đã thao tác gì, khi nào.</li>
<li><b>Kiểm tra dữ liệu</b>: rà soát các bất thường trong số liệu (mất cân đối, thiếu
định khoản...).</li>
<li><b>Truyền/nhận dữ liệu chi nhánh</b>: xuất/nhập dữ liệu để trao đổi giữa các chi
nhánh/đơn vị.</li>
</ul>
      </section>
      <section class="hd-sec" id="cau-hoi-thuong-gap">
        <h2>Câu hỏi thường gặp</h2>
<p><b>Bảng cân đối kế toán bị lệch (Tổng TS ≠ Tổng NV)?</b><br>
Kiểm tra đã <b>kết chuyển cuối kỳ</b> chưa - đây là bước bắt buộc để BCĐKT cân đối.</p>
<p><b>Không lưu được chứng từ, báo "kỳ đã khóa sổ"?</b><br>
Ngày chứng từ nằm trong kỳ đã khóa sổ. Vào menu Hệ thống hoặc phần hành Khóa sổ để kiểm
tra/điều chỉnh ngày khóa sổ (chỉ admin).</p>
<p><b>Tài khoản Demo đã dùng quá 6 tháng mà chưa hết hạn?</b><br>
Hạn 6 tháng chỉ bắt đầu tính từ ngày <i>nhập chứng từ đầu tiên</i>, không phải từ ngày
tạo tài khoản.</p>
<p><b>Không nhận được mã xác nhận qua email?</b><br>
Kiểm tra hộp thư rác (spam). Nếu vẫn không thấy, có thể phần mềm chưa cấu hình gửi email
thật - liên hệ hỗ trợ qua email bên dưới.</p>
<p><b>Tồn kho đầu kỳ trống, không có nút thêm?</b><br>
Bảng này tự lấy dữ liệu từ <b>Danh mục hàng hóa</b> - vào đó thêm hàng hóa trước, sau đó
quay lại nhập số lượng/đơn giá trực tiếp vào từng ô của bảng.</p>
<h3>Liên hệ hỗ trợ</h3>
<p>Email: hsktthue2023@gmail.com</p>
<p style="color:#888888; margin-top:24px;">© 2026 KT-SOFT</p>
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
