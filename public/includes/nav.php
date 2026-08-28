<?php
// 강공회 홈페이지 — 메뉴 데이터 (v2, 2026-08-27)
// 구조: 실제 협회 제공 원고(협회소개·협회활동·회원가입·조직도·인사말) 기준으로 재편
// 사용처: includes/header.php(네비) · includes/subpage.php(LNB·브레드크럼) · footer.php

require_once __DIR__ . '/db.php';     // h() · setting() · items() · KST 타임존
require_once __DIR__ . '/icons.php';  // icon() — 자체 SVG 아이콘 세트

// 사이트 공통 정보.
// 값은 DB(site_settings)가 정본이고, 아래는 DB가 없을 때 쓰는 기본값이다.
// → 관리자가 「사이트 설정」에서 연락처를 바꾸면 전 페이지에 즉시 반영된다.
$SITE_DEFAULT = [
  'name_short'   => '(사)충남강공협회',
  'name_full'    => '(사)충남 강하게공부하는기업인협회',
  'slogan'       => '생존의 연대를 넘어 성장의 꽃을 피우는 동행',
  'addr'         => '충남 아산시 탕정면 선문로 221번길 70, 글로컬산학협력관 119호',
  'tel'          => '041-549-1123',
  'fax'          => '041-549-1124',
  'mobile'       => '010-2311-8062',
  'email'        => 'ganggong@ganggong.or.kr',
  'office_hours' => '평일 09:00 ~ 18:00 (토·일요일 및 공휴일 휴무)',
  'fee_entry'    => '200000',
  'fee_annual'   => '300000',
  'bank'         => '기업은행 462-086296-01-012',
  'bank_owner'   => '(사)충남 강하게공부하는기업인협회',
];

$SITE = [];
foreach ($SITE_DEFAULT as $k => $v) {
  $SITE[$k] = setting($k, $v);
}

/** 금액 표기 — 200000 → 200,000 */
function won($v): string {
  return number_format((int)preg_replace('/[^0-9]/', '', (string)$v));
}

$MENU = [
  'about' => [
    'name' => '협회소개',
    'desc' => '설립 2014년 · 사단법인 · 회원기업 대상 교육과 교류 사업을 운영합니다',
    'sub'  => [
      'greeting'     => ['name' => '인사말',         'url' => 'about-greeting.php'],
      'vision'       => ['name' => '설립목적·비전',  'url' => 'about-vision.php'],
      'history'      => ['name' => '연혁',           'url' => 'about-history.php'],
      'organization' => ['name' => '조직도·임원진',  'url' => 'about-organization.php'],
      'location'     => ['name' => '오시는 길',      'url' => 'about-location.php'],
    ],
  ],
  'activity' => [
    'name' => '협회활동',
    'desc' => '교육사업 · 금찬/금방 · 6개 전문위원회 · 사회공헌 활동',
    'sub'  => [
      'education' => ['name' => '교육사업',       'url' => 'activity-education.php'],
      'network'   => ['name' => '금찬·금방',      'url' => 'activity-network.php'],
      'committee' => ['name' => '위원회',         'url' => 'activity-committee.php'],
      'volunteer' => ['name' => '봉사활동',       'url' => 'activity-volunteer.php'],
    ],
  ],
  'news' => [
    'name' => '정보마당',
    'desc' => '공지사항 · 활동 사진 · 서식 자료',
    'sub'  => [
      'notices'   => ['name' => '공지사항',    'url' => 'news-notices.php'],
      'gallery'   => ['name' => '활동 갤러리', 'url' => 'news-gallery.php'],
      'resources' => ['name' => '자료실',      'url' => 'news-resources.php'],
    ],
  ],
  'join' => [
    'name' => '회원가입',
    'desc' => '가입 대상 · 회원 혜택 · 절차 · 회비 안내',
    'sub'  => [
      'guide'   => ['name' => '회원가입 안내',   'url' => 'join-guide.php'],
      'apply'   => ['name' => '온라인 가입신청', 'url' => 'join-apply.php'],
      'contact' => ['name' => '문의하기',        'url' => 'join-contact.php'],
    ],
  ],
];

function h(string $v): string {
  return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

/** 슬러그로 서브메뉴 정보 조회 → ['top'=>, 'topName'=>, 'name'=>, 'url'=>] */
function find_menu(array $MENU, string $slug): ?array {
  foreach ($MENU as $topSlug => $top) {
    if (isset($top['sub'][$slug])) {
      return [
        'top'     => $topSlug,
        'topName' => $top['name'],
        'topDesc' => $top['desc'],
        'name'    => $top['sub'][$slug]['name'],
        'url'     => $top['sub'][$slug]['url'],
      ];
    }
  }
  return null;
}

/** 하위 호환 — 구 coming-soon.php 가 사용 */
function find_menu_name(array $MENU, string $slug): ?string {
  $m = find_menu($MENU, $slug);
  return $m['name'] ?? null;
}

/** 슬러그 → URL (없으면 index.php) */
function menu_url(array $MENU, string $slug): string {
  $m = find_menu($MENU, $slug);
  return $m['url'] ?? 'index.php';
}
