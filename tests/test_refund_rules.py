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
