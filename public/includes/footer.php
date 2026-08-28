</main>

<!-- Family site bar -->
<div class="family">
  <div class="container family-inner">
    <span class="family-label">관련 기관</span>
    <div class="family-items">
      <span>충청남도</span>
      <span>중소벤처기업진흥공단 충남지역본부</span>
      <span>충남테크노파크</span>
      <span>충남경제진흥원</span>
      <span>KOTRA</span>
      <span>선문대학교 앵커사업단</span>
    </div>
  </div>
</div>

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="foot-col foot-brand">
      <div class="foot-title"><?= h($SITE['name_short']) ?></div>
      <div class="foot-sub">충남 강하게공부하는기업인협회</div>
      <p class="foot-slogan">
        <span class="red">생존</span>의 연대를 넘어
        <span class="gold">성장</span>의 꽃을 피우는 동행
      </p>
    </div>
    <div class="foot-col">
      <div class="foot-h">사무국</div>
      <ul class="foot-list">
        <li><?= h($SITE['addr']) ?></li>
        <li>Tel. <?= h($SITE['tel']) ?> &nbsp; Fax. <?= h($SITE['fax']) ?></li>
        <li>E-mail. <?= h($SITE['email']) ?></li>
      </ul>
    </div>
    <div class="foot-col">
      <div class="foot-h">협회소개</div>
      <ul class="foot-list">
        <li><a href="about-greeting.php">인사말</a></li>
        <li><a href="about-vision.php">설립목적·비전</a></li>
        <li><a href="about-organization.php">조직도·임원진</a></li>
        <li><a href="about-location.php">오시는 길</a></li>
      </ul>
    </div>
    <div class="foot-col">
      <div class="foot-h">참여하기</div>
      <ul class="foot-list">
        <li><a href="activity-education.php">교육사업</a></li>
        <li><a href="news-notices.php">공지사항</a></li>
        <li><a href="join-guide.php">회원가입 안내</a></li>
        <li><a href="join-apply.php">온라인 가입신청</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      <span>COPYRIGHT © <?= date('Y') ?> <?= h($SITE['name_short']) ?>. ALL RIGHTS RESERVED.</span>
    </div>
  </div>
</footer>

<script>
  // 모바일 햄버거 토글
  (function(){
    var btn = document.querySelector('.nav-toggle');
    var nav = document.querySelector('.main-nav');
    if(!btn || !nav) return;
    btn.addEventListener('click', function(){
      var open = nav.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    // 모바일에서 1뎁스 탭으로 하위 토글
    document.querySelectorAll('.nav-item > .nav-link').forEach(function(a){
      a.addEventListener('click', function(e){
        if(window.innerWidth <= 900){
          e.preventDefault();
          a.parentElement.classList.toggle('open');
        }
      });
    });
  })();
</script>
</body>
</html>
