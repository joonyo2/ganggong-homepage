<?php
$PAGE_SLUG = 'organization';
$pageDesc  = '(사)충남강공협회 조직도 및 임원진 — 회장·부회장·사무국·6개 전문위원회·학술위원·전문위원.';
require __DIR__ . '/includes/subpage.php';

// 조직 구성 — 관리자 콘솔(admin/lists.php)에서 관리한다.
$OFFICER    = items_grouped('officer');    // 구분(회장/수석부회장/감사/고문/사무국/부회장)별
$DIRECTORS  = items('director');
$COMMITTEES = items('committee');
$STANDING   = items('standing');
$SCHOLARS   = items('scholar');
$EXPERTS    = items_grouped('expert');     // 내부 / 외부

/** 한 구분의 항목을 「성명」 배열로 */
function names(array $group): array {
  return array_map(fn($r) => $r['title'], $group);
}
/** 한 구분의 첫 사람 (회장·수석부회장처럼 1인인 자리) */
function one(array $groups, string $key): ?array {
  return $groups[$key][0] ?? null;
}

$chief = one($OFFICER, '회장');
$vice1 = one($OFFICER, '수석부회장');
?>

<p class="lead-text">
  회장 아래 <strong>수석부회장·부회장단</strong>과 <strong>사무국</strong>이 운영을 맡고,
  <strong><?= count($COMMITTEES) ?>개 전문위원회</strong>가 분야별 사업을 담당합니다.
  <strong>학술위원</strong>(선문대학교 교수진)과 변리사·변호사·경영지도사 등 <strong>전문위원</strong>이
  회원기업의 현안을 상담합니다.
</p>

<!-- ===== 조직도 ===== -->
<h3 class="block-title">조직도</h3>

<div class="orgchart">

  <!-- 최상단: 고문 / 회장 / 감사 -->
  <div class="org-top">
    <div class="org-box org-side">
      <div class="ob-h">고문</div>
      <div class="ob-b ob-names">
        <?php foreach ($OFFICER['고문'] ?? [] as $o): ?><span><?= h($o['title']) ?></span><?php endforeach; ?>
        <?php if (empty($OFFICER['고문'])): ?><span class="muted">—</span><?php endif; ?>
      </div>
    </div>
    <div class="org-box org-chief">
      <div class="ob-h">회장</div>
      <div class="ob-b ob-name"><?= h($chief['title'] ?? '—') ?></div>
    </div>
    <div class="org-box org-side">
      <div class="ob-h">감사</div>
      <div class="ob-b">
        <?php foreach ($OFFICER['감사'] ?? [] as $o): ?>
          <div><?= h($o['subtitle']) ?> <?= h($o['title']) ?></div>
        <?php endforeach; ?>
        <?php if (empty($OFFICER['감사'])): ?><span class="muted">—</span><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="org-line"></div>

  <div class="org-row-center">
    <div class="org-box org-lv2">
      <div class="ob-h">수석부회장</div>
      <div class="ob-b ob-name"><?= h($vice1['title'] ?? '—') ?></div>
    </div>
  </div>

  <div class="org-line"></div>

  <div class="org-box org-wide">
    <div class="ob-h">부회장</div>
    <div class="ob-b ob-names">
      <?php foreach ($OFFICER['부회장'] ?? [] as $o): ?><span><?= h($o['title']) ?></span><?php endforeach; ?>
    </div>
  </div>

  <div class="org-line"></div>

  <!-- 사무국 -->
  <div class="org-cols org-cols-3">
    <?php foreach ($OFFICER['사무국'] ?? [] as $o): ?>
      <div class="org-box">
        <div class="ob-h"><?= h($o['subtitle']) ?></div>
        <div class="ob-b ob-name"><?= h($o['title']) ?></div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="org-line"></div>

  <!-- 전문위원회 -->
  <div class="org-cols org-cols-6">
    <?php foreach ($COMMITTEES as $c): ?>
      <div class="org-box org-comm">
        <div class="ob-h"><?= h($c['title']) ?></div>
        <div class="ob-b">위원장 <strong><?= h($c['subtitle'] ?: '—') ?></strong></div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- 상설위원회 -->
  <?php if ($STANDING): ?>
    <div class="org-cols org-cols-2 org-gap">
      <?php foreach ($STANDING as $s): ?>
        <div class="org-box">
          <div class="ob-h"><?= h($s['title']) ?></div>
          <div class="ob-b">위원장 <?= h($s['subtitle'] ?: '—') ?><?= $s['description'] ? ' · ' . h($s['description']) : '' ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- 등기이사 -->
  <?php if ($DIRECTORS): ?>
    <div class="org-box org-wide org-gap">
      <div class="ob-h">등기이사</div>
      <div class="ob-b ob-names">
        <?php foreach ($DIRECTORS as $d): ?><span><?= h($d['title']) ?></span><?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<div class="dl-row">
  <a class="dl-btn" href="assets/files/강공회_조직도.pdf" target="_blank" rel="noopener">
    <span class="dl-ico"><?= icon('document', 22) ?></span>
    <span class="dl-txt"><strong>강공회 조직도</strong><span>PDF 원본 보기</span></span>
  </a>
</div>

<!-- ===== 학술위원 ===== -->
<?php if ($SCHOLARS): ?>
  <h3 class="block-title">학술위원</h3>
  <p class="block-desc">선문대학교 교수진으로 구성되며, 교육과정 발굴과 산업 정보 연구를 맡습니다.</p>
  <div class="chip-grid">
    <?php foreach ($SCHOLARS as $s): ?>
      <div class="chip-card">
        <div class="chip-name"><?= h($s['title']) ?></div>
        <?php if ($s['subtitle']): ?><div class="chip-sub"><?= h($s['subtitle']) ?></div><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<!-- ===== 전문위원 ===== -->
<?php if ($EXPERTS): ?>
  <h3 class="block-title">전문위원</h3>
  <p class="block-desc">지식재산·법률·경영 분야 자격 보유자가 회원기업의 현안을 상담합니다.</p>
  <div class="two-col">
    <?php foreach (['내부', '외부'] as $g): if (empty($EXPERTS[$g])) continue; ?>
      <div class="col-card">
        <div class="cc-h"><?= h($g) ?> 전문위원</div>
        <table class="tbl tbl-sm">
          <tbody>
            <?php foreach ($EXPERTS[$g] as $e): ?>
              <tr><th><?= h($e['subtitle']) ?></th><td><?= h($e['title']) ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<!-- ===== 대표 임원 연락처 ===== -->
<?php
// 소속·연락처(description)가 적힌 임원만 연락처 표에 싣는다
$CONTACTS = [];
foreach (['회장', '사무국'] as $g) {
  foreach ($OFFICER[$g] ?? [] as $o) {
    if (!empty($o['description'])) $CONTACTS[] = $o;
  }
}
?>
<?php if ($CONTACTS): ?>
  <h3 class="block-title">주요 임원 연락처</h3>
  <table class="tbl">
    <thead><tr><th>직위</th><th>성명</th><th>소속·연락처</th></tr></thead>
    <tbody>
      <?php foreach ($CONTACTS as $c): ?>
        <tr>
          <td><?= h($c['subtitle'] ?: '—') ?></td>
          <td><?= h($c['title']) ?></td>
          <td><?= h($c['description']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
