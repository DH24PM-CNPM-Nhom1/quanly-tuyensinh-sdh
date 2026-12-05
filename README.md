# Hệ thống Quản lý Tuyển sinh Sau đại học — Trường Đại học An Giang

Đồ án Phân hệ Quản lý Tuyển sinh Sau đại học (Nhóm 1), xây dựng theo tài liệu Đặc tả Yêu cầu Phần mềm (SRS) và các sơ đồ PlantUML (Use Case, Class, DFD Mức 0/1, ERD).

## Công nghệ sử dụng
- **Backend / Web**: PHP 8.2 (PDO PostgreSQL)
- **Cơ sở dữ liệu**: PostgreSQL (Supabase)
- **Môi trường chạy**: GitHub Codespaces (`.devcontainer`)

## Chức năng chính
- **Quản trị viên (`ADMIN`)**: Quản lý tài khoản, phân quyền (`vai_tro`), khóa/mở khóa tài khoản, đặt lại mật khẩu.
- **Ứng viên (`UNG_VIEN`)**: Đăng ký & kích hoạt tài khoản, cập nhật hồ sơ, tải lên minh chứng, đăng ký nguyện vọng, nộp hồ sơ xét tuyển, xác nhận nhập học.
- **Nhân viên Phòng Đào tạo (`NHAN_VIEN_PDT`)**: Quản lý đợt tuyển sinh, kiểm tra minh chứng & duyệt hồ sơ, lập danh sách trúng tuyển theo chỉ tiêu, gửi giấy báo, phân lớp học viên, thống kê & xuất báo cáo tuyển sinh (CSV/PDF).
- **Người có thẩm quyền (`NGUOI_CO_THAM_QUYEN`)**: Xem xét và phê duyệt / từ chối danh sách trúng tuyển.
- **Học viên (`HOC_VIEN`)**: Xem hồ sơ học viên, chương trình đào tạo, tiến độ học tập và thông báo.

## Hướng dẫn chạy trên GitHub Codespaces
1. Cấu hình biến môi trường `DATABASE_URL` (PostgreSQL / Supabase) trong Codespaces Secrets hoặc file `.env`.
2. Khởi chạy máy chủ web PHP tại cổng `8000`:
   ```bash
   php -S 0.0.0.0:8000 -t tuyensinh
   ```

## Tài khoản mẫu (Mật khẩu chung: `123456`)
| Vai trò | Username |
|---|---|
| Quản trị viên (`ADMIN`) | `admin` |
| Nhân viên PĐT (`NHAN_VIEN_PDT`) | `pdt_nam` |
| Người có thẩm quyền (`NGUOI_CO_THAM_QUYEN`) | `bgh_huong` |
| Ứng viên (`UNG_VIEN`) | `uv_cuong` |
| Học viên (`HOC_VIEN`) | `hv_an` |
