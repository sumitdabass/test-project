#!/usr/bin/env bash
# Stage 5: the 31 legacy "backlog" pages onto the unified body grid (codemod commits of 2026-10-14, never deployed).
#   B1 = c2ce933 (batch 1, 18 pages)   B2 = 37c7b27 (pilot, 3 pages)   B3 = c83f0ed (remaining 10 pages)
# Later commits that also touch these pages and ride along (all body-only, no title/meta/H1/JSON-LD change):
#   d06ce88 (codemod review fixes: best-btech, comprehensive-bballb, explore-MSIT), 8e7cc3e/e4e74c8 (CTA wording +
#   BVP hero-image removal; already live as LIVE-COPY patches on BVP and explore-MSIT), 741255b (best-btech: 'USAR, East
#   Campus' label), 80bae07 (mba-admission: one related-pages link). None of these pages is touched by Phase 0 or by
#   stage 3/4. The unified shell they need (base-head CSS, page-hero, faq-details, cta-strip) has been live since stage 1.
# Uploads are taken from git STAGE5_REF via `git archive`, never from the working tree, so later (Phase 1) commits
# or uncommitted edits to these pages can never ride along. Nothing uploads without --apply; an unknown flag exits 64.
# Usage:  bash docs/ops/deploy-stage5-backlog-pages.sh B1 --dry-run   # drift check + print what --apply would upload (default)
#         bash docs/ops/deploy-stage5-backlog-pages.sh B1 --apply     # drift check, SEO capture, backup, upload B1, verify
#         bash docs/ops/deploy-stage5-backlog-pages.sh B1 --verify    # verify only (read-only curl GETs)
#         bash docs/ops/deploy-stage5-backlog-pages.sh B1 --drift     # drift check only (read-only ssh cat)
#         bash docs/ops/deploy-stage5-backlog-pages.sh B1 --list      # print the files this batch uploads (offline)
# SEO guard: title, meta description, canonical AND a fingerprint of all JSON-LD blocks are captured BEFORE upload and must match AFTER.
# Known drift (live != git BASE_REF) is tolerated only when md5(diff BASE_REF live) equals a recorded checksum
# (measured read-only 2026-11-27): mba-admission (git ahead: 80bae07 link), best-btech (git ahead: 741255b USAR label),
# BVP + explore-MSIT (live ahead: CTA wording / hero-image removal patched onto the LIVE copy; the repo carries the same text).
set -euo pipefail
REPO="$(cd "$(dirname "$0")/../.." && pwd)"
KEY="$HOME/.ssh/davyas-active"; HOST="ipuc@ipu.co.in"
SSH="ssh -i $KEY -o BatchMode=yes"
BACKUPS="$HOME/ipu-prod-backups"; SITE="${SITE:-https://ipu.co.in}"   # SITE override = local smoke test of --verify only
UA="Mozilla/5.0 (compatible; ipu-deploy-verify)"
# Reviewed commit every page is uploaded from (Phase 0 final review + fix wave). Bump ONLY after a review.
STAGE5_REF="e3056b1f72747f4e386eebcd6257fd648b33e2a2"

B1=(IPU-Law-Admission ballb-management-quota-ipu btech-management-quota-ipu comprehensive-guide-to-bballb-admission-in-ip-university
    cuet-ba-economics-admission-ipu cuet-ba-english-admission-ipu cuet-bba-admission-ipu cuet-bca-admission-ipu cuet-bcom-admission-ipu
    cuet-bjmc-admission-ipu cuet-btech-admission-ipu cuet-law-admission-ipu ipu-cet-admit-card-exam-date-examination-schedule-and-admit-card
    ipu-choice-filling-strategy law-3-year-admission-ipu mba-admission-ip-university mba-management-quota-ipu
    ultimate-guide-to-ballb-admission-in-ip-university)
B2=(bba-management-quota-ipu best-btech-colleges-ipu cuet-admission-ipu)
B3=(BVP IP-University-management-quota-admission-eligibility-criteria IPU-B-Tech-admission-2026
    comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions economics-admission-ip-university
    explore-MSIT-and-MSI-janakpuri exploring-MAIT-and-MAIMS guide-to-bjmc-colleges-under-ip-university ipu-btech-cutoff-analysis
    top-btech-colleges-ipu-comparison)
