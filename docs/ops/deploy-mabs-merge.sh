#!/usr/bin/env bash
# MABS consolidation, Option C (owner-approved 2026-11-28; docs/seo/decisions/2026-12-mabs-consolidation.md):
# the content of mabs-admission.php is merged (fact-checked) into the legacy PGDM page, the 3 college pages and
# api/agent-data.php link the legacy URL, and ONE 301 line sends /mabs-admission.php to the legacy URL.
# Every page upload is taken from git MABS_REF via `git archive`, never from the working tree. Nothing uploads
# without --apply; an unknown/extra argument exits 64.
#
# ================================ PREREQUISITES (enforced, --apply refuses otherwise) ================================
#  * Phase 1 batch W1 is live: every W1 file (bash docs/ops/deploy-phase1-mba.sh W1 --list) equals PHASE1_REF live
#    (PHASE1_REF is read from deploy-phase1-mba.sh). The legacy page's merge was made ON its PHASE1_REF version, so
#    shipping it earlier would also ship the unreviewed W1 changes; W1 also implies batches I and N are live (the new
#    BreadcrumbList names /mba-vs-pgdm.php, an N page).
#  * Drift: each page must be live at PHASE1_REF (the expected live version; for the 5 pages other than the legacy
#    page it equals e3056b1) OR already at MABS_REF (re-run after a partial upload). Anything else STOPs.
#  * .htaccess is NEVER uploaded from git (the repo copy carries held, undeployed header changes, a7627b8). The LIVE
#    file is pulled, the one RewriteRule is inserted before the `^mait-delhi` 301 (it must be there exactly once), the
#    result must differ from live by exactly one added line, and the live file must not have changed before upload.
# =====================================================================================================================
#
# ============================ OWNER DEPLOY ORDER (run --verify after the apply) ============================
#  -. RUN ONLY AFTER the W1 +14 recheck decision (seo/rechecks/2026-12-wave1/decision.md, by 5 Jan 2027) and only if
#     the legacy MABS page was KEPT there: a merge inside the +7/+14 window confounds that reading, and a W1 revert of
#     the legacy page (to e3056b1) after this merge would drop the merged content while the 301 stays.
#  0. GSC snapshot of BOTH URLs (queries + pages, last 3 months) into seo/baselines/2026-12-wave1/ (memo).
#  1. bash docs/ops/deploy-mabs-merge.sh --dry-run   (prerequisites, drift, the .htaccess diff, the upload list)
#  2. bash docs/ops/deploy-mabs-merge.sh --apply     (backup, pages, then .htaccess last, then --verify)
#  3. Sitemap + llms.txt: NOT uploaded here. The repo copies swap mabs-admission.php for the legacy URL; they go live
#     either by a merge to main (CI's news deploy uploads website_download/sitemap.xml) or by the live-patch pattern:
#       bash docs/ops/patch-live-sitemap-mabs.sh (dry-run diff) then --apply   (drops the mabs-admission.php <url>,
#       adds the legacy URL if patch-live-sitemap-phase1.sh has not already); llms.txt: patch the two entries from the
#       LIVE copy the same way (patch-live-llms-phase0.sh pattern) or ship it with the merge to main.
#  4. Recheck both URLs in GSC 4 weeks after step 2.
# ===========================================================================================================
#
# Upload order: the legacy page first (it must carry the merged content before anything points at it), then the
# linking pages and agent-data, then mabs-admission.php (unchanged; it stays on disk, the 301 makes it unreachable),
# then the .htaccess patch LAST.
# Usage:  bash docs/ops/deploy-mabs-merge.sh [--dry-run]   # prerequisites + drift + what --apply would do (default)
#         bash docs/ops/deploy-mabs-merge.sh --apply       # prerequisites, drift, backup, upload, verify
#         bash docs/ops/deploy-mabs-merge.sh --verify      # verify only (read-only curl; pre-deploy FAILs expected)
#         bash docs/ops/deploy-mabs-merge.sh --drift       # prerequisites + drift only (read-only ssh)
#         bash docs/ops/deploy-mabs-merge.sh --list        # page files in upload order, then .htaccess (offline)
# Rollback: bash docs/ops/rollback-stage1.sh <backup dir> (printed; restores the pages AND the live .htaccess copy).
#   The redirect alone can be removed by deleting the one `RewriteRule ^mabs-admission\.php$` line from live .htaccess.
set -euo pipefail
REPO="$(cd "$(dirname "$0")/../.." && pwd)"
KEY="$HOME/.ssh/davyas-active"; HOST="ipuc@ipu.co.in"
SSH="ssh -i $KEY -o BatchMode=yes -o ConnectTimeout=20 -o ServerAliveInterval=10 -o ServerAliveCountMax=3"
BACKUPS="$HOME/ipu-prod-backups"; SITE="${SITE:-https://ipu.co.in}"   # SITE override = local smoke test of --verify only
UA="Mozilla/5.0 (compatible; ipu-deploy-verify)"
PHASE1="$REPO/docs/ops/deploy-phase1-mba.sh"
PHASE1_REF="$(sed -n 's/^PHASE1_REF="\([0-9a-f]\{40\}\)".*/\1/p' "$PHASE1")"
# Reviewed commit the pages are uploaded from. Bump ONLY after a review of the new range.
MABS_REF="8f0bb426a03b1ea85e3954291b5f13d57a288b0c"
LEGACY="maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php"
OLD="mabs-admission.php"
PAGES=("$LEGACY" don-bosco-admission.php ndim-admission.php sgtbimit-admission.php api/agent-data.php "$OLD")
LINKERS=(don-bosco-admission.php ndim-admission.php sgtbimit-admission.php)
ANCHOR='RewriteRule ^mait-delhi\.php$ /mait-admission.php [L,R=301]'
RULE="RewriteRule ^mabs-admission\\.php\$ /$LEGACY [L,R=301]"

