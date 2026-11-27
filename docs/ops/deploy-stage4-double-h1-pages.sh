#!/usr/bin/env bash
# Stage 4 (Phase 5b): 25 double-H1 hero-banner pages onto the unified shell, body H1 demoted to H2 (owner-approved) - commits bcd0758 + 8e2c206.
# Three batches, lowest traffic first; the last batch holds ipu-counselling (~4.0k clicks) and ipu-colleges-list (~8.8k).
# Usage (nothing uploads without --apply; any other second argument, or a third one, exits 64 and touches nothing):
#         bash docs/ops/deploy-stage4-double-h1-pages.sh P [--dry-run]  # drift check + list what --apply would upload (default)
#         bash docs/ops/deploy-stage4-double-h1-pages.sh P --apply      # drift check, backup, upload batch P + verify
#         bash docs/ops/deploy-stage4-double-h1-pages.sh P --verify     # verify only (read-only)
# SEO guard: title, meta description, canonical AND a fingerprint of all JSON-LD blocks are captured BEFORE upload and must match AFTER.
# Known drift is tolerated only if the live-vs-git diff matches a recorded checksum (ipu-colleges-list, usms: git ahead; mait, msit: live ahead, synced into the repo in 8e2c206).
set -euo pipefail
REPO="$(cd "$(dirname "$0")/../.." && pwd)"
KEY="$HOME/.ssh/davyas-active"; HOST="ipuc@ipu.co.in"
SSH="ssh -i $KEY -o BatchMode=yes"
BACKUPS="$HOME/ipu-prod-backups"; SITE="https://ipu.co.in"
BASE_REF="bcd0758~1"      # git state of these pages before conversion (= live, except the recorded known drift)
UA="Mozilla/5.0 (compatible; ipu-deploy-verify)"
# Upload source (added 2026-11-27 with Phase 1): pages are taken from git STAGE4_REF via `git archive`, never from the
# working tree. Phase 1 (37be488) changed ipu-mba-cutoff-2025 / usms / mait / msit in the working tree and those
# versions need Phase 1 includes; uploading them from here would break the live pages. e3056b1 = the reviewed state
# these pages had in the working tree before Phase 1 (byte-identical to what this script uploaded until then).
STAGE4_REF="e3056b1f72747f4e386eebcd6257fd648b33e2a2"
if ! git -C "$REPO" cat-file -e "$STAGE4_REF^{commit}" 2>/dev/null; then echo "STAGE4_REF $STAGE4_REF is not in this repo (git fetch?). STOP."; exit 2; fi

P=(college-admission-delhi med-admission-ipu ba-english-admission-ipu usls-admission llm-admission-ipu mtech-admission-ipu usms-admission barch-admission-ipu)
Q=(ba-economics-admission-ipu msit-admission bca-admission-ipu mait-admission maims-delhi-fees-courses mca-admission-ipu bcom-admission-ipu usict-admission)
R=(top-bca-colleges-ipu top-bba-colleges-ipu mait-delhi-fees-courses-placements top-btech-colleges-delhi top-mca-colleges-ipu top-bcom-colleges-ipu ipu-fees-structure ipu-counselling ipu-colleges-list)
BATCH="${1:-}"; MODE="${2:---dry-run}"
case "$BATCH" in P) SLUGS=("${P[@]}");; Q) SLUGS=("${Q[@]}");; R) SLUGS=("${R[@]}");; *) echo "usage: $0 P|Q|R [--dry-run|--apply|--verify]"; exit 64;; esac
[ $# -le 2 ] || { echo "usage: $0 P|Q|R [--dry-run|--apply|--verify]   (only --apply uploads)"; exit 64; }
case "$MODE" in --dry-run|--apply|--verify) ;; *) echo "usage: $0 P|Q|R [--dry-run|--apply|--verify]   (only --apply uploads)"; exit 64;; esac
PAGES=(); for s in "${SLUGS[@]}"; do PAGES+=("$s.php"); done
q() { grep -v 'post-quantum\|store now\|server may need' || true; }

# "title|description|canonical|md5 of normalised JSON-LD blocks (in order)"
seo_sig() {
  curl -s -A "$UA" "$SITE/$1" | python3 -c '
import sys, re, json, hashlib
h = sys.stdin.read()
g = lambda p: (re.search(p, h, re.S) or [None, ""])[1]
ld = []
for x in re.findall(r"<script type=\"application/ld\+json\">(.*?)</script>", h, re.S):
    try: ld.append(json.dumps(json.loads(x), sort_keys=True))
    except Exception: ld.append("INVALID")
print(g(r"<title>(.*?)</title>") + "|" + g(r"<meta name=\"description\" content=\"(.*?)\"") + "|" + g(r"<link rel=\"canonical\" href=\"(.*?)\"") + "|" + hashlib.md5("\n".join(ld).encode()).hexdigest() + "|" + str(len(ld)))'
}
SIGS="$BACKUPS/stage4-$BATCH-seo-sigs"

