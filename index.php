<?php require __DIR__ . '/_site.php'; ?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>RPR ERP &mdash; Shop software for medical shops, supermarkets and cloth stores</title>
<meta name="description" content="Billing, stock, GST and accounts made for your kind of shop. Medical shops, supermarkets and cloth stores. From Rs 4,999 a year.">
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
<div class="tabs"><div class="wrap"><div class="tabrow"><a class="tab on" href="/">Overview</a><a class="tab" href="medical">Medical Shop</a><a class="tab" href="supermarket">Supermarket</a><a class="tab" href="cloth">Cloth Store</a><a class="tab" href="pricing">Pricing</a></div></div></div>
<div class="wrap section"><div class="hero-grid"><div>
<div class="eyebrow">Shop software, made for your trade</div>
<h1 style="margin-top:14px">Billing, stock and GST that fit your shop.</h1>
<p class="lead">A medical shop, a supermarket and a cloth store do not work the same way. RPR ERP sets itself up for your kind of shop &mdash; with the screens that trade needs, and nothing it does not.</p>
<div style="display:flex;gap:12px;margin-top:26px;flex-wrap:wrap">
   <a class="btn go" href="#trade" style="padding:14px 24px">Choose your shop type</a>
   <a class="btn gh" href="<?= e($S['wa_link']) ?>" style="padding:14px 24px">Book a free demo</a>
 </div>
 <div class="strip">
   <span><b>&#10003;</b> Opens the minute you pay</span>
   <span><b>&#10003;</b> No installation</span>
   <span><b>&#10003;</b> Data kept in India, backed up every night</span>
 </div>
</div>
<figure class="shot"><a href="img/branches-dashboard.jpg" target="_blank"><img src="img/branches-dashboard.jpg" alt="Owner dashboard &mdash; every branch, today" loading="lazy"></a><figcaption>Owner dashboard &mdash; every branch, today</figcaption></figure>
</div></div>
<div class="band" id="trade"><div class="wrap section"><h2>Choose your shop type</h2>
<p class="lead">Each shop type has its own page, its own screens and its own plans.</p>
<div class="grid3" style="margin-top:26px">
<div class="card"><div class="ico" style="background:#e7f0fb;color:#1565c0">&#9877;</div><h3>Medical Shop</h3><p>Batch, expiry and pack selling, done right.</p><ul><li>Box, strip or one tablet</li><li>Salt-wise substitutes</li><li>Auto purchase list from sales</li><li>Rack and bin, H1 register</li></ul><a class="more" style="color:#1565c0" href="/medical">See how it works &rarr;</a></div>
<div class="card"><div class="ico" style="background:#e6f4ec;color:#1f8a4c">&#128722;</div><h3>Supermarket</h3><p>Fast counters and stock that matches.</p><ul><li>Offers apply by themselves</li><li>Hold a bill, serve the next</li><li>50 kg bag to 1 kg packs</li><li>Goods counted in, day close</li></ul><a class="more" style="color:#1f8a4c" href="/supermarket">See how it works &rarr;</a></div>
<div class="card"><div class="ico" style="background:#f4eaf8;color:#8e3bb0">&#128085;</div><h3>Cloth Store</h3><p>Every size and colour, one barcode each.</p><ul><li>Style generator</li><li>Automatic barcodes and labels</li><li>Count every piece in</li><li>Owner-only offers, locked tills</li></ul><a class="more" style="color:#8e3bb0" href="/cloth">See how it works &rarr;</a></div>
</div></div></div>
<div class="wrap section"><h2>What every shop gets</h2>
<div class="grid3" style="margin-top:26px">
<div class="card"><h3>Prices the counter cannot change</h3><p>The owner sets the price. The server checks every bill line, so a cashier cannot bill below it.</p></div>
<div class="card"><h3>Own bill series per till</h3><p>Each counter numbers its own bills. Two counters never wait for each other or clash.</p></div>
<div class="card"><h3>Stock you can trust</h3><p>Real cost after free goods and schemes, counted goods in, and every change kept in the audit log.</p></div>
<div class="card"><h3>Cash that matches</h3><p>Day close by notes, a shift report per counter, and every payment mode &mdash; cash, card, UPI, split.</p></div>
<div class="card"><h3>GST ready</h3><p>GSTR-1 with the HSN summary, rate-wise totals and B2B bills one by one. Ledgers and profit and loss.</p></div>
<div class="card"><h3>Nothing to install</h3><p>Works in a browser. Data kept in India and backed up every night. Opens the minute you pay.</p></div>
</div></div>
<div class="band"><div class="wrap section">
<div class="eyebrow" style="color:var(--brand)">More than one shop</div>
<h2 style="margin-top:10px">Every branch on one screen</h2>
<p class="lead">Each branch keeps its own stock, its own tills and its own bill numbers. The owner sees all of them together &mdash; sales, cash and stock, branch by branch.</p>
<div class="two" style="margin-top:28px"><figure class="shot"><a href="img/branches-dashboard.jpg" target="_blank"><img src="img/branches-dashboard.jpg" alt="Owner dashboard &mdash; today&rsquo;s sales for every branch" loading="lazy"></a><figcaption>Owner dashboard &mdash; today&rsquo;s sales for every branch</figcaption></figure><figure class="shot"><a href="img/branches-statement.jpg" target="_blank"><img src="img/branches-statement.jpg" alt="Branch statement &mdash; sales, costs and profit per branch" loading="lazy"></a><figcaption>Branch statement &mdash; sales, costs and profit per branch</figcaption></figure></div>
<div class="grid3" style="margin-top:24px">
<div class="card"><h3>Prices set once, centrally</h3><p>The owner sets selling prices. Branches bill at those prices &mdash; the counter cannot change a rate.</p></div>
<div class="card"><h3>Stock moves on a challan</h3><p>Send stock to another branch on a delivery challan. It shows as in transit until the other branch receives it.</p></div>
<div class="card"><h3>Staff see only their branch</h3><p>A branch manager or cashier sees the branch they work in. The owner and admin see all.</p></div>
</div>
<p class="quiet" style="margin-top:16px">Chain plan includes 2 branches. Each extra branch is &#8377;8,000 a year with one till included.</p>
</div></div>
<div class="wrap section"><h2>One yearly price</h2>
<p class="lead">From &#8377;4,999 a year plus GST. No charge per bill. Pick your shop type to see its plans and buy.</p>
<div style="display:flex;gap:12px;margin-top:22px;flex-wrap:wrap">
<a class="btn" style="background:#1565c0;color:#fff" href="/medical#plans">Medical shop plans</a>
<a class="btn" style="background:#1f8a4c;color:#fff" href="/supermarket#plans">Supermarket plans</a>
<a class="btn" style="background:#8e3bb0;color:#fff" href="/cloth#plans">Cloth store plans</a>
<a class="btn gh" href="/pricing">Compare all plans</a>
</div></div>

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
