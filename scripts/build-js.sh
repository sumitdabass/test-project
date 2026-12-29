#!/bin/sh
# Builds website_download/assets/js/app.min.js (what pages load) from app.js (the readable source).
#   sh scripts/build-js.sh
# After every edit to app.js: run this, then raise the ?v= date on app.min.js in
# include/base-footer.php and include/templates/paid-lander.php so returning visitors get the new file.
# tests/test_app_min_js.py fails when app.min.js is older than app.js.
set -e
cd "$(dirname "$0")/../website_download/assets/js"
sum=$(shasum -a 256 app.js | cut -c1-16)
npx --yes terser@5.44.0 app.js --compress --mangle --ecma 5 \
  --format "comments=false,preamble='/* Built from app.js by scripts/build-js.sh. Source ${sum} */'" -o app.min.js
wc -c app.js app.min.js
