import subprocess, sys, os
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]

def run(args, env=None):
    e = dict(os.environ); e.update(env or {})
    return subprocess.run([sys.executable, str(ROOT / "deploy.py"), *args],
                          capture_output=True, text=True, env=e)

def test_dry_run_lists_files_without_credentials():
    r = run(["--files", "website_download/index.php", "--dry-run"],
            env={"FTP_HOST": "", "FTP_USER": "", "FTP_PASS": ""})
    assert r.returncode == 0, r.stderr
    assert "index.php" in r.stdout
    assert "dry-run" in r.stdout.lower()

def test_missing_local_file_fails_preflight():
    r = run(["--files", "website_download/does-not-exist.php", "--dry-run"])
    assert r.returncode == 1
    assert "missing" in (r.stdout + r.stderr).lower()

def test_real_deploy_requires_credentials():
    r = run(["--files", "website_download/index.php"],
            env={"FTP_HOST": "", "FTP_USER": "", "FTP_PASS": ""})
    assert r.returncode == 2
    assert "FTP_" in (r.stdout + r.stderr)

def test_delete_requires_explicit_flag_and_confirm(tmp_path):
    r = run(["--manifest", "/dev/null", "--delete", "website_download/x.php"],
            env={"DEPLOY_NONINTERACTIVE": "1"})
    assert r.returncode == 2
    assert "confirm" in (r.stdout + r.stderr).lower()


# ---------------------------------------------------------------------------
# Season phase 0 deploy scripts (docs/ops): stage 5 backlog, phase-0 fixes,
# live sitemap / llms.txt patches. Offline: --list and LIVE_SRC never touch prod.
# ---------------------------------------------------------------------------
import re

OPS = ROOT / "docs" / "ops"
WEB = ROOT / "website_download"
STAGE5 = OPS / "deploy-stage5-backlog-pages.sh"
PHASE0 = OPS / "deploy-phase0-fixes.sh"
SITEMAP_PATCH = OPS / "patch-live-sitemap-phase0.sh"
LLMS_PATCH = OPS / "patch-live-llms-phase0.sh"
FORBIDDEN = {".htaccess", "htaccess", "sitemap.xml", "llms.txt", "index.php", "AI_AGENT_README.md"}


def bash(script, *args, env=None):
    e = dict(os.environ); e.update(env or {})
    return subprocess.run(["bash", str(script), *args], capture_output=True, text=True, env=e, cwd=ROOT)


def listed(script, *args):
    r = bash(script, *args, "--list") if args else bash(script, "--list")
    assert r.returncode == 0, r.stdout + r.stderr
    return [l for l in r.stdout.splitlines() if l.strip()]


def stage5_files():
    return {b: listed(STAGE5, b) for b in ("B1", "B2", "B3")}


def git_names(*args):
    out = subprocess.run(["git", *args], capture_output=True, text=True, cwd=ROOT, check=True).stdout
    return [l[len("website_download/"):] for l in out.splitlines() if l.startswith("website_download/")]


def shell_array_pages(script, names):
    """Slugs of stage-3/4 style arrays NAME=(a b c) -> {'a.php', ...}."""
    text = script.read_text()
    pages = set()
    for n in names:
        m = re.search(rf"^{n}=\((.*?)\)", text, re.S | re.M)
        assert m, f"{n} array missing in {script.name}"
        pages |= {s + ".php" for s in m.group(1).split()}
    return pages


def test_stage5_batches_match_the_codemod_commits():
    got = stage5_files()
    for batch, commit in (("B1", "c2ce933"), ("B2", "37c7b27"), ("B3", "c83f0ed")):
        assert sorted(got[batch]) == sorted(git_names("show", "--name-only", "--format=", commit)), batch
    assert [len(got[b]) for b in ("B1", "B2", "B3")] == [18, 3, 10]


