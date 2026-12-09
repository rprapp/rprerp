<?php
// rprerp.in - our details, read from the RPR ERP admin panel (Website & company).
// The ERP lives on this same server; its lib_site_info.php reads the one copy that
// the admin panel edits, so the website, the ERP and our GST invoices always agree.
// If that file cannot be reached, the values below are shown instead - a page must
// never print an empty phone number.
// ⚠ This file holds no password: the database login stays in the ERP's own config.php.
// Browsers must ask for a fresh copy of every page each time (a quick check, only
// re-sent if it changed). Without this, Chrome kept showing an OLD home page it had
// saved earlier, while the server was already sending the new one (9 Dec 2026).
if (!headers_sent()) { header('Cache-Control: no-cache, must-revalidate'); }
$__app = getenv('RPR_APP_DIR') ?: '/var/www/rprapp';
if (is_file($__app . '/lib_site_info.php')) {
    try { require_once $__app . '/lib_site_info.php'; } catch (Throwable $e) { }
}
if (function_exists('rprSiteInfo')) {
    $S = rprSiteInfo();
} else {
    $S = ['seller_name' => 'M/s RPR Industries', 'seller_brand' => 'RPR Tech Solutions', 'company_cin' => '', 'seller_gstin' => '36BYVPM9271R1ZZ',
          'seller_address' => '23-3/2-1, Near Thollavagu, Mancherial, Telangana 504208', 'site_locations' => 'Bangalore | Hyderabad',
          'seller_phone' => '87900 51402', 'seller_email' => 'info@rprtech.in', 'site_whatsapp' => '87900 51402',
          'site_care_hours' => 'Mon–Sat, 9:30 am – 7:30 pm', 'care_list' => ['87900 51402', '98482 96985'],
          'site_facebook' => '', 'site_instagram' => '', 'site_linkedin' => '', 'site_youtube' => '',
          'wa_link' => 'https://wa.me/918790051402', 'tel_main' => 'tel:+918790051402'];
}
const RPR_SITE_SOCIAL_FALLBACK = ['site_facebook' => 'Facebook', 'site_instagram' => 'Instagram', 'site_linkedin' => 'LinkedIn', 'site_youtube' => 'YouTube'];
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function site_tel($n) { return 'tel:+91' . substr(preg_replace('/\D/', '', (string)$n), -10); }
// Simple one-colour icons for the footer (drawn here - no outside files).
function site_icon($k) {
    $p = [
      'site_facebook'  => '<path d="M14 8h3V4h-3c-2.8 0-4 1.8-4 4.3V10H7v4h3v8h4v-8h3l1-4h-4V8.6c0-.4.3-.6.6-.6z"/>',
      'site_instagram' => '<path d="M12 7.3A4.7 4.7 0 1 0 12 16.7 4.7 4.7 0 0 0 12 7.3zm0 7.7a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm4.9-8.9a1.1 1.1 0 1 0 0 2.2 1.1 1.1 0 0 0 0-2.2z"/><path d="M16.5 3h-9A4.5 4.5 0 0 0 3 7.5v9A4.5 4.5 0 0 0 7.5 21h9a4.5 4.5 0 0 0 4.5-4.5v-9A4.5 4.5 0 0 0 16.5 3zm2.8 13.5a2.8 2.8 0 0 1-2.8 2.8h-9a2.8 2.8 0 0 1-2.8-2.8v-9a2.8 2.8 0 0 1 2.8-2.8h9a2.8 2.8 0 0 1 2.8 2.8z"/>',
      'site_linkedin'  => '<path d="M4.5 9h3.2v11H4.5zM6.1 3.8a1.9 1.9 0 1 1 0 3.8 1.9 1.9 0 0 1 0-3.8zM10 9h3.1v1.5h.1c.4-.8 1.5-1.7 3.1-1.7 3.3 0 3.9 2.2 3.9 5V20H17v-5.4c0-1.3 0-2.9-1.8-2.9s-2 1.4-2 2.8V20H10z"/>',
      'site_youtube'   => '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4a2.5 2.5 0 0 0-1.8 1.8C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3z"/>',
    ][$k] ?? '';
    return '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">' . $p . '</svg>';
}
