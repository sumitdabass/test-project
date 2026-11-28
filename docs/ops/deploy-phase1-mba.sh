#!/usr/bin/env bash
# Phase 1 (season 2027-28, MBA/PGDM): ship commits 2bbe1c4..PHASE1_REF (range de87a83..PHASE1_REF) in five batches.
# Every upload is taken from git PHASE1_REF via `git archive`, never from the working tree, so later commits or
# uncommitted edits can never ride along. Nothing uploads without --apply; an unknown/extra argument exits 64.
#
# ================================ PREREQUISITES (enforced, --apply refuses otherwise) ================================
#  * Phase 0 is live: include/helpers/phone.php and form-gates.php exist live and equal e3056b1 (PHASE0_REF; Phase 1
#    does not change them). The drift baseline of every changed file is its content at e3056b1 (= de87a83 for
#    website_download/), i.e. what is live once stages 3/4/5 and Phase 0 are live. ipu-mba-cutoff-2025 (stage 3 Y),
#    usms/mait-admission (stage 4 P/Q), mba-admission-ip-university + mba-management-quota-ipu (stage 5 B1) are
#    also stage pages: if those stages are not live yet the drift check STOPs on them (correct: ship the stage first).
#  * Batch I (infrastructure) must be live (every I file at PHASE1_REF) before W1, M, N or L.
#  * Batch N must be live before W1 and L: the MBA hub (mba-admission-ip-university) and the MABS page in W1 link to
#    the N pages, and /lp/pgdm-admission cites /mba-vs-pgdm.php. Shipping W1 first would publish links to 404s.
# =====================================================================================================================
#
# ============================ OWNER DEPLOY ORDER (run --verify after EVERY step) ============================
#  0. GSC baseline export BEFORE step 1 (seo/baselines/2026-12-wave1/README.md; decision: seo/rechecks/2026-12-wave1/decision.md)
#  1. I   bash docs/ops/deploy-phase1-mba.sh I  --dry-run, then I --apply   (helpers, handlers, thank-you, app.js, includes)
#         then do the MANDATORY real-submit check it prints (gclid/UTM now reach the mail + Sheet)
#  2. N   bash docs/ops/deploy-phase1-mba.sh N  --dry-run, then N --apply   (7 new evergreen pages, then blog.php)
#  3. W1  bash docs/ops/deploy-phase1-mba.sh W1 --dry-run, then W1 --apply  (wave-1 2027 labels; start the +7/+14 clock)
#  4. M   bash docs/ops/deploy-phase1-mba.sh M  --dry-run, then M --apply   (mait related links)
#  5. L   bash docs/ops/deploy-phase1-mba.sh L  --dry-run, then L --apply   (paid-lander template, lp/.htaccess, landers) - by 24 Dec
#  6. Sitemap  bash docs/ops/patch-live-sitemap-phase1.sh (dry-run diff) then --apply   (after N and W1; never /lp/)
#  7. Rechecks +7 / +14 days after step 3 per seo/rechecks/2026-12-wave1/decision.md
#  Pages (I, N, W1, M) live by 20 Dec; landers (L) by 24 Dec. The plan's nominal order was W1 -> M -> N -> L; N moves
#  ahead of W1 only because of the hub links above (N adds pages, it changes no ranking page except blog.php's list).
# =============================================================================================================
#
# Batches (a file is in exactly one batch; groups upload in this order, each needs the previous one live):
#   I  I1 new helpers/data/partials  include/helpers/tracking.php, include/data/mba-2026-official.php,
#                                    include/components/{mba-tables,sticky-cta-css,sticky-cta,cta-listener}.php
#      I2 handlers                   sendemail.php, include/form-handler.php (require tracking.php)
#      I3 thank-you.php              after the handlers (rollback-stage1.sh restores it FIRST)
#      I4 assets/js/app.js           gclid/UTM fill (also injects the inputs into the live index.php hero form:
#                                    no index.php change in Phase 1; index.php stays on the Phase 0 --homepage flow)
#      I5 shared includes            base-head, base-nav (includes the I1 partials), base-footer (app.js?v=20261129),
#                                    components/sidebar-enquiry, sidebar-cta (call ipu_tracking_inputs())
#      I6 pages with inline forms    b-tech-colleges-under-IP-university.php, course/index.php (call ipu_tracking_inputs())
#   W1 Task 1 wave-1 pages (they also carry the Task 2-4 body changes made to the same files after 2bbe1c4)
#   M  Tasks 2-4 pages not in W1     mait-admission.php (msit-admission.php: its MBA cards were removed in the final-review
#                                    fix wave, MSIT is in neither official MBA list; it is unchanged vs e3056b1, so not shipped)
#   N  Tasks 5-6                     N1 seven new pages, N2 blog.php (links them) last
#   L  Task 7                        L1 include/templates/paid-lander.php, L2 lp/.htaccess (noindex header BEFORE any
#                                    lander exists), L3 lp/*.php
# After batch I, deploy-phase0-fixes.sh --verify is superseded (it expects app.js?v=20261127, and the new thank-you.php
#   mentions form_submission in a comment): use this script's I --verify instead.
# EXCLUDED on purpose: index.php (Phase 0 --homepage flow), sitemap.xml (patch-live-sitemap-phase1.sh), llms.txt,
#   root .htaccess (never uploaded wholesale). lp/.htaccess IS shipped (it is the landers' noindex/no-cache header).
# Usage:  bash docs/ops/deploy-phase1-mba.sh <I|W1|M|N|L> [--dry-run]   # prerequisites + drift + what --apply would upload (default)
#         bash docs/ops/deploy-phase1-mba.sh <batch> --apply             # prerequisites, drift, backup, upload, verify
#         bash docs/ops/deploy-phase1-mba.sh <batch> --verify            # verify only (read-only curl GETs; pre-deploy FAILs expected)
#         bash docs/ops/deploy-phase1-mba.sh <batch> --drift             # prerequisites + drift only (read-only ssh)
#         bash docs/ops/deploy-phase1-mba.sh <batch|ALL> --list          # files in upload order (offline; ALL = I N W1 M L)
# Drift: an existing file must equal git e3056b1 OR already PHASE1_REF (re-run after a partial upload); a new file
# must be absent OR already PHASE1_REF. One known drift is accepted by the md5 of its diff (measured read-only
# 2026-11-27): live top-mba-colleges-ipu.php = e3056b1 minus one related-pages link (mba-management-quota-ipu); it
# is in no stage batch, so W1 ships it from PHASE1_REF. Rollback: bash docs/ops/rollback-stage1.sh <backup dir> (printed), plus the
# printed rm command for new files (rollback-stage1.sh leaves new files in place).
set -euo pipefail
REPO="$(cd "$(dirname "$0")/../.." && pwd)"
KEY="$HOME/.ssh/davyas-active"; HOST="ipuc@ipu.co.in"
SSH="ssh -i $KEY -o BatchMode=yes -o ConnectTimeout=20 -o ServerAliveInterval=10 -o ServerAliveCountMax=3"
BACKUPS="$HOME/ipu-prod-backups"; SITE="${SITE:-https://ipu.co.in}"   # SITE override = local smoke test of --verify only
UA="Mozilla/5.0 (compatible; ipu-deploy-verify)"
BASE_REF="e3056b1"   # live after Phase 0 (website_download/ identical at de87a83)
PHASE0_REF="e3056b1f72747f4e386eebcd6257fd648b33e2a2"
# Reviewed commit everything is uploaded from. Bump ONLY after a review of the new range.
PHASE1_REF="a5a9f72a6994eac9c97afeca60915e0066770e4b"   # e36bc34 + owner-approved W1 content fixes (2026-11-28)
APPJS_V="20261129"

