#!/usr/bin/env bash
# Phase 0 (season 2027-28 "fix + ship"): ship the Task 1-7 fixes plus the final-review fix wave
# (range 916168b..PHASE0_REF below). Every upload is taken from git PHASE0_REF via `git archive`,
# never from the working tree, so later (Phase 1) commits or uncommitted edits can never ride along.
#
# ==================== HOMEPAGE / 1 DEC ORDERING RULE (read before touching index.php) ====================
#  The working-tree index.php (Phase 0 form error slot, maxlength 20, PGDM option, BPIT card) must NOT be
#  uploaded on 1 Dec. On 1 Dec upload ONLY the title-only file:   git show 916168b:website_download/index.php
#  (it carries the approved 1 Dec title/meta and nothing from Phase 0; see seo/rechecks/2026-12-01/decision.md).
#  The Phase 0 index.php ships LAST, with its own step, once BOTH the 1 Dec title batch and this script's
#  --apply are live:   bash docs/ops/deploy-phase0-fixes.sh --homepage   (checks only) then --homepage --apply.
#  --homepage refuses unless the live homepage <title> already equals the 1 Dec title and the Phase 0 helpers,
#  handlers and app.js are live at PHASE0_REF.
# ========================================================================================================
#
# ============================ OWNER DEPLOY ORDER (run --verify after EVERY step) ============================
#  0. GSC baseline: export Search results (Pages + Queries, last 28 days) BEFORE step 1; recheck at +7 and +14 days,
#     comparing the deployed pages against untouched control pages (e.g. GGSIPU-counselling-for-B-Tech-admission.php,
#     ipu-btech-via-cuet.php, ipu-bba-cutoff.php) so a site-wide swing is not mistaken for a deploy effect.
#  1. Stage 3  bash docs/ops/deploy-stage3-banner-pages.sh   X --dry-run, then X --apply -> Y -> Z (same way)
#  2. Stage 4  bash docs/ops/deploy-stage4-double-h1-pages.sh P --dry-run, then P --apply -> Q -> R (same way)
#  3. Stage 5  bash docs/ops/deploy-stage5-backlog-pages.sh  B1 --dry-run, then B1 --apply -> B2 -> B3 (same way)
#  4. Phase 0  bash docs/ops/deploy-phase0-fixes.sh          --dry-run, then --apply (this script)
#  5. Sitemap  bash docs/ops/patch-live-sitemap-phase0.sh    (dry-run diff) then --apply
#  6. llms.txt bash docs/ops/patch-live-llms-phase0.sh       (dry-run diff) then --apply
#  7. Homepage bash docs/ops/deploy-phase0-fixes.sh --homepage, then --homepage --apply
#     (only after the 1 Dec title batch AND step 4 are live; see the ordering rule above)
#  After step 4: do the MANDATORY real-submit check printed at the end of --apply (also runbook G1).
# Dependencies: stages 3/4/5 upload pages only; the shared shell they need (base-head CSS, page-hero, faq-details,
# cta-strip, sidebar-enquiry) has been live since stage 1 and none of their pages is touched by Phase 0, so the
# Phase 0 include changes below ride along with THIS script only (nothing earlier uploads base-head.php etc.).
# Stages 3-5 and Phase 0 are independent: Phase 0 may go first if the form/tracking fixes are more urgent.
# =============================================================================================================
#
# Upload order inside this script (each group needs the previous one already live):
#   G1 new helpers      include/helpers/phone.php, include/helpers/form-gates.php (required by everything below)
#   G2 form handlers    include/form-handler.php, sendemail.php   (set the one-shot lead flag; accept +91/0-prefixed phones)
#   G3 thank-you.php    reads that flag - shipping it before G2 would suppress form_submission for real leads
#   G4 app.js           client phone normalisation + double-submit guard (server already accepts the normalised value)
#   G5 shared includes  base-head (mobile header/table CSS), base-nav (tel-tap tracking), base-footer (app.js?v= cache
#                       buster), cta-strip, sidebar-enquiry, sidebar-cta, college-card - phone inputs lose
#                       pattern/maxlength=10, so G2 first
#   G6 pages/data       b-tech-colleges-under-IP-university.php, course/index.php, api/agent-data.php
# EXCLUDED from the Phase 0 diff on purpose: index.php (separate --homepage step above), llms.txt
#   (patch-live-llms-phase0.sh; CI's news build also uploads llms.txt), AI_AGENT_README.md (internal doc, denied by
#   .htaccess and never deployed), sitemap.xml / .htaccess (never uploaded wholesale).
# Usage (nothing uploads without --apply; an unknown flag exits 64 and touches nothing):
#         bash docs/ops/deploy-phase0-fixes.sh --dry-run          # drift check + print what --apply would upload (default)
#         bash docs/ops/deploy-phase0-fixes.sh --apply            # drift check, backup, upload G1-G6, verify
#         bash docs/ops/deploy-phase0-fixes.sh --verify           # verify only (read-only curl GETs; pre-deploy shows the expected FAILs)
#         bash docs/ops/deploy-phase0-fixes.sh --drift            # drift check only (read-only ssh cat)
#         bash docs/ops/deploy-phase0-fixes.sh --list             # print the files this script uploads, in order (offline)
#         bash docs/ops/deploy-phase0-fixes.sh --homepage [--apply]  # the separate index.php step (see above)
# Drift: every existing file must equal git 916168b (measured 2026-11-27: all do) OR already equal PHASE0_REF (a re-run
# after a partial upload); new helpers must be absent or already equal PHASE0_REF.
set -euo pipefail
REPO="$(cd "$(dirname "$0")/../.." && pwd)"
KEY="$HOME/.ssh/davyas-active"; HOST="ipuc@ipu.co.in"
SSH="ssh -i $KEY -o BatchMode=yes"
BACKUPS="$HOME/ipu-prod-backups"; SITE="${SITE:-https://ipu.co.in}"   # SITE override = local smoke test of --verify only
BASE_REF="916168b"
# Reviewed commit everything is uploaded from. Bump ONLY after a review of the new range.
PHASE0_REF="e3056b1f72747f4e386eebcd6257fd648b33e2a2"
HOME_TITLE='IPU (IP University) Admission 2026 – Colleges, Cutoff, Fees & Counselling'   # 1 Dec title (decision.md)
UA="Mozilla/5.0 (compatible; ipu-deploy-verify)"
MODE="${1:---dry-run}"; SUB="${2:-}"

