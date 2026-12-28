<?php
/**
 * Paid lander template (Google Ads Search final URLs under /lp/).
 * Spec: docs/seo/audits/2026-11-27/ads-landing-pages.md sections 3.2-3.4.
 *
 * Each /lp/<slug>.php sets $lp and includes this file:
 *   $lp = [
 *     'slug'           => 'mba-admission',          // canonical https://ipu.co.in/lp/<slug>.php
 *     'title'          => '<title> text',           // optional, defaults to h1
 *     'description'    => 'meta description',       // optional
 *     'h1'             => '<= 40 chars',
 *     'support'        => 'one support line',
 *     'h1_accent'      => 'tail of h1 shown in amber on its own line',   // optional, must be the end of h1
 *     'badges'         => ['short text', ..],                            // optional pills under the h1
 *     'notice'         => 'one line, amber edge',                        // optional
 *     'stats'          => [['value' => .., 'label' => ..], ..],          // optional strip under the hero
 *     A college_tables entry may also set 'cards' => true (columns: short name, full name, location, exams array,
 *     exam note; adds an exam filter) or 'collapse_after' => n (rows after n sit behind a "Show all" button).
 *     'course'         => 'value preset in the hidden course field of the form',
 *     'facts'          => [['label' => .., 'value' => .., 'source' => url, 'source_label' => optional]],
 *     'colleges'       => null | ['heading' => .., 'intro' => .., 'columns' => [..], 'rows' => [[..]], 'note' => .., 'source' => url],
 *     'faqs'           => [['q' => .., 'a' => ..]],
 *     'organic_url'    => '/full-guide.php',        // fallback organic page; the lander links out to it
 *     'organic_label'  => 'link text',              // optional
 *     'process'        => [['step', 'text'], ..],   // optional; default is GGSIPU counselling
 *     'show_trust_bar' => bool, // the About IP University text;                     // after the key facts; false on PGDM (not a GGSIPU programme)
 *   ];
 *
 * SEO: noindex, follow + self-canonical, no JSON-LD, never in sitemap.xml, never linked from organic pages.
 * Clock: hours are Mon-Sat 9 AM-7 PM IST. Tests inject the time with $lp_now (DateTimeImmutable) or,
 * only under the CLI / built-in dev server, the IPU_LP_NOW environment variable. Nothing a request
 * sends (query, body, headers, cookies) can change the clock.
 */

if (!defined('IPU_LP_BUSINESS_NAME')) {
    // Business name chosen by the owner, 2026-12-26.
    define('IPU_LP_BUSINESS_NAME', 'IPU Admission');
}
if (!defined('IPU_LP_PHONE_TEL'))  { define('IPU_LP_PHONE_TEL', '+919899991342'); }
if (!defined('IPU_LP_PHONE_SHOW')) { define('IPU_LP_PHONE_SHOW', '9899991342'); }

