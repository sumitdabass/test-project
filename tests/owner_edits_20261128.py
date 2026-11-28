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


# MABS legacy PGDM page (owner "ok" 2026-11-28, second round): unsourced placement claims replaced by the
# institute's published figures (mabs.ac.in/placements, PGDM 2024-26 batch); the official fee added to the merged block.
MABS_LEGACY = "maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php"
MABS_FEE_OLD = "Fees are not listed here: confirm the current fee with MABS.</p>"
MABS_FEE_NEW = ('Programme fee for the PGDM 2027-29 batch: Rs 8,90,000 for two years, with hostel charged separately; '
                'application fee Rs 1,200 (source: <a href="https://mabs.ac.in/admissions" target="_blank" rel="noopener">'
                'mabs.ac.in/admissions</a>, checked 28 Nov 2026).</p>')
EDITS[MABS_LEGACY] = [
    ('''                            <li><strong>Minimum Package:</strong> ₹5 LPA</li>
                            <li><strong>Average Package:</strong> ₹8 LPA</li>
                            <li><strong>Highest Package:</strong> ₹15 LPA</li>
                            <li><strong>Highest Offer:</strong> ₹22 LPA</li>''',
     '''                            <li><strong>Placement rate:</strong> 90.4% (76 of 84 students seeking placement)</li>
                            <li><strong>Average Package:</strong> ₹8.05 LPA</li>
                            <li><strong>Median Package:</strong> ₹7.1 LPA</li>
                            <li><strong>Highest Package:</strong> ₹13.96 LPA</li>'''),
    ('''                        These numbers are exceptionally strong for a first placement batch and validate
                        the institute’s academic and training framework.''',
     '''                        Figures for the PGDM 2024-26 batch as published by the MABS Corporate Resource Centre
                        (source: <a href="https://mabs.ac.in/placements/" target="_blank" rel="noopener">mabs.ac.in/placements</a>, checked 28 Nov 2026).'''),
    ('''                        <li>Consistent top placements for 3+ years</li>
                        <li>Highest recorded package: ₹1.2 Crore</li>
                        <li>Regular recruitment by global MNCs</li>''',
     '''                        <li>MABS was founded in 2023 by MATES, the society that also runs MAIT and MAIMS (educational legacy since 1998)</li>
                        <li>MABS lists 200+ recruitment partners, including EY, PwC, Grant Thornton, Accenture, Amazon and ICICI Bank</li>'''),
    ("                    Yes, including Google, Amazon, Meta, and leading MNCs.</p>",
     "                    MABS lists 200+ recruitment partners on its placements page, including EY, PwC, Grant Thornton, Accenture, Amazon and ICICI Bank.</p>"),
    (MABS_FEE_OLD, MABS_FEE_NEW),
]


def revert(name, src):
    for old, new in EDITS.get(name, []):
        if new in src:
            src = src.replace(new, old)
    return src
