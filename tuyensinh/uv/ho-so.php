<?php
$base = '../';
$role = 'uv';
$active = 'ho-so.php';
$title = 'Hồ sơ của tôi';
require '../includes/db.php';
guard('uv');

$ma_tai_khoan = $_SESSION['u']['ma_tai_khoan'] ?? '';
$uv = q("SELECT u.*, t.username FROM UNG_VIEN u JOIN TAI_KHOAN t ON u.ma_tai_khoan = t.ma_tai_khoan WHERE u.ma_tai_khoan = ?", [$ma_tai_khoan])->fetch();
if (!$uv) {
    $uv = ['ma_ung_vien' => '', 'ho_ten' => '', 'ngay_sinh' => '', 'email' => '', 'so_dien_thoai' => ''];
}

$dotMo = q("SELECT * FROM DOT_TUYEN_SINH WHERE trang_thai = 'DANG_MO' ORDER BY ngay_bat_dau DESC LIMIT 1")->fetch();
$ho_so = null;
if ($dotMo && $uv['ma_ung_vien']) {
    $ho_so = q("SELECT * FROM HO_SO_TUYEN_SINH WHERE ma_ung_vien = ? AND ma_dot = ?", [$uv['ma_ung_vien'], $dotMo['ma_dot']])->fetch();
}
if (!$ho_so && $uv['ma_ung_vien']) {
    $ho_so = q("SELECT h.*, d.ten_dot FROM HO_SO_TUYEN_SINH h JOIN DOT_TUYEN_SINH d ON d.ma_dot = h.ma_dot WHERE h.ma_ung_vien = ? ORDER BY h.ngay_tao DESC LIMIT 1", [$uv['ma_ung_vien']])->fetch();
}

$trang_thai_hs = $ho_so['trang_thai'] ?? 'NHAP';
$sub = $dotMo ? $dotMo['ten_dot'] : ($ho_so['ten_dot'] ?? 'Chưa có đợt tuyển sinh đang mở');

// Xóa minh chứng
if (isset($_GET['action']) && $_GET['action'] === 'xoa_mc' && isset($_GET['id']) && $ho_so) {
    $ma_mc_xoa = $_GET['id'];
    $mc_can_xoa = q("SELECT * FROM MINH_CHUNG WHERE ma_minh_chung = ? AND ma_ho_so = ?", [$ma_mc_xoa, $ho_so['ma_ho_so']])->fetch();
    if ($mc_can_xoa) {
        if ($mc_can_xoa['trang_thai'] !== 'DA_XAC_THUC_THU_CONG') {
            $file_path = '../' . $mc_can_xoa['duong_dan_file'];
            if (!empty($mc_can_xoa['duong_dan_file']) && file_exists($file_path)) {
                @unlink($file_path);
            }
            q("DELETE FROM MINH_CHUNG WHERE ma_minh_chung = ? AND ma_ho_so = ?", [$ma_mc_xoa, $ho_so['ma_ho_so']]);
            header("Location: ho-so.php?del_ok=1");
            exit;
        } else {
            header("Location: ho-so.php?err=" . urlencode("Minh chứng đã được Phòng Đào tạo xác thực, không thể xóa!"));
            exit;
        }
    }
}

$danh_sach_mc = $ho_so ? q("SELECT * FROM MINH_CHUNG WHERE ma_ho_so = ?", [$ho_so['ma_ho_so']])->fetchAll() : [];
$so_nv = $ho_so ? (int)q("SELECT COUNT(*) FROM NGUYEN_VONG WHERE ma_ho_so = ?", [$ho_so['ma_ho_so']])->fetchColumn() : 0;
$thong_bao = q("SELECT * FROM THONG_BAO WHERE ma_tai_khoan = ? ORDER BY ngay_gui DESC LIMIT 5", [$ma_tai_khoan])->fetchAll();

include '../includes/header.php';
?>

<div class="steps">
    <div class="done">Tạo hồ sơ</div>
    <div class="<?= !empty($danh_sach_mc) ? 'done' : 'now' ?>">Tải minh chứng</div>
    <div class="<?= $so_nv > 0 ? 'done' : '' ?>">Đăng ký nguyện vọng</div>
    <div class="<?= in_array($trang_thai_hs, ['CHO_DUYET', 'DA_DUYET', 'TRUNG_TUYEN', 'DA_XAC_NHAN_NHAP_HOC']) ? 'done' : ($trang_thai_hs === 'CAN_BO_SUNG' ? 'now' : '') ?>">Xét duyệt</div>
    <div class="<?= $trang_thai_hs === 'DA_XAC_NHAN_NHAP_HOC' ? 'done' : '' ?>">Nhập học</div>
</div>

<?php if (isset($_GET['err'])): ?>
    <div class="note" style="border-color:var(--bad);background:#FDE7E5;color:var(--bad)"><?= e($_GET['err']) ?></div>
<?php endif; ?>
<?php if (isset($_GET['saved'])): ?>
    <div class="note">Đã lưu thông tin hồ sơ.</div>
<?php endif; ?>
<?php if (isset($_GET['submitted'])): ?>
    <div class="note">Đã nộp hồ sơ thành công! Hồ sơ đang chờ Phòng Đào tạo xét duyệt.</div>
