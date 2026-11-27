<?php // Shared with base-nav.php and the paid-lander template: keep output byte-identical. ?>
<script>
(function(){
  document.addEventListener('click', function(e){
    if(!e.target.closest) return;
    // Tagged CTA wins; any other tel: tap still counts, as 'untagged'. One push per click.
    var el = e.target.closest('[data-cta-src]') || e.target.closest('a[href^="tel:"]');
    if(!el) return;
    var src = el.getAttribute('data-cta-src') || 'untagged';
    var evt = src.indexOf('enquire') > -1 ? 'cta_enquire' : 'cta_call';
    // dataLayer only: GTM reads it; calling gtag too would double-count when both exist.
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: evt, cta_src: src, page_path: location.pathname });
  }, true);
})();
</script>