MODE="${1:---dry-run}"
usage() { echo "usage: $0 [--dry-run|--apply|--verify|--drift|--list]   (default --dry-run; only --apply uploads)" >&2; exit 64; }
[ $# -le 1 ] || usage
case "$MODE" in --dry-run|--apply|--verify|--drift|--list) ;; *) usage;; esac
if [ "$MODE" = "--list" ]; then printf '%s\n' "${PAGES[@]}" .htaccess; exit 0; fi
q() { grep -v 'post-quantum\|store now\|server may need' || true; }

[ -n "$PHASE1_REF" ] || { echo "could not read PHASE1_REF from $PHASE1. STOP."; exit 2; }
for r in "$PHASE1_REF" "$MABS_REF"; do
  git -C "$REPO" cat-file -e "$r^{commit}" 2>/dev/null || { echo "ref $r is not in this repo (git fetch?). STOP."; exit 2; }
done

stage_from_ref() {
  local dir; dir="$(mktemp -d "${TMPDIR:-/tmp}/mabs-ship.XXXXXX")"
  git -C "$REPO" archive "$MABS_REF" -- "${@/#/website_download/}" | tar -x -C "$dir"
  echo "$dir/website_download"
}
unreachable() { echo "REFUSED: could not reach live (ssh $HOST failed). Nothing was uploaded."; exit 4; }
live_cat() { $SSH -n $HOST "cat public_html/$1" 2> >(q >&2); }
live_exists() { local rc=0; $SSH -n $HOST "test -e public_html/$1" 2> >(q >&2) || rc=$?; [ $rc = 255 ] && unreachable; return $rc; }
require_ssh() { $SSH -n $HOST true 2> >(q >&2) || unreachable; }
same_as() {   # same_as <ref> <file>
  local t rc=0; t="$(mktemp "${TMPDIR:-/tmp}/mabs-live.XXXXXX")"
  live_cat "$2" > "$t" || rc=$?
  [ $rc = 255 ] && { rm -f "$t"; unreachable; }
  if git -C "$REPO" show "$1:website_download/$2" | cmp -s - "$t"; then rc=0; else rc=1; fi
  rm -f "$t"; return $rc
}

