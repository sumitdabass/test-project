<?php require_once __DIR__ . '/include/season.php';
$college_data = [
    'layout' => 'v2',
    'slug' => 'gnit-admission',
    'cutoff_institute' => 'Greater Noida Institute of Technology',
    'name' => 'Greater Noida Institute of Technology',
    'short_name' => 'GNIT',
    'title' => ('GNIT Greater Noida Admission ' . ADM_YEAR . ' | B.Tech CSE, AIML – IPU'),
    'meta_desc' => ('GNIT Greater Noida admission ' . ADM_YEAR . ' under IPU: 210 B.Tech seats, fees, JEE Main closing ranks and admission process. Call 9899991342.'),
    'og_title' => ('GNIT Greater Noida Admission ' . ADM_YEAR . ' | B.Tech CSE, AIML – IPU'),
    'og_desc' => ('GNIT Greater Noida admission ' . ADM_YEAR . ' under IPU: 210 B.Tech seats, fees, JEE Main closing ranks and admission process. Call 9899991342.'),
    'address' => 'Plot No. 6-C, Knowledge Park II, Greater Noida, UP',
    'founded' => '',
    'accreditation' => 'AICTE',
    'total_seats' => 210,
    'last_updated' => '2026-04-06',
    'ai_summary' => 'Greater Noida Institute of Technology (GNIT) is an AICTE-approved, IPU-affiliated engineering college in Knowledge Park II, Greater Noida, UP. GNIT offers B.Tech CSE (150 seats) and B.Tech AIML (60 seats) with 210 total seats under GGSIPU. The college provides a dedicated engineering environment in the Greater Noida knowledge hub. For free admission counselling, call 9899991342.',
    'about_text' => '<h2>About GNIT – Greater Noida Institute of Technology</h2>
<p>Greater Noida Institute of Technology (GNIT) is an AICTE-approved engineering college affiliated to Guru Gobind Singh Indraprastha University (GGSIPU), located in Knowledge Park II, Greater Noida, Uttar Pradesh. The institute focuses on computer science and technology education, offering B.Tech programmes in CSE and Artificial Intelligence & Machine Learning.</p>
<p>GNIT offers a total of 210 B.Tech seats, with CSE being the primary programme at 150 seats and the newer AIML specialisation adding 60 seats. The Knowledge Park II location places GNIT in a dedicated educational zone alongside other universities and colleges, providing a campus-centric learning environment.</p>
<p>As one of the IPU-affiliated colleges outside Delhi, GNIT offers students the advantage of a more spacious campus and potentially lower living costs compared to Delhi-based colleges, while still being part of the GGSIPU academic and placement ecosystem. For free admission guidance and counselling, call <a href="tel:+919899991342">9899991342</a>.</p>',
    'courses' => [
        ['name' => 'B.Tech CSE', 'duration' => '4 Years', 'seats' => '150'],
        ['name' => 'B.Tech CSE (AIML)', 'duration' => '4 Years', 'seats' => '60'],
    ],
    'admission_text' => '<p>Admission to GNIT is conducted through the centralised GGSIPU counselling process based on JEE Main scores or IPU CET for B.Tech.</p>
<ol>
<li>Appear for JEE Main or IPU CET (B.Tech) entrance exam</li>
<li>Register on the GGSIPU online counselling portal</li>
<li>Fill in GNIT branches as preferences during choice filling</li>
<li>Attend document verification upon seat allotment</li>
<li>Pay the admission fee to confirm your seat</li>
</ol>
<p>Management quota seats may also be available. For complete admission support, call <a href="tel:+919899991342">9899991342</a>.</p>',
    'placements' => [
        ['label' => 'Average Package', 'value' => 'We could not verify one from a dated college document, so we do not quote one. Ask the placement cell for last year\'s list for your course: students registered, students placed and the median offer.'],
        ['label' => 'Top Recruiters', 'value' => 'TCS, Infosys, Wipro, HCL, Tech Mahindra'],
        ['label' => 'Key Sectors', 'value' => 'IT Services, Software Development, AI/ML, Data Analytics'],
    ],
    'campus_life' => [
        'Spacious campus in Knowledge Park II, Greater Noida',
        'Well-equipped CSE and AIML labs',
        'High-speed internet and Wi-Fi across campus',
        'Central library with technical books and e-resources',
        'Seminar halls and workshop spaces',
        'Hostel facilities for outstation students',
        'Sports ground and recreational areas',
        'Technical clubs and hackathon participation',
    ],
    'fees' => [],
    'faqs' => [
        ['question' => 'What B.Tech courses does GNIT offer?', 'answer' => 'GNIT offers B.Tech CSE (150 seats) and B.Tech CSE-AIML (60 seats) with 210 total seats under IPU. Call 9899991342 for details.'],
        ['question' => 'What is the CSE cutoff at GNIT?', 'answer' => 'In 2026, B.Tech CSE closed at JEE Main rank 4,35,498 in round 1 and 8,14,714 in round 3 for Delhi general students, and at 1,35,258 and 2,10,886 for students from outside Delhi. GGSIPU publishes closing ranks, not percentiles. Call 9899991342 to check your rank.'],
        ['question' => 'Is GNIT located in Greater Noida?', 'answer' => 'Yes, GNIT is in Knowledge Park II, Greater Noida, UP. Despite being outside Delhi, it is fully affiliated to IPU for admission and examinations. Call 9899991342 for details.'],
        ['question' => 'Does GNIT offer hostel facilities?', 'answer' => 'Yes, GNIT provides hostel facilities for outstation students at its Greater Noida campus. Call 9899991342 for hostel and accommodation information.'],
        ['question' => ('How to get admission in GNIT ' . ADM_YEAR . '?'), 'answer' => 'Appear for JEE Main or IPU CET B.Tech, register for GGSIPU counselling, and fill GNIT in your preferences. Call 9899991342 for step-by-step guidance.'],
    ],
    'related_pages' => [
        ['title' => 'GTB4CEC College Profile', 'url' => '/gtb4cec-admission.php', 'desc' => 'B.Tech CSE, AIML, DS, IT & ECE at GTB4CEC West Delhi'],
        ['title' => 'MAIT College Profile', 'url' => '/mait-admission.php', 'desc' => 'B.Tech, MBA and MCA at MAIT Rohini'],
        ['title' => 'GTBIT College Profile', 'url' => '/gtbit-admission.php', 'desc' => 'B.Tech CSE, IT and ECE at GTBIT Rajouri Garden'],
        ['title' => 'ADGITM College Profile', 'url' => '/adgitm-admission.php', 'desc' => 'B.Tech and BBA at ADGITM Delhi'],
        ['title' => 'IPU B.Tech Admission Guide', 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'Complete guide to B.Tech admission under IPU'],
    ],
];
include 'include/templates/college-page-template.php';
