<?php
require_once __DIR__ . '/includes/nav.php';  // $SITE·$MENU·h()·KST 타임존
session_start();

// ── 접수 처리 ────────────────────────────────────────────────
$errors = [];
$done   = false;
$old    = [];

$FIELDS = [
  'applicant' => ['label' => '가입자명',        'req' => true],
  'birth'     => ['label' => '생년월일',        'req' => false],
  'company'   => ['label' => '기업(기관)명',    'req' => true],
  'ceo'       => ['label' => '대표자명',        'req' => true],
  'address'   => ['label' => '사업장 주소',     'req' => true],
  'product'   => ['label' => '주요 생산품/서비스','req' => false],
  'founded'   => ['label' => '설립연도',        'req' => false],
  'tel'       => ['label' => '전화',            'req' => false],
  'fax'       => ['label' => '팩스',            'req' => false],
  'mobile'    => ['label' => '휴대전화',        'req' => true],
  'email'     => ['label' => '이메일',          'req' => true],
  'referrer'  => ['label' => '추천인',          'req' => false],
  'memo'      => ['label' => '문의·전달사항',   'req' => false],
];

if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    $errors[] = '보안 토큰이 유효하지 않습니다. 페이지를 새로고침 후 다시 시도해 주세요.';
  }
  foreach ($FIELDS as $k => $f) {
    $old[$k] = trim($_POST[$k] ?? '');
    if ($f['req'] && $old[$k] === '') {
      $errors[] = $f['label'] . '을(를) 입력해 주세요.';
    }
  }
  if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = '이메일 형식이 올바르지 않습니다.';
  }
  if (empty($_POST['agree'])) {
    $errors[] = '개인정보 수집·이용에 동의해 주셔야 접수가 가능합니다.';
  }

  if (!$errors) {
    // 1차 저장 — DB (관리자 콘솔에서 조회·처리)
    $saved = ex(
      'INSERT INTO applications
         (applicant, birth, company, ceo, address, product, founded, tel, fax, mobile, email, referrer, memo, ip)
       VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
      [$old['applicant'], $old['birth'], $old['company'], $old['ceo'], $old['address'],
       $old['product'], $old['founded'], $old['tel'], $old['fax'], $old['mobile'],
       $old['email'], $old['referrer'], $old['memo'], substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45)]
    );

    // 2차 보존 — DB가 죽어 있어도 접수를 잃지 않도록 CSV에도 남긴다
    if ($saved === false) {
      $dir = __DIR__ . '/data';
      if (!is_dir($dir)) { @mkdir($dir, 0700, true); }
      $file = $dir . '/applications.csv';
      $new  = !file_exists($file) || filesize($file) === 0;
      $fp = @fopen($file, 'a');
      if ($fp) {
        if ($new) fputcsv($fp, array_merge(['접수일시'], array_column($FIELDS, 'label')));
        $row = [date('Y-m-d H:i:s')];
        foreach ($FIELDS as $k => $f) { $row[] = $old[$k]; }
        fputcsv($fp, $row);
        fclose($fp);
      }
      error_log('[ganggong] 가입신청 DB 저장 실패 — CSV로 보존함');
    }

    // 사무국 알림 메일 (호스팅 환경에 따라 미발송될 수 있어 실패해도 접수는 완료 처리)
    $to   = $SITE['email'];
    $subj = '[홈페이지] 회원가입 신청 - ' . $old['company'];
    $body = '';
    foreach ($FIELDS as $k => $f) { $body .= $f['label'] . ' : ' . $old[$k] . "\n"; }
    $head = "Content-Type: text/plain; charset=UTF-8\r\nFrom: no-reply@ganggong.or.kr\r\n";
    @mail($to, $subj, $body, $head);

    $done = true;
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
    $old = [];
  }
}

$PAGE_SLUG = 'apply';
$pageDesc  = '(사)충남강공협회 온라인 회원가입 신청 — 신청서를 작성해 주시면 사무국에서 연락드립니다.';
require __DIR__ . '/includes/subpage.php';
?>

<?php if ($done): ?>

  <div class="done-box">
    <div class="done-ico"><?= icon('check', 48) ?></div>
    <h3>가입 신청이 접수되었습니다</h3>
    <p>
      작성해 주신 내용은 협회 사무국으로 전달되었습니다.<br>
      내부 검토 후 담당자가 기재하신 연락처로 연락드리겠습니다.
    </p>
    <div class="done-info">
      <div><span>사무국</span><?= h($SITE['tel']) ?> / <?= h($SITE['mobile']) ?></div>
      <div><span>이메일</span><?= h($SITE['email']) ?></div>
    </div>
    <div class="actions">
      <a href="index.php" class="btn btn-back">홈으로</a>
      <a href="join-guide.php" class="btn btn-ghost">회원가입 안내 다시 보기</a>
    </div>
  </div>

