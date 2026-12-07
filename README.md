# quan-ly-hoc-vu-sdh
# Hệ thống Quản lý Tuyển sinh Sau đại học — Trường Đại học An Giang

## Thông Tin Chung

- **Giảng viên hướng dẫn:** Huỳnh Phước Hải
- **Phân hệ đảm nhận:** Quản lý Tuyển sinh Sau đại học
- **Organization:** DH24PM-CNPM-Nhom01
- **Repository:** quanly-tuyensinh-sdh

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

## Tài khoản mẫu (Mật khẩu chung: `123456`)
| Vai trò | Username |
|---|---|
| Quản trị viên (`ADMIN`) | `admin` |
| Nhân viên PĐT (`NHAN_VIEN_PDT`) | `pdt_nam` |
| Người có thẩm quyền (`NGUOI_CO_THAM_QUYEN`) | `bgh_huong` |
| Ứng viên (`UNG_VIEN`) | `uv_cuong` |
| Học viên (`HOC_VIEN`) | `hv_an` |

---

## Danh Sách Thành Viên & Phân Công Vai Trò

| STT | MSSV | Họ và Tên | Vai trò chính | Nhiệm vụ đảm nhận |
|---|---|----|---|---|
| 1 | DPM235454 | Nguyễn Hữu Nghĩa | Product Owner / Team Lead | Điều phối tiến độ, quản lý Sprint Backlog, phân chia task và làm việc với GVHD. |
| 2 | DPM235476 | Nguyễn Hùng Tấn | Frontend / Mobile Developers | Phát triển giao diện Web/Mobile, đảm bảo đồng bộ UI/UX. |
| 3 | DPM235485 | Nguyễn Đặng Anh Thư | Frontend / Mobile Developers | Phát triển giao diện Web/Mobile, đảm bảo đồng bộ UI/UX. |
| 4 | DPM235448 | Thái Thanh Mai | Backend Developers | Xây dựng API và xử lý Business Logic các module nghiệp vụ. |
| 5 | DPM235469 | Trần Hoài Phương | Backend Developers | Thiết kế API Core, xử lý Clean Architecture / Modular Monolith. |
| 6 | DPM235488 | Phan Thị Bảo Trân | QA / Security & Data Specialist | Thiết kế CSDL, viết Unit/Integration Tests, kiểm soát PR. |
| 7 | DPM235415 | Nguyễn Văn Hạnh | QA / Security & Data Specialist | Chuẩn hóa dữ liệu, kiểm tra bảo mật API, viết kịch bản test và kiểm thử chất lượng. |
| 8 | DPM235443 | Phùng Thị Ngọc Linh | DevOps / Cloud Engineer | Khởi tạo hạ tầng GitHub, cấu hình Docker, thiết lập CI/CD (GitHub Actions). |
