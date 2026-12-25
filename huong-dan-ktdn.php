<?php
$pageTitle = 'Hướng dẫn sử dụng Quản lý doanh nghiệp | KT-SOFT';
$pageDesc = 'Hướng dẫn sử dụng chi tiết Quản lý doanh nghiệp: Quản lý doanh nghiệp ghi sổ kép: bán hàng, mua hàng, kho, kế toán, thuế.';
require_once __DIR__ . '/inc_header.php';
?>

<section class="hero" style="padding-bottom:28px;">
  <div class="container">
    <span class="eyebrow" style="background:var(--ktdn-bg);color:var(--ktdn);">🏢 Hướng dẫn sử dụng · Quản lý doanh nghiệp</span>
    <h1>Hướng dẫn sử dụng Quản lý doanh nghiệp</h1>
    <p class="lead">Quản lý doanh nghiệp ghi sổ kép: bán hàng, mua hàng, kho, kế toán, thuế.</p>
    <div class="cta-row">
      <a href="san-pham-ktdn.php" class="btn btn-ghost">Giới thiệu Quản lý doanh nghiệp</a>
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
        <a href="#dn-bat-dau-lam-mot-lan">Doanh nghiệp ghi sổ kép: Bắt đầu (làm một lần)</a>
        <a href="#dn-cong-viec-hang-ngay">Doanh nghiệp ghi sổ kép: Công việc hằng ngày</a>
        <a href="#dn-cuoi-thang-quy-nam">Doanh nghiệp ghi sổ kép: Cuối tháng, quý, năm</a>
        <a href="#dn-an-toan-du-lieu">Doanh nghiệp ghi sổ kép: An toàn dữ liệu</a>
        <a href="#sn-bat-dau-lam-mot-lan">Doanh nghiệp siêu nhỏ: Bắt đầu (làm một lần)</a>
        <a href="#sn-cong-viec-hang-ngay">Doanh nghiệp siêu nhỏ: Công việc hằng ngày</a>
        <a href="#sn-cuoi-thang-cuoi-quy-cuoi-nam">Doanh nghiệp siêu nhỏ: Cuối tháng, cuối quý, cuối năm</a>
        <a href="#hkd-bat-dau">Hộ kinh doanh: Bắt đầu (làm một lần)</a>
        <a href="#hkd-che-do-thue">Hộ kinh doanh: Chọn chế độ thuế theo doanh thu năm</a>
        <a href="#hkd-hang-ngay">Hộ kinh doanh: Công việc hằng ngày (Bán hàng, Mua hàng &amp; kho, Kế toán)</a>
        <a href="#hkd-cuoi-ky">Hộ kinh doanh: Cuối tháng, quý, năm</a>
        <a href="#hkd-thue">Hộ kinh doanh: Thuế và kê khai</a>
        <a href="#hkd-vai-tro">Hộ kinh doanh: Phân quyền</a>
        <a href="#hkd-tai-khoan">Hộ kinh doanh: Tài khoản và quên mật khẩu</a>
        <a href="#hkd-hoi-dap">Hộ kinh doanh: Câu hỏi thường gặp</a>
      </nav>
    </aside>
    <article class="hd-body" id="hdBody">
      <section class="hd-sec" id="dn-bat-dau-lam-mot-lan">
        <h2>Doanh nghiệp ghi sổ kép: Bắt đầu (làm một lần)</h2>
<ol>
    <li><b>Thiết lập</b>: tên đơn vị, mã số thuế, chế độ kế toán, ngày bắt đầu dùng sổ, phương pháp tính giá xuất kho.</li>
    <li><b>Số dư đầu kỳ</b> (Kế toán): nhập số dư các tài khoản (tiền, công nợ, hàng tồn, tài sản, vốn). Bảng cân đối thử phải cân (Nợ = Có).</li>
    <li>Khai báo <b>danh mục</b>: khách hàng, nhà cung cấp, hàng hóa, kho, quỹ tiền và ngân hàng, nhân viên, bộ phận, chi nhánh.</li>
    <li>Phân quyền cho kế toán, thủ kho, nhân viên ở mục <b>Người dùng</b>.</li>
</ol>
      </section>
      <section class="hd-sec" id="dn-cong-viec-hang-ngay">
        <h2>Doanh nghiệp ghi sổ kép: Công việc hằng ngày</h2>
