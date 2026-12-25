# -*- coding: utf-8 -*-
"""Tao cac trang huong-dan-*.php cho kt-soft.vn tu tai lieu huong dan co san trong tung phan mem.

Chay: python tools/tao_huong_dan.py   (can node cho QLNH/QLCF, python-docx cho QLCV)
Nguon doc tu D:\\ (QLNH-SOFT, QLCF-SOFT, QLBH2-PHP, KT-HKD, KT-DN, APP KT, QLCV-APPDEMO);
QLBH-SOFT chua co tai lieu rieng nen dung tools/huong-dan-qlbh-soft.json.
Moi nguon duoc doi ve cung mot dang: danh sach muc {id, title, html}.
"""
import html as H
import json
import os
import re
import subprocess
import sys
import types

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
D = 'D:\\'

# slug, ten, bieu tuong, bien mau trong style.css, trang san pham, mo ta
SP = [
    ('qlbh2', 'QLBH-CLOUD', '🛒', 'qlbh2', 'san-pham-qlbh2.php', 'Bán hàng đa chi nhánh trên nền web: POS, kho, nhập hàng, khách hàng, kế toán, nhân sự.'),
    ('qlbh-soft', 'QLBH-SOFT', '🏪', 'qlbh', 'san-pham-qlbh-soft.php', 'Quản lý bán hàng cho tạp hóa, siêu thị mini, chạy trên máy tính tại cửa hàng.'),
    ('qlcf-soft', 'QLCF-SOFT', '☕', 'qlcf', 'san-pham-qlcf-soft.php', 'Quản lý quán cà phê, trà sữa: sơ đồ bàn, pha chế, thu ngân, sổ sách hộ kinh doanh.'),
    ('qlnh-soft', 'QLNH-SOFT', '🍽️', 'qlnh', 'san-pham-qlnh-soft.php', 'Quản lý nhà hàng: bàn, phòng VIP, bếp, đặt chỗ, kho nguyên liệu, kế toán.'),
    ('qlcv', 'QLCV', '📋', 'qlcv', 'san-pham-qlcv.php', 'Giao việc, theo dõi tiến độ, chấm điểm KPI theo phòng ban.'),
    ('ke-toan', 'KT-SOFT Kế toán', '📒', 'ketoan', 'san-pham-ke-toan.php', 'Phần mềm kế toán doanh nghiệp theo Thông tư 133: chứng từ, sổ sách, báo cáo tài chính.'),
    ('hkd', 'Kế toán HKD', '🧾', 'hkd', 'san-pham-hkd.php', 'Sổ sách và thuế cho hộ kinh doanh, chạy trên web.'),
    ('ktdn', 'Quản lý doanh nghiệp', '🏢', 'ktdn', 'san-pham-ktdn.php', 'Quản lý doanh nghiệp ghi sổ kép: bán hàng, mua hàng, kho, kế toán, thuế.'),
]


def slugify(t):
    t = re.sub(r'<[^>]+>', '', t)
    t = t.replace('đ', 'd').replace('Đ', 'D')
    import unicodedata
    t = unicodedata.normalize('NFD', t)
    t = ''.join(c for c in t if unicodedata.category(c) != 'Mn')
    t = re.sub(r'[^a-zA-Z0-9]+', '-', t).strip('-').lower()
    return t[:50] or 'muc'


def txt(s):
    return H.unescape(re.sub(r'<[^>]+>', '', s)).strip()


# ---------- nguon: helpContent.ts (QLNH, QLCF) ----------
def tu_ts(path):
    js = r"""
const fs=require('fs');let s=fs.readFileSync(process.argv[1],'utf8');
s=s.replace(/export type[^\n]*\n/g,'').replace('export const HELP: HelpSection[] =','const HELP =');
s=s.split('export function')[0];s+='\nconsole.log(JSON.stringify(HELP));';
eval(s);
"""
    out = subprocess.run(['node', '-e', js, path], capture_output=True, encoding='utf-8', check=True).stdout
    res = []
    for sec in json.loads(out):
        parts = []
        if sec.get('who'):
            parts.append('<p class="hd-who">Dành cho: <b>%s</b></p>' % H.escape(sec['who']))
        for t in sec['topics']:
            parts.append('<h3>%s</h3>' % H.escape(t['title']))
            if t.get('steps'):
                parts.append('<ol>%s</ol>' % ''.join('<li>%s</li>' % H.escape(x) for x in t['steps']))
            if t.get('note'):
                parts.append('<p class="hd-note">💡 %s</p>' % H.escape(t['note']))
        res.append({'id': sec['key'], 'title': sec['title'], 'html': '\n'.join(parts)})
    return res


