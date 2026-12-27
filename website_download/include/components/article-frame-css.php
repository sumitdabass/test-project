<?php
/**
 * Styles for the article frame (course, college, blog pages). Include in <head> after base-head.php.
 * Opt-in per page, so the homepage and unconverted pages are untouched.
 * Pair with class "ipu-frame" on .ipu-body and components/jump-links.php.
 */
?>
<style>
.ipu-frame{grid-template-areas:"intro" "jump" "aside" "rest"}
.ipu-frame .ipu-jump{grid-row:2/-1;grid-column:1;align-self:start;position:sticky;top:0;z-index:50;min-width:0;background:#fff;border-bottom:1px solid var(--ipu-rule);margin:0 -16px}
.ipu-frame .ipu-jump ul{display:flex;gap:8px;overflow-x:auto;list-style:none;margin:0;padding:8px 16px;scrollbar-width:none}
.ipu-frame .ipu-jump ul::-webkit-scrollbar{display:none}
.ipu-frame .ipu-jump a{display:flex;align-items:center;min-height:40px;padding:0 14px;white-space:nowrap;border:1px solid #c5d0ee;border-radius:999px;color:#1a3a9c;font-size:14px;font-weight:600;text-decoration:none;background:#fff;transition:none}
.ipu-frame .ipu-jump a:hover,.ipu-frame .ipu-jump a[aria-current]{background:#1a3a9c;border-color:#1a3a9c;color:#fff!important}
.ipu-frame .ipu-jump a:focus-visible{outline:3px solid #ff7a1a;outline-offset:2px}
.ipu-frame{grid-template-rows:auto 57px auto auto}
.ipu-frame h2[id],.ipu-frame #enquiry-form{scroll-margin-top:72px}
.ipu-answer{background:var(--ipu-bg);border-radius:12px;padding:18px;margin-bottom:28px}
.ipu-answer p:last-child{margin:0}
.ipu-frame .ipu-body__rest h2:not(:first-child){margin-top:40px}
.ipu-frame .ipu-body__rest .ipu-cta-card{margin:32px 0}
.ipu-frame .ipu-faq{margin-top:40px}
.ipu-frame .ipu-tablewrap{margin:0 0 16px}
.ipu-frame .ipu-tablewrap table{width:100%;border-collapse:collapse;font-size:15px}
.ipu-frame .ipu-tablewrap th{background:#0d1b6e;color:#fff;text-align:left}
.ipu-frame .ipu-tablewrap th,.ipu-frame .ipu-tablewrap td{padding:10px 14px}
.ipu-frame .ipu-tablewrap tbody tr{border-bottom:1px solid var(--ipu-rule)}
.ipu-frame .ipu-tablewrap tbody tr:last-child{border-bottom:0}
.ipu-frame .ipu-more summary{cursor:pointer;min-height:48px;padding:12px 16px;margin-bottom:12px;border:1px solid var(--ipu-rule);border-radius:12px;font-weight:700;color:#1a3a9c}
.ipu-frame .ipu-more summary:focus-visible{outline:3px solid #ff7a1a}
.ipu-frame .ipu-src{font-size:13px;color:#4a5568;margin:0 0 20px}
.ipu-frame .ipu-body__intro p>a,.ipu-frame .ipu-body__rest p>a,.ipu-frame .ipu-body__rest li>a{display:inline}
.ipu-frame .ipu-session{border-left:4px solid #ff7a1a;background:#fff8f2;padding:12px 16px;border-radius:0 8px 8px 0}
.ipu-frame .ipu-body__rest h3{margin-top:24px}
/* Outside Mon-Sat 9-7 the callback leads and Call stays visible (class set by jump-links.php) */
.ipu-closed .ipu-page-hero__enquire{order:-1;background:#ff7a1a!important;border-color:#ff7a1a!important;color:#0d1b6e!important}
.ipu-closed a.ipu-page-hero__call.ipu-page-hero__call{background:transparent!important;border:1.5px solid rgba(255,255,255,.5)!important;color:#fff!important;box-shadow:none!important}
.ipu-closed .ipu-enquiry__phone-badge{display:none}
.ipu-closed .ipu-page-hero__call svg{fill:#fff!important}
@media(min-width:992px){.ipu-frame{grid-template-areas:"intro aside" "jump aside" "rest aside";grid-template-rows:auto 57px auto}.ipu-frame .ipu-jump{margin:0}.ipu-frame .ipu-jump ul{padding:8px 0}}
@media(max-width:768px){html body a.go-top,html body a.go-top.active{display:none!important}}
</style>