BATCH="${1:-}"; MODE="${2:---dry-run}"
usage() { echo "usage: $0 B1|B2|B3 [--dry-run|--apply|--verify|--drift|--list]   (default --dry-run; only --apply uploads)" >&2; exit 64; }
[ $# -le 2 ] || usage
case "$MODE" in --dry-run|--apply|--verify|--drift|--list) ;; *) usage;; esac
case "$BATCH" in
  B1) SLUGS=("${B1[@]}"); BASE_REF="c2ce933~1";;
  B2) SLUGS=("${B2[@]}"); BASE_REF="37c7b27~1";;
  B3) SLUGS=("${B3[@]}"); BASE_REF="c83f0ed~1";;
  *) usage;;
esac
PAGES=(); for s in "${SLUGS[@]}"; do PAGES+=("$s.php"); done
if [ "$MODE" = "--list" ]; then printf '%s\n' "${PAGES[@]}"; exit 0; fi
q() { grep -v 'post-quantum\|store now\|server may need' || true; }
if ! git -C "$REPO" cat-file -e "$STAGE5_REF^{commit}" 2>/dev/null; then
  echo "STAGE5_REF $STAGE5_REF is not in this repo (git fetch?). STOP."; exit 2
fi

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
SIGS="$BACKUPS/stage5-$BATCH-seo-sigs"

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

drift_check() {
  echo "== 1. drift check: live must equal git $BASE_REF (or already $STAGE5_REF) =="
  $SSH -n $HOST true 2> >(q >&2) || { echo "REFUSED: could not reach live (ssh $HOST failed). Nothing was uploaded."; exit 4; }
  for f in "${PAGES[@]}"; do
    if git -C "$REPO" show "$STAGE5_REF:website_download/$f" | cmp -s - <($SSH -n $HOST "cat public_html/$f" 2> >(q >&2)); then
      echo "  $f already live at STAGE5_REF (re-run after a partial upload)"; continue
    fi
    if ! git -C "$REPO" show "$BASE_REF:website_download/$f" | cmp -s - <($SSH -n $HOST "cat public_html/$f" 2> >(q >&2)); then
      live="$(mktemp)"
      $SSH -n $HOST "cat public_html/$f" > "$live" 2> >(q >&2) \
        || { rm -f "$live"; echo "REFUSED: could not reach live (ssh cat public_html/$f failed). Nothing was uploaded."; exit 4; }
      sum="$( { diff <(git -C "$REPO" show "$BASE_REF:website_download/$f") "$live" || true; } | md5)"; rm -f "$live"
      case "$f:$sum" in
        mba-admission-ip-university.php:04536f9696dd841513056757d4051836|best-btech-colleges-ipu.php:affcd5542da9e0766512bfc22fc917ed|BVP.php:40758b5694f791f431d29f81e5ef4270|explore-MSIT-and-MSI-janakpuri.php:982676faafb4ea1a97b2d5475b9d1642)
          echo "  known drift accepted: $f" ;;
        *) echo "DRIFT in $f (diff md5 $sum) - live differs from git in an unexpected way. STOP and investigate."; exit 2;;
      esac
    fi
  done
  echo "  drift check passed (${#PAGES[@]} pages)"
}
drift_check
if [ "$MODE" = "--drift" ]; then exit 0; fi
if [ "$MODE" = "--dry-run" ]; then
  echo "== DRY RUN: --apply would upload batch $BATCH from git $STAGE5_REF (not the working tree) =="
  printf '  %s\n' "${PAGES[@]}"
  echo "Nothing was uploaded. Re-run with: $0 $BATCH --apply"
  exit 0
fi
# MODE is --apply from here on (anything else exited above).

echo "== 2. capture SEO tags + JSON-LD, backup live files =="
mkdir -p "$SIGS"; BK="$BACKUPS/stage5-$BATCH-$(date +%Y%m%d-%H%M%S)"; mkdir -p "$BK"
for f in "${PAGES[@]}"; do seo_sig "$f" > "$SIGS/$f.sig"; $SSH -n $HOST "cat public_html/$f" > "$BK/$f" 2> >(q >&2); done
echo "  backup in $BK   ROLLBACK if anything below fails or stops: bash docs/ops/rollback-stage1.sh $BK"
echo "== 3. upload from git $STAGE5_REF =="
SHIP="$(mktemp -d "${TMPDIR:-/tmp}/stage5-ship.XXXXXX")"
git -C "$REPO" archive "$STAGE5_REF" -- "${PAGES[@]/#/website_download/}" | tar -x -C "$SHIP"
cd "$SHIP/website_download"; rsync -aR -e "$SSH" "${PAGES[@]}" "$HOST:public_html/" 2> >(q >&2)
echo "== 4. verify =="
verify && echo "ALL OK - batch $BATCH live. Rollback: bash docs/ops/rollback-stage1.sh $BK" \
       || { echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $BK"; exit 1; }