<table>
    <tr><th>Việc</th><th>Làm ở đâu</th></tr>
    <tr><td>Bán hàng, hóa đơn bán ra, trả hàng, điều chỉnh</td><td><b>Bán hàng</b>, <b>Sổ hóa đơn</b>, <b>Hóa đơn điều chỉnh</b></td></tr>
    <tr><td>Mua hàng, nhập kho, chi phí, công nợ phải trả</td><td><b>Mua hàng &amp; kho</b></td></tr>
    <tr><td>Thu chi tiền mặt, tiền gửi, điều chuyển giữa chi nhánh</td><td><b>Sổ quỹ</b>, <b>Điều chuyển chi nhánh</b></td></tr>
    <tr><td>Nhập hóa đơn từ PDF, Excel, sao kê ngân hàng</td><td><b>Nhập dữ liệu</b></td></tr>
    <tr><td>Tài sản cố định, chi phí trả trước, lương</td><td><b>Tài sản cố định</b>, <b>Chi phí trả trước</b>, <b>Lương nhân viên</b></td></tr>
</table>
<p>Mỗi chứng từ tự lên <b>sổ Nhật ký chung</b> bằng bút toán kép; xem lại ở <b>Kế toán → Sổ &amp; báo cáo</b>.</p>
      </section>
      <section class="hd-sec" id="dn-cuoi-thang-quy-nam">
        <h2>Doanh nghiệp ghi sổ kép: Cuối tháng, quý, năm</h2>
<ol>
    <li><b>Kiểm tra dữ liệu</b> và <b>đối chiếu ngân hàng</b> trước khi chốt kỳ.</li>
    <li><b>Giá thành sản xuất</b> (nếu có sản xuất): trong tháng lập phiếu sản xuất (nguyên vật liệu, số thành phẩm); cuối tháng chốt lương, trích khấu hao rồi vào <b>Sản xuất → Tính giá thành tháng</b>. Chọn loại vật tư ở <b>Hàng hóa, vật liệu</b> (nguyên liệu TK 152, thành phẩm TK 155); tồn đầu kỳ ghi tay phải vào đúng tài khoản đó. Chọn phương pháp trực tiếp (có phân bước), hệ số hoặc tỷ lệ; ghi mã đơn trên phiếu để xem giá thành theo đơn đặt hàng; khai hao hụt ở định mức để xem chênh lệch ở <b>Báo cáo giá thành</b>.</li>
    <li><b>Kết chuyển và khóa sổ</b> cuối tháng; khóa kỳ để không ai sửa số đã chốt.</li>
    <li><b>Sổ &amp; báo cáo</b>: Nhật ký chung, Sổ cái, bảng cân đối số phát sinh, báo cáo tài chính , báo cáo lãi lỗ theo bộ phận.</li>
    <li><b>Thuế</b>: <b>Lịch thuế</b> nhắc hạn nộp tờ khai GTGT, TNDN, thuế thu nhập cá nhân khấu trừ từ lương; tờ khai điền sẵn ở <b>Thư viện biểu mẫu</b>.</li>
    <li><b>Hồ sơ cho cơ quan thuế</b>: xuất bộ sổ kế toán (Nhật ký chung, cân đối số phát sinh) và chứng từ khi được yêu cầu.</li>
</ol>
      </section>
      <section class="hd-sec" id="dn-an-toan-du-lieu">
        <h2>Doanh nghiệp ghi sổ kép: An toàn dữ liệu</h2>
<ul>
    <li><b>Sao lưu</b>: tải file Excel toàn bộ dữ liệu và gói tệp đính kèm định kỳ.</li>
    <li><b>Nhật ký thay đổi</b>: xem ai sửa, xóa gì, lúc nào.</li>
    <li>Quên mật khẩu: dùng liên kết <i>Quên mật khẩu</i> ở màn hình đăng nhập.</li>
</ul>
      </section>
      <section class="hd-sec" id="sn-bat-dau-lam-mot-lan">
        <h2>Doanh nghiệp siêu nhỏ: Bắt đầu (làm một lần)</h2>
