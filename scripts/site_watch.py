#!/usr/bin/env python3
"""Watches the live site. A non-zero exit fails the GitHub job, and GitHub mails the owner.

    python3 scripts/site_watch.py            # is the site up, are private files still blocked
    python3 scripts/site_watch.py --files    # also: PHP/rule files on the server that nobody here put there

Read-only. The repo and its job logs are public, so --files prints counts, never file names;
run it on the Mac with --names to see them.
"""
from __future__ import annotations
import argparse, ftplib, os, subprocess, sys, time, urllib.error, urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
sys.path.insert(0, str(ROOT))
BASE = "https://ipu.co.in"
PAGES = ["/", "/mba-admission-ip-university.php", "/lp/mba-admission.php", "/news/"]
PRIVATE = ["/include/.private/leads.log", "/include/form-handler.php", "/.env", "/.git/HEAD", "/error_log"]
PHONE = "9899991342"


def fetch(path: str) -> tuple[int, str]:
    req = urllib.request.Request(BASE + path, headers={"User-Agent": "Mozilla/5.0 (site-watch)"})
    try:
        with urllib.request.urlopen(req, timeout=20) as r:
            return r.status, r.read().decode("utf-8", "replace")
    except urllib.error.HTTPError as e:
        return e.code, ""
    except OSError:
        return 0, ""


def check_site(get=fetch, tries: int = 3, wait: float = 20) -> list[str]:
    problems: list[str] = []
    for n in range(tries):          # one slow answer is not an outage
        problems = []
        for p in PAGES:
            code, body = get(p)
            if code != 200:
                problems.append(f"{p} answered {code}")
            elif PHONE not in body:
                problems.append(f"{p} no longer shows the phone number")
            elif "Fatal error" in body or "/home/ipuca" in body:
                problems.append(f"{p} shows a PHP error")
        for p in PRIVATE:
            if get(p)[0] == 200:
                problems.append(f"{p} is publicly readable")
        if not problems:
            break
        if n + 1 < tries:
            time.sleep(wait)
    return problems


def unexpected(live: dict[str, int], repo: dict[str, int], posts: set[str]) -> tuple[list[str], list[str]]:
    """(code files on the server that are not ours, our files whose size differs). News pages are built on deploy."""
    code = lambda p: p.lower().endswith((".php", ".phtml", ".phar", ".php5", ".php7", ".cgi", ".pl", ".sh", ".py")) or p.endswith(".htaccess")
    ours = lambda p: p in repo or p in posts
    extra = sorted(p for p in live if code(p) and not ours(p))
    changed = sorted(p for p, size in live.items() if p in repo and p.endswith((".php", ".js"))
                     and not p.startswith("news/") and repo[p] != size)
    return extra, changed


def live_files() -> dict[str, int]:
    from deploy import connect
    ftp = connect(os.environ["FTP_HOST"], os.environ["FTP_USER"], os.environ["FTP_PASS"])
    root, out = os.environ.get("REMOTE_ROOT", "/public_html").rstrip("/"), {}

    def walk(folder: str) -> None:
        lines: list[str] = []
        ftp.dir("-a " + folder, lines.append)
        for line in lines:
            part = line.split(None, 8)
            if len(part) < 9 or part[8] in (".", ".."):
                continue
            path = f"{folder}/{part[8]}"
            if line[0] == "d":
                walk(path)
            else:
                out[path[len(root) + 1:]] = int(part[4])
    walk(root)
    ftp.quit()
    return out


def repo_files() -> dict[str, int]:
    rows = subprocess.run(["git", "ls-tree", "-r", "-l", "HEAD", "website_download/"], cwd=ROOT,
                          capture_output=True, text=True, check=True).stdout.splitlines()
    return {r.split("\t", 1)[1][len("website_download/"):]: int(r.split()[3]) for r in rows}


def main() -> int:
    ap = argparse.ArgumentParser()
    ap.add_argument("--files", action="store_true")
    ap.add_argument("--names", action="store_true", help="print file names (not in a public log)")
    a = ap.parse_args()
    problems = check_site()
    if a.files:
        posts = {f"news/{p.stem}.php" for p in (ROOT / "content/news").glob("*.md")}
        live = live_files()
        if live.get("include/.private/leads-fallback.jsonl", 0) > 2000:
            problems.append("held enquiries are waiting in the server's fallback file: read them, then empty it")
        extra, changed = unexpected(live, repo_files(), posts)
        if extra:
            problems.append(f"{len(extra)} code file(s) on the server that are not in this project")
        if changed:
            problems.append(f"{len(changed)} file(s) on the server differ from this project")
        if a.names:
            print("not ours:", extra, "\nchanged:", changed)
    for p in problems:
        print("PROBLEM:", p)
    print("all good" if not problems else f"{len(problems)} problem(s)")
    return 1 if problems else 0


if __name__ == "__main__":
    sys.exit(main())
