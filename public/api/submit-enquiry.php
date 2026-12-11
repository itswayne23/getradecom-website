<?php
require_once __DIR__ . '/../../app/config/db.php';
require_once __DIR__ . '/../../app/config/site.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Verify CSRF token
$token = $_POST['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    $_SESSION['flash_message'] = 'Session expired or invalid request. Please try again.';
    header('Location: ../index.php');
    exit;
}

// Return to the originating page only when it belongs to this site (open-redirect guard).
$fallback = '../index.php';
$referer  = $_SERVER['HTTP_REFERER'] ?? '';
$refParts = parse_url($referer);
$currentHost = $_SERVER['HTTP_HOST'] ?? '';
$sameHost = !empty($refParts['host']) && $currentHost !== ''
    && strcasecmp($refParts['host'], $currentHost) === 0;
$isRelative = str_starts_with($referer, '../') || str_starts_with($referer, '/');
$redirect_back = ($sameHost || $isRelative) ? $referer : $fallback;

$action = $_POST['action'] ?? 'enquiry';

if ($action === 'subscribe') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $consent = isset($_POST['consent']) ? 1 : 0;

    if (!$email || !$consent) {
        $_SESSION['flash_message'] = 'Please enter a valid email address and accept the subscription consent.';
        header('Location: ' . $redirect_back);
        exit;
    }

    $stmt = $pdo->prepare("INSERT IGNORE INTO subscribers (email, consent_given) VALUES (:email, :consent)");
    $stmt->execute([':email' => $email, ':consent' => $consent]);

    $_SESSION['flash_message'] = 'Subscribed! You will receive updates on GE Tradecom Assam launches and approved campaigns.';
    header('Location: ' . $redirect_back);
    exit;
}

// Standard General Trade / Channel Partner / Product Offers / Distribution / Stock Notify / Career
$allowed_types = ['retail_trade', 'channel_partner', 'product_offers', 'distribution_network', 'stock_notify', 'career', 'general'];
// Older pages and bookmarks may still post the previous enquiry types.
$legacy_types = [
    'product'           => 'product_offers',
    'specialist'        => 'retail_trade',
    'business'          => 'channel_partner',
    'trade_in'          => 'retail_trade',
    'dealer_onboarding' => 'channel_partner',
    'education'         => 'retail_trade',
    'workshop'          => 'retail_trade',
];
$posted_type = trim($_POST['enquiry_type'] ?? '');
if (in_array($posted_type, $allowed_types, true)) {
    $enquiry_type = $posted_type;
} elseif (isset($legacy_types[$posted_type])) {
    $enquiry_type = $legacy_types[$posted_type];
} else {
    $enquiry_type = 'general';
}

$full_name = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$company_name = trim($_POST['company_name'] ?? '') ?: null;
$district = trim($_POST['district'] ?? '') ?: null;
$product_interest = trim($_POST['product_interest'] ?? '') ?: null;
$quantity = max(1, (int)($_POST['quantity'] ?? 1));
$message = trim($_POST['message'] ?? '') ?: null;
$consent_given = isset($_POST['consent']) ? 1 : 0;

if ($full_name === '' || $phone === '' || !$email || !$consent_given) {
    $_SESSION['flash_message'] = 'Please complete all required fields and accept the contact consent checkbox.';
    header('Location: ' . $redirect_back);
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO enquiries
        (enquiry_type, full_name, phone, email, company_name, district, product_interest, quantity, message, consent_given)
    VALUES
        (:enquiry_type, :full_name, :phone, :email, :company_name, :district, :product_interest, :quantity, :message, :consent_given)
");

try {
    $stmt->execute([
        ':enquiry_type' => $enquiry_type,
        ':full_name' => $full_name,
        ':phone' => $phone,
        ':email' => $email,
        ':company_name' => $company_name,
        ':district' => $district,
        ':product_interest' => $product_interest,
        ':quantity' => $quantity,
        ':message' => $message,
        ':consent_given' => $consent_given,
    ]);
} catch (PDOException $e) {
    // Graceful fallback if an un-migrated DB lacks newer ENUM values
    $taggedInterest = '[' . $enquiry_type . '] ' . ($product_interest ?? '');
    try {
        $stmt->execute([
            ':enquiry_type' => 'general',
            ':full_name' => $full_name,
            ':phone' => $phone,
            ':email' => $email,
            ':company_name' => $company_name,
            ':district' => $district,
            ':product_interest' => trim($taggedInterest),
            ':quantity' => $quantity,
            ':message' => $message,
            ':consent_given' => $consent_given,
        ]);
    } catch (PDOException $fallbackError) {
        error_log('Enquiry insert failed: ' . $fallbackError->getMessage());
        $_SESSION['flash_message'] = 'We could not record your request right now. Please email ' . OFFICIAL_EMAIL . ' or call ' . OFFICIAL_PHONE . '.';
        header('Location: ' . $redirect_back);
        exit;
    }
}

$_SESSION['flash_message'] = 'Thank you, ' . $full_name . '! Your request has been recorded and routed for GE Tradecom Assam follow-up.';
header('Location: ' . $redirect_back);
exit;
