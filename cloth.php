<?php require __DIR__ . '/_site.php'; ?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Cloth Store Software &mdash; RPR ERP</title>
<meta name="description" content="Cloth and garment store billing with size and colour style generator, automatic barcodes, goods inward counting, device-locked tills and owner-only offers. From Rs 4,999 a year.">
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
<div class="tabs"><div class="wrap"><div class="tabrow"><a class="tab" href="/">Overview</a><a class="tab" href="medical">Medical Shop</a><a class="tab" href="supermarket">Supermarket</a><a class="tab on" href="cloth">Cloth Store</a><a class="tab" href="pricing">Pricing</a></div></div></div>
<div class="wrap section"><div class="hero-grid"><div>
<div class="eyebrow" style="color:#8e3bb0">For cloth stores and garment shops</div>
<h1 style="margin-top:14px;font-size:42px">Every size. Every colour. One barcode each.</h1>
<p class="lead">Make a whole style in sizes and colours in one go, with a barcode for each piece. Count every bundle against the bill, run counters that are locked to their own computer, and keep offers in the owner&rsquo;s hands.</p>
<div style="display:flex;gap:12px;margin-top:26px;flex-wrap:wrap">
   <a class="btn go" href="#plans" style="padding:14px 24px">See plans &mdash; from &#8377;4,999/yr + GST</a>
   <a class="btn gh" href="<?= e($S['wa_link']) ?>" style="padding:14px 24px">Book a free demo</a>
 </div>
 <div class="strip">
   <span><b>&#10003;</b> Opens the minute you pay</span>
   <span><b>&#10003;</b> No installation</span>
   <span><b>&#10003;</b> Data kept in India, backed up every night</span>
 </div>
</div>
<figure class="shot"><a href="img/cloth-style-generator.jpg" target="_blank"><img src="img/cloth-style-generator.jpg" alt="Every size and colour made at once" loading="lazy"></a><figcaption>Every size and colour made at once</figcaption></figure>
</div></div>
<div class="band"><div class="wrap section"><h2>Why cloth stores choose RPR ERP</h2>
<div class="grid3" style="margin-top:26px"><div class="card"><div class="ico" style="background:#f4eaf8;color:#8e3bb0">&#9638;</div><h3>Style generator</h3><p>Pick a style, tick the sizes and colours. Every combination is made as its own item, named properly, with its own barcode.</p></div><div class="card"><div class="ico" style="background:#f4eaf8;color:#8e3bb0">&#9783;</div><h3>Automatic barcodes</h3><p>Pieces without a maker&rsquo;s barcode get one from the software. Print labels with price and size straight after the purchase.</p></div><div class="card"><div class="ico" style="background:#f4eaf8;color:#8e3bb0">&#9745;</div><h3>Count before stock</h3><p>Every piece is counted against the supplier&rsquo;s bill. Only what arrived goes into stock; a short piece raises a claim.</p></div><div class="card"><div class="ico" style="background:#f4eaf8;color:#8e3bb0">&#128421;</div><h3>Tills on their own computer</h3><p>Each till is locked to one computer and has its own bill series. Two counters never wait for each other.</p></div><div class="card"><div class="ico" style="background:#f4eaf8;color:#8e3bb0">&#127991;</div><h3>Offers by the owner only</h3><p>Only the owner and admin staff can create or change an offer. The cashier cannot give a discount on their own.</p></div><div class="card"><div class="ico" style="background:#f4eaf8;color:#8e3bb0">&#8377;</div><h3>Prices the counter cannot change</h3><p>The counter bills at the price set by the owner. The server checks every line.</p></div></div></div></div>

