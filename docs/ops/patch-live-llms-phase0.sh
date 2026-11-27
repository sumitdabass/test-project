#!/usr/bin/env bash
# Apply ONLY the two llms.txt text corrections of Phase 0 Task 7 (commit 749a479) to the LIVE llms.txt.
# The repo llms.txt is never uploaded: the live copy carries CI's generated news block and other live-only edits.
#   1. MBA summary: drop the unsourced "Average placement: 15-20 LPA." claim
#   2. MABS block:  "Courses: MBA" -> "Courses: PGDM"; summary says PGDM (AICTE-approved), not a GGSIPU MBA programme
# Each old text must occur exactly once in the live file (else STOP); already-corrected text is skipped (idempotent).
# Usage:  bash docs/ops/patch-live-llms-phase0.sh            # dry run (default): read-only, prints the diff
#         bash docs/ops/patch-live-llms-phase0.sh --apply    # back up, upload, verify
#         LIVE_SRC=/path/llms.txt bash ... (offline test: patch a local copy, never uploads)
# !! CI TRAP: upload_news.py (news-build-deploy.yml on main) uploads website_download/llms.txt FROM MAIN over this patch.
#    Until main's llms.txt has the same two corrections, re-run this script (idempotent) after every news deploy.
set -euo pipefail
KEY="$HOME/.ssh/davyas-active"; HOST="ipuc@ipu.co.in"
SSH="ssh -i $KEY -o BatchMode=yes"
BACKUPS="$HOME/ipu-prod-backups"; SITE="https://ipu.co.in"
UA="Mozilla/5.0 (compatible; ipu-deploy-verify)"
MODE="${1:---dry-run}"
case "$MODE" in --dry-run|--apply) ;; *) echo "usage: $0 [--dry-run|--apply]"; exit 64;; esac
q() { grep -v 'post-quantum\|store now\|server may need' || true; }

WORK="$(mktemp -d)"; trap 'rm -rf "$WORK"' EXIT
echo "== 1. pull the live llms.txt =="
if [ -n "${LIVE_SRC:-}" ]; then
  [ "$MODE" = --apply ] && { echo "LIVE_SRC is for offline tests only; refusing --apply"; exit 64; }
  cp "$LIVE_SRC" "$WORK/live.txt"
else
  $SSH -n $HOST "cat public_html/llms.txt" > "$WORK/live.txt" 2> >(q >&2)
fi
[ -s "$WORK/live.txt" ] || { echo "could not read the live llms.txt"; exit 2; }

echo "== 2. apply the two Task 7 replacements =="
python3 - "$WORK/live.txt" "$WORK/patched.txt" <<'PY'
import sys
src, dst = sys.argv[1:]
t = open(src, encoding="utf-8").read()
REPL = [
    ("MBA placement line",
     "600+ seats across affiliated colleges. Average placement: 15-20 LPA.",
     "600+ seats across affiliated colleges. Placements vary widely by college; see the top MBA colleges page for college-wise figures."),
    ("MABS block",
     "Courses: MBA | Seats: 120\nSummary: MABS Rohini - IPU MBA college. Specializations in Finance, Marketing, HR.",
     "Courses: PGDM | Seats: 120\nSummary: MABS Rohini — PGDM (AICTE-approved) institute, not a GGSIPU MBA programme. Specializations in Finance, Marketing, HR."),
]
for name, old, new in REPL:
    n_old, n_new = t.count(old), t.count(new)
    if n_old == 1:
        t = t.replace(old, new); print(f"  {name}: replaced")
    elif n_old == 0 and n_new == 1:
        print(f"  {name}: already corrected, skipped")
    else:
        sys.exit(f"STOP: {name}: old text found {n_old}x, new text {n_new}x - live llms.txt changed shape, patch by hand")
open(dst, "w", encoding="utf-8").write(t)
PY

echo "== 3. diff (live -> patched) =="
diff "$WORK/live.txt" "$WORK/patched.txt" || true
if cmp -s "$WORK/live.txt" "$WORK/patched.txt"; then echo "nothing to do - live llms.txt already corrected"; exit 0; fi
[ "$(diff "$WORK/live.txt" "$WORK/patched.txt" | grep -c '^[<>]')" -le 6 ] || { echo "STOP: diff larger than the two corrections"; exit 2; }
if [ "$MODE" != --apply ]; then echo "DRY RUN - nothing uploaded. Re-run with --apply to upload."; exit 0; fi

echo "== 4. backup + upload =="
BK="$BACKUPS/llms-phase0-$(date +%Y%m%d-%H%M%S)"; mkdir -p "$BK"; cp "$WORK/live.txt" "$BK/llms.txt"
$SSH -n $HOST "cat public_html/llms.txt" 2> >(q >&2) | cmp -s - "$WORK/live.txt" \
  || { echo "live llms.txt changed since the pull (CI news deploy?). Re-run the script."; exit 2; }
rsync -a -e "$SSH" "$WORK/patched.txt" "$HOST:public_html/llms.txt" 2> >(q >&2)
echo "  backup in $BK"
echo "== 5. verify =="
t="$(curl -s -A "$UA" "$SITE/llms.txt")"; fail=0
grep -qF '15-20 LPA' <<<"$t" && { echo "  FAIL 15-20 LPA claim still served"; fail=1; } || echo "  ok   MBA placement claim gone"
grep -qF 'Courses: PGDM | Seats: 120' <<<"$t" && echo "  ok   MABS listed as PGDM" || { echo "  FAIL MABS not corrected"; fail=1; }
grep -q '/news/' <<<"$t" && echo "  ok   CI news block kept" || { echo "  FAIL news block missing"; fail=1; }
[ $fail = 0 ] && echo "ALL OK. Rollback: bash docs/ops/rollback-stage1.sh $BK" || { echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $BK"; exit 1; }