I1=(include/helpers/tracking.php include/data/mba-2026-official.php include/components/mba-tables.php
    include/components/sticky-cta-css.php include/components/sticky-cta.php include/components/cta-listener.php)
I2=(sendemail.php include/form-handler.php)
I3=(thank-you.php)
I4=(assets/js/app.js)
I5=(include/base-head.php include/base-nav.php include/base-footer.php include/components/sidebar-enquiry.php include/sidebar-cta.php)
I6=(b-tech-colleges-under-IP-university.php course/index.php)
W1=(ipu-mba-cutoff-2025.php maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php
    mba-admission-ip-university.php mba-management-quota-ipu.php top-mba-colleges-ipu.php usms-admission.php)
M=(mait-admission.php)
N1=(mba-vs-pgdm.php low-cat-score-mba-options-delhi.php is-cat-compulsory-for-ipu-mba.php ipu-mba-through-cuet-pg.php
    ipu-mba-counselling-rounds-explained.php ipu-mba-application-form-guide.php usms-vs-mait-vs-msi-mba.php)
N2=(blog.php)
L1=(include/templates/paid-lander.php)
L2=(lp/.htaccess)
L3=(lp/mba-admission.php lp/pgdm-admission.php lp/management-quota.php)

BATCH="${1:-}"; MODE="${2:---dry-run}"
usage() {
  echo "usage: $0 I|W1|M|N|L [--dry-run|--apply|--verify|--drift|--list]   (default --dry-run; only --apply uploads)" >&2
  echo "       $0 ALL --list" >&2
  exit 64
}
[ $# -ge 1 ] && [ $# -le 2 ] || usage
case "$MODE" in --dry-run|--apply|--verify|--drift|--list) ;; *) usage;; esac
case "$BATCH" in
  I)  GRP=(I1 I2 I3 I4 I5 I6) ;;
  W1) GRP=(W1) ;;
  M)  GRP=(M) ;;
  N)  GRP=(N1 N2) ;;
  L)  GRP=(L1 L2 L3) ;;
  ALL) [ "$MODE" = --list ] || usage; GRP=(I1 I2 I3 I4 I5 I6 N1 N2 W1 M L1 L2 L3) ;;
  *) usage;;