usage() {
  echo "usage: $0 [--dry-run | --apply | --verify | --drift | --list | --homepage [--apply]]" >&2
  echo "       (no argument = --dry-run; nothing uploads without --apply)" >&2
  exit 64
}
[ $# -le 2 ] || usage
case "$MODE" in
  --dry-run|--apply|--verify|--drift|--list) [ -z "$SUB" ] || usage ;;
  --homepage) case "$SUB" in ""|--apply) ;; *) usage ;; esac ;;
  *) usage ;;
esac

G1=(include/helpers/phone.php include/helpers/form-gates.php)
G2=(include/form-handler.php sendemail.php)
G3=(thank-you.php)
G4=(assets/js/app.js)
G5=(include/base-head.php include/base-nav.php include/base-footer.php include/components/cta-strip.php
    include/components/sidebar-enquiry.php include/sidebar-cta.php include/components/college-card.php)
G6=(b-tech-colleges-under-IP-university.php course/index.php api/agent-data.php)
NEW=("${G1[@]}")
ALL=("${G1[@]}" "${G2[@]}" "${G3[@]}" "${G4[@]}" "${G5[@]}" "${G6[@]}")
if [ "$MODE" = "--list" ]; then printf '%s\n' "${ALL[@]}"; exit 0; fi
q() { grep -v 'post-quantum\|store now\|server may need' || true; }

if ! git -C "$REPO" cat-file -e "$PHASE0_REF^{commit}" 2>/dev/null; then
  echo "PHASE0_REF $PHASE0_REF is not in this repo (git fetch?). STOP."; exit 2
fi

# Extract files from PHASE0_REF into a fresh temp dir; prints the website_download root inside it.
stage_from_ref() {
  local dir; dir="$(mktemp -d "${TMPDIR:-/tmp}/phase0-ship.XXXXXX")"
  git -C "$REPO" archive "$PHASE0_REF" -- "${@/#/website_download/}" | tar -x -C "$dir"
  echo "$dir/website_download"
}
live_cat() { $SSH -n $HOST "cat public_html/$1" 2> >(q >&2); }
# Refuse loudly (instead of a silent set -e exit) when the server cannot be reached.
require_ssh() {
  $SSH -n $HOST true 2> >(q >&2) || { echo "REFUSED: could not reach live (ssh $HOST failed). Nothing was uploaded."; exit 4; }
}
same_as() { git -C "$REPO" show "$1:website_download/$2" | cmp -s - <(live_cat "$2"); }   # same_as <ref> <file>
title_of() {
  python3 -c 'import sys, re, html; m = re.search(r"<title>(.*?)</title>", sys.stdin.read(), re.S); print(html.unescape(m.group(1)).strip() if m else "")'
}

