<?php
$base = '../';
$role = 'hv';
$active = 'thong-bao.php';
$title = 'Thông báo';
include '../includes/header.php';
$rows = q("SELECT * FROM THONG_BAO WHERE ma_tai_khoan = ? ORDER BY ngay_gui DESC", [$_SESSION['u']['ma_tai_khoan']])->fetchAll();
?>
<div class="card">
<?php if (!$rows): ?>
  <p class="sub">Bạn chưa có thông báo nào.</p>
<?php else: foreach ($rows as $tb): ?>
  <div class="msg"><b><?= e($tb['tieu_de']) ?></b><br><?= e($tb['noi_dung']) ?><br><small><?= e($tb['ngay_gui']) ?> - Phòng Đào tạo</small></div>
<?php endforeach; endif; ?>
</div>
<?php include '../includes/footer.php'; ?>