esac
FILES=(); for g in "${GRP[@]}"; do eval "FILES+=(\"\${$g[@]}\")"; done
I_ALL=("${I1[@]}" "${I2[@]}" "${I3[@]}" "${I4[@]}" "${I5[@]}" "${I6[@]}")
N_ALL=("${N1[@]}" "${N2[@]}")
if [ "$MODE" = "--list" ]; then printf '%s\n' "${FILES[@]}"; exit 0; fi
q() { grep -v 'post-quantum\|store now\|server may need' || true; }

for r in "$PHASE1_REF" "$BASE_REF"; do
  git -C "$REPO" cat-file -e "$r^{commit}" 2>/dev/null || { echo "ref $r is not in this repo (git fetch?). STOP."; exit 2; }
done

md5sum_() { if command -v md5 >/dev/null; then md5 -q; else md5sum | cut -d' ' -f1; fi; }
is_new() { ! git -C "$REPO" cat-file -e "$BASE_REF:website_download/$1" 2>/dev/null; }
stage_from_ref() {
  local dir; dir="$(mktemp -d "${TMPDIR:-/tmp}/phase1-ship.XXXXXX")"
  git -C "$REPO" archive "$PHASE1_REF" -- "${@/#/website_download/}" | tar -x -C "$dir"
  echo "$dir/website_download"
}
unreachable() { echo "REFUSED: could not reach live (ssh $HOST failed). Nothing was uploaded."; exit 4; }
live_cat() { $SSH -n $HOST "cat public_html/$1" 2> >(q >&2); }
# ssh exits 255 on a connection failure: never mistake that for "file missing" or "file differs".
live_exists() { local rc=0; $SSH -n $HOST "test -e public_html/$1" 2> >(q >&2) || rc=$?; [ $rc = 255 ] && unreachable; return $rc; }
require_ssh() { $SSH -n $HOST true 2> >(q >&2) || unreachable; }
same_as() {   # same_as <ref> <file>
  local t rc=0; t="$(mktemp "${TMPDIR:-/tmp}/phase1-live.XXXXXX")"
  live_cat "$2" > "$t" || rc=$?
  [ $rc = 255 ] && { rm -f "$t"; unreachable; }
  if git -C "$REPO" show "$1:website_download/$2" | cmp -s - "$t"; then rc=0; else rc=1; fi
  rm -f "$t"; return $rc
}
at_phase1() { live_exists "$1" && same_as "$PHASE1_REF" "$1"; }

