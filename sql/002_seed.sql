-- =====================================================================
-- 초기 데이터 — 현재 하드코딩되어 있던 내용을 DB로 이관
-- =====================================================================
SET NAMES utf8mb4;

-- ── 사이트 설정 ──────────────────────────────────────────────────────
INSERT INTO site_settings (setting_key, setting_value, label, input_type, display_order) VALUES
('name_short', '(사)충남강공협회',                                    '협회 약칭',        'text', 1),
('name_full',  '(사)충남 강하게공부하는기업인협회',                    '협회 정식명칭',    'text', 2),
('slogan',     '생존의 연대를 넘어 성장의 꽃을 피우는 동행',            '슬로건',           'text', 3),
('addr',       '충남 아산시 탕정면 선문로 221번길 70, 글로컬산학협력관 119호', '사무국 주소', 'text', 10),
('tel',        '041-549-1123',                                        '대표 전화',        'text', 11),
('fax',        '041-549-1124',                                        '팩스',             'text', 12),
('mobile',     '010-2311-8062',                                       '휴대전화(사무총장)','text', 13),
('email',      'ganggong@ganggong.or.kr',                             '대표 이메일',      'text', 14),
('office_hours','평일 09:00 ~ 18:00 (토·일요일 및 공휴일 휴무)',        '운영시간',         'text', 15),
('fee_entry',  '200000',                                              '입회비(원)',       'text', 20),
('fee_annual', '300000',                                              '연회비(원)',       'text', 21),
('bank',       '기업은행 462-086296-01-012',                           '회비 납부 계좌',   'text', 22),
('bank_owner', '(사)충남 강하게공부하는기업인협회',                     '예금주',           'text', 23)
ON DUPLICATE KEY UPDATE label=VALUES(label), input_type=VALUES(input_type), display_order=VALUES(display_order);

-- ── 연혁 ─────────────────────────────────────────────────────────────
INSERT INTO list_items (list_type, group_key, display_order, title, description) VALUES
('history','2026',10,'(사)충남강공협회로 명칭 변경',NULL),
('history','2026',11,'헬스케어스파산업진흥원 업무협약(MOU) 체결',NULL),
('history','2026',12,'2026년 정기총회 개최',NULL),
('history','2025',20,'충남 유관기관 11개 기관 신년 간담회 개최',NULL),
('history','2025',21,'강공회 드림페어 개최',NULL),
('history','2025',22,'충청남도지사 표창 수상',NULL),
('history','2024',30,'(사)충남 강공회로 명칭 변경',NULL),
('history','2024',31,'독거노인 후원물품 전달 나눔 봉사 지속',NULL),
('history','2023',40,'충남기업인연계협의회(12개 협단체) 업무협약 체결',NULL),
('history','2023',41,'충남지식재산센터 업무협약 체결',NULL),
('history','2021 ~ 2022',50,'소아암 환아 후원 기부',NULL),
('history','2021 ~ 2022',51,'한국자동차연구원 강소연구개발특구 업무협약 체결',NULL),
('history','2021 ~ 2022',52,'독거노인 생필품 전달 봉사',NULL),
('history','2019 ~ 2020',60,'충남테크노파크 · 아산충무병원 업무협약 체결',NULL),
('history','2019 ~ 2020',61,'온라인 공동 화상회의실 구축',NULL),
('history','2018',70,'사단법인 설립 등기',NULL),
('history','2018',71,'충남경제진흥원 · 선문대학교 · KOTRA지원단 업무협약 체결',NULL),
('history','2014',80,'충남·대전·세종 강공회 발대식',NULL),
('history','2014',81,'CGF · CIPC 업무협약 체결',NULL);

