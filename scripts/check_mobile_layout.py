#!/usr/bin/env python3
"""Mobile layout checker (headless Chrome, 375x812 by default).

Thin entrypoint: the Chrome DevTools Protocol work lives in the sibling
check_mobile_layout.mjs (Node >= 22, built-in WebSocket; no pip deps).

Usage:
  python3 scripts/check_mobile_layout.py --base http://127.0.0.1:8023 \
      [--shots DIR --label before|after] [--first-screen "SEL,SEL"] BPIT.php ...

Per URL prints header bottom, H1 top, overlap yes/no and the number of
tables wider than the viewport. Exit 1 on any overlap/over-wide table,
2 on a runtime error, 0 when every URL is clean.
"""
import os
import shutil
import subprocess
import sys


def main() -> int:
    node = shutil.which("node")
    if not node:
        print("ERROR node not found on PATH", file=sys.stderr)
        return 2
    helper = os.path.join(os.path.dirname(os.path.abspath(__file__)), "check_mobile_layout.mjs")
    return subprocess.call([node, helper, *sys.argv[1:]])


if __name__ == "__main__":
    sys.exit(main())
