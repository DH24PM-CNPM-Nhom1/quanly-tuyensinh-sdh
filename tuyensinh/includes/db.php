<?php
session_start();

// Load .env if present (for GitHub Codespaces / local development)
$envFile = dirname(__DIR__, 2) . '/.env';
if (!file_exists($envFile)) {
    $envFile = dirname(__DIR__) . '/.env';
}
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) continue;
        [$k, $v] = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v, " \t\n\r\0\x0B\"'");
        if (getenv($k) === false) {
            putenv("$k=$v");
            $_ENV[$k] = $v;
        }
    }
}

$dbDriver = getenv('DB_DRIVER') ?: 'pgsql';
$databaseUrl = getenv('DATABASE_URL') ?: '';

try {
    if ($databaseUrl !== '') {
        $parts = parse_url($databaseUrl);
        $scheme = $parts['scheme'] ?? 'pgsql';
        $host = $parts['host'] ?? 'localhost';
        $port = $parts['port'] ?? ($scheme === 'mysql' ? 3306 : 5432);
        $dbname = ltrim($parts['path'] ?? '/postgres', '/');
        $user = urldecode($parts['user'] ?? '');
        $pass = urldecode($parts['pass'] ?? '');
        $dsn = ($scheme === 'mysql')
            ? "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4"
            : "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
    } elseif ($dbDriver === 'mysql') {
        $host = getenv('DB_HOST') ?: 'localhost';
        $port = getenv('DB_PORT') ?: '3306';
        $dbname = getenv('DB_NAME') ?: 'quan_ly_tuyen_sinh';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'vertrigo';
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    } else {
        $host = getenv('DB_HOST') ?: 'localhost';
        $port = getenv('DB_PORT') ?: '5432';
        $dbname = getenv('DB_NAME') ?: 'postgres';
        $user = getenv('DB_USER') ?: 'postgres';
        $pass = getenv('DB_PASS') ?: '';
        $sslmode = getenv('DB_SSLMODE') ?: 'require';
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=$sslmode";
    }

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_CASE => PDO::CASE_LOWER,
    ]);
} catch (Exception $x) {
    die('Không kết nối được cơ sở dữ liệu. Kiểm tra cấu hình .env / biến môi trường Supabase và đã chạy file SQL chưa. Chi tiết: ' . htmlspecialchars($x->getMessage(), ENT_QUOTES, 'UTF-8'));
}

$ROLE = [
    'UNG_VIEN' => 'uv',
    'HOC_VIEN' => 'hv',
    'NHAN_VIEN_PDT' => 'pdt',
    'NGUOI_CO_THAM_QUYEN' => 'ct',
    'ADMIN' => 'admin',
];

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function q($sql, $p = []) { global $pdo; $s = $pdo->prepare($sql); $s->execute($p); return $s; }
function guard($role) {
    global $ROLE;
    if (empty($_SESSION['u']) || !isset($ROLE[$_SESSION['u']['vai_tro']]) || $ROLE[$_SESSION['u']['vai_tro']] !== $role) {
        header('Location: ../dang-nhap.php');
        exit;
    }
}
function csrf() { if (empty($_SESSION['t'])) $_SESSION['t'] = md5(uniqid(mt_rand(), true)); return $_SESSION['t']; }
function chk() { if (!isset($_POST['t']) || $_POST['t'] !== $_SESSION['t']) { http_response_code(403); exit('Phiên không hợp lệ'); } }
function hid() { return '<input type="hidden" name="t" value="' . csrf() . '">'; }
function log_act($bang, $id, $moi, $hanhDong = 'CAP_NHAT', $cu = null) {
    $maTk = $_SESSION['u']['ma_tai_khoan'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    q(
        "INSERT INTO NHAT_KY_HE_THONG(ma_tai_khoan,hanh_dong,bang_tac_dong,ma_ban_ghi,du_lieu_cu,du_lieu_moi,dia_chi_ip,thoi_gian) VALUES(?,?,?,?,?,?,?,CURRENT_TIMESTAMP)",
        [$maTk, $hanhDong, $bang, $id, $cu, $moi, $ip]
    );
}
function next_id($table, $col, $prefix, $pad = 2) {
    $rows = q("SELECT $col AS id FROM $table WHERE $col LIKE ?", [$prefix . '%'])->fetchAll();
    $max = 0;
    $len = strlen($prefix);
    foreach ($rows as $r) {
        $num = (int)substr($r['id'], $len);
        if ($num > $max) $max = $num;
    }
    return $prefix . str_pad((string)($max + 1), $pad, '0', STR_PAD_LEFT);
}
function badge($k) {
    $m = [
        'NHAP' => ['Nháp', ''],
        'CHO_DUYET' => ['Chờ duyệt', 'b-warn'],
        'CAN_BO_SUNG' => ['Cần bổ sung', 'b-info'],
        'DA_DUYET' => ['Đã duyệt', 'b-ok'],
        'TRUNG_TUYEN' => ['Trúng tuyển', 'b-ok'],
        'KHONG_TRUNG_TUYEN' => ['Không trúng tuyển', 'b-bad'],
        'DA_XAC_NHAN_NHAP_HOC' => ['Đã nhập học', 'b-ok'],
        'DA_XAC_THUC_THU_CONG' => ['Hợp lệ', 'b-ok'],
        'KHONG_HOP_LE' => ['Không hợp lệ', 'b-bad'],
        'CAN_KIEM_TRA_THU_CONG' => ['Chờ kiểm tra', 'b-warn'],
        'CHUA_XAC_THUC' => ['Chưa xác thực', ''],
        'DU_THAO' => ['Dự thảo', ''],
        'CHO_PHE_DUYET' => ['Chờ phê duyệt', 'b-warn'],
        'DA_PHE_DUYET' => ['Đã phê duyệt', 'b-ok'],
        'DANG_MO' => ['Đang mở', 'b-ok'],
        'CHUA_MO' => ['Chưa mở', ''],
        'DA_DONG' => ['Đã đóng', 'b-bad'],
        'HOAT_DONG' => ['Hoạt động', 'b-ok'],
        'CHUA_KICH_HOAT' => ['Chưa kích hoạt', 'b-warn'],
        'BI_KHOA' => ['Bị khóa', 'b-bad'],
        'UNG_VIEN' => ['Ứng viên', 'b-info'],
        'HOC_VIEN' => ['Học viên', 'b-ok'],
        'NHAN_VIEN_PDT' => ['Nhân viên PĐT', 'b-warn'],
        'NGUOI_CO_THAM_QUYEN' => ['Người có thẩm quyền', 'b-warn'],
        'ADMIN' => ['Quản trị viên', 'b-bad'],
    ];
    $v = isset($m[$k]) ? $m[$k] : [$k, ''];
    return '<span class="badge ' . $v[1] . '">' . e($v[0]) . '</span>';
}
