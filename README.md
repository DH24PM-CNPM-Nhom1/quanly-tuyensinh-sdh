# Hệ thống Quản lý Tuyển sinh Sau đại học — Trường Đại học An Giang (Nhóm 1)

## 1. Import CSDL lên Supabase (PostgreSQL)
1. Mở project của bạn trên [Supabase Dashboard](https://supabase.com/dashboard).
2. Ở menu bên trái, chọn **SQL Editor** → **+ New query**.
3. Mở file `quan_ly_tuyen_sinh_supabase.sql`, copy toàn bộ nội dung dán vào SQL Editor và bấm **Run**.

## 2. Lấy chuỗi kết nối Database trên Supabase
1. Trên thanh công cụ phía trên của Supabase Dashboard, bấm nút **Connect** (hoặc vào **Project Settings → Database**).
2. Chọn mục **Connection string**, chuyển **Method** sang **Session pooler** (hoặc **Transaction pooler**) để dùng IPv4 ổn định trên GitHub Codespaces.
3. Copy thông số `host`, `port`, `user`, `password`, `dbname` (hoặc `URI`).

## 3. Chạy trên GitHub Codespaces
1. Push toàn bộ thư mục này lên repository GitHub của nhóm.
2. Thêm giảng viên hướng dẫn vào repo để đánh giá:
   - Vào **Settings → Collaborators → Add people** → nhập email: `hphai.online@gmail.com`.
3. Mở **Code → Codespaces → Create codespace on main**.
4. Trong Codespaces, tạo file `.env` từ mẫu `.env.example`:
   ```bash
   cp .env.example .env
   ```
   Sau đó mở `.env` và điền thông tin kết nối Supabase của bạn (hoặc thêm các biến này vào **GitHub Repo → Settings → Secrets and variables → Codespaces**).
5. Codespaces sẽ tự động cài PHP 8.2 + `pdo_pgsql` và chạy server tại cổng `8000` (hoặc chạy thủ công: `php -S 0.0.0.0:8000 -t tuyensinh`).

## 4. Tài khoản mẫu (Mật khẩu chung: `123456`)
| Vai trò | Username | Chức năng chính |
|---|---|---|
| Quản trị viên (`ADMIN`) | `admin` | Quản lý tài khoản, đổi quyền (`vai_tro`), khóa/mở khóa, reset mật khẩu |
| Nhân viên PĐT (`NHAN_VIEN_PDT`) | `pdt_nam` | Duyệt hồ sơ, quản lý đợt tuyển sinh, lập danh sách, phân lớp, thống kê & xuất báo cáo |
| Người có thẩm quyền (`NGUOI_CO_THAM_QUYEN`) | `bgh_huong` | Phê duyệt / từ chối danh sách trúng tuyển |
| Ứng viên (`UNG_VIEN`) | `uv_cuong` | Cập nhật hồ sơ, tải minh chứng, đăng ký nguyện vọng, nộp hồ sơ, xác nhận nhập học |
| Học viên (`HOC_VIEN`) | `hv_an` | Xem hồ sơ học viên, chương trình đào tạo, tiến độ, thông báo |
