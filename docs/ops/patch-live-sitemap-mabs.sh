#!/usr/bin/env bash
# MABS consolidation, Option C: in the LIVE sitemap, drop the <url> of /mabs-admission.php (it 301s to the legacy
# page) and add the legacy MABS PGDM URL if it is not there yet (patch-live-sitemap-phase1.sh normally added it).
# Patches the LIVE file only; never uploads the repo sitemap.xml (CI's news build owns the news block of the live file).
# Run AFTER deploy-mabs-merge.sh --apply (the redirect must be live before Google is told the URL is gone).
# Usage:  bash docs/ops/patch-live-sitemap-mabs.sh            # dry run (default): read-only, prints the diff
#         bash docs/ops/patch-live-sitemap-mabs.sh --apply    # upload the patched sitemap
#         LIVE_SRC=/path/sitemap.xml bash ... (offline test: patch a local copy, never uploads, skips the live checks)
# !! CI TRAP: .github/workflows/news-build-deploy.yml uploads website_download/sitemap.xml FROM MAIN over this patch.
#    The repo copy already carries the swap; until it is on main, re-run this script after any news deploy.
set -euo pipefail
KEY="$HOME/.ssh/davyas-active"; HOST="ipuc@ipu.co.in"
SSH="ssh -i $KEY -o BatchMode=yes -o ConnectTimeout=20 -o ServerAliveInterval=10 -o ServerAliveCountMax=3"
BACKUPS="$HOME/ipu-prod-backups"; SITE="https://ipu.co.in"
UA="Mozilla/5.0 (compatible; ipu-deploy-verify)"
MODE="${1:---dry-run}"
case "$MODE" in --dry-run|--apply) ;; *) echo "usage: $0 [--dry-run|--apply]"; exit 64;; esac
[ $# -le 1 ] || { echo "usage: $0 [--dry-run|--apply]"; exit 64; }
q() { grep -v 'post-quantum\|store now\|server may need' || true; }
OLD="mabs-admission.php"
LEGACY="maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php"
LASTMOD="$(date +%Y-%m-%d)"

WORK="$(mktemp -d)"; trap 'rm -rf "$WORK"' EXIT
echo "== 1. pull the live sitemap.xml =="
if [ -n "${LIVE_SRC:-}" ]; then
  [ "$MODE" = --apply ] && { echo "LIVE_SRC is for offline tests only; refusing --apply"; exit 64; }
  cp "$LIVE_SRC" "$WORK/live.xml"
else
  $SSH -n $HOST "cat public_html/sitemap.xml" > "$WORK/live.xml" 2> >(q >&2) \
    || { echo "REFUSED: could not reach live (ssh $HOST failed). Nothing was uploaded."; exit 4; }
fi
[ -s "$WORK/live.xml" ] || { echo "could not read the live sitemap"; exit 2; }

echo "== 2. drop /$OLD, add /$LEGACY if missing =="
python3 - "$WORK/live.xml" "$WORK/patched.xml" "$SITE" "$LASTMOD" "$OLD" "$LEGACY" <<'PY'
import sys, re
src, dst, site, lastmod, old, legacy = sys.argv[1:]
xml = open(src, encoding="utf-8").read()
if xml.count("</urlset>") != 1:
    sys.exit("live sitemap has no single </urlset>; refusing to patch")
pat = re.compile(r"[ \t]*<url>\s*<loc>\s*" + re.escape(f"{site}/{old}") + r"\s*</loc>.*?</url>[ \t]*\n(?:[ \t]*\n)?", re.S)
n = len(pat.findall(xml))
if n > 1:
    sys.exit(f"STOP: {n} <url> entries for {old}")
xml = pat.sub("", xml)
print(f"  removed {n} <url> for {old}")
if f"<loc>{site}/{legacy}</loc>" in xml:
    print(f"  {legacy} already listed")
else:
    xml = xml.replace("</urlset>", f"<url>\n<loc>{site}/{legacy}</loc>\n<lastmod>{lastmod}</lastmod>\n<priority>0.80</priority>\n</url>\n\n</urlset>")
    print(f"  added {legacy}")
open(dst, "w", encoding="utf-8").write(xml)
PY

echo "== 3. validate XML =="
python3 -c 'import sys,xml.dom.minidom as m; m.parse(sys.argv[1])' "$WORK/patched.xml"
echo "  valid XML; <loc> $(grep -c '<loc>' "$WORK/live.xml") -> $(grep -c '<loc>' "$WORK/patched.xml")"
echo "== 4. diff (live -> patched) =="
diff "$WORK/live.xml" "$WORK/patched.xml" || true
if cmp -s "$WORK/live.xml" "$WORK/patched.xml"; then echo "nothing to do - live sitemap already patched"; exit 0; fi
if [ -z "${LIVE_SRC:-}" ]; then
  echo "== 4b. live checks: /$OLD must 301, /$LEGACY must answer 200 =="
  o="$(curl -s -o /dev/null -w '%{http_code}' -A "$UA" "$SITE/$OLD")"; l="$(curl -s -o /dev/null -w '%{http_code}' -A "$UA" "$SITE/$LEGACY")"
  echo "  /$OLD $o, /$LEGACY $l"
  if [ "$o" != 301 ] || [ "$l" != 200 ]; then
    [ "$MODE" = --apply ] && { echo "REFUSED: run deploy-mabs-merge.sh --apply first. Nothing was uploaded."; exit 3; }
    echo "  (--apply would refuse until the redirect is live)"
  fi
fi
if [ "$MODE" != --apply ]; then echo "DRY RUN - nothing uploaded. Re-run with --apply to upload."; exit 0; fi

echo "== 5. backup + upload =="
BK="$BACKUPS/sitemap-mabs-$(date +%Y%m%d-%H%M%S)"; mkdir -p "$BK"; cp "$WORK/live.xml" "$BK/sitemap.xml"
$SSH -n $HOST "cat public_html/sitemap.xml" 2> >(q >&2) | cmp -s - "$WORK/live.xml" \
  || { echo "live sitemap changed since the pull (CI news deploy?). Re-run the script."; exit 2; }
rsync -a -e "$SSH" "$WORK/patched.xml" "$HOST:public_html/sitemap.xml" 2> >(q >&2)
echo "  backup in $BK"
echo "== 6. verify =="
live="$(curl -s -A "$UA" "$SITE/sitemap.xml")"; fail=0
echo "$live" | python3 -c 'import sys,xml.dom.minidom as m; m.parseString(sys.stdin.buffer.read())' && echo "  ok   served sitemap parses" || { echo "  FAIL served sitemap is not valid XML"; fail=1; }
grep -q "<loc>$SITE/$OLD</loc>" <<<"$live" && { echo "  FAIL /$OLD still listed"; fail=1; } || echo "  ok   /$OLD not listed"
grep -q "<loc>$SITE/$LEGACY</loc>" <<<"$live" && echo "  ok   /$LEGACY listed" || { echo "  FAIL /$LEGACY missing"; fail=1; }
[ $fail = 0 ] && echo "ALL OK. Rollback: bash docs/ops/rollback-stage1.sh $BK" || { echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $BK"; exit 1; }