if (!function_exists('lp_e')) {
    function lp_e($s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

    /** Current time in IST. $injected wins; IPU_LP_NOW is honoured only under the CLI or the dev server. */
    function lp_now_ist(?DateTimeInterface $injected = null): DateTimeImmutable {
        $tz = new DateTimeZone('Asia/Kolkata');
        if ($injected !== null) {
            return DateTimeImmutable::createFromInterface($injected)->setTimezone($tz);
        }
        if (in_array(PHP_SAPI, ['cli', 'cli-server'], true)) {
            $env = getenv('IPU_LP_NOW');
            if (is_string($env) && $env !== '') {
                try { return new DateTimeImmutable($env, $tz); } catch (Exception $e) { /* fall through to the real clock */ }
            }
        }
        return new DateTimeImmutable('now', $tz);
    }

    /** ['open' => bool, 'reopens' => ''|'today'|'tomorrow'|'Monday']; open Mon-Sat 09:00-18:59 IST. */
    function lp_hours_state(DateTimeImmutable $now): array {
        $dow  = (int) $now->format('N');   // 1 = Monday .. 7 = Sunday
        $mins = (int) $now->format('G') * 60 + (int) $now->format('i');
        $workday = $dow <= 6;
        if ($workday && $mins >= 9 * 60 && $mins < 19 * 60) {
            return ['open' => true, 'reopens' => ''];
        }
        if ($workday && $mins < 9 * 60) {
            return ['open' => false, 'reopens' => 'today'];
        }
        // After 7 PM Mon-Fri -> tomorrow; after 7 PM Saturday or any time Sunday -> Monday.
        if ($dow <= 5) {
            return ['open' => false, 'reopens' => 'tomorrow'];
        }
        return ['open' => false, 'reopens' => 'Monday'];
    }

    function lp_phone_svg(int $size = 20): string {
        return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.36 11.36 0 003.58.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.58 1 1 0 01-.25 1.01l-2.2 2.2z"/></svg>';
    }

    /** One enquiry form, same contract as sidebar-enquiry.php / sendemail.php; course is a hidden preset. */
    function lp_form(string $id, string $course, string $heading, string $error = ''): void {
        ?>
<div class="lp-form" id="<?= lp_e($id) ?>">
  <p class="lp-form__heading"><?= lp_e($heading) ?></p>
  <p class="lp-form__sub">Leave your name and number. We will call you.</p>
  <form class="enquiry-form" method="POST" action="/sendemail.php" novalidate>
    <div style="position:absolute;left:-9999px" aria-hidden="true">
      <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>
    <input type="hidden" name="page_url" value="<?= lp_e($_SERVER['REQUEST_URI'] ?? '') ?>">
    <input type="hidden" name="form_loaded_at" value="">
    <?php require_once __DIR__ . '/../helpers/tracking.php'; ipu_tracking_inputs(); ?>
    <input type="hidden" name="course" value="<?= lp_e($course) ?>">
    <label class="lp-sr" for="<?= lp_e($id) ?>-name">Full name</label>
    <input class="ipu-input lp-input" id="<?= lp_e($id) ?>-name" type="text" name="name" placeholder="Full Name" required autocomplete="name">
    <label class="lp-sr" for="<?= lp_e($id) ?>-phone">Mobile number</label>
    <input class="ipu-input lp-input" id="<?= lp_e($id) ?>-phone" type="tel" name="phone" placeholder="Mobile Number" required inputmode="tel" autocomplete="tel" maxlength="20">
    <?php if ($error !== ''): ?>
    <div class="ipu-enquiry__error" role="alert"><?= lp_e($error) ?></div>
    <?php endif; ?>
    <button class="ipu-btn-primary lp-submit" type="submit">Request a Callback</button>
    <p class="lp-form__fine">We call back Mon&ndash;Sat, 9 AM&ndash;7 PM. No spam.</p>
  </form>
</div>
<?php
    }
}

// ---- inputs -------------------------------------------------------------------------------
$lp = $lp ?? [];
$lp_slug      = preg_replace('/[^a-z0-9-]/', '', (string) ($lp['slug'] ?? ''));
$lp_h1        = (string) ($lp['h1'] ?? '');
$lp_course    = (string) ($lp['course'] ?? 'Other');
$lp_facts     = is_array($lp['facts'] ?? null) ? $lp['facts'] : [];
$lp_colleges  = is_array($lp['colleges'] ?? null) ? $lp['colleges'] : null;
$lp_tables    = is_array($lp['college_tables'] ?? null) ? $lp['college_tables'] : ($lp_colleges ? [$lp_colleges] : []);   // one or more college tables
$lp_badges    = is_array($lp['badges'] ?? null) ? $lp['badges'] : [];
$lp_stats     = is_array($lp['stats'] ?? null) ? $lp['stats'] : [];
$lp_accent    = (string) ($lp['h1_accent'] ?? '');
$lp_faqs      = is_array($lp['faqs'] ?? null) ? $lp['faqs'] : [];
$lp_organic   = (string) ($lp['organic_url'] ?? '/');
$lp_hours     = lp_hours_state(lp_now_ist(isset($lp_now) && $lp_now instanceof DateTimeInterface ? $lp_now : null));

require_once __DIR__ . '/../helpers/form-gates.php';
$lp_form_error = ipu_page_form_error($form_error ?? null);

// ---- <head> via base-head.php (same GTM loader + phone_click listener as every page) -------
$head_title       = (string) ($lp['title'] ?? $lp_h1);
$head_description = isset($lp['description']) ? (string) $lp['description'] : null;
$head_robots      = 'noindex, follow';
$head_canonical   = 'https://ipu.co.in/lp/' . $lp_slug . '.php';
$skip_legacy_css  = true;
include __DIR__ . '/../base-head.php';
?>
<style>
  :root{ --action:#ff7a1a; --action-label:#0d1b6e; --ink:#0d1b6e; --border-strong:#d4d3df; }
  .lp-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
  .lp-header{position:static;background:#fff;border-bottom:1px solid var(--ipu-rule)}
  .lp-header__in{max-width:1140px;margin:0 auto;padding:14px 16px;font-weight:800;font-size:17px;color:var(--ipu-ink);line-height:1.4}
  .lp-wrap{max-width:1140px;margin:0 auto;padding:0 16px}
  .lp-hero{background:linear-gradient(135deg,var(--ipu-ink) 0%,var(--ipu-ink-2) 60%,var(--ipu-ink-3) 100%);color:#fff;padding:28px 0 32px;overflow:hidden}
  .lp-hero__grid{display:grid;gap:24px}
  .lp-hero h1{color:#fff;font-size:clamp(1.9rem,4.4vw,3rem);line-height:1.15;margin:0 0 14px;font-weight:800;letter-spacing:-.015em}
  .lp-hero h1 span{display:block;color:var(--ipu-amber)}
  .lp-badges{display:flex;flex-wrap:wrap;gap:8px;list-style:none;padding:0;margin:0 0 14px}
  .lp-badges li{background:rgba(255,255,255,.12);padding:5px 13px;border-radius:999px;font-size:13px;line-height:1.5;color:#fff}
  .lp-hero__lead{color:#fff;font-size:18px;font-weight:700;line-height:1.45;margin:0 0 8px;max-width:560px}
  .lp-hero__support{color:rgba(255,255,255,.9);font-size:16px;line-height:1.6;margin:0 0 14px;max-width:560px}
  .lp-notice{background:rgba(245,158,11,.16);border-left:3px solid var(--ipu-amber);border-radius:6px;padding:10px 14px;margin:0 0 18px;max-width:560px;font-size:14px;line-height:1.5;font-weight:500;color:#fff}
  a.lp-call{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:54px;padding:13px 28px;border-radius:999px;
    background:var(--action);color:var(--action-label);font-weight:800;font-size:17px;line-height:1.3;text-decoration:none;box-shadow:var(--ipu-cta-shadow)}
  a.lp-call:hover{background:#ff8a35;color:var(--action-label)}
  .lp-hero a:focus-visible,.lp-band a:focus-visible{outline:3px solid #fff;outline-offset:3px}
  .lp-section a:focus-visible,.lp-section button:focus-visible,.lp-faq summary:focus-visible{outline:3px solid var(--ipu-ink-2);outline-offset:2px}
  .lp-hours{font-size:14px;line-height:1.5;color:rgba(255,255,255,.85);margin:10px 0 0}
  .lp-hours strong{color:var(--ipu-amber)}
  .lp-form{background:#fff;border-radius:16px;padding:22px;box-shadow:var(--ipu-shadow-lg);color:var(--ipu-ink)}
  .lp-form__heading{font-size:19px;font-weight:800;color:var(--ipu-ink);margin:0 0 2px;text-align:center;line-height:1.35}
  .lp-form__sub{font-size:14px;color:#56617a;margin:0 0 14px;text-align:center;line-height:1.5}
  .lp-input{min-height:50px}
  .lp-submit{width:100%;min-height:52px}
  .lp-form__fine{font-size:12px;color:#64748b;margin:10px 0 0;text-align:center}
  .lp-stats{background:var(--ipu-ink);color:#fff;padding:22px 0}
  .lp-stats__grid{display:grid;grid-template-columns:repeat(3,1fr);margin:0 auto}
  .lp-stats__grid>div{display:flex;flex-direction:column-reverse;justify-content:flex-end;text-align:center;padding:0 8px;border-left:1px solid rgba(255,255,255,.16)}
  .lp-stats__grid>div:first-child{border-left:0}
  .lp-stats dd{margin:0;color:var(--ipu-amber);font-weight:800;font-size:clamp(1.3rem,4.2vw,2.5rem);line-height:1.2;white-space:nowrap}
  .lp-stats dt{font-weight:500;font-size:13px;line-height:1.4;color:rgba(255,255,255,.82);margin-top:4px}
  .lp-section{padding:40px 0}
  .lp-section h2,.lp-band h2{font-size:clamp(1.55rem,3vw,2.2rem);line-height:1.22;font-weight:800;color:var(--ipu-ink);letter-spacing:-.01em;margin:0 0 10px}
  .lp-section h2{text-align:center;text-wrap:balance}
  .lp-section p{margin:0 0 12px}
  .lp-section .lp-intro{text-align:center;max-width:660px;margin:0 auto 22px;color:#475067;line-height:1.6}
  .lp-alt{background:var(--ipu-bg)}
  /* exam filter + college cards */
  .lp-exams{border:0;padding:0;margin:0 0 18px;text-align:center}
  .lp-exams legend{float:none;width:100%;font-size:16px;font-weight:700;color:var(--ipu-ink);margin:0 0 10px;padding:0}
  .lp-exams__row{display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
  .lp-exams button{min-height:44px;padding:8px 18px;border-radius:999px;border:1.5px solid var(--ipu-rule-soft);background:#fff;color:var(--ipu-ink);font:inherit;font-size:15px;font-weight:700;cursor:pointer}
  .lp-exams button:hover{border-color:var(--ipu-ink-2)}
  .lp-exams button[aria-pressed="true"]{background:var(--ipu-ink);border-color:var(--ipu-ink);color:#fff}
  .lp-section .lp-exams__count{font-size:14px;color:#475067;margin:12px 0 0;min-height:1.6em}
  .lp-js-only{display:none}.lp-js .lp-js-only{display:block}
  .lp-cards{list-style:none;padding:0;margin:0;display:grid;gap:12px}
  .lp-card{background:#fff;border:1px solid var(--ipu-rule);border-radius:14px;overflow:hidden;display:flex;flex-direction:column}
  .lp-card[hidden]{display:none}
  .lp-card__top{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:14px 16px 0}
  .lp-card__top h3{font-size:19px;font-weight:800;color:var(--ipu-ink);margin:0;line-height:1.3}
  .lp-card__loc{flex:none;background:#eef3ff;color:#3a4a78;border-radius:999px;padding:3px 11px;font-size:13px;line-height:1.5}
  .lp-card__body{padding:4px 16px 14px;display:flex;flex-direction:column;flex:1}
  .lp-section .lp-card__full{font-size:14px;line-height:1.45;color:#475067;margin:0 0 10px}
  .lp-tags{display:flex;flex-wrap:wrap;gap:5px;list-style:none;padding:0;margin:0}
  .lp-tags li{border:1px solid var(--ipu-rule-soft);border-radius:6px;padding:2px 6px;font-size:12.5px;font-weight:600;line-height:1.5;color:var(--ipu-ink)}
  .lp-tags li.is-on{background:var(--ipu-amber);border-color:var(--ipu-amber)}
  .lp-section .lp-card__note{font-size:13px;color:#56617a;margin:8px 0 0;line-height:1.4}
  .lp-card--ask{background:linear-gradient(135deg,var(--ipu-ink) 0%,var(--ipu-ink-2) 100%);border:0;color:#fff;padding:20px;justify-content:center;align-items:flex-start;gap:4px}
  .lp-card--ask h3{color:#fff;font-size:20px;font-weight:800;margin:0;line-height:1.3}
  .lp-section .lp-card--ask p{color:rgba(255,255,255,.88);font-size:15px;line-height:1.5;margin:0 0 12px}
  .lp-card--ask a{display:inline-flex;align-items:center;min-height:46px;padding:10px 22px;border-radius:999px;border:1.5px solid #fff;color:#fff;font-weight:700;text-decoration:none}
  .lp-card--ask a:hover{background:rgba(255,255,255,.12)}
  /* tables */
  .lp-table{width:100%;border-collapse:collapse;font-size:15px;line-height:1.45}
  .lp-table th{background:#0d1b6e;color:#fff;text-align:left;padding:12px 14px;line-height:1.35;vertical-align:bottom}
  .lp-table td{padding:12px 14px;border-bottom:1px solid var(--ipu-rule)}
  .lp-table tr:last-child td{border-bottom:0}
  a.lp-college{color:#1d4ed8;font-weight:600;text-decoration:underline;text-underline-offset:3px}a.lp-college:hover{color:#0d1b6e}.lp-table td a.lp-college{display:inline-block;padding:4px 0}
  .lp-table td.is-muted{color:#64748b}
  .lp-js .lp-table tr.lp-more{display:none}.lp-js .lp-showall .lp-table tr.lp-more{display:table-row}
  .lp-js .lp-showbtn{display:flex;align-items:center;justify-content:center;margin:14px auto 0;min-height:46px;padding:10px 24px;border-radius:999px;border:1.5px solid var(--ipu-ink);background:#fff;color:var(--ipu-ink);font:inherit;font-weight:700;cursor:pointer}
  .lp-showbtn{display:none}
  .lp-js .lp-showall .lp-showbtn{display:none}
  .lp-section .lp-note{font-size:13px;line-height:1.55;color:#56617a;margin:12px auto 0;max-width:820px;text-align:center}
  /* full-width call band, as on the homepage */
  .lp-band{background:linear-gradient(135deg,var(--ipu-ink) 0%,var(--ipu-ink-2) 100%);color:#fff;padding:34px 0}
  .lp-band .lp-wrap{display:grid;gap:16px;justify-items:start}
  .lp-band h2{color:#fff;font-size:clamp(1.35rem,2.4vw,1.7rem);margin:0 0 4px}
  .lp-band p{color:rgba(255,255,255,.85);margin:0}
  .lp-facts{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;list-style:none;padding:0;margin:22px 0 0}
  .lp-fact{background:#fff;border:1px solid var(--ipu-rule);border-top:3px solid var(--ipu-amber);border-radius:10px;padding:16px 18px}
  .lp-section .lp-fact__label{font-size:14px;color:#56617a;font-weight:600;margin:0 0 4px}
  .lp-section .lp-fact__value{font-size:16px;font-weight:700;color:var(--ipu-ink);line-height:1.45;margin:0 0 8px}
  .lp-section .lp-fact__src{font-size:13px;color:#56617a;margin:0}
  .lp-steps{list-style:none;padding:0;margin:22px 0 18px;display:grid;gap:18px;counter-reset:lpstep}
  .lp-steps li{counter-increment:lpstep;position:relative;padding-left:54px;color:#334;line-height:1.6}
  .lp-steps li::before{content:counter(lpstep);position:absolute;left:0;top:0;width:40px;height:40px;border-radius:50%;background:var(--ipu-ink);color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center}
  .lp-steps strong{display:block;color:var(--ipu-ink);font-size:17px;line-height:1.4}
  .lp-stuck{text-align:center;margin-top:28px}.lp-stuck p{color:var(--ipu-ink);max-width:60ch;margin:0 auto 16px}
  .lp-about .lp-wrap>p{max-width:70ch;margin:0 auto;text-align:center}
  .lp-faq .lp-wrap{max-width:840px}
  .lp-faq details{border:1px solid var(--ipu-rule);border-radius:12px;margin-bottom:10px;background:#fff}
  .lp-faq h2{margin-bottom:20px}
  .lp-faq summary{cursor:pointer;min-height:54px;padding:13px 18px;font-weight:700;color:var(--ipu-ink);list-style:none;display:flex;align-items:center;justify-content:space-between;gap:12px;line-height:1.45}
  .lp-faq summary::-webkit-details-marker{display:none}
  .lp-faq summary::after{content:"+";color:var(--ipu-orange);font-size:22px;font-weight:700}
  .lp-faq details[open] summary::after{content:"\2212"}
  .lp-faq details p{padding:0 18px 16px;margin:0}
  .lp-end__links{display:flex;flex-wrap:wrap;gap:12px}
  a.lp-ghost{display:inline-flex;align-items:center;justify-content:center;min-height:54px;padding:13px 26px;border-radius:999px;border:1.5px solid rgba(255,255,255,.75);color:#fff;font-weight:700;font-size:17px;text-decoration:none}
  a.lp-ghost:hover{background:rgba(255,255,255,.1);color:#fff}
  .lp-footer{background:#091453;color:rgba(255,255,255,.75);font-size:13px;padding:24px 0}
  .lp-footer p{color:rgba(255,255,255,.75);margin:0 0 6px}
  .lp-footer a{color:#fff;text-decoration:underline}
  @media(max-width:599px){
    .lp-hero a.lp-call,.lp-band a.lp-call,a.lp-ghost{width:100%}
    .lp-band .lp-wrap,.lp-end__links{justify-items:stretch;width:100%}
    .lp-table{font-size:14px}.lp-table th,.lp-table td{padding:11px 10px}
    /* 4-column ranked table: rank, college, closing rank, seats must fit 360px without sideways scroll */
    .lp-table--ranked th,.lp-table--ranked td{padding:11px 7px}.lp-table--ranked{font-size:13.5px}
  }
  @media(min-width:600px){.lp-cards{grid-template-columns:repeat(2,1fr);gap:16px}.lp-stats dt{font-size:14px}.lp-stats{padding:32px 0}}
  @media(min-width:900px){
    .lp-hero{padding:56px 0}.lp-hero__grid{grid-template-columns:minmax(0,1fr) 410px;gap:56px;align-items:center}
    .lp-form{padding:28px}.lp-section{padding:60px 0}.lp-band{padding:42px 0}
    .lp-band .lp-wrap{grid-template-columns:1fr auto;align-items:center}
    .lp-cards{grid-template-columns:repeat(3,1fr);gap:20px}
    .lp-card__top{padding:20px 20px 0}.lp-card__body{padding:4px 20px 20px}
    .lp-card--ask{grid-column:span var(--ask-span,1);padding:24px 28px}
    .lp-steps{grid-template-columns:repeat(4,1fr);gap:32px}
  }
  @media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
<?php include __DIR__ . '/../components/sticky-cta-css.php'; ?>
</style>
<body>
<script>document.documentElement.classList.add('lp-js')</script>
<!-- GTM noscript fallback -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5GXCN7Z" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

<header class="lp-header">
  <div class="lp-header__in">IPU Admission Guide</div>
</header>

<main>
<section class="lp-hero" data-lines="<?= $lp_hours['open'] ? 'open' : 'closed' ?>">
  <div class="lp-wrap lp-hero__grid">
    <div>
<?php if ($lp_accent !== '' && substr($lp_h1, -strlen($lp_accent)) === $lp_accent): ?>
      <h1><?= lp_e(substr($lp_h1, 0, -strlen($lp_accent))) ?><span><?= lp_e($lp_accent) ?></span></h1>
<?php else: ?>
      <h1><?= lp_e($lp_h1) ?></h1>
<?php endif; ?>
<?php if ($lp_badges): ?>
      <ul class="lp-badges"><?php foreach ($lp_badges as $b): ?><li><?= lp_e($b) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<?php $lp_lead = 'Planning for IPU Admission 2027? Call for free guidance on courses, colleges and dates.'; if (!empty($lp['notice'])): ?>
      <p class="lp-hero__lead"><?= lp_e($lp_lead) ?></p>
<?php endif; ?>
      <p class="lp-hero__support"><?= lp_e($lp['support'] ?? '') ?></p>
      <p class="lp-notice"><?= lp_e(!empty($lp['notice']) ? $lp['notice'] : $lp_lead) ?></p>
      <a class="lp-call lp-primary" href="tel:<?= IPU_LP_PHONE_TEL ?>" data-cta-src="lp-hero"><?= lp_phone_svg(20) ?> Call Now: <?= IPU_LP_PHONE_SHOW ?></a>
<?php if ($lp_hours['open']): ?>
      <p class="lp-hours">Lines are open now. Mon&ndash;Sat, 9 AM&ndash;7 PM</p>
<?php else: ?>
      <p class="lp-hours"><strong>Lines open 9 AM <?= lp_e($lp_hours['reopens']) ?>.</strong> Leave your number in the form and we will call you then.</p>
<?php endif; ?>
    </div>
    <?php lp_form('enquiry-form', $lp_course, 'Get free help and guidance', $lp_form_error); ?>
  </div>
</section>

<?php if ($lp_stats): ?>
<section class="lp-stats" aria-label="At a glance">
  <dl class="lp-wrap lp-stats__grid">
<?php foreach ($lp_stats as $s): ?>
    <div><dt><?= lp_e($s['label'] ?? '') ?></dt><dd><?= lp_e($s['value'] ?? '') ?></dd></div>
<?php endforeach; ?>
  </dl>
</section>
<?php endif; ?>

<?php $lp_print_band = static function () { ?>
<section class="lp-band">
  <div class="lp-wrap">
    <div><h2>Need help choosing a college?</h2><p>Get free guidance on courses, colleges and fees. Mon&ndash;Sat, 9 AM&ndash;7 PM.</p></div>
    <a class="lp-call" href="tel:<?= IPU_LP_PHONE_TEL ?>" data-cta-src="lp-mid"><?= lp_phone_svg(20) ?> Call Now: <?= IPU_LP_PHONE_SHOW ?></a>
  </div>
</section>
<?php }; ?>
<?php $lp_print_cards = static function (array $list): void {
    $exams = [];
    foreach ($list['rows'] as $row) { foreach ($row['exams'] as $x) { $exams[$x] = true; } }
    $n = count($list['rows']); $rest = (3 - $n % 3) % 3; ?>
    <div class="lp-list" data-exam-list>
      <fieldset class="lp-exams lp-js-only">
        <legend>Which exam have you taken?</legend>
        <div class="lp-exams__row">
          <button type="button" data-exam="" aria-pressed="true">Any</button>
<?php foreach (array_keys($exams) as $x): ?>
          <button type="button" data-exam="<?= lp_e($x) ?>" aria-pressed="false"><?= lp_e($x) ?></button>
<?php endforeach; ?>
        </div>
        <p class="lp-exams__count" role="status">Tap an exam to see which of these <?= $n ?> colleges accept it.</p>
      </fieldset>
      <ul class="lp-cards" style="--ask-span:<?= $rest ?: 3 ?>">
<?php foreach ($list['rows'] as $row): ?>
        <li class="lp-card" data-exams="<?= lp_e(implode(' ', $row['exams'])) ?>">
          <div class="lp-card__top"><h3><?php if (!empty($row['url'])): ?><a class="lp-college" href="<?= lp_e($row['url']) ?>"><?= lp_e($row['short']) ?></a><?php else: ?><?= lp_e($row['short']) ?><?php endif; ?></h3><span class="lp-card__loc"><?= lp_e($row['location']) ?></span></div>
          <div class="lp-card__body">
            <p class="lp-card__full"><?= lp_e($row['name']) ?></p>
            <ul class="lp-tags" aria-label="Entrance scores accepted"><?php foreach ($row['exams'] as $x): ?><li data-tag="<?= lp_e($x) ?>"><?= lp_e($x) ?></li><?php endforeach; ?></ul>
<?php if (!empty($row['exam_note'])): ?>
            <p class="lp-card__note"><?= lp_e($row['exam_note']) ?></p>
<?php endif; ?>
          </div>
        </li>
<?php endforeach; ?>
        <li class="lp-card lp-card--ask">
          <h3>Not sure which one fits your score?</h3>
          <p>Leave your number. We will go through your score, budget and location with you.</p>
          <a href="#enquiry-form" data-cta-src="lp-cards-enquire">Request a callback</a>
        </li>
      </ul>
    </div>
<?php }; ?>
<?php $lp_print_tables = static function () use ($lp_tables, $lp_print_cards, $lp_print_band) { ?>
<?php foreach ($lp_tables as $i => $lp_colleges): if (empty($lp_colleges['rows'])) { continue; }
    $keep = (int) ($lp_colleges['collapse_after'] ?? 0);
    $hidden = $keep > 0 && count($lp_colleges['rows']) > $keep; ?>
<section class="lp-section<?= $i % 2 ? '' : ' lp-alt' ?>">
  <div class="lp-wrap">
    <h2><?= lp_e($lp_colleges['heading'] ?? 'Colleges') ?></h2>
<?php if (!empty($lp_colleges['intro'])): ?>
    <p class="lp-intro"><?= lp_e($lp_colleges['intro']) ?></p>
<?php endif; ?>
<?php if (!empty($lp_colleges['cards'])): $lp_print_cards($lp_colleges); else: ?>
    <div class="lp-tablebox">
      <div class="ipu-tablewrap">
        <table class="lp-table<?= count($lp_colleges['columns'] ?? []) > 3 ? ' lp-table--ranked' : '' ?>">
          <thead><tr><?php foreach ($lp_colleges['columns'] ?? [] as $c): ?><th scope="col"><?= lp_e($c) ?></th><?php endforeach; ?></tr></thead>
          <tbody>
<?php foreach (array_values($lp_colleges['rows']) as $k => $row): ?>
            <tr<?= $hidden && $k >= $keep ? ' class="lp-more"' : '' ?>><?php foreach ($row as $cell): ?><td<?= $cell === 'Not published' ? ' class="is-muted"' : '' ?>><?php if (is_array($cell)): ?><?php if (!empty($cell['url'])): ?><a class="lp-college" href="<?= lp_e($cell['url']) ?>"><?= lp_e($cell['text']) ?></a><?php else: ?><?= lp_e($cell['text']) ?><?php endif; ?><?php else: ?><?= lp_e($cell) ?><?php endif; ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
<?php if ($hidden): ?>
      <button type="button" class="lp-showbtn">Show all <?= count($lp_colleges['rows']) ?> colleges</button>
<?php endif; ?>
    </div>
<?php endif; ?>
<?php if (!empty($lp_colleges['note']) || !empty($lp_colleges['source'])): ?>
    <p class="lp-note"><?= lp_e($lp_colleges['note'] ?? '') ?><?php if (!empty($lp_colleges['source'])): ?> Source: <a href="<?= lp_e($lp_colleges['source']) ?>" target="_blank" rel="noopener"><?= lp_e($lp_colleges['source_label'] ?? 'official notice (PDF)') ?></a>.<?php endif; ?></p>
<?php endif; ?>
  </div>
</section>
<?php if ($i === 0) { $lp_print_band(); } ?>
<?php endforeach; ?>
<?php }; ?>
<?php if (!empty($lp['tables_first'])) { $lp_print_tables(); } ?>

<?php if ($lp_facts): ?>
<section class="lp-section lp-alt">
  <div class="lp-wrap">
    <h2>Key facts</h2>
    <ul class="lp-facts">
<?php foreach ($lp_facts as $f): ?>
      <li class="lp-fact">
        <p class="lp-fact__label"><?= lp_e($f['label'] ?? '') ?></p>
        <p class="lp-fact__value"><?= lp_e($f['value'] ?? '') ?></p>
<?php if (!empty($f['source'])): ?>
        <p class="lp-fact__src">Source: <a href="<?= lp_e($f['source']) ?>" target="_blank" rel="noopener"><?= lp_e($f['source_label'] ?? 'official notice') ?></a></p>
<?php endif; ?>
      </li>
<?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($lp['show_trust_bar'])): ?>
<section class="lp-section lp-about">
  <div class="lp-wrap">
    <h2>One of Delhi's top universities</h2>
    <p>Guru Gobind Singh Indraprastha University (IP University) is a Delhi government university with the NAAC A++ grade, the highest NAAC gives. Its colleges across Delhi NCR teach management, law, engineering, commerce and media, and your degree comes from the university itself.</p>
  </div>
</section>
<?php endif; ?>

<section class="lp-section">
  <div class="lp-wrap">
    <h2>Admission process, step by step</h2>
    <ol class="lp-steps">
<?php foreach ($lp['process'] ?? [
    ['Fill the form', 'Register for the entrance test, then for GGSIPU counselling, on the official website.'],
    ['Take part in counselling', 'Fill your college choices in order. Seats are allotted round by round on your rank.'],
    ['Pay the fee', 'Pay the part academic fee online to confirm the seat you are allotted.'],
    ['Report to the college', 'Visit your college with your original documents and complete the admission.'],
] as $s): ?>
      <li><strong><?= lp_e($s[0]) ?></strong><?= lp_e($s[1]) ?></li>
<?php endforeach; ?>
    </ol>
    <div class="lp-stuck">
      <p><strong>Confused at any step?</strong> Connect with us for help. We guide you from the form to your first day at college.</p>
      <a class="lp-call" href="tel:<?= IPU_LP_PHONE_TEL ?>" data-cta-src="lp-process"><?= lp_phone_svg(20) ?> Call Now: <?= IPU_LP_PHONE_SHOW ?></a>
    </div>
  </div>
</section>

<?php if (empty($lp['tables_first'])) { $lp_print_tables(); } ?>

<?php if (!$lp_tables) { $lp_print_band(); } ?>

<?php if ($lp_faqs): ?>
<section class="lp-section lp-faq<?= empty($lp['tables_first']) ? '' : ' lp-alt' ?>">
  <div class="lp-wrap">
    <h2>Questions</h2>
<?php foreach ($lp_faqs as $q): ?>
    <details>
      <summary><?= lp_e($q['q'] ?? '') ?></summary>
      <p><?= lp_e($q['a'] ?? '') ?></p>
    </details>
<?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="lp-band lp-end">
  <div class="lp-wrap">
    <div><h2>Get help with your admission today</h2><p>Call for free guidance, Mon&ndash;Sat, 9 AM&ndash;7 PM, or leave your number and we will call you back.</p></div>
    <div class="lp-end__links">
      <a class="lp-call" href="tel:<?= IPU_LP_PHONE_TEL ?>" data-cta-src="lp-footer"><?= lp_phone_svg(20) ?> Call Now: <?= IPU_LP_PHONE_SHOW ?></a>
      <a class="lp-ghost" href="#enquiry-form" data-cta-src="lp-footer-enquire">Request a callback</a>
    </div>
  </div>
</section>
</main>

<footer class="lp-footer">
  <div class="lp-wrap">
    <p><strong><?= lp_e(IPU_LP_BUSINESS_NAME) ?></strong> &middot; Phone <?= IPU_LP_PHONE_SHOW ?> &middot; Mon&ndash;Sat, 9 AM&ndash;7 PM</p>
    <div data-nosnippet><p>Independent admission guidance by <?= lp_e(IPU_LP_BUSINESS_NAME) ?>. Not affiliated with GGSIPU. Official site: <a href="https://ipu.ac.in" target="_blank" rel="noopener">ipu.ac.in</a></p></div>
    <p><a href="<?= lp_e($lp_organic) ?>"><?= lp_e($lp['organic_label'] ?? 'Read the full guide') ?></a> &middot; <a href="/privacy-policy.php">Privacy Policy &amp; Terms</a></p>
  </div>
</footer>

<?php include __DIR__ . '/../components/sticky-cta.php'; ?>
<?php include __DIR__ . '/../components/cta-listener.php'; ?>
<script>
(function(){
  document.querySelectorAll('.lp-showbtn').forEach(function(b){
    b.addEventListener('click', function(){ b.parentNode.classList.add('lp-showall'); });
  });
  document.querySelectorAll('[data-exam-list]').forEach(function(box){
    var btns = box.querySelectorAll('button[data-exam]'), cards = box.querySelectorAll('.lp-card[data-exams]'), out = box.querySelector('[role="status"]'), first = out.textContent;
    btns.forEach(function(b){
      b.addEventListener('click', function(){
        var x = b.getAttribute('data-exam'), n = 0;
        btns.forEach(function(o){ o.setAttribute('aria-pressed', o === b ? 'true' : 'false'); });
        cards.forEach(function(c){
          var ok = !x || c.getAttribute('data-exams').split(' ').indexOf(x) > -1;
          c.hidden = !ok; if (ok) n++;
          c.querySelectorAll('[data-tag]').forEach(function(t){ t.classList.toggle('is-on', !!x && t.getAttribute('data-tag') === x); });
        });
        box.querySelector('.lp-cards').style.setProperty('--ask-span', (3 - n % 3) % 3 || 3);
        out.textContent = x ? n + ' of ' + cards.length + ' colleges here accept ' + x + '.' : first;
      });
    });
  });
})();
</script>
<script src="/assets/js/app.js?v=20261226" defer></script>
</body>
</html>
