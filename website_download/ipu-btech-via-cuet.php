<?php require_once __DIR__ . '/include/season.php'; if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8">
    <?php include_once("include/base-head.php"); ?>
    <title>IPU B.Tech Admission via CUET <?= ADM_YEAR ?> | GGSIPU CUET Pathway &amp; Colleges</title>
    <meta name="description" content="IPU B.Tech admission via CUET <?= ADM_YEAR ?>: CUET is used for seats left after JEE Main. Eligibility, process, colleges, fees, counselling. Call 9899991342.">
    <link rel="canonical" href="https://ipu.co.in/ipu-btech-via-cuet.php" />
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Can I get admission to IPU B.Tech through CUET?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, GGSIPU offers B.Tech admission through CUET (Common University Entrance Test) scores. A separate merit list is prepared for CUET applicants. Candidates must have qualified CUET with Physics, Chemistry and Mathematics subjects."
          }
        },
        {
          "@type": "Question",
          "name": "What is the eligibility for IPU B.Tech via CUET <?= ADM_YEAR ?>?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Candidates must have passed Class 12 with Physics, Chemistry and Mathematics with minimum 55% marks (50% for SC/ST/defence/PwD), pass in each subject including English, per UG Brochure 2026-27 Ch 2 (Programme Code 131). A valid CUET (UG) score in Physics + Mathematics + (Chemistry or CS) is required. CUET is the SECOND-priority entrance after JEE Main Paper-I — vacant B.Tech seats remaining after JEE Main counselling are filled on CUET merit per Important Instruction #37."
          }
        },
        {
          "@type": "Question",
          "name": "How is the merit list prepared for IPU B.Tech via CUET?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The GGSIPU merit list for B.Tech via CUET is prepared based on CUET scores in Physics, Chemistry and Mathematics. The university releases separate rank lists for CUET and JEE Main applicants."
          }
        },
        {
          "@type": "Question",
          "name": "What are the top colleges for B.Tech via CUET under IP University?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Top colleges for B.Tech via CUET under IP University include Maharaja Agrasen Institute of Technology (MAIT), Bhagwan Parshuram Institute of Technology (BPIT), Dr. Akhilesh Das Gupta Institute of Professional Studies (ADGIPS), HMR Institute of Technology, and Guru Tegh Bahadur Institute of Technology (GTBIT)."
          }
        }
      ]
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://ipu.co.in/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "B.Tech Admission",
          "item": "https://ipu.co.in/IPU-B-Tech-admission-2026.php"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "B.Tech via CUET <?= ADM_YEAR ?>",
          "item": "https://ipu.co.in/ipu-btech-via-cuet.php"
        }
      ]
    }
    </script>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ('IPU B.Tech Admission via CUET ' . ADM_YEAR);
$hero_intro = 'Complete Guide: Eligibility, CUET Score, GGSIPU Counselling &amp; Top Colleges';
$hero_breadcrumbs = [['Home', '/'], ['B.Tech Admission', '/IPU-B-Tech-admission-2026.php'], ['B.Tech via CUET', '']];
$hero_call_label = 'Call Helpline';
$hero_show_form = false;
$hero_show_enquire = true;
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">