<ol>
    <li><b>Thiết lập</b>: tên doanh nghiệp, mã số thuế, địa chỉ, ngày bắt đầu ghi sổ.</li>
    <li><b>Ngành nghề & thuế</b>: khai tỷ lệ thuế GTGT và tỷ lệ thuế thu nhập doanh nghiệp trên doanh thu của từng ngành.</li>
    <li>Khai báo khách hàng, nhà cung cấp, hàng hóa, quỹ tiền và tài khoản ngân hàng, nhân viên.</li>
</ol>
      </section>
      <section class="hd-sec" id="sn-cong-viec-hang-ngay">
        <h2>Doanh nghiệp siêu nhỏ: Công việc hằng ngày</h2>
<table>
    <tr><th>Việc</th><th>Làm ở đâu</th></tr>
    <tr><td>Bán hàng và lập hóa đơn</td><td><b>Bán nhanh</b>, <b>Phiếu bán hàng</b>, <b>Sổ hóa đơn</b></td></tr>
    <tr><td>Mua hàng, chi phí</td><td><b>Phiếu mua hàng</b>, <b>Chi phí</b></td></tr>
    <tr><td>Thu chi tiền, công nợ</td><td><b>Sổ quỹ</b>, <b>Công nợ</b></td></tr>
    <tr><td>Lương, bảo hiểm</td><td><b>Tính và trả lương</b></td></tr>
</table>
      </section>
      <section class="hd-sec" id="sn-cuoi-thang-cuoi-quy-cuoi-nam">
        <h2>Doanh nghiệp siêu nhỏ: Cuối tháng, cuối quý, cuối năm</h2>
<ul>
    <li>Đối chiếu quỹ, ngân hàng, hóa đơn; chạy <b>Kiểm tra số liệu</b> rồi <b>khóa sổ</b>.</li>
    <li>Xem <b>Tổng hợp thuế</b> (số tạm tính) và <b>Lịch thuế</b> để nộp đúng hạn.</li>
    
    <li><b>Sao lưu dữ liệu</b> định kỳ.</li>
</ul>

<div class="note">Phần mềm <b>chưa có đúng mẫu sổ và báo cáo -DNSN</b> của Thông tư 58/2026 và chưa tính thuế GTGT theo phương pháp khấu trừ cho doanh nghiệp siêu nhỏ. Số thuế là tạm tính: hãy đối chiếu với kế toán trước khi nộp.</div>
      </section>
      <section class="hd-sec" id="hkd-bat-dau">
        <h2>Hộ kinh doanh: Bắt đầu (làm một lần)</h2>
<ol>
    <li><b>Đăng ký</b> hộ kinh doanh bằng email của chủ đơn vị, rồi bấm liên kết trong thư <i>Xác minh email</i> (không thấy thư thì xem mục thư rác hoặc bấm <i>Gửi lại thư xác minh</i> ở đầu trang).</li>
    <li>Vào <b>Thiết lập → Thiết lập hộ → Thông tin &amp; người dùng</b> và <b>Thiết lập thuế &amp; ngành nghề</b>: nhập tên, mã số thuế, địa chỉ, ngày bắt đầu ghi sổ và chọn chế độ thuế (xem mục 2).</li>
    <li><b>Thiết lập → Thiết lập hộ → Ngành nghề &amp; thuế</b>: mỗi hộ có sẵn bốn nhóm với tỷ lệ GTGT, TNCN tham khảo. Kiểm tra lại cho đúng hoạt động của bạn (bán hàng 1%/0,5%, dịch vụ 5%/2%, sản xuất, ăn uống 3%/1,5%, cho thuê 5%/5%...). Mỗi phiếu bán nên gán một ngành.</li>
    <li><b>Thiết lập → Thiết lập hộ → Quỹ tiền &amp; ngân hàng</b>: nhập số dư đầu kỳ của tiền mặt và từng tài khoản ngân hàng. Số dư này là điểm xuất phát để sổ quỹ khớp thực tế.</li>
    <li><b>Danh mục → Hàng hóa, vật liệu</b> và <b>Khách hàng, NCC</b>: thêm hàng có theo dõi tồn kho, giá mua, giá bán; thêm đối tác nếu có bán chịu hoặc mua chịu. Có thể nhập hàng loạt ở <b>Nhập từ Excel</b>.</li>
    <li>Nhập <b>tồn kho đầu kỳ</b> bằng một phiếu mua ngày bắt đầu ghi sổ (hoặc <b>Mua hàng &amp; kho → Kho hàng → Kiểm kê kho</b>), nếu đang kinh doanh sẵn.</li>