# ------------------------------------------------- verify (read-only) -------------------------------------------------
seo_sig() {   # canonical|robots meta of a live page (captured before upload, compared after)
  curl -s -A "$UA" "$SITE/$1" | python3 -c '
import sys, re
h = sys.stdin.read()
g = lambda p: (re.search(p, h, re.S) or [None, ""])[1]
print(g(r"<link rel=\"canonical\" href=\"(.*?)\"") + "|" + g(r"<meta name=\"robots\" content=\"(.*?)\""))'
}
SIGS="$BACKUPS/phase1-$BATCH-seo-sigs"
title_of() { python3 -c 'import sys, re, html; m = re.search(r"<title>(.*?)</title>", sys.stdin.read(), re.S); print(html.unescape(m.group(1)).strip() if m else "")'; }
ref_title() {   # literal <title> in the source at PHASE1_REF ("" when it is built by PHP)
  git -C "$REPO" show "$PHASE1_REF:website_download/$1" | python3 -c '
import sys, re, html
m = re.search(r"<title>(.*?)</title>", sys.stdin.read(), re.S)
print(html.unescape(m.group(1)).strip() if m and "<?" not in m.group(1) else "")'
}
url_of() { case "$1" in */index.php) echo "${1%index.php}";; *) echo "$1";; esac; }

