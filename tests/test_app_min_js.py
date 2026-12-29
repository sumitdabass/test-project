"""Pages load app.min.js, built from app.js by scripts/build-js.sh. No page links to the CRM login."""
import hashlib
from pathlib import Path

WEB = Path(__file__).resolve().parents[1] / "website_download"
JS = WEB / "assets/js"


def test_app_min_js_is_built_from_the_current_source():
    digest = hashlib.sha256((JS / "app.js").read_bytes()).hexdigest()[:16]
    assert f"Source {digest} " in (JS / "app.min.js").read_text(encoding="utf-8"), "run: sh scripts/build-js.sh"


def test_app_min_js_is_small():
    assert (JS / "app.min.js").stat().st_size < 0.6 * (JS / "app.js").stat().st_size


def test_no_login_link_on_the_public_site():
    hits = [str(p) for p in WEB.rglob("*.php") if "/.private/" not in str(p)
            and "admin/login" in p.read_text(encoding="utf-8", errors="ignore")]
    assert not hits, hits