def test_phase0_list_is_the_phase0_diff_minus_exclusions():
    files = listed(PHASE0)
    diff = set(git_names("diff", "--name-only", "916168b..749a479", "--", "website_download/"))
    assert set(files) == diff - FORBIDDEN
    assert len(files) == len(set(files))


def test_every_listed_file_exists_in_repo():
    for f in [x for v in stage5_files().values() for x in v] + listed(PHASE0):
        assert (WEB / f).is_file(), f


def test_no_script_uploads_forbidden_files():
    for f in [x for v in stage5_files().values() for x in v] + listed(PHASE0):
        assert f not in FORBIDDEN and Path(f).name not in {".htaccess", "htaccess", "sitemap.xml", "llms.txt"}, f
        assert f != "index.php", f


def test_each_page_ships_in_exactly_one_batch():
    s3 = shell_array_pages(OPS / "deploy-stage3-banner-pages.sh", ["X", "Y", "Z"])
    s4 = shell_array_pages(OPS / "deploy-stage4-double-h1-pages.sh", ["P", "Q", "R"])
    s5 = stage5_files()
    groups = [s3, s4, set(s5["B1"]), set(s5["B2"]), set(s5["B3"]), set(listed(PHASE0))]
    seen = {}
    for i, g in enumerate(groups):
        for f in g:
            assert f not in seen, f"{f} in two batches ({seen[f]} and {i})"
            seen[f] = i


def test_phase0_uploads_helpers_before_handlers_before_thank_you_and_includes():
    files = listed(PHASE0)
    pos = {f: i for i, f in enumerate(files)}
    for helper in ("include/helpers/phone.php", "include/helpers/form-gates.php"):
        for user in ("include/form-handler.php", "sendemail.php", "include/components/sidebar-enquiry.php",
                     "include/sidebar-cta.php", "course/index.php", "b-tech-colleges-under-IP-university.php"):
            assert pos[helper] < pos[user], (helper, user)
    assert pos["sendemail.php"] < pos["thank-you.php"]
    assert pos["include/form-handler.php"] < pos["thank-you.php"]
    assert pos["sendemail.php"] < pos["include/components/sidebar-enquiry.php"]


def test_phase0_header_records_owner_deploy_order():
    head = PHASE0.read_text().split("set -euo pipefail")[0]
    order = ["deploy-stage3-banner-pages.sh", "deploy-stage4-double-h1-pages.sh", "deploy-stage5-backlog-pages.sh",
             "deploy-phase0-fixes.sh", "patch-live-sitemap-phase0.sh", "patch-live-llms-phase0.sh"]
    idx = [head.index(s) for s in order]
    assert idx == sorted(idx)
    assert "GSC" in head and "--verify" in head


def test_phase0_verify_checks_app_js_and_thank_you():
    text = PHASE0.read_text()
    assert ".slice(0, 10)" in text and "assets/js/app.js" in text
    assert "thank-you.php?src=submit" in text and "form_submission" in text


def test_patch_scripts_pull_live_before_any_upload_and_default_to_dry_run():
    for script, name in ((SITEMAP_PATCH, "sitemap.xml"), (LLMS_PATCH, "llms.txt")):
        text = script.read_text()
        pull = text.index(f'"cat public_html/{name}"')
        upload = text.index("rsync")
        assert pull < upload, script.name
        assert 'MODE="${1:---dry-run}"' in text
        assert text.index('if [ "$MODE" != --apply ]') < upload


SITEMAP_FIXTURE = """<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<url>
<loc>https://ipu.co.in/</loc>
</url>
<url>
<loc>https://ipu.co.in/cuet-bba-admission-ipu.php</loc>
</url>
</urlset>
"""


def test_sitemap_patch_adds_only_missing_urls_offline(tmp_path):
    live = tmp_path / "sitemap.xml"; live.write_text(SITEMAP_FIXTURE)
    r = bash(SITEMAP_PATCH, env={"LIVE_SRC": str(live)})
    assert r.returncode == 0, r.stdout + r.stderr
    assert "adding 9 of 10" in r.stdout
    assert "DRY RUN" in r.stdout
    assert r.stdout.count("> <loc>https://ipu.co.in/") == 9
    assert "top-btech-colleges-ipu-comparison" not in r.stdout
    assert "> <loc>https://ipu.co.in/cuet-bba-admission-ipu.php" not in r.stdout
    assert live.read_text() == SITEMAP_FIXTURE      # source untouched