# Pages that render the changed includes / forms (sidebar-enquiry, cta-strip, college v1/v2 templates, legacy pages).
# All are single-H1 live today and none is in a stage 3/4 batch, so this check does not depend on the stage order.
SAMPLE=(b-tech-colleges-under-IP-university.php course/ BPIT.php gibs-admission.php dme-admission.php kcc-admission.php
        ipu-btech-via-cuet.php mba-admission-ip-university.php IPU-B-Tech-admission-2026.php)

verify() {
  set +o pipefail
  local fail=0 html code
  ok() { echo "  ok   $1"; }; bad() { echo "  FAIL $1"; fail=1; }
  for p in "${SAMPLE[@]}"; do
    html="$(curl -s -A "$UA" -w '\n%{http_code}' "$SITE/$p")"; code="${html##*$'\n'}"
    [ "$code" = 200 ] && ok "$p 200" || bad "$p returned $code"
    echo "$html" | grep -Eq 'Fatal error|Parse error|Warning:|Notice:|Deprecated:' && bad "$p shows a PHP error"
    [ "$(echo "$html" | sed -n '/<\/head>/,$p' | grep -Eo '<h1[ >]' | wc -l | tr -d ' ')" = 1 ] && ok "$p one H1" || bad "$p H1 count != 1"
    [ "$(echo "$html" | grep -o 'id="enquiry-form"' | wc -l | tr -d ' ')" = 1 ] && ok "$p one enquiry form" || bad "$p enquiry form count != 1"
    echo "$html" | grep -q 'name="phone"[^>]*pattern="\[6-9\]' && bad "$p phone input still has the 10-digit pattern"
  done
  # live index.php (shipped separately by --homepage) includes the new form-handler.php + college-card.php: it must still render
  html="$(curl -s -A "$UA" -w '\n%{http_code}' "$SITE/")"; code="${html##*$'\n'}"
  [ "$code" = 200 ] && ! echo "$html" | grep -Eq 'Fatal error|Parse error|Warning:|Notice:|Deprecated:' \
    && ok "homepage (live index.php + new includes) 200 without PHP errors" || bad "homepage broken ($code / PHP error)"
  html="$(curl -s -A "$UA" "$SITE/BPIT.php")"
  echo "$html" | grep -q 'html body .header-area' && ok "base-head: mobile header no longer covers hero H1" || bad "base-head mobile header fix missing"
  echo "$html" | grep -q 'data-cta-src="strip"' && ok "cta-strip call tagged (data-cta-src)" || bad "cta-strip call not tagged"
  echo "$html" | grep -q "'untagged'" && ok "base-nav reports untagged tel taps" || bad "base-nav untagged tel-tap tracking missing"
  echo "$html" | grep -q '<option value="PGDM">PGDM</option>' && ok "sidebar-enquiry offers PGDM" || bad "sidebar-enquiry PGDM option missing"
  echo "$html" | grep -q 'assets/js/app.js?v=20261127' && ok "base-footer loads app.js?v=20261127 (cache-busted)" || bad "base-footer app.js not cache-busted"
  curl -s -A "$UA" "$SITE/b-tech-colleges-under-IP-university.php?form_error=phone" | grep -q 'valid 10-digit mobile number' \
    && ok "?form_error=phone renders on the submitting page" || bad "?form_error=phone not rendered on the page"
  curl -s -A "$UA" "$SITE/assets/js/app.js?v=20261127" | grep -qF '.slice(0, 10)' && bad "app.js still truncates phones with .slice(0, 10)" || ok "app.js served without .slice(0, 10)"
  curl -s -A "$UA" "$SITE/assets/js/app.js?v=20261127" | grep -q 'data-ipu-submitting' && ok "app.js has the double-submit guard" || bad "app.js double-submit guard missing"
  curl -s -A "$UA" "$SITE/thank-you.php?src=submit" | grep -q 'form_submission' && bad "/thank-you.php?src=submit direct GET fires form_submission" || ok "/thank-you.php direct GET has no form_submission"
  curl -s -A "$UA" "$SITE/thank-you.php" | grep -q 'Lines Open Now' && bad "thank-you still says 'Lines Open Now'" || ok "thank-you states real hours"
  for a in courses stats; do
    curl -s -A "$UA" "$SITE/api/agent-data.php?action=$a" | grep -q '15-20 LPA' && bad "agent-data ($a) still claims 15-20 LPA MBA placement" || ok "agent-data ($a) MBA placement claim removed"
  done
  # helper files must not be web-reachable (include/ is denied by .htaccess)
  code="$(curl -s -o /dev/null -w '%{http_code}' -A "$UA" "$SITE/include/helpers/form-gates.php")"
  [ "$code" = 403 ] || [ "$code" = 404 ] && ok "include/helpers not web-reachable ($code)" || bad "include/helpers/form-gates.php returned $code"
  return $fail
}
if [ "$MODE" = "--verify" ]; then verify; exit $?; fi

