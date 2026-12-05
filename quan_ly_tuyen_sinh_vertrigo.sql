-- ============================================================
-- CSDL Quản lý Tuyển sinh Sau đại học - Trường Đại học An Giang
-- Chạy trên VertrigoServ (MySQL + phpMyAdmin)
-- Cách dùng: phpMyAdmin > Import > chọn file này (hoặc dán vào tab SQL)
-- Mật khẩu của TẤT CẢ tài khoản mẫu: 123456 (băm bcrypt, dùng password_verify() trong PHP)
-- ============================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS quan_ly_tuyen_sinh CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quan_ly_tuyen_sinh;

DROP TABLE IF EXISTS NHAT_KY_HE_THONG, THONG_BAO, GIAY_BAO_TRUNG_TUYEN, HOC_VIEN, LOP_HANH_CHINH,
  NGUYEN_VONG, MINH_CHUNG, HO_SO_TUYEN_SINH, DANH_SACH_TRUNG_TUYEN, CHUONG_TRINH_DAO_TAO,
  DOT_NGANH, NGANH_DAO_TAO, DOT_TUYEN_SINH, UNG_VIEN, NGUOI_CO_THAM_QUYEN, NHAN_VIEN_PDT, TAI_KHOAN;

-- ============================================================
-- 1. TẠO BẢNG
-- vai_tro: UNG_VIEN | HOC_VIEN | NHAN_VIEN_PDT | NGUOI_CO_THAM_QUYEN
-- trang_thai tài khoản: CHUA_KICH_HOAT | HOAT_DONG | BI_KHOA
-- ============================================================
CREATE TABLE TAI_KHOAN (
  ma_tai_khoan VARCHAR(20) PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  mat_khau_ma_hoa VARCHAR(255) NOT NULL,
  vai_tro VARCHAR(30) NOT NULL,
  trang_thai VARCHAR(20) NOT NULL DEFAULT 'CHUA_KICH_HOAT',
  token_kich_hoat VARCHAR(100) NULL,
  han_token DATETIME NULL
) ENGINE=InnoDB;
ALTER TABLE TAI_KHOAN MODIFY COLUMN username VARCHAR(255);
CREATE TABLE NHAN_VIEN_PDT (
  ma_nhan_vien VARCHAR(20) PRIMARY KEY,
  ma_tai_khoan VARCHAR(20) NOT NULL UNIQUE,
  ho_ten VARCHAR(100) NOT NULL,
  email VARCHAR(100), so_dien_thoai VARCHAR(15), chuc_vu VARCHAR(80),
  FOREIGN KEY (ma_tai_khoan) REFERENCES TAI_KHOAN(ma_tai_khoan)
) ENGINE=InnoDB;

CREATE TABLE NGUOI_CO_THAM_QUYEN (
  ma_nguoi_duyet VARCHAR(20) PRIMARY KEY,
  ma_tai_khoan VARCHAR(20) NOT NULL UNIQUE,
  ho_ten VARCHAR(100) NOT NULL,
  email VARCHAR(100), so_dien_thoai VARCHAR(15), chuc_danh VARCHAR(80),
  FOREIGN KEY (ma_tai_khoan) REFERENCES TAI_KHOAN(ma_tai_khoan)
) ENGINE=InnoDB;

CREATE TABLE UNG_VIEN (
  ma_ung_vien VARCHAR(20) PRIMARY KEY,
  ma_tai_khoan VARCHAR(20) NOT NULL UNIQUE,
  ho_ten VARCHAR(100) NOT NULL,
  email VARCHAR(100), so_dien_thoai VARCHAR(15), ngay_sinh DATE, ngay_dang_ky DATETIME NULL,
  FOREIGN KEY (ma_tai_khoan) REFERENCES TAI_KHOAN(ma_tai_khoan)
) ENGINE=InnoDB;

-- trang_thai: CHUA_MO | DANG_MO | DA_DONG
CREATE TABLE DOT_TUYEN_SINH (
  ma_dot VARCHAR(20) PRIMARY KEY,
  ten_dot VARCHAR(100) NOT NULL,
  nam_tuyen INT NOT NULL,
  ngay_bat_dau DATE, ngay_ket_thuc DATE,
  trang_thai VARCHAR(20) NOT NULL DEFAULT 'CHUA_MO'
) ENGINE=InnoDB;

