<?php
$pageTitle = 'KT-SOFT — Phần mềm quản lý cho cửa hàng và doanh nghiệp nhỏ';
$pageDesc = 'Bộ phần mềm quản lý bán hàng đa chi nhánh (QLBH-CLOUD), bán hàng tạp hóa (QLBH-SOFT), quản lý công việc (QLCV) và kế toán (KT-SOFT) — do đội ngũ KT-SOFT phát triển.';
require_once __DIR__ . '/inc_header.php';
?>

<section class="hero">
  <div class="container">
    <span class="eyebrow">🚀 Bộ phần mềm KT-SOFT</span>
    <h1>Phần mềm quản lý <span class="hl">đúng việc thật</span>, cho cửa hàng và doanh nghiệp nhỏ Việt Nam</h1>
    <p class="lead">
      Từ bán hàng tại quầy, quản lý đa chi nhánh, giao việc nội bộ đến sổ sách kế toán —
      KT-SOFT xây từng phần mềm bám sát nghiệp vụ thực tế, không rườm rà, dùng được ngay.
    </p>
    <div class="cta-row">
      <a href="https://app.kt-soft.vn/dang-ky.php" class="btn" target="_blank" rel="noopener">Dùng thử QLBH-CLOUD miễn phí 12 tháng</a>
      <a href="#san-pham" class="btn btn-ghost">Xem tất cả sản phẩm</a>
    </div>
    <div class="pill-tabs">
      <a href="san-pham-qlbh2.php" class="pill-tab" style="--pill-accent:#93c5fd;"><span class="ico">🛒</span>QLBH-CLOUD</a>
      <a href="san-pham-qlbh-soft.php" class="pill-tab" style="--pill-accent:#6ee7b7;"><span class="ico">💻</span>QLBH-SOFT</a>
      <a href="san-pham-qlcf-soft.php" class="pill-tab" style="--pill-accent:#fdba74;"><span class="ico">☕</span>QLCF-SOFT</a>
      <a href="san-pham-qlnh-soft.php" class="pill-tab" style="--pill-accent:#fda4af;"><span class="ico">🍽️</span>QLNH-SOFT</a>
      <a href="san-pham-qlcv.php" class="pill-tab" style="--pill-accent:#d8b4fe;"><span class="ico">📋</span>QLCV</a>
      <a href="san-pham-ke-toan.php" class="pill-tab" style="--pill-accent:#fcd34d;"><span class="ico">🧾</span>Kế toán</a>
      <a href="san-pham-hkd.php" class="pill-tab" style="--pill-accent:#5eead4;"><span class="ico">📒</span>Kế toán HKD</a>
      <a href="san-pham-ktdn.php" class="pill-tab" style="--pill-accent:#93c5fd;"><span class="ico">🏢</span>Doanh nghiệp</a>
    </div>
    <div class="stats">
      <div class="stat"><b>7</b><span>phần mềm đang vận hành</span></div>
      <div class="stat"><b>100%</b><span>tiếng Việt, hỗ trợ trực tiếp</span></div>
      <div class="stat"><b>Cloud &amp; Local</b><span>tùy nhu cầu triển khai</span></div>
    </div>
  </div>
</section>

