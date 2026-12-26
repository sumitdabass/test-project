import subprocess, sys, os
import owner_edits_20261226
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
    head = head[head.index("OWNER DEPLOY ORDER"):]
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



# --- Final-review I1/I2/C1/I4: deploy scripts upload only with --apply, only from the pinned ref ---------

FAKE_SSH = r"""#!/usr/bin/env python3
import os, subprocess, sys
open(os.environ["FAKE_LOG"], "a").write("SSH " + sys.argv[-1] + "\n")
if os.environ.get("FAKE_SSH_FAIL"): sys.exit(255)
sys.exit(subprocess.run(["sh", "-c", sys.argv[-1]], cwd=os.environ["FAKE_LIVE"]).returncode)
"""
FAKE_RSYNC = r"""#!/usr/bin/env python3
import os, shutil, sys
args = sys.argv[1:]
open(os.environ["FAKE_LOG"], "a").write("RSYNC cwd=" + os.getcwd() + " " + " ".join(args) + "\n")
files, i = [], 0
while i < len(args):
    a = args[i]
    if a == "-e": i += 2; continue
    if not a.startswith("-"): files.append(a)
    i += 1
dest = os.path.join(os.environ["FAKE_LIVE"], files.pop().split(":", 1)[1])
for f in files:
    os.makedirs(os.path.dirname(os.path.join(dest, f)), exist_ok=True)
    shutil.copy(f, os.path.join(dest, f))
"""
FAKE_CURL = r"""#!/usr/bin/env python3
import os, sys
args = sys.argv[1:]
url = next((a for a in args if a.startswith("http")), "")
open(os.environ["FAKE_LOG"], "a").write("CURL " + url + "\n")
if os.environ.get("FAKE_CURL_FAIL"): sys.exit(7)
body = ""
if url.rstrip("/").endswith("fake.invalid") and os.environ.get("FAKE_HOME"):
    body = open(os.environ["FAKE_HOME"]).read()
sys.stdout.write(body)
if "-w" in args: sys.stdout.write("\n200")
"""


def fake_env(tmp_path, live_files, home_html=None):
    """live_files: {path: bytes} placed under FAKE_LIVE/public_html."""
    bin_ = tmp_path / "bin"; bin_.mkdir()
    for name, src in (("ssh", FAKE_SSH), ("rsync", FAKE_RSYNC), ("curl", FAKE_CURL)):
        (bin_ / name).write_text(src); (bin_ / name).chmod(0o755)
    live = tmp_path / "live"; (live / "public_html").mkdir(parents=True)
    for f, data in live_files.items():
        (live / "public_html" / f).parent.mkdir(parents=True, exist_ok=True)
        (live / "public_html" / f).write_bytes(data)
    env = {"PATH": f"{bin_}:{os.environ['PATH']}", "HOME": str(tmp_path / "home"), "FAKE_LIVE": str(live),
           "FAKE_LOG": str(tmp_path / "log"), "SITE": "https://fake.invalid", "TMPDIR": str(tmp_path)}
    if home_html is not None:
        (tmp_path / "home.html").write_text(home_html); env["FAKE_HOME"] = str(tmp_path / "home.html")
    (tmp_path / "home").mkdir()
    return env, live / "public_html", tmp_path / "log"


def git_show(ref, f):
    return subprocess.run(["git", "show", f"{ref}:website_download/{f}"], capture_output=True, cwd=ROOT, check=True).stdout


def pinned(script, var):
    return re.search(rf'^{var}="([0-9a-f]{{40}})"', script.read_text(), re.M).group(1)


def log_lines(log, kind):
    return [l for l in (log.read_text().splitlines() if log.exists() else []) if l.startswith(kind)]


def test_scripts_pin_a_reviewed_ancestor_ref():
    for script, var in ((PHASE0, "PHASE0_REF"), (STAGE5, "STAGE5_REF")):
        ref = pinned(script, var)
        r = subprocess.run(["git", "merge-base", "--is-ancestor", ref, "HEAD"], cwd=ROOT)
        assert r.returncode == 0, f"{script.name}: {var} {ref} is not an ancestor of HEAD"
        text = script.read_text()
        assert "git -C \"$REPO\" archive" in text, script.name
        assert 'cd "$WEB"' not in text, f"{script.name} still uploads from the working tree"


def test_unknown_or_extra_modes_exit_64_without_touching_the_server(tmp_path):
    env, _, log = fake_env(tmp_path, {})
    for script, args in ((PHASE0, ["--verfy"]), (PHASE0, ["deploy"]), (PHASE0, ["--apply", "--now"]),
                         (PHASE0, ["--homepage", "--yes"]), (PHASE0, ["--homepage", "--apply", "junk"]), (STAGE5, ["B1", "--deploy"]), (STAGE5, ["B1", "deploy"]),
                         (STAGE5, ["B9", "--apply"]), (STAGE5, [])):
        r = bash(script, *args, env=env)
        assert r.returncode == 64, (script.name, args, r.stdout, r.stderr)
    assert not log.exists() or log.read_text() == ""