CREATE TABLE NGANH_DAO_TAO (
  ma_nganh VARCHAR(20) PRIMARY KEY,
  ten_nganh VARCHAR(150) NOT NULL,
  bac_dao_tao VARCHAR(30),
  chi_tieu_tuyen_sinh INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE DOT_NGANH (
  ma_dot VARCHAR(20) NOT NULL, ma_nganh VARCHAR(20) NOT NULL,
  PRIMARY KEY (ma_dot, ma_nganh),
  FOREIGN KEY (ma_dot) REFERENCES DOT_TUYEN_SINH(ma_dot),
  FOREIGN KEY (ma_nganh) REFERENCES NGANH_DAO_TAO(ma_nganh)
) ENGINE=InnoDB;

-- thoi_han_dao_tao_toi_da: đơn vị NĂM
CREATE TABLE CHUONG_TRINH_DAO_TAO (
  ma_chuong_trinh VARCHAR(20) PRIMARY KEY,
  ma_nganh VARCHAR(20) NOT NULL,
  ten_chuong_trinh VARCHAR(150) NOT NULL,
  thoi_han_dao_tao_toi_da INT,
  FOREIGN KEY (ma_nganh) REFERENCES NGANH_DAO_TAO(ma_nganh)
) ENGINE=InnoDB;

-- trang_thai: DU_THAO | CHO_PHE_DUYET | DA_PHE_DUYET
CREATE TABLE DANH_SACH_TRUNG_TUYEN (
  ma_danh_sach VARCHAR(20) PRIMARY KEY,
  ma_dot VARCHAR(20) NOT NULL,
  ma_nhan_vien_lap VARCHAR(20) NOT NULL,
  ma_nguoi_duyet VARCHAR(20) NULL,
  trang_thai VARCHAR(20) NOT NULL DEFAULT 'DU_THAO',
  ngay_lap DATETIME NULL, ngay_phe_duyet DATETIME NULL,
  ly_do_tu_choi VARCHAR(500) NULL,
  FOREIGN KEY (ma_dot) REFERENCES DOT_TUYEN_SINH(ma_dot),
  FOREIGN KEY (ma_nhan_vien_lap) REFERENCES NHAN_VIEN_PDT(ma_nhan_vien),
  FOREIGN KEY (ma_nguoi_duyet) REFERENCES NGUOI_CO_THAM_QUYEN(ma_nguoi_duyet)
) ENGINE=InnoDB;

-- trang_thai: NHAP | CHO_DUYET | CAN_BO_SUNG | DA_DUYET | TRUNG_TUYEN | KHONG_TRUNG_TUYEN | DA_XAC_NHAN_NHAP_HOC
CREATE TABLE HO_SO_TUYEN_SINH (
  ma_ho_so VARCHAR(20) PRIMARY KEY,
  ma_ung_vien VARCHAR(20) NOT NULL,
  ma_dot VARCHAR(20) NOT NULL,
  ma_nhan_vien_duyet VARCHAR(20) NULL,
  trang_thai VARCHAR(30) NOT NULL DEFAULT 'NHAP',
  ngay_tao DATETIME NULL, ngay_nop DATETIME NULL, ngay_duyet DATETIME NULL,
  ghi_chu VARCHAR(500) NULL,
  UNIQUE KEY uq_hoso_uv_dot (ma_ung_vien, ma_dot),
  FOREIGN KEY (ma_ung_vien) REFERENCES UNG_VIEN(ma_ung_vien),
  FOREIGN KEY (ma_dot) REFERENCES DOT_TUYEN_SINH(ma_dot),
  FOREIGN KEY (ma_nhan_vien_duyet) REFERENCES NHAN_VIEN_PDT(ma_nhan_vien)
) ENGINE=InnoDB;

-- loai: VAN_BANG | BANG_DIEM | CHUNG_CHI_NGOAI_NGU | KHAC
-- trang_thai: CHUA_XAC_THUC | CAN_KIEM_TRA_THU_CONG | DA_XAC_THUC_THU_CONG | KHONG_HOP_LE
-- kich_thuoc: MB (tối đa 10)
CREATE TABLE MINH_CHUNG (
  ma_minh_chung VARCHAR(20) PRIMARY KEY,
  ma_ho_so VARCHAR(20) NOT NULL,
  ma_nhan_vien_kiem_tra VARCHAR(20) NULL,
  loai VARCHAR(30) NOT NULL,
  ten_file VARCHAR(255), duong_dan_file VARCHAR(500), dinh_dang_file VARCHAR(10),
  kich_thuoc DECIMAL(10,2),
  trang_thai VARCHAR(30) NOT NULL DEFAULT 'CHUA_XAC_THUC',
  ngay_kiem_tra DATETIME NULL,
  FOREIGN KEY (ma_ho_so) REFERENCES HO_SO_TUYEN_SINH(ma_ho_so),
  FOREIGN KEY (ma_nhan_vien_kiem_tra) REFERENCES NHAN_VIEN_PDT(ma_nhan_vien)
) ENGINE=InnoDB;

-- trang_thai: CHO_XET | TRUNG_TUYEN | KHONG_TRUNG_TUYEN
CREATE TABLE NGUYEN_VONG (
  ma_nguyen_vong VARCHAR(20) PRIMARY KEY,
  ma_ho_so VARCHAR(20) NOT NULL,
  ma_nganh VARCHAR(20) NOT NULL,
  ma_chuong_trinh VARCHAR(20) NULL,
  ma_danh_sach VARCHAR(20) NULL,
  thu_tu INT NOT NULL,
  diem_xet_tuyen DECIMAL(5,2) NULL,
  trang_thai VARCHAR(30) NOT NULL DEFAULT 'CHO_XET',
  UNIQUE KEY uq_nv_thutu (ma_ho_so, thu_tu),
  UNIQUE KEY uq_nv_nganh (ma_ho_so, ma_nganh),
  FOREIGN KEY (ma_ho_so) REFERENCES HO_SO_TUYEN_SINH(ma_ho_so),
  FOREIGN KEY (ma_nganh) REFERENCES NGANH_DAO_TAO(ma_nganh),
  FOREIGN KEY (ma_chuong_trinh) REFERENCES CHUONG_TRINH_DAO_TAO(ma_chuong_trinh),
  FOREIGN KEY (ma_danh_sach) REFERENCES DANH_SACH_TRUNG_TUYEN(ma_danh_sach)
) ENGINE=InnoDB;

CREATE TABLE GIAY_BAO_TRUNG_TUYEN (
  ma_giay_bao VARCHAR(20) PRIMARY KEY,
  ma_nguyen_vong VARCHAR(20) NOT NULL UNIQUE,
  ngay_gui DATETIME NULL,
  han_xac_nhan DATE NOT NULL,
  FOREIGN KEY (ma_nguyen_vong) REFERENCES NGUYEN_VONG(ma_nguyen_vong)
) ENGINE=InnoDB;

CREATE TABLE LOP_HANH_CHINH (
  ma_lop VARCHAR(20) PRIMARY KEY,
  ma_nganh VARCHAR(20) NOT NULL,
  ten_lop VARCHAR(100) NOT NULL,
  nam_nhap_hoc INT NOT NULL,
  FOREIGN KEY (ma_nganh) REFERENCES NGANH_DAO_TAO(ma_nganh)
) ENGINE=InnoDB;

CREATE TABLE HOC_VIEN (
  ma_hoc_vien VARCHAR(20) PRIMARY KEY,
  ma_tai_khoan VARCHAR(20) NULL UNIQUE,
  ma_ung_vien VARCHAR(20) NULL UNIQUE,
  ma_chuong_trinh VARCHAR(20) NOT NULL,
  ma_lop VARCHAR(20) NULL,
  ho_ten VARCHAR(100) NOT NULL,
  email VARCHAR(100), so_dien_thoai VARCHAR(15), ngay_sinh DATE, ngay_nhap_hoc DATE,
  FOREIGN KEY (ma_tai_khoan) REFERENCES TAI_KHOAN(ma_tai_khoan),
  FOREIGN KEY (ma_ung_vien) REFERENCES UNG_VIEN(ma_ung_vien),
  FOREIGN KEY (ma_chuong_trinh) REFERENCES CHUONG_TRINH_DAO_TAO(ma_chuong_trinh),
  FOREIGN KEY (ma_lop) REFERENCES LOP_HANH_CHINH(ma_lop)
) ENGINE=InnoDB;

CREATE TABLE THONG_BAO (
  ma_thong_bao INT AUTO_INCREMENT PRIMARY KEY,
  ma_tai_khoan VARCHAR(20) NOT NULL,
  tieu_de VARCHAR(200) NOT NULL,
  noi_dung VARCHAR(1000),
  ngay_gui DATETIME NULL,
  da_doc TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (ma_tai_khoan) REFERENCES TAI_KHOAN(ma_tai_khoan)
) ENGINE=InnoDB;

-- Nhật ký thao tác (Audit Log). Ứng dụng chỉ INSERT, không UPDATE/DELETE.
CREATE TABLE NHAT_KY_HE_THONG (
  ma_nhat_ky INT AUTO_INCREMENT PRIMARY KEY,
  ma_tai_khoan VARCHAR(20) NULL,
  hanh_dong VARCHAR(50) NOT NULL,
  bang_tac_dong VARCHAR(50),
  ma_ban_ghi VARCHAR(30),
  du_lieu_cu TEXT, du_lieu_moi TEXT,
  dia_chi_ip VARCHAR(45),
  thoi_gian DATETIME NULL
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- 2. DỮ LIỆU MẪU
-- ============================================================
INSERT INTO TAI_KHOAN (ma_tai_khoan, username, mat_khau_ma_hoa, vai_tro, trang_thai, token_kich_hoat, han_token) VALUES
('TK00','admin','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','ADMIN','HOAT_DONG',NULL,NULL),
('TK01','pdt_nam','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','NHAN_VIEN_PDT','HOAT_DONG',NULL,NULL),
('TK02','pdt_hoa','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','NHAN_VIEN_PDT','HOAT_DONG',NULL,NULL),
('TK03','pdt_tuan','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','NHAN_VIEN_PDT','HOAT_DONG',NULL,NULL),
('TK04','pdt_lan','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','NHAN_VIEN_PDT','HOAT_DONG',NULL,NULL),
('TK05','pdt_minh','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','NHAN_VIEN_PDT','HOAT_DONG',NULL,NULL),
('TK06','bgh_huong','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','NGUOI_CO_THAM_QUYEN','HOAT_DONG',NULL,NULL),
('TK07','bgh_dung','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','NGUOI_CO_THAM_QUYEN','HOAT_DONG',NULL,NULL),
('TK08','bgh_thanh','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','NGUOI_CO_THAM_QUYEN','HOAT_DONG',NULL,NULL),
('TK09','bgh_khang','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','NGUOI_CO_THAM_QUYEN','HOAT_DONG',NULL,NULL),
('TK10','bgh_yen','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','NGUOI_CO_THAM_QUYEN','HOAT_DONG',NULL,NULL),
('TK11','hv_an','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','HOC_VIEN','HOAT_DONG',NULL,NULL),
('TK12','hv_binh','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','HOC_VIEN','HOAT_DONG',NULL,NULL),
('TK13','uv_cuong','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','UNG_VIEN','HOAT_DONG',NULL,NULL),
('TK14','uv_dung','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','UNG_VIEN','HOAT_DONG',NULL,NULL),
('TK15','uv_giang','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','UNG_VIEN','HOAT_DONG',NULL,NULL),
('TK16','uv_huy','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','UNG_VIEN','HOAT_DONG',NULL,NULL),
('TK17','hv_mai','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','HOC_VIEN','HOAT_DONG',NULL,NULL),
('TK18','hv_viet','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','HOC_VIEN','HOAT_DONG',NULL,NULL),
('TK19','uv_kien','$2y$12$PEkpItNJPIcHlD1wh8O94ug49agDJhI7xDU400D.1z7at2qe24.3W','UNG_VIEN','CHUA_KICH_HOAT','tokenmau123456','2026-12-31 23:59:59');

INSERT INTO NHAN_VIEN_PDT VALUES
('NV01','TK01','Trần Văn Nam','nam.tv@truong.edu.vn','0901111222','Chuyên viên Tuyển sinh'),
('NV02','TK02','Nguyễn Thị Hoa','hoa.nt@truong.edu.vn','0901111223','Chuyên viên Duyệt hồ sơ'),
('NV03','TK03','Lê Anh Tuấn','tuan.la@truong.edu.vn','0901111224','Chuyên viên Kiểm tra minh chứng'),
('NV04','TK04','Phạm Thị Lan','lan.pt@truong.edu.vn','0901111225','Chuyên viên Nhập học'),
('NV05','TK05','Hoàng Văn Minh','minh.hv@truong.edu.vn','0901111226','Phó phòng Đào tạo');

INSERT INTO NGUOI_CO_THAM_QUYEN VALUES
('NQ01','TK06','Lê Thị Hương','huong.lt@truong.edu.vn','0903333444','Trưởng phòng Đào tạo'),
('NQ02','TK07','Trần Văn Dũng','dung.tv@truong.edu.vn','0903333445','Phó Hiệu trưởng'),
('NQ03','TK08','Nguyễn Đức Thành','thanh.nd@truong.edu.vn','0903333446','Chủ tịch Hội đồng Tuyển sinh'),
('NQ04','TK09','Võ Gia Khang','khang.vg@truong.edu.vn','0903333447','Trưởng khoa CNTT'),
('NQ05','TK10','Hoàng Hải Yến','yen.hh@truong.edu.vn','0903333448','Trưởng khoa Kinh tế');

INSERT INTO UNG_VIEN VALUES
('UV01','TK11','Nguyễn Văn An','an.nv@gmail.com','0987654321','2005-03-15','2026-01-10 08:30:00'),
('UV02','TK12','Phạm Thị Bình','binh.pt@gmail.com','0987654322','2005-07-20','2026-01-11 09:15:00'),
('UV03','TK13','Lê Hoàng Cường','cuong.lh@gmail.com','0987654323','2005-11-05','2026-01-12 10:00:00'),
('UV04','TK14','Trần Anh Dũng','dung.ta@gmail.com','0987654324','2005-02-18','2026-01-13 14:20:00'),
('UV05','TK15','Võ Thu Giang','giang.vt@gmail.com','0987654325','2005-09-30','2026-01-14 16:45:00'),
('UV06','TK16','Hồ Quang Huy','huy.hq@gmail.com','0987654326','2005-05-22','2026-01-15 09:00:00'),
('UV07','TK19','Đặng Trung Kiên','kien.dt@gmail.com','0987654327','2005-12-01','2026-11-10 20:00:00');

INSERT INTO DOT_TUYEN_SINH VALUES
('DOT2026_1','Đợt 1 - Tuyển sinh Chính quy 2026',2026,'2026-01-01','2026-03-31','DANG_MO'),
('DOT2026_2','Đợt 2 - Tuyển sinh Chính quy 2026',2026,'2026-04-01','2026-06-30','CHUA_MO'),
('DOT2026_TH','Đợt Tuyển sinh Thạc sĩ 2026',2026,'2026-02-15','2026-05-15','DANG_MO'),
('DOT2025_1','Đợt 1 - Tuyển sinh Chính quy 2025',2025,'2025-01-01','2025-03-31','DA_DONG'),
('DOT2025_2','Đợt 2 - Tuyển sinh Chính quy 2025',2025,'2025-04-01','2025-06-30','DA_DONG');

INSERT INTO NGANH_DAO_TAO VALUES
('7480101','Khoa học Máy tính','Đại học',150),
('7480201','Kỹ thuật Phần mềm','Đại học',120),
('7480102','Mạng máy tính và Truyền thông','Đại học',100),
('7340101','Quản trị Kinh doanh','Đại học',200),
('7340201','Tài chính Ngân hàng','Đại học',180);

INSERT INTO DOT_NGANH VALUES
('DOT2026_1','7480101'),('DOT2026_1','7480201'),('DOT2026_1','7480102'),('DOT2026_1','7340101'),('DOT2026_1','7340201'),
('DOT2026_TH','7480101'),('DOT2026_TH','7340101');

INSERT INTO CHUONG_TRINH_DAO_TAO VALUES
('CTDT_KHMT','7480101','Chương trình chuẩn Khoa học Máy tính',6),
('CTDT_KTPM','7480201','Chương trình chuẩn Kỹ thuật Phần mềm',6),
('CTDT_MMT','7480102','Chương trình chuẩn Mạng máy tính',6),
('CTDT_QTKD','7340101','Chương trình chuẩn Quản trị Kinh doanh',6),
('CTDT_TCNH','7340201','Chương trình chuẩn Tài chính Ngân hàng',6);

INSERT INTO DANH_SACH_TRUNG_TUYEN VALUES
('DS01','DOT2026_1','NV01','NQ01','DA_PHE_DUYET','2026-02-01 10:00:00','2026-02-02 14:00:00',NULL),
('DS02','DOT2026_1','NV02',NULL,'CHO_PHE_DUYET','2026-02-05 15:00:00',NULL,NULL),
('DS03','DOT2025_1','NV03','NQ03','DA_PHE_DUYET','2025-02-01 08:00:00','2025-02-02 10:00:00',NULL),
('DS04','DOT2025_2','NV04','NQ04','DU_THAO','2025-05-10 14:00:00','2025-05-11 09:00:00','Thiếu chỉ tiêu');

INSERT INTO HO_SO_TUYEN_SINH VALUES
('HS01','UV01','DOT2026_1','NV01','DA_XAC_NHAN_NHAP_HOC','2026-01-10 08:30:00','2026-01-12 10:00:00','2026-01-15 11:00:00','Hồ sơ hợp lệ'),
('HS02','UV02','DOT2026_1','NV01','DA_XAC_NHAN_NHAP_HOC','2026-01-11 09:15:00','2026-01-13 09:00:00','2026-01-16 14:00:00','Hồ sơ hợp lệ'),
('HS03','UV03','DOT2026_1','NV02','TRUNG_TUYEN','2026-01-12 10:00:00','2026-01-14 11:00:00','2026-01-17 16:30:00','Hồ sơ hợp lệ'),
('HS04','UV04','DOT2026_1','NV02','CHO_DUYET','2026-01-13 14:20:00','2026-01-15 08:00:00',NULL,'Đang thẩm định'),
('HS05','UV05','DOT2026_1','NV03','CAN_BO_SUNG','2026-01-14 16:45:00','2026-01-16 10:00:00',NULL,'Thiếu ảnh học bạ'),
('HS06','UV06','DOT2026_1','NV02','DA_DUYET','2026-01-15 09:00:00','2026-01-17 09:00:00','2026-01-20 10:00:00','Hồ sơ hợp lệ');

INSERT INTO MINH_CHUNG VALUES
('MC01','HS01','NV03','VAN_BANG','BangTotNghiep_NguyenVanAn.pdf','uploads/2026/01/BangTotNghiep_NguyenVanAn.pdf','PDF',2.50,'DA_XAC_THUC_THU_CONG','2026-01-15 11:00:00'),
('MC02','HS01','NV03','BANG_DIEM','BangDiem_NguyenVanAn.pdf','uploads/2026/01/BangDiem_NguyenVanAn.pdf','PDF',1.80,'DA_XAC_THUC_THU_CONG','2026-01-15 11:05:00'),
('MC03','HS02','NV03','VAN_BANG','BangTotNghiep_PhamThiBinh.pdf','uploads/2026/01/BangTotNghiep_PhamThiBinh.pdf','PDF',1.80,'DA_XAC_THUC_THU_CONG','2026-01-16 14:00:00'),
('MC04','HS03','NV03','VAN_BANG','BangTotNghiep_LeHoangCuong.jpg','uploads/2026/01/BangTotNghiep_LeHoangCuong.jpg','JPG',0.95,'DA_XAC_THUC_THU_CONG','2026-01-17 16:30:00'),
('MC05','HS04','NV03','VAN_BANG','BangTotNghiep_TranAnhDung.pdf','uploads/2026/01/BangTotNghiep_TranAnhDung.pdf','PDF',3.10,'CAN_KIEM_TRA_THU_CONG',NULL),
('MC06','HS04','NV03','BANG_DIEM','BangDiem_TranAnhDung.pdf','uploads/2026/01/BangDiem_TranAnhDung.pdf','PDF',2.20,'CHUA_XAC_THUC',NULL),
('MC07','HS05','NV03','CHUNG_CHI_NGOAI_NGU','ChungChi_VoThuGiang.jpg','uploads/2026/01/ChungChi_VoThuGiang.jpg','JPG',1.20,'KHONG_HOP_LE','2026-01-18 09:00:00'),
('MC08','HS06','NV03','VAN_BANG','BangTotNghiep_HoQuangHuy.pdf','uploads/2026/01/BangTotNghiep_HoQuangHuy.pdf','PDF',2.00,'DA_XAC_THUC_THU_CONG','2026-01-20 10:00:00');

INSERT INTO NGUYEN_VONG VALUES
('NV01_1','HS01','7480101','CTDT_KHMT','DS01',1,26.50,'TRUNG_TUYEN'),
('NV02_1','HS02','7480201','CTDT_KTPM','DS01',1,25.80,'TRUNG_TUYEN'),
('NV02_2','HS02','7480101','CTDT_KHMT',NULL,2,NULL,'CHO_XET'),
('NV03_1','HS03','7480102','CTDT_MMT','DS01',1,24.20,'TRUNG_TUYEN'),
('NV04_1','HS04','7340101','CTDT_QTKD',NULL,1,NULL,'CHO_XET'),
('NV05_1','HS05','7340201','CTDT_TCNH',NULL,1,NULL,'CHO_XET'),
('NV06_1','HS06','7480101','CTDT_KHMT','DS02',1,23.40,'CHO_XET');

INSERT INTO GIAY_BAO_TRUNG_TUYEN VALUES
('GB01','NV01_1','2026-02-03 09:00:00','2026-08-30'),
('GB02','NV02_1','2026-02-03 09:00:00','2026-08-30'),
('GB03','NV03_1','2026-02-03 09:00:00','2027-12-31');

INSERT INTO LOP_HANH_CHINH VALUES
('KHMT-K2026','7480101','Lớp Khoa học Máy tính K2026',2026),
('KTPM-K2026','7480201','Lớp Kỹ thuật Phần mềm K2026',2026),
('MMT-K2026','7480102','Lớp Mạng máy tính K2026',2026),
('QTKD-K2025','7340101','Lớp Quản trị Kinh doanh K2025',2025),
('TCNH-K2025','7340201','Lớp Tài chính Ngân hàng K2025',2025);

INSERT INTO HOC_VIEN VALUES
('HV2026001','TK11','UV01','CTDT_KHMT','KHMT-K2026','Nguyễn Văn An','an.nv@gmail.com','0987654321','2005-03-15','2026-09-05'),
('HV2026002','TK12','UV02','CTDT_KTPM',NULL,'Phạm Thị Bình','binh.pt@gmail.com','0987654322','2005-07-20','2026-09-05'),
('HV2025001','TK17',NULL,'CTDT_QTKD','QTKD-K2025','Đỗ Thị Mai','mai.dt@gmail.com','0987111222','2004-04-12','2025-09-05'),
('HV2025002','TK18',NULL,'CTDT_TCNH','TCNH-K2025','Hoàng Quốc Việt','viet.hq@gmail.com','0987111333','2004-08-25','2025-09-05');

INSERT INTO THONG_BAO (ma_tai_khoan, tieu_de, noi_dung, ngay_gui, da_doc) VALUES
('TK11','Nhập học thành công','Bạn đã trở thành học viên, mã số HV2026001.','2026-09-05 09:00:00',0),
('TK11','Phân lớp','Bạn được xếp vào lớp KHMT-K2026.','2026-09-06 09:00:00',0),
('TK13','Giấy báo trúng tuyển','Bạn đã trúng tuyển ngành Mạng máy tính và Truyền thông. Vui lòng xác nhận nhập học trước 30/08/2026.','2026-02-03 09:00:00',0),
('TK15','Yêu cầu bổ sung hồ sơ','Hồ sơ HS05 cần bổ sung: thiếu ảnh học bạ.','2026-01-18 09:00:00',0);

INSERT INTO NHAT_KY_HE_THONG (ma_tai_khoan, hanh_dong, bang_tac_dong, ma_ban_ghi, du_lieu_cu, du_lieu_moi, dia_chi_ip, thoi_gian) VALUES
('TK01','DUYET_HO_SO','HO_SO_TUYEN_SINH','HS01','{"trang_thai":"CHO_DUYET"}','{"trang_thai":"DA_DUYET"}','127.0.0.1','2026-01-15 11:00:00'),
('TK06','PHE_DUYET_DANH_SACH','DANH_SACH_TRUNG_TUYEN','DS01','{"trang_thai":"CHO_PHE_DUYET"}','{"trang_thai":"DA_PHE_DUYET"}','127.0.0.1','2026-02-02 14:00:00');