<section class="section" id="san-pham">
  <div class="container">
    <div class="section-head">
      <span class="kicker">Sản phẩm</span>
      <h2>Mỗi phần mềm một bài toán cụ thể</h2>
      <p>Không phải one-size-fits-all — mỗi sản phẩm được thiết kế riêng cho đúng loại hình bạn đang vận hành.</p>
    </div>

    <div class="product-grid">
      <div class="product-card" style="--card-accent: var(--qlbh2); --card-bg: var(--qlbh2-bg);">
        <a href="san-pham-qlbh2.php" class="card-shot-link" tabindex="-1" aria-hidden="true"><img class="card-shot" src="assets/img/shots/cloud-phan-tich.jpg" alt="Màn hình QLBH-CLOUD" width="1366" height="800" loading="lazy"></a>
        <div class="icon-blob">🛒</div>
        <span class="tag">☁️ Cloud · Đa chi nhánh</span>
        <h3>QLBH-CLOUD — Quản lý bán hàng</h3>
        <p>
          Bán hàng POS, quản lý kho, khách hàng, khuyến mại, bảo hành, sổ quỹ và ước tính thuế hộ
          kinh doanh — chạy trên trình duyệt, quản lý được nhiều chi nhánh cùng lúc.
        </p>
        <div class="status"><b>Đang vận hành</b> tại app.kt-soft.vn</div>
        <a href="san-pham-qlbh2.php" class="card-link">Xem chi tiết →</a>
      </div>

      <div class="product-card" style="--card-accent: var(--qlbhsoft); --card-bg: var(--qlbhsoft-bg);">
        <a href="san-pham-qlbh-soft.php" class="card-shot-link" tabindex="-1" aria-hidden="true"><img class="card-shot" src="assets/img/shots/soft-pos.jpg" alt="Màn hình QLBH-SOFT" width="1366" height="800" loading="lazy"></a>
        <div class="icon-blob">💻</div>
        <span class="tag">💻 Cài trên máy · Offline</span>
        <h3>QLBH-SOFT — Bán hàng tạp hóa</h3>
        <p>
          Dành riêng cho tạp hóa, siêu thị mini: bán hàng nhanh bằng mã vạch, quản lý tồn kho, công
          nợ khách quen — chạy ngay trên máy Windows, không cần Internet.
        </p>
        <div class="status"><b>Chạy local</b> trên Windows, không cần mạng</div>
        <a href="san-pham-qlbh-soft.php" class="card-link">Xem chi tiết →</a>
      </div>

      <div class="product-card" style="--card-accent: var(--qlcf); --card-bg: var(--qlcf-bg);">
        <a href="san-pham-qlcf-soft.php" class="card-shot-link" tabindex="-1" aria-hidden="true"><img class="card-shot" src="assets/img/shots/cf-pos.jpg" alt="Màn hình QLCF-SOFT" width="1366" height="800" loading="lazy"></a>
        <div class="icon-blob">☕</div>
        <span class="tag">☕ Cài trên máy · Quán cà phê, trà sữa</span>
        <h3>QLCF-SOFT — Quản lý quán cà phê</h3>
        <p>
          Bán hàng bấm ly theo size/đường/đá/topping, in tem ly, kho nguyên liệu và công thức pha chế
          tự trừ kho, chốt ca, chấm công — dùng cho một quán hoặc cả chuỗi chi nhánh.
        </p>
        <div class="status"><b>Mới ra mắt</b> · bản 0.5.1 cho Windows</div>
        <a href="san-pham-qlcf-soft.php" class="card-link">Xem chi tiết →</a>
      </div>

      <div class="product-card" style="--card-accent: var(--qlnh); --card-bg: var(--qlnh-bg);">
        <a href="san-pham-qlnh-soft.php" class="card-shot-link" tabindex="-1" aria-hidden="true"><img class="card-shot" src="assets/img/shots/nh-so-do-ban.jpg" alt="Màn hình QLNH-SOFT" width="1366" height="800" loading="lazy"></a>
        <div class="icon-blob">🍽️</div>
        <span class="tag">🍽️ Cài trên máy · Nhà hàng, quán ăn</span>
        <h3>QLNH-SOFT — Quản lý nhà hàng</h3>
        <p>
          Sơ đồ bàn theo khu, phòng VIP, đặt bàn có tiền cọc, ra món theo lượt, màn hình bếp và bar,
          kho nguyên liệu, khách quen — cho một nhà hàng hoặc cả chuỗi chi nhánh.
        </p>
        <div class="status"><b>Bản 1.14.1</b> cho Windows</div>
        <a href="san-pham-qlnh-soft.php" class="card-link">Xem chi tiết →</a>
      </div>

      <div class="product-card" style="--card-accent: var(--qlcv); --card-bg: var(--qlcv-bg);">
        <a href="san-pham-qlcv.php" class="card-shot-link" tabindex="-1" aria-hidden="true"><div class="card-shot card-shot-ph"><span>📋</span><b>Giao việc · Tiến độ · KPI</b></div></a>
        <div class="icon-blob">📋</div>
        <span class="tag">📋 Nội bộ · Phân quyền theo phòng ban</span>
        <h3>QLCV — Quản lý công việc</h3>
        <p>
          Giao việc, theo dõi tiến độ, chấm điểm KPI theo phòng ban, lịch trực tự động — dành cho
          đội nhóm cần một nơi duy nhất để quản lý công việc hàng ngày.
        </p>
        <div class="status"><b>Đang dùng nội bộ</b>, sẵn sàng triển khai cho đối tác</div>
        <a href="san-pham-qlcv.php" class="card-link">Xem chi tiết →</a>
      </div>

      <div class="product-card" style="--card-accent: var(--ketoan); --card-bg: var(--ketoan-bg);">
        <a href="san-pham-ke-toan.php" class="card-shot-link" tabindex="-1" aria-hidden="true"><img class="card-shot" src="assets/img/shots/kt-tong-quan.jpg" alt="Màn hình KT-SOFT" width="1366" height="800" loading="lazy"></a>
        <div class="icon-blob">🧾</div>
        <span class="tag">🧾 Desktop · Thông tư 133/2016/TT-BTC</span>
        <h3>KT-SOFT — Phần mềm kế toán</h3>
        <p>
          Kế toán hộ kinh doanh và doanh nghiệp nhỏ theo đúng Thông tư 133/2016/TT-BTC — sổ sách,
          hóa đơn, tờ khai thuế, chạy trên máy tính cá nhân.
        </p>
        <div class="status"><b>Xem thêm</b> tại hocketoanthue.vn</div>
        <a href="san-pham-ke-toan.php" class="card-link">Xem chi tiết →</a>
      </div>

      <div class="product-card" style="--card-accent: #0f766e; --card-bg: #f0fdfa;">
        <a href="san-pham-hkd.php" class="card-shot-link" tabindex="-1" aria-hidden="true"><img class="card-shot" src="assets/img/shots/hkd-tong-quan.jpg" alt="Màn hình Kế toán HKD" width="1366" height="800" loading="lazy"></a>
        <div class="icon-blob">📒</div>
        <span class="tag">📒 Web · Sổ S2a–S2e · Thuế theo quý</span>
        <h3>Kế toán HKD — Hộ kinh doanh</h3>
        <p>
          Sổ sách kế toán và thuế cho hộ kinh doanh chạy trên trình duyệt: ghi sổ tự động từ bán hàng,
          mua hàng, chi phí; tính thuế GTGT, TNCN theo quý và nhắc hạn kê khai.
        </p>
        <div class="status"><b>Đang vận hành</b> tại hkd.kt-soft.vn, dùng thử bằng dữ liệu mẫu</div>
        <a href="san-pham-hkd.php" class="card-link">Xem chi tiết →</a>
      </div>

      <div class="product-card" style="--card-accent: #1d4ed8; --card-bg: #eff6ff;">
        <a href="san-pham-ktdn.php" class="card-shot-link" tabindex="-1" aria-hidden="true"><img class="card-shot" src="assets/img/shots/dn-tong-quan.jpg" alt="Màn hình Quản lý doanh nghiệp" width="1366" height="800" loading="lazy"></a>
        <div class="icon-blob">🏢</div>
        <span class="tag">🏢 Web · Sổ kép TT133, TT99, TT58</span>
        <h3>Quản lý doanh nghiệp</h3>
        <p>
          Bán hàng, mua hàng, kho, sản xuất, lương và sổ kế toán của doanh nghiệp trên trình duyệt:
          báo cáo tài chính, lịch thuế, phân quyền theo vai trò.
        </p>
        <div class="status"><b>Đang vận hành</b> tại ktdn.kt-soft.vn, dùng thử bằng dữ liệu mẫu</div>
        <a href="san-pham-ktdn.php" class="card-link">Xem chi tiết →</a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="kicker">Vì sao KT-SOFT</span>
      <h2>Làm phần mềm cho người thật sự dùng nó mỗi ngày</h2>
    </div>
    <div class="trust-grid">
      <div class="trust-item">
        <div class="num">🎯</div>
        <h4>Bám sát nghiệp vụ thật</h4>
        <p>Mỗi tính năng đối chiếu với quy trình thực tế của cửa hàng, không thêm chức năng thừa.</p>
      </div>
      <div class="trust-item">
        <div class="num">⚖️</div>
        <h4>Cập nhật theo luật hiện hành</h4>
        <p>Tính năng thuế, kế toán luôn theo đúng văn bản pháp luật mới nhất của Việt Nam.</p>
      </div>
      <div class="trust-item">
        <div class="num">💬</div>
        <h4>Hỗ trợ trực tiếp</h4>
        <p>Không qua tổng đài nhiều tầng — trao đổi trực tiếp với người phát triển phần mềm.</p>
      </div>
      <div class="trust-item">
        <div class="num">🔀</div>
        <h4>Linh hoạt triển khai</h4>
        <p>Chọn chạy trên cloud (nhiều chi nhánh, nhiều máy) hoặc cài local trên 1 máy tùy nhu cầu.</p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Cần tư vấn phần mềm phù hợp với cửa hàng của bạn?</h2>
        <p>Cho chúng tôi biết quy mô và nghiệp vụ hiện tại — KT-SOFT tư vấn miễn phí sản phẩm phù hợp nhất.</p>
      </div>
      <div class="cta-row" style="margin-top:0;">
        <a href="lien-he.php" class="btn">Liên hệ tư vấn →</a>
        <a href="https://app.kt-soft.vn/dang-ky.php" class="btn btn-ghost" target="_blank" rel="noopener" style="color:#fff;border-color:rgba(255,255,255,.4);">Dùng thử QLBH-CLOUD 12 tháng</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/inc_footer.php'; ?>