<?php else: ?>

  <p class="lead-text">
    아래 항목을 작성해 주시면 협회 사무국에서 확인 후 연락드립니다.
    본 신청은 <?= h($SITE['name_full']) ?> 정관 제2장 제5조(회원의 자격)에 따른 가입 신청입니다.
    <span class="req-mark">*</span> 표시는 필수 항목입니다.
  </p>

  <?php if ($errors): ?>
    <div class="err-box">
      <strong>입력을 확인해 주세요</strong>
      <ul>
        <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" class="form" novalidate>
    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">

    <h3 class="block-title">신청인 정보</h3>
    <div class="form-grid">
      <div class="fld">
        <label for="applicant">가입자명 <span class="req-mark">*</span></label>
        <input type="text" id="applicant" name="applicant" value="<?= h($old['applicant'] ?? '') ?>" required>
      </div>
      <div class="fld">
        <label for="birth">생년월일</label>
        <input type="text" id="birth" name="birth" placeholder="예) 1975-03-14" value="<?= h($old['birth'] ?? '') ?>">
      </div>
    </div>

    <h3 class="block-title">기업 정보</h3>
    <div class="form-grid">
      <div class="fld">
        <label for="company">기업(기관)명 <span class="req-mark">*</span></label>
        <input type="text" id="company" name="company" value="<?= h($old['company'] ?? '') ?>" required>
      </div>
      <div class="fld">
        <label for="ceo">대표자명 <span class="req-mark">*</span></label>
        <input type="text" id="ceo" name="ceo" value="<?= h($old['ceo'] ?? '') ?>" required>
      </div>
      <div class="fld fld-full">
        <label for="address">사업장 주소 <span class="req-mark">*</span></label>
        <input type="text" id="address" name="address" value="<?= h($old['address'] ?? '') ?>" required>
      </div>
      <div class="fld">
        <label for="product">주요 생산품 / 서비스</label>
        <input type="text" id="product" name="product" value="<?= h($old['product'] ?? '') ?>">
      </div>
      <div class="fld">
        <label for="founded">설립연도</label>
        <input type="text" id="founded" name="founded" placeholder="예) 2008" value="<?= h($old['founded'] ?? '') ?>">
      </div>
    </div>

    <h3 class="block-title">연락처</h3>
    <div class="form-grid">
      <div class="fld">
        <label for="tel">전화</label>
        <input type="text" id="tel" name="tel" value="<?= h($old['tel'] ?? '') ?>">
      </div>
      <div class="fld">
        <label for="fax">팩스</label>
        <input type="text" id="fax" name="fax" value="<?= h($old['fax'] ?? '') ?>">
      </div>
      <div class="fld">
        <label for="mobile">휴대전화 <span class="req-mark">*</span></label>
        <input type="text" id="mobile" name="mobile" placeholder="010-0000-0000" value="<?= h($old['mobile'] ?? '') ?>" required>
      </div>
      <div class="fld">
        <label for="email">이메일 <span class="req-mark">*</span></label>
        <input type="email" id="email" name="email" value="<?= h($old['email'] ?? '') ?>" required>
      </div>
      <div class="fld">
        <label for="referrer">추천인</label>
        <input type="text" id="referrer" name="referrer" placeholder="추천해 주신 회원명" value="<?= h($old['referrer'] ?? '') ?>">
      </div>
    </div>

    <h3 class="block-title">전달사항</h3>
    <div class="fld fld-full">
      <label for="memo">문의·전달사항</label>
      <textarea id="memo" name="memo" rows="5" placeholder="협회에 궁금하신 점이나 전달하실 내용을 적어주세요."><?= h($old['memo'] ?? '') ?></textarea>
    </div>

    <div class="agree-box">
      <div class="agree-h">개인정보 수집·이용 동의</div>
      <div class="agree-body">
        <p><strong>수집 항목</strong> : 가입자명, 생년월일, 기업(기관)명, 대표자명, 사업장 주소, 생산품/서비스, 설립연도, 연락처(전화·팩스·휴대전화·이메일), 추천인</p>
        <p><strong>수집 목적</strong> : 회원 가입 심사, 회원 관리, 협회 활동 및 사업 안내</p>
        <p><strong>보유 기간</strong> : 회원 탈퇴 시 또는 수집 목적 달성 시까지</p>
        <p class="muted">※ 동의를 거부하실 수 있으나, 이 경우 회원가입 신청 접수가 제한됩니다.</p>
      </div>
      <label class="agree-chk">
        <input type="checkbox" name="agree" value="1"> 위 개인정보 수집·이용에 동의합니다. <span class="req-mark">*</span>
      </label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-gold btn-lg">가입 신청하기</button>
      <a href="join-guide.php" class="btn btn-ghost">가입 안내로 돌아가기</a>
    </div>
  </form>

  <div class="note-box">
    ※ 서식으로 제출하시려면 <a href="assets/files/강공회_회원가입신청서.pdf" download>회원가입 신청서(PDF)</a>를
    내려받아 작성 후 이메일(<?= h($SITE['email']) ?>) 또는 팩스(<?= h($SITE['fax']) ?>)로 보내주셔도 됩니다.
  </div>

<?php endif; ?>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
