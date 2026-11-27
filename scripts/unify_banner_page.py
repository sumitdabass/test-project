#!/usr/bin/env python3
"""Convert a legacy hero-banner page (hero-banner.php + padding:50px / container / row / col-lg-8 + col-lg-4 sidebar)
to the unified shell: page-hero.php + .ipu-body grid (sticky sidebar). Deterministic, idempotent, strict.
Reuses the Phase 4 helpers from unify_legacy_page.py.

Usage: python3 scripts/unify_banner_page.py [--apply] website_download/page.php ...
Dry run by default: prints OK / SKIP per page. A page with a body <h1> (double-H1) is SKIPPED: demoting it is an owner SEO decision.
"""
import importlib.util
import re, sys
from pathlib import Path

_spec = importlib.util.spec_from_file_location("unify_legacy_page", Path(__file__).with_name("unify_legacy_page.py"))
L = importlib.util.module_from_spec(_spec); _spec.loader.exec_module(L)
ConvertError = L.ConvertError

# The wrapper is dropped by the conversion; a white background on it is a no-op (the body is white) and is accepted.
WRAP = re.compile(r'<section style="padding:50px 0(?:;background:#fff)?">\s*<div class="container">\s*<div class="row">\s*<div class="col-lg-8">')
HERO = re.compile(r"<\?php(?:(?!\?>).)*?components/hero-banner\.php';(?:(?!\?>).)*?\?>", re.S)
SIDE = re.compile(r"\s*<div class=\"col-lg-4\">\s*(<\?php include __DIR__ \. '/include/components/sidebar-enquiry\.php'; \?>)\s*</div>\s*", re.S)
LAST = r"<\?php\s*\$last_updated\s*=\s*'([0-9-]+)';\s*include\s*'include/components/last-updated\.php';\s*\?>"


DEMOTE = False


def convert(src):
    if "ipu-body" in src:
        raise ConvertError("already converted")
    hm = HERO.search(src)
    wm = WRAP.search(src)
    if not hm: raise ConvertError("no hero-banner include")
    if not wm: raise ConvertError("no padding:50px/container/row/col-lg-8 wrapper")
    if hm.start() > wm.start(): raise ConvertError("hero after wrapper")
    if len(HERO.findall(src)) != 1 or len(WRAP.findall(src)) != 1:
        raise ConvertError("more than one hero or wrapper")

    sec_start = wm.start()
    sec_end = L._find_balanced(src, sec_start, "section")
    section = src[sec_start:sec_end]

    # row > col-lg-8 + col-lg-4(sidebar include only)
    c_start = section.index('<div class="container">')
    c_end = L._find_balanced(section, c_start, "div")
    if section[c_end:].strip() != "</section>":
        raise ConvertError("unexpected content after the container")
    container = section[c_start + len('<div class="container">'):c_end - len("</div>")]
    r_start = container.index('<div class="row">')
    r_end = L._find_balanced(container, r_start, "div")
    if container[:r_start].strip() or container[r_end:].strip():
        raise ConvertError("content beside the row")
    row_inner = container[r_start + len('<div class="row">'):r_end - len("</div>")]
    c8_start = row_inner.index('<div class="col-lg-8">')
    c8_end = L._find_balanced(row_inner, c8_start, "div")
    if row_inner[:c8_start].strip():
        raise ConvertError("content before col-lg-8")
    content = row_inner[c8_start + len('<div class="col-lg-8">'):c8_end - len("</div>")]
    sm = SIDE.fullmatch(row_inner[c8_end:])
    if not sm:
        raise ConvertError("sidebar column is not exactly the sidebar-enquiry include")
    sidebar_include = sm.group(1)

    h1s = re.findall(r"<h1[\s>]", content)
    if h1s:
        # Double-H1 page (owner-approved 2026-10-14): the hero keeps the page H1; the single body <h1> becomes an <h2>.
        if not DEMOTE or len(h1s) != 1:
            raise ConvertError("body <h1> (double-H1): rerun with --demote-h1")
        css = "".join(re.findall(r"<style[^>]*>.*?</style>", src, re.S))
        if re.search(r"(?<![\w-])h1\s*[{,]", css):
            raise ConvertError("page CSS targets h1: demotion would restyle it")
        content, k = re.subn(r"<h1(\b[^>]*)>(.*?)</h1>", r"<h2\1>\2</h2>", content, count=1, flags=re.S)
        if k != 1: raise ConvertError("could not demote body h1")
    if "blog-details" in content:
        raise ConvertError("blog-details class inside content")

    # Last Updated include -> hero
    lu = re.findall(LAST, content)
    if len(lu) > 1: raise ConvertError("more than one last-updated include")
    last_updated = lu[0] if lu else None
    if lu:
        content = re.sub(LAST + r"\s*", "", content, count=1)

    # emoji removal in text (links keep their text), as in Phase 4
    content = content.replace("&#128073;", "").replace(L.EMOJI, "")
    content = re.sub(r"(<p>)[ \t]*", r"\1", content)

    # hero block -> page-hero
    hero = hm.group(0)
    if "$hero_show_form" in hero or "$hero_compact = false" in hero:
        raise ConvertError("non-compact / form hero")
    h = hero
    if not re.search(r"\$hero_title\s*=", h): raise ConvertError("no $hero_title")
    h = re.sub(r"\$hero_title(\s*=)", r"$hero_h1\1", h)
    h = re.sub(r"\$hero_subtitle(\s*=)", r"$hero_intro\1", h)
    h = re.sub(r"[ \t]*\$hero_compact\s*=\s*[^;]*;[ \t]*\n", "", h)
    add = ["$hero_show_form = false;", "$hero_show_enquire = true;"]
    if last_updated: add.append(f"$last_updated = '{last_updated}';")
    bc = ("$breadcrumbs = $hero_breadcrumbs;\ninclude 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted\n" if "$hero_breadcrumbs" in h else "")
    new_inc = bc + "\n".join(add) + "\ninclude __DIR__ . '/include/components/page-hero.php';"
    h2 = re.sub(r"include\s+'include/components/hero-banner\.php';", lambda m: new_inc, h, count=1)
    if h2 == h: raise ConvertError("hero include not in the expected form")
    hero_new = h2

    nodes = L.top_level_nodes(content)
    intro, rest = L.split_sections(nodes)
    join = lambda ns: "".join(r for _, r in ns).strip("\n")
    cta = "<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>"
    rest_html = (cta + "\n" + join(rest)) if rest else cta
    grid = f"""<div class="ipu-body">

  <div class="ipu-body__intro">
{join(intro)}
  </div>

  <div class="ipu-body__aside">
    {sidebar_include}
  </div>

  <div class="ipu-body__rest">
{rest_html}
  </div>

</div>"""
    return src[:hm.start()] + hero_new + src[hm.end():sec_start] + grid + src[sec_end:]


def main(argv):
    global DEMOTE
    apply = "--apply" in argv
    DEMOTE = "--demote-h1" in argv
    rc = 0
    for name in [a for a in argv if not a.startswith("--")]:
        p = Path(name)
        try:
            out = convert(p.read_text(encoding="utf-8"))
        except ConvertError as e:
            print(f"SKIP {p.name}: {e}"); rc = 1; continue
        if apply: p.write_text(out, encoding="utf-8")
        print(f"OK   {p.name}")
    return rc


if __name__ == "__main__":
    sys.exit(main(sys.argv[1:]))