def _phase0_live_at_base():
    files = listed(PHASE0)
    new = {"include/helpers/phone.php", "include/helpers/form-gates.php"}
    return {f: git_show("916168b", f) for f in files if f not in new}


def test_phase0_dry_run_is_default_and_uploads_nothing(tmp_path):
    env, live, log = fake_env(tmp_path, _phase0_live_at_base())
    for args in ([], ["--dry-run"]):
        r = bash(PHASE0, *args, env=env)
        assert r.returncode == 0, r.stdout + r.stderr
        assert "DRY RUN" in r.stdout and "drift check passed" in r.stdout
        assert "include/helpers/form-gates.php" in r.stdout
    assert log_lines(log, "RSYNC") == []
    assert not (live / "include/helpers/form-gates.php").exists()


def test_phase0_apply_uploads_the_pinned_ref_not_the_working_tree(tmp_path):
    ref = pinned(PHASE0, "PHASE0_REF")
    env, live, log = fake_env(tmp_path, _phase0_live_at_base())
    r = bash(PHASE0, "--apply", env=env)
    rs = log_lines(log, "RSYNC")
    assert len(rs) == 6, r.stdout + r.stderr               # G1..G6
    for line in rs:
        cwd = line.split()[1][len("cwd="):]
        assert not cwd.startswith(str(WEB)), cwd             # staged from git archive, not website_download/
    for f in listed(PHASE0):
        assert (live / f).read_bytes() == git_show(ref, f), f
    assert "ROLLBACK" in r.stdout
    # a re-run after a (partial or full) upload is not stopped as drift
    r2 = bash(PHASE0, "--dry-run", env=env)
    assert r2.returncode == 0 and "already live at PHASE0_REF" in r2.stdout, r2.stdout + r2.stderr


def test_phase0_apply_prints_real_submit_check_on_success():
    text = PHASE0.read_text()
    block = text[text.index("post_deploy_manual_checks() {"):]
    block = block[:block.index("\nEOF")]
    for must in ("in the last 7 days", "family member", "ONE form_submission", "fired ONCE", "Reload"):
        assert must in block, must
    assert text.rindex("post_deploy_manual_checks") > text.index('if verify; then')


HOME_TITLE = "IPU (IP University) Admission 2026 – Colleges, Cutoff, Fees & Counselling"


def test_homepage_title_matches_decision_and_ref():
    decision = (ROOT / "seo/rechecks/2026-12-01/decision.md").read_text()
    assert f"- title: `{HOME_TITLE}`" in decision
    assert f"HOME_TITLE='{HOME_TITLE}'" in PHASE0.read_text()
    for ref in ("916168b", pinned(PHASE0, "PHASE0_REF")):
        assert f"<title>{HOME_TITLE}</title>" in git_show(ref, "index.php").decode()


def _homepage_live(phase0_live):
    ref = pinned(PHASE0, "PHASE0_REF")
    files = {"index.php": git_show("916168b", "index.php")}
    if phase0_live:
        for f in ("include/helpers/form-gates.php", "include/helpers/phone.php", "include/form-handler.php",
                  "sendemail.php", "assets/js/app.js", "include/base-footer.php"):
            files[f] = git_show(ref, f)
    return files


def test_homepage_refuses_until_the_1_dec_title_is_live(tmp_path):
    old = "<html><head><title>IPU Admission 2026 | IP University (GGSIPU) Counselling &amp; Management Seat Help</title>"
    env, live, log = fake_env(tmp_path, _homepage_live(True), home_html=old)
    r = bash(PHASE0, "--homepage", "--apply", env=env)
    assert r.returncode == 3 and "REFUSED" in r.stdout, r.stdout + r.stderr
    assert log_lines(log, "RSYNC") == []


def test_homepage_refuses_until_phase0_is_live(tmp_path):
    env, live, log = fake_env(tmp_path, _homepage_live(False), home_html=f"<title>{HOME_TITLE}</title>")
    r = bash(PHASE0, "--homepage", "--apply", env=env)
    assert r.returncode == 3 and "not live at" in r.stdout, r.stdout + r.stderr
    assert log_lines(log, "RSYNC") == []


def test_homepage_dry_run_then_apply_ships_ref_index(tmp_path):
    ref = pinned(PHASE0, "PHASE0_REF")
    env, live, log = fake_env(tmp_path, _homepage_live(True), home_html=f"<title>{HOME_TITLE.replace('&', '&amp;')}</title>")
    r = bash(PHASE0, "--homepage", env=env)
    assert r.returncode == 0 and "DRY RUN" in r.stdout, r.stdout + r.stderr
    assert log_lines(log, "RSYNC") == []
    bash(PHASE0, "--homepage", "--apply", env=env)       # post-upload checks fail against the fake site; upload happened
    rs = log_lines(log, "RSYNC")
    assert len(rs) == 1 and " index.php " in rs[0] and not rs[0].split()[1][4:].startswith(str(WEB))
    assert (live / "index.php").read_bytes() == git_show(ref, "index.php")


