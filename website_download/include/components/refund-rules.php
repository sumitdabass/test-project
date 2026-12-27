<?php
/** GGSIPU 2026-27 refund rules. Set $refund_brochure to 'pg' or 'ug' before including. The brochure prints no percentages, so none are shown. */
$refund_pg = ($refund_brochure ?? 'ug') === 'pg';
$refund_base = 'https://www.ipu.ac.in/adm2026/adm2026br/' . ($refund_pg ? 'br280126pgprg' : 'br280126ugprg') . '/';
$refund_link = fn($ch, $label) => '<a href="' . $refund_base . $ch . '.pdf" target="_blank" rel="noopener">' . $label . '</a>';
?>
<p>GGSIPU follows the UGC refund policy. The 2026-27 brochure does not print refund percentages, but it sets these rules:</p>
<ul>
  <li><strong>Online counselling:</strong> withdraw in your own login, within the dates in the counselling schedule. Rs. 1,000 or the amount that applies is deducted and the rest is refunded.</li>
  <li><strong>Offline counselling:</strong> give the Appendix 9 withdrawal form to the Academic Branch of the University.</li>
  <li><strong>Late requests:</strong> after online counselling, a refund request made after the last date is not accepted.</li>
  <li><strong>When you get the money:</strong> after all counselling rounds are over, in the bank account given in your application form.</li>
  <li><strong>Balance fee paid at the college:</strong> apply to the college with Appendix 11.</li>
</ul>
<p>Source: GGSIPU <?php echo $refund_pg ? 'PG' : 'UG'; ?> Brochure 2026-27, <?php echo $refund_link('ch10', 'Chapter 10') . ', ' . $refund_link('ch11', 'Chapter 11') . ' and ' . $refund_link('ch16', 'Part G'); ?>.</p>
<?php unset($refund_brochure, $refund_pg, $refund_base, $refund_link); ?>