<div class="wrap section"><div class="eyebrow" style="color:#8e3bb0">How it works</div>
<h2 style="margin-top:10px">A day at the shop, step by step</h2>
<p class="lead">These are real screens from the software, taken from a demo shop.</p>
<div class="two flow"><div><div class="stepno" style="background:#8e3bb0">1</div><h3 style="margin-top:12px;font-size:21px">Count the bundle in</h3><p class="lead" style="font-size:16px">Enter what actually arrived against the supplier&rsquo;s bill. A short piece is marked and a debit note is due to the supplier.</p></div><figure class="shot"><a href="img/cloth-goods-inward.jpg" target="_blank"><img src="img/cloth-goods-inward.jpg" alt="Purchase bill with arrived and short quantities" loading="lazy"></a><figcaption>Purchase bill with arrived and short quantities</figcaption></figure></div>
<div class="two flow rev"><div><div class="stepno" style="background:#8e3bb0">2</div><h3 style="margin-top:12px;font-size:21px">Short supply is caught</h3><p class="lead" style="font-size:16px">The bill stands at what was invoiced; stock goes in at what arrived. The difference becomes a claim on the supplier.</p></div><figure class="shot"><a href="img/cloth-short-supply.jpg" target="_blank"><img src="img/cloth-short-supply.jpg" alt="Short supply recorded for a claim" loading="lazy"></a><figcaption>Short supply recorded for a claim</figcaption></figure></div>
<div class="two flow"><div><div class="stepno" style="background:#8e3bb0">3</div><h3 style="margin-top:12px;font-size:21px">Label every piece</h3><p class="lead" style="font-size:16px">Print barcode labels for the purchase, with item, size, MRP and your price.</p></div><figure class="shot"><a href="img/cloth-labels.jpg" target="_blank"><img src="img/cloth-labels.jpg" alt="Barcode labels for a purchase" loading="lazy"></a><figcaption>Barcode labels for a purchase</figcaption></figure></div>
<div class="two flow rev"><div><div class="stepno" style="background:#8e3bb0">4</div><h3 style="margin-top:12px;font-size:21px">Set up the counters</h3><p class="lead" style="font-size:16px">Name each till. The first computer to bill on it keeps it; its bills get their own number series.</p></div><figure class="shot"><a href="img/cloth-tills.jpg" target="_blank"><img src="img/cloth-tills.jpg" alt="Tills, each with its own computer and bill series" loading="lazy"></a><figcaption>Tills, each with its own computer and bill series</figcaption></figure></div>
<div class="two flow"><div><div class="stepno" style="background:#8e3bb0">5</div><h3 style="margin-top:12px;font-size:21px">The owner sets the offer</h3><p class="lead" style="font-size:16px">For example: buy 2 shirts, 15% off. Only owner and admin logins can make or change it.</p></div><figure class="shot"><a href="img/cloth-offers.jpg" target="_blank"><img src="img/cloth-offers.jpg" alt="Offer created by the owner" loading="lazy"></a><figcaption>Offer created by the owner</figcaption></figure></div>
<div class="two flow rev"><div><div class="stepno" style="background:#8e3bb0">6</div><h3 style="margin-top:12px;font-size:21px">Bill at the counter</h3><p class="lead" style="font-size:16px">Scan the pieces. The offer applies by itself and the customer sees the saving on the bill.</p></div><figure class="shot"><a href="img/cloth-counter.jpg" target="_blank"><img src="img/cloth-counter.jpg" alt="Counter bill with the offer applied" loading="lazy"></a><figcaption>Counter bill with the offer applied</figcaption></figure></div>