def test_stage5_dry_run_default_and_apply_from_ref(tmp_path):
    ref = pinned(STAGE5, "STAGE5_REF")
    pages = listed(STAGE5, "B2")
    env, live, log = fake_env(tmp_path, {p: git_show("37c7b27~1", p) for p in pages})
    r = bash(STAGE5, "B2", env=env)
    assert r.returncode == 0 and "DRY RUN" in r.stdout, r.stdout + r.stderr
    assert log_lines(log, "RSYNC") == []
    bash(STAGE5, "B2", "--apply", env=env)
    rs = log_lines(log, "RSYNC")
    assert len(rs) == 1 and not rs[0].split()[1][4:].startswith(str(WEB))
    for p in pages:
        assert (live / p).read_bytes() == git_show(ref, p), p
    r2 = bash(STAGE5, "B2", "--drift", env=env)
    assert r2.returncode == 0 and "already live at STAGE5_REF" in r2.stdout


def test_runbook_mandatory_real_submit_and_safe_call_switch_order():
    rb = (OPS / "gtm-ads-runbook-phase0.md").read_text()
    g1 = rb[rb.index("## G1."):rb.index("## G2.")]
    assert "After the Phase 0 deploy, mandatory" in g1 and "not used on the site in the last 7 days" in g1
    assert "blocked as a duplicate for 7 days" in g1
    g3 = rb[rb.index("## G3."):rb.index("## G4.")]
    assert g3.index("phone_clicks` (plural)? If it is **Primary**") < g3.index("**Pause**")
    g5 = rb[rb.index("### Option 1"):rb.index("### Option 2")]
    assert g5.index("set it to **Secondary**") < g5.index("**Unpause**")



def test_unreachable_live_is_refused_loudly(tmp_path):
    env, live, log = fake_env(tmp_path, _phase0_live_at_base(), home_html=f"<title>{HOME_TITLE}</title>")
    for script, args, extra in ((PHASE0, ["--dry-run"], {"FAKE_SSH_FAIL": "1"}),
                                (PHASE0, ["--homepage"], {"FAKE_CURL_FAIL": "1"}),
                                (PHASE0, ["--homepage"], {"FAKE_SSH_FAIL": "1"}),
                                (STAGE5, ["B2", "--dry-run"], {"FAKE_SSH_FAIL": "1"})):
        r = bash(script, *args, env={**env, **extra})
        assert r.returncode != 0 and "REFUSED: could not reach live" in r.stdout, (script.name, args, r.stdout, r.stderr)
    assert log_lines(log, "RSYNC") == []


# --- Season Phase 1 (MBA/PGDM): deploy-phase1-mba.sh + patch-live-sitemap-phase1.sh -------------------------------

PHASE1 = OPS / "deploy-phase1-mba.sh"
SITEMAP1 = OPS / "patch-live-sitemap-phase1.sh"
P1_BATCHES = ("I", "W1", "M", "N", "L")
P1_BASE = "e3056b1"
P1_EXCLUDED = {"index.php", "sitemap.xml", "llms.txt", ".htaccess"}


def p1_batches():
    return {b: listed(PHASE1, b) for b in P1_BATCHES}


def test_phase1_pins_a5a9f72_and_website_unchanged_since():
    ref = pinned(PHASE1, "PHASE1_REF")
    assert ref.startswith("a5a9f72")   # final-review fix wave e36bc34 + owner-approved W1 fixes 2026-11-28
    # the bump from e36bc34 changes only the 3 owner-approved W1 pages
    assert git_names("diff", "--name-only", "e36bc34", ref, "--", "website_download/") == [
        "mba-admission-ip-university.php", "mba-management-quota-ipu.php",
        "usms-admission.php"]
    assert subprocess.run(["git", "merge-base", "--is-ancestor", ref, "HEAD"], cwd=ROOT).returncode == 0
    # the pinned ref is the latest website_download/ state: nothing newer is silently left behind, except the MABS
    # merge (Option C, owner 2026-11-28), which ships separately through deploy-mabs-merge.sh after W1
    mabs_merge = {"maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php", "don-bosco-admission.php",
                  "ndim-admission.php", "sgtbimit-admission.php", "api/agent-data.php", ".htaccess", "llms.txt", "sitemap.xml"}
    # shipped by hand to the new host on 2026-12-26: lead Sheet switch, then the owner's MBA list/percentile edits
    lead_sheet = {"sendemail.php", "include/form-handler.php", "include/helpers/lead-sheet.php", "include/base-footer.php",
                  "include/templates/paid-lander.php"}
    assert set(git_names("diff", "--name-only", ref, "HEAD", "--", "website_download/")) <= mabs_merge | lead_sheet | owner_edits_20261226.FILES | {"lp/pgdm-admission.php"}


def test_phase1_batches_are_the_phase1_diff_minus_exclusions_each_file_once():
    got = p1_batches()
    flat = [f for b in P1_BATCHES for f in got[b]]
    assert len(flat) == len(set(flat)), "a file is in two Phase 1 batches"
    diff = set(git_names("diff", "--name-only", "de87a83.." + pinned(PHASE1, "PHASE1_REF"), "--", "website_download/"))
    assert set(flat) == diff - P1_EXCLUDED
    assert listed(PHASE1, "ALL") == got["I"] + got["N"] + got["W1"] + got["M"] + got["L"]


