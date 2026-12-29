<?php require_once __DIR__ . '/include/season.php';
$college_data = [
    'layout' => 'v2',
    'slug' => 'sbit-admission',
    'cutoff_institute' => 'Shri Balwant Institute of Technology',
    'name' => 'Shri Balwant Institute of Technology',
    'short_name' => 'SBIT',
    'title' => ('SBIT Admission ' . ADM_YEAR . ' | B.Tech Courses, Cutoff & IPU Counselling'),
    'meta_desc' => ('SBIT (Shri Balwant Institute of Technology) Sonipat admission ' . ADM_YEAR . ' under IPU: B.Tech seats, JEE Main closing ranks and process. Call 9899991342.'),
    'og_title' => ('SBIT Admission ' . ADM_YEAR . ' | B.Tech Courses, Cutoff & IPU Counselling'),
    'og_desc' => ('SBIT (Shri Balwant Institute of Technology) Sonipat admission ' . ADM_YEAR . ' under IPU: B.Tech seats, JEE Main closing ranks and process. Call 9899991342.'),
    'address' => 'Sonipat, Haryana',
    'last_updated' => '2026-04-30',
    'ai_summary' => 'Shri Balwant Institute of Technology (SBIT) is an IPU-affiliated college offering B.Tech programmes under GGSIPU Delhi. The college takes admissions through the centralised IPU counselling on JEE Main rank. The 2025 round-wise cut-offs (Delhi and Outside Delhi quotas) are documented on this page. For verified fees, placements and current admission help, call 9899991342.',
    'about_text' => ('<h2>About SBIT &ndash; IPU Affiliated B.Tech College</h2>\n<p>Shri Balwant Institute of Technology is an IPU-affiliated engineering college operating under Guru Gobind Singh Indraprastha University (GGSIPU). Admissions are conducted through the centralised IPU counselling process based on JEE Main All India Rank.</p>\n<p>The B.Tech round-wise cutoffs published below cover the 2025-26 GGSIPU counselling cycle. They show the JEE Main rank range (Min &ndash; Max) at which seats closed for Delhi Region and Outside Delhi Region candidates across each branch in Rounds 1, 2 and 3. Use these as guidance when planning your ' . ADM_YEAR . ' choice list. Call <a href="tel:+919899991342">9899991342</a> for free choice-filling support.</p>'),
    'admission_text' => '<p>Admission is conducted via the IPU centralised counselling process. Candidates with a valid JEE Main score should follow these steps:</p>\n<ol>\n<li>Register on the GGSIPU online admission portal (ipu.admissions.nic.in) within the specified window.</li>\n<li>Choose SBIT branches as preferences while filling the choice list.</li>\n<li>Track allotment results round-by-round (Rounds 1 to 3 + spot/sliding).</li>\n<li>Report for document verification and pay the fee on allotment.</li>\n</ol>\n<p>Management quota seats may also be available. For step-by-step help with eligibility, choice filling and management quota, call <a href="tel:+919899991342">9899991342</a> (Mon&ndash;Sat 9 AM &ndash; 7 PM).</p>',
    'courses' => [
        ['name' => 'B.Tech Computer Science & Engineering', 'duration' => '4 Years', 'seats' => ''],
        ['name' => 'B.Tech Electrical & Electronics Engineering', 'duration' => '4 Years', 'seats' => ''],
        ['name' => 'B.Tech Electronics & Communication Engineering', 'duration' => '4 Years', 'seats' => ''],
        ['name' => 'B.Tech Information Technology', 'duration' => '4 Years', 'seats' => ''],
        ['name' => 'B.Tech Mechanical Engineering', 'duration' => '4 Years', 'seats' => '']
    ],
    'placements' => [
        ['label' => 'Placement Information', 'value' => 'Verified data on request &mdash; call 9899991342'],
        ['label' => 'Recruiters', 'value' => 'Across IT, banking, electronics, manufacturing &mdash; verify with helpline'],
    ],
    'campus_life' => [
        'B.Tech academic blocks and laboratories per AICTE norms',
        'Library and digital learning resources',
        'Sports and student activity facilities',
        'Placement and career-services support',
        'Hostel availability subject to confirmation &mdash; call 9899991342',
    ],
    'fees' => [],
    'faqs' => [
        ['question' => ('How to take admission in SBIT under IPU ' . ADM_YEAR . '?'), 'answer' => 'Admission is via the GGSIPU centralised counselling on JEE Main rank. Register on the IPU admission portal, fill SBIT as a preference during choice filling, and report to the college upon allotment. Call 9899991342 for step-by-step guidance.'],
        ['question' => 'What B.Tech branches does SBIT offer?', 'answer' => 'SBIT offers Computer Science & Engineering, Electrical & Electronics Engineering, Electronics & Communication Engineering, Information Technology, Mechanical Engineering under IPU. Seat intake varies per branch — call 9899991342 for the latest seat matrix.'],
        ['question' => 'What was the SBIT B.Tech cutoff for 2025?', 'answer' => ('The 2025 round-wise JEE Main rank cutoffs (Delhi & Outside Delhi) for SBIT are tabulated below. Use them as guidance for the ' . ADM_YEAR . ' cycle. For personalised choice-filling help, call 9899991342.')],
        ['question' => 'How can I get the latest fee and placement info for SBIT?', 'answer' => 'Fee structure follows the GGSIPU Delhi Gazette SFRC notification. For verified current fees, placements and cut-off support, call 9899991342 (Mon–Sat, 9 AM – 7 PM).']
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
