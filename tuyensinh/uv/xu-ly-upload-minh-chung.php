<?php
require '../includes/db.php';
guard('uv');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ho-so.php');
    exit;
}

chk();
$ma_ung_vien = $_SESSION['u']['ma_uv'] ?? '';
$loai = $_POST['loai'] ?? 'KHAC';

if ($ma_ung_vien === '') {
    header('Location: ho-so.php?err=' . urlencode('Không tìm thấy thông tin ứng viên.'));
    exit;
}

$dot = q("SELECT ma_dot FROM DOT_TUYEN_SINH WHERE trang_thai = 'DANG_MO' ORDER BY ngay_bat_dau DESC LIMIT 1")->fetch();
if (!$dot) {
    header('Location: ho-so.php?err=' . urlencode('Hiện không có đợt tuyển sinh nào đang mở.'));
    exit;
}
$ma_dot = $dot['ma_dot'];

$ho_so = q("SELECT ma_ho_so, trang_thai FROM HO_SO_TUYEN_SINH WHERE ma_ung_vien = ? AND ma_dot = ?", [$ma_ung_vien, $ma_dot])->fetch();
if (!$ho_so) {
    $ma_ho_so = next_id('HO_SO_TUYEN_SINH', 'ma_ho_so', 'HS');
    q("INSERT INTO HO_SO_TUYEN_SINH (ma_ho_so, ma_ung_vien, ma_dot, trang_thai, ngay_tao) VALUES (?, ?, ?, 'NHAP', CURRENT_TIMESTAMP)",
      [$ma_ho_so, $ma_ung_vien, $ma_dot]);
} else {
    $ma_ho_so = $ho_so['ma_ho_so'];
}

if (isset($_FILES['file_minh_chung']) && $_FILES['file_minh_chung']['error'] === UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['file_minh_chung']['tmp_name'];
    $file_name = $_FILES['file_minh_chung']['name'];
    $file_size = $_FILES['file_minh_chung']['size'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allowed_exts = ['pdf', 'jpg', 'jpeg', 'png'];
    if (!in_array($file_ext, $allowed_exts)) {
        header('Location: ho-so.php?err=' . urlencode('Chỉ chấp nhận file định dạng PDF, JPG, JPEG hoặc PNG.'));
        exit;
    }

    if ($file_size > 10 * 1024 * 1024) {
        header('Location: ho-so.php?err=' . urlencode('Dung lượng file vượt quá giới hạn 10 MB.'));
        exit;
    }

    $upload_dir = '../uploads/' . date('Y/m') . '/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $new_file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file_name);
    $dest_path = $upload_dir . $new_file_name;
    $duong_dan_db = 'uploads/' . date('Y/m') . '/' . $new_file_name;

    if (move_uploaded_file($file_tmp, $dest_path)) {
        $kich_thuoc_mb = round($file_size / (1024 * 1024), 2);
        $ma_minh_chung = next_id('MINH_CHUNG', 'ma_minh_chung', 'MC');
        q(
            "INSERT INTO MINH_CHUNG (ma_minh_chung, ma_ho_so, loai, ten_file, duong_dan_file, dinh_dang_file, kich_thuoc, trang_thai) VALUES (?, ?, ?, ?, ?, ?, ?, 'CHUA_XAC_THUC')",
            [$ma_minh_chung, $ma_ho_so, $loai, $file_name, $duong_dan_db, strtoupper($file_ext), $kich_thuoc_mb]
        );
        header('Location: ho-so.php?success=1');
        exit;
    }
    header('Location: ho-so.php?err=' . urlencode('Không thể lưu file tải lên. Vui lòng thử lại.'));
    exit;
}

header('Location: ho-so.php?err=' . urlencode('Vui lòng chọn file minh chứng hợp lệ.'));
exit;