post_deploy_manual_checks() {
  cat <<'EOF'
== MANDATORY manual check (do it now; --verify cannot see this) ==
  Proves a REAL lead still fires the conversion (curl only proves a direct visit does not).
  1. GTM -> Preview -> https://ipu.co.in/BPIT.php (any course page) -> Connect.
  2. Submit the enquiry form with a valid mobile number NOT used on the site in the last 7 days
     (e.g. a family member's). Do NOT use your own number if you tested with it this week: the 7-day
     duplicate check then sends no conversion, which looks like a breakage but is correct.
  3. Expect: you land on /thank-you.php?src=submit; Tag Assistant shows ONE form_submission event and the
     Ads form tag (IVcxCLiB87IbEK-6-c0o) fired ONCE; the lead email arrives.
  4. Reload the thank-you page: NO new form_submission.
  5. Delete the test row from the Sheet. If step 3 shows no form_submission, roll back (command above).
EOF
}

drift_check() {
  echo "== 1. drift check: live must equal git $BASE_REF (or already $PHASE0_REF); new helpers absent or at $PHASE0_REF =="
  local f
  require_ssh
  for f in "${ALL[@]}"; do
    if [[ " ${NEW[*]} " == *" $f "* ]]; then
      if $SSH -n $HOST "test -e public_html/$f" 2> >(q >&2); then
        if same_as "$PHASE0_REF" "$f"; then echo "  $f already live at PHASE0_REF"
        else echo "DRIFT: new file $f already exists live with other content. STOP."; exit 2; fi
      fi
      continue
    fi
    if same_as "$BASE_REF" "$f"; then :
    elif same_as "$PHASE0_REF" "$f"; then echo "  $f already live at PHASE0_REF (re-run after a partial upload)"
    else echo "DRIFT in $f - live differs from git $BASE_REF and from $PHASE0_REF. STOP and investigate."; exit 2
    fi
  done
  echo "  drift check passed (${#ALL[@]} files)"
}

homepage() {
  echo "== homepage: ship the Phase 0 index.php from $PHASE0_REF (only after the 1 Dec title batch + Phase 0 are live) =="
  local ref_title live_title f
  ref_title="$(git -C "$REPO" show "$PHASE0_REF:website_download/index.php" | title_of)"
  [ "$ref_title" = "$HOME_TITLE" ] || { echo "REFUSED: index.php at $PHASE0_REF has title '$ref_title', expected '$HOME_TITLE'."; exit 3; }
  local live_html
  live_html="$(curl -sS -f -A "$UA" "$SITE/")" \
    || { echo "REFUSED: could not reach live ($SITE/ via curl failed). Nothing was uploaded."; exit 4; }
  live_title="$(printf '%s' "$live_html" | title_of)"
  if [ "$live_title" != "$HOME_TITLE" ]; then
    echo "REFUSED: live homepage title is '$live_title'."
    echo "  The 1 Dec title batch is not live yet. Ship it first (title-only file: git show $BASE_REF:website_download/index.php),"
    echo "  then re-run this step."; exit 3
  fi
  echo "  ok   live homepage title is the 1 Dec title"
  require_ssh
  for f in include/helpers/form-gates.php include/helpers/phone.php include/form-handler.php sendemail.php assets/js/app.js include/base-footer.php; do
    if ! $SSH -n $HOST "test -e public_html/$f" 2> >(q >&2) || ! same_as "$PHASE0_REF" "$f"; then
      echo "REFUSED: $f is not live at $PHASE0_REF. Run  bash docs/ops/deploy-phase0-fixes.sh --apply  first."; exit 3
    fi
  done
  echo "  ok   Phase 0 helpers, handlers and app.js are live at PHASE0_REF"
  if same_as "$BASE_REF" index.php; then echo "  ok   live index.php is the 1 Dec title-only file ($BASE_REF)"
  elif same_as "$PHASE0_REF" index.php; then echo "  live index.php is already at PHASE0_REF - nothing to do"; exit 0
  else echo "DRIFT in index.php - live differs from $BASE_REF and $PHASE0_REF. STOP and investigate."; exit 2
  fi
  if [ "$SUB" != "--apply" ]; then
    echo "DRY RUN: would upload index.php from $PHASE0_REF. Re-run with: $0 --homepage --apply"; exit 0
  fi
  local bk web html code fail=0
  bk="$BACKUPS/phase0-homepage-$(date +%Y%m%d-%H%M%S)"; mkdir -p "$bk"
  live_cat index.php > "$bk/index.php"
  echo "  backup in $bk   ROLLBACK: bash docs/ops/rollback-stage1.sh $bk"
  web="$(stage_from_ref index.php)"
  (cd "$web" && rsync -aR -e "$SSH" index.php "$HOST:public_html/" 2> >(q >&2))
  echo "  uploaded index.php from $PHASE0_REF"
  html="$(curl -s -A "$UA" -w '\n%{http_code}' "$SITE/")"; code="${html##*$'\n'}"
  [ "$code" = 200 ] || { echo "  FAIL homepage returned $code"; fail=1; }
  echo "$html" | grep -Eq 'Fatal error|Parse error|Warning:|Notice:|Deprecated:' && { echo "  FAIL homepage shows a PHP error"; fail=1; }
  [ "$(echo "${html%$'\n'*}" | title_of)" = "$HOME_TITLE" ] || { echo "  FAIL homepage title changed"; fail=1; }
  [ "$(echo "$html" | grep -o 'id="enquiry-form"' | wc -l | tr -d ' ')" = 1 ] || { echo "  FAIL homepage enquiry form count != 1"; fail=1; }
  echo "$html" | grep -q 'maxlength="20"' || { echo "  FAIL homepage phone input not maxlength 20"; fail=1; }
  curl -s -A "$UA" "$SITE/?form_error=phone" | grep -q 'valid 10-digit mobile number' || { echo "  FAIL homepage ?form_error=phone not rendered"; fail=1; }
  [ $fail = 0 ] && echo "ALL OK - Phase 0 homepage live. Rollback: bash docs/ops/rollback-stage1.sh $bk" \
                || { echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $bk"; exit 1; }
}
if [ "$MODE" = "--homepage" ]; then homepage; exit $?; fi

drift_check
if [ "$MODE" = "--drift" ]; then exit 0; fi

if [ "$MODE" = "--dry-run" ]; then
  echo "== DRY RUN: --apply would upload, from git $PHASE0_REF (not the working tree), in this order =="
  for g in G1 G2 G3 G4 G5 G6; do eval "files=(\"\${$g[@]}\")"; echo "  $g: ${files[*]}"; done
  echo "Nothing was uploaded. Re-run with: $0 --apply"
  exit 0
fi

# MODE is --apply from here on (anything else exited above).
echo "== 2. backup live files =="
BK="$BACKUPS/phase0-$(date +%Y%m%d-%H%M%S)"; mkdir -p "$BK"
for f in "${ALL[@]}"; do
  [[ " ${NEW[*]} " == *" $f "* ]] && continue
  mkdir -p "$BK/$(dirname "$f")"; live_cat "$f" > "$BK/$f"
done
echo "  backup in $BK  (new helpers G1 have no backup: they are inert if left behind after a rollback)"
echo "  ROLLBACK if anything below fails or stops: bash docs/ops/rollback-stage1.sh $BK"
echo "== 3. upload in dependency order, from git $PHASE0_REF =="
WEB_SHIP="$(stage_from_ref "${ALL[@]}")"
cd "$WEB_SHIP"
for g in G1 G2 G3 G4 G5 G6; do
  eval "files=(\"\${$g[@]}\")"
  rsync -aR -e "$SSH" "${files[@]}" "$HOST:public_html/" 2> >(q >&2)
  echo "  $g: ${files[*]}"
done
echo "== 4. verify =="
if verify; then
  echo "ALL OK - Phase 0 fixes live. Rollback: bash docs/ops/rollback-stage1.sh $BK"
  post_deploy_manual_checks
else
  echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $BK"; exit 1
fi
