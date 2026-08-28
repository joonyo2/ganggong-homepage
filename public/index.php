<?php
$pageTitle = '(사)충남강공협회 | 충남 강하게공부하는기업인협회';
$pageDesc  = '생존의 연대를 넘어 성장의 꽃을 피우는 동행. (사)충남 강하게공부하는기업인협회 공식 홈페이지.';
require __DIR__ . '/includes/header.php';

// 메인에 싣는 데이터 — 모두 관리자 콘솔에서 관리한다.
$PARTNERS   = items('partner');
$HISTORY    = items_grouped('history');
$MAIN_NEWS  = q('SELECT category, title, published_at FROM notices
                  WHERE is_published = 1
                  ORDER BY is_pinned DESC, published_at DESC, id DESC LIMIT 5');
$STAT_COMM  = count(items('committee'));
?>

<!-- ===== Hero / Main visual ===== -->
<section class="hero">
  <div class="container hero-inner">
    <div class="hero-text">
      <div class="eyebrow">SINCE 2014 · 사단법인</div>
      <h1>배움과 실천으로<br>함께 성장하는 기업인 공동체</h1>
      <p class="slogan">
        <span class="red">생존</span>의 연대를 넘어
        <span class="gold">성장</span>의 꽃을 피우는 동행
      </p>
      <div class="cta">
        <a href="about-greeting.php" class="btn btn-gold">협회 소개</a>
        <a href="join-guide.php" class="btn btn-outline">회원가입 안내</a>
      </div>
    </div>
    <div class="hero-stats">
      <div class="stat"><div class="num">2014</div><div class="label">설립연도</div></div>
      <div class="stat"><div class="num"><?= $STAT_COMM ?></div><div class="label">전문위원회</div></div>
      <div class="stat"><div class="num">20</div><div class="label">회 / 연 교육과정</div></div>
      <div class="stat"><div class="num">40+</div><div class="label">협력기관 MOU</div></div>
    </div>
  </div>
</section>

<!-- ===== Quick links ===== -->
<section class="quicklinks">
  <div class="container">
    <a class="ql" href="about-greeting.php">
      <span class="ql-ico"><?= icon('institution', 30) ?></span><span class="ql-t">협회소개</span>
      <span class="ql-d">강공회는 어떤 모임인가</span>
    </a>
    <a class="ql" href="activity-education.php">
      <span class="ql-ico"><?= icon('book', 30) ?></span><span class="ql-t">교육사업</span>
      <span class="ql-d">혁신 경영자 과정</span>
    </a>
    <a class="ql" href="activity-committee.php">
      <span class="ql-ico"><?= icon('compass', 30) ?></span><span class="ql-t">위원회</span>
      <span class="ql-d">6개 전문위원회 활동</span>
    </a>
    <a class="ql" href="join-guide.php">
      <span class="ql-ico"><?= icon('signature', 30) ?></span><span class="ql-t">회원가입</span>
      <span class="ql-d">함께할 기업을 찾습니다</span>
    </a>
  </div>
</section>

<!-- ===== VISION / MISSION 요약 ===== -->
<section class="vm-intro">
  <div class="container">
    <div class="section-title">
      <div class="kicker">VISION &amp; MISSION</div>
      <h2>배움과 실천으로 함께 성장하는<br>강한 기업인 공동체</h2>
      <p class="sub">
        지역 기업인들이 끊임없이 배우고 소통하며 변화와 혁신을 만들어가는
        지속가능한 기업문화를 만들어갑니다.
      </p>
    </div>
    <div class="value-grid">
      <div class="value-card"><div class="value-en">LEARNING</div><div class="value-ko">배움</div><p>경영·산업·AI 교육을 연 20회 운영합니다</p></div>
      <div class="value-card"><div class="value-en">GROWTH</div><div class="value-ko">성장</div><p>지원사업·판로 정보를 회원기업에 연결합니다</p></div>
      <div class="value-card"><div class="value-en">TOGETHER</div><div class="value-ko">상생</div><p>회원기업 간 교류와 공동사업을 추진합니다</p></div>
      <div class="value-card"><div class="value-en">CONVERGENCE</div><div class="value-ko">융합</div><p>대학·유관기관과 40여 건의 협약을 맺고 있습니다</p></div>
    </div>
    <div class="more-wrap"><a href="about-vision.php" class="btn-more">설립목적·비전 자세히 보기</a></div>
  </div>
</section>

<!-- ===== 4대 핵심활동 ===== -->
<section class="goals">
  <div class="container">
    <div class="section-title">
      <div class="kicker">OUR ACTIVITIES</div>
      <h2>강공회 4대 핵심 활동</h2>
      <p class="sub">회원기업이 실제로 참여하는 네 가지 활동입니다.</p>
    </div>
    <div class="goals-grid">
      <a class="goal-card" href="activity-education.php">
        <div class="num">01</div><div class="ico"><?= icon('book', 40) ?></div>
        <h4>교육사업</h4>
        <p>충남 비즈니스 혁신 경영자 과정을 봄·가을 각 10회 운영합니다. 대상은 최고경영자·임원·2세 경영인입니다.</p>
      </a>
      <a class="goal-card" href="activity-network.php">
        <div class="num">02</div><div class="ico"><?= icon('partners', 40) ?></div>
        <h4>금찬 · 금방</h4>
        <p>교육 직후 금찬(오찬)에서 정보를 교류하고, 금방으로 회원사·유관기관을 직접 방문합니다.</p>
      </a>
      <a class="goal-card" href="activity-committee.php">
        <div class="num">03</div><div class="ico"><?= icon('compass', 40) ?></div>
        <h4>전문위원회</h4>
        <p>지원사업·홍보·학술·협력·수출마케팅·AI 6개 위원회가 분야별로 사업을 맡습니다.</p>
      </a>
      <a class="goal-card" href="activity-volunteer.php">
        <div class="num">04</div><div class="ico"><?= icon('giving', 40) ?></div>
        <h4>나눔 봉사</h4>
        <p>독거노인 후원물품 전달, 소아암 환아 후원 등을 회원기업이 공동으로 진행합니다.</p>
      </a>
    </div>
  </div>
</section>

<!-- ===== Info area: 공지 / 교육 / 회원가입 ===== -->
<section class="info">
  <div class="container info-grid">

    <div class="info-card">
      <div class="info-head">
        <h3>공지사항</h3>
        <a href="news-notices.php" class="more">+ 더보기</a>
      </div>
      <ul class="info-list">
        <?php foreach ($MAIN_NEWS as $n): ?>
          <li><a href="news-notices.php">
            <span class="t"><?= h($n['title']) ?></span>
            <span class="d"><?= h(str_replace('-', '.', $n['published_at'])) ?></span>
          </a></li>
        <?php endforeach; ?>
        <?php if (!$MAIN_NEWS): ?>
          <li><a href="news-notices.php"><span class="t">등록된 공지가 없습니다</span><span class="d">—</span></a></li>
        <?php endif; ?>
      </ul>
    </div>

    <div class="info-card">
      <div class="info-head">
        <h3>교육 · 네트워크</h3>
        <a href="activity-education.php" class="more">+ 더보기</a>
      </div>
      <ul class="info-list">
        <li><a href="activity-education.php"><span class="t">충남 비즈니스 혁신 경영자 과정</span><span class="d">봄·가을</span></a></li>
        <li><a href="activity-education.php"><span class="t">매주 금요일 11:00~13:00 · 각 10회</span><span class="d">정기</span></a></li>
        <li><a href="activity-network.php"><span class="t">금찬 — 금요일 오찬 네트워크</span><span class="d">주간</span></a></li>
        <li><a href="activity-network.php"><span class="t">금방 — 기업·기관 현장 방문</span><span class="d">수시</span></a></li>
        <li><a href="activity-committee.php"><span class="t">AI위원회 — 생성형 AI 실무 활용</span><span class="d">신설</span></a></li>
      </ul>
    </div>

    <div class="info-card">
      <div class="info-head">
        <h3>회원 안내</h3>
        <a href="join-guide.php" class="more">+ 더보기</a>
      </div>
      <ul class="info-list">
        <li><a href="join-guide.php"><span class="t">가입 대상 — 충남지역 기업인·대표</span><span class="d">상시</span></a></li>
        <li><a href="join-guide.php"><span class="t">입회비 <?= won($SITE['fee_entry']) ?>원 / 연회비 <?= won($SITE['fee_annual']) ?>원</span><span class="d">회비</span></a></li>
        <li><a href="join-apply.php"><span class="t">온라인 가입신청 바로가기</span><span class="d">신청</span></a></li>
        <li><a href="news-resources.php"><span class="t">회원가입 신청서 다운로드</span><span class="d">서식</span></a></li>
        <li><a href="join-contact.php"><span class="t">가입·제휴 문의하기</span><span class="d">문의</span></a></li>
      </ul>
    </div>

  </div>
</section>

<!-- ===== 주요 연혁 ===== -->
<section class="timeline">
  <div class="container">
    <div class="section-title">
      <div class="kicker">MILESTONES</div>
      <h2>강공회 주요 연혁</h2>
      <p class="sub">2014년 발대식부터 현재까지</p>
    </div>
    <div class="timeline-wrap">
      <?php foreach ($HISTORY as $year => $list): ?>
        <div class="tl-item">
          <div class="tl-year"><?= h($year) ?></div>
          <div class="tl-content"><?= h(implode(' · ', array_column($list, 'title'))) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="more-wrap"><a href="about-history.php" class="btn-more">전체 연혁 보기</a></div>
  </div>
</section>

<!-- ===== 협력기관 ===== -->
<section class="partners">
  <div class="container">
    <div class="section-title">
      <div class="kicker">PARTNERS</div>
      <h2>함께하는 협력기관</h2>
      <p class="sub">지자체·유관기관·대학 40여 곳과 업무협약을 맺고 있습니다.</p>
    </div>
    <div class="partner-grid">
      <?php foreach ($PARTNERS as $p): ?>
        <div class="partner-cell"><?= h($p['title']) ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== CTA 띠배너 ===== -->
<section class="cta-band">
  <div class="container cta-band-inner">
    <div class="cta-band-text">
      <h2>기업의 성장은 혼자보다 함께할 때 더 커집니다</h2>
      <p>충남 지역 기업인 네트워크에 합류하여 교육·협력·성장의 기회를 누리세요.</p>
    </div>
    <a href="join-apply.php" class="btn btn-gold btn-lg">온라인 가입신청</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