</ol>
      </section>
      <section class="hd-sec" id="hkd-che-do-thue">
        <h2>Hộ kinh doanh: Chọn chế độ thuế theo doanh thu năm</h2>
<table>
    <tr><th>Doanh thu cả năm</th><th>Nghĩa vụ</th><th>Sổ ghi</th></tr>
    <tr><td>Đến <b>1 tỷ đồng</b></td><td>Không chịu GTGT, không nộp TNCN. Vẫn nộp <b>thông báo doanh thu năm</b>.</td><td>S1a</td></tr>
    <tr><td>Trên 1 tỷ đến 3 tỷ</td><td>GTGT theo % doanh thu. TNCN chọn một trong hai: (1) <b>(doanh thu − 1 tỷ) × tỷ lệ ngành</b>, hoặc (2) (doanh thu − chi phí) × 15%. Cách đã chọn giữ ổn định hai năm.</td><td>S2a hoặc S2b–S2e</td></tr>
    <tr><td>Trên 3 tỷ đến 50 tỷ</td><td>GTGT theo %; TNCN trên thu nhập (doanh thu − chi phí) × 17%; dùng hóa đơn điện tử, kê khai theo quý.</td><td>S2b–S2e</td></tr>
    <tr><td>Trên 50 tỷ</td><td>Như trên, thuế suất TNCN 20%, kê khai theo tháng.</td><td>S2b–S2e</td></tr>
</table>
<p>Vượt 1 tỷ thì nghĩa vụ kê khai bắt đầu từ <b>quý phát sinh</b> vượt (doanh thu lũy kế), không phải cả năm. Hộ vừa bán hàng vừa cho thuê bất động sản được trừ 1 tỷ riêng cho từng nhóm. Đổi chế độ ở <b>Quản trị hộ → Thiết lập thuế &amp; ngành nghề</b>; mục <b>Tổng quan</b> và <b>Kiểm tra số liệu</b> sẽ cảnh báo khi doanh thu tiến gần hoặc vượt các mốc.</p>
      </section>
      <section class="hd-sec" id="hkd-hang-ngay">
        <h2>Hộ kinh doanh: Công việc hằng ngày (Bán hàng, Mua hàng &amp; kho, Kế toán)</h2>
