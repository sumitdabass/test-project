"""Owner-approved content fixes (2026-11-28) layered on top of earlier pinned bases.

Tests that pin a page to an earlier commit apply these replacements to that base, so the
approved changes pass and any other change still fails."""
import re

USMS_FAQ_OLD = "USMS MBA fees are approximately Rs 1.5-2 lakh per year, making it one of the most affordable MBA options in Delhi."
USMS_FAQ_NEW = ("USMS MBA tuition was Rs 1,93,600 per year for 2026-27 (Rs 2,29,100 in year 1 including university charges), "
                "per the GGSIPU PG Brochure 2026-27. The 2027-28 fee will be notified by GGSIPU. It is one of the most affordable MBA options in Delhi.")

EDITS = {
    "mba-admission-ip-university.php": [
        ("USMS Fee Rs.1.93L/yr</title>", "USMS Fee Rs.1.93L (2026-27)</title>"),
    ],
    "mba-management-quota-ipu.php": [
        ("USMS, MAIT, MSIT MBA Guide", "USMS, MAIT, MSI MBA Guide"),
    ],
    "usms-admission.php": [
        ("lower fees (approximately Rs 1.5-2 lakh per year)",
         "lower fees (tuition Rs 1,93,600 per year in 2026-27 per the GGSIPU PG Brochure; 2027-28 fee to be notified)"),
        ("    <li><strong>GD/PI (if applicable)</strong> – Some years include group discussion and personal interview rounds.</li>\n", ""),
        ("Based on entrance exam score, GD/PI performance, and category.",
         "Through GGSIPU centralised counselling on entrance merit (CAT first, then CMAT, then GGSIPU CET, then CUET PG in the 2026 cycle) and category."),
        ("Government university fees, roughly Rs 1.5-2 lakh/year", "Government university fees: tuition Rs 1,93,600/year in 2026-27"),
        (USMS_FAQ_OLD, USMS_FAQ_NEW),
    ],
}


def apply(name, src):
    for old, new in EDITS.get(name, []):
        if old in src:
            src = src.replace(old, new)
    return src
