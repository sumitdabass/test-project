<?php
// Paid lander (Google Ads, PGDM admission Delhi ad group). noindex; not linked from organic pages; not in sitemap.xml.
// PGDM is an AICTE-approved diploma, not a GGSIPU programme: no trust bar, no college table (owner list pending).
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('nocache'); session_start(); }
require_once __DIR__ . '/../include/form-handler.php';

$lp = [
    'slug'        => 'pgdm-admission',
    'title'       => 'PGDM Admission in Delhi NCR | Call 9899991342',
    'description' => 'PGDM admission in Delhi NCR: AICTE-approved diploma, institute-run selection, application season and how it compares with an IPU MBA. Independent guidance.',
    'h1'          => 'PGDM Admission in Delhi NCR',
    'support'     => 'Talk to an admission expert about PGDM colleges, exams, fees and deadlines. Free first call.',
    'course'      => 'PGDM',
    'facts'       => [
        ['label' => 'What a PGDM is', 'value' => 'A diploma from an AICTE-approved autonomous institute, not a GGSIPU programme', 'source' => '/mba-vs-pgdm.php', 'source_label' => 'MBA vs PGDM guide (sources listed there)'],
        ['label' => 'How you get in', 'value' => 'Each institute runs its own application and selection, outside IPU counselling', 'source' => '/mba-vs-pgdm.php', 'source_label' => 'MBA vs PGDM guide'],
        ['label' => 'When to apply', 'value' => 'Applications usually run from about September to March, with GD/PI from December to April', 'source' => '/mba-vs-pgdm.php', 'source_label' => 'MBA vs PGDM guide'],
        ['label' => 'Before you pay', 'value' => 'Check the institute\'s AICTE approval and, if you need MBA equivalence, its AIU status', 'source' => 'https://www.aiu.ac.in/', 'source_label' => 'aiu.ac.in'],
    ],
    'colleges'    => null,
    'faqs'        => [
        ['q' => 'Is this the official GGSIPU office?', 'a' => 'No. This is an independent admission guidance service, not affiliated with GGSIPU or any PGDM institute. PGDM is not a GGSIPU programme.'],
        ['q' => 'Is a PGDM the same as an MBA?', 'a' => 'Not automatically. A PGDM is a diploma from an AICTE-approved autonomous institute. Whether it counts as equal to an MBA depends on AIU equivalence for that programme, so check it before you pay a fee.'],
        ['q' => 'Can you guarantee a PGDM seat?', 'a' => 'No. Each institute selects its own students. We help you shortlist institutes, track deadlines and prepare your applications.'],
        ['q' => 'Can I apply for PGDM and IPU MBA in the same year?', 'a' => 'Yes. PGDM applications usually run from about September to March, while IPU MBA counselling runs from June to September. Read each institute\'s refund rules before paying a seat deposit.'],
        ['q' => 'Do I pay for the first call?', 'a' => 'No. The first call is free.'],
    ],
    'organic_url'    => '/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php',
    'organic_label'  => 'Read the full PGDM guide',
    'show_trust_bar' => false,
];
include __DIR__ . '/../include/templates/paid-lander.php';