# ------------------------------------------------- verify (read-only) -------------------------------------------------
verify() {
  set +o pipefail
  local fail=0 out code loc html body p
  ok() { echo "  ok   $1"; }; bad() { echo "  FAIL $1"; fail=1; }
  out="$(curl -s -o /dev/null -A "$UA" -w '%{http_code} %{redirect_url}' "$SITE/$OLD")"
  code="${out%% *}"; loc="${out#* }"
  [ "$code" = 301 ] && ok "/$OLD answers 301" || bad "/$OLD returned $code (expected 301; .htaccess line not live?)"
  [ "$loc" = "$SITE/$LEGACY" ] && ok "/$OLD redirects to /$LEGACY" || bad "/$OLD redirects to '$loc', not $SITE/$LEGACY"
  html="$(curl -s -A "$UA" -w '\n%{http_code}' "$SITE/$LEGACY")"; code="${html##*$'\n'}"
  if echo "$html" | grep -q '<title>One moment, please'; then
    bad "$LEGACY INCONCLUSIVE - live served the Hostinger bot-check page; wait and re-run --verify"
  else
    [ "$code" = 200 ] && ok "$LEGACY 200" || bad "$LEGACY returned $code"
    echo "$html" | grep -Eq 'Fatal error|Parse error|Warning:|Notice:|Deprecated:' && bad "$LEGACY shows a PHP error"
    body="$(echo "$html" | sed -n '/<\/head>/,$p')"
    [ "$(echo "$body" | grep -Eo '<h1[ >]' | wc -l | tr -d ' ')" = 1 ] && ok "$LEGACY one H1" || bad "$LEGACY H1 count != 1"
    [ "$(echo "$html" | grep -Eo '<form[ >]' | wc -l | tr -d ' ')" = 1 ] && ok "$LEGACY exactly one form" || bad "$LEGACY form count != 1"
    echo "$html" | grep -q '<title>Maharaja Agrasen Business School (MABS) | Best PGDM College in Delhi</title>' \
      && ok "$LEGACY title unchanged" || bad "$LEGACY title changed"
    echo "$html" | grep -q 'MABS PGDM at a glance' && ok "$LEGACY carries the merged sections" || bad "$LEGACY merged sections missing (not deployed?)"
    echo "$html" | grep -q '"@type": "FAQPage"' && ok "$LEGACY FAQPage JSON-LD" || bad "$LEGACY FAQPage JSON-LD missing"
    echo "$html" | grep -q '"@type": "BreadcrumbList"' && ok "$LEGACY BreadcrumbList JSON-LD" || bad "$LEGACY BreadcrumbList JSON-LD missing"
  fi
  for p in "${LINKERS[@]}"; do
    html="$(curl -s -A "$UA" "$SITE/$p")"
    echo "$html" | grep -q 'href="/mabs-admission.php"' && bad "$p still links /$OLD"
    echo "$html" | grep -q "href=\"/$LEGACY\"" && ok "$p links the legacy MABS URL" || bad "$p does not link /$LEGACY"
  done
  return $fail
}
if [ "$MODE" = "--verify" ]; then verify; exit $?; fi

# ------------------------------------------- prerequisites + drift (read-only ssh) -------------------------------------------
prereq_check() {
  echo "== 0. prerequisites: Phase 1 batch W1 live at PHASE1_REF $PHASE1_REF =="
  local f
  require_ssh
  for f in $(bash "$PHASE1" W1 --list); do
    if [ "$f" = "$LEGACY" ] && same_as "$MABS_REF" "$f"; then continue; fi   # re-run after a partial upload
    live_exists "$f" && same_as "$PHASE1_REF" "$f" \
      || { echo "REFUSED: Phase 1 batch W1 is not live ($f is not at PHASE1_REF). Run deploy-phase1-mba.sh W1 --apply first."; exit 3; }
  done
  echo "  ok   batch W1 live at PHASE1_REF"
}

drift_check() {
  echo "== 1. drift check: live must equal PHASE1_REF (or already MABS_REF) =="
  local f
  for f in "${PAGES[@]}"; do
    live_exists "$f" || { echo "DRIFT: $f is missing live. STOP."; exit 2; }
    if same_as "$PHASE1_REF" "$f"; then :
    elif same_as "$MABS_REF" "$f"; then echo "  $f already live at MABS_REF (re-run after a partial upload)"
    else echo "DRIFT in $f - live differs from PHASE1_REF and from MABS_REF. STOP and investigate."; exit 2; fi
  done
  echo "  drift check passed (${#PAGES[@]} pages)"
}