verify() {
  set +o pipefail
  local fail=0 html code p t want body n
  ok() { echo "  ok   $1"; }; bad() { echo "  FAIL $1"; fail=1; }
  # Hostinger's anti-bot interstitial ("One moment, please...", HTTP 200) replaces the page for bursts of requests:
  # report it as one FAIL instead of a wall of misleading ones; wait a few minutes and re-run --verify.
  botcheck() {
    echo "$2" | grep -q '<title>One moment, please' || return 1
    bad "$1 INCONCLUSIVE - live served the Hostinger bot-check page; wait and re-run --verify"; return 0
  }
  organic() {   # organic page: 200, no PHP error, one H1, exactly one form, new shell (app.js v, listener, gclid), no /lp/ link
    local p="$1" html code body
    html="$(curl -s -A "$UA" -w '\n%{http_code}' "$SITE/$(url_of "$p")")"; code="${html##*$'\n'}"
    botcheck "$p" "$html" && return 0
    [ "$code" = 200 ] && ok "$p 200" || bad "$p returned $code"
    echo "$html" | grep -Eq 'Fatal error|Parse error|Warning:|Notice:|Deprecated:' && bad "$p shows a PHP error"
    body="$(echo "$html" | sed -n '/<\/head>/,$p')"
    [ "$(echo "$body" | grep -Eo '<h1[ >]' | wc -l | tr -d ' ')" = 1 ] && ok "$p one H1" || bad "$p H1 count != 1"
    [ "$(echo "$html" | grep -Eo '<form[ >]' | wc -l | tr -d ' ')" = 1 ] && [ "$(echo "$html" | grep -o 'id="enquiry-form"' | wc -l | tr -d ' ')" = 1 ] \
      && ok "$p exactly one form (the enquiry form)" || bad "$p form count != 1"
    echo "$html" | grep -q "assets/js/app.js?v=$APPJS_V" && ok "$p loads app.js?v=$APPJS_V" || bad "$p does not load app.js?v=$APPJS_V"
    echo "$html" | grep -q 'cta_src: src' && ok "$p CTA listener present" || bad "$p CTA listener missing"
    echo "$html" | grep -q 'name="gclid"' && ok "$p form carries the gclid input" || bad "$p form lacks the gclid input"
    echo "$html" | grep -q 'href="/lp/\|href="https://ipu.co.in/lp/' && bad "$p links to a paid lander (/lp/)"
    if [ -f "$SIGS/${p//\//_}.sig" ]; then
      [ "$(seo_sig "$(url_of "$p")")" = "$(cat "$SIGS/${p//\//_}.sig")" ] && ok "$p canonical/robots unchanged" || bad "$p canonical or robots meta CHANGED vs pre-deploy"
    fi
    want="$(ref_title "$p")"
    if [ -n "$want" ]; then
      [ "$(echo "${html%$'\n'*}" | title_of)" = "$want" ] && ok "$p title is the PHASE1_REF title" || bad "$p title is not the PHASE1_REF title (not deployed yet?)"
    fi
  }
  lander() {    # /lp/*: 200, no PHP error, one H1, noindex in meta AND X-Robots-Tag, app.js v, listener, gclid
    local p="$1" html code hdr
    hdr="$(curl -s -A "$UA" -D - -o /dev/null "$SITE/$p")"
    html="$(curl -s -A "$UA" -w '\n%{http_code}' "$SITE/$p")"; code="${html##*$'\n'}"
    botcheck "$p" "$html" && return 0
    [ "$code" = 200 ] && ok "$p 200" || bad "$p returned $code"
    echo "$html" | grep -Eq 'Fatal error|Parse error|Warning:|Notice:|Deprecated:' && bad "$p shows a PHP error"
    [ "$(echo "$html" | sed -n '/<\/head>/,$p' | grep -Eo '<h1[ >]' | wc -l | tr -d ' ')" = 1 ] && ok "$p one H1" || bad "$p H1 count != 1"
    echo "$html" | grep -q '<meta name="robots" content="noindex' && ok "$p meta robots noindex" || bad "$p meta robots noindex missing"
    echo "$hdr" | grep -qi '^x-robots-tag:.*noindex' && ok "$p X-Robots-Tag noindex header" || bad "$p X-Robots-Tag noindex header missing (lp/.htaccess)"
    # the hero's open/closed state must never be served stale from a shared cache (lp/.htaccess)
    echo "$hdr" | grep -i '^cache-control:' | grep -Eqi 'private|no-store' && ok "$p Cache-Control private/no-store" \
      || bad "$p Cache-Control lacks private/no-store (lp/.htaccess not applied?)"
    echo "$html" | grep -q 'id="enquiry-form"' && ok "$p has the enquiry form" || bad "$p enquiry form missing"
    echo "$html" | grep -q "assets/js/app.js?v=$APPJS_V" && ok "$p loads app.js?v=$APPJS_V" || bad "$p does not load app.js?v=$APPJS_V"
    echo "$html" | grep -q 'cta_src: src' && ok "$p CTA listener present" || bad "$p CTA listener missing"
    echo "$html" | grep -q 'name="gclid"' && ok "$p form carries the gclid input" || bad "$p form lacks the gclid input"
  }
  case "$BATCH" in
    I)
      for p in BPIT.php b-tech-colleges-under-IP-university.php course/index.php ipu-btech-via-cuet.php gibs-admission.php; do organic "$p"; done
      html="$(curl -s -A "$UA" -w '\n%{http_code}' "$SITE/")"; code="${html##*$'\n'}"
      [ "$code" = 200 ] && ! echo "$html" | grep -Eq 'Fatal error|Parse error|Warning:|Notice:|Deprecated:' \
        && ok "homepage (live index.php + new includes) 200 without PHP errors" || bad "homepage broken ($code / PHP error)"
      curl -s -A "$UA" "$SITE/assets/js/app.js?v=$APPJS_V" | grep -q '_gcl_aw' && ok "app.js served with the gclid/UTM fill" || bad "app.js gclid/UTM fill missing"
      curl -s -A "$UA" "$SITE/thank-you.php?src=submit" | grep -q "'event': 'form_submission'" && bad "/thank-you.php direct GET fires form_submission" || ok "/thank-you.php direct GET has no form_submission"
      code="$(curl -s -o /dev/null -w '%{http_code}' -A "$UA" "$SITE/include/helpers/tracking.php")"
      [ "$code" = 403 ] || [ "$code" = 404 ] && ok "include/helpers/tracking.php not web-reachable ($code)" || bad "include/helpers/tracking.php returned $code"
      ;;
    W1|M) for p in "${FILES[@]}"; do organic "$p"; done ;;
    N)
      for p in "${FILES[@]}"; do organic "$p"; done
      body="$(curl -s -A "$UA" "$SITE/blog.php")"; n=0
      for p in "${N1[@]}"; do echo "$body" | grep -q "$p" || { bad "blog.php does not list $p"; n=1; }; done
      [ $n = 0 ] && ok "blog.php lists all ${#N1[@]} new pages"
      ;;
    L)
      for p in "${L3[@]}"; do lander "$p"; done
      curl -s -A "$UA" "$SITE/sitemap.xml" | grep -q '/lp/' && bad "sitemap.xml lists a /lp/ URL" || ok "sitemap.xml has no /lp/ URL"
      curl -s -A "$UA" "$SITE/robots.txt" | grep -qi 'disallow: */lp' && bad "robots.txt disallows /lp/ (AdsBot must fetch it)" || ok "robots.txt does not block /lp/"
      ;;
  esac
  return $fail
}
if [ "$MODE" = "--verify" ]; then verify; exit $?; fi

