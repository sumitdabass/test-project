#!/usr/bin/env bash
# Restore the live files saved by deploy-stage1 (pass the backup directory it printed).
set -euo pipefail
BK="${1:?usage: rollback-stage1.sh <backup dir>}"
SSH="ssh -i $HOME/.ssh/davyas-active -o BatchMode=yes"
cd "$BK"
# files that existed before are restored; files that did not exist (faq-details.php, college-page-v2.php) are harmless and left in place
# thank-you.php goes back FIRST: restoring the old handlers before it would leave the new thank-you.php
# (which needs their one-shot lead flag) live for a moment and suppress conversions.
{ [ -f thank-you.php ] && echo thank-you.php; find . -type f ! -name '.DS_Store' | sed 's#^\./##' | { grep -vx 'thank-you.php' || true; }; } | while read -r f; do
  rsync -aR -e "$SSH" "$f" ipuc@ipu.co.in:public_html/ 2> >(grep -v 'post-quantum\|store now\|server may need' >&2)
  echo "restored $f"
done
echo "Rolled back from $BK. Re-run the --verify of the deploy script that made this backup (its new-version checks should now FAIL)."
