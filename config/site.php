<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'GE Tradecom Pvt. Ltd.');
define('SITE_SHORT', 'getradeCom');
define('SITE_TAGLINE', 'Apple Authorised General Trade (GT) Distributor — Assam');
define('OFFICIAL_PHONE', '+91 60020 91639');
define('OFFICIAL_WHATSAPP', '916002091639');        // Country code + number, no +
define('OFFICIAL_EMAIL', 'hr@getradecom.in');
define('OFFICIAL_ADDRESS', '4th Floor, Bordoichilla (K), G.S. Road, Bhangaghar, Guwahati, Kamrup, Assam 781005, IN');
// Hidden until the updated address is finalized. Set to true to show it again.
define('SHOW_OFFICIAL_ADDRESS', false);
define('OFFICIAL_HOURS', 'Monday - Saturday, 9:00 AM - 6:00 PM');
define('TERRITORY', 'Assam, India');

// CSRF Token Helper
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">';
}

function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