# ------------------------------------------- prerequisites + drift (read-only ssh) -------------------------------------------
prereq_check() {
  echo "== 0. prerequisites for batch $BATCH =="
  local f
  require_ssh
  for f in include/helpers/phone.php include/helpers/form-gates.php; do
    if ! live_exists "$f" || ! { same_as "$PHASE0_REF" "$f" || same_as "$PHASE1_REF" "$f"; }; then
      echo "REFUSED: Phase 0 is not live ($f missing or not at $PHASE0_REF). Run deploy-phase0-fixes.sh --apply first."; exit 3
    fi
  done
  echo "  ok   Phase 0 helpers live at $PHASE0_REF"
  if [ "$BATCH" != I ]; then
    for f in "${I_ALL[@]}"; do
      at_phase1 "$f" || { echo "REFUSED: batch I is not live ($f is not at PHASE1_REF). Run: $0 I --apply first."; exit 3; }
    done
    echo "  ok   batch I live at PHASE1_REF"
  fi
  if [ "$BATCH" = W1 ] || [ "$BATCH" = L ]; then
    for f in "${N_ALL[@]}"; do
      at_phase1 "$f" || { echo "REFUSED: batch N is not live ($f is not at PHASE1_REF) and $BATCH links to its pages. Run: $0 N --apply first."; exit 3; }
    done
    echo "  ok   batch N live at PHASE1_REF"
  fi
}

drift_check() {
  echo "== 1. drift check: live must equal git $BASE_REF (or already PHASE1_REF); new files absent or at PHASE1_REF =="
  local f
  for f in "${FILES[@]}"; do
    if is_new "$f"; then
      if live_exists "$f"; then
        if same_as "$PHASE1_REF" "$f"; then echo "  $f already live at PHASE1_REF"
        else echo "DRIFT: new file $f already exists live with other content. STOP."; exit 2; fi
      fi
      continue
    fi
    if same_as "$BASE_REF" "$f"; then :
    elif same_as "$PHASE1_REF" "$f"; then echo "  $f already live at PHASE1_REF (re-run after a partial upload)"
    else
      local t sum; t="$(mktemp "${TMPDIR:-/tmp}/phase1-live.XXXXXX")"
      live_cat "$f" > "$t" || { rm -f "$t"; unreachable; }
      sum="$( { diff <(git -C "$REPO" show "$BASE_REF:website_download/$f") "$t" || true; } | md5sum_ )"; rm -f "$t"
      case "$f:$sum" in
        top-mba-colleges-ipu.php:3d79ee11607b74966bf631db90cc02b3) echo "  known drift accepted: $f (live lacks the quota-page related link; git ahead)" ;;
        *) echo "DRIFT in $f (diff md5 $sum) - live differs from git $BASE_REF and from PHASE1_REF. STOP and investigate."; exit 2;;
      esac
    fi
  done
  echo "  drift check passed (${#FILES[@]} files)"
}