def test_phase1_files_exist_at_the_pinned_ref_and_no_excluded_file_is_listed():
    ref = pinned(PHASE1, "PHASE1_REF")
    for f in listed(PHASE1, "ALL"):
        assert subprocess.run(["git", "cat-file", "-e", f"{ref}:website_download/{f}"], cwd=ROOT).returncode == 0, f
        assert f not in P1_EXCLUDED and f not in {"AI_AGENT_README.md"}, f
        assert not (Path(f).name == ".htaccess" and f != "lp/.htaccess"), f


def test_phase1_batch_contents():
    got = p1_batches()
    assert len(got["W1"]) == 6 and set(got["W1"]) == set(git_names("show", "--name-only", "--format=", "2bbe1c4"))
    assert set(got["M"]) == {"mait-admission.php"}   # msit-admission.php is back to e3056b1 (MBA cards removed)
    assert "msit-admission.php" not in listed(PHASE1, "ALL")
    assert got["N"][-1] == "blog.php" and len(got["N"]) == 8
    assert all(f.startswith("lp/") or f == "include/templates/paid-lander.php" for f in got["L"])
    assert "lp/.htaccess" in got["L"]


def test_phase1_dependency_order():
    files = listed(PHASE1, "ALL")
    pos = {f: i for i, f in enumerate(files)}
    form_users = ["sendemail.php", "include/form-handler.php", "include/components/sidebar-enquiry.php",
                  "include/sidebar-cta.php", "b-tech-colleges-under-IP-university.php", "course/index.php",
                  "include/templates/paid-lander.php"] + [f for f in files if f.startswith("lp/")]
    for u in form_users:
        assert pos["include/helpers/tracking.php"] < pos[u], u
    for h in ("sendemail.php", "include/form-handler.php"):
        assert pos[h] < pos["thank-you.php"] < pos["assets/js/app.js"] < pos["include/base-footer.php"]
    for partial in ("sticky-cta-css", "sticky-cta", "cta-listener"):
        assert pos[f"include/components/{partial}.php"] < pos["include/base-nav.php"]
    for data in ("include/data/mba-2026-official.php", "include/components/mba-tables.php"):
        assert pos[data] < pos["mba-admission-ip-university.php"]
    # new pages before the pages that link them (blog.php, the MBA hub, the MABS page)
    for new in ("mba-vs-pgdm.php", "usms-vs-mait-vs-msi-mba.php"):
        for linker in ("blog.php", "mba-admission-ip-university.php",
                       "maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php"):
            assert pos[new] < pos[linker], (new, linker)
    # lp/ last; template, then lp/.htaccess (noindex header), then the landers
    lp = [f for f in files if f.startswith("lp/")]
    assert files[-len(lp):] == lp and lp[0] == "lp/.htaccess"
    assert pos["include/templates/paid-lander.php"] < pos["lp/.htaccess"]


def test_phase1_header_records_owner_order_and_verify_checks():
    text = PHASE1.read_text()
    head = text.split("set -euo pipefail")[0]
    assert "GSC" in head and "patch-live-sitemap-phase1.sh" in head and "24 Dec" in head
    for needle in ("noindex", "x-robots-tag", "app.js?v=$APPJS_V", "cta_src: src", 'name="gclid"', "<form[ >]", "<h1[ >]"):
        assert needle in text.lower() or needle in text, needle
    assert 'APPJS_V="20261129"' in text
    lander = text[text.index("lander() {"):text.index("case \"$BATCH\" in", text.index("lander() {"))]
    assert "^cache-control:" in lander and "private|no-store" in lander
    assert 'git -C "$REPO" archive' in text and 'cd "$WEB"' not in text


def test_phase1_unknown_or_extra_args_exit_64_without_touching_the_server(tmp_path):
    env, _, log = fake_env(tmp_path, {})
    for args in ([], ["--apply"], ["B1"], ["W1", "--deploy"], ["W1", "deploy"], ["I", "--apply", "--now"],
                 ["ALL", "--apply"], ["ALL"], ["L", "--verfy"]):
        r = bash(PHASE1, *args, env=env)
        assert r.returncode == 64, (args, r.stdout, r.stderr)
    assert not log.exists() or log.read_text() == ""


def _p1_live(*live_batches):
    """Live after Phase 0 (P1_BASE); batches named are already at PHASE1_REF."""
    ref = pinned(PHASE1, "PHASE1_REF")
    live = {f: git_show(P1_BASE, f) for f in ("include/helpers/phone.php", "include/helpers/form-gates.php")}
    for b in P1_BATCHES:
        for f in listed(PHASE1, b):
            if b in live_batches:
                live[f] = git_show(ref, f)
            elif subprocess.run(["git", "cat-file", "-e", f"{P1_BASE}:website_download/{f}"], cwd=ROOT).returncode == 0:
                live[f] = git_show(P1_BASE, f)
    return live


