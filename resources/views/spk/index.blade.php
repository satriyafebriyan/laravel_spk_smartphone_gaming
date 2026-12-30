<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>SPK Gaming Phone - AHP TOPSIS</title>
<style>
:root{--bg:#f4f6fd;--card:#fff;--line:#e2e7f5;--tx:#172554;--mu:#5b6789;--pr:#4f46e5;--pr2:#7c3aed;--cy:#0891b2;--pk:#db2777;--or:#ea580c;--gd:#d97706;--gr:#059669;--soft:#eef2ff;--sh:0 6px 22px #312e8112}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:"Segoe UI",system-ui,Roboto,Arial,sans-serif;background:var(--bg);color:var(--tx);font-size:14px;line-height:1.5}
h1,h2,h3,.num,.brand b,th{font-family:Bahnschrift,"Segoe UI Semibold","Segoe UI",sans-serif}
.wrap{display:flex;align-items:flex-start;min-height:100vh}
aside{width:252px;flex:none;position:sticky;top:0;height:100vh;overflow:auto;background:#fff;border-right:1px solid var(--line);padding:18px 14px}
.brand{display:flex;gap:10px;align-items:center;padding:0 4px 14px;border-bottom:1px solid var(--line);margin-bottom:12px}
.brand b{display:block;font-size:19px;line-height:1.15}.brand small{color:var(--pr);font-weight:700;letter-spacing:.14em;font-size:10px}
nav button{display:flex;gap:11px;align-items:center;width:100%;background:none;border:0;color:var(--tx);padding:9px 12px;border-radius:10px;cursor:pointer;font:inherit;text-align:left;margin-bottom:2px}
nav button:hover{background:var(--soft)}
nav button.on{background:linear-gradient(90deg,var(--pr),var(--pr2));color:#fff;font-weight:700;box-shadow:0 6px 16px #4f46e540}
nav svg{width:18px;height:18px;flex:none;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.sel{margin-top:14px;border:1px solid #c7d2fe;background:var(--soft);border-radius:12px;padding:12px;font-size:12px;color:var(--mu)}
.sel b{display:block;color:var(--pr);font-size:15px}
.me{margin-top:10px;font-size:12px;color:var(--mu);padding:0 4px}.me b{display:block;color:var(--tx)}
.body{flex:1;min-width:0}
.top{position:sticky;top:0;z-index:5;display:flex;justify-content:space-between;align-items:center;gap:12px;padding:11px 26px;background:#ffffffee;border-bottom:1px solid var(--line)}
.top::after{content:"";position:absolute;left:0;right:0;bottom:-2px;height:2px;background:linear-gradient(90deg,var(--pr),var(--cy),var(--pk))}
.chip{display:inline-block;border-radius:99px;padding:3px 11px;font-size:12px;font-weight:700;background:var(--soft);color:var(--pr)}
.chip.g{background:#d1fae5;color:#047857}.chip.o{background:#ffedd5;color:#c2410c}.chip.r{background:#fee2e2;color:#b91c1c}
#menu{display:none}
main{padding:22px 26px;max-width:1240px}
section{display:none}section.on{display:block}
h1{font-size:25px}h3{font-size:16px;margin-bottom:12px}.sub{color:var(--mu);margin:2px 0 16px}
.card{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:18px;margin-bottom:14px;box-shadow:var(--sh);min-width:0}
.grid{display:grid;gap:14px;margin-bottom:14px}.grid>.card{margin:0}.g2{grid-template-columns:1fr 1fr}.g3{grid-template-columns:repeat(3,1fr)}.g4{grid-template-columns:repeat(4,1fr)}
.hero{display:grid;grid-template-columns:1fr 270px;gap:18px;align-items:center;border-radius:20px;padding:26px 30px;margin-bottom:14px;border:1px solid #c7d2fe;
background:linear-gradient(115deg,#eef2ff,#ecfeff 55%,#fdf2f8);position:relative;overflow:hidden}
.hero h1{font-size:31px;line-height:1.2}.hero h1 span{background:linear-gradient(90deg,var(--pr),var(--pk));-webkit-background-clip:text;background-clip:text;color:transparent}
.hero p{color:var(--mu);margin:10px 0 16px;max-width:620px}
.stat{display:flex;gap:12px;align-items:center}.stat i{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;font-style:normal;font-size:20px;background:var(--soft)}
.stat .num{font-size:20px;font-weight:700;display:block;line-height:1.2}.stat span{color:var(--mu);font-size:12px}
.pod{position:relative;text-align:center;border-top:5px solid var(--gd)}.pod:nth-child(2){border-top-color:#94a3b8}.pod:nth-child(3){border-top-color:#c2703d}
.pod .rk{position:absolute;top:10px;left:14px;font-size:30px;font-weight:800;color:var(--gd)}.pod:nth-child(2) .rk{color:#64748b}.pod:nth-child(3) .rk{color:#c2703d}
.pod b{display:block;font-size:15px}.pod small{display:block;color:var(--mu)}.pod .v{font-size:25px;font-weight:800;color:var(--pr)}
.bar{margin-bottom:10px}.bar div{display:flex;justify-content:space-between;gap:8px;font-size:12.5px;margin-bottom:3px}
.bar i{display:block;height:10px;border-radius:9px;background:#e8ecf8;overflow:hidden}.bar em{display:block;height:100%;border-radius:9px}
.flow{display:flex;flex-wrap:wrap;gap:8px;align-items:center}.flow b{border-radius:10px;padding:9px 13px;background:var(--soft);border:1px solid #c7d2fe;font-weight:600}.flow span{color:var(--pr);font-weight:800}
.scroll{overflow:auto;max-height:480px;border:1px solid var(--line);border-radius:12px}
table{width:100%;border-collapse:collapse;font-size:12.5px}th,td{padding:7px 10px;border-bottom:1px solid var(--line);text-align:right;white-space:nowrap}
th{position:sticky;top:0;background:var(--soft);color:#312e81;font-weight:700}.l{text-align:left}tbody tr:nth-child(even){background:#fafbff}tbody tr:hover{background:#eef2ff}tbody tr.hi{background:#fef3c7}
.btn{font:inherit;font-weight:700;cursor:pointer;border-radius:10px;padding:9px 16px;border:1px solid #c7d2fe;background:#fff;color:var(--pr);text-decoration:none;display:inline-flex;align-items:center;justify-content:center}
.btn:hover{background:var(--soft)}.btn.p{background:linear-gradient(90deg,var(--pr),var(--pr2));color:#fff;border:0}.btn.s{padding:3px 9px;font-weight:400}
.row{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:12px}
.tabs{display:flex;flex-wrap:wrap;gap:4px;border-bottom:2px solid var(--line);margin-bottom:14px}
.tabs button{font:inherit;background:none;border:0;border-bottom:3px solid transparent;margin-bottom:-2px;padding:9px 13px;cursor:pointer;color:var(--mu);font-weight:600}
.tabs button.on{color:var(--pr);border-bottom-color:var(--pr);background:var(--soft);border-radius:8px 8px 0 0}
input,select{font:inherit;background:#fff;color:var(--tx);border:1px solid #cbd5e1;border-radius:9px;padding:8px 10px;max-width:100%}
table select{padding:3px}
.drop{display:block;border:2px dashed #818cf8;border-radius:16px;padding:28px;text-align:center;cursor:pointer;background:#f8f9ff}.drop.over{background:var(--soft)}
.msg{margin-top:12px;padding:11px 14px;border-radius:10px;border:1px solid var(--line);background:#f8fafc}.msg.ok{border-color:#6ee7b7;background:#ecfdf5;color:#065f46}.msg.bad{border-color:#fca5a5;background:#fef2f2;color:#991b1b}
.note{border-left:4px solid var(--cy);background:#ecfeff;border-radius:8px;padding:11px 14px;margin-bottom:14px}
.math{background:#f8f9ff;border:1px solid var(--line);border-left:4px solid var(--pr);border-radius:10px;padding:10px 16px;margin:0 0 12px;overflow:auto}
math{font-size:17px}
ol.how{list-style:none;counter-reset:s}ol.how li{counter-increment:s;position:relative;padding:0 0 16px 48px}
ol.how li::before{content:counter(s);position:absolute;left:0;top:0;width:32px;height:32px;display:grid;place-items:center;font-weight:800;border-radius:10px;background:linear-gradient(135deg,var(--pr),var(--pr2));color:#fff}
ol.how p{color:var(--mu)}
svg.chart{width:100%;height:auto;display:block;font-size:12px;fill:var(--tx)}
#report{display:none}
@media(max-width:920px){.g2,.g3,.hero{grid-template-columns:1fr}.g4{grid-template-columns:1fr 1fr}.hero svg{display:none}aside{position:fixed;left:-270px;z-index:20;transition:left .2s;box-shadow:var(--sh)}aside.open{left:0}#menu{display:inline-block}main{padding:14px}.top{padding:10px 14px}.top .t2{display:none}}
@media print{
 @page{size:A4;margin:14mm}
 body{background:#fff;color:#000}.wrap{display:none!important}
 #report{display:block;font-size:10.5pt;-webkit-print-color-adjust:exact;print-color-adjust:exact}#report h1{font-size:15pt;text-align:center}#report h3{font-size:12pt;margin:14px 0 6px;break-after:avoid}
 #report p{margin-bottom:4px}#report table{font-size:8pt}#report th,#report td{border:1px solid #777;padding:3px 4px;white-space:normal}#report th{position:static}#report tr{break-inside:avoid}#report svg.chart{max-width:170mm;break-inside:avoid}
}
</style>
</head>
<body>
<div class="wrap">
<aside id="side">
 <div class="brand"><svg width="44" height="50" viewBox="0 0 52 62" fill="none" stroke-width="3"><rect x="9" y="3" width="30" height="54" rx="7" stroke="#4f46e5"/><rect x="2" y="24" width="46" height="24" rx="12" fill="#eef2ff" stroke="#0891b2"/><path d="M11 36h10M16 31v10" stroke="#4f46e5"/><circle cx="34" cy="33" r="1.5" stroke="#db2777"/><circle cx="39" cy="39" r="1.5" stroke="#db2777"/></svg><div><b>SPK Gaming Phone</b><small>DECISION SUPPORT</small></div></div>
 <nav id="nav"></nav>
 <div class="sel">Selected method<b>AHP + TOPSIS</b>AHP menentukan bobot, TOPSIS menentukan peringkat.</div>
 <div class="me"><b>Satria Febrian Issad</b>NIM 242520123 · UAS SPK 2026/2027-1</div>
</aside>
<div class="body">
<header class="top"><div class="row" style="margin:0"><button class="btn s" id="menu" aria-label="Menu">☰</button><b>Sistem Pendukung Keputusan<span class="t2"> Pemilihan Smartphone Gaming</span></b></div><span class="chip" id="src"></span></header>
<main>

<section id="home">
 <div class="hero"><div>
  <span class="chip">AHP + TOPSIS · Benchmark AnTuTu 10</span>
  <h1>Pilih <span>smartphone gaming</span> terbaik dengan data, bukan sekadar tren</h1>
  <p>Sistem menghitung bobot enam kriteria dengan AHP, lalu memeringkat alternatif dengan TOPSIS. Seluruh perhitungan dan penyimpanan dataset berjalan pada backend Laravel dan database MySQL.</p>
  <div class="row" style="margin:0"><button class="btn p" data-page="learn">Mulai belajar tahapan</button><button class="btn" data-page="results">Lihat peringkat</button></div>
 </div>
 <svg viewBox="0 0 270 190" aria-hidden="true"><defs><linearGradient id="g1" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#4f46e5"/><stop offset="1" stop-color="#db2777"/></linearGradient></defs>
  <rect x="10" y="38" width="250" height="122" rx="24" fill="url(#g1)"/><rect x="50" y="48" width="170" height="102" rx="9" fill="#fff"/>
  <path d="M60 138l30-28 24 14 34-44 26 20 36-34" fill="none" stroke="#0891b2" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
  <g fill="#4f46e5"><rect x="66" y="62" width="10" height="26" rx="3"/><rect x="82" y="72" width="10" height="16" rx="3"/><rect x="98" y="56" width="10" height="32" rx="3" fill="#db2777"/></g>
  <path d="M22 99h20M32 89v20" stroke="#fff" stroke-width="6" stroke-linecap="round"/><circle cx="240" cy="87" r="6" fill="#fff"/><circle cx="240" cy="111" r="6" fill="#fff"/>
  <path d="M135 6l-14 22h11l-4 16 17-24h-11z" fill="#f59e0b"/></svg></div>
 <div class="grid g4" id="stats"></div>
 <div class="grid g3" id="podium"></div>
 <div class="grid g2"><div class="card"><h3>Bobot kriteria (AHP)</h3><div id="hbars"></div></div>
 <div class="card"><h3>Alur perhitungan</h3><div class="flow"><b>Data alternatif</b><span>→</span><b>Perbandingan AHP</b><span>→</span><b>Uji konsistensi</b><span>→</span><b>Decision matrix</b><span>→</span><b>Normalisasi</b><span>→</span><b>Terbobot</b><span>→</span><b>Solusi ideal</b><span>→</span><b>Jarak</b><span>→</span><b>Preferensi</b></div></div></div>
</section>

<section id="dataset">
 <h1>Dataset</h1><p class="sub">Import data dari Excel/CSV, pakai data demo, atau tambah smartphone secara manual.</p>
 <div class="grid g2"><div class="card"><h3>Import dataset</h3><label class="drop" id="drop"><b>Klik atau seret file ke sini</b><br><span class="sub">.xlsx (sheet Data_Alternatif) atau .csv</span><input type="file" id="file" accept=".xlsx,.csv" hidden></label><div id="impmsg" class="msg">Sumber data aktif: {{ $initialState['source'] }} ({{ count($initialState['data']) }} smartphone).</div></div>
 <div class="card"><h3>Data demo dan template</h3><div class="row"><button class="btn p" data-demo="full">Muat data demo (127 HP)</button><button class="btn" data-demo="mini">Demo mini (8 HP)</button></div><div class="row"><a class="btn" href="{{ route('spk.export.template') }}">Unduh template CSV</a><a class="btn" href="{{ route('spk.export.dataset') }}">Unduh data aktif</a></div>
  <p class="sub">Kolom wajib: <b>Alternatif, C1 AnTuTu, C2 RAM (GB), C3 Storage (GB), C4 Baterai (mAh), C5 Refresh (Hz), C6 Harga (Rp)</b>. Kolom <b>Kode</b> opsional. Harga ditulis dalam Rupiah.</p></div></div>
 <div class="card"><h3>Data alternatif</h3><div class="row"><input id="q" placeholder="Cari smartphone..."><span class="chip" id="datasub"></span></div><div class="scroll" id="dtab"></div></div>
 <div class="card"><h3>Tambah alternatif</h3><form class="row" id="add"></form></div>
</section>

<section id="criteria">
 <h1>Criteria</h1><p class="sub">Enam kriteria penilaian dan bobotnya dari metode AHP.</p>
 <div class="grid g3" id="crit"></div>
 <div class="card"><h3>Matriks perbandingan berpasangan (skala Saaty)</h3><p class="sub">Nilai pada segitiga atas dapat diubah dan tersimpan otomatis di database. 1 = sama penting, 3 = sedikit lebih penting, 5 = lebih penting, 7 = sangat penting, 9 = mutlak lebih penting.</p><div class="scroll" id="mat"></div><div class="row" style="margin-top:12px"><button class="btn" id="rst">Kembalikan matriks penelitian</button></div><div id="cr" class="msg"></div></div>
 <div class="card"><h3>Normalisasi, priority vector, bobot, dan eigen value</h3><div class="scroll" id="norm"></div></div>
</section>

<section id="methods">
 <h1>Methods</h1><p class="sub">Dua metode dipakai berurutan: AHP untuk bobot, TOPSIS untuk peringkat.</p>
 <div class="grid g2">
 <div class="card"><h3>AHP (Analytical Hierarchy Process)</h3><p class="sub">Membandingkan kriteria sepasang demi sepasang, lalu menguji konsistensi penilaian.</p>
  <ol class="how"><li><b>Susun hierarki</b><p>Tujuan, enam kriteria, dan alternatif smartphone.</p></li><li><b>Isi matriks perbandingan</b><p>Skala Saaty 1–9; pasangan kebalikannya bernilai 1/a.</p></li><li><b>Normalisasi dan bobot</b><p>Setiap sel dibagi total kolom, lalu dirata-ratakan per baris.</p></li><li><b>Uji konsistensi</b><p>Bobot diterima bila CR ≤ 0,1.</p></li></ol>
  <div class="math" id="f1"></div><div class="math" id="f2"></div></div>
 <div class="card"><h3>TOPSIS</h3><p class="sub">Alternatif terbaik paling dekat dengan solusi ideal positif dan paling jauh dari solusi ideal negatif.</p>
  <ol class="how"><li><b>Decision matrix</b><p>Nilai asli tiap smartphone pada enam kriteria.</p></li><li><b>Normalisasi vektor</b><p>Menyamakan satuan yang berbeda.</p></li><li><b>Pembobotan</b><p>Nilai ternormalisasi dikalikan bobot AHP.</p></li><li><b>Solusi ideal</b><p>Nilai terbaik (A+) dan terburuk (A−).</p></li><li><b>Jarak</b><p>Jarak Euclidean ke A+ dan A−.</p></li><li><b>Preferensi</b><p>Nilai V antara 0 dan 1; makin besar makin baik.</p></li></ol>
  <button class="btn p" data-page="learn">Buka Learning Center</button></div></div>
</section>

<section id="learn">
 <h1>Learning Center</h1><p class="sub">Pelajari enam tahap TOPSIS. Pilih satu smartphone untuk melihat contoh hitungannya.</p>
 <div class="tabs" id="tabs"></div>
 <div class="card"><h3 id="stitle"></h3><p class="sub" id="sdesc"></p><div id="form"></div><div class="row"><label>Contoh hitung untuk <select id="ex"></select></label></div><div class="note" id="work"></div></div>
 <div class="card"><h3>Tabel hasil tahap ini</h3><div class="scroll" id="step"></div></div>
</section>

<section id="results">
 <h1>Results</h1>
 <div class="tabs" id="rtabs"><button data-rt="0" class="on">Peringkat</button><button data-rt="1">Analisis sensitivitas</button></div>
 <div id="rt0"><div class="card"><div class="row"><input id="q2" placeholder="Cari smartphone..."><input id="budget" type="number" min="0" step="500000" placeholder="Harga maksimum (Rp)"></div><p class="sub">Filter hanya menyaring tampilan; nilai preferensi tetap dihitung dari seluruh alternatif.</p><div class="scroll" id="rtab"></div></div>
 <div class="card"><h3>Kesimpulan</h3><p id="concl"></p></div></div>
 <div id="rt1" hidden>
  <div class="grid g2"><div class="card"><h3>Ubah bobot (otomatis dinormalisasi)</h3><div id="sl"></div><button class="btn" id="sr">Kembali ke bobot AHP</button></div><div class="card"><h3>Lima besar pada bobot simulasi</h3><div id="stop"></div></div></div>
  <div class="card"><h3>Skenario perubahan bobot</h3><div class="scroll" id="scen"></div></div>
  <div class="card"><h3>Simulasi 10.000 bobot acak (bobot AHP × 0,5–1,5)</h3><button class="btn p" id="mc">Jalankan simulasi</button><div id="mcres" style="margin-top:12px"></div></div>
 </div>
</section>

<section id="visual">
 <h1>Visualization</h1><p class="sub">Grafik mengikuti data dan bobot yang sedang aktif. Arahkan kursor ke titik atau batang untuk rinciannya.</p>
 <div class="grid g2"><div class="card"><h3>Komposisi bobot kriteria</h3><div id="c1"></div></div><div class="card"><h3>Profil tiga besar (makin ke tepi makin baik)</h3><div id="c2"></div></div></div>
 <div class="card"><h3>Sepuluh nilai preferensi tertinggi</h3><div id="c3"></div></div>
 <div class="grid g2"><div class="card"><h3>Harga terhadap skor AnTuTu</h3><p class="sub">Titik berwarna jingga = sepuluh besar.</p><div id="c4"></div></div><div class="card"><h3>Jarak D+ terhadap D−</h3><p class="sub">Makin ke kiri atas makin baik.</p><div id="c5"></div></div></div>
</section>

<section id="export">
 <h1>Export Results</h1><p class="sub">Ekspor memakai data dan bobot yang sedang aktif.</p>
 <div class="grid g2"><div class="card"><h3>Laporan PDF</h3><div class="row"><label>Jumlah peringkat <select id="topn"><option>10</option><option>25</option><option>50</option><option value="0">Semua</option></select></label><button class="btn p" id="print">Cetak / Simpan PDF</button></div><p class="sub">Pada jendela cetak pilih tujuan “Simpan sebagai PDF”.</p></div>
 <div class="card"><h3>Data CSV</h3><div class="row"><a class="btn" href="{{ route('spk.export.results') }}">Unduh hasil peringkat</a><a class="btn" href="{{ route('spk.export.dataset') }}">Unduh data alternatif</a></div></div></div>
</section>

<section id="guide">
 <h1>User Guide</h1><p class="sub">Cara memakai website dari awal sampai ekspor.</p>
 <div class="card"><ol class="how">
  <li><b>Jalankan aplikasi</b><p>Aktifkan MySQL di Laragon, jalankan <code>php artisan migrate --seed</code> lalu <code>php artisan serve</code> (atau buka via Virtual Host Laragon). Data demo 127 smartphone otomatis termuat dari database.</p></li>
  <li><b>Dataset</b><p>Import SPK_TOPSIS_Smartphone_Gaming_Revisi.xlsx atau CSV. Untuk Excel, sheet yang dibaca adalah Data_Alternatif.</p></li>
  <li><b>Criteria</b><p>Ubah perbandingan berpasangan bila prioritas berbeda. Pastikan CR ≤ 0,1; perubahan tersimpan otomatis di database MySQL.</p></li>
  <li><b>Learning Center</b><p>Buka enam tab tahapan dan pilih smartphone untuk melihat hitungannya.</p></li>
  <li><b>Results</b><p>Cari, saring menurut anggaran, lalu uji sensitivitas bobot dan simulasi 10.000 bobot acak.</p></li>
  <li><b>Visualization</b><p>Bandingkan bobot, profil tiga besar, harga, dan jarak ideal.</p></li>
  <li><b>Export Results</b><p>Simpan laporan PDF atau unduh hasil dalam CSV. Data tersimpan permanen di database MySQL hingga diubah atau direset ke data demo.</p></li>
 </ol></div>
</section>

<section id="about">
 <h1>About</h1><p class="sub">Informasi penelitian.</p>
 <div class="card"><p><b>Satria Febrian Issad</b> (NIM 242520123) · Ujian Akhir Semester Sistem Pendukung Keputusan, T.A 2026/2027-1.</p>
 <p style="margin-top:10px"><b>Implementasi:</b> Laravel 13 (PHP 8.3) + MySQL (Laragon) dengan arsitektur MVC (<code>AhpService</code>, <code>TopsisService</code>, <code>DatasetImportService</code>).</p>
 <p style="margin-top:10px"><b>Sumber data:</b> spesifikasi dan skor AnTuTu 10 dari PhonesData (phonesdata.com), dikumpulkan 21 November 2026.</p>
 <p style="margin-top:10px"><b>Harga:</b> hasil konversi harga data sumber ke Rupiah memakai kurs tengah Transaksi Bank Indonesia 23 Desember 2026 (USD Rp18.440,00; EUR Rp19.705,91; GBP Rp23.518,39). Lima belas harga Apple, Samsung, dan Google yang jauh di bawah harga rilis diganti dengan harga rilis resmi Amerika Serikat sebelum dikonversi. Angka ini <b>bukan harga jual resmi di Indonesia</b>.</p>
 <p style="margin-top:10px"><b>Bobot:</b> matriks perbandingan AHP merupakan penilaian peneliti, sehingga dapat diubah pada menu Criteria dan tersimpan di database.</p></div>
</section>

</main></div></div>
<div id="report"></div>

<script>
const ROUTES = {
  storeSmartphone: @json(route('spk.smartphones.store')),
  destroySmartphone: @json(url('/api/smartphones')),
  loadDemo: @json(route('spk.dataset.demo')),
  importDataset: @json(route('spk.dataset.import')),
  updateAhp: @json(route('spk.ahp.update')),
  resetAhp: @json(route('spk.ahp.reset')),
  monteCarlo: @json(route('spk.sensitivity.montecarlo')),
};
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

let STATE = @json($initialState);
const KR = ['AnTuTu 10','RAM','Storage','Baterai','Refresh Rate','Harga'];
const UNIT = ['poin','GB','GB','mAh','Hz','Rp'];
const BEN = [1,1,1,1,1,0];
const COL = ['C1 AnTuTu','C2 RAM (GB)','C3 Storage (GB)','C4 Baterai (mAh)','C5 Refresh (Hz)','C6 Harga (Rp)'];
const PAL = ['#4f46e5','#0891b2','#64748b','#059669','#db2777','#ea580c'];
const WHY = [
  'Skor komposit CPU, GPU, memori, dan UX; indikator utama performa gaming.',
  'Menjaga game berat dan multitasking tetap stabil.',
  'Ruang instalasi game; pengaruhnya tidak langsung.',
  'Menentukan lama sesi bermain.',
  'Menentukan kehalusan gerak pada layar.',
  'Keterjangkauan; makin murah makin baik.'
];

const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];
let data = STATE.data, A = STATE.ahp.matrix, H = STATE.ahp, T = STATE.topsis, SCEN = STATE.scenarios, source = STATE.source;
let sw = [...H.w], step = 0, ex = 0;

const esc = s => String(s).replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const f = (v, d=4) => Number(v).toLocaleString('id-ID', {minimumFractionDigits:d, maximumFractionDigits:d});
const num = v => Number(v).toLocaleString('id-ID', {maximumFractionDigits:2});
const rp = v => 'Rp' + Math.round(Number(v)).toLocaleString('id-ID');
const val = (v, j) => j==5 ? rp(v) : num(v);
const frac = v => v>=1 ? num(v) : '1/' + Math.round(1/v);
const sum = a => a.reduce((s,v)=>s+v, 0);
const norm = w => { const s = sum(w)||1; return w.map(v=>v/s); };

function topsisClient(w){
  const div = KR.map((_,j)=>Math.sqrt(sum(data.map(d=>d.x[j]**2)))||1);
  const R = data.map(d=>d.x.map((v,j)=>v/div[j]));
  const Y = R.map(r=>r.map((v,j)=>v*w[j]));
  const mx = KR.map((_,j)=>Math.max(...Y.map(r=>r[j])));
  const mn = KR.map((_,j)=>Math.min(...Y.map(r=>r[j])));
  const ip = mx.map((v,j)=>BEN[j]?v:mn[j]), im = mn.map((v,j)=>BEN[j]?v:mx[j]);
  const dist = (r,i)=>Math.sqrt(sum(r.map((v,j)=>(v-i[j])**2)));
  const dp = Y.map(r=>dist(r,ip)), dm = Y.map(r=>dist(r,im));
  const V = dm.map((v,i)=>v+dp[i]?v/(v+dp[i]):0);
  const order = V.map((_,i)=>i).sort((a,b)=>V[b]-V[a]||a-b), rank=[];
  order.forEach((i,k)=>rank[i]=k+1);
  return {div,R,Y,ip,im,dp,dm,V,order,rank};
}

function applyState(nextState, resetExample=false){
  STATE = nextState;
  data = STATE.data;
  A = STATE.ahp.matrix;
  H = STATE.ahp;
  T = STATE.topsis;
  SCEN = STATE.scenarios;
  source = STATE.source;
  sw = [...H.w];
  if (resetExample || ex >= data.length) ex = T.order[0] ?? 0;
  render();
}

async function apiJson(url, method='POST', body=null){
  const opts = {
    method,
    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
  };
  if (body instanceof FormData) {
    opts.body = body;
  } else if (body !== null) {
    opts.headers['Content-Type'] = 'application/json';
    opts.body = JSON.stringify(body);
  }
  const res = await fetch(url, opts);
  const json = await res.json();
  if (!res.ok) throw new Error(json.error || json.message || 'Permintaan gagal diproses');
  return json;
}

const table = (head, rows, left=2) => `<table><thead><tr>${head.map((h,i)=>`<th class="${i<left?'l':''}">${h}</th>`).join('')}</tr></thead><tbody>${rows.map(r=>`<tr class="${r.hi?'hi':''}">${r.map((c,i)=>`<td class="${i<left?'l':''}">${c}</td>`).join('')}</tr>`).join('')}</tbody></table>`;
const bar = (label, value, pct, color) => `<div class="bar"><div><span>${label}</span><b>${value}</b></div><i><em style="width:${pct}%;background:${color}"></em></i></div>`;
const RH = ['#','Kode','Smartphone','AnTuTu','RAM (GB)','Storage (GB)','Baterai (mAh)','Hz','Harga','D+','D−','V'];
const rankRows = ids => ids.map(i => { const d = data[i], r = [T.rank[i], esc(d.kode), esc(d.nama), ...d.x.map(val), f(T.dp[i]), f(T.dm[i]), f(T.V[i])]; r.hi = T.rank[i]<=3; return r; });

/* ---------- grafik SVG ---------- */
const svg = (w, h, body, label) => `<svg class="chart" viewBox="0 0 ${w} ${h}" role="img" aria-label="${label}">${body}</svg>`;
const txt = (x, y, s, a='start', extra='') => `<text x="${x}" y="${y}" text-anchor="${a}" ${extra}>${s}</text>`;
function donut(){
  let a = -Math.PI/2, b = '';
  H.w.forEach((w,j)=>{
    const e = a + w*2*Math.PI, p = (r,t)=>`${120+r*Math.cos(t)} ${110+r*Math.sin(t)}`, big = w>.5?1:0;
    b += `<path d="M${p(100,a)}A100 100 0 ${big} 1 ${p(100,e)}L${p(58,e)}A58 58 0 ${big} 0 ${p(58,a)}Z" fill="${PAL[j]}" stroke="#fff" stroke-width="2"><title>${KR[j]} ${f(w*100,2)}%</title></path>`;
    a = e;
    b += `<rect x="250" y="${34+j*27}" width="13" height="13" rx="3" fill="${PAL[j]}"/>` + txt(270,45+j*27,`C${j+1} ${KR[j]}`) + txt(455,45+j*27,f(w*100,2)+'%','end','font-weight="700"');
  });
  return svg(460,220,b+txt(120,106,'Bobot','middle')+txt(120,126,'AHP','middle','font-weight="800" font-size="18"'),'Donat bobot kriteria');
}
function radar(){
  const ids = T.order.slice(0,3), col = ['#4f46e5','#db2777','#059669'];
  const mx = KR.map((_,j)=>Math.max(...data.map(d=>d.x[j]))), mn = Math.min(...data.map(d=>d.x[5]));
  const pt = (j,v)=>{ const t = -Math.PI/2 + j*Math.PI/3; return [230+95*v*Math.cos(t), 125+95*v*Math.sin(t)]; };
  let b = '';
  [.25,.5,.75,1].forEach(v => b += `<polygon points="${KR.map((_,j)=>pt(j,v)).join(' ')}" fill="none" stroke="#dbe1f1"/>`);
  KR.forEach((k,j)=>{ const [x,y] = pt(j,1.17); b += `<line x1="230" y1="125" x2="${pt(j,1)[0]}" y2="${pt(j,1)[1]}" stroke="#dbe1f1"/>` + txt(x,y+4,j==5?'Harga murah':k,x>240?'start':x<220?'end':'middle'); });
  ids.forEach((i,n)=>{
    const p = data[i].x.map((v,j)=>pt(j,j==5?mn/v:v/mx[j]));
    b += `<polygon points="${p.join(' ')}" fill="${col[n]}18" stroke="${col[n]}" stroke-width="2.5"><title>${esc(data[i].nama)}</title></polygon>`;
    b += `<rect x="20" y="${256+n*20}" width="13" height="13" rx="3" fill="${col[n]}"/>` + txt(40,267+n*20,`${n+1}. ${esc(data[i].nama)}`);
  });
  return svg(460,320,b,'Radar tiga besar');
}
function topbar(){
  const ids = T.order.slice(0,10), mx = T.V[ids[0]]||1;
  return svg(900, ids.length*30+6, ids.map((i,k)=>{
    const y = k*30+4, w = 520*T.V[i]/mx;
    return txt(300,y+16,`${k+1}. ${esc(data[i].nama)}`,'end')
      + `<rect x="310" y="${y}" width="${w}" height="22" rx="5" fill="${k<3?'#4f46e5':'#a5b4fc'}"><title>${esc(data[i].nama)}: V = ${f(T.V[i])}</title></rect>`
      + txt(318+w,y+16,f(T.V[i]),'start','font-weight="700"');
  }).join(''), 'Batang sepuluh besar');
}
function scatter(xs, ys, xl, yl, fx, fy){
  const lo = a=>Math.min(...a), hi = a=>Math.max(...a);
  const x0=lo(xs), x1=hi(xs), y0=lo(ys), y1=hi(ys);
  const X = v=>70+370*(v-x0)/(x1-x0||1), Y = v=>250-215*(v-y0)/(y1-y0||1);
  const set = new Set(T.order.slice(0,10));
  let b = '';
  for(let k=0;k<=4;k++){
    const xv = x0+(x1-x0)*k/4, yv = y0+(y1-y0)*k/4;
    b += `<line x1="70" x2="440" y1="${Y(yv)}" y2="${Y(yv)}" stroke="#e8ecf8"/>` + txt(64,Y(yv)+4,fy(yv),'end') + txt(X(xv),268,fx(xv),'middle');
  }
  data.map((_,i)=>i).sort((a,c)=>set.has(a)-set.has(c)).forEach(i => {
    b += `<circle cx="${X(xs[i])}" cy="${Y(ys[i])}" r="${set.has(i)?6:4}" fill="${set.has(i)?'#ea580c':'#6366f1'}" fill-opacity="${set.has(i)?1:.5}" stroke="#fff"><title>${esc(data[i].nama)} (peringkat ${T.rank[i]})</title></circle>`;
  });
  const k = T.order[0];
  b += txt(X(xs[k])+9, Y(ys[k])-7, '#1', 'start', 'font-weight="800"');
  return svg(460,290,b+txt(255,286,xl,'middle','font-weight="700"')+txt(8,12,yl,'start','font-weight="700"'), yl+' terhadap '+xl);
}
function visuals(){
  $('#c1').innerHTML = donut();
  $('#c2').innerHTML = radar();
  $('#c3').innerHTML = topbar();
  $('#c4').innerHTML = scatter(data.map(d=>d.x[5]/1e6), data.map(d=>d.x[0]/1e6), 'Harga (juta Rp)', 'AnTuTu (juta)', v=>f(v,1), v=>f(v,1));
  $('#c5').innerHTML = scatter(T.dp, T.dm, 'D+ (jarak ke ideal positif)', 'D−', v=>f(v,3), v=>f(v,3));
}

/* ---------- render halaman ---------- */
function render(){
  const first = T.order[0] ?? 0;
  if (ex >= data.length) ex = first;
  $('#src').textContent = data.length + ' alternatif · ' + source;
  $('#stats').innerHTML = [
    ['📱', data.length, 'Smartphone dibandingkan'],
    ['🎯', '6 kriteria', '5 benefit, 1 cost'],
    ['⚖️', 'CR ' + f(H.CR), H.CR<=.1 ? 'Bobot AHP konsisten' : 'Bobot TIDAK konsisten'],
    ['🏆', f(T.V[first] ?? 0), 'Preferensi tertinggi']
  ].map(s=>`<div class="card stat"><i>${s[0]}</i><div><b class="num">${s[1]}</b><span>${s[2]}</span></div></div>`).join('');
  $('#podium').innerHTML = T.order.slice(0,3).map((i,k)=>{
    const x = data[i].x;
    return `<div class="card pod"><span class="rk">${k+1}</span><svg width="44" height="70" viewBox="0 0 34 54"><rect x="2" y="2" width="30" height="50" rx="7" fill="#eef2ff" stroke="#4f46e5" stroke-width="2"/><path d="M19 15l-8 12h6l-2 10 9-13h-6z" fill="#f59e0b"/><circle cx="17" cy="46" r="2" fill="#4f46e5"/></svg><b>${esc(data[i].nama)}</b><small>AnTuTu ${num(x[0])} · RAM ${num(x[1])} GB · ${num(x[2])} GB</small><small>${num(x[3])} mAh · ${num(x[4])} Hz · ${rp(x[5])}</small><div class="v">${f(T.V[i])}</div></div>`;
  }).join('');
  $('#hbars').innerHTML = H.w.map((w,j)=>bar(`C${j+1} ${KR[j]} (${BEN[j]?'benefit':'cost'})`, f(w*100,2)+'%', w*100, PAL[j])).join('');
  $('#crit').innerHTML = H.w.map((w,j)=>`<div class="card"><div class="row" style="justify-content:space-between;margin-bottom:6px"><b>C${j+1} · ${KR[j]}</b><span class="chip ${BEN[j]?'g':'o'}">${BEN[j]?'Benefit':'Cost'}</span></div><p class="sub" style="min-height:42px;margin-bottom:8px">${WHY[j]}</p>${bar('Bobot ('+UNIT[j]+')', f(w*100,2)+'%', w*100, PAL[j])}</div>`).join('');
  renderData(); renderAHP(); renderEx(); renderStep(); renderRank(); renderSens(); visuals();
}

function renderData(){
  const q = $('#q').value.toLowerCase();
  $('#datasub').textContent = data.length + ' alternatif';
  $('#dtab').innerHTML = table(['Kode','Alternatif',...COL,''], data.map(d=>[
    esc(d.kode), esc(d.nama), ...d.x.map(val),
    `<button class="btn s" data-del="${d.id}" aria-label="Hapus">✕</button>`
  ]).filter(r=>r[1].toLowerCase().includes(q)));
}

function renderAHP(){
  const opts = [9,8,7,6,5,4,3,2,1,1/2,1/3,1/4,1/5,1/6,1/7,1/8,1/9];
  $('#mat').innerHTML = table(['Kriteria',...KR.map((k,i)=>'C'+(i+1))], A.map((r,i)=>[
    `C${i+1} ${KR[i]}`,
    ...r.map((v,j)=>j>i ? `<select data-ij="${i},${j}" aria-label="C${i+1} banding C${j+1}">${opts.map(o=>`<option value="${o}" ${Math.abs(o-v)<1e-6?'selected':''}>${frac(o)}</option>`).join('')}</select>` : frac(v))
  ]).concat([['<b>Total</b>',...H.col.map(v=>'<b>'+f(v,4)+'</b>')]]), 1);
  $('#cr').className = 'msg ' + (H.CR<=.1 ? 'ok' : 'bad');
  $('#cr').innerHTML = `λ maks = ${f(H.lam,6)} · CI = ${f(H.CI,6)} · RI = 1,24 · CR = ${f(H.CR,6)} → <b>${H.CR<=.1 ? 'KONSISTEN (CR ≤ 0,1)' : 'TIDAK KONSISTEN, perbaiki perbandingan'}</b>`;
  $('#norm').innerHTML = table(['Kriteria','C1','C2','C3','C4','C5','C6','Priority Vector','Bobot','Total Kolom','Eigen Value'], H.N.map((r,i)=>[
    `C${i+1} ${KR[i]}`, ...r.map(v=>f(v)), f(H.pv[i],6), f(H.w[i],6), f(H.col[i],4), f(H.ev[i],6)
  ]), 1);
}

const M = s => `<div class="math"><math display="block">${s}</math></div>`;
const sub = (a,b) => `<msub><mi>${a}</mi><mrow>${b}</mrow></msub>`;
const ij = '<mi>i</mi><mi>j</mi>';
const SUM = (i,a,b) => `<munderover><mo>∑</mo><mrow><mi>${i}</mi><mo>=</mo><mn>${a}</mn></mrow><mi>${b}</mi></munderover>`;
const STEPS = [
  ['1. Decision Matrix','Matriks keputusan (X) berisi nilai asli setiap alternatif (baris) pada setiap kriteria (kolom). Satuannya masih berbeda-beda, sehingga belum bisa dijumlahkan.',M(`<mi>X</mi><mo>=</mo><mo>[</mo>${sub('x',ij)}<mo>]</mo><mo>,</mo><mspace width="1em"/><mi>i</mi><mo>=</mo><mn>1</mn><mo>…</mo><mi>m</mi><mo>,</mo><mspace width="0.5em"/><mi>j</mi><mo>=</mo><mn>1</mn><mo>…</mo><mi>n</mi>`)],
  ['2. Normalized Matrix','Setiap nilai dibagi akar jumlah kuadrat kolomnya. Hasilnya tanpa satuan sehingga antarkriteria dapat dibandingkan.',M(`${sub('r',ij)}<mo>=</mo><mfrac>${sub('x',ij)}<msqrt><mrow>${SUM('i',1,'m')}<msubsup><mi>x</mi><mrow>${ij}</mrow><mn>2</mn></msubsup></mrow></msqrt></mfrac>`)],
  ['3. Weighted Matrix','Nilai ternormalisasi dikalikan bobot kriteria hasil AHP. Kriteria yang lebih penting memberi pengaruh lebih besar.',M(`${sub('y',ij)}<mo>=</mo>${sub('w','<mi>j</mi>')}<mo>×</mo>${sub('r',ij)}`)],
  ['4. Ideal Solutions','A+ mengambil nilai terbesar untuk benefit dan terkecil untuk cost. A− kebalikannya. Keduanya adalah titik acuan, bukan smartphone nyata.',M('<msup><mi>A</mi><mo>+</mo></msup><mo>=</mo><mo>{</mo><mtext>max benefit, min cost</mtext><mo>}</mo><mo>,</mo><mspace width="1.5em"/><msup><mi>A</mi><mo>−</mo></msup><mo>=</mo><mo>{</mo><mtext>min benefit, max cost</mtext><mo>}</mo>')],
  ['5. Distances','Jarak Euclidean setiap alternatif ke A+ (D+) dan ke A− (D−). Alternatif yang baik memiliki D+ kecil dan D− besar.',['+','−'].map(s=>M(`<msubsup><mi>D</mi><mi>i</mi><mo>${s}</mo></msubsup><mo>=</mo><msqrt><mrow>${SUM('j',1,'n')}<msup><mrow><mo>(</mo>${sub('y',ij)}<mo>−</mo><msubsup><mi>y</mi><mi>j</mi><mo>${s}</mo></msubsup><mo>)</mo></mrow><mn>2</mn></msup></mrow></msqrt>`)).join('')],
  ['6. Preference','Nilai preferensi (V) adalah kedekatan relatif terhadap solusi ideal. Alternatif dengan V terbesar menjadi peringkat pertama.',M(`${sub('V','<mi>i</mi>')}<mo>=</mo><mfrac><msubsup><mi>D</mi><mi>i</mi><mo>−</mo></msubsup><mrow><msubsup><mi>D</mi><mi>i</mi><mo>−</mo></msubsup><mo>+</mo><msubsup><mi>D</mi><mi>i</mi><mo>+</mo></msubsup></mrow></mfrac>`)]
];

function renderEx(){
  $('#ex').innerHTML = data.map((d,i)=>`<option value="${i}" ${i==ex?'selected':''}>${esc(d.kode)} · ${esc(d.nama)}</option>`).join('');
}

function renderStep(){
  const s = STEPS[step], i = ex, d = data[i];
  $('#tabs').innerHTML = STEPS.map((t,k)=>`<button class="${k==step?'on':''}" data-step="${k}">${t[0]}</button>`).join('');
  $('#stitle').textContent = s[0]; $('#sdesc').textContent = s[1]; $('#form').innerHTML = s[2];
  const g = v => f(v,6), six = fn => KR.map((k,j)=>fn(j));
  $('#work').innerHTML = [
    ()=>`<b>${esc(d.nama)}</b>: ` + six(j=>`${KR[j]} = ${val(d.x[j],j)}`).join('; ') + '.',
    ()=>six(j=>`r C${j+1} = ${num(d.x[j])} / ${f(T.div[j],4)} = <b>${g(T.R[i][j])}</b>`).join('<br>'),
    ()=>six(j=>`y C${j+1} = ${g(H.w[j])} × ${g(T.R[i][j])} = <b>${g(T.Y[i][j])}</b>`).join('<br>'),
    ()=>six(j=>`C${j+1} (${BEN[j]?'benefit':'cost'}): A+ = <b>${g(T.ip[j])}</b>, A− = <b>${g(T.im[j])}</b>`).join('<br>'),
    ()=>`D+ = √[${six(j=>`(${g(T.Y[i][j])} − ${g(T.ip[j])})²`).join(' + ')}] = <b>${g(T.dp[i])}</b><br>D− = √[${six(j=>`(${g(T.Y[i][j])} − ${g(T.im[j])})²`).join(' + ')}] = <b>${g(T.dm[i])}</b>`,
    ()=>`V = ${g(T.dm[i])} / (${g(T.dm[i])} + ${g(T.dp[i])}) = <b>${g(T.V[i])}</b> → peringkat <b>${T.rank[i]}</b> dari ${data.length}.`
  ][step]();
  const head = ['Kode','Alternatif','C1','C2','C3','C4','C5','C6'];
  const rows = m => data.map((d,k)=>{ const r = [esc(d.kode), esc(d.nama), ...m[k]]; r.hi = k==i; return r; });
  $('#step').innerHTML = step==0 ? table(head, rows(data.map(d=>d.x.map(val))))
    : step==1 ? table(head, rows(T.R.map(r=>r.map(g))))
    : step==2 ? table(head, rows(T.Y.map(r=>r.map(g))))
    : step==3 ? table(['Solusi','C1','C2','C3','C4','C5','C6'], [['A+',...T.ip.map(g)],['A−',...T.im.map(g)]], 1)
    : step==4 ? table(['Kode','Alternatif','D+','D−'], data.map((d,k)=>{ const r=[esc(d.kode),esc(d.nama),g(T.dp[k]),g(T.dm[k])]; r.hi=k==i; return r; }))
    : table(['Kode','Alternatif','V','Peringkat'], data.map((d,k)=>{ const r=[esc(d.kode),esc(d.nama),g(T.V[k]),T.rank[k]]; r.hi=k==i; return r; }));
}

const conclusion = () => {
  const i = T.order[0], x = data[i].x;
  return `Alternatif dengan nilai preferensi tertinggi adalah <b>${esc(data[i].nama)}</b> (V = ${f(T.V[i])}) dengan AnTuTu ${num(x[0])}, RAM ${num(x[1])} GB, storage ${num(x[2])} GB, baterai ${num(x[3])} mAh, layar ${num(x[4])} Hz, dan harga ${rp(x[5])} (hasil konversi), menurut kriteria dan bobot yang dipakai.`;
};

function renderRank(){
  const q = $('#q2').value.toLowerCase(), b = parseFloat($('#budget').value) || Infinity;
  $('#rtab').innerHTML = table(RH, rankRows(T.order.filter(i=>data[i].nama.toLowerCase().includes(q) && data[i].x[5]<=b)), 3);
  $('#concl').innerHTML = conclusion();
}

function simTop(){
  const w = norm(sw), t = topsisClient(w);
  $('#stop').innerHTML = t.order.slice(0,5).map((i,k)=>bar(`${k+1}. ${esc(data[i].nama)}`, f(t.V[i]), t.V[i]*100, k?'#a5b4fc':'#4f46e5')).join('');
  w.forEach((v,j)=>$('#sv'+j).textContent = f(v*100,1)+'%');
}

function renderSens(){
  $('#sl').innerHTML = sw.map((w,j)=>`<div class="bar"><div><span>C${j+1} ${KR[j]}</span><b id="sv${j}"></b></div><input type="range" min="0" max="0.6" step="0.005" value="${w}" data-w="${j}" style="width:100%;border:0;padding:0;accent-color:${PAL[j]}" aria-label="Bobot ${KR[j]}"></div>`).join('');
  simTop();
  $('#scen').innerHTML = table(
    ['Skenario','Peringkat 1','Peringkat 2','Peringkat 3','V tertinggi','Posisi juara dasar'],
    SCEN.map(s=>[esc(s.scenario), esc(s.rank1), esc(s.rank2), esc(s.rank3), f(s.v_top), s.base_champ_rank]),
    4
  );
  $('#mcres').innerHTML = '';
}

async function runMonte(){
  const btn = $('#mc');
  btn.disabled = true; btn.textContent = 'Menjalankan simulasi...';
  try {
    const res = await apiJson(ROUTES.monteCarlo, 'POST');
    $('#mcres').innerHTML = res.results.map(item =>
      bar(esc(item.nama) + ' menjadi peringkat 1', f(item.percentage,2) + '%', item.percentage, '#4f46e5')
    ).join('');
  } catch (err) {
    $('#mcres').innerHTML = `<div class="msg bad">${esc(err.message)}</div>`;
  } finally {
    btn.disabled = false; btn.textContent = 'Jalankan simulasi';
  }
}

function report(){
  const n = +$('#topn').value || data.length;
  $('#report').innerHTML = `<h1>Laporan SPK Pemilihan Smartphone Gaming (AHP–TOPSIS)</h1><p style="text-align:center">Satria Febrian Issad · NIM 242520123 · UAS SPK T.A 2026/2027-1</p>
  <p>Sumber data: ${esc(source)} (${data.length} alternatif). Dicetak ${new Date().toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})}.</p>
  <h3>Bobot kriteria (AHP)</h3>${table(['Kode','Kriteria','Jenis','Bobot'], H.w.map((w,j)=>['C'+(j+1), KR[j]+' ('+UNIT[j]+')', BEN[j]?'Benefit':'Cost', f(w*100,2)+'%']))}
  <p>λ maks = ${f(H.lam,6)}; CI = ${f(H.CI,6)}; CR = ${f(H.CR,6)} (${H.CR<=.1?'konsisten':'TIDAK konsisten'}).</p>
  <h3>Grafik sepuluh besar</h3>${topbar()}
  <h3>Peringkat</h3>${table(RH, rankRows(T.order.slice(0,n)), 3)}
  <div style="break-inside:avoid"><h3>Kesimpulan</h3><p>${conclusion()}</p><p>Harga merupakan hasil konversi data sumber, bukan harga jual resmi di Indonesia.</p></div>`;
}

async function uploadFile(file){
  if (!file) return;
  const m = $('#impmsg');
  const fd = new FormData();
  fd.append('file', file);
  m.className = 'msg'; m.textContent = 'Mengimpor file ke database...';
  try {
    const res = await apiJson(ROUTES.importDataset, 'POST', fd);
    applyState(res.state, true);
    m.className = 'msg ok'; m.textContent = res.message;
  } catch (err) {
    m.className = 'msg bad'; m.textContent = err.message;
  }
}

/* ---------- navigasi & event ---------- */
const PAGES = [
  ['home','Home','M3 11l9-8 9 8M5 10v10h14V10'],
  ['dataset','Dataset','M4 6c0-4 16-4 16 0s-16 4-16 0v12c0 4 16 4 16 0V6M4 12c0 4 16 4 16 0'],
  ['criteria','Criteria','M9 6h11M9 12h11M9 18h11M4 6h.5M4 12h.5M4 18h.5'],
  ['methods','Methods','M9 3h6M10 3v6l-6 11h16L14 9V3M7 15h10'],
  ['learn','Learning Center','M2 9l10-5 10 5-10 5zM6 11v6c3 3 9 3 12 0v-6'],
  ['results','Results','M12 2l3 7 7 .5-5.5 4.500 2 7-6.500-4-6.500 4 2-7L2 9.500l7-.5z'],
  ['visual','Visualization','M3 3v18h18M7 17v-5M12 17V7M17 17v-8'],
  ['export','Export Results','M12 3v12M7 10l5 5 5-5M4 20h16'],
  ['guide','User Guide','M4 4h7a2 2 0 0 1 2 2v14a2 2 0 0 0-2-2H4zM20 4h-7a2 2 0 0 0-2 2v14a2 2 0 0 1 2-2h7z'],
  ['about','About','M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20M12 11v6M12 7v.5']
];
$('#nav').innerHTML = PAGES.map(p=>`<button data-page="${p[0]}"><svg viewBox="0 0 24 24"><path d="${p[2]}"/></svg>${p[1]}</button>`).join('');
function go(id){
  if (!PAGES.some(p=>p[0]===id)) id = 'home';
  $$('section').forEach(s=>s.classList.toggle('on', s.id===id));
  $$('nav button').forEach(b=>b.classList.toggle('on', b.dataset.page===id));
  $('#side').classList.remove('open');
  scrollTo(0,0);
}
$('#f1').innerHTML = `<math display="block">${sub('w','<mi>i</mi>')}<mo>=</mo><mfrac><mn>1</mn><mi>n</mi></mfrac>${SUM('j',1,'n')}<mfrac>${sub('a',ij)}<mrow><munderover><mo>∑</mo><mrow><mi>k</mi><mo>=</mo><mn>1</mn></mrow><mi>n</mi></munderover>${sub('a','<mi>k</mi><mi>j</mi>')}</mrow></mfrac></math>`;
$('#f2').innerHTML = '<math display="block"><mi>CI</mi><mo>=</mo><mfrac><mrow><msub><mi>λ</mi><mi>maks</mi></msub><mo>−</mo><mi>n</mi></mrow><mrow><mi>n</mi><mo>−</mo><mn>1</mn></mrow></mfrac><mo>,</mo><mspace width="1.5em"/><mi>CR</mi><mo>=</mo><mfrac><mi>CI</mi><mi>RI</mi></mfrac></math>';
$('#add').innerHTML = ['Nama smartphone',...COL].map((c,i)=>`<input ${i?'type="number" step="any" min="0.01"':''} required placeholder="${c}" aria-label="${c}">`).join('') + '<button class="btn p">Tambah</button>';

$('#add').onsubmit = async e => {
  e.preventDefault();
  const v = [...e.target.querySelectorAll('input')].map(i=>i.value);
  try {
    const next = await apiJson(ROUTES.storeSmartphone, 'POST', {
      nama: v[0], antutu: +v[1], ram: +v[2], storage: +v[3], baterai: +v[4], refresh_rate: +v[5], harga: +v[6]
    });
    e.target.reset();
    applyState(next);
  } catch (err) {
    alert(err.message);
  }
};

document.addEventListener('click', async e => {
  const b = e.target.closest('button');
  if (!b) return;
  const d = b.dataset;
  if (d.page) { go(d.page); history.replaceState(null,'','#'+d.page); }
  if (d.step) { step = +d.step; renderStep(); }
  if (d.rt) { $$('#rtabs button').forEach(x=>x.classList.toggle('on', x===b)); $('#rt0').hidden = d.rt!='0'; $('#rt1').hidden = d.rt!='1'; }
  if (d.del) {
    try {
      const next = await apiJson(`${ROUTES.destroySmartphone}/${d.del}`, 'DELETE');
      applyState(next, true);
    } catch (err) { alert(err.message); }
  }
  if (d.demo) {
    try {
      const res = await apiJson(ROUTES.loadDemo, 'POST', { mode: d.demo });
      applyState(res.state, true);
      $('#impmsg').className = 'msg ok';
      $('#impmsg').textContent = res.message;
    } catch (err) {
      $('#impmsg').className = 'msg bad';
      $('#impmsg').textContent = err.message;
    }
  }
});

document.addEventListener('change', async e => {
  const k = e.target.dataset.ij;
  if (k) {
    const [i,j] = k.split(',').map(Number);
    try {
      const next = await apiJson(ROUTES.updateAhp, 'POST', { i, j, value: +e.target.value });
      applyState(next);
    } catch (err) { alert(err.message); }
  }
  if (e.target.id === 'ex') { ex = +e.target.value; renderStep(); }
});

document.addEventListener('input', e => {
  const j = e.target.dataset.w;
  if (j != null) { sw[+j] = +e.target.value; simTop(); }
});

$('#q').oninput = renderData;
$('#q2').oninput = $('#budget').oninput = renderRank;
$('#rst').onclick = async () => { try { applyState(await apiJson(ROUTES.resetAhp, 'POST')); } catch (err) { alert(err.message); } };
$('#sr').onclick = () => { sw = [...H.w]; renderSens(); };
$('#mc').onclick = runMonte;
$('#menu').onclick = () => $('#side').classList.toggle('open');
$('#file').onchange = e => { uploadFile(e.target.files[0]); e.target.value = ''; };
const dr = $('#drop');
dr.ondragover = e => { e.preventDefault(); dr.classList.add('over'); };
dr.ondragleave = () => dr.classList.remove('over');
dr.ondrop = e => { e.preventDefault(); dr.classList.remove('over'); uploadFile(e.dataTransfer.files[0]); };
$('#print').onclick = () => { report(); print(); };
addEventListener('beforeprint', report);

ex = T.order[0] ?? 0;
render();
go(location.hash.slice(1));
</script>
</body>
</html>
