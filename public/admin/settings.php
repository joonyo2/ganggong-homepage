<?php
require_once __DIR__ . '/../includes/auth.php';
admin_session_start();
require_super();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check()) { flash('보안 토큰이 유효하지 않습니다.', 'err'); }
  else {
    $n = 0;
    foreach ($_POST['s'] ?? [] as $key => $val) {
      // 화면에 있던 키만 저장한다 (임의 키 주입 차단)
      $exists = (int)qv('SELECT COUNT(*) FROM site_settings WHERE setting_key = ?', [$key], 0);
      if ($exists) {
        ex('UPDATE site_settings SET setting_value = ? WHERE setting_key = ?', [trim((string)$val), $key]);
        $n++;
      }
    }
    admin_log('update', 'site_settings', "$n개 항목 저장");
    flash("사이트 설정 {$n}개 항목을 저장했습니다.");
  }
  header('Location: settings.php'); exit;
}

$rows = settings_all();

$ADMIN_TITLE = '사이트 설정';
$ADMIN_NAV   = 'settings';
require __DIR__ . '/_layout.php';
?>

<div class="card">
  <div class="card-h"><div>
    <h2>사이트 공통 정보</h2>
    <div class="sub">여기서 바꾸면 홈페이지 <strong>전 페이지</strong>(헤더·푸터·오시는길·회원가입 안내)에 즉시 반영됩니다</div>
  </div></div>
  <div class="card-b">
    <?php if (!$rows): ?>
      <div class="empty"><span class="empty-ico"><?= icon('gear', 34) ?></span>설정 항목이 없습니다. 설치 시 초기 데이터를 넣었는지 확인해 주세요.</div>
    <?php else: ?>
      <form method="post">
        <?= csrf_field() ?>
        <div class="form-grid">
          <?php foreach ($rows as $r):
            $isMoney = str_starts_with($r['setting_key'], 'fee_'); ?>
            <div class="fld <?= $r['input_type'] === 'textarea' || in_array($r['setting_key'], ['addr','name_full','slogan','bank_owner','office_hours'], true) ? 'fld-full' : '' ?>">
              <label for="s_<?= h($r['setting_key']) ?>"><?= h($r['label']) ?></label>
              <?php if ($r['input_type'] === 'textarea'): ?>
                <textarea id="s_<?= h($r['setting_key']) ?>" name="s[<?= h($r['setting_key']) ?>]" rows="3"><?= h($r['setting_value']) ?></textarea>
              <?php else: ?>
                <input type="text" id="s_<?= h($r['setting_key']) ?>" name="s[<?= h($r['setting_key']) ?>]"
                       value="<?= h($r['setting_value']) ?>">
              <?php endif; ?>
              <?php if ($isMoney): ?>
                <span class="hint">숫자만 입력하세요. 홈페이지에는 <?= number_format((int)preg_replace('/\D/', '', (string)$r['setting_value'])) ?>원 으로 표시됩니다.</span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="form-actions">
          <button class="btn btn-pri">설정 저장</button>
          <a href="../index.php" target="_blank" rel="noopener" class="btn btn-gho">홈페이지에서 확인</a>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/_layout-foot.php'; ?>
