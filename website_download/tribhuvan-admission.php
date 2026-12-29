<?php require_once __DIR__ . '/include/season.php';
$college_data = [
    'layout' => 'v2',
    'slug' => 'tribhuvan-admission',
    'cutoff_institute' => 'Tribhuvan College',
    'name' => 'Tribhuvan College',
    'short_name' => 'Tribhuvan College',
    'title' => ('Tribhuvan College Admission ' . ADM_YEAR . ' | B.Tech Courses, Cutoff & IPU Counselling'),
    'meta_desc' => ('Tribhuvan College, Neemrana (Rajasthan), IPU affiliated: B.Tech courses, fees, JEE Main cutoff and ' . ADM_YEAR . ' admission process. Call 9899991342.'),
    'og_title' => ('Tribhuvan College Admission ' . ADM_YEAR . ' | B.Tech Courses, Cutoff & IPU Counselling'),
    'og_desc' => ('Tribhuvan College, Neemrana (Rajasthan), IPU affiliated: B.Tech courses, fees, JEE Main cutoff and ' . ADM_YEAR . ' admission process. Call 9899991342.'),
    'address' => 'Plot No. 203 and 204, RIICO New Industrial Complex, Majrakath, Neemrana, Rajasthan 301705',
    'last_updated' => '2026-04-30',
    'ai_summary' => 'Tribhuvan College is an IPU-affiliated college offering B.Tech programmes under GGSIPU. It is in Neemrana, Rajasthan. The college takes admissions through the centralised IPU counselling on JEE Main rank. The 2025 round-wise cut-offs (Delhi and Outside Delhi quotas) are documented on this page. For verified fees, placements and current admission help, call 9899991342.',
    'about_text' => ('<h2>About Tribhuvan College &ndash; IPU Affiliated B.Tech College</h2><p><strong>Please note:</strong> Tribhuvan College is in Neemrana, Rajasthan, not in Delhi. It is in the GGSIPU B.Tech counselling results for 2025 and in the brochure list of 2025-26 seats. We did not find it in the GGSIPU 2026-27 seat notice. Check that it is taking students for ' . ADM_YEAR . ' before you add it to your choices. We checked on 27 December 2026.</p>\n<p>Tribhuvan College is an IPU-affiliated engineering college operating under Guru Gobind Singh Indraprastha University (GGSIPU). Admissions are conducted through the centralised IPU counselling process based on JEE Main All India Rank.</p>\n<p>The B.Tech round-wise cutoffs published below cover the 2025-26 GGSIPU counselling cycle. They show the JEE Main rank range (Min &ndash; Max) at which seats closed for Delhi Region and Outside Delhi Region candidates across each branch in Rounds 1, 2 and 3. Use these as guidance when planning your ' . ADM_YEAR . ' choice list. Call <a href="tel:+919899991342">9899991342</a> for free choice-filling support.</p>'),
    'admission_text' => '<p>Admission is conducted via the IPU centralised counselling process. Candidates with a valid JEE Main score should follow these steps:</p>\n<ol>\n<li>Register on the GGSIPU online admission portal (ipu.admissions.nic.in) within the specified window.</li>\n<li>Choose Tribhuvan College branches as preferences while filling the choice list.</li>\n<li>Track allotment results round-by-round (Rounds 1 to 3 + spot/sliding).</li>\n<li>Report for document verification and pay the fee on allotment.</li>\n</ol>\n<p>For step-by-step help with eligibility, choice filling and management quota, call <a href="tel:+919899991342">9899991342</a> (Mon&ndash;Sat 9 AM &ndash; 7 PM).</p>',
    'courses' => [
        ['name' => 'B.Tech (AI&ML)', 'duration' => '4 Years', 'seats' => '30 (2025-26)'],
        ['name' => 'B.Tech (AI&DS)', 'duration' => '4 Years', 'seats' => '30 (2025-26)'],
        ['name' => 'B.Tech Computer Science & Engineering', 'duration' => '4 Years', 'seats' => '30 (2025-26)']
    ],
    'placements' => [],
    'campus_life' => [],
    'fees' => [],
    'faqs' => [
        ['question' => ('How to take admission in Tribhuvan College under IPU ' . ADM_YEAR . '?'), 'answer' => 'Admission is via the GGSIPU centralised counselling on JEE Main rank. Register on the IPU admission portal, fill Tribhuvan College as a preference during choice filling, and report to the college upon allotment. Call 9899991342 for step-by-step guidance.'],
        ['question' => 'What B.Tech branches does Tribhuvan College offer?', 'answer' => 'Tribhuvan College offers B.Tech (AI&ML), B.Tech (AI&DS), Computer Science & Engineering under IPU. Seat intake varies per branch — call 9899991342 for the latest seat matrix.'],
        ['question' => 'What was the Tribhuvan College B.Tech cutoff for 2025?', 'answer' => ('The 2025 round-wise JEE Main rank cutoffs (Delhi & Outside Delhi) for Tribhuvan College are tabulated below. Use them as guidance for the ' . ADM_YEAR . ' cycle. For personalised choice-filling help, call 9899991342.')],
        ['question' => 'What is the fee at Tribhuvan College?', 'answer' => 'B.Tech tuition is Rs. 1,50,700 a year in the GGSIPU fee notice for NCR colleges, 2025-26. University charges are extra. Ask the college for its current fee before you pay.']
    ],
    'related_pages' => [
        ['title' => ('IPU B.Tech Admission ' . ADM_YEAR), 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'JEE Main eligibility, top colleges, cutoffs and admission process'],
        ['title' => 'IPU B.Tech Cutoff 2025', 'url' => '/ipu-btech-cutoff-2025.php', 'desc' => 'Round-wise B.Tech cutoffs across all GGSIPU colleges'],
        ['title' => 'IPU Helpline – Call 9899991342', 'url' => '/ipu-helpline-contact-number.php', 'desc' => 'Free admission counselling Mon-Sat 9 AM – 7 PM'],
        ['title' => 'B.Tech Management Quota in IPU', 'url' => '/btech-management-quota-ipu.php', 'desc' => 'Direct B.Tech admission process and management seat eligibility'],
        ['title' => 'IPU Counselling Process', 'url' => '/GGSIPU-counselling-for-B-Tech-admission.php', 'desc' => 'Step-by-step GGSIPU B.Tech counselling guide'],
    ],
];
include 'include/templates/college-page-template.php';