-- ── 임원 (조직도) ────────────────────────────────────────────────────
INSERT INTO list_items (list_type, group_key, display_order, title, subtitle, description) VALUES
('officer','회장',      10,'이정구','회장','㈜케이엠에프 · 010-3370-6186'),
('officer','수석부회장',20,'김상도','수석부회장',NULL),
('officer','감사',      30,'서정훈','행정감사',NULL),
('officer','감사',      31,'강석우','재무감사',NULL),
('officer','고문',      40,'김윤돈','고문',NULL),
('officer','고문',      41,'구제정','고문',NULL),
('officer','고문',      42,'박장호','고문',NULL),
('officer','고문',      43,'김진근','고문',NULL),
('officer','고문',      44,'윤충희','고문',NULL),
('officer','고문',      45,'이미선','고문',NULL),
('officer','사무국',    50,'이길중','사무총장','㈜리케어 · 010-2311-8062'),
('officer','사무국',    51,'성하창','사무국장','㈜AI리더 · 010-6488-0259'),
('officer','사무국',    52,'송정우','재무국장',NULL),
('officer','부회장',    60,'강형석','부회장',NULL),
('officer','부회장',    61,'김은동','부회장',NULL),
('officer','부회장',    62,'설동열','부회장',NULL),
('officer','부회장',    63,'설진영','부회장',NULL),
('officer','부회장',    64,'유건호','부회장',NULL),
('officer','부회장',    65,'윤상일','부회장',NULL),
('officer','부회장',    66,'정영일','부회장',NULL),
('officer','부회장',    67,'정재신','부회장',NULL),
('officer','부회장',    68,'장순백','부회장',NULL),
('officer','부회장',    69,'한미향','부회장',NULL);

-- ── 등기이사 ─────────────────────────────────────────────────────────
INSERT INTO list_items (list_type, display_order, title) VALUES
('director',1,'강형석'),('director',2,'곽원택'),('director',3,'김상도'),('director',4,'김은동'),
('director',5,'김치국'),('director',6,'맹종인'),('director',7,'박장호'),('director',8,'설동열'),
('director',9,'설진영'),('director',10,'성하창'),('director',11,'유건호'),('director',12,'윤상일'),
('director',13,'윤충희'),('director',14,'이길중'),('director',15,'이미선'),('director',16,'이병헌'),
('director',17,'이정구'),('director',18,'장순백'),('director',19,'전순분'),('director',20,'정영일'),
('director',21,'정재신'),('director',22,'한미향');

-- ── 위원회 (metadata: 아이콘 + 활동내역 배열) ────────────────────────
INSERT INTO list_items (list_type, display_order, title, subtitle, description, metadata) VALUES
('committee',1,'지원사업위원회','김치국','기업의 성장과 경영활동을 실무 중심으로 지원',
 '{"ico":"institution","items":["정부·지자체·공공기관 등 기업지원사업 정보 제공 및 연계","기업별 맞춤형 지원사업 발굴 및 참여 지원","기업 애로사항 및 경영현안 파악·지원"]}'),
('committee',2,'홍보위원회','맹종인','협회와 회원기업의 가치를 널리 알리는 소통·홍보',
 '{"ico":"megaphone","items":["협회 주요 행사 및 사업 홍보","홈페이지·SNS 등 온라인 홍보 콘텐츠 기획·관리","협회 소식 및 활동자료 제작·배포"]}'),
('committee',3,'학술위원회','전순분','배움과 연구를 통해 기업인의 역량 강화',
 '{"ico":"book","items":["회원기업의 역량 강화를 위한 교육과정 발굴","기업경영에 필요한 최신 정보와 트렌드 연구·공유"]}'),
('committee',4,'협력위원회','이병헌','기업 상호 간 원활한 소통 강화',
 '{"ico":"partners","items":["회원기업 간 상호 교류 활성화"]}'),
('committee',5,'수출마케팅위원회','곽원택','판로 확대와 해외시장 진출 지원',
 '{"ico":"globe","items":["국내·외 판로 및 마케팅 기회 발굴","해외시장 및 수출 관련 정보 제공","전시회·박람회·수출상담회 등 정보 공유"]}'),
('committee',6,'AI위원회','성하창','AI를 통한 기업의 혁신과 미래 경쟁력 강화',
 '{"ico":"ai","items":["기업 업무에 활용할 수 있는 AI 교육 및 실무 활용 지원","생성형 AI 등 최신 AI 기술·트렌드 공유","AI를 활용한 업무 효율화 및 회원기업의 AI 도입 사례 공유","AI 관련 기업·전문가와의 네트워크 구축"]}');

-- ── 상설위원회 ───────────────────────────────────────────────────────
INSERT INTO list_items (list_type, display_order, title, subtitle, description) VALUES
('standing',1,'상벌위원회','이길중','위원 등기이사 · 간사 성하창'),
('standing',2,'선거관리위원회','이길중','위원 등기이사 · 간사 성하창');

