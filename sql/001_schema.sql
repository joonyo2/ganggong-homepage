-- =====================================================================
-- (사)충남강공협회 홈페이지 — 스키마 v1
-- MySQL / MariaDB (닷홈 운영환경과 동일 방언)
--
-- 관리 범위 = 「자주 바뀌는 것」
--   · 접수 데이터  : 가입신청 / 문의
--   · 게시판       : 공지사항 / 갤러리 / 자료실
--   · 반복 목록    : 연혁 / 임원명단 / 위원회 / 협력기관 / 봉사활동
--   · 사이트 설정  : 연락처 · 회비 · 계좌 · 슬로건
--   · 계정         : 최고관리자(super) / 운영진(staff)
-- 인사말·비전 등 잘 안 바뀌는 본문은 코드에 유지한다.
-- =====================================================================

SET NAMES utf8mb4;

-- ── 관리자 계정 ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS admin_users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  name          VARCHAR(50)  NOT NULL,
  role          ENUM('super','staff') NOT NULL DEFAULT 'staff',
  is_active     TINYINT(1)   NOT NULL DEFAULT 1,
  last_login_at DATETIME     NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 로그인 시도 기록 (무차별 대입 차단용)
CREATE TABLE IF NOT EXISTS login_attempts (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  username    VARCHAR(50)  NOT NULL,
  ip          VARCHAR(45)  NOT NULL,
  success     TINYINT(1)   NOT NULL DEFAULT 0,
  attempted_at DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ip_time (ip, attempted_at),
  INDEX idx_user_time (username, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 회원가입 신청 (신청서 서식 13항목 그대로) ────────────────────────
CREATE TABLE IF NOT EXISTS applications (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  applicant   VARCHAR(50)  NOT NULL COMMENT '가입자명',
  birth       VARCHAR(30)  NULL     COMMENT '생년월일',
  company     VARCHAR(120) NOT NULL COMMENT '기업(기관)명',
  ceo         VARCHAR(50)  NOT NULL COMMENT '대표자명',
  address     VARCHAR(255) NOT NULL COMMENT '사업장 주소',
  product     VARCHAR(255) NULL     COMMENT '주요 생산품/서비스',
  founded     VARCHAR(20)  NULL     COMMENT '설립연도',
  tel         VARCHAR(30)  NULL,
  fax         VARCHAR(30)  NULL,
  mobile      VARCHAR(30)  NOT NULL,
  email       VARCHAR(120) NOT NULL,
  referrer    VARCHAR(50)  NULL     COMMENT '추천인',
  memo        TEXT         NULL     COMMENT '문의·전달사항',
  status      ENUM('new','reviewing','approved','rejected') NOT NULL DEFAULT 'new',
  admin_memo  TEXT         NULL     COMMENT '사무국 처리 메모',
  handled_by  INT          NULL,
  handled_at  DATETIME     NULL,
  ip          VARCHAR(45)  NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status_created (status, created_at),
  CONSTRAINT fk_app_handler FOREIGN KEY (handled_by) REFERENCES admin_users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 문의 ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS inquiries (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(50)  NOT NULL,
  company     VARCHAR(120) NULL,
  phone       VARCHAR(30)  NULL,
  email       VARCHAR(120) NULL,
  subject     VARCHAR(200) NOT NULL,
  message     TEXT         NOT NULL,
  status      ENUM('new','answered','closed') NOT NULL DEFAULT 'new',
  admin_memo  TEXT         NULL,
  handled_by  INT          NULL,
  handled_at  DATETIME     NULL,
  ip          VARCHAR(45)  NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status_created (status, created_at),
  CONSTRAINT fk_inq_handler FOREIGN KEY (handled_by) REFERENCES admin_users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 공지사항 ─────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS notices (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  category    VARCHAR(20)  NOT NULL DEFAULT '공지' COMMENT '공지/협약/모집/수상/행사/봉사',
  title       VARCHAR(200) NOT NULL,
  content     MEDIUMTEXT   NULL,
  is_pinned   TINYINT(1)   NOT NULL DEFAULT 0,
  is_published TINYINT(1)  NOT NULL DEFAULT 1,
  view_count  INT          NOT NULL DEFAULT 0,
  published_at DATE        NOT NULL,
  created_by  INT          NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_pub (is_published, is_pinned, published_at),
  CONSTRAINT fk_notice_author FOREIGN KEY (created_by) REFERENCES admin_users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 갤러리 ───────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS gallery (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(200) NOT NULL,
  taken_on    VARCHAR(20)  NULL COMMENT '촬영/행사 시점 표기 (예: 2025.09.20)',
  image_path  VARCHAR(255) NOT NULL,
  description TEXT         NULL,
  display_order INT        NOT NULL DEFAULT 0,
  is_published TINYINT(1)  NOT NULL DEFAULT 1,
  created_by  INT          NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pub_order (is_published, display_order, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 자료실 ───────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS resources (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(200) NOT NULL,
  description TEXT         NULL,
  display_order INT        NOT NULL DEFAULT 0,
  is_published TINYINT(1)  NOT NULL DEFAULT 1,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_pub_order (is_published, display_order, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 자료 1건에 파일 여러 개 (PDF·HWP 병행 배포 대응)
CREATE TABLE IF NOT EXISTS resource_files (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  resource_id INT          NOT NULL,
  label       VARCHAR(30)  NOT NULL COMMENT 'PDF / HWP 등 버튼 라벨',
  file_path   VARCHAR(255) NOT NULL,
  file_size   INT          NULL,
  display_order INT        NOT NULL DEFAULT 0,
  CONSTRAINT fk_resfile FOREIGN KEY (resource_id) REFERENCES resources(id) ON DELETE CASCADE,
  INDEX idx_res (resource_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 반복 목록 (연혁·임원·위원회·협력기관·봉사활동) ───────────────────
-- 유관순 사이트의 list_items 패턴. 한 테이블로 여러 종류를 담는다.
CREATE TABLE IF NOT EXISTS list_items (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  list_type   VARCHAR(40)  NOT NULL COMMENT 'history/officer/committee/partner/volunteer/scholar/expert',
  group_key   VARCHAR(60)  NULL     COMMENT '하위 묶음 (연혁의 연도, 임원의 직위군 등)',
  display_order INT        NOT NULL DEFAULT 0,
  title       VARCHAR(200) NOT NULL,
  subtitle    VARCHAR(200) NULL,
  description TEXT         NULL,
  metadata    TEXT         NULL COMMENT 'JSON 부가정보',
  is_active   TINYINT(1)   NOT NULL DEFAULT 1,
  updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_type_order (list_type, display_order, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 사이트 설정 (연락처·회비·계좌·슬로건) ────────────────────────────
CREATE TABLE IF NOT EXISTS site_settings (
  setting_key   VARCHAR(60)  PRIMARY KEY,
  setting_value TEXT         NULL,
  label         VARCHAR(100) NOT NULL COMMENT '관리자 화면에 보일 이름',
  input_type    ENUM('text','textarea') NOT NULL DEFAULT 'text',
  display_order INT          NOT NULL DEFAULT 0,
  updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 관리자 활동 로그 ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS admin_logs (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  admin_id   INT          NULL,
  action     VARCHAR(60)  NOT NULL COMMENT 'login/create/update/delete',
  target     VARCHAR(80)  NULL     COMMENT '대상 테이블·항목',
  summary    VARCHAR(255) NULL,
  ip         VARCHAR(45)  NULL,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_created (created_at),
  CONSTRAINT fk_log_admin FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
