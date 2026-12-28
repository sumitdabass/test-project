"""News articles and the news list use the shared banner, call card and form; every article stays linked in the HTML."""
import json, re, subprocess
from pathlib import Path
import pytest

ROOT = Path(__file__).resolve().parents[1]
WEB = ROOT / "website_download"
POSTS = sorted((ROOT / "content/news").glob("*.md"))


def front(p):
    return json.loads(re.split(r"^---\s*$", p.read_text(), maxsplit=1, flags=re.M)[0])


@pytest.fixture(scope="module")
def built(tmp_path_factory):
    d = tmp_path_factory.mktemp("web")
    (d / "include").symlink_to(WEB / "include")
    code = f"require '{ROOT}/scripts/build-news.php'; news_build_all('{ROOT}/content/news','{d}');"
    subprocess.run(["php", "-r", code], check=True, capture_output=True)
    return d / "news"


def render(p):
    r = subprocess.run(["php", "-d", "display_errors=1", str(p)], capture_output=True, text=True, check=True)
    assert not re.search(r"(Warning|Fatal error|Notice|Deprecated)</b>:|PHP (Warning|Fatal)", r.stdout), p.name
    return r.stdout


@pytest.fixture(scope="module")
def index(built):
    return render(built / "index.php")


@pytest.fixture(scope="module")
def articles(built):
    return {p.name: render(p) for p in built.glob("*.php") if p.name != "index.php"}


def test_every_article_uses_the_shared_frame_with_one_h1_and_one_form(articles):
    assert len(articles) == len(POSTS)
    for n, h in articles.items():
        assert len(re.findall(r"<h1\b", h)) == 1, n
        assert "ipu-page-hero" in h and "breadcrumb-wrap" not in h, n
        assert h.count('action="/sendemail.php"') == 1 and h.count('id="enquiry-form"') == 1, n
        assert not re.search(r'href="tel:(?!\+919899991342)', h), n


def test_article_comes_before_the_form_on_phones(articles):
    for n, h in articles.items():
        assert h.index('class="news-post__body"') < h.index('id="enquiry-form"'), n
        assert "order-1" not in h, n


def test_article_faq_schema_is_printed_once(articles):
    for n, h in articles.items():
        assert len(re.findall(r'"@type":\s*"FAQPage"', h)) <= 1, n


def test_list_links_every_article_and_hides_nothing_without_javascript(index):
    for p in POSTS:
        assert f'href="/news/{front(p)["slug"]}.php"' in index, p.name
    assert not re.search(r'class="[^"]*blog-item[^"]*\bhidden\b', index)
    assert re.search(r'<button[^>]*id="newsMore"[^>]*\bhidden\b', index)
    assert "Show more news" in index


def test_list_uses_shared_frame_and_full_phone_number(index):
    assert "ipu-page-hero" in index and "news-hero" not in index
    assert len(re.findall(r"<h1\b", index)) == 1
    assert index.count('action="/sendemail.php"') == 1
    assert not re.search(r'href="tel:(?!\+919899991342)', index)
    assert index.index('id="newsGrid"') < index.index('id="enquiry-form"')
    assert "<title>IPU News &amp; Announcements — Latest Updates for 2026-27</title>" in index


def test_popular_links_skip_redirects(articles, index):
    for h in (index, next(iter(articles.values()))):
        assert "/IPU-Law-Admission-2026.php" not in h.split('id="enquiry-form"')[1]


def test_article_form_shows_the_error_after_a_rejected_submit(built):
    code = f"$_GET['form_error']='phone'; $_SERVER['REQUEST_URI']='/news/x.php'; include '{next(p for p in built.glob('*.php') if p.name != 'index.php')}';"
    h = subprocess.run(["php", "-r", code], capture_output=True, text=True).stdout
    form = h.split('id="enquiry-form"')[1]
    assert "Please enter a valid 10-digit mobile number." in form
    assert 'name="page_url" value="/news/x.php"' in form
    assert "/IP-University-management-quota-admission-eligibility-criteria.php" in form
