#!/usr/bin/env bash
# Stage 2: flip college pages to the unified v2 shell, in batches (prepared 2026-10-14).
# Each page change in git is one line: 'layout' => 'v2' in its data file. The v2 template itself shipped in stage 1.
# Batches go lowest-traffic first (GSC clicks, 2026-09-30 baseline); GIBS is in the last batch on purpose.
# Usage:  bash docs/ops/deploy-stage2-colleges.sh A            # deploy batch A + verify
#         bash docs/ops/deploy-stage2-colleges.sh A --verify    # verify only (read-only)
# SEO guard: title, meta description and canonical of every page are captured BEFORE upload and must be identical AFTER.
set -euo pipefail
REPO="$(cd "$(dirname "$0")/../.." && pwd)"
WEB="$REPO/website_download"
KEY="$HOME/.ssh/davyas-active"
HOST="ipuc@ipu.co.in"
SSH="ssh -i $KEY -o BatchMode=yes"
BACKUPS="$HOME/ipu-prod-backups"
SITE="https://ipu.co.in"
BASE_REF="6b8955b"      # last-deployed git state of these files (stage 1 did not touch them)
UA="Mozilla/5.0 (compatible; ipu-deploy-verify)"

A=(kcc dist tribhuvan sbit tiips lingayas kasturi-ram jims-kalkaji don-bosco ndim)
B=(sirifort bcips cpj dias rdias sgtbimit tecnia tips ideal gnit)
C=(jemtec jims-vasant-kunj meri usct echelon dtc fairfield gtb4cec gibs)

BATCH="${1:-}"; MODE="${2:-deploy}"
case "$BATCH" in
  A) SLUGS=("${A[@]}");; B) SLUGS=("${B[@]}");; C) SLUGS=("${C[@]}");;
  *) echo "usage: $0 A|B|C [--verify]"; exit 64;;
esac
PAGES=(); for s in "${SLUGS[@]}"; do PAGES+=("$s-admission.php"); done

q() { grep -v 'post-quantum\|store now\|server may need' || true; }

# "title|description|canonical" of a live page
seo_sig() {
  curl -s -A "$UA" "$SITE/$1" | python3 -c '
import sys, re
h = sys.stdin.read()
g = lambda p: (re.search(p, h, re.S) or [None, ""])[1]
print(g(r"<title>(.*?)</title>") + "|" + g(r"<meta name=\"description\" content=\"(.*?)\"") + "|" + g(r"<link rel=\"canonical\" href=\"(.*?)\"")) '
}

verify() {
  set +o pipefail
  local fail=0 html code
  ok()  { echo "  ok   $1"; }
  bad() { echo "  FAIL $1"; fail=1; }
  for p in "${PAGES[@]}"; do
    html="$(curl -s -A "$UA" -w '\n%{http_code}' "$SITE/$p")"; code="${html##*$'\n'}"
    [ "$code" = 200 ] && ok "$p 200" || bad "$p returned $code"
    echo "$html" | grep -Eq 'Fatal error|Parse error|Warning:|Notice:|Deprecated:' && bad "$p shows a PHP error"
    echo "$html" | grep -q 'ipu-body' && ok "$p on unified shell" || bad "$p not on unified shell"
    [ "$(echo "$html" | grep -Eo '<h1[ >]' | wc -l | tr -d ' ')" = 1 ] && ok "$p one H1" || bad "$p H1 count != 1"
    [ "$(echo "$html" | grep -o 'id="enquiry-form"' | wc -l | tr -d ' ')" = 1 ] && ok "$p one enquiry form" || bad "$p enquiry form count != 1"
    if [ -f "$SIGS/$p.sig" ]; then
      [ "$(seo_sig "$p")" = "$(cat "$SIGS/$p.sig")" ] && ok "$p title/description/canonical unchanged" || bad "$p SEO tags CHANGED vs pre-deploy"
    fi
  done
  return $fail
}

SIGS="$BACKUPS/stage2-$BATCH-seo-sigs"
if [ "$MODE" = "--verify" ]; then verify; exit $?; fi

echo "== 1. drift check: live files must equal git $BASE_REF =="
for f in "${PAGES[@]}"; do
  if ! git -C "$REPO" show "$BASE_REF:website_download/$f" | cmp -s - <($SSH -n $HOST "cat public_html/$f" 2> >(q >&2)); then
    echo "DRIFT in $f - live differs from git. STOP and investigate."; exit 2
  fi
done
echo "  no drift (${#PAGES[@]} pages)"

echo "== 2. capture SEO tags + backup live files =="
mkdir -p "$SIGS"
BK="$BACKUPS/stage2-$BATCH-$(date +%Y%m%d-%H%M%S)"; mkdir -p "$BK"
for f in "${PAGES[@]}"; do
  seo_sig "$f" > "$SIGS/$f.sig"
  $SSH -n $HOST "cat public_html/$f" > "$BK/$f" 2> >(q >&2)
done
echo "  backup in $BK"

echo "== 3. upload =="
cd "$WEB"
rsync -aR -e "$SSH" "${PAGES[@]}" "$HOST:public_html/" 2> >(q >&2)

echo "== 4. verify =="
verify && echo "ALL OK - batch $BATCH live. Rollback: bash docs/ops/rollback-stage1.sh $BK" \
       || { echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $BK"; exit 1; }