def test_phase1_dry_run_is_default_and_uploads_nothing(tmp_path):
    env, live, log = fake_env(tmp_path, _p1_live())
    for args in (["I"], ["I", "--dry-run"]):
        r = bash(PHASE1, *args, env=env)
        assert r.returncode == 0, r.stdout + r.stderr
        assert "DRY RUN" in r.stdout and "drift check passed" in r.stdout and "include/helpers/tracking.php" in r.stdout
    assert log_lines(log, "RSYNC") == []
    assert not (live / "include/helpers/tracking.php").exists()


def test_phase1_refuses_without_phase0_or_batch_prerequisites(tmp_path):
    no_p0 = _p1_live(); del no_p0["include/helpers/form-gates.php"]
    env, _, log = fake_env(tmp_path, no_p0)
    r = bash(PHASE1, "I", "--apply", env=env)
    assert r.returncode == 3 and "Phase 0 is not live" in r.stdout, r.stdout + r.stderr
    for batch, need in (("N", "batch I is not live"), ("M", "batch I is not live")):
        r = bash(PHASE1, batch, "--apply", env=env)
        assert r.returncode == 3, (batch, r.stdout)
    assert log_lines(log, "RSYNC") == []


def test_phase1_w1_and_l_require_n_live(tmp_path):
    env, _, log = fake_env(tmp_path, _p1_live("I"))
    for batch in ("W1", "L"):
        r = bash(PHASE1, batch, "--apply", env=env)
        assert r.returncode == 3 and "batch N is not live" in r.stdout, (batch, r.stdout + r.stderr)
    r = bash(PHASE1, "M", "--dry-run", env=env)
    assert r.returncode == 0 and "batch I live" in r.stdout, r.stdout + r.stderr
    assert log_lines(log, "RSYNC") == []


def test_phase1_drift_stops_on_unexpected_live_content(tmp_path):
    live = _p1_live("I"); live["mait-admission.php"] = b"<?php // edited on the server\n"
    env, _, log = fake_env(tmp_path, live)
    r = bash(PHASE1, "M", "--apply", env=env)
    assert r.returncode == 2 and "DRIFT in mait-admission.php" in r.stdout, r.stdout + r.stderr
    assert log_lines(log, "RSYNC") == []


def test_phase1_apply_uploads_the_pinned_ref_in_order_including_lp_htaccess(tmp_path):
    ref = pinned(PHASE1, "PHASE1_REF")
    env, live, log = fake_env(tmp_path, _p1_live("I", "N"))
    r = bash(PHASE1, "L", "--apply", env=env)          # verify fails against the fake site; the upload happened
    rs = log_lines(log, "RSYNC")
    assert len(rs) == 3, r.stdout + r.stderr          # L1, L2, L3
    assert "lp/.htaccess" in rs[1] and "lp/mba-admission.php" in rs[2]
    for line in rs:
        assert not line.split()[1][len("cwd="):].startswith(str(WEB))
    for f in listed(PHASE1, "L"):
        assert (live / f).read_bytes() == git_show(ref, f), f
    assert "ROLLBACK" in r.stdout and "rm -f" in r.stdout
    r2 = bash(PHASE1, "L", "--dry-run", env=env)       # re-runnable after a full or partial upload
    assert r2.returncode == 0 and "already live at PHASE1_REF" in r2.stdout, r2.stdout + r2.stderr


def test_phase1_unreachable_live_is_refused_loudly(tmp_path):
    env, _, log = fake_env(tmp_path, _p1_live())
    for batch in ("I", "W1"):
        r = bash(PHASE1, batch, "--dry-run", env={**env, "FAKE_SSH_FAIL": "1"})
        assert r.returncode == 4 and "REFUSED: could not reach live" in r.stdout, (batch, r.stdout, r.stderr)
    r = bash(SITEMAP1, env={**env, "FAKE_SSH_FAIL": "1"})
    assert r.returncode == 4 and "REFUSED: could not reach live" in r.stdout, r.stdout + r.stderr
    assert log_lines(log, "RSYNC") == []


def test_phase1_sitemap_patch_adds_only_missing_and_never_lp(tmp_path):
    text = SITEMAP1.read_text()
    urls = re.search(r"^URLS=\((.*?)\)", text, re.S | re.M).group(1).split()
    assert sorted(urls) == sorted([
        "maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php", "mba-vs-pgdm.php",
        "low-cat-score-mba-options-delhi.php", "is-cat-compulsory-for-ipu-mba.php", "ipu-mba-through-cuet-pg.php",
        "ipu-mba-counselling-rounds-explained.php", "ipu-mba-application-form-guide.php", "usms-vs-mait-vs-msi-mba.php"])
    assert not any("lp/" in u for u in urls)
    assert "CI TRAP" in text.split("set -euo pipefail")[0]
    fixture = SITEMAP_FIXTURE.replace("cuet-bba-admission-ipu.php", "mba-vs-pgdm.php")
    live = tmp_path / "sitemap.xml"; live.write_text(fixture)
    r = bash(SITEMAP1, env={"LIVE_SRC": str(live)})
    assert r.returncode == 0, r.stdout + r.stderr
    assert "adding 7 of 8" in r.stdout and "DRY RUN" in r.stdout
    assert r.stdout.count("> <loc>https://ipu.co.in/") == 7 and "/lp/" not in r.stdout.replace("/lp/ ", "")
    assert live.read_text() == fixture
    assert bash(SITEMAP1, "--apply", env={"LIVE_SRC": str(live)}).returncode == 64
    assert bash(SITEMAP1, "--go", env={"LIVE_SRC": str(live)}).returncode == 64
    pull = text.index('"cat public_html/sitemap.xml"'); assert pull < text.index("rsync")
    assert text.index('if [ "$MODE" != --apply ]') < text.index("rsync")