<?php require_once __DIR__ . '/include/components/official-tables.php'; off_session_note('cet'); ?>
      <h2 style="margin-top:24px">IPU B.Tech Admission via CUET &ndash; Overview</h2>
      <p>Guru Gobind Singh Indraprastha University (GGSIPU) accepts <strong>CUET (Common University Entrance Test)</strong> as the <strong>second-priority pathway</strong> for B.Tech admission, after JEE Main Paper-I. Per UG Brochure 2026-27 §1.2 (page 29) and Important Instruction #37, "admissions through merit of CUET shall be carried out <strong>after exhausting</strong> of merit of respective National Level test" — meaning B.Tech (Programme Code 131) seats are filled first from the JEE Main merit list, and any vacant seats remaining are then offered on CUET (UG) merit. CUET is NOT a co-equal alternative — it is a vacant-seat fallback. CUET also qualifies you for the 10% Management Quota at unaided affiliated B.Tech colleges (Chapter 12).</p>

  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
      <h2>Eligibility for IPU B.Tech via CUET <?= ADM_YEAR ?></h2>
      <ul>
        <li>Passed Class 12 (or equivalent) with <strong>Physics + Mathematics</strong> compulsory plus one of <strong>Chemistry / Biotechnology / Biology / Computer Science / Informatics Practices</strong> per UG Brochure 2026-27 Ch 2 (Programme Code 131)</li>
        <li>Minimum <strong>55% aggregate marks</strong> in Class 12 (50% for SC/ST/defence/PwD), pass in each subject including English</li>
        <li>Valid <strong>CUET (UG) <?= ADM_YEAR ?> score</strong> with Physics (Code 322), Mathematics/Applied Mathematics (Code 319), and either Chemistry (Code 306) or Computer Science/Informatics Practices (Code 308)</li>
        <li>Note: this is the <strong>second-priority pathway</strong> &mdash; JEE Main Paper-I (Programme Code 131, priority 1) is the primary entrance; CUET fills vacant seats only per Important Instruction #37</li>
        <li>Must fulfil IPU registration and document requirements</li>
      </ul>

      <h2 style="margin-top:32px">JEE Main (Priority 1) vs CUET (Priority 2): How They Work Together</h2>
      <p>Per UG Brochure 2026-27 Table 1.1 (Programme Code 131), GGSIPU B.Tech admission priority is <strong>1. National Level Test &mdash; JEE Main Paper-I</strong> followed by <strong>2. CUET#</strong>. JEE Main candidates fill seats first; remaining vacant seats are then offered to CUET candidates per Important Instruction #37. They are NOT parallel pathways &mdash; the merit lists are sequential, not co-equal. The strongest strategy is to appear in BOTH exams: JEE Main for priority access to the best colleges, CUET as a vacant-seat fallback AND as a qualifier for the 10% Management Quota.</p>
      <div class="ipu-tablewrap" style="margin-bottom:16px"><table class="table table-bordered" style="margin:0">
        <thead>
          <tr><th style="background:#0d1b6e;color:#fff">Parameter</th><th style="background:#0d1b6e;color:#fff">JEE Main Paper-I (Priority 1)</th><th style="background:#0d1b6e;color:#fff">CUET (UG) (Priority 2 &mdash; Fallback)</th></tr>
        </thead>
        <tbody>
          <tr><td>Brochure status</td><td>Primary entrance (Code 131)</td><td>Vacant-seat fallback (Instruction #37)</td></tr>
          <tr><td>Exam Conducting Body</td><td>NTA (JEE Main)</td><td>NTA (CUET)</td></tr>
          <tr><td>Subjects Required</td><td>Physics, Chemistry, Maths</td><td>Physics (322) + Maths (319) + (Chem 306 or CS 308)</td></tr>
          <tr><td>When seats fill</td><td>First &mdash; in CSAB-style centralised counselling</td><td>After JEE Main counselling exhausts</td></tr>
          <tr><td>Counselling Process</td><td>GGSIPU Online Counselling</td><td>GGSIPU Online Counselling (subsequent rounds)</td></tr>
          <tr><td>Management Quota qualifier?</td><td>Yes (Chapter 12 Note 2)</td><td>Yes (Chapter 12 Note 2)</td></tr>
        </tbody>
      </table></div>

      <h2 style="margin-top:32px">GGSIPU B.Tech via CUET: Counselling Process <?= ADM_YEAR ?></h2>
      <ol>
        <li><strong>CUET Exam:</strong> Appear in CUET with Physics, Chemistry and Mathematics subjects</li>
        <li><strong>IPU Registration:</strong> Register on the IPU admissions portal with CUET score</li>
        <li><strong>Merit List Publication:</strong> GGSIPU publishes CUET-based B.Tech merit list</li>
        <li><strong>Choice Filling:</strong> Fill college and branch preferences during counselling window</li>
        <li><strong>Seat Allotment:</strong> Seat allotted based on CUET rank and choices</li>
        <li><strong>Document Verification:</strong> Report to allotted college with original documents</li>
        <li><strong>Fee Payment:</strong> Pay admission fee to confirm seat</li>
      </ol>

      <h2 style="margin-top:32px">Top Colleges for B.Tech via CUET under IP University</h2>
      <div class="ipu-tablewrap" style="margin-bottom:16px"><table class="table table-bordered" style="margin:0">
        <thead>
          <tr><th style="background:#0d1b6e;color:#fff">#</th><th style="background:#0d1b6e;color:#fff">College Name</th><th style="background:#0d1b6e;color:#fff">Location</th><th style="background:#0d1b6e;color:#fff">Popular Branches</th></tr>
        </thead>
        <tbody>
          <tr><td>1</td><td>Maharaja Agrasen Institute of Technology (MAIT)</td><td>Rohini, Delhi</td><td>CSE, ECE, IT</td></tr>
          <tr><td>2</td><td>Bhagwan Parshuram Institute of Technology (BPIT)</td><td>Rohini, Delhi</td><td>CSE, ECE, IT</td></tr>
          <tr><td>3</td><td><a href="/adgitm-admission.php">Dr. Akhilesh Das Gupta Institute of Professional Studies (ADGIPS, formerly NIEC)</a></td><td>Shastri Park, Delhi</td><td>CSE, CE, ME</td></tr>
          <tr><td>4</td><td>HMR Institute of Technology &amp; Management</td><td>Hamidpur, Delhi</td><td>CSE, IT, ME</td></tr>
          <tr><td>5</td><td>Guru Tegh Bahadur Institute of Technology (GTBIT)</td><td>Rajouri Garden, Delhi</td><td>CSE, IT, ECE</td></tr>
          <tr><td>6</td><td>Maharaja Surajmal Institute of Technology (MSIT)</td><td>Janakpuri, Delhi</td><td>CSE, ECE, IT</td></tr>
        </tbody>
      </table></div>

      <h2 style="margin-top:32px">Documents Required for IPU B.Tech Admission via CUET</h2>
      <ul>
        <li>Class 10 Mark Sheet and Certificate</li>
        <li>Class 12 Mark Sheet and Certificate</li>
        <li>CUET Score Card <?= ADM_YEAR ?></li>
        <li>IPU Registration/Rank Card</li>
        <li>Category Certificate (SC/ST/OBC/EWS if applicable)</li>
        <li>Delhi Domicile Certificate (for Delhi category seats)</li>
        <li>Passport Size Photographs</li>
        <li>Aadhaar Card / Photo ID Proof</li>
      </ul>

      <p style="margin-top:30px;">Also see: <a href="https://ipu.co.in/ipu-btech-via-jee-main.php">IPU B.Tech Admission via JEE Main <?= ADM_YEAR ?></a> for the JEE pathway guide.</p>

      <h2 style="margin-top:32px">Frequently Asked Questions (FAQs)</h2>

      <div style="border:1px solid #e0e0e0;border-radius:8px;padding:20px;margin-bottom:15px;">
        <h3>Can I get admission to IPU B.Tech through CUET?</h3>
        <p>Yes, but as the SECOND-priority pathway per UG Brochure 2026-27 Table 1.1 (Programme Code 131). JEE Main Paper-I is priority 1; CUET fills vacant B.Tech seats AFTER JEE Main counselling exhausts (Important Instruction #37). CUET also qualifies you for the 10% Management Quota at unaided affiliated B.Tech colleges (Chapter 12). Best strategy: appear in BOTH JEE Main and CUET.</p>
      </div>

      <div style="border:1px solid #e0e0e0;border-radius:8px;padding:20px;margin-bottom:15px;">
        <h3>What is the eligibility for IPU B.Tech via CUET <?= ADM_YEAR ?>?</h3>
        <p>Candidates must have passed Class 12 with Physics + Mathematics compulsory plus one of Chemistry / Biotechnology / Biology / Computer Science / Informatics Practices, minimum 55% aggregate (50% for SC/ST/defence/PwD), pass in each subject including English, per UG Brochure 2026-27 Ch 2 (Programme Code 131). Required CUET papers: Physics (322), Mathematics/Applied Mathematics (319), and either Chemistry (306) or Computer Science/Informatics Practices (308). Note: CUET is the second-priority entrance after JEE Main Paper-I per Important Instruction #37.</p>
      </div>

      <div style="border:1px solid #e0e0e0;border-radius:8px;padding:20px;margin-bottom:15px;">
        <h3>How is the merit list prepared for IPU B.Tech via CUET?</h3>
        <p>Per UG Brochure 2026-27 §1.2 (page 29), CUET-based admissions for B.Tech happen <strong>after exhausting the JEE Main Paper-I merit list</strong> (Important Instruction #37). Practically, GGSIPU runs JEE Main counselling first; whatever B.Tech seats remain unfilled are then offered on CUET merit through additional counselling rounds. Higher CUET scores lead to better rank for these vacant-seat rounds.</p>
      </div>

      <div style="border:1px solid #e0e0e0;border-radius:8px;padding:20px;margin-bottom:15px;">
        <h3>What are the top colleges for B.Tech via CUET under IP University?</h3>
        <p>Top colleges include MAIT (Maharaja Agrasen Institute of Technology), BPIT (Bhagwan Parshuram Institute of Technology), ADGIPS (Dr. Akhilesh Das Gupta Institute of Professional Studies), HMR Institute of Technology, and GTBIT (Guru Tegh Bahadur Institute of Technology).</p>
      </div>

      <div style="border:1px solid #e0e0e0;border-radius:8px;padding:20px;margin-bottom:15px;">
        <h3>What is the fee for B.Tech at IPU colleges?</h3>
        <p>USS (University Schools) tuition is Rs. 1,69,400 per year per UG Brochure 2026-27 Ch 14. At affiliated colleges, tuition is Rs. 1,23,600 to Rs. 1,53,500 a year in the 2025-26 government fee order, depending on the college (6th SFRC Notification dated 14.07.2025). BPIT and BVCOE announced Rs. 1,65,770 for 2026-27, and ADGIPS a first-year fee of Rs. 1,60,100. Capitation fee is prohibited under Section 12 of the Delhi Professional Colleges Act 2007.</p>
      </div>

      <?php
      $cta_card = true;
      $cta_heading = 'Need Admission Guidance?';
      $cta_subtext = ('Call our experts for help with IPU B.Tech admission via CUET ' . ADM_YEAR);
      include __DIR__ . '/include/components/cta-strip.php';
      ?>
      <p>Prefer to message? <a href="https://wa.me/919899991342">WhatsApp Us</a></p>
  </div>

</div>

<?php
$related_pages = [
    ['title' => ('IPU B.Tech Admission ' . ADM_YEAR), 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'JEE Main eligibility, top colleges, cutoffs & admission process'],
    ['title' => 'IPU Cutoff Analysis 2026', 'url' => '/ipu-cutoff-analysis.php', 'desc' => 'Course-wise GGSIPU cutoff data for B.Tech, BBA, Law, MBA & more'],
    ['title' => 'IPU Helpline – Call 9899991342', 'url' => '/ipu-helpline-contact-number.php', 'desc' => 'Free admission guidance from our expert team. Mon-Sat 9AM-7PM'],
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>