<?php
// ============================================================================
//  SELF-SERVICE SIGNUP — PAY FIRST, ACCOUNT AFTER
// ============================================================================
//  The owner's decision, 6 Dec 2026: NO TRIALS. A shop chooses a plan, pays on
//  Razorpay, and the account opens the moment the money is confirmed.
//
//  === THE THREE THINGS THIS FILE DOES ======================================
//    GET                 show the plans and the form
//    POST action=start   check everything, park the details, create a
//                        Razorpay order, hand the browser an order id
//    POST action=confirm the browser came back from Razorpay - check the
//                        signature and open the account
//  The webhook (razorpay_webhook.php) does the same last step from Razorpay's
//  side. Both call rprSignupActivate(), which is safe to run twice.
//
//  === WHY THE EMAIL IS CHECKED BEFORE THE PAYMENT, NOT AFTER ===============
//  ⭐ THIS IS THE DIFFERENCE BETWEEN AN ANNOYANCE AND A REFUND. Every login
//    email must be unique across the platform. If that is only discovered
//    AFTER the money is taken, the shop has paid and cannot have an account,
//    and somebody has to refund it by hand. Checked here, he is told for
//    free, before a rupee moves, and simply uses another email or logs in.
//  ⚠ IT IS STILL CHECKED AGAIN AT ACTIVATION, because two people can submit
//    the same email in the seconds between. That check is the safety net;
//    this one is the one that actually saves the customer.
//
//  === WHAT THE BROWSER IS NEVER TRUSTED WITH ===============================
//  ⛔ THE PRICE. The form sends a plan id and a term, nothing more. Every
//     rupee is read from rprapp_master.plans on the server by
//     rprSignupQuote(). A price in the page could be edited by anyone with a
//     keyboard, and Razorpay would happily accept ₹1 for a Chain plan.
//  ⛔ THE PLAN'S LIMITS AND FEATURES. Same reason - they come from the plan
//     row when the tenant is created, never from this page.
//
//  === WHAT IS DELIBERATELY NOT HERE ========================================
//  ⛔ NO TRIAL, anywhere, in any wording.
//  ⛔ NO CHAIN PLAN. Chain is a conversation with the owner, not a checkout -
//     it needs branch counts and seats agreed first. Its card sends the
//     visitor to WhatsApp.
//  ⛔ NO LINK TO THE OTHER SERVER. Every link here is relative, so this page
//     can never send a retail shop to the sales-force login again.
// ============================================================================

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib_signup_pay.php';

session_start();
$db = db();

// A plan that is sold by this page. Chain is active and real, but not here.
const SIGNUP_EXCLUDED_PLANS = ['Chain'];

