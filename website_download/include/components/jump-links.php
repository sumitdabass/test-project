<?php
/**
 * Jump links that stay at the top while the reader scrolls the article.
 *   $jump_links = [['Fees', 'fees'], ['FAQ', 'faq']];   // [label, id of an <h2>]
 * Place between .ipu-body__intro and .ipu-body__aside; needs article-frame-css.php and .ipu-frame.
 */
$jump_links = $jump_links ?? [];
if (empty($jump_links)) return;
?>
<nav class="ipu-jump" aria-label="On this page"><ul>
<?php foreach ($jump_links as [$jump_label, $jump_id]): ?>
  <li><a href="#<?= htmlspecialchars($jump_id) ?>"><?= htmlspecialchars($jump_label) ?></a></li>
<?php endforeach; ?>
</ul></nav>
<script>
(function(){
  // Calling hours in India, worked out in the browser because pages may be cached.
  var d=new Date(Date.now()+198e5),h=d.getUTCHours();
  if(d.getUTCDay()===0||h<9||h>=19){document.documentElement.classList.add('ipu-closed');
    var e=document.querySelector('.ipu-page-hero__enquire');if(e)e.textContent='Request a callback';}
  document.addEventListener('DOMContentLoaded',function(){
    if(!('IntersectionObserver' in window))return;
    var links=[].slice.call(document.querySelectorAll('.ipu-jump a')),bar=document.querySelector('.ipu-jump ul');
    var heads=links.map(function(a){return document.getElementById(a.hash.slice(1))}),on=-1,tick=false;
    function mark(){tick=false;var n=-1;heads.forEach(function(x,i){if(x&&x.getBoundingClientRect().top<120)n=i});
      if(n===on)return;if(on>-1)links[on].removeAttribute('aria-current');on=n;
      if(n>-1){links[n].setAttribute('aria-current','true');bar.scrollLeft=links[n].parentNode.offsetLeft-bar.offsetLeft-16}}
    addEventListener('scroll',function(){if(!tick){tick=true;requestAnimationFrame(mark)}},{passive:true});
  });
})();
</script>
