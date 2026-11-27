#!/usr/bin/env bash
# Phase 0 (season 2027-28 "fix + ship"): ship the Task 1-7 fixes (commits 2bef98b..749a479, range 916168b..749a479).
#
# ============================ OWNER DEPLOY ORDER (run --verify after EVERY step) ============================
#  0. GSC baseline: export Search results (Pages + Queries, last 28 days) BEFORE step 1; recheck at +7 and +14 days,
#     comparing the deployed pages against untouched control pages (e.g. GGSIPU-counselling-for-B-Tech-admission.php,
#     ipu-btech-via-cuet.php, ipu-bba-cutoff.php) so a site-wide swing is not mistaken for a deploy effect.
#  1. Stage 3  bash docs/ops/deploy-stage3-banner-pages.sh   X -> Y -> Z
#  2. Stage 4  bash docs/ops/deploy-stage4-double-h1-pages.sh P -> Q -> R
#  3. Stage 5  bash docs/ops/deploy-stage5-backlog-pages.sh  B1 -> B2 -> B3
#  4. Phase 0  bash docs/ops/deploy-phase0-fixes.sh          (this script)
#  5. Sitemap  bash docs/ops/patch-live-sitemap-phase0.sh    (dry-run diff) then --apply
#  6. llms.txt bash docs/ops/patch-live-llms-phase0.sh       (dry-run diff) then --apply
#  index.php is NOT in any of these: it ships with the 1 Dec batch.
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
#   G4 app.js           client phone normalisation (server already accepts the normalised value)
#   G5 shared includes  base-head (mobile header/table CSS), base-nav (tel-tap tracking), base-footer, cta-strip,
#                       sidebar-enquiry, sidebar-cta, college-card - phone inputs lose pattern/maxlength=10, so G2 first
#   G6 pages/data       b-tech-colleges-under-IP-university.php, course/index.php, api/agent-data.php
# EXCLUDED from the Phase 0 diff on purpose: index.php (1 Dec batch), llms.txt (patch-live-llms-phase0.sh; CI's news
#   build also uploads llms.txt), AI_AGENT_README.md (internal doc, denied by .htaccess and never deployed),
#   sitemap.xml / .htaccess (never uploaded wholesale).
# Usage:  bash docs/ops/deploy-phase0-fixes.sh            # deploy + verify
#         bash docs/ops/deploy-phase0-fixes.sh --verify   # verify only (read-only curl GETs; pre-deploy shows the expected FAILs)
#         bash docs/ops/deploy-phase0-fixes.sh --drift    # drift check only (read-only ssh cat)
#         bash docs/ops/deploy-phase0-fixes.sh --list     # print the files this script uploads, in order (offline)
# Drift: every existing file must equal git 916168b on the server (measured 2026-11-27: all do); new helpers must be absent.
set -euo pipefail
REPO="$(cd "$(dirname "$0")/../.." && pwd)"
WEB="$REPO/website_download"
KEY="$HOME/.ssh/davyas-active"; HOST="ipuc@ipu.co.in"
SSH="ssh -i $KEY -o BatchMode=yes"
BACKUPS="$HOME/ipu-prod-backups"; SITE="${SITE:-https://ipu.co.in}"   # SITE override = local smoke test of --verify only
BASE_REF="916168b"
UA="Mozilla/5.0 (compatible; ipu-deploy-verify)"
MODE="${1:-deploy}"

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
  # live index.php (held for 1 Dec) includes the new form-handler.php + college-card.php: it must still render
  html="$(curl -s -A "$UA" -w '\n%{http_code}' "$SITE/")"; code="${html##*$'\n'}"
  [ "$code" = 200 ] && ! echo "$html" | grep -Eq 'Fatal error|Parse error|Warning:|Notice:|Deprecated:' \
    && ok "homepage (old index.php + new includes) 200 without PHP errors" || bad "homepage broken ($code / PHP error)"
  html="$(curl -s -A "$UA" "$SITE/BPIT.php")"
  echo "$html" | grep -q 'html body .header-area' && ok "base-head: mobile header no longer covers hero H1" || bad "base-head mobile header fix missing"
  echo "$html" | grep -q 'data-cta-src="strip"' && ok "cta-strip call tagged (data-cta-src)" || bad "cta-strip call not tagged"
  echo "$html" | grep -q "'untagged'" && ok "base-nav reports untagged tel taps" || bad "base-nav untagged tel-tap tracking missing"
  echo "$html" | grep -q '<option value="PGDM">PGDM</option>' && ok "sidebar-enquiry offers PGDM" || bad "sidebar-enquiry PGDM option missing"
  curl -s -A "$UA" "$SITE/b-tech-colleges-under-IP-university.php?form_error=phone" | grep -q 'valid 10-digit mobile number' \
    && ok "?form_error=phone renders on the submitting page" || bad "?form_error=phone not rendered on the page"
  curl -s -A "$UA" "$SITE/assets/js/app.js" | grep -qF '.slice(0, 10)' && bad "app.js still truncates phones with .slice(0, 10)" || ok "app.js served without .slice(0, 10)"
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

drift_check() {
  echo "== 1. drift check: live must equal git $BASE_REF; new helpers must be absent =="
  local f
  for f in "${ALL[@]}"; do
    if [[ " ${NEW[*]} " == *" $f "* ]]; then
      if $SSH -n $HOST "test -e public_html/$f" 2> >(q >&2); then
        if git -C "$REPO" show "HEAD:website_download/$f" | cmp -s - <($SSH -n $HOST "cat public_html/$f" 2> >(q >&2)); then
          echo "  $f already live at HEAD"; else echo "DRIFT: new file $f already exists live with other content. STOP."; exit 2; fi
      fi
      continue
    fi
    if ! git -C "$REPO" show "$BASE_REF:website_download/$f" | cmp -s - <($SSH -n $HOST "cat public_html/$f" 2> >(q >&2)); then
      echo "DRIFT in $f - live differs from git $BASE_REF. STOP and investigate."; exit 2
    fi
  done
  echo "  drift check passed (${#ALL[@]} files)"
}
drift_check
if [ "$MODE" = "--drift" ]; then exit 0; fi

echo "== 2. backup live files =="
BK="$BACKUPS/phase0-$(date +%Y%m%d-%H%M%S)"; mkdir -p "$BK"
for f in "${ALL[@]}"; do
  [[ " ${NEW[*]} " == *" $f "* ]] && continue
  mkdir -p "$BK/$(dirname "$f")"; $SSH -n $HOST "cat public_html/$f" > "$BK/$f" 2> >(q >&2)
done
echo "  backup in $BK  (new helpers G1 have no backup: they are inert if left behind after a rollback)"
echo "== 3. upload in dependency order =="
cd "$WEB"
for g in G1 G2 G3 G4 G5 G6; do
  eval "files=(\"\${$g[@]}\")"
  rsync -aR -e "$SSH" "${files[@]}" "$HOST:public_html/" 2> >(q >&2)
  echo "  $g: ${files[*]}"
done
echo "== 4. verify =="
verify && echo "ALL OK - Phase 0 fixes live. Rollback: bash docs/ops/rollback-stage1.sh $BK" \
       || { echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $BK"; exit 1; }
