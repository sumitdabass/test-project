#!/usr/bin/env bash
# Remove the hero image from BPIT and BVP and change the sidebar badge to "Experts online" (commit e4e74c8). The CTA wording change is already live.
# File-scoped: BPIT.php + sidebar-enquiry.php as-is; BVP.php is patched on the LIVE copy (its repo version carries the unreleased legacy conversion).
# Usage:  bash docs/ops/deploy-image-removal.sh            # deploy + verify
#         bash docs/ops/deploy-image-removal.sh --verify    # verify only (read-only)
# SEO guard: title/description/canonical of the sample pages are captured before upload and must be identical after.
set -euo pipefail
REPO="$(cd "$(dirname "$0")/../.." && pwd)"
WEB="$REPO/website_download"
KEY="$HOME/.ssh/davyas-active"; HOST="ipuc@ipu.co.in"
SSH="ssh -i $KEY -o BatchMode=yes"
BACKUPS="$HOME/ipu-prod-backups"; SITE="https://ipu.co.in"
NEW_REF="e4e74c8"; BASE_REF="e4e74c8~1"
UA="Mozilla/5.0 (compatible; ipu-deploy-verify)"
MODE="${1:-deploy}"

ALL=($(git -C "$REPO" diff --name-only "$BASE_REF" "$NEW_REF" -- website_download | sed 's|^website_download/||' | grep '\.php$'))
# These 3 differ live vs git for unrelated, not-yet-released work (legacy conversion / keyword edits): patch the LIVE copy with only the CTA wording.
PATCH=(BVP.php)
FILES=(); for f in "${ALL[@]}"; do case " ${PATCH[*]} " in *" $f "*) ;; *) FILES+=("$f");; esac; done
SAMPLE=(BPIT.php BVP.php index.php ipu-counselling.php dme-admission.php mait-admission.php kcc-admission.php gibs-admission.php ipu-colleges-list.php)
q() { grep -v 'post-quantum\|store now\|server may need' || true; }
seo_sig() {
  curl -s -A "$UA" "$SITE/$1" | python3 -c '
import sys, re
h = sys.stdin.read()
g = lambda p: (re.search(p, h, re.S) or [None, ""])[1]
print(g(r"<title>(.*?)</title>") + "|" + g(r"<meta name=\"description\" content=\"(.*?)\"") + "|" + g(r"<link rel=\"canonical\" href=\"(.*?)\"")) '
}
SIGS="$BACKUPS/image-removal-seo-sigs"

verify() {
  set +o pipefail
  local fail=0 html code
  ok() { echo "  ok   $1"; }; bad() { echo "  FAIL $1"; fail=1; }
  for p in "${SAMPLE[@]}"; do
    html="$(curl -s -A "$UA" -w '\n%{http_code}' "$SITE/$p")"; code="${html##*$'\n'}"
    [ "$code" = 200 ] && ok "$p 200" || bad "$p returned $code"
    echo "$html" | grep -Eq 'Fatal error|Parse error|Warning:|Notice:|Deprecated:' && bad "$p shows a PHP error"
    echo "$html" | grep -q 'Call a counsellor' && bad "$p still has 'Call a counsellor'"
    { [ "$p" = BPIT.php ] || [ "$p" = BVP.php ]; } && { echo "$html" | sed -n '/<\/head>/,$p' | grep -q '<img[^>]*IP-University-b-tech-admission' && bad "$p still shows the hero image" || ok "$p hero image gone from body"; }
    echo "$html" | grep -qi 'Counsellors online' && bad "$p sidebar still says Counsellors online"
    echo "$html" | grep -q 'mobile-call-btn' && { echo "$html" | grep -q 'Call Now' && ok "$p sticky button says Call Now" || bad "$p sticky button missing Call Now"; }
    if [ -f "$SIGS/$p.sig" ]; then
      [ "$(seo_sig "$p")" = "$(cat "$SIGS/$p.sig")" ] && ok "$p title/description/canonical unchanged" || bad "$p SEO tags CHANGED"
    fi
  done
    return $fail
}
if [ "$MODE" = "--verify" ]; then verify; exit $?; fi

echo "== 1. drift check: live files must equal git $BASE_REF (${#FILES[@]} files) =="
for f in "${FILES[@]}"; do
  if ! git -C "$REPO" show "$BASE_REF:website_download/$f" | cmp -s - <($SSH -n $HOST "cat public_html/$f" 2> >(q >&2)); then
    echo "DRIFT in $f - live differs from git. STOP and investigate."; exit 2
  fi
done
echo "  no drift"
echo "== 1b. patch-only files: live copy must contain the old wording exactly once =="
PY_PATCH='
import sys
f = sys.argv[1]
R = []
s = sys.stdin.read()
if f == "BVP.php":
    import re
    s, k = re.subn(r"[ \t]*<picture><source srcset=\"assets/images/IP-University-b-tech-admission\.webp\" type=\"image/webp\"><img [^>]*></picture>[ \t]*\n?", "", s)
    assert k == 1, f"BVP hero picture: expected 1, found {k}"
for o, n in R:
    assert s.count(o) == 1, f"{f}: expected 1 of {o!r}, found {s.count(o)}"
    s = s.replace(o, n)
sys.stdout.write(s)'
PD="$BACKUPS/image-removal-patched-$$"; mkdir -p "$PD"
for f in "${PATCH[@]}"; do
  $SSH -n $HOST "cat public_html/$f" 2> >(q >&2) > "$PD/live-$f"
  python3 -c "$PY_PATCH" "$f" < "$PD/live-$f" > "$PD/$f" || { echo "PATCH FAILED for $f - STOP"; exit 3; }
  php -l "$PD/$f" >/dev/null || { echo "PATCHED $f FAILS PHP LINT - STOP"; exit 3; }
done
echo "  patched copies ready"
echo "== 2. capture SEO tags + backup live files =="
mkdir -p "$SIGS"; for p in "${SAMPLE[@]}"; do seo_sig "$p" > "$SIGS/$p.sig"; done
BK="$BACKUPS/image-removal-$(date +%Y%m%d-%H%M%S)"
for f in "${FILES[@]}"; do mkdir -p "$BK/$(dirname "$f")"; $SSH -n $HOST "cat public_html/$f" > "$BK/$f" 2> >(q >&2); done
for f in "${PATCH[@]}"; do cp "$PD/live-$f" "$BK/$f"; done
echo "  backup in $BK"
echo "== 3. upload =="
cd "$WEB"; rsync -aR -e "$SSH" "${FILES[@]}" "$HOST:public_html/" 2> >(q >&2)
for f in "${PATCH[@]}"; do rsync -a -e "$SSH" "$PD/$f" "$HOST:public_html/$f" 2> >(q >&2); done
echo "== 4. verify =="
verify && echo "ALL OK. Rollback: bash docs/ops/rollback-stage1.sh $BK" || { echo "VERIFY FAILED - roll back: bash docs/ops/rollback-stage1.sh $BK"; exit 1; }
