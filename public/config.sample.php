<?php
// 이 파일을 config.php 로 복사해 실제 값을 채운다. config.php 는 git·배포 대상에서 제외.
return [
  'db' => [
    'host'    => 'localhost',
    'name'    => 'ganggong',
    'user'    => 'ganggong',
    'pass'    => '여기에_DB_비밀번호',
    'charset' => 'utf8mb4',
  ],
  // 사이트 루트 기준 URL 경로 (끝에 / 없음). 로컬은 '' , 닷홈은 '/php/ganggong'
  'base_url' => '',
  // 개발 중에만 true. 운영에서는 반드시 false (오류 상세가 화면에 노출됨)
  'debug' => false,
];
