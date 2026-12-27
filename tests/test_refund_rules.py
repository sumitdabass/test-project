import re
from pathlib import Path

import pytest

WEB = Path(__file__).resolve().parents[1] / "website_download"
PAGES = ["IPU-Law-Admission", "barch-admission-ipu", "bca-admission-ipu", "mba-admission-ip-university",
         "mca-admission-ipu", "med-admission-ipu", "mtech-admission-ipu"]


@pytest.mark.parametrize("page", PAGES)
def test_page_uses_brochure_refund_rules_not_percentages(page):
    # owner OK 2026-12-27: the 2026-27 brochures print no refund percentages
    t = (WEB / f"{page}.php").read_text()
    assert t.count("components/refund-rules.php") == 1
    assert not re.search(r"within (15|30) days", t, re.I)


def test_no_percentages_in_shared_block():
    assert "%" not in (WEB / "include/components/refund-rules.php").read_text()


def test_mtech_fee_matches_pg_brochure_14_1_g():
    t = (WEB / "mtech-admission-ipu.php").read_text()
    assert 145200 + 20000 + 3000 + 500 + 10000 + 2000 == 180700 and 159720 + 33500 == 193220
    assert "Rs 1,80,700" in t and "Rs 1,93,220" in t
    for old in ("1,69,400", "2,04,900", "2,18,840"):
        assert old not in t


def test_med_and_bed_fees_match_official_sources():
    # PG brochure 2026-27 ch 14; B.Ed from the 6th SFRC order 14.07.2025 and the NCR fee notice. Owner OK 2026-12-27
    t = (WEB / "med-admission-ipu.php").read_text()
    assert 96800 + 35500 == 132300 and 106480 + 33500 == 139980
    for v in ("Rs 96,800", "Rs 1,32,300", "Rs 1,06,480", "Rs 1,39,980", "Rs 56,500 to Rs 98,100"):
        assert v in t, v
    for old in ("65,000", "80,000", "1,20,000"):
        assert old not in t, old


def test_med_is_not_claimed_at_affiliated_colleges():
    # 2026-27 brochure ch 13: M.Ed at USE (50) and M.Ed Spl. Edn. (ID) at NIEPID (7) only
    t = (WEB / "med-admission-ipu.php").read_text()
    assert "several affiliated" not in t and "Top M.Ed / B.Ed" not in t
    assert "NIEPID has 7 seats" in t