</div>
<div class="band"><div class="wrap section">
<div class="eyebrow" style="color:#8e3bb0">More than one shop</div>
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
<div class="wrap section"><h2>Everything in the software</h2>
<p class="lead">All of this comes in one login. Nothing to install.</p>
<div class="mods"><div class="mod"><b>Counter billing</b><span>Barcode scan, offers, cash, card, UPI, split</span></div><div class="mod"><b>Style generator</b><span>Size, colour and fit combinations with names and barcodes</span></div><div class="mod"><b>Barcode labels</b><span>Labels for purchases or chosen items</span></div><div class="mod"><b>Purchases</b><span>Purchase bills, free goods, real cost</span></div><div class="mod"><b>Goods inward</b><span>Count against the bill, short supply, debit notes</span></div><div class="mod"><b>Reordering</b><span>Suggested order from sales, purchase orders</span></div><div class="mod"><b>Rack and bin</b><span>Where each item sits</span></div><div class="mod"><b>Offers</b><span>Owner and admin only &mdash; percentage, flat, buy-and-get</span></div><div class="mod"><b>Tills</b><span>Locked to one computer, own bill series</span></div><div class="mod"><b>Cash</b><span>Day close and counter shift report</span></div><div class="mod"><b>Branches</b><span>Branch stock, challans, branch statement</span></div><div class="mod"><b>Accounts and GST</b><span>GSTR-1 with HSN summary, ledgers, profit and loss</span></div></div>
</div>
<div class="band" id="plans"><div class="wrap section"><h2>Plans for a cloth store</h2>
<p class="lead">One yearly price. Buy here and your shop opens set up as a cloth store.</p>
<div style="margin-top:22px"><div class="tblscroll"><table>
<tr><th style="width:270px">&nbsp;</th><th class="n">Lite</th><th class="n">Basic</th><th class="n" style="color:var(--amber)">Pro</th><th class="n">Pro Plus</th><th class="n">Chain</th></tr>
<tr><td><b>Per year</b> <span class="yr">+ 18% GST</span></td><td class="n"><span class="rs">&#8377;4,999</span></td><td class="n"><span class="rs">&#8377;9,999</span></td><td class="n best"><span class="rs">&#8377;14,999</span><span class="tagbest">POPULAR</span></td><td class="n"><span class="rs">&#8377;19,999</span></td><td class="n"><span class="rs">Custom quote</span></td></tr>
<tr><td>Two years <span class="yr">(pay for two, save)</span></td><td class="n">&#8377;7,998</td><td class="n">&#8377;15,998</td><td class="n best">&#8377;23,998</td><td class="n">&#8377;31,998</td><td class="n"><span class="yr">for chains and bigger</span></td></tr>
<tr><td><b>Tills (counters)</b></td><td class="n">1</td><td class="n">1</td><td class="n best">1</td><td class="n">2</td><td class="n">from 4</td></tr>
<tr><td><b>Branches</b></td><td class="n">1</td><td class="n">1</td><td class="n best">1</td><td class="n">1</td><td class="n">from 2</td></tr>
<tr><td>Counter logins</td><td class="n">2</td><td class="n">2</td><td class="n best">2</td><td class="n">3</td><td class="n">from 4</td></tr>
<tr><td>Office / staff logins</td><td class="n">2</td><td class="n">2</td><td class="n best">2</td><td class="n">2</td><td class="n">from 4</td></tr>
<tr><td colspan="6" style="background:var(--soft);font-size:11.5px;letter-spacing:1.2px;text-transform:uppercase;color:var(--ink2);font-weight:700">What is included</td></tr>
<tr><td>Counter billing, GST returns, stock and accounts</td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Size and colour style generator, auto barcodes</td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Barcode and price labels</td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Tills locked to their own computer</td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Day close and counter shift report</td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Rack and bin &mdash; where each item sits</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Auto reorder from sales &rarr; purchase order</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Counting goods in against the bill (goods inward)</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="no">&mdash;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Offers and promotions</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="no">&mdash;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Bank reconciliation</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="no">&mdash;</span></td><td class="n best"><span class="no">&mdash;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Loans and EMI</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="no">&mdash;</span></td><td class="n best"><span class="no">&mdash;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td></td><td class="n"><a class="btn gh sm" href="https://pos.rprtech.in/signup.php?trade=apparel&amp;plan=Lite">Buy</a></td><td class="n"><a class="btn gh sm" href="https://pos.rprtech.in/signup.php?trade=apparel&amp;plan=Basic">Buy</a></td><td class="n best"><a class="btn go sm" href="https://pos.rprtech.in/signup.php?trade=apparel&amp;plan=Pro">Buy Pro</a></td><td class="n"><a class="btn gh sm" href="https://pos.rprtech.in/signup.php?trade=apparel&amp;plan=Pro%20Plus">Buy</a></td><td class="n"><a class="btn gh sm" href="<?= e($S['tel_main']) ?>">Call</a> <a class="btn gh sm" href="mailto:<?= e($S['seller_email']) ?>?subject=Quote%20for%20the%20Chain%20plan">Email</a></td></tr>
<tr><td></td><td colspan="5" class="n" style="font-size:12.5px;color:#5b6b7a;padding-top:6px">Prices are plus 18% GST. Buy opens a secure Razorpay payment page (UPI, card, net banking) and your shop opens the minute the payment is confirmed. Chain and bigger: call <?= e($S['seller_phone']) ?> or email <?= e($S['seller_email']) ?> for a quote.</td></tr>
</table></div></div>
<p class="quiet" style="margin-top:14px">Add as you grow, per year plus GST: extra branch &#8377;8,000 (one till included) &middot; extra till &#8377;3,499 &middot; extra login &#8377;1,500. E-invoice, e-way bill, WhatsApp and SMS are separate packs charged on use &mdash; call <?= e($S['seller_phone']) ?> for the rate.</p>
</div></div>
<div class="wrap section"><h2>Questions</h2><div style="margin-top:18px"><div class="faq"><b>What if a piece already has a barcode?</b><p>The maker&rsquo;s EAN or UPC code scans as it is. Only pieces without a code get one from the software.</p></div><div class="faq"><b>Is anything charged per bill?</b><p>No. Bill as much as you like. The plan sets how many tills, branches and logins you have, not how many bills you raise.</p></div><div class="faq"><b>Do I have to install anything?</b><p>No. It runs in a browser on any computer. The owner can check the shop from a phone.</p></div><div class="faq"><b>Where is my data kept?</b><p>On our server in India, backed up every night.</p></div><div class="faq"><b>Can I move up a plan later?</b><p>Yes, by yourself, any time. In the software open About &amp; Plan, pick the higher plan and pay online. You pay only the difference for the days left in your year, and the new plan works the moment you pay. A GST invoice is made for you.</p></div><div class="faq"><b>I run a medical shop and a supermarket. One plan?</b><p>Each shop type is bought separately, because each one sets up its own items and screens. Buy each from its own page.</p></div></div>
<div style="display:flex;gap:12px;margin-top:26px;flex-wrap:wrap">
   <a class="btn go" href="#plans" style="padding:14px 24px">See plans &mdash; from &#8377;4,999/yr + GST</a>
   <a class="btn gh" href="<?= e($S['wa_link']) ?>" style="padding:14px 24px">Book a free demo</a>
 </div>
 <div class="strip">
   <span><b>&#10003;</b> Opens the minute you pay</span>
   <span><b>&#10003;</b> No installation</span>
   <span><b>&#10003;</b> Data kept in India, backed up every night</span>
 </div>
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