post_deploy_manual_checks() {
  cat <<'EOF'
== MANDATORY manual check (batch I; --verify cannot see this) ==
  1. GTM -> Preview -> https://ipu.co.in/BPIT.php?gclid=TEST-PHASE1&utm_source=test&utm_medium=cpc&utm_campaign=phase1 -> Connect.
  2. Submit the enquiry form with a valid mobile number NOT used on the site in the last 7 days.
  3. Expect: /thank-you.php?src=submit; ONE form_submission event (with hashed user data, phone as +91...); the lead
     email shows "GCLID: TEST-PHASE1" and the UTM line; the Sheet row has the gclid/utm columns (Apps Script note in
     docs/ops/gtm-ads-runbook-phase0.md G6).
  4. Reload the thank-you page: NO new form_submission. Delete the test row from the Sheet.
  If step 3 shows no form_submission, roll back (command above).
EOF
}

prereq_check
drift_check
if [ "$MODE" = "--drift" ]; then exit 0; fi

if [ "$MODE" = "--dry-run" ]; then
  echo "== DRY RUN: --apply would upload batch $BATCH from git $PHASE1_REF (not the working tree), in this order =="
  for g in "${GRP[@]}"; do eval "files=(\"\${$g[@]}\")"; echo "  $g: ${files[*]}"; done
  echo "Nothing was uploaded. Re-run with: $0 $BATCH --apply"
  exit 0
fi

# MODE is --apply from here on (anything else exited above).
echo "== 2. capture canonical/robots, backup live files =="
mkdir -p "$SIGS"; BK="$BACKUPS/phase1-$BATCH-$(date +%Y%m%d-%H%M%S)"; mkdir -p "$BK"
NEWF=()
for f in "${FILES[@]}"; do
  if is_new "$f"; then live_exists "$f" || NEWF+=("$f"); continue; fi
  mkdir -p "$BK/$(dirname "$f")"; live_cat "$f" > "$BK/$f"
  case "$f" in include/*|assets/*|sendemail.php|thank-you.php) ;; *) seo_sig "$(url_of "$f")" > "$SIGS/${f//\//_}.sig" ;; esac
done
echo "  backup in $BK"
echo "  ROLLBACK if anything below fails or stops: bash docs/ops/rollback-stage1.sh $BK"
if [ ${#NEWF[@]} -gt 0 ]; then
  echo "  new files (not restored by the rollback; remove only if needed, AFTER the rollback):"
  echo "    $SSH $HOST 'cd public_html && rm -f ${NEWF[*]}'"
fi
echo "== 3. upload in dependency order, from git $PHASE1_REF =="
WEB_SHIP="$(stage_from_ref "${FILES[@]}")"
cd "$WEB_SHIP"
for g in "${GRP[@]}"; do
  eval "files=(\"\${$g[@]}\")"
  rsync -aR -e "$SSH" "${files[@]}" "$HOST:public_html/" 2> >(q >&2)
  echo "  $g: ${files[*]}"
done
echo "== 4. verify =="
if verify; then
  echo "ALL OK - Phase 1 batch $BATCH live. Rollback: bash docs/ops/rollback-stage1.sh $BK"
  [ "$BATCH" = I ] && post_deploy_manual_checks
  exit 0
else
  echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $BK"; exit 1
fi