-- ── 학술위원 ─────────────────────────────────────────────────────────
INSERT INTO list_items (list_type, display_order, title, subtitle) VALUES
('scholar',1,'안기환','AI소프트웨어학'),
('scholar',2,'임승재','환경생명화학공학'),
('scholar',3,'박진영','경영학'),
('scholar',4,'박경주','디스플레이반도체공학'),
('scholar',5,'하현근','물리치료학');

-- ── 전문위원 (group_key: 내부/외부) ──────────────────────────────────
INSERT INTO list_items (list_type, group_key, display_order, title, subtitle) VALUES
('expert','내부',1,'강형석','변리사'),
('expert','내부',2,'목영균','기술사'),
('expert','내부',3,'서정훈','변호사'),
('expert','내부',4,'권혁술','법무사'),
('expert','내부',5,'한정훈','경영지도사'),
('expert','내부',6,'김치국','경영지도사'),
('expert','외부',7,'허진만','기술거래사'),
('expert','외부',8,'이용수','기술지도사'),
('expert','외부',9,'엄성임','경영지도사');

-- ── 협력기관 ─────────────────────────────────────────────────────────
INSERT INTO list_items (list_type, display_order, title) VALUES
('partner',1,'충청남도'),('partner',2,'천안시'),('partner',3,'아산시'),
('partner',4,'중기부 충남청'),('partner',5,'중진공 충남'),('partner',6,'KOTRA 천안'),
('partner',7,'충남테크노파크'),('partner',8,'충남경제진흥원'),('partner',9,'충남창조경제혁신센터'),
('partner',10,'충남지식재산센터'),('partner',11,'충남정보문화산업진흥원'),('partner',12,'한국자동차연구원'),
('partner',13,'한국생산기술연구원'),('partner',14,'한국산업단지공단'),('partner',15,'선문대학교'),
('partner',16,'호서대학교'),('partner',17,'공주대학교'),('partner',18,'순천향대학교');

-- ── 봉사활동 ─────────────────────────────────────────────────────────
INSERT INTO list_items (list_type, group_key, display_order, title, description) VALUES
('volunteer','2025',1,'독거노인 후원물품 전달','지역 독거노인 가구에 생필품·후원물품 전달'),
('volunteer','2024',2,'독거노인 후원물품 전달','나눔 봉사 지속 추진'),
('volunteer','2022',3,'독거노인 생필품 전달','취약계층 생필품 지원'),
('volunteer','2021',4,'소아암 환아 후원 기부','회원기업 공동 모금을 통한 소아암 환아 치료비 후원');

-- ── 공지사항 ─────────────────────────────────────────────────────────
INSERT INTO notices (category, title, published_at) VALUES
('공지','2026년 정기총회 개최 안내','2026-03-20'),
('협약','헬스케어스파산업진흥원 업무협약(MOU) 체결','2026-03-05'),
('모집','2026 충남 비즈니스 혁신 경영자 과정(봄) 수강생 모집','2026-02-18'),
('공지','(사)충남강공협회 명칭 변경 안내','2026-02-01'),
('수상','충청남도지사 표창 수상','2025-12-10'),
('행사','2025 강공회 드림페어 개최 결과','2025-09-27'),
('모집','2025 혁신 경영자 과정(가을) 안내','2025-08-25'),
('봉사','독거노인 후원물품 전달 나눔 봉사 시행','2025-03-18');

-- ── 갤러리 ───────────────────────────────────────────────────────────
INSERT INTO gallery (title, taken_on, image_path, display_order) VALUES
('강공회 회원 행사','2025.09.20','assets/img/event-2025.jpg',1),
('협회 행사 현수막','2025','assets/img/banner.jpg',2),
('이정구 회장','2026','assets/img/chairman.jpg',3);

-- ── 자료실 ───────────────────────────────────────────────────────────
INSERT INTO resources (id, title, description, display_order) VALUES
(1,'(사)충남강공협회 회원가입 신청서','회원 가입 시 작성·제출하는 공식 서식입니다. 작성 후 사무국으로 제출해 주세요.',1),
(2,'강공회 조직도','회장단·사무국·전문위원회·등기이사 구성을 담은 조직도 원본입니다.',2);

INSERT INTO resource_files (resource_id, label, file_path, display_order) VALUES
(1,'PDF','assets/files/강공회_회원가입신청서.pdf',1),
(1,'HWP','assets/files/강공회_회원가입신청서.hwp',2),
(2,'PDF','assets/files/강공회_조직도.pdf',1);