verify() {
  set +o pipefail
  local fail=0 html code
  ok() { echo "  ok   $1"; }; bad() { echo "  FAIL $1"; fail=1; }
  for p in "${PAGES[@]}"; do
    html="$(curl -s -A "$UA" -w '\n%{http_code}' "$SITE/$p")"; code="${html##*$'\n'}"
    [ "$code" = 200 ] && ok "$p 200" || bad "$p returned $code"
    echo "$html" | grep -Eq 'Fatal error|Parse error|Warning:|Notice:|Deprecated:' && bad "$p shows a PHP error"
    echo "$html" | grep -q 'class="ipu-body"' && ok "$p on unified shell" || bad "$p not on unified shell"
    [ "$(echo "$html" | sed -n '/<\/head>/,$p' | grep -Eo '<h1[ >]' | wc -l | tr -d ' ')" = 1 ] && ok "$p one H1" || bad "$p H1 count != 1"
    [ "$(echo "$html" | grep -o 'id="enquiry-form"' | wc -l | tr -d ' ')" = 1 ] && ok "$p one enquiry form" || bad "$p enquiry form count != 1"
    echo "$html" | grep -q '100,000+' && ok "$p stats strip" || bad "$p stats strip missing"
    if [ -f "$SIGS/$p.sig" ]; then
      [ "$(seo_sig "$p")" = "$(cat "$SIGS/$p.sig")" ] && ok "$p title/description/canonical/JSON-LD unchanged" || bad "$p SEO tags or JSON-LD CHANGED vs pre-deploy"
    fi
  done
  return $fail
}
if [ "$MODE" = "--verify" ]; then verify; exit $?; fi

echo "== 1. drift check: live must equal git $BASE_REF =="
for f in "${PAGES[@]}"; do
  if ! git -C "$REPO" show "$BASE_REF:website_download/$f" | cmp -s - <($SSH -n $HOST "cat public_html/$f" 2> >(q >&2)); then
    live="$(mktemp)"; $SSH -n $HOST "cat public_html/$f" > "$live" 2> >(q >&2)
    sum="$( { diff <(git -C "$REPO" show "$BASE_REF:website_download/$f") "$live" || true; } | md5)"; rm -f "$live"
    case "$f:$sum" in
      ipu-colleges-list.php:830efef8e90977649f5977abdf41e3e6|mait-admission.php:6098fa6688827d40b654aeb28f5e8867|msit-admission.php:65911f2eac22f0366b9feefc569f0008|usms-admission.php:9847def6910dbbe9baaaeb8449c678fb)
        echo "  known drift accepted: $f" ;;
      *) echo "DRIFT in $f - live differs from git in an unexpected way. STOP and investigate."; exit 2;;
    esac
  fi
done
echo "  no drift (${#PAGES[@]} pages)"
if [ "$MODE" = "--dry-run" ]; then
  echo "== DRY RUN: --apply would upload batch $BATCH from git $STAGE4_REF (not the working tree): ${PAGES[*]}"
  echo "Nothing was uploaded. Re-run with: $0 $BATCH --apply"
  exit 0
fi
# MODE is --apply from here on.
echo "== 2. capture SEO tags + JSON-LD, backup live files =="
mkdir -p "$SIGS"; BK="$BACKUPS/stage4-$BATCH-$(date +%Y%m%d-%H%M%S)"; mkdir -p "$BK"
for f in "${PAGES[@]}"; do seo_sig "$f" > "$SIGS/$f.sig"; $SSH -n $HOST "cat public_html/$f" > "$BK/$f" 2> >(q >&2); done
echo "  backup in $BK"
echo "== 3. upload =="
SHIP="$(mktemp -d "${TMPDIR:-/tmp}/stage4_ref-ship.XXXXXX")"
git -C "$REPO" archive "$STAGE4_REF" -- "${PAGES[@]/#/website_download/}" | tar -x -C "$SHIP"
cd "$SHIP/website_download"; rsync -aR -e "$SSH" "${PAGES[@]}" "$HOST:public_html/" 2> >(q >&2)
echo "== 4. verify =="
verify && echo "ALL OK - batch $BATCH live. Rollback: bash docs/ops/rollback-stage1.sh $BK" \
       || { echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $BK"; exit 1; }
