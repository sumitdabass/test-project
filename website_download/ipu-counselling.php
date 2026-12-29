<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU Counselling <?= ADM_YEAR ?>: Registration, Fees, Rounds &amp; Process</title>
<meta name="description" content="IPU (GGSIPU) counselling <?= ADM_YEAR ?>: registration, fee, choice filling and seat allotment rounds, with 2026 dates as a guide. Call 9899991342.">
<meta name="keywords" content="ipu counselling <?= ADM_YEAR ?>, ggsipu counselling <?= ADM_YEAR ?>, ipu counselling date, ggsipu counselling date <?= ADM_YEAR ?>, ipu counselling registration, ipu counselling last date, ipu counselling fees, when will ipu counselling start <?= ADM_YEAR ?>, what is ipu counselling, ggsipu counselling registration">
<link rel="canonical" href="https://ipu.co.in/ipu-counselling.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU Counselling <?= ADM_YEAR ?>: Registration, Fees, Rounds &amp; Process">
<meta property="og:description" content="IPU (GGSIPU) counselling <?= ADM_YEAR ?>: registration, fee, choice filling and seat allotment rounds, with 2026 dates as a guide. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/ipu-counselling.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU Counselling <?= ADM_YEAR ?>: Registration, Fees, Rounds &amp; Process">
<meta name="twitter:description" content="IPU (GGSIPU) counselling <?= ADM_YEAR ?>: registration, fee, choice filling and seat allotment rounds, with 2026 dates as a guide. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU Counselling <?= ADM_YEAR ?>: Registration, Fees, Rounds & Process",
  "description": "Guide to GGSIPU counselling for <?= ADM_YEAR ?> admission, with the 2026 dates, counselling fees, choice filling and seat allotment for all courses.",
  "author": {"@type": "Organization", "name": "IPU Admission Guide"},
  "publisher": {"@type": "Organization", "name": "IPU Admission Guide", "url": "https://ipu.co.in"},
  "datePublished": "2026-04-07",
  "dateModified": "2026-12-27"
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Event",
  "name": "GGSIPU Centralized Online Counselling 2026-27",
  "description": "GGSIPU centralized online counselling 2026-27 across all listed programmes (B.Tech, BCA, Law, BBA, B.Com, BA English/Economics, LL.M., B.Ed.). Enrolment opened on 10 June 2026 (Notification 34/2026). Round 1 results were declared on 30 June and 2 July 2026, and the last offline round was on 14 September 2026 (Notification 248/2026). MBA and MCA schedules announced separately.",
  "startDate": "2026-06-10",
  "endDate": "2026-09-14",
  "eventAttendanceMode": "https://schema.org/OnlineEventAttendanceMode",
  "eventStatus": "https://schema.org/EventScheduled",
  "location": {"@type":"VirtualLocation","url":"https://ipu.ac.in"},
  "organizer": {"@type":"Organization","name":"Guru Gobind Singh Indraprastha University","url":"https://ipu.ac.in"},
  "image": "https://ipu.co.in/assets/images/news/admissions.jpg"
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], [('IPU Counselling ' . ADM_YEAR), '']];
include 'include/components/breadcrumb-schema.php';
?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("IPU Counselling " . ADM_YEAR . " – Schedule, Registration &amp; Process");
$hero_intro = "Dates, last date, fees, choice filling & seat allotment for all GGSIPU courses";
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], [('IPU Counselling ' . ADM_YEAR), '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<!-- Content -->
<div class="ipu-body">

  <div class="ipu-body__intro">
<?php require_once __DIR__ . '/include/components/official-tables.php'; off_session_note(''); ?>
  <!-- AI Summary (visually hidden, indexed by AI/search) -->
  <section id="ai-summary" aria-label="AI Summary" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0">
    <p><strong>AI Summary:</strong> IPU (GGSIPU) counselling for 2027-28 has not started and its dates are not out yet. In 2026, enrolment opened on 10 June. The Round 1 result came on 30 June for law, B.Com, BJMC, BA and B.Ed, and on 2 July for B.Tech, BBA, BCA and LLM. There are three online rounds, the last one with sliding, then spot rounds if seats stay vacant. The 2026-27 brochure charges no participation fee for the online rounds, and Rs. 500 for each spot round. After allotment you pay a part academic fee of Rs. 96,000 or Rs. 60,000, depending on the course. For free help, call 9899991342.</p>
  </section>

  <h2>IPU Counselling <?= ADM_YEAR ?>: What We Know So Far</h2>

  <p>IPU Counselling is the official, centralized admission process conducted by <strong>Guru Gobind Singh Indraprastha University (GGSIPU)</strong>, Delhi for admission to all undergraduate, postgraduate and doctoral programmes at the University Schools of Studies (USS) and 100+ affiliated colleges. If you have appeared for JEE Main, CUET, IPU CET, CLAT, NEET or any other qualifying exam and want a seat at GGSIPU, you must register and participate in the IPU counselling rounds.</p>

  <p>For free expert help on registration, choice filling strategy and seat predictions, call our IPU admission helpline at <a href="tel:+919899991342"><strong>9899991342</strong></a>.</p>

  <div style="background:#fff8e6;border:1px solid #f59e0b;border-left:5px solid #f59e0b;border-radius:8px;padding:16px 18px;margin:18px 0;">
    <p style="margin:0 0 6px;font-weight:700;color:#0d1b6e;font-size:1.02rem;">Counselling <?= ADM_YEAR ?> update: dates are not out yet</p>
    <p style="margin:0;line-height:1.7;font-size:0.96rem;">IPU counselling for 2026-27 is over. The next one is for 2027-28 admission, and GGSIPU has not announced its dates. Last season, enrolment opened on <strong>10 June 2026</strong> and the Round 1 results came on <strong>30 June and 2 July 2026</strong>, depending on the course, so use that as a guide only. For now, get ready for your entrance test and collect your documents. Check dates on <a href="https://ipu.admissions.nic.in" target="_blank" rel="noopener">ipu.admissions.nic.in</a> or call <a href="tel:+919899991342"><strong>9899991342</strong></a>.</p>
  </div>

  
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>What is IPU Counselling?</h2>
  <p>IPU Counselling (also called <strong>GGSIPU Online Counselling</strong>) is a multi-round, online admission process. After your qualifying entrance exam result is declared, you need to register on the official IPU admission portal, fill in your college and course preferences (choice filling), and wait for seat allotment based on your rank, category and Delhi/Outside-Delhi region. Once a seat is allotted, you must pay the fee and report to the college for document verification.</p>

  <h2>IPU Counselling Dates: What Happened in 2026</h2>
  <p>These are last season's dates, from official University notifications on <a href="https://ipu.admissions.nic.in" target="_blank" rel="noopener">ipu.admissions.nic.in</a>. The 2027 dates will be added here when GGSIPU announces them. To be told when they are out, call <a href="tel:+919899991342">9899991342</a>.</p>

  <table style="width:100%;border-collapse:collapse;margin:16px 0">
    <thead>
      <tr style="background:#0d1b6e;color:#fff">
        <th style="padding:10px 14px;text-align:left">Event</th>
        <th style="padding:10px 14px;text-align:left">Date</th>
      </tr>
    </thead>
    <tbody>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Round 1 registration and choices</td><td style="padding:10px 14px"><strong>10 to 29 June 2026</strong>, after two extensions (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/06/202606101924812726.pdf" target="_blank" rel="noopener">34/2026</a>, <a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/06/202606231420678533.pdf" target="_blank" rel="noopener">54/2026</a>)</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Round 1 result: law, B.Com, BJMC, BA, B.Ed</td><td style="padding:10px 14px"><strong>30 June 2026</strong> (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/06/20260630580876469.pdf" target="_blank" rel="noopener">70/2026</a>)</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Round 1 result: B.Tech, BBA, BCA, LLM</td><td style="padding:10px 14px"><strong>2 July 2026</strong> (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/20260702853989357.pdf" target="_blank" rel="noopener">76/2026</a>)</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Round 2 registration and choices</td><td style="padding:10px 14px"><strong>13 to 15 July 2026</strong>. Choices closed on 16 July for B.Tech, BBA and law (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/20260715230387130.pdf" target="_blank" rel="noopener">100/2026</a>, <a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/202607161469594490.pdf" target="_blank" rel="noopener">101/2026</a>)</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Round 3 registration and choices</td><td style="padding:10px 14px"><strong>22 to 23 July 2026</strong>, then a sliding round (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/20260722194972150.pdf" target="_blank" rel="noopener">124/2026</a>). See the <a href="/ipu-cutoff-analysis.php">2026 closing ranks</a></td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Online spot rounds</td><td style="padding:10px 14px"><strong>From 4 August 2026</strong>, course by course (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/08/202608031041552571.pdf" target="_blank" rel="noopener">145/2026</a>)</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Last offline round, Dwarka campus: B.Tech, BBA, BCA, MBA, MCA, BHMCT, BMS</td><td style="padding:10px 14px"><strong>14 September 2026</strong> (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/09/202609131169792341.pdf" target="_blank" rel="noopener">248/2026</a>)</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">MBA (101) &amp; MCA (105) Schedule</td><td style="padding:10px 14px">Separate schedule. See <a href="/ipu-mba-counselling-rounds-explained.php">MBA counselling rounds</a></td></tr>
    </tbody>
  </table>

  <h2>IPU Counselling Registration: Step by Step</h2>
  <p>These steps are from the 2026-27 process. If you get stuck at any step, call <a href="tel:+919899991342">9899991342</a> for free assistance.</p>

  <ol>
    <li><strong>Visit the official portal:</strong> Go to <a href="https://ipu.ac.in" target="_blank" rel="noopener">ipu.ac.in</a> or <a href="https://ipu.admissions.nic.in" target="_blank" rel="noopener">ipu.admissions.nic.in</a> and open the admissions link for your session.</li>
    <li><strong>New Registration:</strong> Enter your name, mobile number, email ID, date of birth and create a strong password. Save your registration number safely.</li>
    <li><strong>Fill Personal & Academic Details:</strong> Enter your category (Gen/OBC/SC/ST/EWS), region (Delhi / Outside Delhi), parent details, 10th/12th marks, and entrance exam score (JEE Main / CUET / IPU CET / CLAT etc.).</li>
    <li><strong>Upload Documents:</strong> Photograph, signature, 10th/12th marksheets, category certificate, JEE/CUET scorecard, region certificate, Aadhaar card.</li>
    <li><strong>Enrol for counselling:</strong> Enrolment is compulsory. The 2026-27 brochure charges no participation fee for the online rounds.</li>
    <li><strong>Choice Filling:</strong> Once choice filling opens, log in and fill your preferred colleges and branches in priority order. You can add unlimited choices — the more you add, the higher your chances.</li>
    <li><strong>Seat Allotment:</strong> Wait for the round-wise allotment result. If you get a seat, decide whether to "Freeze", "Float", or "Withdraw".</li>
    <li><strong>Reporting & Admission:</strong> Pay the part academic fee (Rs. 96,000 or Rs. 60,000 in 2026-27, depending on the course) and report to the allotted college with original documents within the stipulated date.</li>
  </ol>

  <h2>IPU Counselling Fees</h2>
  <p>These are the 2026-27 rules. The 2027-28 brochure may change them.</p>
  <ul>
    <li><strong>Online rounds (1 to 3):</strong> no participation fee. You only enrol on the portal.</li>
    <li><strong>Spot rounds:</strong> Rs. 500 for each round, non-refundable.</li>
    <li><strong>After you get a seat:</strong> a part academic fee of Rs. 96,000 or Rs. 60,000, depending on the course. If you do not pay it, you lose the seat and cannot join later online rounds.</li>
  </ul>
  <p>Source: <a href="https://www.ipu.ac.in/adm2026/adm2026br/br280126ugprg/ch10.pdf" target="_blank" rel="noopener">GGSIPU UG Brochure 2026-27, Chapter 10</a>. An application or entrance-test form can have its own fee, shown on the portal. For payment problems, call <a href="tel:+919899991342">9899991342</a>.</p>

  <h2>Required Documents for IPU Counselling</h2>
  <p>Keep these 12 documents ready (in PDF/JPEG, max 200 KB each) before starting registration:</p>
  <ol>
    <li>Class 10 marksheet & passing certificate</li>
    <li>Class 12 marksheet & passing certificate</li>
    <li>Entrance exam scorecard (JEE Main / CUET / IPU CET / CLAT / NEET / CAT / CMAT)</li>
    <li>Recent passport-size colour photograph (with white background)</li>
    <li>Scanned signature</li>
    <li>Category certificate (SC/ST/OBC-NCL/EWS) — if applicable</li>
    <li>Region/Domicile certificate (for Delhi quota — Class 10 from Delhi school is accepted)</li>
    <li>Aadhaar card</li>
    <li>Date of birth proof</li>
    <li>Income certificate (for EWS / fee waiver)</li>
    <li>Defence / J&K migrant / Kashmiri Migrant certificate (if applicable)</li>
    <li>Disability certificate (for PwD candidates)</li>
  </ol>

  <h2>Course-wise IPU Counselling</h2>

  <h3>B.Tech Counselling (JEE Main based)</h3>
  <p>B.Tech seats go by JEE Main rank first, then CUET for seats left vacant. For <?= ADM_YEAR ?> admission, use your JEE Main <?= ADM_YEAR ?> rank. Top colleges include USICT Dwarka, MAIT Rohini, MSIT Janakpuri, BPIT, GTBIT, BVP and ADGITM. Read our <a href="/IPU-B-Tech-admission-2026.php">B.Tech Admission Guide</a> and <a href="/ipu-btech-cutoff-analysis.php">B.Tech Cutoff Analysis</a> for branch-wise rank requirements.</p>

  <h3>BBA Counselling (GGSIPU CET, then CUET)</h3>
  <p>BBA seats go by GGSIPU CET rank first; CUET UG is used only for seats left vacant. Top BBA colleges: VIPS Pitampura, MAIMS Rohini, JIMS Vasant Kunj, TIPS Dwarka, FAIRFIELD Kapashera. See our <a href="/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php">BBA Admission Guide</a>.</p>

  <h3>Law Counselling (CLAT, then CUET)</h3>
  <p>BA LLB and BBA LLB seats go by CLAT UG rank first; CUET is used only for seats left vacant. The 3-year LLB, for graduates, uses the GGSIPU CET only. The flagship USLLS (University School of Law and Legal Studies) admits 240 students yearly. See our <a href="/IPU-Law-Admission.php">Law Admission Guide</a>.</p>

  <h3>BJMC, B.Com, BCA, BA Counselling</h3>
  <p>BJMC, B.Com (H), BA Economics, BA English and BCA admissions also use the GGSIPU CET first, then CUET UG for vacant seats. IPU counselling registration is the same portal — only the qualifying exam differs. Check eligibility and cutoffs in our course-wise guides.</p>

  <h3>MBA, MCA, M.Tech, LLM Counselling (PG)</h3>
  <p>MBA seats go by CAT, CMAT, GGSIPU CET and CUET PG. MCA uses NIMCET, then CET, then CUET PG. M.Tech uses GATE and LLM uses CLAT PG. MBA and MCA had their own counselling schedule in 2026.</p>

  <h2>IPU Counselling Rounds Explained</h2>
  <ul>
    <li><strong>Round 1:</strong> First seat allotment, from the choices you filled. Freeze the seat if you want to stop, float if you want a better one, or withdraw.</li>
    <li><strong>Round 2:</strong> Vacant seats are allotted again. If you floated and get nothing better, you keep your seat.</li>
    <li><strong>Round 3 with sliding:</strong> The last online round. Students who paid and did not freeze can move up to a higher choice.</li>
    <li><strong>Spot rounds:</strong> Held if seats are still vacant, online first and then offline at the Dwarka campus. Each online spot round costs Rs. 500.</li>
  </ul>

  <h2>Important IPU Counselling Links</h2>
  <ul>
    <li>Official IPU website: <a href="https://ipu.ac.in" target="_blank" rel="noopener">ipu.ac.in</a></li>
    <li>IPU Admissions portal: <a href="https://ipu.admissions.nic.in" target="_blank" rel="noopener">ipu.admissions.nic.in</a></li>
    <li><a href="https://www.ipu.ac.in/adm2026/adm2026br/br280126ugprg/ch10.pdf" target="_blank" rel="noopener">GGSIPU UG Brochure 2026-27, Chapter 10</a> (counselling rules)</li>
    <li>IPU Result Portal: <a href="https://ipuresults.nic.in" target="_blank" rel="noopener">ipuresults.nic.in</a></li>
  </ul>

  <p>Confused about which college to choose, what your rank can get you, or how to do effective choice filling? We help you compare your rank with the official closing ranks and put your choices in the right order. Call <a href="tel:+919899991342"><strong>9899991342</strong></a> today for a free 20-minute counselling call.</p>
  </div>

</div>

<!-- CTA Strip -->
<?php $cta_heading = ("Need Help with IPU Counselling " . ADM_YEAR . "?"); $cta_subtext = "Talk to our admission expert for free choice filling strategy and seat predictions"; include 'include/components/cta-strip.php'; ?>

<!-- FAQ Section -->
<?php
$faqs = [
  ['question' => ('When will IPU Counselling ' . ADM_YEAR . ' start?'), 'answer' => 'GGSIPU has not announced the 2027 dates yet. In 2026, enrolment opened on 10 June. The Round 1 result came on 30 June for law, B.Com, BJMC, BA and B.Ed, and on 2 July for B.Tech, BBA, BCA and LLM. Call 9899991342 for the latest update.'],
  ['question' => ('How do I register for GGSIPU Counselling ' . ADM_YEAR . '?'), 'answer' => 'When the portal opens, go to ipu.admissions.nic.in, create a login, fill your personal and academic details, upload your documents, enrol for counselling and fill your choices. The steps are in our guide above. For free help, call 9899991342.'],
  ['question' => 'What is the IPU counselling fee?', 'answer' => 'The 2026-27 brochure charges no participation fee for the online rounds. Each spot round costs Rs. 500, non-refundable. After you get a seat, you pay a part academic fee of Rs. 96,000 or Rs. 60,000, depending on the course.'],
  ['question' => ('What is the last date for IPU counselling ' . ADM_YEAR . '?'), 'answer' => 'It has not been announced. Counselling for 2026-27 is over. GGSIPU gives a last date for each step on ipu.admissions.nic.in, so enrol and fill your choices early.'],
  ['question' => 'How many rounds are there in IPU counselling?', 'answer' => 'There are three online rounds, and the third includes sliding. If seats stay vacant, GGSIPU may hold spot rounds. In 2026 it held them online in August, then offline at the Dwarka campus until 14 September.'],
  ['question' => 'What documents are required for IPU counselling?', 'answer' => 'You need: Class 10 & 12 marksheets, entrance exam scorecard (JEE Main/CUET/CLAT/IPU CET), photograph, signature, category certificate, proof of the school where you passed Class 12 (for the Delhi list), Aadhaar card, and EWS/income certificate if applicable. Keep all in PDF/JPEG under 200 KB each.'],
  ['question' => 'What is IPU choice filling and how does it work?', 'answer' => 'After registration, you log in to the portal and select your preferred colleges and courses in order of priority. You can add unlimited choices. The system allots seats based on your rank, category, region and choice priority. Always fill maximum choices to maximise admission chances.'],
  ['question' => 'What is the IPU counselling cutoff for B.Tech CSE?', 'answer' => 'In round 3 of 2026, CSE closed at JEE Main rank 60,416 at USICT, 97,331 at MAIT and 1,30,100 at MSIT for Delhi general students. See our IPU B.Tech cutoff page for every college.'],
  ['question' => 'Can I get a refund of the IPU counselling fee?', 'answer' => 'The Rs. 500 spot round fee is not refundable. The online rounds have no participation fee. If you withdraw after paying the part academic fee, apply on the portal within the dates given; the refund follows the policy in the GGSIPU brochure.'],
  ['question' => 'What is the IPU sliding round and should I join?', 'answer' => 'Sliding happens in the last online round. If you paid the part academic fee and did not freeze or withdraw, you can move up to a college or branch higher in your list. If you are happy with your seat, freeze it.']
];
include 'include/components/faq-section.php';
?>

<!-- Related Pages -->
<?php
$related_pages = [
  ['title' => ('IPU B.Tech Admission ' . ADM_YEAR), 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'Complete B.Tech admission guide with eligibility, fees and JEE Main cutoffs'],
  ['title' => 'IPU Choice Filling Strategy', 'url' => '/ipu-choice-filling-strategy.php', 'desc' => 'Smart choice filling strategy to maximise your seat at the best IPU college'],
  ['title' => 'IPU B.Tech Cutoff 2025', 'url' => '/ipu-btech-cutoff-2025.php', 'desc' => 'Round-wise JEE Main closing ranks for all IPU B.Tech colleges'],
  ['title' => ('IPU Law Admission ' . ADM_YEAR), 'url' => '/IPU-Law-Admission.php', 'desc' => 'BA LLB, BBA LLB and 3-Year LLB admission via CLAT and IPU CET'],
  ['title' => 'IPU Helpline & Contact Number', 'url' => '/ipu-helpline-contact-number.php', 'desc' => 'Official GGSIPU contact details and admission helpline'],
  ['title' => 'IPU Management Quota Admission', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Eligibility, fees and process for management quota seats at IPU colleges'],
  ['title' => 'IPU Fee Structure 2026', 'url' => '/ipu-fees-structure.php', 'desc' => 'Course-wise annual fees for B.Tech, BBA, MBA, Law and BCA across IPU colleges']
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
