<?php
require 'includes/db.php';
$err = '';
$activationLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    chk();
    $ho_ten = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sdt = trim($_POST['sdt'] ?? '');
    $password = $_POST['password'] ?? '';
    $re_password = $_POST['re_password'] ?? '';

    if ($ho_ten === '' || $email === '' || $password === '') {
        $err = 'Vui lòng điền đầy đủ các thông tin bắt buộc.';
    } elseif ($password !== $re_password) {
        $err = 'Mật khẩu nhập lại không khớp.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Email không hợp lệ.';
    } else {
        $check = q("SELECT ma_tai_khoan FROM TAI_KHOAN WHERE username = ?", [$email])->fetch();
        if ($check) {
            $err = 'Email này đã được đăng ký tài khoản trong hệ thống.';
        } else {
            $pdo->beginTransaction();
            $ma_tai_khoan = next_id('TAI_KHOAN', 'ma_tai_khoan', 'TK');
            $ma_ung_vien = next_id('UNG_VIEN', 'ma_ung_vien', 'UV');
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $token = bin2hex(random_bytes(16));
            $hanToken = date('Y-m-d H:i:s', strtotime('+24 hours'));

            q(
                "INSERT INTO TAI_KHOAN (ma_tai_khoan, username, mat_khau_ma_hoa, vai_tro, trang_thai, token_kich_hoat, han_token) VALUES (?, ?, ?, 'UNG_VIEN', 'CHUA_KICH_HOAT', ?, ?)",
                [$ma_tai_khoan, $email, $hashed_password, $token, $hanToken]
            );
            q(
                "INSERT INTO UNG_VIEN (ma_ung_vien, ma_tai_khoan, ho_ten, email, so_dien_thoai, ngay_dang_ky) VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP)",
                [$ma_ung_vien, $ma_tai_khoan, $ho_ten, $email, $sdt]
            );
            $pdo->commit();
            $activationLink = 'kich-hoat.php?token=' . urlencode($token);
        }
    }
}
?><!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Đăng ký - Tuyển sinh Sau đại học</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="auth">
 <div class="hero">
    <h1>Tạo tài khoản ứng viên</h1>
    <p>Sau khi đăng ký và kích hoạt tài khoản, bạn có thể dùng chính email để đăng nhập và bắt đầu lập hồ sơ.</p>
 </div>
 <div class="box">
  <h1>Đăng ký</h1><br>

  <?php if ($err): ?>
   <div class="note" style="border-color:var(--bad);background:#FDE7E5;color:var(--bad)"><?= e($err) ?></div>
  <?php endif; ?>

  <?php if ($activationLink): ?>
   <div class="note">
     <b>Đăng ký thành công!</b><br>
     Hệ thống đã tạo liên kết kích hoạt tài khoản (hiệu lực 24 giờ):<br><br>
     <a class="btn sm" href="<?= e($activationLink) ?>">Kích hoạt tài khoản ngay</a>
   </div>
   <p class="hint"><a href="dang-nhap.php">Đi tới trang đăng nhập</a></p>
  <?php else: ?>
  <form method="post" class="form">
   <?= hid() ?>
   <div><label>Họ và tên</label><input type="text" name="ho_ten" value="<?= e($_POST['ho_ten'] ?? '') ?>" required></div>
   <div><label>Email</label><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></div>
   <div><label>Số điện thoại</label><input type="text" name="sdt" value="<?= e($_POST['sdt'] ?? '') ?>"></div>
   <div><label>Mật khẩu</label><input type="password" name="password" required></div>
   <div><label>Nhập lại mật khẩu</label><input type="password" name="re_password" required></div>
   <button type="submit" class="btn" style="width:100%;text-align:center;border:none;cursor:pointer">Đăng ký</button>
  </form>
  <p class="hint">Đã có tài khoản? <a href="dang-nhap.php">Đăng nhập</a></p>
  <?php endif; ?>
 </div>
</div>
</body>
</html>