<table>
    <tr><th>Việc</th><th>Làm ở đâu</th><th>Lưu ý</th></tr>
    <tr><td>Bán hàng tại quầy</td><td><b>Bán hàng nhanh</b></td><td>Tìm hàng, thêm vào giỏ, chọn tiền mặt, chuyển khoản hoặc ghi nợ rồi lưu. Phiếu tự trừ tồn kho và ghi sổ quỹ.</td></tr>
    <tr><td>Bán hàng đầy đủ</td><td><b>Bán hàng (doanh thu)</b></td><td>Chọn ngành nghề, khách hàng (bắt buộc khi ghi nợ), hạn thanh toán. Bán qua sàn (Shopee, TikTok...) thì điền tên sàn và số thuế sàn đã khấu trừ.</td></tr>
    <tr><td>Mua hàng</td><td><b>Mua hàng, nhập kho</b></td><td>Nhập kho theo lô, hạn dùng. Mua chịu phải chọn nhà cung cấp. Chưa có nhà cung cấp hoặc hàng hóa? Bấm <b>＋ Thêm nhà cung cấp mới</b> hoặc <b>＋ Hàng hóa mới</b> ngay trong phiếu (hàng hóa chỉ chủ đơn vị và kế toán thêm được). Nhà cung cấp bắt buộc có mã số thuế và địa chỉ; khách hàng là doanh nghiệp, tổ chức cũng vậy (đánh dấu <i>Khách là doanh nghiệp</i>), khách lẻ thì không cần.</td></tr>
    <tr><td>Chi phí</td><td><b>Chi phí</b></td><td>Chọn đúng nhóm (nguyên liệu, lương, dịch vụ mua ngoài, lãi vay...). Khoản không được trừ khi tính thuế (phạt, chi cá nhân, lương chủ đơn vị) đánh dấu <i>không được trừ</i> và ghi lý do.</td></tr>
    <tr><td>Thu, chi tiền khác</td><td><b>Thu chi tiền</b></td><td>Góp vốn, rút vốn, gửi hoặc rút tiền ngân hàng, vay mượn. Mỗi khoản nên chọn loại để báo cáo phân loại đúng.</td></tr>
    <tr><td>Khách trả nợ, trả nợ nhà cung cấp</td><td><b>Phải thu khách hàng</b>, <b>Phải trả nhà cung cấp</b></td><td>Ghi khoản thu hoặc chi vào đúng đối tác; hệ thống nhắc nợ quá hạn.</td></tr>
    <tr><td>Hàng bị trả lại, giảm giá</td><td><b>Trả hàng, giảm giá</b></td><td>Tạo phiếu điều chỉnh, không sửa phiếu cũ. Doanh thu, thuế và công nợ tự giảm.</td></tr>
    <tr><td>Phiếu nhập sai</td><td>Mở phiếu → <b>Hủy phiếu</b></td><td>Bắt buộc nhập lý do. Phiếu hủy được giữ ở <b>Phiếu đã hủy</b>, số phiếu không cấp lại. Nhân viên tự hủy được phiếu bán mình lập trong ngày (khi chưa đóng ca, chưa có hóa đơn, giao hàng, bảo hành).</td></tr>
    <tr><td>Hóa đơn điện tử</td><td><b>Sổ hóa đơn</b>, <b>Nhập từ PDF</b></td><td>Hộ trên 1 tỷ bắt buộc dùng hóa đơn điện tử; <b>Kiểm tra số liệu</b> cho biết phiếu bán nào chưa có hóa đơn.</td></tr>
    <tr><td>Lương nhân viên</td><td><b>Lương nhân viên</b></td><td>Tạo bảng lương tháng, chốt, rồi ghi chi lương và nộp bảo hiểm. .</td></tr>
    <tr><td>Khách trả trước một phần</td><td>Phiếu bán/mua → ô <b>Đã thanh toán</b></td><td>Nhập số tiền đã thu hoặc đã trả ngay khi lập phiếu; phần còn lại tự thành công nợ. Hủy phiếu thì khoản thanh toán đó cũng hủy theo.</td></tr>
    <tr><td>Trả hàng theo phiếu gốc</td><td><b>Trả hàng, giảm giá</b> → chọn phiếu gốc</td><td>Chọn phiếu đã bán hoặc đã mua, hệ thống điền sẵn dòng hàng; cảnh báo nếu trả quá số lượng đã bán.</td></tr>
    <tr><td>Lặp lại phiếu cũ, nhập liên tiếp</td><td>Nút <b>Sao chép</b> trên phiếu, nút <b>Lưu và thêm mới</b></td><td>Sao chép tạo phiếu mới có sẵn nội dung của phiếu cũ để sửa ngày, số lượng; <i>Lưu và thêm mới</i> mở ngay phiếu trống cùng loại.</td></tr>
    <tr><td>Chi phí lặp lại hằng tháng</td><td><b>Chi phí định kỳ</b> (thanh tab trong Chi phí, hoặc bước trong Việc cuối tháng)</td><td>Khai báo tiền thuê, điện, internet... một lần; mỗi tháng hệ thống gợi ý tạo chi phí để bạn xác nhận.</td></tr>
</table>
<p><b>Mẹo:</b> chứng từ có số tiền từ 5 triệu đồng trả bằng tiền mặt sẽ bị cảnh báo vì có thể không được tính vào chi phí khi tính TNCN trên thu nhập; hãy chuyển khoản và chọn đúng hình thức thanh toán.</p>

<p><b>🔎 Hỏi nhanh (Ctrl+K):</b> bấm nút <i>Hỏi nhanh</i> trên thanh trên cùng hoặc phím Ctrl+K rồi gõ câu hỏi thông thường, ví dụ <i>doanh thu tháng này</i>, <i>chi phí điện tháng trước</i>, <i>lãi lỗ quý này</i>, <i>ai đang nợ tôi</i>, <i>Nguyễn Văn Bình nợ bao nhiêu</i>, <i>tồn kho gạo</i>, <i>tiền mặt hiện có</i>, <i>thuế quý 3</i>, <i>hạn nộp thuế sắp tới</i>. Gõ tên khách, tên hàng, số phiếu hoặc tên chức năng để tra cứu. Câu trả lời tính từ số liệu của chính hộ, không gửi dữ liệu ra ngoài. Khi chọn khách, ô chọn hàng ở phiếu bán hiện <b>giá lần bán trước cho đúng khách đó</b> và tự điền giá ấy.</p>
<p><b>Cảnh báo khi lưu phiếu:</b> ngày phiếu lệch bất thường (tương lai hoặc quá 60 ngày), chi phí nhập trùng, khoản chi lớn gấp nhiều lần mức thường của nhóm, quỹ tiền bị âm sau phiếu chi, giá bán hoặc giá mua lệch. Chỉ là nhắc nhẹ, không chặn lưu. Khách hàng hoặc nhà cung cấp trùng mã số thuế hoặc trùng tên sẽ bị báo để dùng lại hồ sơ đã có.</p>