def test_phase1_recheck_decision_records_terms_controls_dates_and_revert_refs():
    d = (ROOT / "seo" / "rechecks" / "2026-12-wave1" / "decision.md").read_text()
    for term in ("ipu mba counselling 2026", "ipu mba", "ipu mba fees", "usms ipu", "top 10 mba colleges of ip university"):
        assert f"`{term}`" in d, term
    assert "+7" in d and "+14" in d
    for ctrl in ("GGSIPU-counselling-for-B-Tech-admission.php", "ipu-bba-cutoff.php"):
        assert ctrl in d
    for f in listed(PHASE1, "W1"):
        assert f in d, f
    assert "git show e3056b1:website_download/" in d


def test_stage3_and_stage4_upload_the_pinned_ref_not_phase1_working_tree(tmp_path):
    for script, var in ((OPS / "deploy-stage3-banner-pages.sh", "STAGE3_REF"), (OPS / "deploy-stage4-double-h1-pages.sh", "STAGE4_REF")):
        text = script.read_text()
        assert pinned(script, var) == "e3056b1f72747f4e386eebcd6257fd648b33e2a2", script.name
        assert 'git -C "$REPO" archive' in text and 'cd "$WEB"' not in text, script.name
    # stage 3 Y carries ipu-mba-cutoff-2025.php, whose Phase 1 version needs Phase 1 includes: it must ship at e3056b1
    s3 = OPS / "deploy-stage3-banner-pages.sh"
    pages = sorted(shell_array_pages(s3, ["Y"]))
    env, live, log = fake_env(tmp_path, {p: git_show("4adbeac~1", p) for p in pages})
    bash(s3, "Y", "--apply", env=env)                   # verify fails against the fake site; the upload happened
    assert len(log_lines(log, "RSYNC")) == 1
    for p in pages:
        assert (live / p).read_bytes() == git_show("e3056b1", p), p


def test_phase1_accepts_only_the_recorded_top_mba_drift(tmp_path):
    live = _p1_live("I", "N")
    base = git_show(P1_BASE, "top-mba-colleges-ipu.php").decode()
    line = next(l for l in base.splitlines(keepends=True) if "'url' => '/mba-management-quota-ipu.php'" in l)
    live["top-mba-colleges-ipu.php"] = base.replace(line, "", 1).encode()
    env, _, log = fake_env(tmp_path, live)
    r = bash(PHASE1, "W1", "--dry-run", env=env)
    assert r.returncode == 0 and "known drift accepted: top-mba-colleges-ipu.php" in r.stdout, r.stdout + r.stderr
    live["top-mba-colleges-ipu.php"] = base.replace(line, "", 1).encode() + b"<!-- other -->\n"
    (tmp_path / "b").mkdir(); env2, _, _ = fake_env(tmp_path / "b", live)
    r = bash(PHASE1, "W1", "--dry-run", env=env2)
    assert r.returncode == 2 and "DRIFT in top-mba-colleges-ipu.php" in r.stdout, r.stdout + r.stderr


def test_stage3_and_stage4_default_to_dry_run_and_reject_unknown_args(tmp_path):
    """Owner idiom is <batch> --dry-run then <batch> --apply: only --apply may upload."""
    for script, batch, base_ref in ((OPS / "deploy-stage3-banner-pages.sh", "Y", "4adbeac~1"),
                                    (OPS / "deploy-stage4-double-h1-pages.sh", "P", "bcd0758~1")):
        pages = sorted(shell_array_pages(script, [batch]))
        d = tmp_path / script.stem; d.mkdir()
        env, live, log = fake_env(d, {p: git_show(base_ref, p) for p in pages})
        for args in ([batch], [batch, "--dry-run"]):
            r = bash(script, *args, env=env)
            assert r.returncode == 0, (script.name, args, r.stdout + r.stderr)
            assert "DRY RUN" in r.stdout and "Nothing was uploaded" in r.stdout, (script.name, args, r.stdout)
        for args in ([batch, "deploy"], [batch, "--deploy"], [batch, "--aply"], [batch, "--apply", "--now"], []):
            r = bash(script, *args, env=env)
            assert r.returncode == 64, (script.name, args, r.stdout + r.stderr)
        assert log_lines(log, "RSYNC") == [], script.name
        for p in pages:
            assert (live / p).read_bytes() == git_show(base_ref, p), (script.name, p)
        assert "--verify" in script.read_text() and '"$MODE" = "--verify"' in script.read_text()


