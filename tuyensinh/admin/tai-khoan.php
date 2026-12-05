<?php
$base = '../';
$role = 'admin';
$active = 'tai-khoan.php';
require '../includes/db.php';
guard('admin');

$ROLES = [
    'UNG_VIEN' => 'Ứng viên',
    'HOC_VIEN' => 'Học viên',
    'NHAN_VIEN_PDT' => 'Nhân viên Phòng Đào tạo',
    'NGUOI_CO_THAM_QUYEN' => 'Người có thẩm quyền',
    'ADMIN' => 'Quản trị viên',
];
$STATUSES = [
    'HOAT_DONG' => 'Hoạt động',
    'CHUA_KICH_HOAT' => 'Chưa kích hoạt',
    'BI_KHOA' => 'Bị khóa',
];

function ensure_profile($maTk, $newRole, $hoTen, $email) {
    if ($newRole === 'NHAN_VIEN_PDT') {
        $exists = q("SELECT ma_nhan_vien FROM NHAN_VIEN_PDT WHERE ma_tai_khoan = ?", [$maTk])->fetch();
        if (!$exists) {
            $id = next_id('NHAN_VIEN_PDT', 'ma_nhan_vien', 'NV');
            q("INSERT INTO NHAN_VIEN_PDT (ma_nhan_vien, ma_tai_khoan, ho_ten, email, chuc_vu) VALUES (?, ?, ?, ?, ?)",
              [$id, $maTk, $hoTen, $email, 'Chuyên viên Tuyển sinh']);
        }
    } elseif ($newRole === 'NGUOI_CO_THAM_QUYEN') {
        $exists = q("SELECT ma_nguoi_duyet FROM NGUOI_CO_THAM_QUYEN WHERE ma_tai_khoan = ?", [$maTk])->fetch();
        if (!$exists) {
            $id = next_id('NGUOI_CO_THAM_QUYEN', 'ma_nguoi_duyet', 'NQ');
            q("INSERT INTO NGUOI_CO_THAM_QUYEN (ma_nguoi_duyet, ma_tai_khoan, ho_ten, email, chuc_danh) VALUES (?, ?, ?, ?, ?)",
              [$id, $maTk, $hoTen, $email, 'Thành viên Hội đồng']);
        }
    } elseif ($newRole === 'UNG_VIEN') {
        $exists = q("SELECT ma_ung_vien FROM UNG_VIEN WHERE ma_tai_khoan = ?", [$maTk])->fetch();
        if (!$exists) {
            $id = next_id('UNG_VIEN', 'ma_ung_vien', 'UV');
            q("INSERT INTO UNG_VIEN (ma_ung_vien, ma_tai_khoan, ho_ten, email, ngay_dang_ky) VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)",
              [$id, $maTk, $hoTen, $email]);
        }
    } elseif ($newRole === 'HOC_VIEN') {
        $exists = q("SELECT ma_hoc_vien FROM HOC_VIEN WHERE ma_tai_khoan = ?", [$maTk])->fetch();
        if (!$exists) {
            $ct = q("SELECT ma_chuong_trinh FROM CHUONG_TRINH_DAO_TAO LIMIT 1")->fetchColumn();
            if ($ct) {
                $id = next_id('HOC_VIEN', 'ma_hoc_vien', 'HV' . date('Y'), 3);
                $uvId = q("SELECT ma_ung_vien FROM UNG_VIEN WHERE ma_tai_khoan = ?", [$maTk])->fetchColumn() ?: null;
                q("INSERT INTO HOC_VIEN (ma_hoc_vien, ma_tai_khoan, ma_ung_vien, ma_chuong_trinh, ho_ten, email, ngay_nhap_hoc) VALUES (?, ?, ?, ?, ?, ?, CURRENT_DATE)",
                  [$id, $maTk, $uvId, $ct, $hoTen, $email]);
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    chk();
    $act = $_POST['act'] ?? '';

    if ($act === 'update_role') {
        $maTk = $_POST['ma_tai_khoan'] ?? '';
        $newRole = $_POST['vai_tro'] ?? '';
        $newStatus = $_POST['trang_thai'] ?? '';
        $cur = q("SELECT t.*, COALESCE(n.ho_ten, c.ho_ten, v.ho_ten, h.ho_ten, t.username) ho_ten,
                         COALESCE(n.email, c.email, v.email, h.email, t.username) email
                  FROM TAI_KHOAN t
                  LEFT JOIN NHAN_VIEN_PDT n ON n.ma_tai_khoan = t.ma_tai_khoan
                  LEFT JOIN NGUOI_CO_THAM_QUYEN c ON c.ma_tai_khoan = t.ma_tai_khoan
                  LEFT JOIN UNG_VIEN v ON v.ma_tai_khoan = t.ma_tai_khoan
                  LEFT JOIN HOC_VIEN h ON h.ma_tai_khoan = t.ma_tai_khoan
                  WHERE t.ma_tai_khoan = ?", [$maTk])->fetch();

        if (!$cur || !isset($ROLES[$newRole]) || !isset($STATUSES[$newStatus])) {
            $_SESSION['f'] = ['bad', 'Dữ liệu cập nhật không hợp lệ.'];
        } elseif ($maTk === $_SESSION['u']['ma_tai_khoan'] && ($newRole !== 'ADMIN' || $newStatus !== 'HOAT_DONG')) {
            $_SESSION['f'] = ['bad', 'Không thể tự hạ quyền hoặc khóa tài khoản Admin đang đăng nhập.'];
        } else {
            $pdo->beginTransaction();
            q("UPDATE TAI_KHOAN SET vai_tro = ?, trang_thai = ? WHERE ma_tai_khoan = ?", [$newRole, $newStatus, $maTk]);
            ensure_profile($maTk, $newRole, $cur['ho_ten'], $cur['email']);
            $pdo->commit();
            log_act('TAI_KHOAN', $maTk, json_encode(['vai_tro' => $newRole, 'trang_thai' => $newStatus]), 'DOI_QUYEN', json_encode(['vai_tro' => $cur['vai_tro'], 'trang_thai' => $cur['trang_thai']]));
            $_SESSION['f'] = ['ok', 'Đã cập nhật quyền/trạng thái cho tài khoản ' . $cur['username'] . '.'];
        }
    } elseif ($act === 'reset_pass') {
        $maTk = $_POST['ma_tai_khoan'] ?? '';
        $hash = password_hash('123456', PASSWORD_BCRYPT);
        q("UPDATE TAI_KHOAN SET mat_khau_ma_hoa = ? WHERE ma_tai_khoan = ?", [$hash, $maTk]);
        log_act('TAI_KHOAN', $maTk, 'DAT_LAI_MAT_KHAU');
        $_SESSION['f'] = ['ok', 'Đã đặt lại mật khẩu tài khoản ' . $maTk . ' về 123456.'];
    } elseif ($act === 'create') {
        $username = trim($_POST['username'] ?? '');
        $hoTen = trim($_POST['ho_ten'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $vaiTro = $_POST['vai_tro'] ?? 'UNG_VIEN';
        $pass = $_POST['password'] ?? '123456';
        if ($username === '' || $hoTen === '' || !isset($ROLES[$vaiTro])) {
            $_SESSION['f'] = ['bad', 'Vui lòng nhập đầy đủ tên đăng nhập, họ tên và vai trò.'];
        } elseif (q("SELECT 1 FROM TAI_KHOAN WHERE username = ?", [$username])->fetch()) {
            $_SESSION['f'] = ['bad', 'Tên đăng nhập đã tồn tại.'];
        } else {
            $pdo->beginTransaction();
            $maTk = next_id('TAI_KHOAN', 'ma_tai_khoan', 'TK');
            q("INSERT INTO TAI_KHOAN (ma_tai_khoan, username, mat_khau_ma_hoa, vai_tro, trang_thai) VALUES (?, ?, ?, ?, 'HOAT_DONG')",
              [$maTk, $username, password_hash($pass, PASSWORD_BCRYPT), $vaiTro]);
            ensure_profile($maTk, $vaiTro, $hoTen, $email ?: $username);
            $pdo->commit();
            log_act('TAI_KHOAN', $maTk, $vaiTro, 'TAO_TAI_KHAOAN');
            $_SESSION['f'] = ['ok', 'Đã tạo tài khoản ' . $username . ' (' . $ROLES[$vaiTro] . ').'];
        }
    }
    header('Location: tai-khoan.php');
    exit;
}

$fRole = $_GET['role'] ?? '';
$fStatus = $_GET['st'] ?? '';
$qKey = trim($_GET['k'] ?? '');

$rows = q(
    "SELECT t.ma_tai_khoan, t.username, t.vai_tro, t.trang_thai,
            COALESCE(n.ho_ten, c.ho_ten, v.ho_ten, h.ho_ten, t.username) AS ho_ten,
            COALESCE(n.email, c.email, v.email, h.email, '') AS email
     FROM TAI_KHOAN t
     LEFT JOIN NHAN_VIEN_PDT n ON n.ma_tai_khoan = t.ma_tai_khoan
     LEFT JOIN NGUOI_CO_THAM_QUYEN c ON c.ma_tai_khoan = t.ma_tai_khoan
     LEFT JOIN UNG_VIEN v ON v.ma_tai_khoan = t.ma_tai_khoan
     LEFT JOIN HOC_VIEN h ON h.ma_tai_khoan = t.ma_tai_khoan
     WHERE (? = '' OR t.vai_tro = ?)
       AND (? = '' OR t.trang_thai = ?)
       AND (? = '' OR LOWER(t.username) LIKE LOWER(?) OR LOWER(COALESCE(n.ho_ten, c.ho_ten, v.ho_ten, h.ho_ten, '')) LIKE LOWER(?))
     ORDER BY t.ma_tai_khoan",
    [$fRole, $fRole, $fStatus, $fStatus, $qKey, "%$qKey%", "%$qKey%"]
)->fetchAll();

$title = 'Quản lý tài khoản & Phân quyền';
$sub = 'Thay đổi vai trò, trạng thái hoạt động và tạo tài khoản hệ thống';
include '../includes/header.php';

if (!empty($_SESSION['f'])) {
    $f = $_SESSION['f'];
    unset($_SESSION['f']);
    echo '<div class="note"' . ($f[0] === 'bad' ? ' style="border-color:var(--bad);background:#FDE7E5;color:var(--bad)"' : '') . '>' . e($f[1]) . '</div>';
}
?>

<div class="card">
  <h2>Tạo tài khoản mới</h2>
  <form method="post" class="form">
    <?= hid() ?>
    <input type="hidden" name="act" value="create">
    <div><label>Tên đăng nhập *</label><input name="username" required placeholder="vd: pdt_lan2"></div>
    <div><label>Họ và tên *</label><input name="ho_ten" required placeholder="Nguyễn Văn A"></div>
    <div><label>Email</label><input type="email" name="email" placeholder="email@truong.edu.vn"></div>
    <div><label>Vai trò *</label>
      <select name="vai_tro">
        <?php foreach ($ROLES as $k => $v): ?>
          <option value="<?= e($k) ?>"><?= e($v) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div><label>Mật khẩu mặc định</label><input name="password" value="123456" required></div>
    <div style="display:flex;align-items:flex-end"><button class="btn">Tạo tài khoản</button></div>
  </form>
</div>

<div class="card wrap">
  <h2>Danh sách tài khoản (<?= count($rows) ?>)</h2>
  <form method="get" class="filter">
    <select name="role">
      <option value="">Tất cả vai trò</option>
      <?php foreach ($ROLES as $k => $v): ?>
        <option value="<?= e($k) ?>" <?= $fRole === $k ? 'selected' : '' ?>><?= e($v) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="st">
      <option value="">Tất cả trạng thái</option>
      <?php foreach ($STATUSES as $k => $v): ?>
        <option value="<?= e($k) ?>" <?= $fStatus === $k ? 'selected' : '' ?>><?= e($v) ?></option>
      <?php endforeach; ?>
    </select>
    <input name="k" value="<?= e($qKey) ?>" placeholder="Tìm username hoặc họ tên">
    <button class="btn">Lọc</button>
  </form>

  <table>
    <tr>
      <th>Mã TK</th>
      <th>Username</th>
      <th>Họ và tên</th>
      <th>Quyền hiện tại</th>
      <th>Cập nhật quyền & Trạng thái</th>
      <th>Khác</th>
    </tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><b><?= e($r['ma_tai_khoan']) ?></b></td>
        <td><?= e($r['username']) ?><?= $r['email'] ? '<br><small class="sub">' . e($r['email']) . '</small>' : '' ?></td>
        <td><?= e($r['ho_ten']) ?></td>
        <td><?= badge($r['vai_tro']) ?><br><?= badge($r['trang_thai']) ?></td>
        <td>
          <form method="post" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
            <?= hid() ?>
            <input type="hidden" name="act" value="update_role">
            <input type="hidden" name="ma_tai_khoan" value="<?= e($r['ma_tai_khoan']) ?>">
            <select name="vai_tro" style="width:auto">
              <?php foreach ($ROLES as $k => $v): ?>
                <option value="<?= e($k) ?>" <?= $r['vai_tro'] === $k ? 'selected' : '' ?>><?= e($v) ?></option>
              <?php endforeach; ?>
            </select>
            <select name="trang_thai" style="width:auto">
              <?php foreach ($STATUSES as $k => $v): ?>
                <option value="<?= e($k) ?>" <?= $r['trang_thai'] === $k ? 'selected' : '' ?>><?= e($v) ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn sm">Lưu</button>
          </form>
        </td>
        <td>
          <form method="post" onsubmit="return confirm('Đặt lại mật khẩu của <?= e($r['username']) ?> về 123456?')">
            <?= hid() ?>
            <input type="hidden" name="act" value="reset_pass">
            <input type="hidden" name="ma_tai_khoan" value="<?= e($r['ma_tai_khoan']) ?>">
            <button class="btn ghost sm">Reset MK</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>

<?php include '../includes/footer.php'; ?>