def test_sitemap_patch_refuses_apply_with_local_source(tmp_path):
    live = tmp_path / "sitemap.xml"; live.write_text(SITEMAP_FIXTURE)
    r = bash(SITEMAP_PATCH, "--apply", env={"LIVE_SRC": str(live)})
    assert r.returncode == 64


LLMS_FIXTURE = """# IPU.co.in
## MBA ADMISSION
Summary: MBA admission at IP University through CAT or CMAT score followed by centralized counselling. 2-year program with specializations in Finance, Marketing, HR, Operations. 600+ seats across affiliated colleges. Average placement: 15-20 LPA.

### MABS (Maharaja Agrasen Business School)
URL: https://ipu.co.in/mabs-admission.php
Location: Rohini, New Delhi
Courses: MBA | Seats: 120
Summary: MABS Rohini - IPU MBA college. Specializations in Finance, Marketing, HR.

### Other
Courses: MBA | Seats: 60

## NEWS
- https://ipu.co.in/news/x.php
"""


def test_llms_patch_applies_exactly_the_two_task7_edits_offline(tmp_path):
    live = tmp_path / "llms.txt"; live.write_text(LLMS_FIXTURE)
    r = bash(LLMS_PATCH, env={"LIVE_SRC": str(live)})
    assert r.returncode == 0, r.stdout + r.stderr
    assert "MBA placement line: replaced" in r.stdout and "MABS block: replaced" in r.stdout
    assert "> Courses: PGDM | Seats: 120" in r.stdout
    assert "Seats: 60" not in r.stdout                # other colleges untouched
    assert "DRY RUN" in r.stdout
    # the repo copy carries the same corrected text the patch writes
    repo = (WEB / "llms.txt").read_text()
    assert "Placements vary widely by college; see the top MBA colleges page for college-wise figures." in repo
    assert "Summary: MABS Rohini — PGDM (AICTE-approved) institute, not a GGSIPU MBA programme." in repo


def test_llms_patch_is_idempotent_and_stops_on_unexpected_shape(tmp_path):
    done = tmp_path / "done.txt"
    done.write_text((WEB / "llms.txt").read_text())
    r = bash(LLMS_PATCH, env={"LIVE_SRC": str(done)})
    assert r.returncode == 0 and "nothing to do" in r.stdout, r.stdout + r.stderr
    odd = tmp_path / "odd.txt"; odd.write_text("# IPU.co.in\nnothing relevant\n")
    r = bash(LLMS_PATCH, env={"LIVE_SRC": str(odd)})
    assert r.returncode != 0 and "STOP" in (r.stdout + r.stderr)


def test_rollback_restores_thank_you_first(tmp_path):
    bk = tmp_path / "bk"; (bk / "include").mkdir(parents=True)
    for f in ("a.php", "include/form-handler.php", "thank-you.php", "sendemail.php"):
        (bk / f).write_text("x")
    fake = tmp_path / "bin"; fake.mkdir()
    log = tmp_path / "rsync.log"
    (fake / "rsync").write_text(f'#!/bin/sh\necho "$@" >> {log}\n'); (fake / "rsync").chmod(0o755)
    r = bash(OPS / "rollback-stage1.sh", str(bk), env={"PATH": f"{fake}:{os.environ['PATH']}"})
    assert r.returncode == 0, r.stdout + r.stderr
    sent = [l.split()[-2] for l in log.read_text().splitlines()]
    assert sent[0] == "thank-you.php" and sorted(sent) == sorted(["a.php", "include/form-handler.php", "thank-you.php", "sendemail.php"])