<?php endif; ?>
<?php if ($ho_so && in_array($trang_thai_hs, ['CAN_BO_SUNG', 'KHONG_TRUNG_TUYEN']) && !empty($ho_so['ghi_chu'])): ?>
    <div class="note" style="border-color:var(--bad);background:#FDE7E5;color:var(--bad)">
        <b>Ghi chú từ Phòng Đào tạo:</b> <?= e($ho_so['ghi_chu']) ?>
    </div>
<?php endif; ?>

<?php if ($thong_bao): ?>
<div class="card">
    <h2>Thông báo mới</h2>
    <?php foreach ($thong_bao as $tb): ?>
        <div class="msg"><b><?= e($tb['tieu_de']) ?></b><br><?= e($tb['noi_dung']) ?><br><small><?= e($tb['ngay_gui']) ?></small></div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="card">
    <h2>Thông tin cá nhân <?= badge($trang_thai_hs) ?></h2>
    <form method="post" action="xu-ly-cap-nhat-ho-so.php" class="form">
        <?= hid() ?>
        <div>
            <label>Họ và tên</label>
            <input type="text" name="ho_ten" value="<?= e($uv['ho_ten']) ?>" required>
        </div>
        <div>
            <label>Ngày sinh</label>
            <input type="date" name="ngay_sinh" value="<?= e($uv['ngay_sinh'] ?? '') ?>" required>
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" value="<?= e($uv['email'] ?? $uv['username']) ?>" readonly style="background:#f9f9f9; color:#666;">
        </div>
        <div>
            <label>Số điện thoại</label>
            <input type="text" name="so_dien_thoai" value="<?= e($uv['so_dien_thoai'] ?? '') ?>" required>
        </div>
        <p class="full">
            <button type="submit" name="hanh_dong" value="luu_nhap" class="btn ghost">Lưu nháp</button>
            <?php if (in_array($trang_thai_hs, ['NHAP', 'CAN_BO_SUNG'])): ?>
                <button type="submit" name="hanh_dong" value="gui_xac_thuc" class="btn" style="margin-left:8px;">Nộp hồ sơ xác thực</button>
            <?php endif; ?>
        </p>
    </form>
</div>

<div class="card">
    <h2>Minh chứng</h2>
    <?php if (isset($_GET['success'])): ?>
        <div class="note" style="margin-bottom:15px;">Tải lên minh chứng thành công!</div>
    <?php endif; ?>
    <?php if (isset($_GET['del_ok'])): ?>
        <div class="note" style="margin-bottom:15px;">Đã xóa minh chứng thành công!</div>
    <?php endif; ?>

    <?php if (empty($danh_sach_mc)): ?>
        <p style="color:#666; font-style:italic; margin-bottom:15px;">Chưa có minh chứng nào được tải lên.</p>
    <?php else: ?>
        <?php foreach ($danh_sach_mc as $mc): ?>
            <div class="file" style="display:flex; justify-content:space-between; align-items:center;">
                <span>
                    <a href="../<?= e($mc['duong_dan_file']) ?>" target="_blank" style="text-decoration:none; color:inherit;">
                        <?= e($mc['ten_file']) ?>
                    </a>
                    <small class="sub">(<?= e($mc['kich_thuoc']) ?> MB - Loại: <?= e($mc['loai']) ?>)</small>
                </span>
                <span style="display:flex; align-items:center; gap:10px;">
                    <?= badge($mc['trang_thai']) ?>
                    <?php if ($mc['trang_thai'] !== 'DA_XAC_THUC_THU_CONG'): ?>
                        <a href="ho-so.php?action=xoa_mc&id=<?= urlencode($mc['ma_minh_chung']) ?>"
                           onclick="return confirm('Bạn có chắc chắn muốn xóa file minh chứng này không?');"
                           style="color:#d93025; text-decoration:none; font-size:13px; font-weight:bold; padding:2px 6px; border:1px solid #f5c2c7; background:#f8d7da; border-radius:4px;">
                           ✕ Xóa
                        </a>
                    <?php endif; ?>
                </span>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (in_array($trang_thai_hs, ['NHAP', 'CAN_BO_SUNG'])): ?>
    <form action="xu-ly-upload-minh-chung.php" method="post" enctype="multipart/form-data" style="margin-top: 20px; border-top: 1px dashed #ddd; padding-top: 15px;">
        <?= hid() ?>
        <div style="display: flex; gap: 15px; margin-bottom: 15px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Loại minh chứng</label>
                <select name="loai" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                    <option value="VAN_BANG">Văn bằng</option>
                    <option value="BANG_DIEM">Bảng điểm</option>
                    <option value="CHUNG_CHI_NGOAI_NGU">Chứng chỉ ngoại ngữ</option>
                    <option value="KHAC">Khác</option>
                </select>
            </div>
            <div style="flex: 2; min-width: 250px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Chọn file (PDF, JPG, PNG - tối đa 10MB)</label>
                <input type="file" name="file_minh_chung" accept=".pdf, .jpg, .jpeg, .png" required style="width:100%;">
            </div>
        </div>
        <button type="submit" class="btn ghost" style="cursor:pointer;">Tải lên minh chứng</button>
    </form>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