HT_DIR="$(mktemp -d "${TMPDIR:-/tmp}/mabs-ht.XXXXXX")"; trap 'rm -rf "$HT_DIR"' EXIT
htaccess_patch() {   # pull live .htaccess -> $HT_DIR/live, write $HT_DIR/patched; HT_STATE=add|done
  echo "== 2. .htaccess: pull live, insert one 301 line =="
  local rc=0
  live_cat .htaccess > "$HT_DIR/live" || rc=$?
  [ $rc = 255 ] && unreachable
  [ -s "$HT_DIR/live" ] || { echo "could not read the live .htaccess. STOP."; exit 2; }
  python3 - "$HT_DIR/live" "$HT_DIR/patched" "$ANCHOR" "$RULE" <<'PY'
import sys
src, dst, anchor, rule = sys.argv[1:]
lines = open(src, encoding="utf-8").read().split("\n")
mabs = [l for l in lines if l.lstrip().startswith("RewriteRule ^mabs-admission")]
if mabs == [rule]:
    open(dst, "w", encoding="utf-8").write("\n".join(lines)); print("  rule already live: nothing to add"); sys.exit(0)
if mabs:
    sys.exit("STOP: live .htaccess already has a different mabs-admission rule: " + repr(mabs))
if lines.count(anchor) != 1:
    sys.exit(f"STOP: anchor line found {lines.count(anchor)} times in live .htaccess (expected 1)")
i = lines.index(anchor)
open(dst, "w", encoding="utf-8").write("\n".join(lines[:i] + [rule] + lines[i:]))
print("  adding 1 line before the mait-delhi 301")
PY
  if cmp -s "$HT_DIR/live" "$HT_DIR/patched"; then HT_STATE=done; return 0; fi
  local added removed
  added="$( { diff "$HT_DIR/live" "$HT_DIR/patched" || true; } | grep -c '^>' || true)"
  removed="$( { diff "$HT_DIR/live" "$HT_DIR/patched" || true; } | grep -c '^<' || true)"
  [ "$added" = 1 ] && [ "$removed" = 0 ] || { echo "STOP: patched .htaccess differs from live by +$added/-$removed lines (expected +1/-0)"; exit 2; }
  diff "$HT_DIR/live" "$HT_DIR/patched" || true
  HT_STATE=add
}

prereq_check
drift_check
htaccess_patch
if [ "$MODE" = "--drift" ]; then exit 0; fi

if [ "$MODE" = "--dry-run" ]; then
  echo "== DRY RUN: --apply would upload from git $MABS_REF (not the working tree), in this order =="
  printf '  %s\n' "${PAGES[@]}"
  [ "$HT_STATE" = add ] && echo "  then .htaccess: the live copy plus the one line shown above" || echo "  .htaccess: rule already live"
  echo "Nothing was uploaded. Re-run with: $0 --apply"
  exit 0
fi

# MODE is --apply from here on (anything else exited above).
echo "== 3. backup live files =="
BK="$BACKUPS/mabs-merge-$(date +%Y%m%d-%H%M%S)"; mkdir -p "$BK"
# The backup is always the PRE-merge state, so it still rolls back after a re-run following a partial upload:
# drift above guarantees every page is live at PHASE1_REF or MABS_REF, so the pre-merge copy is PHASE1_REF's.
for f in "${PAGES[@]}"; do mkdir -p "$BK/$(dirname "$f")"; git -C "$REPO" show "$PHASE1_REF:website_download/$f" > "$BK/$f"; done
python3 - "$HT_DIR/live" "$BK/.htaccess" "$RULE" <<'PY'   # live .htaccess without our one rule
import sys
src, dst, rule = sys.argv[1:]
lines = open(src, newline="").read().splitlines(keepends=True)
open(dst, "w", newline="").write("".join(l for l in lines if l.strip() != rule))
PY
echo "  backup in $BK"
echo "  ROLLBACK if anything below fails or stops: bash docs/ops/rollback-stage1.sh $BK"
echo "== 4. upload pages from git $MABS_REF =="
WEB_SHIP="$(stage_from_ref "${PAGES[@]}")"
cd "$WEB_SHIP"
for f in "${PAGES[@]}"; do
  rsync -aR -e "$SSH" "$f" "$HOST:public_html/" 2> >(q >&2)
  echo "  $f"
done
if [ "$HT_STATE" = add ]; then
  echo "== 5. upload the patched .htaccess (live copy + 1 line) =="
  live_cat .htaccess | cmp -s - "$HT_DIR/live" \
    || { echo "live .htaccess changed since the pull. Pages are uploaded; re-run --apply to add the redirect."; exit 2; }
  mkdir -p "$HT_DIR/ship"; cp "$HT_DIR/patched" "$HT_DIR/ship/.htaccess"
  (cd "$HT_DIR/ship" && rsync -aR -e "$SSH" .htaccess "$HOST:public_html/" 2> >(q >&2))
  echo "  .htaccess: 1 line added"
fi
echo "== 6. verify =="
if verify; then
  echo "ALL OK - MABS merge live. Rollback: bash docs/ops/rollback-stage1.sh $BK"; exit 0
else
  echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $BK"; exit 1
fi
