#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""강공회 홈페이지 FTP 배포 — public/ 전체를 원격 웹루트로 미러링.

실행:
  python3 deploy.py gabia              변경분만 올림
  python3 deploy.py gabia --all        전체 재업로드
  python3 deploy.py gabia --dry        올릴 목록만 확인 (실제 전송 없음)
  python3 deploy.py gabia --root /html/ganggong   원격 경로 지정

자격증명은 ~/.config/joonyo/.env 에만 있다. 코드·저장소에 값이 남지 않는다.
  GABIA_HOST / GABIA_USER / GABIA_PASS
  FTP_HOST   / FTP_USER   / FTP_PASS    (닷홈 joonyo2)
"""

import ftplib
import hashlib
import json
import os
import sys
from pathlib import Path

sys.path.insert(0, os.path.expanduser("~/.config/joonyo"))
from creds import env  # noqa: E402

# ── 배포 대상 ────────────────────────────────────────────────────────────
TARGETS = {
    "gabia":   {"prefix": "GABIA", "root": "/html",                 "label": "가비아 웹호스팅"},
    "dothome": {"prefix": "FTP",   "root": "/html/php/ganggong",    "label": "닷홈 joonyo2"},
}

LOCAL_ROOT = Path(__file__).parent / "public"
# public 밖이지만 서버에 함께 있어야 하는 것 — 설치 마법사가 읽는다.
# 웹 노출은 sql/.htaccess 로 막는다. 설치가 끝나면 install.php 와 함께 지운다.
EXTRA_DIRS = {"sql": Path(__file__).parent / "sql"}

SKIP_NAMES = {".DS_Store", ".deploy-state.json"}
# 서버에서 만들어지고 쌓이는 것은 올리지 않는다 (덮어쓰면 운영 데이터가 날아간다)
SKIP_PREFIX = ("data/", "uploads/")
SKIP_KEEP   = {"data/.htaccess", "uploads/.htaccess"}   # 보호용 .htaccess 는 올린다
# config.php 는 서버마다 값이 다르다. install.php 가 서버에서 직접 만든다.
SKIP_FILES  = {"config.php"}


def collect(force_all: bool, state_file: Path):
    prev = {}
    if state_file.exists() and not force_all:
        prev = json.loads(state_file.read_text(encoding="utf-8"))

    now, changed = {}, []
    for p in sorted(LOCAL_ROOT.rglob("*")):
        if not p.is_file() or p.name in SKIP_NAMES:
            continue
        rel = p.relative_to(LOCAL_ROOT).as_posix()
        if rel in SKIP_FILES:
            continue
        if rel.startswith(SKIP_PREFIX) and rel not in SKIP_KEEP:
            continue
        digest = hashlib.md5(p.read_bytes()).hexdigest()
        now[rel] = digest
        if prev.get(rel) != digest:
            changed.append(rel)

    for remote_sub, local_dir in EXTRA_DIRS.items():
        for p in sorted(local_dir.rglob("*")):
            if not p.is_file() or p.name in SKIP_NAMES:
                continue
            rel = f"{remote_sub}/{p.relative_to(local_dir).as_posix()}"
            digest = hashlib.md5(p.read_bytes()).hexdigest()
            now[rel] = digest
            if prev.get(rel) != digest:
                changed.append(rel)
    return now, changed


def ensure_dir(ftp: ftplib.FTP, remote_dir: str):
    """중간 디렉터리까지 순차 생성. 이미 있으면 넘어간다."""
    cur = ""
    for part in [d for d in remote_dir.strip("/").split("/") if d]:
        cur += "/" + part
        try:
            ftp.mkd(cur)
        except ftplib.error_perm as e:
            if not str(e).startswith(("550", "521")):
                raise


def main():
    args = [a for a in sys.argv[1:]]
    name = next((a for a in args if not a.startswith("-")), None)
    if name not in TARGETS:
        print("사용법: python3 deploy.py <" + "|".join(TARGETS) + "> [--all] [--dry] [--root 경로]")
        sys.exit(2)

    t = TARGETS[name]
    force_all = "--all" in args
    dry       = "--dry" in args
    root = t["root"]
    if "--root" in args:
        root = args[args.index("--root") + 1].rstrip("/")

    host = env(f"{t['prefix']}_HOST", required=False) or ""
    user = env(f"{t['prefix']}_USER")
    pw   = env(f"{t['prefix']}_PASS")
    if not host:
        print(f"[중단] {t['prefix']}_HOST 가 ~/.config/joonyo/.env 에 없습니다.\n"
              f"       가비아 My가비아 → 서비스관리 → 호스팅 → 접속정보의 FTP 주소를 넣어주세요.")
        sys.exit(2)

    state_file = Path(__file__).parent / f".deploy-state-{name}.json"
    state, changed = collect(force_all, state_file)

    print(f"[대상] {t['label']}  {user}@{host}:{root}")
    if not changed:
        print("[배포] 변경된 파일이 없습니다.")
        return
    print(f"[배포] 올릴 파일 {len(changed)}개 / 전체 {len(state)}개")

    if dry:
        for rel in changed:
            print("   ·", rel)
        print("[dry] 실제 전송은 하지 않았습니다.")
        return

    ftp = ftplib.FTP()
    ftp.connect(host, 21, timeout=40)
    ftp.encoding = "utf-8"
    ftp.login(user, pw)
    try:
        ftp.sendcmd("OPTS UTF8 ON")
    except ftplib.all_errors:
        pass
    print(f"[FTP ] 로그인 성공 — 현재 위치 {ftp.pwd()}")

    ensure_dir(ftp, root)
    made, ok, fail = set(), 0, []

    for rel in changed:
        remote = f"{root}/{rel}"
        rdir = remote.rsplit("/", 1)[0]
        if rdir not in made:
            ensure_dir(ftp, rdir)
            made.add(rdir)
        src = LOCAL_ROOT / rel
        for remote_sub, local_dir in EXTRA_DIRS.items():
            if rel.startswith(remote_sub + "/"):
                src = local_dir / rel[len(remote_sub) + 1:]
        try:
            with open(src, "rb") as fh:
                ftp.storbinary(f"STOR {remote}", fh, blocksize=65536)
            print(f"  ✓ {rel}")
            ok += 1
        except ftplib.all_errors as e:
            print(f"  ✗ {rel} — {e}")
            fail.append(rel)

    # 업로드로는 만들어지지 않는 빈 폴더를 미리 만들어 둔다 (관리자 업로드 대상)
    for d in ("uploads/gallery", "uploads/files", "data"):
        try:
            ensure_dir(ftp, f"{root}/{d}")
        except ftplib.all_errors:
            pass

    ftp.quit()

    for rel in fail:          # 실패분은 상태에서 빼 다음 실행에 재시도되게 한다
        state.pop(rel, None)
    state_file.write_text(json.dumps(state, ensure_ascii=False, indent=1), encoding="utf-8")

    print(f"\n[배포] 완료 {ok}개" + (f" / 실패 {len(fail)}개" if fail else ""))
    if fail:
        sys.exit(1)


if __name__ == "__main__":
    main()
