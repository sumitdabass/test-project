<?php
/**
 * AI Agent API Endpoint
 * Provides structured JSON data for ChatGPT, Claude, Gemini, and other AI agents
 * Used for knowledge base integration and semantic understanding
 * 
 * Access: https://ipu.co.in/api/agent-data.php
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Cache-Control: public, max-age=86400');

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$action = $_GET['action'] ?? 'overview';

// Define the comprehensive knowledge base
$knowledge_base = [
    'overview' => [
        'organization' => 'ipu.co.in, IP University admission guide',
        'tagline' => 'Expert Admission Guidance for IP University (GGSIPU), 2026-27 and 2027-28',
        'description' => 'Admission guidance service (IPU Admission) helping students with admissions to IP University (Guru Gobind Singh Indraprastha University), Delhi. Specializing in B.Tech, MBA, MCA, Law, BBA, BCA, BJMC, and B.Com programs.',
        'phone' => '+91-9899991342',
        'email' => 'admission@ipu.co.in',
        'website' => 'https://ipu.co.in',
        'headquarters' => 'New Delhi, India',
        'established' => 2015,
        'mission' => 'To provide accurate, timely, and free guidance for students seeking admission in IP University affiliated colleges',
        'services' => [
            'Free admission counselling',
            'Real-time admission updates',
            'College selection guidance',
            'Management quota assistance',
            'Seat allotment tracking',
            'Course eligibility assessment'
        ]
    ],

    // Entrance order: GGSIPU admission brochures 2026-27. The 2027-28 brochure is not out yet (checked 27 December 2026).
    'courses' => [
        ['id' => 'btech', 'name' => 'B.Tech', 'programme_code' => '131', 'duration' => '4 years', 'eligibility' => '55% in Physics, Chemistry and Maths in Class 12, with a pass in English. SC, ST, defence and PwD candidates need 50%',
         'entrance_order' => 'JEE Main first, then CUET UG for seats left vacant', 'page' => 'https://ipu.co.in/IPU-B-Tech-admission-2026.php', 'cutoff_page' => 'https://ipu.co.in/ipu-btech-cutoff-2025.php'],
        ['id' => 'mba', 'name' => 'MBA', 'programme_code' => '101', 'duration' => '2 years', 'eligibility' => 'Bachelor\'s degree with 50%. SC, ST, defence and PwD candidates get a 5% relaxation',
         'entrance_order' => 'CAT, then CMAT, then GGSIPU CET, then CUET PG', 'page' => 'https://ipu.co.in/mba-admission-ip-university.php', 'cutoff_page' => 'https://ipu.co.in/ipu-mba-cutoff-2025.php'],
        ['id' => 'bba', 'name' => 'BBA', 'programme_code' => '125', 'duration' => '4 years', 'eligibility' => '50% in Class 12 with a pass in English. SC, ST, defence and PwD candidates get a 5% relaxation',
         'entrance_order' => 'GGSIPU CET first, then CUET UG for seats left vacant', 'page' => 'https://ipu.co.in/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'cutoff_page' => 'https://ipu.co.in/ipu-bba-cutoff.php'],
        ['id' => 'bcom', 'name' => 'B.Com (Hons)', 'programme_code' => '146', 'duration' => '4 years', 'eligibility' => '50% in Class 12 with a pass in English. SC, ST, defence and PwD candidates get a 5% relaxation',
         'entrance_order' => 'GGSIPU CET first, then CUET UG for seats left vacant', 'page' => 'https://ipu.co.in/bcom-admission-ipu.php', 'cutoff_page' => 'https://ipu.co.in/ipu-bcom-cutoff-2025.php'],
        ['id' => 'bjmc', 'name' => 'BA (JMC), also called BJMC', 'programme_code' => '126', 'duration' => '4 years', 'eligibility' => '50% in Class 12 with a pass in English. SC, ST, defence and PwD candidates get a 5% relaxation',
         'entrance_order' => 'GGSIPU CET first, then CUET UG for seats left vacant', 'page' => 'https://ipu.co.in/guide-to-bjmc-colleges-under-ip-university.php', 'cutoff_page' => 'https://ipu.co.in/ipu-bjmc-cutoff-2025.php'],
        ['id' => 'ballb', 'name' => 'BA LLB', 'programme_code' => '121', 'duration' => '5 years', 'eligibility' => '50% in Class 12 with a pass in English. SC, ST, defence and PwD candidates get a 5% relaxation',
         'entrance_order' => 'CLAT first, then CUET UG for seats left vacant. There is no GGSIPU CET for this course', 'page' => 'https://ipu.co.in/ultimate-guide-to-ballb-admission-in-ip-university.php', 'cutoff_page' => 'https://ipu.co.in/ipu-ba-llb-cutoff.php'],
        ['id' => 'bballb', 'name' => 'BBA LLB', 'programme_code' => '121', 'duration' => '5 years', 'eligibility' => '50% in Class 12 with a pass in English. SC, ST, defence and PwD candidates get a 5% relaxation',
         'entrance_order' => 'CLAT first, then CUET UG for seats left vacant. There is no GGSIPU CET for this course', 'page' => 'https://ipu.co.in/comprehensive-guide-to-bballb-admission-in-ip-university.php', 'cutoff_page' => 'https://ipu.co.in/ipu-law-cutoff-2025.php'],
        ['id' => 'ba-economics', 'name' => 'BA (Hons) Economics', 'programme_code' => '197', 'duration' => '4 years', 'eligibility' => '50% in Class 12 with a pass in English. SC, ST, defence and PwD candidates get a 5% relaxation',
         'entrance_order' => 'GGSIPU CET first, then CUET UG for seats left vacant', 'page' => 'https://ipu.co.in/ba-economics-admission-ipu.php', 'cutoff_page' => 'https://ipu.co.in/ipu-ba-economics-cutoff-2025.php', 'note' => 'Maths in Class 12 is not a condition, but 40% of the entrance paper is Maths'],
        ['id' => 'ba-english', 'name' => 'BA (Hons) English', 'programme_code' => '184', 'duration' => '4 years', 'eligibility' => '50% in Class 12 with a pass in English. SC, ST, defence and PwD candidates get a 5% relaxation',
         'entrance_order' => 'GGSIPU CET first, then CUET UG for seats left vacant', 'page' => 'https://ipu.co.in/ba-english-admission-ipu.php', 'cutoff_page' => null],
        ['id' => 'bca', 'name' => 'BCA', 'programme_code' => '114', 'duration' => '4 years', 'eligibility' => '50% in Class 12 with a pass in English. SC, ST, defence and PwD candidates get a 5% relaxation. Maths or a computer subject is also needed',
         'entrance_order' => 'GGSIPU CET first, then CUET UG for seats left vacant', 'page' => 'https://ipu.co.in/bca-admission-ipu.php', 'cutoff_page' => null],
        ['id' => 'mca', 'name' => 'MCA', 'programme_code' => '105', 'duration' => '2 years', 'eligibility' => 'BCA, B.Sc (CS or IT) or a similar degree; the full list is on the MCA page',
         'entrance_order' => 'NIMCET, then GGSIPU CET, then CUET PG', 'page' => 'https://ipu.co.in/mca-admission-ipu.php', 'cutoff_page' => null],
        ['id' => 'llb3', 'name' => 'LLB (3 years)', 'programme_code' => '238', 'duration' => '3 years', 'eligibility' => 'Graduation in any subject with 50%',
         'entrance_order' => 'GGSIPU CET only', 'page' => 'https://ipu.co.in/law-3-year-admission-ipu.php', 'cutoff_page' => null],
    ],

    'colleges' => [
        // === University Schools ===
        [
            'code' => 'USICT',
            'name' => 'University School of Information, Communication & Technology (USICT)',
            'short_name' => 'USICT',
            'location' => 'Dwarka, New Delhi',
            'courses' => ['B.Tech', 'M.Tech', 'MCA', 'PhD'],
            'page' => '/usict-admission.php'
        ],
        [
            'code' => 'USAR',
            'name' => 'University School of Automation & Design (USAR)',
            'short_name' => 'USAR',
            'location' => 'East Campus, Surajmal Vihar, Delhi',
            'courses' => ['B.Tech/M.Tech Dual Degree'],
            'page' => '/usar-admission.php'
        ],
        [
            'code' => 'USLS',
            'name' => 'University School of Law & Legal Studies (USLS)',
            'short_name' => 'USLS',
            'location' => 'Dwarka, New Delhi',
            'courses' => ['BA LLB', 'BBA LLB', 'LLM'],
            'page' => '/usls-admission.php'
        ],
        [
            'code' => 'USMS',
            'name' => 'University School of Management Studies (USMS)',
            'short_name' => 'USMS',
            'location' => 'Dwarka, New Delhi',
            'courses' => ['MBA'],
            'page' => '/usms-admission.php'
        ],
        [
            'code' => 'USMC',
            'name' => 'University School of Mass Communication (USMC)',
            'short_name' => 'USMC',
            'location' => 'East Delhi campus',
            'courses' => ['BA (JMC)'],
            'page' => '/usmc-admission.php'
        ],
        [
            'code' => 'USHSS',
            'name' => 'University School of Humanities and Social Sciences (USHSS)',
            'short_name' => 'USHSS',
            'location' => 'Dwarka campus',
            'courses' => ['BA (Hons) Economics', 'BA (Hons) English'],
            'page' => '/ushss-admission.php'
        ],
        // === Top Engineering Colleges ===
        [
            'code' => 'MAIT',
            'name' => 'Maharaja Agrasen Institute of Technology (MAIT)',
            'short_name' => 'MAIT',
            'location' => 'Rohini, New Delhi',
            'courses' => ['B.Tech', 'MBA'],
            'page' => '/mait-admission.php'
        ],
        [
            'code' => 'MSIT',
            'name' => 'Maharaja Surajmal Institute of Technology (MSIT)',
            'short_name' => 'MSIT',
            'location' => 'Janakpuri, New Delhi',
            'courses' => ['B.Tech'],
            'page' => '/msit-admission.php'
        ],
        [
            'code' => 'BPIT',
            'name' => 'Bhagwan Parshuram Institute of Technology (BPIT)',
            'short_name' => 'BPIT',
            'location' => 'Rohini, New Delhi',
            'courses' => ['B.Tech', 'BBA', 'MBA'],
            'page' => '/BPIT.php'
        ],
        [
            'code' => 'BVP',
            'name' => 'Bharati Vidyapeeth College of Engineering (BVP)',
            'short_name' => 'BVP',
            'location' => 'Paschim Vihar, New Delhi',
            'courses' => ['B.Tech', 'BJMC', 'MCA'],
            'page' => '/BVP.php'
        ],
        [
            'code' => 'GTBIT',
            'name' => 'Guru Tegh Bahadur Institute of Technology (GTBIT)',
            'short_name' => 'GTBIT',
            'location' => 'Rajouri Garden, New Delhi',
            'courses' => ['B.Tech'],
            'page' => '/gtbit-admission.php'
        ],
        [
            'code' => 'ADGITM',
            'name' => 'Dr. Akhilesh Das Gupta Institute of Professional Studies (ADGIPS, formerly ADGITM)',
            'short_name' => 'ADGITM',
            'location' => 'FC-26, Shastri Park, New Delhi',
            'courses' => ['B.Tech', 'MBA', 'MCA'],
            'page' => '/adgitm-admission.php'
        ],
        // === Management & Multi-Discipline Colleges ===
        [
            'code' => 'VIPS',
            'name' => 'Vivekananda Institute of Professional Studies (VIPS)',
            'short_name' => 'VIPS',
            'location' => 'Pitampura, New Delhi',
            'courses' => ['BBA', 'BA LLB', 'BBA LLB', 'BJMC', 'B.Com'],
            'page' => '/vips-admission.php'
        ],
        [
            'code' => 'MAIMS',
            'name' => 'Maharaja Agrasen Institute of Management Studies (MAIMS)',
            'short_name' => 'MAIMS',
            'location' => 'Rohini, New Delhi',
            'courses' => ['BBA', 'BCA', 'B.Com', 'BJMC'],
            'page' => '/maims-admission.php'
        ],
        [
            'code' => 'MSI',
            'name' => 'Maharaja Surajmal Institute (MSI)',
            'short_name' => 'MSI',
            'location' => 'Janakpuri, New Delhi',
            'courses' => ['BBA', 'BCA', 'B.Com'],
            'page' => '/msi-admission.php'
        ],
        [
            'code' => 'JIMS',
            'name' => 'Jagan Institute of Management Studies (JIMS Rohini)',
            'short_name' => 'JIMS Rohini',
            'location' => 'Rohini, New Delhi',
            'courses' => ['BBA', 'BCA', 'PGDM (AICTE-approved, not an IPU degree)'],
            'page' => '/jims-admission.php'
        ],
        [
            'code' => 'IITM-INNOVATION',
            'name' => 'Institute of Innovation in Technology and Management (IITM)',
            'short_name' => 'IITM',
            'location' => 'Janakpuri, Delhi',
            'courses' => ['BBA', 'BCA', 'B.Com (Hons)'],
            'page' => '/iintm-admission.php'
        ],
        [
            'code' => 'IITM',
            'name' => 'Institute of Information Technology & Management (IITM)',
            'short_name' => 'IITM',
            'location' => 'Janakpuri, New Delhi',
            'courses' => ['BBA', 'BCA', 'B.Com', 'MBA'],
            'page' => '/iitm-admission.php'
        ],
        [
            'code' => 'HMR',
            'name' => 'HMR Institute of Technology & Management (HMR)',
            'short_name' => 'HMR',
            'location' => 'Hamidpur, New Delhi',
            'courses' => ['B.Tech', 'BBA', 'BCA'],
            'page' => '/hmr-admission.php'
        ],
        [
            'code' => 'MABS',
            'name' => 'Maharaja Agrasen Business School (MABS)',
            'short_name' => 'MABS',
            'location' => 'Rohini, New Delhi',
            'courses' => ['PGDM'],
            'page' => '/mabs-admission.php'
        ],
        [
            'code' => 'DIAS',
            'name' => 'Delhi Institute of Advanced Studies (DIAS)',
            'short_name' => 'DIAS',
            'location' => 'Rohini, New Delhi',
            'courses' => ['BBA', 'B.Com'],
            'page' => '/dias-admission.php'
        ],
        [
            'code' => 'Trinity',
            'name' => 'Trinity Institute of Professional Studies (TIPS)',
            'short_name' => 'TIPS',
            'location' => 'Dwarka, New Delhi',
            'courses' => ['BBA', 'BA LLB', 'BBA LLB', 'BCA', 'B.Com', 'BJMC'],
            'page' => '/tips-admission.php'
        ],
        // === 25 New Colleges ===
        [
            'code' => 'DTC',
            'name' => 'Delhi Technical Campus',
            'short_name' => 'DTC',
            'location' => 'Greater Noida, UP',
            'courses' => ['B.Tech CSE', 'B.Tech AIML', 'B.Tech AI&DS', 'B.Tech CST', 'BCA'],
            'page' => '/dtc-admission.php'
        ],
        [
            'code' => 'JEMTEC',
            'name' => 'JIMS Engineering Management Technical Campus',
            'short_name' => 'JEMTEC',
            'location' => 'Greater Noida, UP',
            'courses' => ['B.Tech', 'BBA', 'BA LLB', 'BBA LLB', 'BCA', 'B.Com'],
            'page' => '/jemtec-admission.php'
        ],
        [
            'code' => 'Echelon',
            'name' => 'Echelon Institute of Technology',
            'short_name' => 'Echelon',
            'location' => 'Faridabad, Haryana',
            'courses' => ['B.Tech', 'BBA', 'MCA', 'BCA'],
            'page' => '/echelon-admission.php'
        ],
        [
            'code' => 'DME',
            'name' => 'Delhi Metropolitan Education',
            'short_name' => 'DME',
            'location' => 'Noida, UP',
            'courses' => ['BBA', 'BA LLB', 'BBA LLB', 'BA(JMC)', 'LLM'],
            'page' => '/dme-admission.php'
        ],
        [
            'code' => 'CPJ',
            'name' => 'Chanderprabhu Jain College',
            'short_name' => 'CPJ',
            'location' => 'Narela, New Delhi',
            'courses' => ['BBA', 'BA LLB', 'BBA LLB', 'BCA', 'LLB', 'LLM'],
            'page' => '/cpj-admission.php'
        ],
        [
            'code' => 'Fairfield',
            'name' => 'Fairfield Institute of Management & Technology',
            'short_name' => 'Fairfield',
            'location' => 'Kapashera, New Delhi',
            'courses' => ['B.Tech', 'BBA', 'BA LLB', 'BBA LLB', 'BCA', 'B.Com', 'BJMC', 'B.Ed'],
            'page' => '/fairfield-admission.php'
        ],
        [
            'code' => 'RDIAS',
            'name' => 'Rukmini Devi Institute of Advanced Studies',
            'short_name' => 'RDIAS',
            'location' => 'Rohini, New Delhi',
            'courses' => ['BBA', 'B.Com'],
            'page' => '/rdias-admission.php'
        ],
        [
            'code' => 'GIBS',
            'name' => 'Gitarattan International Business School',
            'short_name' => 'GIBS',
            'location' => 'Rohini, New Delhi',
            'courses' => ['MBA', 'MBA-IB', 'BBA-MBA Integrated', 'BBA', 'BCA', 'BA LLB', 'BBA LLB', 'LLM'],
            'page' => '/gibs-admission.php'
        ],
        [
            'code' => 'JIMS_Kalkaji',
            'name' => 'Jagannath International Management School Kalkaji',
            'short_name' => 'JIMS Kalkaji',
            'location' => 'Kalkaji, New Delhi',
            'courses' => ['BBA', 'B.Com'],
            'page' => '/jims-kalkaji-admission.php'
        ],
        [
            'code' => 'JIMS_VK',
            'name' => 'Jagannath International Management School Vasant Kunj',
            'short_name' => 'JIMS VK',
            'location' => 'Vasant Kunj, New Delhi',
            'courses' => ['BBA', 'BCA'],
            'page' => '/jims-vasant-kunj-admission.php'
        ],
        [
            'code' => 'Ideal',
            'name' => 'Ideal Institute of Management and Technology',
            'short_name' => 'Ideal',
            'location' => 'Karkardooma, New Delhi',
            'courses' => ['BBA', 'BA LLB', 'BBA LLB', 'BCA', 'LLM'],
            'page' => '/ideal-admission.php'
        ],
        [
            'code' => 'KCC',
            'name' => 'KCC Institute of Legal & Higher Education',
            'short_name' => 'KCC',
            'location' => 'Greater Noida, UP',
            'courses' => ['BBA', 'BA LLB', 'BBA LLB', 'BCA', 'B.Com'],
            'page' => '/kcc-admission.php'
        ],
        [
            'code' => 'Tecnia',
            'name' => 'Tecnia Institute of Advanced Studies',
            'short_name' => 'Tecnia',
            'location' => 'Rohini, New Delhi',
            'courses' => ['BBA', 'MCA', 'BCA', 'B.Com', 'BJMC'],
            'page' => '/tecnia-admission.php'
        ],
        [
            'code' => 'NDIM',
            'name' => 'New Delhi Institute of Management',
            'short_name' => 'NDIM',
            'location' => 'Tughlakabad, New Delhi',
            'courses' => ['BBA', 'BCA'],
            'page' => '/ndim-admission.php'
        ],
        [
            'code' => 'MERI',
            'name' => 'Management Education & Research Institute',
            'short_name' => 'MERI',
            'location' => 'Janakpuri, New Delhi',
            'courses' => ['BBA', 'BCA', 'B.Com', 'BJMC'],
            'page' => '/meri-admission.php'
        ],
        [
            'code' => 'KasturiRam',
            'name' => 'Kasturi Ram College of Higher Education',
            'short_name' => 'Kasturi Ram',
            'location' => 'Narela, New Delhi',
            'courses' => ['BBA', 'BCA', 'B.Com', 'B.Ed'],
            'page' => '/kasturi-ram-admission.php'
        ],
        [
            'code' => 'Lingayas',
            'name' => 'Lingayas Lalita Devi Institute',
            'short_name' => 'Lingayas',
            'location' => 'Mandi, New Delhi',
            'courses' => ['BBA', 'BCA', 'B.Com', 'BJMC'],
            'page' => '/lingayas-admission.php'
        ],
        [
            'code' => 'DonBosco',
            'name' => 'Don Bosco Institute of Technology',
            'short_name' => 'Don Bosco',
            'location' => 'Okhla, New Delhi',
            'courses' => ['BBA', 'MCA', 'BCA', 'B.Com'],
            'page' => '/don-bosco-admission.php'
        ],
        [
            'code' => 'GTB4CEC',
            'name' => 'Guru Tegh Bahadur 4th Centenary Engineering College',
            'short_name' => 'GTB4CEC',
            'location' => 'Rajouri Garden, New Delhi',
            'courses' => ['B.Tech'],
            'page' => '/gtb4cec-admission.php'
        ],
        [
            'code' => 'BCIPS',
            'name' => 'Banarsidas Chandiwala Institute of Professional Studies',
            'short_name' => 'BCIPS',
            'location' => 'Dwarka/Kalkaji, New Delhi',
            'courses' => ['BBA', 'MCA', 'BCA', 'B.Com'],
            'page' => '/bcips-admission.php'
        ],
        [
            'code' => 'SGTBIMIT',
            'name' => 'Sri Guru Tegh Bahadur Institute of Management & IT',
            'short_name' => 'SGTBIMIT',
            'location' => 'GTK Road, New Delhi',
            'courses' => ['BBA', 'BCA', 'B.Com'],
            'page' => '/sgtbimit-admission.php'
        ],
        [
            'code' => 'Sirifort',
            'name' => 'Sirifort Institute of Management Studies',
            'short_name' => 'Sirifort',
            'location' => 'Rohini, New Delhi',
            'courses' => ['BBA', 'BCA', 'B.Com'],
            'page' => '/sirifort-admission.php'
        ],
        [
            'code' => 'GNIT',
            'name' => 'Greater Noida Institute of Technology',
            'short_name' => 'GNIT',
            'location' => 'Greater Noida, UP',
            'courses' => ['B.Tech'],
            'page' => '/gnit-admission.php'
        ],
        ['code' => 'BVICAM', 'name' => 'Bharati Vidyapeeth\'s Institute of Computer Applications & Management (BVICAM)', 'short_name' => 'BVICAM', 'location' => 'Paschim Vihar, New Delhi', 'courses' => [], 'page' => '/bvicam-admission.php'],
        ['code' => 'DSPSR', 'name' => 'Delhi School of Professional Studies and Research (DSPSR)', 'short_name' => 'DSPSR', 'location' => 'Rohini, New Delhi', 'courses' => [], 'page' => '/dspsr-admission.php'],
        ['code' => 'DIST', 'name' => 'Delhi Institute of Sciences & Technology (DIST)', 'short_name' => 'DIST', 'location' => 'Delhi NCR', 'courses' => [], 'page' => '/dist-admission.php'],
        ['code' => 'SBIT', 'name' => 'Shri Balwant Institute of Technology (SBIT)', 'short_name' => 'SBIT', 'location' => 'Sonipat, Haryana', 'courses' => [], 'page' => '/sbit-admission.php'],
        ['code' => 'MBS', 'name' => 'MBS College', 'short_name' => 'MBS', 'location' => 'Dwarka, New Delhi', 'courses' => [], 'page' => '/mbs-college-admission.php'],
        ['code' => 'USCT', 'name' => 'University School of Chemical Technology (USCT)', 'short_name' => 'USCT', 'location' => 'Dwarka, New Delhi', 'courses' => [], 'page' => '/usct-admission.php'],
    ],

    'faq' => [
        [
            'question' => 'How do I apply for B.Tech in IP University for 2027?',
            'answer' => 'Take JEE Main 2027 (Session 1 is in January 2027, Session 2 in April 2027), then register on the GGSIPU counselling portal when it opens, fill your college and branch choices and follow the allotment rounds. JEE Main ranks are used first; CUET UG is used only for seats left vacant. GGSIPU has not yet announced the 2027-28 dates. For free guidance call 9899991342.'
        ],
        [
            'question' => 'What is the cutoff for MSIT B.Tech?',
            'answer' => 'In 2026, MSIT CSE (first shift) closed at JEE Main rank 97,863 in round 1 and 1,30,100 in round 3 for Delhi general students. For students from outside Delhi it closed at 56,389 and 69,493. The full table is on https://ipu.co.in/msit-cutoff.php. Ranks change every year.'
        ],
        [
            'question' => 'What is management quota admission in IPU?',
            'answer' => 'Private unaided colleges may fill up to 10% of their seats through the management quota, on a merit list. You must meet the course eligibility and hold a valid score in the entrance test. University schools, government and minority colleges have no management quota. No one can promise a seat. See https://ipu.co.in/IP-University-management-quota-admission-eligibility-criteria.php or call 9899991342.'
        ],
        [
            'question' => 'Which are the best engineering colleges under IP University?',
            'answer' => 'Top engineering colleges under GGSIPU include: MAIT, MSIT, BVP, BPIT and VIPS, along with the university school USICT. Compare them at https://ipu.co.in/top-btech-colleges-delhi.php.'
        ],
        [
            'question' => 'What is the average package in MSIT B.Tech?',
            'answer' => 'Packages vary by branch and year. See the MSIT page for placement details: https://ipu.co.in/msit-admission.php.'
        ],
        [
            'question' => 'How much does admissions counselling cost?',
            'answer' => '100% FREE! Our counselling service is completely free. We guide students through the entire admission process, from eligibility check to final seat allotment, at no charge.'
        ]
    ],

    'admission_timeline' => [
        ['event' => 'JEE Main 2027 Session 1', 'timeline' => '20, 21, 22, 23, 24 and 28 January 2027', 'details' => 'Confirm the exact dates at jeemain.nta.nic.in'],
        ['event' => 'JEE Main 2027 Session 2', 'timeline' => 'April 2027', 'details' => 'Confirm the exact dates at jeemain.nta.nic.in'],
        ['event' => 'CLAT 2027', 'timeline' => 'Held on 6 December 2026', 'details' => 'Used first for BA LLB and BBA LLB'],
        ['event' => 'CUET UG 2027 and GGSIPU CET 2027', 'timeline' => 'Not announced yet (checked 27 December 2026)', 'details' => 'Confirm at cuet.nta.nic.in and ipu.ac.in'],
        ['event' => 'GGSIPU counselling registration', 'timeline' => 'To be announced by GGSIPU for 2027-28', 'details' => 'Register on the official GGSIPU counselling portal'],
        ['event' => 'Choice filling', 'timeline' => 'To be announced by GGSIPU for 2027-28', 'details' => 'Fill college and branch preferences (critical step)'],
        ['event' => 'Seat allotment rounds', 'timeline' => 'To be announced by GGSIPU for 2027-28', 'details' => 'Merit-based seat allocation in multiple rounds'],
        ['event' => 'Document verification and college reporting', 'timeline' => 'To be announced by GGSIPU for 2027-28', 'details' => 'Submit documents, verify eligibility and complete admission at the allotted college']
    ],

    'statistics' => [
        'free_first_call' => true,
        'top_courses' => ['B.Tech', 'MBA', 'BBA', 'B.Com', 'BJMC', 'BA LLB', 'BBA LLB', 'BA English', 'BA Economics'],
        'placement_note' => 'We do not quote average packages that a college has not published.'
    ]
];

// Seats and tuition come from the same official data file as the college pages, so the two cannot drift apart.
$official = require __DIR__ . '/../include/data/college-official-2026.php';
$course_label = ['btech' => 'B.Tech', 'mba' => 'MBA', 'mca' => 'MCA', 'bba' => 'BBA', 'bcom' => 'B.Com (Hons)', 'bca' => 'BCA', 'jmc' => 'BA (JMC)', 'eco' => 'BA (Hons) Economics', 'eng' => 'BA (Hons) English', 'ballb' => 'BA LLB', 'bballb' => 'BBA LLB'];
$held_pages = ['/usar-admission.php', '/adgitm-admission.php'];
$by_page = [];
foreach ($official['colleges'] as $rec) {
    if (empty($rec['page'])) continue;
    $seats = [];
    if (!empty($rec['btech'])) $seats['B.Tech'] = array_sum(array_map(function ($r) { return (int) $r[1] + (int) $r[2]; }, $rec['btech']));
    foreach ($course_label as $k => $label) if (isset($rec['seats'][$k])) $seats[$label] = (int) $rec['seats'][$k][0] + (int) $rec['seats'][$k][1];
    foreach (($rec['more'] ?? []) as $rows) foreach ($rows as $r) $seats[$r[0]] = (int) $r[1] + (int) $r[2];
    $fees = [];
    foreach (($rec['fee'] ?? []) as $k => $fee) {
        $runs = $k === 'llb' ? (isset($rec['seats']['ballb']) || isset($rec['seats']['bballb'])) : ($k === 'btech' ? !empty($rec['btech']) : isset($rec['seats'][$k]));
        if ($runs) $fees[$k === 'llb' ? 'BA LLB / BBA LLB' : ($course_label[$k] ?? strtoupper($k))] = $fee;
    }
    $by_page[$rec['page']] = [$seats, $fees, $rec['area'] ?? ''];
}
foreach ($knowledge_base['colleges'] as &$college) {
    if (in_array($college['page'], $held_pages, true) || !isset($by_page[$college['page']])) continue;
    list($seats, $fees, $area) = $by_page[$college['page']];
    if ($area) $college['location'] = $area;
    $college['courses'] = array_keys($seats);
    $college['seats'] = $seats;
    $college['seats_source'] = isset($seats['BBA']) ? 'GGSIPU seat notice 2026-27; the BBA number is from the 2025-26 list' : 'GGSIPU seat notice 2026-27';
    if ($fees) {
        $college['tuition_per_year_rs'] = $fees;
        $college['tuition_source'] = strpos($college['name'], 'University School') === 0 ? 'GGSIPU, 2026-27 batch' : 'Delhi government fee order, 2025-26';
    }
}
unset($college);

// Pages directory with content summaries
$pages = [
    ['url' => 'https://ipu.co.in/', 'title' => 'IP University Admission', 'type' => 'homepage', 'keywords' => ['ipu admission', 'ip university admission 2026']],
    ['url' => 'https://ipu.co.in/IPU-B-Tech-admission-2026.php', 'title' => 'B.Tech Admission in IP University', 'type' => 'admission-guide', 'keywords' => ['ipu btech admission', 'btech admission through cuet']],
    ['url' => 'https://ipu.co.in/mba-admission-ip-university.php', 'title' => 'MBA Admission in IP University', 'type' => 'admission-guide', 'keywords' => ['ipu mba admission']],
    ['url' => 'https://ipu.co.in/IPU-Law-Admission.php', 'title' => 'Law Admission in IP University', 'type' => 'admission-guide', 'keywords' => ['ipu ballb admission', 'ipu bballb admission']],
    ['url' => 'https://ipu.co.in/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'title' => 'BBA Admission in IP University', 'type' => 'admission-guide', 'keywords' => ['ipu bba admission']],
    ['url' => 'https://ipu.co.in/bcom-admission-ipu.php', 'title' => 'B.Com Admission in IP University', 'type' => 'admission-guide', 'keywords' => ['ipu b.com admission']],
    ['url' => 'https://ipu.co.in/ba-english-admission-ipu.php', 'title' => 'BA English Admission', 'type' => 'admission-guide', 'keywords' => ['ipu ba english admission']],
    ['url' => 'https://ipu.co.in/ba-economics-admission-ipu.php', 'title' => 'BA Economics Admission', 'type' => 'admission-guide', 'keywords' => ['ipu ba eco admission']],
    ['url' => 'https://ipu.co.in/GGSIPU-counselling-for-B-Tech-admission.php', 'title' => 'GGSIPU Counselling Process', 'type' => 'process-guide', 'keywords' => ['ipu counselling']],
    ['url' => 'https://ipu.co.in/IP-University-management-quota-admission-eligibility-criteria.php', 'title' => 'Management Quota Admission', 'type' => 'admission-guide', 'keywords' => ['ipu management quota', 'management quota admission']],
    ['url' => 'https://ipu.co.in/ipu-helpline-contact-number.php', 'title' => 'IPU Helpline & Contact', 'type' => 'contact', 'keywords' => ['ipu helpline', 'ipu contact number', 'ggsipu phone number']],
    ['url' => 'https://ipu.co.in/mait-admission.php', 'title' => 'MAIT Admission', 'type' => 'college-profile', 'keywords' => ['mait', 'mait admission']],
    ['url' => 'https://ipu.co.in/msit-admission.php', 'title' => 'MSIT Admission', 'type' => 'college-profile', 'keywords' => ['msit', 'msit admission']],
    ['url' => 'https://ipu.co.in/BPIT.php', 'title' => 'BPIT College Guide', 'type' => 'college-profile', 'keywords' => ['bpit']],
    ['url' => 'https://ipu.co.in/BVP.php', 'title' => 'BVP College Guide', 'type' => 'college-profile', 'keywords' => ['bvp']],
    ['url' => 'https://ipu.co.in/vips-admission.php', 'title' => 'VIPS Pitampura', 'type' => 'college-profile', 'keywords' => ['vips']],
    ['url' => 'https://ipu.co.in/usict-admission.php', 'title' => 'USICT Admission', 'type' => 'college-profile', 'keywords' => ['usict']],
    ['url' => 'https://ipu.co.in/usar-admission.php', 'title' => 'USAR Admission', 'type' => 'college-profile', 'keywords' => ['usar']],
    ['url' => 'https://ipu.co.in/usls-admission.php', 'title' => 'USLS Admission', 'type' => 'college-profile', 'keywords' => ['usls']],
    ['url' => 'https://ipu.co.in/usmc-admission.php', 'title' => 'USMC Admission', 'type' => 'college-profile', 'keywords' => ['usmc', 'bjmc']],
    ['url' => 'https://ipu.co.in/ushss-admission.php', 'title' => 'USHSS Admission', 'type' => 'college-profile', 'keywords' => ['ushss', 'ba economics', 'ba english']],
    ['url' => 'https://ipu.co.in/iintm-admission.php', 'title' => 'Institute of Innovation in Technology and Management (IITM) Admission', 'type' => 'college-profile', 'keywords' => ['iitm', 'innovation in technology', 'janakpuri']],
    ['url' => 'https://ipu.co.in/usms-admission.php', 'title' => 'USMS MBA Admission', 'type' => 'college-profile', 'keywords' => ['usms']],
    ['url' => 'https://ipu.co.in/college-admission-delhi.php', 'title' => 'College Admission in Delhi', 'type' => 'location-guide', 'keywords' => ['college admission in delhi']],
    ['url' => 'https://ipu.co.in/top-btech-colleges-delhi.php', 'title' => 'Top B.Tech Colleges Delhi', 'type' => 'comparison', 'keywords' => ['top btech college in delhi', 'btech college in delhi']],
    ['url' => 'https://ipu.co.in/ipu-colleges-list.php', 'title' => 'All IPU Colleges List', 'type' => 'directory', 'keywords' => ['list of college', 'top college', 'best college']],
    ['url' => 'https://ipu.co.in/blog.php', 'title' => 'IPU Admission Blog', 'type' => 'blog', 'keywords' => []],
    // Existing college pages
    ['url' => 'https://ipu.co.in/gtbit-admission.php', 'title' => 'GTBIT Admission', 'type' => 'college-profile', 'keywords' => ['gtbit', 'gtbit admission']],
    ['url' => 'https://ipu.co.in/adgitm-admission.php', 'title' => 'ADGITM Admission', 'type' => 'college-profile', 'keywords' => ['adgitm', 'adgitm admission']],
    ['url' => 'https://ipu.co.in/maims-admission.php', 'title' => 'MAIMS Admission', 'type' => 'college-profile', 'keywords' => ['maims', 'maims admission']],
    ['url' => 'https://ipu.co.in/msi-admission.php', 'title' => 'MSI Admission', 'type' => 'college-profile', 'keywords' => ['msi', 'msi admission']],
    ['url' => 'https://ipu.co.in/dias-admission.php', 'title' => 'DIAS Admission', 'type' => 'college-profile', 'keywords' => ['dias', 'dias admission']],
    ['url' => 'https://ipu.co.in/jims-admission.php', 'title' => 'JIMS Admission', 'type' => 'college-profile', 'keywords' => ['jims', 'jims rohini admission']],
    ['url' => 'https://ipu.co.in/iitm-admission.php', 'title' => 'IITM Admission', 'type' => 'college-profile', 'keywords' => ['iitm', 'iitm janakpuri admission']],
    ['url' => 'https://ipu.co.in/hmr-admission.php', 'title' => 'HMR Admission', 'type' => 'college-profile', 'keywords' => ['hmr', 'hmr admission']],
    ['url' => 'https://ipu.co.in/mabs-admission.php', 'title' => 'MABS Admission', 'type' => 'college-profile', 'keywords' => ['mabs', 'mabs mba admission']],
    ['url' => 'https://ipu.co.in/trinity-law-admission.php', 'title' => 'Trinity / TIPS Law Admission', 'type' => 'college-profile', 'keywords' => ['tips', 'trinity law admission']],
    // Additional course pages
    ['url' => 'https://ipu.co.in/bca-admission-ipu.php', 'title' => 'BCA Admission in IP University', 'type' => 'admission-guide', 'keywords' => ['ipu bca admission']],
    ['url' => 'https://ipu.co.in/barch-admission-ipu.php', 'title' => 'B.Arch Admission in IP University', 'type' => 'admission-guide', 'keywords' => ['ipu barch admission']],
    ['url' => 'https://ipu.co.in/llm-admission-ipu.php', 'title' => 'LLM Admission in IP University', 'type' => 'admission-guide', 'keywords' => ['ipu llm admission']],
    // New college pages (25 colleges)
    ['url' => 'https://ipu.co.in/dtc-admission.php', 'title' => 'DTC Admission', 'type' => 'college-profile', 'keywords' => ['dtc', 'delhi technical campus admission']],
    ['url' => 'https://ipu.co.in/jemtec-admission.php', 'title' => 'JEMTEC Admission', 'type' => 'college-profile', 'keywords' => ['jemtec', 'jemtec admission']],
    ['url' => 'https://ipu.co.in/echelon-admission.php', 'title' => 'Echelon Admission', 'type' => 'college-profile', 'keywords' => ['echelon', 'echelon institute admission']],
    ['url' => 'https://ipu.co.in/dme-admission.php', 'title' => 'DME Admission', 'type' => 'college-profile', 'keywords' => ['dme', 'delhi metropolitan education admission']],
    ['url' => 'https://ipu.co.in/cpj-admission.php', 'title' => 'CPJ College Admission', 'type' => 'college-profile', 'keywords' => ['cpj', 'chanderprabhu jain admission']],
    ['url' => 'https://ipu.co.in/fairfield-admission.php', 'title' => 'Fairfield Admission', 'type' => 'college-profile', 'keywords' => ['fairfield', 'fairfield institute admission']],
    ['url' => 'https://ipu.co.in/rdias-admission.php', 'title' => 'RDIAS Admission', 'type' => 'college-profile', 'keywords' => ['rdias', 'rukmini devi admission']],
    ['url' => 'https://ipu.co.in/gibs-admission.php', 'title' => 'GIBS Admission', 'type' => 'college-profile', 'keywords' => ['gibs', 'gitarattan admission']],
    ['url' => 'https://ipu.co.in/jims-kalkaji-admission.php', 'title' => 'JIMS Kalkaji Admission', 'type' => 'college-profile', 'keywords' => ['jims kalkaji', 'jims kalkaji admission']],
    ['url' => 'https://ipu.co.in/jims-vasant-kunj-admission.php', 'title' => 'JIMS Vasant Kunj Admission', 'type' => 'college-profile', 'keywords' => ['jims vasant kunj', 'jims vk admission']],
    ['url' => 'https://ipu.co.in/ideal-admission.php', 'title' => 'Ideal Institute Admission', 'type' => 'college-profile', 'keywords' => ['ideal', 'ideal institute admission']],
    ['url' => 'https://ipu.co.in/kcc-admission.php', 'title' => 'KCC Institute Admission', 'type' => 'college-profile', 'keywords' => ['kcc', 'kcc institute admission']],
    ['url' => 'https://ipu.co.in/tecnia-admission.php', 'title' => 'Tecnia Admission', 'type' => 'college-profile', 'keywords' => ['tecnia', 'tecnia institute admission']],
    ['url' => 'https://ipu.co.in/ndim-admission.php', 'title' => 'NDIM Admission', 'type' => 'college-profile', 'keywords' => ['ndim', 'new delhi institute of management admission']],
    ['url' => 'https://ipu.co.in/tips-admission.php', 'title' => 'TIPS Admission', 'type' => 'college-profile', 'keywords' => ['tips', 'trinity institute admission']],
    ['url' => 'https://ipu.co.in/meri-admission.php', 'title' => 'MERI Admission', 'type' => 'college-profile', 'keywords' => ['meri', 'meri institute admission']],
    ['url' => 'https://ipu.co.in/kasturi-ram-admission.php', 'title' => 'Kasturi Ram Admission', 'type' => 'college-profile', 'keywords' => ['kasturi ram', 'kasturi ram college admission']],
    ['url' => 'https://ipu.co.in/lingayas-admission.php', 'title' => 'Lingayas Admission', 'type' => 'college-profile', 'keywords' => ['lingayas', 'lingayas lalita devi admission']],
    ['url' => 'https://ipu.co.in/don-bosco-admission.php', 'title' => 'Don Bosco Admission', 'type' => 'college-profile', 'keywords' => ['don bosco', 'don bosco institute admission']],
    ['url' => 'https://ipu.co.in/gtb4cec-admission.php', 'title' => 'GTB4CEC Admission', 'type' => 'college-profile', 'keywords' => ['gtb4cec', 'guru tegh bahadur 4th centenary admission']],
    ['url' => 'https://ipu.co.in/bcips-admission.php', 'title' => 'BCIPS Admission', 'type' => 'college-profile', 'keywords' => ['bcips', 'banarsidas chandiwala admission']],
    ['url' => 'https://ipu.co.in/sgtbimit-admission.php', 'title' => 'SGTBIMIT Admission', 'type' => 'college-profile', 'keywords' => ['sgtbimit', 'sri guru tegh bahadur admission']],
    ['url' => 'https://ipu.co.in/sirifort-admission.php', 'title' => 'Sirifort Admission', 'type' => 'college-profile', 'keywords' => ['sirifort', 'sirifort institute admission']],
    ['url' => 'https://ipu.co.in/gnit-admission.php', 'title' => 'GNIT Admission', 'type' => 'college-profile', 'keywords' => ['gnit', 'greater noida institute admission']],
];

// Admission processes (structured for AI extraction)
$processes = [
    'btech' => [
        'title' => 'B.Tech Admission Process at IP University',
        'steps' => [
            'Appear in JEE Main (Session 1 in January, Session 2 in April)',
            'Check JEE Main result and rank (after each session)',
            'Register on GGSIPU counselling portal when GGSIPU opens it',
            'Fill college and branch preferences during choice filling',
            'Wait for seat allotment result',
            'Accept the allotted seat and choose whether to stay in for the next round',
            'Complete document verification at allotted college',
            'Pay admission fee and complete formalities',
        ],
        'contact' => 'Call 9899991342 for free step-by-step guidance',
    ],
    'mba' => [
        'title' => 'MBA Admission Process at IP University',
        'steps' => [
            'Take CAT, CMAT, the GGSIPU CET or CUET PG (used in this order)',
            'Register on GGSIPU counselling portal with your score',
            'Fill college preferences during choice filling',
            'Wait for seat allotment',
            'Complete document verification and admission',
        ],
        'contact' => 'Call 9899991342 for free MBA admission guidance',
    ],
    'law' => [
        'title' => 'Law (BA LLB / BBA LLB) Admission at IP University',
        'steps' => [
            'Take CLAT (used first). CUET UG is used only for vacant seats',
            'Register on GGSIPU counselling portal with your score',
            'Fill college preferences (USLLS, VIPS, etc.)',
            'Wait for seat allotment',
            'Complete document verification and admission',
        ],
        'contact' => 'Call 9899991342 for free law admission guidance',
    ],
];

// Route requests based on action parameter
switch ($action) {
    case 'overview':
        $response = $knowledge_base['overview'];
        break;
    case 'courses':
        $response = [
            'total' => count($knowledge_base['courses']),
            'courses' => $knowledge_base['courses']
        ];
        break;
    case 'colleges':
        $response = [
            'total' => count($knowledge_base['colleges']),
            'colleges' => $knowledge_base['colleges']
        ];
        break;
    case 'faq':
        $response = [
            'total' => count($knowledge_base['faq']),
            'faqs' => $knowledge_base['faq']
        ];
        break;
    case 'timeline':
        $response = [
            'year' => 2027,
            'note' => 'The 2026-27 admission cycle is over. GGSIPU has not yet announced the 2027-28 counselling dates; check https://ipu.ac.in. JEE Main dates: confirm at https://jeemain.nta.nic.in.',
            'events' => $knowledge_base['admission_timeline']
        ];
        break;
    case 'stats':
        $response = $knowledge_base['statistics'];
        break;
    case 'pages':
        $response = [
            'total' => count($pages),
            'pages' => $pages
        ];
        break;
    case 'processes':
        $response = $processes;
        break;
    case 'all':
        $response = array_merge($knowledge_base, ['pages' => $pages, 'processes' => $processes]);
        break;
    default:
        $response = [
            'error' => 'Unknown action',
            'available_actions' => ['overview', 'courses', 'colleges', 'faq', 'timeline', 'stats', 'pages', 'processes', 'all'],
            'example_url' => 'https://ipu.co.in/api/agent-data.php?action=courses'
        ];
        http_response_code(400);
}

echo json_encode(
    [
        'success' => true,
        'timestamp' => date('Y-m-d H:i:s'),
        'data' => $response,
        'meta' => [
            'source' => 'ipu.co.in',
            'version' => '3.1',
            'sources' => 'GGSIPU seat lists, brochures and cutoffs 2026-27; Delhi government fee order for 2025-26',
            'for_agents' => ['ChatGPT', 'Claude', 'Gemini', 'Bard', 'LLaMA', 'All AI Models']
        ]
    ],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
);
?>