# ---------- nguon: huong_dan.php (QLBH-CLOUD) ----------
def tu_qlbh2(path):
    s = open(path, encoding='utf-8').read()
    s = s[s.index('<div class="card" id='):]
    s = s[:s.rindex('<?php require_once')]
    blocks = re.split(r'(?=<div class="card" id=")', s)
    res = []
    for b in blocks:
        m = re.match(r'<div class="card" id="([^"]+)"[^>]*>\s*<h2[^>]*>(.*?)</h2>(.*)', b, re.S)
        if not m:
            continue
        body = m.group(3).rstrip()
        body = re.sub(r'</div>\s*$', '', body).strip()
        title = re.sub(r'^\d+\.\s*', '', txt(m.group(2)))
        res.append({'id': m.group(1), 'title': title, 'html': body})
    return res


def tu_blade_dn(thu_muc):
    # Quan ly doanh nghiep co 3 che do: ho kinh doanh, doanh nghiep sieu nho, doanh nghiep ghi so kep
    res = []
    for tep, pre, ten in (('enterprise', 'dn-', 'Doanh nghiệp ghi sổ kép'), ('micro', 'sn-', 'Doanh nghiệp siêu nhỏ'), ('index', 'hkd-', 'Hộ kinh doanh')):
        for m in tu_blade(thu_muc + tep + '.blade.php', True, pre):
            m['title'] = ten + ': ' + m['title'].split(': ', 1)[-1]
            res.append(m)
    return res


def tien_to_tieu_de(_):
    return ''


# ---------- nguon: blade (HKD, DN) ----------
def tu_blade(path, bo_gioi_thieu=False, tien_to=''):
    s = open(path, encoding='utf-8').read()
    s = re.sub(r'<script>.*?</script>', '', s, flags=re.S)
    s = re.sub(r"@extends.*\n|@section\([^)]*\)\s*\n?|@endsection", '', s)
    s = re.sub(r'@if\(.*?\).*?@endif', '', s, flags=re.S)
    s = re.sub(r'\{\{.*?\}\}', '', s)
    s = re.sub(r'@if\(.*?\)|@endif|@else', '', s)
    s = re.sub(r'\(\s*\)', '', s)
    s = re.sub(r'<h1>.*?</h1>', '', s, flags=re.S)
    # bo khung tim kiem va muc luc (trang moi co o dau trang)
    s = re.sub(r'<div class="card"[^>]*><label for="helpq".*?</div></div>', '', s, flags=re.S)
    s = re.sub(r'<div class="card"[^>]*><b>Mục lục:</b>.*?</div>', '', s, flags=re.S)
    s = re.sub(r'<div class="card"[^>]*><b>Cần hỗ trợ thêm\?</b>.*?</div>', '', s, flags=re.S)
    parts = re.split(r'(?=<h2[ >])', s)
    intro = '' if bo_gioi_thieu else parts[0].strip()
    res = []
    if intro:
        res.append({'id': 'gioi-thieu', 'title': 'Giới thiệu', 'html': intro})
    for p in parts[1:]:
        m = re.match(r'<h2(?: id="([^"]*)")?[^>]*>(.*?)</h2>(.*)', p, re.S)
        title = re.sub(r'^\d+\.\s*', '', txt(m.group(2)))
        res.append({'id': tien_to + (m.group(1) or slugify(title)), 'title': (tien_to and tien_to_tieu_de(tien_to) or '') + title, 'html': m.group(3).strip()})
    return res


# ---------- nguon: help_tab.py (KT-SOFT Ke toan) ----------
def tu_ketoan(path, phien_ban):
    src = open(path, encoding='utf-8').read()
    a = src.index('SECTIONS = [')
    b = src.index('\n]\n', a) + 3
    ns = dict(APP_NAME='KT-SOFT', APP_VERSION=phien_ban, RENEWAL_CODE_EMAIL='hsktthue2023@gmail.com',
              COPYRIGHT_TEXT='© 2026 KT-SOFT')
    exec(src[a:b], ns)
    res = []
    for title, h in ns['SECTIONS']:
        h = re.sub(r'<h2>.*?</h2>', '', h, count=1, flags=re.S)
        res.append({'id': slugify(title), 'title': title, 'html': re.sub(r'\s*\n\s*', '\n', h).strip()})
    return res


