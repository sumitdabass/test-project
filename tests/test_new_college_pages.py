"""USMC, USHSS and IINTM pages (2026-12-28): numbers in the text match the official data files, and every list links to them."""
import json, re, subprocess
from pathlib import Path

import pytest

WEB = Path(__file__).resolve().parents[1] / "website_download"
CODE = "ob_start(); include 'include/components/official-tables.php'; ob_end_clean(); $o=[]; foreach(['usmc','ushss','iintm'] as $k){ $o[$k]=off_data()['colleges'][$k]; foreach(['jmc','eco','eng','bba'] as $c) if(isset(off_cut()[$c][$k])) $o[$k]['cut'][$c]=array_values(off_cut()[$c][$k])[0]; } echo json_encode($o);"
DATA = json.loads(subprocess.run(["php", "-r", CODE], cwd=WEB, capture_output=True, text=True, check=True).stdout)


def inr(v):
    s = str(v)
    return s if len(s) < 4 else (s[:-3] if len(s) < 6 else s[:-5] + "," + s[-5:-3]) + "," + s[-3:]


@pytest.mark.parametrize("key", ["usmc", "ushss", "iintm"])
def test_page_numbers_match_official_data(key):
    t = (WEB / f"{key}-admission.php").read_text()
    faqs = t[t.index("'faqs' =>"):]
    rec = DATA[key]
    assert rec["page"] == f"/{key}-admission.php"
    for code, seats in rec["seats"].items():
        assert re.search(rf"\b{(seats[0] or 0) + (seats[1] or 0)}\b", faqs), (code, seats)
        assert f"Rs. {inr(rec['fee'][code])}" in faqs, code
    for code, row in rec["cut"].items():
        for side in ("d", "o"):
            for r in (0, 2):
                assert re.search(rf"(?<![\d,]){inr(row[side][r][1])}(?![\d,])", faqs), (code, side, r)


def test_new_pages_are_linked_and_usmc_campus_is_right():
    for key in ("usmc", "ushss", "iintm"):
        for f in ("ipu-colleges-list.php", "api/agent-data.php", "llms.txt", "sitemap.xml"):
            # the colleges list builds its cards from the data file, so read the finished page
            text = subprocess.run(["php", f], cwd=WEB, capture_output=True, text=True).stdout if f == "ipu-colleges-list.php" else (WEB / f).read_text()
            assert f"{key}-admission.php" in text, (key, f)
    assert DATA["usmc"]["area"] == "East Delhi campus"
    for f in ("cuet-bjmc-admission-ipu.php", "guide-to-bjmc-colleges-under-ip-university.php"):
        assert not re.search(r"USMC[^.<]{0,80}Dwarka", (WEB / f).read_text()), f


def test_innovation_college_uses_its_full_name():
    # Owner, 2026-12-28: Institute of Innovation in Technology and Management, short name IITM, never "IINTM"
    for p in list(WEB.rglob("*.php")) + [WEB / "llms.txt"]:
        assert "IINTM" not in p.read_text(errors="replace"), p
    assert DATA["iintm"]["short"] == "Institute of Innovation in Technology and Management (IITM)"