def test_phase0_owner_order_uses_dry_run_then_apply_for_stage3_and_stage4():
    head = PHASE0.read_text().split("set -euo pipefail")[0]
    assert "deploy-stage3-banner-pages.sh   X --dry-run, then X --apply" in head
    assert "deploy-stage4-double-h1-pages.sh P --dry-run, then P --apply" in head


# --- MABS consolidation, Option C (owner 2026-11-28): deploy-mabs-merge.sh + patch-live-sitemap-mabs.sh -----------

MABS = OPS / "deploy-mabs-merge.sh"
SITEMAP_MABS = OPS / "patch-live-sitemap-mabs.sh"
MABS_LEGACY = "maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php"
MABS_PAGES = [MABS_LEGACY, "don-bosco-admission.php", "ndim-admission.php", "sgtbimit-admission.php",
              "api/agent-data.php", "mabs-admission.php"]
MABS_RULE = f"RewriteRule ^mabs-admission\\.php$ /{MABS_LEGACY} [L,R=301]"
LIVE_HTACCESS = ("RewriteEngine On\n# live-only line (e.g. a header block the repo does not have)\n"
                 "RewriteRule ^ipu-mba-admission-2026\\.php$ /mba-admission-ip-university.php [L,R=301]\n"
                 "RewriteRule ^mait-delhi\\.php$ /mait-admission.php [L,R=301]\n")


def _mabs_live(w1_live=True, pages_ref=None):
    """Live with Phase 1 W1 at PHASE1_REF (or at e3056b1 when w1_live is False); MABS pages at PHASE1_REF."""
    p1 = pinned(PHASE1, "PHASE1_REF")
    live = {f: git_show(p1 if w1_live else P1_BASE, f) for f in listed(PHASE1, "W1")}
    for f in MABS_PAGES:
        live[f] = git_show(pages_ref or p1, f) if (f != MABS_LEGACY or w1_live) else live[f]
    live[".htaccess"] = LIVE_HTACCESS.encode()
    return live


def test_mabs_pins_the_merge_commit_and_lists_the_files():
    ref = pinned(MABS, "MABS_REF")
    assert subprocess.run(["git", "merge-base", "--is-ancestor", ref, "HEAD"], cwd=ROOT).returncode == 0
    # the pin carries the latest state of every shipped page, apart from the owner's 2026-12-26 edits (shipped by hand)
    assert set(git_names("diff", "--name-only", ref, "HEAD", "--", "website_download/")) & set(MABS_PAGES) <= owner_edits_20261226.FILES
    assert git_show(ref, MABS_LEGACY).count(b"MABS PGDM at a glance") == 1
    assert listed(MABS) == MABS_PAGES + [".htaccess"]
    text = MABS.read_text()
    head = text.split("set -euo pipefail")[0]
    assert 'git -C "$REPO" archive' in text and 'cd "$WEB"' not in text
    assert "patch-live-sitemap-mabs.sh" in head and "merge to main" in head and "rollback-stage1.sh" in head
    assert "PHASE1_REF" in head and "W1" in head


def test_mabs_unknown_or_extra_args_exit_64_without_touching_the_server(tmp_path):
    env, _, log = fake_env(tmp_path, {})
    for args in (["--deploy"], ["apply"], ["--apply", "--now"], ["W1"], ["--verfy"], ["--dry-run", "x"]):
        r = bash(MABS, *args, env=env)
        assert r.returncode == 64, (args, r.stdout, r.stderr)
    assert not log.exists() or log.read_text() == ""


def test_mabs_dry_run_is_default_shows_one_htaccess_line_and_uploads_nothing(tmp_path):
    env, live, log = fake_env(tmp_path, _mabs_live())
    for args in ([], ["--dry-run"]):
        r = bash(MABS, *args, env=env)
        assert r.returncode == 0, r.stdout + r.stderr
        assert "batch W1 live at PHASE1_REF" in r.stdout and "drift check passed (6 pages)" in r.stdout
        assert "DRY RUN" in r.stdout and f"> {MABS_RULE}" in r.stdout and r.stdout.count("\n> ") == 1
    assert log_lines(log, "RSYNC") == []
    assert (live / ".htaccess").read_text() == LIVE_HTACCESS


def test_mabs_refuses_unless_phase1_w1_is_live(tmp_path):
    env, _, log = fake_env(tmp_path, _mabs_live(w1_live=False))
    for mode in ("--dry-run", "--apply"):
        r = bash(MABS, mode, env=env)
        assert r.returncode == 3 and "Phase 1 batch W1 is not live" in r.stdout, r.stdout + r.stderr
    assert log_lines(log, "RSYNC") == []


def test_mabs_drift_stops_on_unexpected_live_content(tmp_path):
    live = _mabs_live(); live["ndim-admission.php"] = b"<?php // edited on the server\n"
    env, _, log = fake_env(tmp_path, live)
    r = bash(MABS, "--apply", env=env)
    assert r.returncode == 2 and "DRIFT in ndim-admission.php" in r.stdout, r.stdout + r.stderr
    assert log_lines(log, "RSYNC") == []


