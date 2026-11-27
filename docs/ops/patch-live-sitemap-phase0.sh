#!/usr/bin/env bash
# Add the 11 pages that are missing from the LIVE sitemap (docs/seo/audits/2026-11-27/other-courses-seo.md, section 4 #1:
# "Absent today ... I rechecked 11 and all 11 are still missing"). Patches the LIVE file only; never uploads the repo
# sitemap.xml (the repo copy and the live copy differ: CI's news build owns the news block of the live file).
# Steps: pull live sitemap.xml -> add only the <url> entries that are missing -> validate XML -> show the diff.
#        With --apply: back up the live copy, re-check it has not changed since the pull, upload, re-fetch and verify.
# Usage:  bash docs/ops/patch-live-sitemap-phase0.sh            # dry run (default): read-only, prints the diff
#         bash docs/ops/patch-live-sitemap-phase0.sh --apply    # upload the patched sitemap
#         LIVE_SRC=/path/sitemap.xml bash ... (offline test: patch a local copy, never uploads)
# !! CI TRAP: .github/workflows/news-build-deploy.yml (push to main / auto-publish) runs upload_news.py, which uploads
#    website_download/sitemap.xml FROM MAIN over this patch. Until main's sitemap.xml carries these 11 URLs the next news
#    publish reverts the patch. Re-run this script (it is idempotent) after any news deploy, or land the URLs on main.
set -euo pipefail
REPO="$(cd "$(dirname "$0")/../.." && pwd)"
KEY="$HOME/.ssh/davyas-active"; HOST="ipuc@ipu.co.in"
SSH="ssh -i $KEY -o BatchMode=yes"
BACKUPS="$HOME/ipu-prod-backups"; SITE="https://ipu.co.in"
UA="Mozilla/5.0 (compatible; ipu-deploy-verify)"
MODE="${1:---dry-run}"
case "$MODE" in --dry-run|--apply) ;; *) echo "usage: $0 [--dry-run|--apply]"; exit 64;; esac
q() { grep -v 'post-quantum\|store now\|server may need' || true; }

URLS=(ipu-ba-llb-cutoff.php cuet-admission-ipu.php cuet-btech-admission-ipu.php cuet-bba-admission-ipu.php
      cuet-bcom-admission-ipu.php cuet-law-admission-ipu.php cuet-bjmc-admission-ipu.php cuet-ba-economics-admission-ipu.php
      economics-admission-ip-university.php bvicam-admission.php)  # top-btech-colleges-ipu-comparison.php excluded: no canonical, competes with B.Tech pages (spec §6 Phase 2 decision)
LASTMOD="$(date +%Y-%m-%d)"

WORK="$(mktemp -d)"; trap 'rm -rf "$WORK"' EXIT
echo "== 1. pull the live sitemap.xml =="
if [ -n "${LIVE_SRC:-}" ]; then
  [ "$MODE" = --apply ] && { echo "LIVE_SRC is for offline tests only; refusing --apply"; exit 64; }
  cp "$LIVE_SRC" "$WORK/live.xml"
else
  $SSH -n $HOST "cat public_html/sitemap.xml" > "$WORK/live.xml" 2> >(q >&2)
fi
[ -s "$WORK/live.xml" ] || { echo "could not read the live sitemap"; exit 2; }
echo "  $(grep -c '<loc>' "$WORK/live.xml") <loc> entries live"

echo "== 2. add only the missing <url> entries =="
python3 - "$WORK/live.xml" "$WORK/patched.xml" "$SITE" "$LASTMOD" "${URLS[@]}" <<'PY'
import sys, re
src, dst, site, lastmod, *pages = sys.argv[1:]
xml = open(src, encoding="utf-8").read()
locs = set(re.findall(r"<loc>\s*(.*?)\s*</loc>", xml))
add = [p for p in pages if f"{site}/{p}" not in locs]
if xml.count("</urlset>") != 1:
    sys.exit("live sitemap has no single </urlset>; refusing to patch")
block = "".join(f"<url>\n<loc>{site}/{p}</loc>\n<lastmod>{lastmod}</lastmod>\n<priority>0.80</priority>\n</url>\n\n" for p in add)
if add:
    block = "\n<!-- ================= ADDED 2026-11-27 AUDIT (pages missing from sitemap) ================= -->\n\n" + block
    xml = xml.replace("</urlset>", block + "</urlset>")
open(dst, "w", encoding="utf-8").write(xml)
print(f"  adding {len(add)} of {len(pages)}: {' '.join(add) or '(none - all already present)'}")
PY

echo "== 3. validate XML =="
if command -v xmllint >/dev/null; then xmllint --noout "$WORK/patched.xml"; else python3 -c 'import sys,xml.dom.minidom as m; m.parse(sys.argv[1])' "$WORK/patched.xml"; fi
before=$(grep -c '<loc>' "$WORK/live.xml"); after=$(grep -c '<loc>' "$WORK/patched.xml")
echo "  valid XML; <loc> $before -> $after"
echo "== 4. diff (live -> patched) =="
diff "$WORK/live.xml" "$WORK/patched.xml" || true
if cmp -s "$WORK/live.xml" "$WORK/patched.xml"; then echo "nothing to do - all ${#URLS[@]} URLs already in the live sitemap"; exit 0; fi
if [ "$MODE" != --apply ]; then echo "DRY RUN - nothing uploaded. Re-run with --apply to upload."; exit 0; fi

echo "== 5. backup + upload =="
BK="$BACKUPS/sitemap-phase0-$(date +%Y%m%d-%H%M%S)"; mkdir -p "$BK"; cp "$WORK/live.xml" "$BK/sitemap.xml"
$SSH -n $HOST "cat public_html/sitemap.xml" 2> >(q >&2) | cmp -s - "$WORK/live.xml" \
  || { echo "live sitemap changed since the pull (CI news deploy?). Re-run the script."; exit 2; }
rsync -a -e "$SSH" "$WORK/patched.xml" "$HOST:public_html/sitemap.xml" 2> >(q >&2)
echo "  backup in $BK"
echo "== 6. verify =="
live="$(curl -s -A "$UA" "$SITE/sitemap.xml")"; fail=0
echo "$live" | python3 -c 'import sys,xml.dom.minidom as m; m.parseString(sys.stdin.buffer.read())' && echo "  ok   served sitemap parses" || { echo "  FAIL served sitemap is not valid XML"; fail=1; }
for p in "${URLS[@]}"; do grep -q "<loc>$SITE/$p</loc>" <<<"$live" && echo "  ok   $p listed" || { echo "  FAIL $p missing"; fail=1; }; done
[ $fail = 0 ] && echo "ALL OK. Rollback: bash docs/ops/rollback-stage1.sh $BK" || { echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $BK"; exit 1; }
