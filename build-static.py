#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""공개 페이지를 정적 HTML로 뽑아 GitHub Pages 에 올릴 스냅샷을 만든다.

목적: 협회·사무국이 «화면»을 확인하는 것. 호스팅 없이 링크 하나로 보여주기 위함이다.

한계 (스냅샷이므로 당연히 안 되는 것):
  · 회원가입·문의 폼 제출        → 안내 배너로 대체
  · 관리자 콘솔                  → 제외
  · DB 내용은 «뽑은 시점»으로 고정 → 다시 뽑아야 반영된다

실행: python3 build-static.py            (로컬 서버가 떠 있어야 한다)
      python3 build-static.py --src http://localhost:8899 --out site
"""

import re
import shutil
import sys
import urllib.request
from pathlib import Path

SRC  = "http://localhost:8899"
OUT  = Path(__file__).parent / "site"
PUB  = Path(__file__).parent / "public"

PAGES = [
    "index", "about-greeting", "about-vision", "about-history",
    "about-organization", "about-location",
    "activity-education", "activity-network", "activity-committee", "activity-volunteer",
    "news-notices", "news-gallery", "news-resources",
    "join-guide", "join-apply", "join-contact",
]

ASSET_DIRS = ["assets", "uploads"]

BANNER = """
<div class="preview-note">
  <strong>미리보기</strong> — 협회 검토용 정적 화면입니다.
  실제 홈페이지에서는 <b>회원가입·문의 접수</b>와 <b>관리자 콘솔</b>이 동작하며,
  공지·갤러리·자료실은 관리자 화면에서 직접 등록·수정합니다.
</div>
"""

BANNER_CSS = """
<style>
.preview-note{
  background:#FFF3E0;border-bottom:1px solid #f0d4a8;color:#8a5200;
  font-size:14px;line-height:1.6;padding:11px 24px;text-align:center;
}
.preview-note b,.preview-note strong{font-weight:800}
@media (max-width:640px){.preview-note{font-size:13px;padding:10px 16px;text-align:left}}
</style>
"""


def fetch(path: str) -> str:
    with urllib.request.urlopen(f"{SRC}/{path}", timeout=20) as r:
        return r.read().decode("utf-8")


def rewrite(html: str) -> str:
    # 1) 페이지 링크 .php → .html  (쿼리스트링이 붙은 것도 함께)
    def link(m):
        name = m.group(2)
        return f'{m.group(1)}="{name}.html"' if name in PAGES else m.group(0)
    html = re.sub(r'(href|action)="([a-z0-9\-]+)\.php(?:\?[^"]*)?"', link, html)

    # 2) 정적 스냅샷에서 못 하는 것 정리
    #    폼 제출 → 막고, 관리자 링크 → 제거
    html = html.replace('<form method="post"', '<form method="post" onsubmit="return false"')
    html = re.sub(r'<a[^>]+href="admin/[^"]*"[^>]*>.*?</a>', '', html, flags=re.S)

    # 3) 미리보기 배너 삽입
    html = html.replace("</head>", BANNER_CSS + "</head>", 1)
    html = html.replace("<body>", "<body>" + BANNER, 1)
    return html


def main():
    global SRC, OUT
    a = sys.argv[1:]
    if "--src" in a: SRC = a[a.index("--src") + 1].rstrip("/")
    if "--out" in a: OUT = Path(a[a.index("--out") + 1])

    if OUT.exists():
        shutil.rmtree(OUT)
    OUT.mkdir(parents=True)

    for name in PAGES:
        html = rewrite(fetch(f"{name}.php"))
        (OUT / f"{name}.html").write_text(html, encoding="utf-8")
        print(f"  ✓ {name}.html  ({len(html):,}B)")

    for d in ASSET_DIRS:
        src = PUB / d
        if src.is_dir():
            shutil.copytree(src, OUT / d, ignore=shutil.ignore_patterns(".htaccess", ".gitkeep"))
            n = sum(1 for _ in (OUT / d).rglob("*") if _.is_file())
            print(f"  ✓ {d}/  ({n}개)")

    # GitHub Pages 가 _로 시작하는 경로를 Jekyll 로 처리하지 않게 한다
    (OUT / ".nojekyll").write_text("", encoding="utf-8")

    print(f"\n[완료] {OUT}  ·  페이지 {len(PAGES)}개")


if __name__ == "__main__":
    main()