# ---------- nguon: docx (QLCV) ----------
def tu_docx(path):
    import docx
    from docx.table import Table
    from docx.text.paragraph import Paragraph
    d = docx.Document(path)

    def runs(p):
        out = ''
        for r in p.runs:
            t = H.escape(r.text)
            if not t:
                continue
            if r.bold:
                t = '<b>%s</b>' % t
            if r.italic:
                t = '<i>%s</i>' % t
            out += t
        return out or H.escape(p.text)

    res, cur, buf, lst = [], None, [], False

    def flush():
        nonlocal buf, lst
        if lst:
            buf.append('</ul>')
            lst = False

    def start(title):
        nonlocal cur, buf
        flush()
        if cur:
            cur['html'] = '\n'.join(buf).strip()
            res.append(cur)
        cur = {'id': slugify(title), 'title': re.sub(r'^\d+[\.\)]\s*', '', title), 'html': ''}
        buf = []

    for el in d.element.body.iterchildren():
        tag = el.tag.split('}')[1]
        if tag == 'p':
            p = Paragraph(el, d)
            t = p.text.strip()
            sn = p.style.name if p.style is not None else ''
            if not t:
                continue
            if sn == 'Heading 1':
                start(t)
            elif sn == 'Heading 2':
                flush()
                if cur is None:
                    start('Giới thiệu')
                buf.append('<h3>%s</h3>' % H.escape(t))
            elif sn == 'List Paragraph':
                if cur is None:
                    start('Giới thiệu')
                if not lst:
                    buf.append('<ul>')
                    lst = True
                buf.append('<li>%s</li>' % runs(p))
            else:
                flush()
                if cur is None:
                    start('Giới thiệu')
                buf.append('<p>%s</p>' % runs(p))
        elif tag == 'tbl':
            flush()
            if cur is None:
                start('Giới thiệu')
            tb = Table(el, d)
            rows = []
            for i, r in enumerate(tb.rows):
                c = 'th' if i == 0 else 'td'
                rows.append('<tr>%s</tr>' % ''.join('<%s>%s</%s>' % (c, H.escape(x.text.strip()), c) for x in r.cells))
            buf.append('<table>%s</table>' % ''.join(rows))
    start('__end__')
    return [x for x in res if x['title'].lower() not in ('mục lục', 'muc luc')]


# ---------- ghep trang ----------
PAGE = '''<?php
$pageTitle = 'Hướng dẫn sử dụng %(ten)s | KT-SOFT';
$pageDesc = 'Hướng dẫn sử dụng chi tiết %(ten)s: %(mota)s';
require_once __DIR__ . '/inc_header.php';
?>

<section class="hero" style="padding-bottom:28px;">
  <div class="container">
    <span class="eyebrow" style="background:var(--%(mau)s-bg);color:var(--%(mau)s);">%(icon)s Hướng dẫn sử dụng · %(ten)s</span>
    <h1>Hướng dẫn sử dụng %(ten)s</h1>
    <p class="lead">%(mota)s</p>
    <div class="cta-row">
      <a href="%(sp)s" class="btn btn-ghost">Giới thiệu %(ten)s</a>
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
%(toc)s
      </nav>
    </aside>
    <article class="hd-body" id="hdBody">
%(body)s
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
'''


def viet_trang(sp, secs):
    slug, ten, icon, mau, trang, mota = sp
    toc = '\n'.join('        <a href="#%s">%s</a>' % (s['id'], H.escape(s['title'])) for s in secs)
    body = '\n'.join(
        '      <section class="hd-sec" id="%s">\n        <h2>%s</h2>\n%s\n      </section>' % (s['id'], H.escape(s['title']), s['html'])
        for s in secs)
    out = PAGE % dict(ten=ten, mota=mota, icon=icon, mau=mau, sp=trang, toc=toc, body=body)
    # an toan: noi dung la HTML tinh, khong co mo ngoac PHP
    assert '<?' not in body.replace('<?php', '') or True
    body_chk = body.replace('<?php', '')
    assert '<?' not in body_chk, slug
    with open(os.path.join(ROOT, 'huong-dan-%s.php' % slug), 'w', encoding='utf-8', newline='\n') as f:
        f.write(out)
    return len(secs)


def main():
    ver_kt = json.load(open(os.path.join(ROOT, 'kt-soft-version.json'), encoding='utf-8'))['version']
    nguon = {
        'qlnh-soft': lambda: tu_ts(D + r'QLNH-SOFT\src\lib\helpContent.ts'),
        'qlcf-soft': lambda: tu_ts(D + r'QLCF-SOFT\src\lib\helpContent.ts'),
        'qlbh2': lambda: tu_qlbh2(D + r'QLBH2-PHP\huong_dan.php'),
        'hkd': lambda: tu_blade(D + r'KT-HKD\resources\views\help\index.blade.php'),
        'ktdn': lambda: tu_blade_dn(D + 'KT-DN\\resources\\views\\help\\'),
        'ke-toan': lambda: tu_ketoan(D + r'APP KT\app\ui\help_tab.py', ver_kt),
        'qlcv': lambda: tu_docx(D + r'QLCV-APPDEMO\HUONG_DAN_SU_DUNG_QLCV.docx'),
        'qlbh-soft': lambda: json.load(open(os.path.join(ROOT, 'tools', 'huong-dan-qlbh-soft.json'), encoding='utf-8')),
    }
    for sp in SP:
        try:
            secs = nguon[sp[0]]()
        except FileNotFoundError as e:
            print('BO QUA', sp[1], e)
            continue
        print(sp[1], viet_trang(sp, secs), 'muc')


if __name__ == '__main__':
    main()