<p><b>Menu gọn theo cụm:</b> các trang cùng công việc được gom thành một mục, ví dụ <i>Kê khai thuế</i>, <i>Kho hàng</i>, <i>Ngân hàng &amp; quỹ</i>, <i>Thiết lập hộ</i>, <i>Bán hàng</i> (tab Bán hàng nhanh, Phiếu bán, Trả hàng...) và <i>Chi và thu tiền</i> (tab Chi phí, Thu chi tiền, Chi phí định kỳ). Bấm vào mục rồi chọn tab ngay phía trên nội dung; không chức năng nào bị mất (xem đầy đủ ở <i>Bản đồ chức năng</i>). Chế độ thuế chỉ đổi ở một nơi: <i>Thiết lập chế độ thuế</i>.</p>

<p><b>Menu chia 7 nhóm:</b> <i>Thiết lập</i> (khai báo một lần), <i>Bán hàng</i>, <i>Mua hàng &amp; kho</i>, <i>Kế toán</i>, <i>Thuế</i>, <i>Nhân sự &amp; lương</i> và <i>Hệ thống</i>. Trang <b>Sơ đồ chức năng</b> sắp xếp lại theo từng quy trình có bước: Bắt đầu sử dụng, Nhập hàng, Xuất bán, Quán cà phê, Chi phí và tiền, Cuối tháng, Thuế theo quý, Nhân sự và tiền lương. Làm lần lượt bước 1, bước 2... và bấm vào ô để mở chức năng.</p>
<p><b>Nhân sự và lương:</b> nhập thông tin cá nhân nhân viên (căn cước, mã số thuế, tài khoản ngân hàng) ở <i>Nhân viên</i> hoặc nhập hàng loạt từ Excel (Nhập dữ liệu → Từ Excel → Nhân viên). Trang <i>Tổng quan nhân sự</i> nhắc hợp đồng sắp hết hạn, giấy tờ hết hạn, sinh nhật và thông tin còn thiếu. Bảng lương có nút <i>Xuất Excel</i> và <i>File chuyển lương</i> để chuyển lương hàng loạt qua ngân hàng; cuối năm vào <i>Lương → Thuế thu nhập cá nhân</i> để lấy số liệu quyết toán và in chứng từ khấu trừ cho từng người.</p>

<p><b>Cài ứng dụng:</b> vào <b>Thiết lập → Cài ứng dụng</b> để cài Quản lý doanh nghiệp lên máy tính Windows, điện thoại Android hoặc iPhone như một ứng dụng thường (có nút cài nhanh và hướng dẫn từng bước).</p>
      </section>
      <section class="hd-sec" id="hkd-cuoi-ky">
        <h2>Hộ kinh doanh: Cuối tháng, quý, năm</h2>
<ol>
    <li><b>Kế toán → Đóng sổ cuối tháng</b>: một lần bấm ghi khấu hao tài sản cố định, phân bổ chi phí trả trước, phân bổ doanh thu nhận trước.</li>
    <li><b>Kế toán → Đối chiếu ngân hàng</b>: so số dư sổ với sao kê, nên làm ít nhất mỗi tháng.</li>
    <li><b>Kiểm kê quỹ</b> (Kế toán → Ngân hàng &amp; quỹ) và <b>Kiểm kê kho</b> (Mua hàng &amp; kho → Kho hàng): ghi chênh lệch thực tế.</li>
    <li><b>Kế toán → Kiểm tra số liệu</b>: xem các cảnh báo (quỹ âm, tồn kho âm, doanh thu chưa gán ngành, phiếu thiếu hóa đơn...) và sửa trước khi lấy số kê khai.</li>
    <li><b>Thiết lập → Thiết lập hộ → Khóa sổ</b>: sau khi chốt kỳ, khóa đến ngày chốt để không ai sửa chứng từ cũ.</li>
    <li><b>Hệ thống → Sao lưu dữ liệu</b>: tải bản sao lưu định kỳ; tài liệu kế toán cần lưu tối thiểu 5 năm.</li>
