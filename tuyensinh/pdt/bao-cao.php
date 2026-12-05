<?php
$base = '../';
$role = 'pdt';
$active = 'bao-cao.php';
require '../includes/db.php';
guard('pdt');

$dots = q("SELECT ma_dot, ten_dot FROM DOT_TUYEN_SINH ORDER BY nam_tuyen DESC, ngay_bat_dau DESC")->fetchAll();
$dotSel = $_GET['dot'] ?? '';

$whereDot = $dotSel !== '' ? "WHERE h.ma_dot = ?" : "";
$paramsDot = $dotSel !== '' ? [$dotSel] : [];

// Thống kê tổng quan hồ sơ
$counts = q("SELECT h.trang_thai, COUNT(*) AS n FROM HO_SO_TUYEN_SINH h $whereDot GROUP BY h.trang_thai", $paramsDot)->fetchAll(PDO::FETCH_KEY_PAIR);
$g = function ($k) use ($counts) { return isset($counts[$k]) ? (int)$counts[$k] : 0; };
$tongHs = array_sum($counts);
$trungTuyen = $g('TRUNG_TUYEN') + $g('DA_XAC_NHAN_NHAP_HOC');
$daNhapHoc = $g('DA_XAC_NHAN_NHAP_HOC');
$tyLeTrungTuyen = $tongHs > 0 ? round(($trungTuyen / $tongHs) * 100, 1) : 0;

// Thống kê theo ngành đào tạo
$nganhRows = q(
    "SELECT g.ma_nganh, g.ten_nganh, g.bac_dao_tao, g.chi_tieu_tuyen_sinh,
            COUNT(n.ma_nguyen_vong) AS tong_nv,
            SUM(CASE WHEN n.trang_thai = 'TRUNG_TUYEN' THEN 1 ELSE 0 END) AS so_trung_tuyen,
            SUM(CASE WHEN h.trang_thai = 'DA_XAC_NHAN_NHAP_HOC' AND n.trang_thai = 'TRUNG_TUYEN' THEN 1 ELSE 0 END) AS so_nhap_hoc
     FROM NGANH_DAO_TAO g
     LEFT JOIN NGUYEN_VONG n ON n.ma_nganh = g.ma_nganh
     LEFT JOIN HO_SO_TUYEN_SINH h ON h.ma_ho_so = n.ma_ho_so " . ($dotSel !== '' ? "AND h.ma_dot = ?" : "") . "
     GROUP BY g.ma_nganh, g.ten_nganh, g.bac_dao_tao, g.chi_tieu_tuyen_sinh
     ORDER BY g.ma_nganh",
    $paramsDot
)->fetchAll();

// Xuất CSV (tương thích Excel UTF-8)
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $filename = 'bao_cao_tuyen_sinh_' . ($dotSel ?: 'tat_ca') . '_' . date('Ymd') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo "\xEF\xBB\xBF";
    $out = fopen('php://output', 'w');
    fputcsv($out, ['BÁO CÁO THỐNG KÊ TUYỂN SINH SAU ĐẠI HỌC', $dotSel ?: 'Tất cả các đợt']);
    fputcsv($out, ['Tổng hồ sơ', $tongHs, 'Trúng tuyển', $trungTuyen, 'Đã nhập học', $daNhapHoc, 'Tỷ lệ trúng tuyển (%)', $tyLeTrungTuyen]);
    fputcsv($out, []);
    fputcsv($out, ['Mã ngành', 'Tên ngành', 'Bậc đào tạo', 'Chỉ tiêu', 'Số nguyện vọng', 'Trúng tuyển', 'Đã nhập học', 'Tỷ lệ đạt chỉ tiêu (%)']);
    foreach ($nganhRows as $r) {
        $ct = (int)$r['chi_tieu_tuyen_sinh'];
        $tt = (int)$r['so_trung_tuyen'];
        $pct = $ct > 0 ? round(($tt / $ct) * 100, 1) : 0;
        fputcsv($out, [$r['ma_nganh'], $r['ten_nganh'], $r['bac_dao_tao'], $ct, (int)$r['tong_nv'], $tt, (int)$r['so_nhap_hoc'], $pct]);
    }
    fclose($out);
    exit;
}

$title = 'Thống kê & Báo cáo tuyển sinh';
$sub = 'Tổng hợp số lượng hồ sơ, chỉ tiêu theo ngành và xuất báo cáo (FR-TS-10)';
include '../includes/header.php';
?>

<div class="card">
  <form method="get" class="filter" style="margin-bottom:0">
    <select name="dot">
      <option value="">Tất cả các đợt tuyển sinh</option>
      <?php foreach ($dots as $d): ?>
        <option value="<?= e($d['ma_dot']) ?>" <?= $dotSel === $d['ma_dot'] ? 'selected' : '' ?>><?= e($d['ten_dot']) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn">Xem thống kê</button>
    <a class="btn ok" href="?dot=<?= urlencode($dotSel) ?>&export=csv">Xuất Excel (CSV)</a>
    <button type="button" class="btn ghost" onclick="window.print()">In / Lưu PDF</button>
  </form>
</div>

<div class="stats">
  <div class="stat"><b><?= $tongHs ?></b><span>Tổng hồ sơ</span></div>
  <div class="stat"><b><?= $g('CHO_DUYET') ?></b><span>Chờ duyệt</span></div>
  <div class="stat"><b><?= $trungTuyen ?></b><span>Trúng tuyển (<?= $tyLeTrungTuyen ?>%)</span></div>
  <div class="stat"><b><?= $daNhapHoc ?></b><span>Đã xác nhận nhập học</span></div>
</div>

<div class="card wrap">
  <h2>Thống kê theo Ngành đào tạo</h2>
  <table>
    <tr>
      <th>Mã ngành</th>
      <th>Ngành đào tạo</th>
      <th>Bậc</th>
      <th>Chỉ tiêu</th>
      <th>Số nguyện vọng</th>
      <th>Trúng tuyển</th>
      <th>Đã nhập học</th>
      <th>Đạt chỉ tiêu</th>
    </tr>
    <?php foreach ($nganhRows as $r):
      $ct = (int)$r['chi_tieu_tuyen_sinh'];
      $tt = (int)$r['so_trung_tuyen'];
      $pct = $ct > 0 ? round(($tt / $ct) * 100, 1) : 0;
    ?>
      <tr>
        <td><b><?= e($r['ma_nganh']) ?></b></td>
        <td><?= e($r['ten_nganh']) ?></td>
        <td><?= e($r['bac_dao_tao']) ?></td>
        <td><?= $ct ?></td>
        <td><?= (int)$r['tong_nv'] ?></td>
        <td><b><?= $tt ?></b></td>
        <td><?= (int)$r['so_nhap_hoc'] ?></td>
        <td><?= $pct ?>%</td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>

<?php include '../includes/footer.php'; ?>
