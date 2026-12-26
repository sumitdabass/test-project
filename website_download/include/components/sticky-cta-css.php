<?php // Shared with base-nav.php and the paid-lander template: keep output byte-identical. ?>
  /* Mobile sticky bar — Call(7) + Enquire(3), mobile only */
  @media(max-width:768px){
    .mobile-call-cta{background:#fff !important;padding:10px 12px calc(10px + env(safe-area-inset-bottom)) !important;
      border-top:1px solid var(--border-strong);box-shadow:0 -2px 10px rgba(5,0,56,.08) !important;
      display:flex !important;gap:8px;align-items:stretch}
    .mobile-call-btn{flex:7 1 0;width:auto !important;background:var(--action) !important;color:var(--action-label) !important;
      border-radius:999px !important;min-height:50px;font-size:16px;font-weight:800;box-shadow:none !important;margin:0}
    .mobile-call-btn svg{fill:var(--action-label)}
    .mobile-enquire-btn{flex:3 1 0;display:flex;align-items:center;justify-content:center;min-height:50px;
      background:#fff;border:1.5px solid var(--ink);border-radius:999px;color:var(--ink);font-weight:800;
      font-size:15px;text-decoration:none;white-space:nowrap}
    body{padding-bottom:74px}
  }
  @media(min-width:769px){ .mobile-call-cta{display:none !important} }