// ─────────────────────────────────────────────────────────────────────────
//  THE TWO POST STEPS, BOTH ANSWERING IN JSON
// ─────────────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $out = function (array $a, int $code = 200) { http_response_code($code); echo json_encode($a); exit; };

    // ⚠ READ THE BODY ONCE. Razorpay's own callback posts form fields, our
    //   own page posts JSON; accepting both keeps one entry point.
    $raw  = file_get_contents('php://input');
    $body = json_decode($raw, true);
    if (!is_array($body)) $body = $_POST;
    $action = (string)($body['action'] ?? '');

    try {
        // ── STEP ONE · CHECK, PARK, AND ASK RAZORPAY FOR AN ORDER ────────
        if ($action === 'start') {

            if (!rprRzpReady()) {
                $out(['error' => 'Online payment is not switched on yet. Please call us on 87900 51402.'], 503);
            }

            $company = trim((string)($body['company_name'] ?? ''));
            $name    = trim((string)($body['owner_name']   ?? ''));
            $email   = strtolower(trim((string)($body['owner_email'] ?? '')));
            $phone   = trim((string)($body['owner_phone']  ?? ''));
            $city    = trim((string)($body['city']         ?? ''));
            $state   = trim((string)($body['state']        ?? ''));
            $gstin   = strtoupper(trim((string)($body['gstin'] ?? '')));
            $pass    = (string)($body['password'] ?? '');
            $planId  = (int)($body['plan_id']   ?? 0);
            $term    = (int)($body['term_years'] ?? 1);

            if ($company === '' || $name === '' || $email === '' || $phone === '') {
                $out(['error' => 'Please fill in the shop name, your name, email and mobile number.'], 400);
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $out(['error' => 'That email address does not look right.'], 400);
            }
            // 10 digits is what an Indian mobile is. Anything else is a typo.
            if (!preg_match('/^[6-9]\d{9}$/', preg_replace('/\D/', '', $phone))) {
                $out(['error' => 'Please enter a 10-digit mobile number.'], 400);
            }
            if (strlen($pass) < 8) {
                $out(['error' => 'Please choose a password of at least 8 characters.'], 400);
            }
            // GSTIN is optional, but a wrong one printed on every bill is
            // worse than none at all.
            if ($gstin !== '' && !preg_match('/^\d{2}[A-Z]{5}\d{4}[A-Z]\d[A-Z][A-Z0-9]$/', $gstin)) {
                $out(['error' => 'That GSTIN does not look right. Leave it blank if you are not sure - you can add it later.'], 400);
            }

            // ── A BRAKE ON ABUSE ─────────────────────────────────────────
            //  Every start creates a real order at Razorpay. Without a limit,
            //  one script could make thousands of them in a minute.
            $ip = substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
            $t  = $db->prepare("SELECT COUNT(*) c FROM rprapp_master.signup_requests
                                 WHERE ip = ? AND created_at > (NOW() - INTERVAL 1 HOUR)");
            $t->bind_param('s', $ip);
            $t->execute();
            $tries = (int)$t->get_result()->fetch_assoc()['c'];
            $t->close();
            if ($tries >= 10) {
                $out(['error' => 'Too many attempts from this connection. Please call us on 87900 51402.'], 429);
            }

            // ── THE EMAIL, CHECKED BEFORE A RUPEE MOVES ──────────────────
            $e = $db->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
            $e->bind_param('s', $email);
            $e->execute();
            $taken = (bool)$e->get_result()->fetch_assoc();
            $e->close();
            if ($taken) {
                $out(['error' => 'That email already has an account with us. Please log in instead, or sign up with a different email.'], 409);
            }

            // ── WHAT IT COSTS, DECIDED HERE AND NOWHERE ELSE ─────────────
            $plan = rprSignupPlanOrFail($db, $planId);     // also refuses Chain
            $q    = rprSignupQuote($db, $planId, $term);

            // Parked BEFORE Razorpay is contacted, so that an order can never
            // exist with nothing behind it.
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $ua   = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255);
            $ins  = $db->prepare(
                "INSERT INTO rprapp_master.signup_requests
                   (company_name, owner_name, owner_email, owner_phone, gstin, city, state,
                    password_hash, plan_id, term_years, base_amount, gst_rate, gst_amount,
                    total_amount, razorpay_order_id, ip, user_agent)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            // A placeholder order id for the moment between the row and the
            // order. It is replaced below and is unique per row, so it can
            // never collide with a real one or with another placeholder.
            $tempOrder = 'pending_' . bin2hex(random_bytes(12));
            $ins->bind_param('ssssssssiiddddsss',
                $company, $name, $email, $phone, $gstin, $city, $state,
                $hash, $q['plan_id'], $q['term_years'], $q['base'], $q['gst_rate'],
                $q['gst'], $q['total'], $tempOrder, $ip, $ua);
            $ins->execute();
            $rowId = $db->insert_id;
            $ins->close();

            try {
                $orderId = rprRzpCreateOrder($q['paise'], 'rpr_' . $rowId, [
                    'shop'  => substr($company, 0, 100),
                    'plan'  => $q['plan_name'],
                    'term'  => $q['term_years'] . ' year',
                ]);
            } catch (Throwable $ex) {
                // The gateway refused or could not be reached. Mark the row
                // so it is not mistaken for an abandoned customer later.
                $f = $db->prepare("UPDATE rprapp_master.signup_requests
                                      SET status='failed', failure_reason=? WHERE id=?");
                $reason = substr($ex->getMessage(), 0, 255);
                $f->bind_param('si', $reason, $rowId);
                $f->execute();
                $f->close();
                throw $ex;
            }

            $u = $db->prepare("UPDATE rprapp_master.signup_requests SET razorpay_order_id=? WHERE id=?");
            $u->bind_param('si', $orderId, $rowId);
            $u->execute();
            $u->close();

            // RZP_KEY_ID is the only key the browser ever sees, and it is
            // meant to be public - Razorpay's checkout needs it. The secret
            // never leaves this server.
            $out([
                'order_id'  => $orderId,
                'key_id'    => RZP_KEY_ID,
                'amount'    => $q['paise'],
                'plan_name' => $q['plan_name'],
                'term'      => $q['term_years'],
                'total'     => number_format($q['total'], 2),
                'prefill'   => ['name' => $name, 'email' => $email, 'contact' => $phone],
            ]);
        }

        // ── STEP TWO · THE BROWSER CAME BACK FROM RAZORPAY ───────────────
        if ($action === 'confirm') {
            $orderId   = (string)($body['razorpay_order_id']   ?? '');
            $paymentId = (string)($body['razorpay_payment_id'] ?? '');
            $signature = (string)($body['razorpay_signature']  ?? '');

            // ⛔ NO SIGNATURE, NO ACCOUNT. Without this check anybody could
            //    post an order id and be given a free shop.
            if (!rprRzpPaymentSignatureOk($orderId, $paymentId, $signature)) {
                error_log('Signup: bad payment signature for order ' . $orderId);
                $out(['error' => 'We could not verify that payment. If money has left your account, call us on 87900 51402 and we will sort it out at once.'], 400);
            }

            $r = rprSignupActivate($db, $orderId, $paymentId);

            if ($r['outcome'] === 'activated' || $r['outcome'] === 'already') {
                $out(['ok' => true, 'email' => $r['email']]);
            }
            if ($r['outcome'] === 'not_found') {
                $out(['error' => 'We cannot find that order. Please call us on 87900 51402.'], 404);
            }
            // 'failed' - the money is real and the shop is not. Say so
            // honestly; the row carries the reason and so does the log.
            $out(['error' => 'Your payment went through but we could not open the account automatically. '
                           . 'Nothing is lost - please call us on 87900 51402 and we will finish it in a few minutes.'], 500);
        }

        $out(['error' => 'Unknown request.'], 400);

    } catch (Throwable $ex) {
        error_log('Signup error: ' . $ex->getMessage());
        $out(['error' => $ex->getMessage()], 400);
    }
}

// ─────────────────────────────────────────────────────────────────────────
//  THE PAGE
// ─────────────────────────────────────────────────────────────────────────
/**
 * Read a plan and refuse the ones this page does not sell.
 * ⚠ Checked on the SERVER, not by hiding a card. A hidden card is still a
 *   plan id anyone can post.
 */
function rprSignupPlanOrFail(mysqli $db, int $planId): array
{
    $q = $db->prepare("SELECT id, name FROM rprapp_master.plans
                        WHERE id=? AND active=1 AND business_type='retail' LIMIT 1");
    $q->bind_param('i', $planId);
    $q->execute();
    $p = $q->get_result()->fetch_assoc();
    $q->close();
    if (!$p) throw new RuntimeException('Please choose a plan.');
    if (in_array($p['name'], SIGNUP_EXCLUDED_PLANS, true)) {
        throw new RuntimeException('The ' . $p['name'] . ' plan is set up with us directly. Please call 87900 51402.');
    }
    return $p;
}

// Plain English for a switch name. A customer must never be shown
// 'item_locations'.
function rprFeatureLabel(string $k): string
{
    static $map = [
        'counter_billing' => 'Counter billing & GST invoices',
        'item_locations'  => 'Rack and shelf locations',
        'reordering'      => 'Automatic reorder list',
        'goods_inward'    => 'Goods inward and put-away',
        'promotions'      => 'Offers and promotions',
        'bank_recon'      => 'Bank reconciliation',
        'loans'           => 'Loans and EMIs',
        'schemes'         => 'Supplier schemes',
    ];
    return $map[$k] ?? '';
}

$plansRs = $db->query("SELECT id, name, default_features, price_yearly, price_2year,
                              max_users, max_branches, max_tills
                         FROM rprapp_master.plans
                        WHERE active=1 AND business_type='retail'
                        ORDER BY price_yearly");
$cards = [];
while ($p = $plansRs->fetch_assoc()) {
    $f  = (array)json_decode($p['default_features'] ?: '{}', true);
    $on = array_keys(array_filter($f, fn($v) => $v === true || $v === 1 || $v === '1' || $v === 'true'));

    $bullets = [];
    foreach ($on as $k) { $l = rprFeatureLabel($k); if ($l !== '') $bullets[] = $l; }
    // The five HR switches are one thing to a shopkeeper, not five.
    if (array_intersect($on, ['attendance', 'leaves', 'salary', 'advances', 'performance'])) {
        $bullets[] = 'Staff attendance, leave and salary';
    }

    $p['bullets'] = $bullets;
    $p['buyable'] = !in_array($p['name'], SIGNUP_EXCLUDED_PLANS, true)
                    && (float)$p['price_yearly'] > 0;
    $cards[] = $p;
}
$gst = (float)RPR_GST_RATE;
$h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Start your shop — RPR Retail ERP</title>
<style>
  :root{ --navy:#12233f; --navy-l:#1d3a66; --orange:#c2410c; --orange-d:#9a3412;
         --ink:#0f172a; --muted:#5f6b7f; --line:#e3e6ec; --bg:#f4f6f9; --ok:#155724; }
  *{box-sizing:border-box}
  body{margin:0;background:var(--bg);color:var(--ink);
       font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif}
  header{background:var(--navy);padding:18px 20px;text-align:center}
  header b{color:#fff;font-size:26px;font-weight:900;display:block;letter-spacing:.01em}
  header svg{margin:6px auto 4px;display:block}
  header i{font-style:normal;font-size:10px;font-weight:700;letter-spacing:.22em;
           text-transform:uppercase;color:#8d96a1}
  .wrap{max-width:1020px;margin:0 auto;padding:26px 16px 60px}
  h1{font-size:22px;margin:0 0 6px;text-align:center}
  .sub{text-align:center;color:var(--muted);font-size:14px;margin:0 0 22px}

  .terms{display:flex;justify-content:center;gap:0;margin:0 0 22px}
  .terms button{border:1px solid var(--line);background:#fff;padding:9px 20px;font-size:13.5px;
                font-weight:600;cursor:pointer;color:var(--muted)}
  .terms button:first-child{border-radius:8px 0 0 8px}
  .terms button:last-child{border-radius:0 8px 8px 0;border-left:0}
  .terms button.on{background:var(--navy);border-color:var(--navy);color:#fff}

  .plans{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(215px,1fr))}
  .plan{background:#fff;border:1px solid var(--line);border-radius:12px;padding:18px;display:flex;flex-direction:column}
  .plan.sel{border-color:var(--orange);box-shadow:0 0 0 2px rgba(194,65,12,.15)}
  .plan h3{margin:0 0 2px;font-size:16px;color:var(--navy)}
  .price{font-size:25px;font-weight:900;color:var(--navy);margin:8px 0 1px}
  .price span{font-size:12.5px;font-weight:600;color:var(--muted)}
  .gstline{font-size:11.5px;color:var(--muted);margin-bottom:10px}
  .save{display:inline-block;background:#fdf0e8;color:var(--orange-d);font-size:11px;
        font-weight:700;padding:2px 7px;border-radius:4px;margin-bottom:8px}
  ul{list-style:none;margin:0 0 14px;padding:0;flex:1}
  li{font-size:12.5px;color:var(--muted);padding:3px 0 3px 17px;position:relative;line-height:1.45}
  li:before{content:"";position:absolute;left:0;top:9px;width:6px;height:6px;border-radius:50%;background:var(--orange)}
  .lim{font-size:11.5px;color:var(--muted);border-top:1px solid var(--line);padding-top:9px;margin-bottom:12px}
  .pick{width:100%;padding:10px;border:0;border-radius:8px;background:var(--orange);color:#fff;
        font-size:14px;font-weight:700;cursor:pointer}
  .pick:hover{background:var(--orange-d)}
  .pick.ghost{background:#fff;color:var(--navy);border:1px solid var(--line)}

  .card{background:#fff;border:1px solid var(--line);border-radius:12px;padding:22px;margin-top:24px}
  .card h2{margin:0 0 4px;font-size:17px;color:var(--navy)}
  .card p.note{font-size:12.5px;color:var(--muted);margin:0 0 16px}
  label{display:block;font-size:11.5px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;
        color:var(--muted);margin:12px 0 4px}
  input{width:100%;padding:10px 11px;border:1px solid var(--line);border-radius:7px;font-size:14px;
        font-family:inherit;background:#fff;color:var(--ink)}
  input:focus{outline:0;border-color:var(--orange)}
  .row{display:grid;gap:12px;grid-template-columns:1fr 1fr}
  .hint{font-size:11.5px;color:var(--muted);margin-top:4px}
  .pay{width:100%;margin-top:20px;padding:13px;border:0;border-radius:8px;background:var(--orange);
       color:#fff;font-size:15.5px;font-weight:800;cursor:pointer}
  .pay:hover{background:var(--orange-d)}
  .pay:disabled{opacity:.55;cursor:default}
  .total{margin-top:16px;border:1px solid var(--line);border-radius:9px;padding:13px;background:#fafbfc;font-size:13.5px}
  .total div{display:flex;justify-content:space-between;padding:2px 0;color:var(--muted)}
  .total div.big{font-size:17px;font-weight:800;color:var(--navy);border-top:1px solid var(--line);
                 margin-top:7px;padding-top:9px}
  .err{background:#fef2f2;color:#991b1b;border:1px solid #f6cdc3;border-radius:8px;padding:11px 13px;
       font-size:13.5px;margin-top:14px;display:none}
  .done{text-align:center;padding:14px 0}
  .done .tick{font-size:40px;color:var(--ok)}
  .done h2{color:var(--ok);margin:6px 0 10px}
  .btn{display:inline-block;background:var(--orange);color:#fff;text-decoration:none;padding:12px 26px;
       border-radius:8px;font-weight:700;font-size:14.5px;margin-top:8px}
  .foot{text-align:center;font-size:12px;color:var(--muted);margin-top:26px;line-height:1.7}
  .foot a{color:var(--orange-d);text-decoration:none}
  @media(max-width:620px){ .row{grid-template-columns:1fr} }
</style>
</head>
<body>

<header>
  <b>RPR</b>
  <svg width="56" height="14" viewBox="0 0 56 14" fill="none" aria-hidden="true">
    <line x1="5.5" y1="7" x2="50.5" y2="7" stroke="#c2410c" stroke-width="1.6"/>
    <circle cx="5.5" cy="7" r="3.5" fill="#c2410c"/>
    <circle cx="28" cy="7" r="3.5" fill="#c2410c"/>
    <circle cx="50.5" cy="7" r="3.5" fill="#c2410c"/>
  </svg>
  <i>Retail ERP</i>
</header>

<div class="wrap">

  <div id="buyBox">
    <h1>Choose your plan</h1>
    <p class="sub">Pay once, and your shop is ready to use in about a minute.</p>

    <div class="terms">
      <button type="button" data-term="1" class="on">1 year</button>
      <button type="button" data-term="2">2 years</button>
    </div>

    <div class="plans">
      <?php foreach ($cards as $c):
        $y = (float)$c['price_yearly']; $t2 = (float)$c['price_2year'];
        $save = ($t2 > 0) ? (2 * $y - $t2) : 0; ?>
        <div class="plan" data-plan="<?= (int)$c['id'] ?>"
             data-y="<?= $y ?>" data-t2="<?= $t2 ?>" data-name="<?= $h($c['name']) ?>">
          <h3><?= $h($c['name']) ?></h3>
          <?php if ($save > 0): ?>
            <span class="save t2 only" style="display:none">Save ₹<?= number_format($save) ?></span>
          <?php endif; ?>
          <div class="price">₹<span class="amt"><?= number_format($y) ?></span>
            <span class="per">/ year</span></div>
          <div class="gstline">+ <?= rtrim(rtrim(number_format($gst, 2), '0'), '.') ?>% GST
            &nbsp;·&nbsp; you pay <b>₹<span class="withgst"><?= number_format($y * (1 + $gst / 100), 2) ?></span></b></div>
          <ul>
            <?php foreach ($c['bullets'] as $b): ?><li><?= $h($b) ?></li><?php endforeach; ?>
          </ul>
          <div class="lim">
            <?= (int)$c['max_users'] ?> user<?= $c['max_users'] > 1 ? 's' : '' ?> ·
            <?= (int)$c['max_branches'] ?> shop<?= $c['max_branches'] > 1 ? 's' : '' ?> ·
            <?= (int)$c['max_tills'] ?> till<?= $c['max_tills'] > 1 ? 's' : '' ?>
          </div>
          <?php if ($c['buyable']): ?>
            <button type="button" class="pick">Choose <?= $h($c['name']) ?></button>
          <?php else: ?>
            <a class="pick ghost" style="text-align:center;text-decoration:none;display:block;padding:10px"
               href="https://wa.me/918790051402">Talk to us</a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="card" id="formCard" style="display:none">
      <h2>Your shop details</h2>
      <p class="note">This is what will print on your bills. You can change any of it later.</p>

      <label>Shop name *</label>
      <input id="f_company" maxlength="180" autocomplete="organization">

      <div class="row">
        <div><label>Your name *</label><input id="f_name" maxlength="110" autocomplete="name"></div>
        <div><label>Mobile number *</label><input id="f_phone" maxlength="15" inputmode="numeric" autocomplete="tel"></div>
      </div>

      <label>Email * — this is your login</label>
      <input id="f_email" type="email" maxlength="180" autocomplete="email">

      <label>Password * — at least 8 characters</label>
      <input id="f_pass" type="password" minlength="8" autocomplete="new-password">

      <div class="row">
        <div><label>Town / city</label><input id="f_city" maxlength="70"></div>
        <div><label>State</label><input id="f_state" maxlength="70"></div>
      </div>

      <label>GSTIN <span style="text-transform:none;font-weight:400">(leave blank if you are not sure)</span></label>
      <input id="f_gstin" maxlength="15" style="text-transform:uppercase">

      <div class="total">
        <div><span id="t_plan">—</span><span id="t_base">—</span></div>
        <div><span>GST at <?= rtrim(rtrim(number_format($gst, 2), '0'), '.') ?>%</span><span id="t_gst">—</span></div>
        <div class="big"><span>To pay now</span><span id="t_total">—</span></div>
      </div>

      <button class="pay" id="payBtn">Pay and open my shop</button>
      <div class="err" id="err"></div>
      <p class="hint" style="text-align:center;margin-top:12px">
        Payment is handled by Razorpay. We never see your card or UPI details.</p>
    </div>
  </div>

  <div class="card done" id="doneBox" style="display:none">
    <div class="tick">&#10003;</div>
    <h2>Your shop is ready</h2>
    <p class="note" style="font-size:14px">Log in with <b id="d_email"></b> and the password you just chose.</p>
    <a class="btn" href="/">Go to login</a>
  </div>

  <div class="foot">
    Questions? Call <a href="tel:+918790051402">87900 51402</a> or
    <a href="tel:+919848296985">98482 96985</a> &nbsp;·&nbsp;
    <a href="mailto:info@rprtech.in">info@rprtech.in</a><br>
    RPR Tech Solutions &middot; from the group of M/s RPR Industries
  </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
  var GST = <?= json_encode($gst) ?>;
  var term = 1, planId = 0, planName = '';

  function money(n){ return n.toLocaleString('en-IN', {minimumFractionDigits:2, maximumFractionDigits:2}); }
  function whole(n){ return n.toLocaleString('en-IN'); }
  function el(id){ return document.getElementById(id); }

  // Repaint every card for the chosen term. The figures here are for READING
  // ONLY - the server works the real amount out again from the database and
  // that is what Razorpay is told to charge.
  function paintTerm() {
    document.querySelectorAll('.terms button').forEach(function (b) {
      b.classList.toggle('on', +b.dataset.term === term);
    });
    document.querySelectorAll('.plan').forEach(function (p) {
      var y = parseFloat(p.dataset.y), t2 = parseFloat(p.dataset.t2);
      var base = (term === 2 && t2 > 0) ? t2 : y;
      p.querySelector('.amt').textContent = whole(base);
      p.querySelector('.per').textContent = (term === 2 ? '/ 2 years' : '/ year');
      p.querySelector('.withgst').textContent = money(base * (1 + GST / 100));
      var s = p.querySelector('.save');
      if (s) s.style.display = (term === 2) ? 'inline-block' : 'none';
    });
    if (planId) paintTotal();
  }

  function paintTotal() {
    var p = document.querySelector('.plan[data-plan="' + planId + '"]');
    var y = parseFloat(p.dataset.y), t2 = parseFloat(p.dataset.t2);
    var base = (term === 2 && t2 > 0) ? t2 : y;
    var gst = Math.round(base * GST) / 100;
    el('t_plan').textContent  = planName + ' · ' + (term === 2 ? '2 years' : '1 year');
    el('t_base').textContent  = '₹' + money(base);
    el('t_gst').textContent   = '₹' + money(gst);
    el('t_total').textContent = '₹' + money(base + gst);
  }

  document.querySelectorAll('.terms button').forEach(function (b) {
    b.addEventListener('click', function () { term = +b.dataset.term; paintTerm(); });
  });

  document.querySelectorAll('.plan .pick').forEach(function (btn) {
    if (btn.tagName === 'A') return;            // the Chain card
    btn.addEventListener('click', function () {
      var card = btn.closest('.plan');
      planId   = +card.dataset.plan;
      planName = card.dataset.name;
      document.querySelectorAll('.plan').forEach(function (p) { p.classList.remove('sel'); });
      card.classList.add('sel');
      el('formCard').style.display = 'block';
      paintTotal();
      el('formCard').scrollIntoView({behavior:'smooth', block:'start'});
      el('f_company').focus();
    });
  });

  // ⭐ ARRIVING FROM rprerp.in WITH A PLAN ALREADY CHOSEN.
  //   rprerp.in/pricing.html links each Buy button here as ?plan=Basic (by NAME,
  //   so the website never needs to know internal plan numbers), optionally
  //   &term=2. The matching card is picked exactly as if it had been clicked;
  //   an unknown or not-sold-online plan (Chain) simply leaves the choice open.
  (function () {
    var qp = new URLSearchParams(location.search);
    if (qp.get('term') === '2') { term = 2; paintTerm(); }
    var want = (qp.get('plan') || '').trim().toLowerCase();
    if (!want) return;
    document.querySelectorAll('.plan').forEach(function (card) {
      if ((card.dataset.name || '').toLowerCase() !== want) return;
      var b = card.querySelector('.pick');
      if (b && b.tagName === 'BUTTON') b.click();
    });
  })();

  function fail(msg) {
    var e = el('err'); e.textContent = msg; e.style.display = 'block';
    el('payBtn').disabled = false;
    el('payBtn').textContent = 'Pay and open my shop';
  }

  function post(payload) {
    return fetch(location.pathname, {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify(payload)
    }).then(function (r) { return r.json().then(function (j) { return {ok: r.ok, j: j}; }); });
  }

  el('payBtn').addEventListener('click', function () {
    el('err').style.display = 'none';
    el('payBtn').disabled = true;
    el('payBtn').textContent = 'Please wait…';

    post({
      action: 'start', plan_id: planId, term_years: term,
      company_name: el('f_company').value, owner_name: el('f_name').value,
      owner_email:  el('f_email').value,   owner_phone: el('f_phone').value,
      city: el('f_city').value, state: el('f_state').value,
      gstin: el('f_gstin').value, password: el('f_pass').value
    }).then(function (res) {
      if (!res.ok) return fail(res.j.error || 'Something went wrong. Please try again.');

      var rzp = new Razorpay({
        key: res.j.key_id,
        order_id: res.j.order_id,
        amount: res.j.amount,
        currency: 'INR',
        name: 'RPR Retail ERP',
        description: res.j.plan_name + ' · ' + res.j.term + ' year',
        prefill: res.j.prefill,
        theme: {color: '#12233f'},
        // ⚠ THE SHOP IS NOT CREATED HERE. This only tells our server the
        //   payment finished; the server checks the signature with Razorpay's
        //   secret before anything is created. And if this browser closes
        //   before it runs, the webhook does the same job from Razorpay's
        //   side - which is why a shop never loses a paid account.
        handler: function (resp) {
          el('payBtn').textContent = 'Opening your shop…';
          post({
            action: 'confirm',
            razorpay_order_id:   resp.razorpay_order_id,
            razorpay_payment_id: resp.razorpay_payment_id,
            razorpay_signature:  resp.razorpay_signature
          }).then(function (c) {
            if (!c.ok) return fail(c.j.error || 'Payment taken, but the account did not open. Please call 87900 51402.');
            el('d_email').textContent = c.j.email;
            el('buyBox').style.display  = 'none';
            el('doneBox').style.display = 'block';
            window.scrollTo(0, 0);
          }).catch(function () {
            fail('Payment taken, but we lost the connection. Please call 87900 51402 - your shop is safe.');
          });
        },
        modal: { ondismiss: function () { fail('Payment was cancelled. Nothing has been charged.'); } }
      });
      rzp.on('payment.failed', function (r) {
        fail((r.error && r.error.description) ? r.error.description : 'The payment did not go through.');
      });
      rzp.open();
    }).catch(function () { fail('Could not reach our server. Please check your internet and try again.'); });
  });

  paintTerm();
})();
</script>
</body>
</html>