</ol>
      </section>
      <section class="hd-sec" id="hkd-thue">
        <h2>Hộ kinh doanh: Thuế và kê khai</h2>
<ul>
    <li><b>Dự báo ngưỡng doanh thu</b>: cho biết <b>khi nào doanh thu năm sẽ chạm 1 tỷ, 3 tỷ, 50 tỷ</b>, mỗi ngày nên bán tối đa bao nhiêu để không vượt, thuế phải nộp thêm nếu vượt, so sánh hai cách tính TNCN (hộ 1–3 tỷ) và dự báo tiền 30 ngày. Có ô <i>Thử kịch bản</i> (bán giảm, tăng 10–100%) để xem hệ quả. Chỉ là ước tính theo nhịp bán 90 ngày gần nhất; <b>mọi doanh thu vẫn phải ghi sổ đầy đủ, đúng kỳ</b>.</li>
    <li><b>Sẵn sàng kê khai</b>: danh sách kiểm tra trước khi lập tờ khai quý (lỗi số liệu, doanh thu chưa gán ngành, đóng sổ, hóa đơn, khóa sổ...) kèm <b>điểm sổ sách</b> 0–100.</li>
    <li><b>🤖 Trợ lý</b> trên trang <i>Tổng quan</i>: gom các gợi ý quan trọng nhất (sắp chạm ngưỡng, chi phí tăng bất thường, tiền sắp cạn, việc cần làm đầu tháng, sắp đến hạn kê khai). Bấm ✕ để ẩn một gợi ý 7 ngày. Các gợi ý chính cũng được gửi kèm email báo cáo cuối ngày.</li>
    <li>Khi lưu phiếu bán, phiếu mua, phần mềm <b>cảnh báo nhẹ</b> nếu đơn giá lệch nhiều so với các lần trước, số lượng lớn bất thường, bán thấp hơn giá mua hoặc phiếu có vẻ nhập trùng. Khi nhập chi phí, phần mềm <b>gợi ý nhóm chi phí</b> theo mô tả và lịch sử của hộ.</li>
    <li><b>Tổng hợp thuế theo quý</b>: số GTGT, TNCN theo từng quý và cả năm, đã trừ thuế do sàn thương mại điện tử nộp thay.</li>
    <li><b>Lịch nghĩa vụ thuế</b>: các hạn kê khai, nộp; đánh dấu khi đã nộp để hết cảnh báo quá hạn.</li>
    <li><b>Sổ &amp; báo cáo</b> theo mẫu: S1a (hộ đến 1 tỷ), S2a (theo % doanh thu), S2b–S2e (theo thu nhập: doanh thu, vật tư hàng hóa, chi phí, thuế, tiền); tải Excel hoặc in.</li>
    <li><b>Thông báo doanh thu năm</b> (có nút <i>Mẫu 01/TKN-CNKD điền sẵn</i>) và <b>Số liệu kê khai thuế</b>: số liệu để nhập vào ứng dụng kê khai của cơ quan thuế. Đây là bản điền sẵn để đối chiếu, <b>không phải bản nộp</b>.</li>
    <li><b>Đối chiếu thông báo thuế</b>: ghi số thuế thực nộp để so với số phần mềm tính.</li>
    <li><b>Hồ sơ cho cơ quan thuế</b>: xuất sổ, bảng kê, chứng từ thành một tệp nén khi bị kiểm tra.</li>
</ul>
      </section>
      <section class="hd-sec" id="hkd-vai-tro">
        <h2>Hộ kinh doanh: Phân quyền</h2>
