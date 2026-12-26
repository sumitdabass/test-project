"""Owner-approved edits (2026-12-26): MAIMS/JIMS out of the MBA lists, unsourced percentiles removed, repeat enquiries.

Tests that pin a page to an older commit use APPROVED_REF for these pages, so later unapproved changes still fail."""
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
APPROVED_REF = "896a41b"
UPDATED = "2026-12-26"
FILES = set(subprocess.run(["git", "diff", "--name-only", APPROVED_REF + "~1", APPROVED_REF, "--", "website_download/"], cwd=ROOT,
                           capture_output=True, text=True, check=True).stdout.replace("website_download/", "").split())
PINNED = {"top-mba-colleges-ipu.php", "ipu-mba-cutoff-2025.php", "mba-admission-ip-university.php", "mba-management-quota-ipu.php"}


def approved(name):
    return subprocess.run(["git", "show", f"{APPROVED_REF}:website_download/{name}"], cwd=ROOT,
                          capture_output=True, text=True, check=True).stdout
