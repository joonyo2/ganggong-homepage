<?php
require_once __DIR__ . '/includes/nav.php';  // $SITE·$MENU·h()·KST 타임존
session_start();

$errors = [];
$done   = false;
$old    = ['name'=>'','company'=>'','phone'=>'','email'=>'','subject'=>'','message'=>''];

if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    $errors[] = '보안 토큰이 유효하지 않습니다. 페이지를 새로고침 후 다시 시도해 주세요.';
  }
  foreach ($old as $k => $_) { $old[$k] = trim($_POST[$k] ?? ''); }

  if ($old['name']    === '') $errors[] = '성명을 입력해 주세요.';
  if ($old['phone']   === '' && $old['email'] === '') $errors[] = '연락처 또는 이메일 중 하나는 입력해 주세요.';
  if ($old['subject'] === '') $errors[] = '제목을 입력해 주세요.';
  if ($old['message'] === '') $errors[] = '문의 내용을 입력해 주세요.';
  if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = '이메일 형식이 올바르지 않습니다.';
  }
  if (empty($_POST['agree'])) $errors[] = '개인정보 수집·이용에 동의해 주셔야 접수가 가능합니다.';

  if (!$errors) {
    // 1차 저장 — DB (관리자 콘솔에서 조회·처리)
    $saved = ex(
      'INSERT INTO inquiries (name, company, phone, email, subject, message, ip) VALUES (?,?,?,?,?,?,?)',
      [$old['name'], $old['company'], $old['phone'], $old['email'],
       $old['subject'], $old['message'], substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45)]
    );

    // 2차 보존 — DB 장애 시 CSV
    if ($saved === false) {
      $dir = __DIR__ . '/data';
      if (!is_dir($dir)) { @mkdir($dir, 0700, true); }
      $file = $dir . '/inquiries.csv';
      $new  = !file_exists($file) || filesize($file) === 0;
      $fp = @fopen($file, 'a');
      if ($fp) {
        if ($new) fputcsv($fp, ['접수일시','성명','기업명','연락처','이메일','제목','내용']);
        fputcsv($fp, [date('Y-m-d H:i:s'), $old['name'], $old['company'], $old['phone'],
                      $old['email'], $old['subject'], $old['message']]);
        fclose($fp);
      }
      error_log('[ganggong] 문의 DB 저장 실패 — CSV로 보존함');
    }

    $body = "성명 : {$old['name']}\n기업명 : {$old['company']}\n연락처 : {$old['phone']}\n이메일 : {$old['email']}\n제목 : {$old['subject']}\n\n{$old['message']}\n";
    @mail($SITE['email'], '[홈페이지] 문의 - ' . $old['subject'], $body,
          "Content-Type: text/plain; charset=UTF-8\r\nFrom: no-reply@ganggong.or.kr\r\n");

    $done = true;
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
    foreach ($old as $k => $_) { $old[$k] = ''; }
  }
}

$PAGE_SLUG = 'contact';
$pageDesc  = '(사)충남강공협회 문의하기 — 회원가입, 교육과정, 제휴·협력 문의를 남겨주세요.';
require __DIR__ . '/includes/subpage.php';
?>

<!-- 연락처 카드 -->
<div class="contact-cards">
  <div class="ct-card">
    <div class="ct-ico"><?= icon('phone', 28) ?></div>
    <div class="ct-h">전화 문의</div>
    <div class="ct-main"><?= h($SITE['tel']) ?></div>
    <div class="ct-sub">휴대전화 <?= h($SITE['mobile']) ?><br>평일 09:00 ~ 18:00</div>
  </div>
  <div class="ct-card">
    <div class="ct-ico"><?= icon('mail', 28) ?></div>
    <div class="ct-h">이메일</div>
    <div class="ct-main"><a href="mailto:<?= h($SITE['email']) ?>"><?= h($SITE['email']) ?></a></div>
    <div class="ct-sub">팩스 <?= h($SITE['fax']) ?></div>
  </div>
  <div class="ct-card">
    <div class="ct-ico"><?= icon('pin', 28) ?></div>
    <div class="ct-h">사무국</div>
    <div class="ct-main ct-addr"><?= h($SITE['addr']) ?></div>
    <div class="ct-sub"><a href="about-location.php">오시는 길 보기</a></div>
  </div>
</div>

<?php if ($done): ?>

  <div class="done-box">
    <div class="done-ico"><?= icon('check', 48) ?></div>
    <h3>문의가 접수되었습니다</h3>
    <p>
      남겨주신 내용은 협회 사무국으로 전달되었습니다.<br>
      확인 후 기재하신 연락처로 답변드리겠습니다.
    </p>
    <div class="actions">
      <a href="index.php" class="btn btn-back">홈으로</a>
      <a href="join-guide.php" class="btn btn-ghost">회원가입 안내</a>
    </div>
  </div>

<?php else: ?>

  <h3 class="block-title">온라인 문의</h3>

  <?php if ($errors): ?>
    <div class="err-box">
      <strong>입력을 확인해 주세요</strong>
      <ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <form method="post" class="form" novalidate>
    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
    <div class="form-grid">
      <div class="fld">
        <label for="name">성명 <span class="req-mark">*</span></label>
        <input type="text" id="name" name="name" value="<?= h($old['name']) ?>" required>
      </div>
      <div class="fld">
        <label for="company">기업(기관)명</label>
        <input type="text" id="company" name="company" value="<?= h($old['company']) ?>">
      </div>
      <div class="fld">
        <label for="phone">연락처</label>
        <input type="text" id="phone" name="phone" placeholder="010-0000-0000" value="<?= h($old['phone']) ?>">
      </div>
      <div class="fld">
        <label for="email">이메일</label>
        <input type="email" id="email" name="email" value="<?= h($old['email']) ?>">
      </div>
      <div class="fld fld-full">
        <label for="subject">제목 <span class="req-mark">*</span></label>
        <input type="text" id="subject" name="subject" value="<?= h($old['subject']) ?>" required>
      </div>
      <div class="fld fld-full">
        <label for="message">문의 내용 <span class="req-mark">*</span></label>
        <textarea id="message" name="message" rows="7" required><?= h($old['message']) ?></textarea>
      </div>
    </div>

    <div class="agree-box">
      <div class="agree-h">개인정보 수집·이용 동의</div>
      <div class="agree-body">
        <p><strong>수집 항목</strong> : 성명, 기업(기관)명, 연락처, 이메일, 문의 내용</p>
        <p><strong>수집 목적</strong> : 문의 접수 및 답변 회신</p>
        <p><strong>보유 기간</strong> : 답변 완료 후 1년</p>
      </div>
      <label class="agree-chk">
        <input type="checkbox" name="agree" value="1"> 위 개인정보 수집·이용에 동의합니다. <span class="req-mark">*</span>
      </label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-gold btn-lg">문의 보내기</button>
    </div>
  </form>

<?php endif; ?>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
