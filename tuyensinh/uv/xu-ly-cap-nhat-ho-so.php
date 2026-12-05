<?php
require '../includes/db.php';
guard('uv');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ho-so.php');
    exit;
}

chk();
$ma_ung_vien = $_SESSION['u']['ma_uv'];
$ho_ten = trim($_POST['ho_ten'] ?? '');
$so_dien_thoai = trim($_POST['so_dien_thoai'] ?? '');
$ngay_sinh = trim($_POST['ngay_sinh'] ?? '') ?: null;
$hanh_dong = $_POST['hanh_dong'] ?? 'luu_nhap';

if ($ho_ten === '') {
    header('Location: ho-so.php?err=' . urlencode('Vui lòng nhập đầy đủ họ và tên.'));
    exit;
}

q("UPDATE UNG_VIEN SET ho_ten = ?, so_dien_thoai = ?, ngay_sinh = ? WHERE ma_ung_vien = ?", [$ho_ten, $so_dien_thoai, $ngay_sinh, $ma_ung_vien]);
$_SESSION['u']['ho_ten'] = $ho_ten;
log_act('UNG_VIEN', $ma_ung_vien, 'CAP_NHAT_THONG_TIN');

if ($hanh_dong === 'gui_xac_thuc') {
    // UC10: Kiểm tra thời gian đợt tuyển sinh đang mở
    $dot = q("SELECT * FROM DOT_TUYEN_SINH WHERE trang_thai = 'DANG_MO' ORDER BY ngay_bat_dau DESC LIMIT 1")->fetch();
    if (!$dot) {
        header('Location: ho-so.php?err=' . urlencode('Hiện không có đợt tuyển sinh nào đang mở để nộp hồ sơ.'));
        exit;
    }
    $today = date('Y-m-d');
    if ((!empty($dot['ngay_bat_dau']) && $today < $dot['ngay_bat_dau']) || (!empty($dot['ngay_ket_thuc']) && $today > $dot['ngay_ket_thuc'])) {
        header('Location: ho-so.php?err=' . urlencode('Đã hết thời hạn nộp hồ sơ của đợt ' . $dot['ten_dot'] . '.'));
        exit;
    }

    $ho_so = q("SELECT * FROM HO_SO_TUYEN_SINH WHERE ma_ung_vien = ? AND ma_dot = ?", [$ma_ung_vien, $dot['ma_dot']])->fetch();
    if (!$ho_so) {
        header('Location: ho-so.php?err=' . urlencode('Hồ sơ chưa đầy đủ: vui lòng tải lên minh chứng và đăng ký ít nhất 1 nguyện vọng trước khi nộp.'));
        exit;
    }

    // UC9: Kiểm tra tính đầy đủ hồ sơ (tối thiểu 1 minh chứng và 1 nguyện vọng)
    $soMc = (int)q("SELECT COUNT(*) FROM MINH_CHUNG WHERE ma_ho_so = ?", [$ho_so['ma_ho_so']])->fetchColumn();
    $soNv = (int)q("SELECT COUNT(*) FROM NGUYEN_VONG WHERE ma_ho_so = ?", [$ho_so['ma_ho_so']])->fetchColumn();
    if ($soMc === 0 || $soNv === 0) {
        header('Location: ho-so.php?err=' . urlencode('Hồ sơ chưa đầy đủ (cần ít nhất 1 minh chứng và 1 nguyện vọng).'));
        exit;
    }

    if (in_array($ho_so['trang_thai'], ['NHAP', 'CAN_BO_SUNG'])) {
        q("UPDATE HO_SO_TUYEN_SINH SET trang_thai = 'CHO_DUYET', ngay_nop = CURRENT_TIMESTAMP WHERE ma_ho_so = ?", [$ho_so['ma_ho_so']]);
        log_act('HO_SO_TUYEN_SINH', $ho_so['ma_ho_so'], 'CHO_DUYET', 'NOP_HO_SO');
    }

    header('Location: ho-so.php?submitted=1');
    exit;
}

header('Location: ho-so.php?saved=1');
exit;
