<?php
require 'includes/db.php';
$token = trim($_GET['token'] ?? '');
$msg = '';
$ok = false;

if ($token === '') {
    $msg = 'Thiếu mã kích hoạt tài khoản.';
} else {
    $tk = q("SELECT ma_tai_khoan, trang_thai, han_token FROM TAI_KHOAN WHERE token_kich_hoat = ?", [$token])->fetch();
    if (!$tk) {
        $msg = 'Mã kích hoạt không hợp lệ hoặc đã được sử dụng.';
    } elseif ($tk['han_token'] && strtotime($tk['han_token']) < time()) {
        $msg = 'Mã kích hoạt đã hết hạn.';
    } else {
        q("UPDATE TAI_KHOAN SET trang_thai = 'HOAT_DONG', token_kich_hoat = NULL, han_token = NULL WHERE ma_tai_khoan = ?", [$tk['ma_tai_khoan']]);
        header('Location: dang-nhap.php?activated=1');
        exit;
    }
}
?><!DOCTYPE html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kích hoạt tài khoản - Tuyển sinh Sau đại học</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="auth"><div class="hero"><h1>Kích hoạt tài khoản</h1><p>Xác nhận tài khoản để sử dụng cổng tuyển sinh trực tuyến.</p></div>
<div class="box"><h1>Kích hoạt</h1><br>
<div class="note" style="border-color:var(--bad);background:#FDE7E5;color:var(--bad)"><?= e($msg) ?></div>
<p class="hint"><a href="dang-nhap.php">Về trang đăng nhập</a> &middot; <a href="dang-ky.php">Đăng ký lại</a></p>
</div></div></body></html>
