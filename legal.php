<?php require __DIR__ . '/_site.php';
// /privacy /terms /refund (see .htaccess). The text is edited on the RPR ERP admin
// panel (Legal pages); every save there is a new version and shows here at once.
$slug = (string)($_GET['p'] ?? '');
$P = function_exists('rprLegalPage') ? rprLegalPage($slug) : null;
if (!$P || trim((string)$P['body']) === '') { http_response_code(404); }
$LT = $P['title'] ?? 'Page not found';
?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($LT) ?> &mdash; RPR ERP</title>
<meta name="description" content="<?= e($LT) ?> of RPR ERP.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap">
<?php /* ?v= is the file's own save time: a browser that kept the old style.css is
     made to fetch the new one the moment it changes (9 Dec 2026 - the old cached copy
     showed the new pictures at full size). */ ?>
<link rel="stylesheet" href="/style.css?v=<?= @filemtime(__DIR__ . '/style.css') ?>">
<link rel="icon" href="/favicon.svg?v=2" type="image/svg+xml">
<link rel="icon" type="image/png" sizes="32x32" href="/img/icon-32.png?v=2">
<link rel="apple-touch-icon" href="/img/icon-180.png?v=2">
</head><body>

<header><div class="wrap"><div class="hrow">
 <a class="logo" href="/" style="text-decoration:none">
   <div class="mark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9.5 4.6 4h14.8L21 9.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M3 9.5c0 1.5 1.2 2.5 2.6 2.5S8.2 11 8.2 9.5c0 1.5 1.2 2.5 2.6 2.5h2.4c1.4 0 2.6-1 2.6-2.5 0 1.5 1.2 2.5 2.6 2.5S21 11 21 9.5" fill="currentColor"/><path d="M5 12.5V20h14v-7.5" fill="none" stroke="currentColor" stroke-width="2"/><rect x="10" y="15" width="4" height="5" fill="currentColor"/></svg></div>
   <div><b>RPR ERP</b><span>Shop Software</span></div>
 </a>
 <div class="ract">
   <a class="btn gh" href="https://pos.rprtech.in">Shop login</a>
   <a class="btn go" href="<?= e($S['wa_link']) ?>">Book a free demo</a>
 </div>
</div></div></header>
<div class="tabs"><div class="wrap"><div class="tabrow"><a class="tab" href="/">Overview</a><a class="tab" href="medical">Medical Shop</a><a class="tab" href="supermarket">Supermarket</a><a class="tab" href="cloth">Cloth Store</a><a class="tab" href="pricing">Pricing</a></div></div></div>
<div class="wrap section legal">
<div class="eyebrow">Policies</div>
<h1 style="margin-top:12px;font-size:38px;max-width:none"><?= e($LT) ?></h1>
<?php if ($P && trim((string)$P['body']) !== ''): ?>
<p class="quiet">Last updated <?= e(date('d M Y', strtotime($P['updated_at']))) ?></p>
<div class="legal-body"><?= rprLegalHtml($P['body']) ?></div>
<?php else: ?>
<p class="lead">This page could not be found. Please see the links at the foot of the page.</p>
<?php endif; ?>
<p class="quiet" style="margin-top:28px">Other policies: <a href="/privacy">Privacy Policy</a> &middot; <a href="/terms">Terms &amp; Conditions</a> &middot; <a href="/refund">Refund &amp; Cancellation</a></p>
</div>

<footer><div class="wrap"><div class="fcols">
 <div>
   <h4><?= e($S['seller_brand']) ?></h4>
   <p>Shop software for medical shops, supermarkets and cloth stores.<br>
      From the group of <?= e($S['seller_name']) ?>.<br>
      ISO 9001:2015 &middot; ISO 14001:2015 &middot; ISO 45001:2018 &middot; SMETA 2-Pillar</p>
   <?php if (array_filter(array_intersect_key($S, RPR_SITE_SOCIAL_FALLBACK))): ?><div class="social">
   <?php foreach (RPR_SITE_SOCIAL_FALLBACK as $k => $w): if ($S[$k] === '') continue; ?><a href="<?= e($S[$k]) ?>" target="_blank" rel="noopener" aria-label="<?= e($w) ?>" title="<?= e($w) ?>"><?= site_icon($k) ?></a><?php endforeach; ?>
   </div><?php endif; ?>
 </div>
 <div><h4>Talk to us</h4><ul>
   <?php foreach ($S['care_list'] as $ph): ?><li><a href="<?= e(site_tel($ph)) ?>"><?= e($ph) ?></a></li><?php endforeach; ?>
   <li><a href="mailto:<?= e($S['seller_email']) ?>"><?= e($S['seller_email']) ?></a></li>
   <li><a href="<?= e($S['wa_link']) ?>">WhatsApp us</a></li>
   <li class="hrs"><?= e($S['site_care_hours']) ?></li></ul></div>
 <div><h4>Also from RPR</h4><ul>
   <li><a href="https://rprtech.in">Custom software &mdash; rprtech.in</a></li>
   <li><a href="https://rprcare.in">Clinic software &mdash; rprcare.in</a></li>
   <li><a href="https://pos.rprtech.in">Shop login</a></li></ul>
   <h4 style="margin-top:14px">Policies</h4><ul>
   <li><a href="/privacy">Privacy Policy</a></li><li><a href="/terms">Terms &amp; Conditions</a></li><li><a href="/refund">Refund &amp; Cancellation</a></li></ul></div>
</div>
<p class="legal-line"><?= e($S['seller_name']) ?> &middot; <?= e($S['seller_address']) ?> &middot; GSTIN <?= e($S['seller_gstin']) ?><?= $S['company_cin'] !== '' ? ' &middot; CIN ' . e($S['company_cin']) : '' ?> &middot; <?= e($S['site_locations']) ?></p>
</div></footer>
</body></html>
