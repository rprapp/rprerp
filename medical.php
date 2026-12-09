<?php require __DIR__ . '/_site.php'; ?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Medical Shop Software &mdash; RPR ERP</title>
<meta name="description" content="Chemist billing with batch and expiry, strip and tablet selling, salt substitutes, auto reorder, rack and bin, and GST returns. From Rs 4,999 a year.">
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
<div class="tabs"><div class="wrap"><div class="tabrow"><a class="tab" href="/">Overview</a><a class="tab on" href="medical">Medical Shop</a><a class="tab" href="supermarket">Supermarket</a><a class="tab" href="cloth">Cloth Store</a><a class="tab" href="pricing">Pricing</a></div></div></div>
<div class="wrap section"><div class="hero-grid"><div>
<div class="eyebrow" style="color:#1565c0">For chemists and medical shops</div>
<h1 style="margin-top:14px;font-size:42px">Sell a strip. Not a guess.</h1>
<p class="lead">Batch and expiry on every line, box, strip or one tablet, a substitute ready when a brand is out, a purchase order that writes itself &mdash; and a link to hospitals through RPR Care.</p>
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
<figure class="shot"><a href="img/medical-counter.jpg" target="_blank"><img src="img/medical-counter.jpg" alt="Counter bill with batch, expiry and pack" loading="lazy"></a><figcaption>Counter bill with batch, expiry and pack</figcaption></figure>
</div></div>
<div class="band"><div class="wrap section"><h2>Why medical shops choose RPR ERP</h2>
<div class="grid3" style="margin-top:26px"><div class="card"><div class="ico" style="background:#e7f0fb;color:#1565c0">&#8644;</div><h3>Substitute in one click</h3><p>Out of a brand? The counter shows other items with the same salt and strength, with stock and price, so the customer does not walk away.</p></div><div class="card"><div class="ico" style="background:#e7f0fb;color:#1565c0">&#8635;</div><h3>Auto purchase list</h3><p>The software looks at what you sold and what is left, and suggests how much to order from each supplier. Send it as a purchase order.</p></div><div class="card"><div class="ico" style="background:#e7f0fb;color:#1565c0">&#9638;</div><h3>Rack and bin</h3><p>Every item carries its rack and bin. The counter shows where it sits, so a new staff member finds it in seconds.</p></div><div class="card"><div class="ico" style="background:#e7f0fb;color:#1565c0">&#10010;</div><h3>Linked to hospitals</h3><p>With RPR Care, a hospital that uses our software sees which medicines your shop has in stock. Set up by our team.</p></div><div class="card"><div class="ico" style="background:#e7f0fb;color:#1565c0">&#9201;</div><h3>Expiry before it bites</h3><p>A near-expiry list with the date the supplier stops taking returns, so stock goes back while it still can.</p></div><div class="card"><div class="ico" style="background:#e7f0fb;color:#1565c0">&#8478;</div><h3>H1 and prescription</h3><p>Schedule H1 items ask for the doctor and prescription on the bill, and the H1 register fills itself as you sell.</p></div></div></div></div>
<div class="wrap section" id="rprcare">
<div class="eyebrow" style="color:#0f766e">With RPR Care &mdash; our hospital and patient app</div>
<h2 style="margin-top:10px">Your medical shop, linked to hospitals and patients</h2>
<p class="lead">RPR Care runs hospitals, clinics and a patient app. Your RPR ERP connects to it, so the hospital and its patients can reach your shop.</p>
<div class="two" style="margin-top:28px;align-items:start">
<div class="card" style="border-color:#0f766e"><span class="live">Live now</span>
<h3 style="margin-top:12px;font-size:21px">Hospital link</h3>
<p>The hospital sees which medicines your pharmacy has in stock, read from your RPR ERP every few minutes.</p>
<ul><li>The hospital owner makes a one-time key in RPR Care</li><li>You paste it in RPR ERP and choose the shop</li><li>Your stock is shared every few minutes, by itself</li><li>Only medicine, salt, MRP and stock go out &mdash; never purchase rates, suppliers or profit</li><li>Set up by our team &mdash; call us to switch it on</li></ul>
<div style="margin-top:16px"><figure class="shot"><a href="img/medical-rpr-care-link.jpg" target="_blank"><img src="img/medical-rpr-care-link.jpg" alt="Hospital link in RPR ERP &mdash; paste the key, pick the shop" loading="lazy"></a><figcaption>Hospital link in RPR ERP &mdash; paste the key, pick the shop</figcaption></figure></div>
</div>
<div><div class="card"><span class="soonp">Coming soon</span>
<h3 style="margin-top:12px;font-size:21px">Ward requests from the hospital</h3>
<p>The nurse asks for medicines in RPR Care. You see the request in RPR ERP, give the medicines from stock, and the amount goes on the patient&rsquo;s hospital bill by itself. Returns at discharge come back into stock.</p></div>
<div class="card" style="margin-top:18px"><span class="soonp">Coming soon</span>
<h3 style="margin-top:12px;font-size:21px">Sell online through the RPR Care app</h3>
<p>After a consultation, the patient picks your shop in the RPR Care app. Your prices come straight from RPR ERP, the patient pays online or on delivery, and you pack the order.</p>
<ul><li>New customers from nearby clinics and hospitals</li><li>No separate website to run</li><li>Orders come into the software you already use</li></ul>
<a class="btn gh" href="<?= e($S['wa_link']) ?>" style="margin-top:16px">Tell me when it opens</a></div></div>
</div></div>
<div class="wrap section"><div class="eyebrow" style="color:#1565c0">How it works</div>
<h2 style="margin-top:10px">A day at the shop, step by step</h2>
<p class="lead">These are real screens from the software, taken from a demo shop.</p>
<div class="two flow"><div><div class="stepno" style="background:#1565c0">1</div><h3 style="margin-top:12px;font-size:21px">Brand not in stock? Offer the same salt</h3><p class="lead" style="font-size:16px">One click shows every item with the same salt and strength, with its stock and price. Salts are set once on the item and work for every bill after.</p></div><figure class="shot"><a href="img/medical-substitutes.jpg" target="_blank"><img src="img/medical-substitutes.jpg" alt="Substitutes with the same salt, with stock and price" loading="lazy"></a><figcaption>Substitutes with the same salt, with stock and price</figcaption></figure></div>
<div class="two flow rev"><div><div class="stepno" style="background:#1565c0">2</div><h3 style="margin-top:12px;font-size:21px">Set up an item once</h3><p class="lead" style="font-size:16px">Drug type, one or more salts with strength, the pack (tablets in a strip, strips in a box) and the rack. Every bill after uses it.</p></div><figure class="shot"><a href="img/medical-salts.jpg" target="_blank"><img src="img/medical-salts.jpg" alt="Item form &mdash; drug type, salts and pack" loading="lazy"></a><figcaption>Item form &mdash; drug type, salts and pack</figcaption></figure></div>
<div class="two flow"><div><div class="stepno" style="background:#1565c0">3</div><h3 style="margin-top:12px;font-size:21px">Schedule H1 item on the bill</h3><p class="lead" style="font-size:16px">Before the bill saves, the software asks for the doctor and prescription details. You choose whether it only asks or insists.</p></div><figure class="shot"><a href="img/medical-prescription.jpg" target="_blank"><img src="img/medical-prescription.jpg" alt="Prescription details for a Schedule H1 item" loading="lazy"></a><figcaption>Prescription details for a Schedule H1 item</figcaption></figure></div>
<div class="two flow rev"><div><div class="stepno" style="background:#1565c0">4</div><h3 style="margin-top:12px;font-size:21px">Evening: the purchase list writes itself</h3><p class="lead" style="font-size:16px">Open Reordering. It shows what is running low against your recent sales, how much to order and from which supplier. Turn it into a purchase order and share it.</p></div><figure class="shot"><a href="img/medical-reorder.jpg" target="_blank"><img src="img/medical-reorder.jpg" alt="Auto reorder from sales &mdash; ready to send as a purchase order" loading="lazy"></a><figcaption>Auto reorder from sales &mdash; ready to send as a purchase order</figcaption></figure></div>
<div class="two flow"><div><div class="stepno" style="background:#1565c0">5</div><h3 style="margin-top:12px;font-size:21px">Stock arrives: scan and check</h3><p class="lead" style="font-size:16px">Scan each box against the supplier&rsquo;s bill. Batch, expiry, free goods and the real cost are saved with the stock.</p></div><figure class="shot"><a href="img/medical-purchase-bill.jpg" target="_blank"><img src="img/medical-purchase-bill.jpg" alt="Purchase bill with batch, expiry and real cost" loading="lazy"></a><figcaption>Purchase bill with batch, expiry and real cost</figcaption></figure></div>
<div class="two flow rev"><div><div class="stepno" style="background:#1565c0">6</div><h3 style="margin-top:12px;font-size:21px">Return before expiry</h3><p class="lead" style="font-size:16px">The near-expiry list shows each batch with its return-by date, so it goes back to the supplier in time.</p></div><figure class="shot"><a href="img/medical-near-expiry.jpg" target="_blank"><img src="img/medical-near-expiry.jpg" alt="Near-expiry list with the return window" loading="lazy"></a><figcaption>Near-expiry list with the return window</figcaption></figure></div>
<div class="two flow"><div><div class="stepno" style="background:#1565c0">7</div><h3 style="margin-top:12px;font-size:21px">Run an offer when you want</h3><p class="lead" style="font-size:16px">Set an offer &mdash; percentage off, flat off, or buy-and-get &mdash; for chosen items and dates. The counter applies it by itself.</p></div><figure class="shot"><a href="img/medical-offers.jpg" target="_blank"><img src="img/medical-offers.jpg" alt="An offer set by the owner, applied at the counter" loading="lazy"></a><figcaption>An offer set by the owner, applied at the counter</figcaption></figure></div>