<table>
    <tr><th>Vai trò</th><th>Được làm</th></tr>
    <tr><td><b>Chủ đơn vị</b></td><td>Toàn quyền: thiết lập, người dùng, khóa sổ, sao lưu, đăng ký sử dụng, đặt lại mật khẩu cho người khác.</td></tr>
    <tr><td><b>Kế toán</b></td><td>Nhập liệu, sổ sách, thuế, báo cáo, công nợ, đóng sổ; không quản trị người dùng.</td></tr>
    <tr><td><b>Nhân viên</b></td><td>Bán hàng, mua hàng, chi phí cơ bản. Chỉ sửa được phiếu do mình lập trong vài ngày gần nhất; hủy được phiếu bán mình lập trong ngày; không sửa sổ quỹ, không xem tổng doanh thu, chi phí và báo cáo thuế.</td></tr>
</table>
<p>Chủ đơn vị thêm người dùng ở <b>Thiết lập → Thiết lập hộ → Thông tin &amp; người dùng</b>. Số người dùng tối đa phụ thuộc gói đăng ký.</p>
      </section>
      <section class="hd-sec" id="hkd-tai-khoan">
        <h2>Hộ kinh doanh: Tài khoản và quên mật khẩu</h2>
<ul>
    <li><b>Đổi mật khẩu</b>: nút <i>Đổi mật khẩu</i> ở thanh trên cùng. Các thiết bị khác sẽ bị đăng xuất.</li>
    <li><b>Quên mật khẩu</b>: ở trang đăng nhập bấm <i>Quên mật khẩu</i>, nhập email đã đăng ký. Hệ thống gửi một thư chứa <b>liên kết</b> (hiệu lực 60 phút) và <b>mã 6 số</b> (hiệu lực 15 phút, nhập sai quá 5 lần thì hủy). Bấm liên kết, hoặc vào <i>Nhập mã tại đây</i> để nhập mã 6 số cùng mật khẩu mới.</li>
    <li>Không nhận được thư: xem mục thư rác; nếu vẫn không có, nhờ chủ đơn vị hoặc người vận hành đặt lại mật khẩu.</li>
    <li><b>Hết hạn đăng ký</b>: phần mềm chuyển sang chế độ chỉ xem và sao lưu; vào <b>Hệ thống → Đăng ký sử dụng</b> để gửi yêu cầu gia hạn.</li>
</ul>

<p><b>Gặp lỗi hoặc cần góp ý?</b> Bấm <b>💬 Góp ý</b> trên thanh trên cùng, chọn loại (báo lỗi, góp ý, câu hỏi), mô tả và đính kèm ảnh chụp màn hình nếu có. Chúng tôi nhận qua email và trả lời về địa chỉ bạn để lại.</p>
      </section>
      <section class="hd-sec" id="hkd-hoi-dap">
        <h2>Hộ kinh doanh: Câu hỏi thường gặp</h2>
<dl>
    <dt><b>Sao doanh thu của tôi hiện cảnh báo "chưa gán ngành nghề"?</b></dt>
    <dd>Phiếu bán chưa chọn ngành nên không tính được thuế đúng tỷ lệ. Mở phiếu và chọn ngành.</dd>
    <dt><b>Sao không bán được vì "không đủ tồn kho"?</b></dt>
    <dd>Hàng đang theo dõi tồn kho nhưng chưa nhập đủ. Nhập phiếu mua hoặc kiểm kê trước; nhờ chủ đơn vị hoặc kế toán xử lý nếu bạn là nhân viên.</dd>
    <dt><b>Muốn sửa phiếu của tháng đã chốt?</b></dt>
    <dd>Sổ đã khóa thì không sửa được. Chủ đơn vị hoặc kế toán mở khóa sổ ở <b>Khóa sổ</b> (Thiết lập hộ), sửa rồi khóa lại, hoặc lập phiếu điều chỉnh ở kỳ hiện tại.</dd>
    <dt><b>Thư xác minh, quên mật khẩu không tới?</b></dt>
    <dd>Kiểm tra thư rác. Nếu hệ thống chưa cấu hình gửi thư, người vận hành cần bật SMTP trong <i>Quản trị → Email</i>.</dd>
    <dt><b>Số thuế trong phần mềm khác số cơ quan thuế?</b></dt>
    <dd>Dùng <b>Đối chiếu thông báo thuế</b> và <b>Kiểm tra số liệu</b> để tìm chênh lệch (thường do phiếu chưa gán ngành, doanh thu ghi sai kỳ, thuế sàn khấu trừ). Phần mềm là công cụ hỗ trợ; số kê khai cuối cùng do chủ đơn vị chịu trách nhiệm.</dd>
</dl>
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
