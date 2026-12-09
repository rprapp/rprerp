<?php require __DIR__ . '/_site.php';
// The contact form. The message is saved on the RPR ERP admin panel (Enquiries)
// by the ERP's own lib_enquiry.php, which also emails it to us.
$ENQ = is_file($__app . '/lib_enquiry.php');
if ($ENQ) require_once $__app . '/lib_enquiry.php';
$err = ''; $bad = ''; $v = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $ENQ) {
    $v = $_POST;
    $r = rprEnquirySave($_POST, (string)($_SERVER['REMOTE_ADDR'] ?? ''), (string)($_POST['from'] ?? ''));
    if ($r['ok']) { header('Location: /contact?sent=1', true, 303); exit; }
    $err = $r['error']; $bad = $r['field'] ?? '';
}
$sent = isset($_GET['sent']);
$from = preg_replace('/[^a-z-]/', '', (string)($_GET['from'] ?? ($v['from'] ?? '')));
if ($from === '' && !empty($_SERVER['HTTP_REFERER']) && preg_match('#^https?://(www\.)?rprerp\.in/([a-z-]*)#', $_SERVER['HTTP_REFERER'], $mm)) $from = $mm[2] !== '' ? $mm[2] : 'home';
$pre = ['medical' => 'medical', 'supermarket' => 'supermarket', 'cloth' => 'cloth'][$from] ?? '';
$fv = function ($k) use ($v) { return e((string)($v[$k] ?? '')); };
?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Contact RPR ERP &mdash; book a free demo for your shop</title>
<meta name="description" content="Send us a message and we call you back: a free demo of RPR ERP for your medical shop, supermarket or cloth store.">
<meta name="theme-color" content="#12233f">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap">
<link rel="stylesheet" href="/style.css?v=<?= @filemtime(__DIR__ . '/style.css') ?>">
<link rel="icon" href="/favicon.svg?v=2" type="image/svg+xml"><link rel="icon" type="image/png" sizes="32x32" href="/img/icon-32.png?v=2"><link rel="apple-touch-icon" href="/img/icon-180.png?v=2">
<style>:root{--wash1:#e8f1fd;--acc:#c2410c}</style>
</head><body>
<header><div class="wrap hrow">
 <a class="logo" href="/"><span class="mark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9.5 4.6 4h14.8L21 9.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M3 9.5c0 1.5 1.2 2.5 2.6 2.5S8.2 11 8.2 9.5c0 1.5 1.2 2.5 2.6 2.5h2.4c1.4 0 2.6-1 2.6-2.5 0 1.5 1.2 2.5 2.6 2.5S21 11 21 9.5" fill="currentColor"/><path d="M5 12.5V20h14v-7.5" fill="none" stroke="currentColor" stroke-width="2"/><rect x="10" y="15" width="4" height="5" fill="currentColor"/></svg></span><span><b>RPR ERP</b><span class="sub">Shop software</span></span></a>
 <nav class="main">
  <a href="/">Home</a>
  <div class="dd"><button type="button">Solutions <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></button><div class="ddm"><a href="/medical"><span class="tile c1"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 12.5l8-8a4.95 4.95 0 0 1 7 7l-8 8a4.95 4.95 0 0 1-7-7z"/><path d="M8.5 8.5l7 7"/></svg></span><span><b>Medical shops</b><small>Batch, expiry, substitutes, hospital link</small></span></a><a href="/supermarket"><span class="tile c2"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="19" r="2"/><circle cx="17" cy="19" r="2"/><path d="M17 17H6V3H4M6 5l14 1-1 7H6"/></svg></span><span><b>Supermarkets</b><small>Offers, held bills, packing, day close</small></span></a><a href="/cloth"><span class="tile c4"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 4l6 2v5h-3v8a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-8H3V6l6-2a3 3 0 0 0 6 0"/></svg></span><span><b>Cloth stores</b><small>Sizes and colours, barcodes, tills</small></span></a><div class="ddh">Features</div><a href="/counter-billing"><span class="tile c3"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="1"/><path d="M7 20h10M9 16v4M15 16v4"/></svg></span><span><b>Counter billing</b><small>Tills, offers, held bills, day close</small></span></a><a href="/gst-accounts"><span class="tile c5"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2zM9 9h1M9 13h6M9 17h6"/></svg></span><span><b>GST &amp; accounts</b><small>GSTR-1 file, ledgers, profit and loss</small></span></a><a href="/multi-branch"><span class="tile c6"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M3 7v1a3 3 0 0 0 6 0V7m0 1a3 3 0 0 0 6 0V7m0 1a3 3 0 0 0 6 0V7H3l2-4h14l2 4"/><path d="M5 21V10.85M19 21V10.85M9 21v-4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v4"/></svg></span><span><b>Multi-branch</b><small>Every branch on one screen, challans</small></span></a></div></div>
  <a href="/pricing">Pricing</a>
  <a href="/about">About us</a>
  <a href="/contact" class="on">Contact</a>
 </nav>
 <div class="hact">
  <a class="btn gh" href="https://pos.rprtech.in">Shop login</a>
  <a class="btn go" href="/contact">Book a free demo</a>
  <details class="mnav"><summary class="burger" aria-label="Menu"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/></svg></summary><div class="mpanel">
   <a href="/">Home</a><a href="/medical">Medical shops</a><a href="/supermarket">Supermarkets</a><a href="/cloth">Cloth stores</a><a href="/counter-billing">Counter billing</a><a href="/gst-accounts">GST &amp; accounts</a><a href="/multi-branch">Multi-branch</a><a href="/pricing">Pricing</a><a href="/about">About us</a><a href="/contact">Contact us</a><a href="https://pos.rprtech.in">Shop login</a></div></details>
 </div>
</div></header>
<section class="hero"><div class="wrap ct">
<div>
 <div class="crumb"><a href="/">Home</a> &rsaquo; Contact</div>
 <div class="eyebrow">Contact us</div>
 <h1>Book a free demo. <em>We call you back.</em></h1>
 <p class="lead">Tell us about your shop. We show RPR ERP working on your kind of items, answer your questions and help you pick a plan &mdash; no pressure to buy.</p>
 <div class="ctinfo">
  <?php foreach ($S['care_list'] as $ph): ?><a href="<?= e(site_tel($ph)) ?>"><span class="tile c1"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg></span><span><b><?= e($ph) ?></b><small>Call us</small></span></a><?php endforeach; ?>
  <a href="<?= e($S['wa_link']) ?>" target="_blank" rel="noopener"><span class="tile c2"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21"/><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1"/></svg></span><span><b>WhatsApp</b><small><?= e($S['site_whatsapp']) ?></small></span></a>
  <a href="mailto:<?= e($S['seller_email']) ?>"><span class="tile c5"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2zM9 9h1M9 13h6M9 17h6"/></svg></span><span><b><?= e($S['seller_email']) ?></b><small>Email</small></span></a>
  <div><span class="tile c3"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></span><span><b><?= e($S['site_care_hours']) ?></b><small>When we answer</small></span></div>
 </div>
</div>
<div class="card ctform">
<?php if ($sent): ?>
 <div class="ctdone"><span class="tile c2"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3 8-8"/><path d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9"/></svg></span><h2>Thank you &mdash; message received</h2><p>We will call you back, usually the same working day. For anything urgent, call or WhatsApp us.</p>
 <a class="btn wa" href="<?= e($S['wa_link']) ?>" target="_blank" rel="noopener"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21"/><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1"/></svg> WhatsApp us now</a> <a class="btn gh" href="/">Back to home</a></div>
<?php elseif (!$ENQ): ?>
 <h2>Send us a message</h2><p>The form is resting just now. Please call or WhatsApp us &mdash; the numbers are on this page.</p>
<?php else: ?>
 <h2>Send us a message</h2>
 <?php if ($err !== ''): ?><div class="ferr"><?= e($err) ?></div><?php endif; ?>
 <form method="post" action="/contact" novalidate>
  <input type="hidden" name="t" value="<?= e(rprEnqFormToken()) ?>"><input type="hidden" name="from" value="<?= e($from) ?>">
  <div class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="f2">
   <label<?= $bad === 'name' ? ' class="bad"' : '' ?>>Your name *<input name="name" maxlength="80" required value="<?= $fv('name') ?>" autocomplete="name"></label>
   <label<?= $bad === 'mobile' ? ' class="bad"' : '' ?>>Mobile number *<input name="mobile" inputmode="numeric" maxlength="14" required value="<?= $fv('mobile') ?>" autocomplete="tel" placeholder="10 digits"></label>
  </div>
  <div class="f2">
   <label>Shop name<input name="shop_name" maxlength="120" value="<?= $fv('shop_name') ?>" autocomplete="organization"></label>
   <label>City / town<input name="city" maxlength="60" value="<?= $fv('city') ?>" autocomplete="address-level2"></label>
  </div>
  <div class="f2">
   <label<?= $bad === 'trade' ? ' class="bad"' : '' ?>>Type of shop *<select name="trade" required><option value="">Choose&hellip;</option><option value="medical"<?= ($v['trade'] ?? $pre) === 'medical' ? ' selected' : '' ?>>Medical shop</option><option value="supermarket"<?= ($v['trade'] ?? $pre) === 'supermarket' ? ' selected' : '' ?>>Supermarket / kirana</option><option value="cloth"<?= ($v['trade'] ?? $pre) === 'cloth' ? ' selected' : '' ?>>Cloth / garment store</option><option value="other"<?= ($v['trade'] ?? $pre) === 'other' ? ' selected' : '' ?>>Other shop</option></select></label>
   <label>Best time to call<select name="best_time"><option value="any"<?= ($v['best_time'] ?? 'any') === 'any' ? ' selected' : '' ?>>Any time</option><option value="morning"<?= ($v['best_time'] ?? 'any') === 'morning' ? ' selected' : '' ?>>Morning (9-12)</option><option value="afternoon"<?= ($v['best_time'] ?? 'any') === 'afternoon' ? ' selected' : '' ?>>Afternoon (12-4)</option><option value="evening"<?= ($v['best_time'] ?? 'any') === 'evening' ? ' selected' : '' ?>>Evening (4-8)</option></select></label>
  </div>
  <label>Message<textarea name="message" rows="4" maxlength="1000" placeholder="How many shops or counters? What do you use now? Anything you want to see?"><?= $fv('message') ?></textarea></label>
  <button class="btn go lg" type="submit">Send &mdash; call me back</button>
  <p class="note">We use your number only to call you about RPR ERP. See our <a href="/privacy">Privacy Policy</a>.</p>
 </form>
<?php endif; ?>
</div>
</div></section>

<footer><div class="wrap">
 <div class="cols">
  <div>
   <a class="logo" href="/"><span class="mark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9.5 4.6 4h14.8L21 9.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M3 9.5c0 1.5 1.2 2.5 2.6 2.5S8.2 11 8.2 9.5c0 1.5 1.2 2.5 2.6 2.5h2.4c1.4 0 2.6-1 2.6-2.5 0 1.5 1.2 2.5 2.6 2.5S21 11 21 9.5" fill="currentColor"/><path d="M5 12.5V20h14v-7.5" fill="none" stroke="currentColor" stroke-width="2"/><rect x="10" y="15" width="4" height="5" fill="currentColor"/></svg></span><span><b>RPR ERP</b><span class="sub">Shop software</span></span></a>
   <p class="about">Billing, stock, GST and accounts for medical shops, supermarkets and cloth stores &mdash; one shop or many.<br>
   A product of <?= e($S['seller_brand']) ?>, from the group of <?= e($S['seller_name']) ?> &middot; ISO 9001 &middot; ISO 14001 &middot; ISO 45001 &middot; SMETA</p>
   <?php if (array_filter(array_intersect_key($S, RPR_SITE_SOCIAL_FALLBACK))): ?><div class="social">
   <?php foreach (RPR_SITE_SOCIAL_FALLBACK as $k => $w): if ($S[$k] === '') continue; ?><a href="<?= e($S[$k]) ?>" target="_blank" rel="noopener" aria-label="<?= e($w) ?>" title="<?= e($w) ?>"><?= site_icon($k) ?></a><?php endforeach; ?>
   </div><?php endif; ?>
  </div>
  <div><h4>Software for</h4><ul><li><a href="/medical">Medical shops</a></li><li><a href="/supermarket">Supermarkets</a></li><li><a href="/cloth">Cloth stores</a></li><li><a href="/pricing">Plans &amp; prices</a></li><li><a href="/about">About us</a></li><li><a href="https://pos.rprtech.in">Shop login</a></li></ul>
   <h4 style="margin-top:18px">Features</h4><ul><li><a href="/counter-billing">Counter billing</a></li><li><a href="/gst-accounts">GST &amp; accounts</a></li><li><a href="/multi-branch">Multi-branch</a></li></ul></div>
  <div><h4>Talk to us</h4><ul>
   <?php foreach ($S['care_list'] as $ph): ?><li><a href="<?= e(site_tel($ph)) ?>"><?= e($ph) ?></a></li><?php endforeach; ?>
   <li><a href="mailto:<?= e($S['seller_email']) ?>"><?= e($S['seller_email']) ?></a></li>
   <li><a href="/contact">Send us a message</a></li><li><a href="<?= e($S['wa_link']) ?>">WhatsApp us</a></li><li><?= e($S['site_care_hours']) ?></li></ul></div>
  <div><h4>Policies</h4><ul><li><a href="/privacy">Privacy Policy</a></li><li><a href="/terms">Terms &amp; Conditions</a></li><li><a href="/refund">Refund &amp; Cancellation</a></li></ul>
   <h4 style="margin-top:18px">Also from RPR</h4><ul><li><a href="https://rprcare.in">RPR Care &mdash; clinics</a></li><li><a href="https://rprtech.in">Custom software</a></li></ul></div>
 </div>
 <div class="legal-line"><span>&copy; <?= date('Y') ?> <?= e($S['seller_name']) ?> &middot; <?= e($S['seller_address']) ?> &middot; GSTIN <?= e($S['seller_gstin']) ?><?= $S['company_cin'] !== '' ? ' &middot; CIN ' . e($S['company_cin']) : '' ?></span><span><?= e($S['site_locations']) ?></span></div>
</div></footer>
<div class="fab">
 <details><summary><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 17v.01M12 13.5a1.5 1.5 0 0 1 1-1.5 2.6 2.6 0 1 0-3-4"/></svg> Help</summary><div class="pop">
  <h6>Talk to a person</h6>
  <a href="/contact"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2zM9 9h1M9 13h6M9 17h6"/></svg> Send a message<small>We call you back</small></a>
  <?php foreach ($S['care_list'] as $ph): ?><a href="<?= e(site_tel($ph)) ?>"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg> Call us<small><?= e($ph) ?></small></a><?php endforeach; ?>
  <a href="<?= e($S['wa_link']) ?>" target="_blank" rel="noopener"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21"/><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1"/></svg> WhatsApp<small><?= e($S['site_whatsapp']) ?></small></a>
  <a href="mailto:<?= e($S['seller_email']) ?>"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2zM9 9h1M9 13h6M9 17h6"/></svg> Email<small><?= e($S['seller_email']) ?></small></a>
  <p><?= e($S['site_care_hours']) ?></p>
 </div></details>
 <a class="wa" href="<?= e($S['wa_link']) ?>?text=<?= rawurlencode('Hi, I would like a demo of RPR ERP') ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21"/><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1"/></svg></a>
</div>
</body></html>
