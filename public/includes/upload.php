<?php
// 파일 업로드 — 확장자·MIME 이중 확인 후 안전한 이름으로 저장.
// 반환: ['path' => 'uploads/gallery/xxx.jpg', 'size' => 12345] 또는 ['error' => '...']

const UPLOAD_MAX_BYTES = 8 * 1024 * 1024;   // 8MB

const IMAGE_TYPES = [
  'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
  'png' => 'image/png',  'gif'  => 'image/gif',
  'webp'=> 'image/webp',
];

const DOC_TYPES = [
  'pdf'  => 'application/pdf',
  'hwp'  => 'application/x-hwp',
  'hwpx' => 'application/hwp+zip',
  'doc'  => 'application/msword',
  'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
  'xls'  => 'application/vnd.ms-excel',
  'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
  'ppt'  => 'application/vnd.ms-powerpoint',
  'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
  'zip'  => 'application/zip',
];

/**
 * @param array  $file    $_FILES['x']
 * @param string $subdir  'gallery' | 'files'
 * @param string $kind    'image' | 'doc'
 */
function save_upload(array $file, string $subdir, string $kind = 'image'): array {
  if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
    return ['error' => '파일이 선택되지 않았습니다.'];
  }
  if ($file['error'] !== UPLOAD_ERR_OK) {
    $msg = match ($file['error']) {
      UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => '파일이 너무 큽니다.',
      UPLOAD_ERR_PARTIAL   => '파일 전송이 중단되었습니다. 다시 시도해 주세요.',
      UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => '서버에 파일을 저장할 수 없습니다.',
      default => '파일 업로드에 실패했습니다.',
    };
    return ['error' => $msg];
  }
  if (!is_uploaded_file($file['tmp_name'])) {
    return ['error' => '올바르지 않은 업로드입니다.'];
  }
  if ($file['size'] > UPLOAD_MAX_BYTES) {
    return ['error' => '파일 용량은 ' . (UPLOAD_MAX_BYTES / 1024 / 1024) . 'MB 이하여야 합니다.'];
  }

  $allowed = $kind === 'image' ? IMAGE_TYPES : DOC_TYPES;
  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  if (!isset($allowed[$ext])) {
    return ['error' => '허용되지 않는 형식입니다. (' . implode(', ', array_unique(array_keys($allowed))) . ')'];
  }

  // 이미지는 실제 이미지인지까지 확인한다 (확장자만 바꾼 파일 차단)
  if ($kind === 'image') {
    $info = @getimagesize($file['tmp_name']);
    if ($info === false || !str_starts_with($info['mime'], 'image/')) {
      return ['error' => '이미지 파일이 아닙니다.'];
    }
  }

  $dir = dirname(__DIR__) . '/uploads/' . $subdir;
  if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
    return ['error' => '저장 폴더를 만들 수 없습니다: uploads/' . $subdir];
  }

  // 원본 이름은 참고용으로만 남기고, 실제 파일명은 안전한 문자로만 만든다
  $base = pathinfo($file['name'], PATHINFO_FILENAME);
  $base = preg_replace('/[^가-힣a-zA-Z0-9_\-]/u', '_', $base);
  $base = mb_substr(trim($base, '_'), 0, 40) ?: 'file';
  $name = $base . '_' . date('Ymd') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;

  if (!@move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
    return ['error' => '파일 저장에 실패했습니다. 폴더 권한을 확인해 주세요.'];
  }
  @chmod($dir . '/' . $name, 0644);

  return ['path' => 'uploads/' . $subdir . '/' . $name, 'size' => (int)$file['size']];
}

/** 업로드 폴더 안의 파일만 지운다 (경로 탈출 차단) */
function delete_upload(?string $relPath): void {
  if (!$relPath || !str_starts_with($relPath, 'uploads/')) return;
  $full = realpath(dirname(__DIR__) . '/' . $relPath);
  $root = realpath(dirname(__DIR__) . '/uploads');
  if ($full && $root && str_starts_with($full, $root) && is_file($full)) {
    @unlink($full);
  }
}

function human_size(?int $bytes): string {
  if (!$bytes) return '';
  if ($bytes >= 1048576) return round($bytes / 1048576, 1) . 'MB';
  if ($bytes >= 1024)    return round($bytes / 1024) . 'KB';
  return $bytes . 'B';
}