</div>
<div class="band"><div class="wrap section">
<div class="eyebrow" style="color:#1565c0">More than one shop</div>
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
<div class="mods"><div class="mod"><b>Counter billing</b><span>Box, strip, tablet; batch and expiry; cash, card, UPI, split</span></div><div class="mod"><b>Items and salts</b><span>Drug type, many salts per item, substitutes</span></div><div class="mod"><b>Purchases</b><span>Purchase bills, barcode scan, free goods, real cost</span></div><div class="mod"><b>Reordering</b><span>Suggested order from sales, purchase orders</span></div><div class="mod"><b>Rack and bin</b><span>Where each item sits, put-away of new stock</span></div><div class="mod"><b>Expiry and returns</b><span>Near-expiry list, return window, debit notes</span></div><div class="mod"><b>Schedule H1</b><span>Prescription on the bill and the H1 register</span></div><div class="mod"><b>Offers</b><span>Percentage, flat, buy-and-get, by item and date</span></div><div class="mod"><b>Tills and cash</b><span>Own bill series per till, day close, shift report</span></div><div class="mod"><b>Branches</b><span>Branch stock, challans, branch statement</span></div><div class="mod"><b>Accounts and GST</b><span>GSTR-1 with HSN summary, ledgers, profit and loss</span></div><div class="mod"><b>RPR Care link</b><span>Share your stock with a linked RPR Care clinic &mdash; set up by our team</span></div></div>
</div>
<div class="band" id="plans"><div class="wrap section"><h2>Plans for a medical shop</h2>
<p class="lead">One yearly price. Buy here and your shop opens set up as a medical shop.</p>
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
<tr><td>Batch, expiry, box / strip / tablet selling</td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Salt-wise substitutes at the counter</td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Schedule H1 prescription on the bill</td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Near-expiry list with return-by date</td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Purchase bill by barcode scan</td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Rack and bin &mdash; where each item sits</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Auto reorder from sales &rarr; purchase order</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Counting goods in against the bill (goods inward)</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="no">&mdash;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Offers and promotions</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="no">&mdash;</span></td><td class="n best"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Bank reconciliation</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="no">&mdash;</span></td><td class="n best"><span class="no">&mdash;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td>Loans and EMI</td><td class="n"><span class="no">&mdash;</span></td><td class="n"><span class="no">&mdash;</span></td><td class="n best"><span class="no">&mdash;</span></td><td class="n"><span class="tick">&#10003;</span></td><td class="n"><span class="tick">&#10003;</span></td></tr>
<tr><td></td><td class="n"><a class="btn gh sm" href="https://pos.rprtech.in/signup.php?trade=medicine&amp;plan=Lite">Buy</a></td><td class="n"><a class="btn gh sm" href="https://pos.rprtech.in/signup.php?trade=medicine&amp;plan=Basic">Buy</a></td><td class="n best"><a class="btn go sm" href="https://pos.rprtech.in/signup.php?trade=medicine&amp;plan=Pro">Buy Pro</a></td><td class="n"><a class="btn gh sm" href="https://pos.rprtech.in/signup.php?trade=medicine&amp;plan=Pro%20Plus">Buy</a></td><td class="n"><a class="btn gh sm" href="<?= e($S['tel_main']) ?>">Call</a> <a class="btn gh sm" href="mailto:<?= e($S['seller_email']) ?>?subject=Quote%20for%20the%20Chain%20plan">Email</a></td></tr>
<tr><td></td><td colspan="5" class="n" style="font-size:12.5px;color:#5b6b7a;padding-top:6px">Prices are plus 18% GST. Buy opens a secure Razorpay payment page (UPI, card, net banking) and your shop opens the minute the payment is confirmed. Chain and bigger: call <?= e($S['seller_phone']) ?> or email <?= e($S['seller_email']) ?> for a quote.</td></tr>
</table></div></div>
<p class="quiet" style="margin-top:14px">Add as you grow, per year plus GST: extra branch &#8377;8,000 (one till included) &middot; extra till &#8377;3,499 &middot; extra login &#8377;1,500. E-invoice, e-way bill, WhatsApp and SMS are separate packs charged on use &mdash; call <?= e($S['seller_phone']) ?> for the rate.</p>
</div></div>
<div class="wrap section"><h2>Questions</h2><div style="margin-top:18px"><div class="faq"><b>Can a hospital see my stock?</b><p>Yes, if the hospital uses RPR Care. Our team switches the link on; the hospital owner gives you a one-time key, you paste it in the software, and your stock is shared every few minutes. Only medicine name, salt, MRP and stock go out &mdash; never your purchase rates, suppliers or profit.</p></div><div class="faq"><b>When can I sell online through the RPR Care app?</b><p>It is being built now. Call us to be among the first shops when it opens in your town.</p></div><div class="faq"><b>Can I sell one tablet from a strip?</b><p>Yes. Set the pack once on the item (for example 10 tablets a strip, 10 strips a box). The counter then sells any of the three.</p></div><div class="faq"><b>Is anything charged per bill?</b><p>No. Bill as much as you like. The plan sets how many tills, branches and logins you have, not how many bills you raise.</p></div><div class="faq"><b>Do I have to install anything?</b><p>No. It runs in a browser on any computer. The owner can check the shop from a phone.</p></div><div class="faq"><b>Where is my data kept?</b><p>On our server in India, backed up every night.</p></div><div class="faq"><b>Can I move up a plan later?</b><p>Yes, by yourself, any time. In the software open About &amp; Plan, pick the higher plan and pay online. You pay only the difference for the days left in your year, and the new plan works the moment you pay. A GST invoice is made for you.</p></div><div class="faq"><b>I run a medical shop and a supermarket. One plan?</b><p>Each shop type is bought separately, because each one sets up its own items and screens. Buy each from its own page.</p></div></div>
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