def test_mabs_htaccess_stops_without_a_single_anchor_or_on_a_foreign_rule(tmp_path):
    for i, ht in enumerate(("RewriteEngine On\n", LIVE_HTACCESS * 2,
                            LIVE_HTACCESS + "RewriteRule ^mabs-admission\\.php$ /elsewhere.php [L,R=301]\n")):
        live = _mabs_live(); live[".htaccess"] = ht.encode()
        (tmp_path / str(i)).mkdir(); env, _, log = fake_env(tmp_path / str(i), live)
        r = bash(MABS, "--apply", env=env)
        assert r.returncode != 0 and "STOP" in (r.stdout + r.stderr), (i, r.stdout, r.stderr)
        assert log_lines(log, "RSYNC") == []


def test_mabs_apply_uploads_the_pinned_ref_then_one_htaccess_line_and_is_rerunnable(tmp_path):
    ref = pinned(MABS, "MABS_REF")
    env, live, log = fake_env(tmp_path, _mabs_live())
    r = bash(MABS, "--apply", env=env)                  # verify fails against the fake site; the upload happened
    rs = log_lines(log, "RSYNC")
    assert len(rs) == 7, r.stdout + r.stderr
    assert MABS_LEGACY in rs[0] and ".htaccess" in rs[-1]
    for line in rs:
        assert not line.split()[1][len("cwd="):].startswith(str(WEB))
    for f in MABS_PAGES:
        assert (live / f).read_bytes() == git_show(ref, f), f
    ht = (live / ".htaccess").read_text().splitlines()
    assert ht == LIVE_HTACCESS.splitlines()[:3] + [MABS_RULE] + LIVE_HTACCESS.splitlines()[3:]
    assert "ROLLBACK" in r.stdout and "VERIFY FAILED" in r.stdout
    bk = next((tmp_path / "home" / "ipu-prod-backups").glob("mabs-merge-*"))
    assert (bk / ".htaccess").read_text() == LIVE_HTACCESS and (bk / MABS_LEGACY).is_file()
    r2 = bash(MABS, "--dry-run", env=env)
    assert r2.returncode == 0 and "already live at MABS_REF" in r2.stdout and "rule already live" in r2.stdout, r2.stdout + r2.stderr
    # a re-run --apply (everything already merged) still backs up the PRE-merge state, so its rollback works
    import time; time.sleep(1.1)
    r3 = bash(MABS, "--apply", env=env)
    bks = sorted((tmp_path / "home" / "ipu-prod-backups").glob("mabs-merge-*"))
    assert len(bks) == 2, r3.stdout + r3.stderr
    p1 = pinned(PHASE1, "PHASE1_REF")
    for f in MABS_PAGES:
        assert (bks[-1] / f).read_bytes() == git_show(p1, f), f
    assert (bks[-1] / ".htaccess").read_text() == LIVE_HTACCESS


def test_mabs_verify_checks_the_301_with_curl():
    text = MABS.read_text()
    v = text[text.index("verify() {"):text.index('if [ "$MODE" = "--verify" ]')]
    assert "curl" in v and "%{http_code} %{redirect_url}" in v and '"$code" = 301' in v and '"$SITE/$LEGACY"' in v


def test_mabs_unreachable_live_is_refused_loudly(tmp_path):
    env, _, log = fake_env(tmp_path, _mabs_live())
    r = bash(MABS, "--dry-run", env={**env, "FAKE_SSH_FAIL": "1"})
    assert r.returncode == 4 and "REFUSED: could not reach live" in r.stdout, r.stdout + r.stderr
    assert log_lines(log, "RSYNC") == []


def test_mabs_sitemap_patch_swaps_the_url_offline(tmp_path):
    fixture = SITEMAP_FIXTURE.replace("cuet-bba-admission-ipu.php", "mabs-admission.php")
    live = tmp_path / "sitemap.xml"; live.write_text(fixture)
    r = bash(SITEMAP_MABS, env={"LIVE_SRC": str(live)})
    assert r.returncode == 0, r.stdout + r.stderr
    assert "removed 1 <url> for mabs-admission.php" in r.stdout and f"added {MABS_LEGACY}" in r.stdout and "DRY RUN" in r.stdout
    assert "< <loc>https://ipu.co.in/mabs-admission.php</loc>" in r.stdout
    assert live.read_text() == fixture
    done = tmp_path / "done.xml"; done.write_text((WEB / "sitemap.xml").read_text())
    r = bash(SITEMAP_MABS, env={"LIVE_SRC": str(done)})
    assert r.returncode == 0 and "nothing to do" in r.stdout, r.stdout + r.stderr
    assert bash(SITEMAP_MABS, "--apply", env={"LIVE_SRC": str(live)}).returncode == 64
    assert bash(SITEMAP_MABS, "--go", env={"LIVE_SRC": str(live)}).returncode == 64
    text = SITEMAP_MABS.read_text()
    assert text.index('"cat public_html/sitemap.xml"') < text.index("rsync")
    assert text.index('if [ "$MODE" != --apply ]') < text.index("rsync")
