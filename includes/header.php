<?php
require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/ui-helpers.php';
$current_page = basename($_SERVER['PHP_SELF']);
$current_cat = $_GET['category'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
$title_base = isset($page_title) && trim((string)$page_title) !== '' ? trim((string)$page_title) : SITE_NAME . ' — ' . TERRITORY;
// Avoid duplicating the company name when a page title already includes it.
$full_title = str_contains($title_base, SITE_NAME) ? $title_base : $title_base . ' | ' . SITE_NAME;
?>
    <title><?= e($full_title) ?></title>
<?php
$meta_description = (isset($page_description) && trim((string)$page_description) !== '')
    ? trim((string)$page_description)
    : SITE_NAME . ' — ' . SITE_TAGLINE . '. Explore the Apple portfolio and connect with our Guwahati-based General Trade distribution team.';
$meta_description = mb_substr($meta_description, 0, 158);
$og_title = isset($page_title) ? $page_title : (SITE_NAME . ' — ' . TERRITORY);
?>
<meta name="description" content="<?= e($meta_description) ?>">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#0071e3">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($og_title) ?>">
<meta property="og:description" content="<?= e($meta_description) ?>">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="<?= e($og_title) ?>">
<meta name="twitter:description" content="<?= e($meta_description) ?>">
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => SITE_NAME,
    'description' => SITE_TAGLINE,
    'email' => OFFICIAL_EMAIL,
    'telephone' => OFFICIAL_PHONE,
    'areaServed' => TERRITORY,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
    <link rel="icon" type="image/png" href="assets/images/getradecom-logo.png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="assets/css/custom.css?v=<?= @filemtime(__DIR__ . '/../assets/css/custom.css') ?: '2' ?>">
</head>
<body class="bg-white text-[#1d1d1f] flex flex-col min-h-screen selection:bg-[#0071e3]/15 selection:text-[#0071e3]">

<!-- Top Corporate & Territory Ribbon -->
<div id="top-territory-bar" class="bg-[#161617] text-[#a1a1a6] text-[11px] leading-tight py-2 px-4 border-b border-white/10">
    <div class="max-w-[1080px] mx-auto flex flex-wrap justify-between items-center gap-2">
        <div class="flex items-center gap-3">
            <span class="font-medium text-[#f5f5f7] tracking-tight">GE Tradecom Pvt. Ltd. &middot; Assam</span>
            <span class="hidden sm:inline text-white/20">|</span>
            <a href="about.php" class="hover:text-white transition inline-flex items-center gap-1">
                <svg class="w-3 h-3 text-[#2997ff]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span>About GE Tradecom</span>
            </a>
        </div>
        <div class="flex items-center">
            <a href="contact.php" class="group inline-flex items-center gap-2 px-3 py-0.5 rounded-full bg-white/[0.07] hover:bg-white/[0.13] border border-white/15 hover:border-[#2997ff]/50 text-[#f5f5f7] hover:text-white transition-all duration-200">
                <svg class="w-3 h-3 text-[#2997ff] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                <span class="font-medium">Contact Us</span>
                <span class="hidden sm:inline-block h-2.5 w-px bg-white/20" aria-hidden="true"></span>
                <span class="hidden sm:inline text-[#a1a1a6]">Mon&ndash;Sat, 9 AM &ndash; 6 PM</span>
                <svg class="w-3 h-3 text-[#2997ff] transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</div>

<!-- Official Apple-Style Frosted Sticky Navigation -->
<header id="main-navbar" class="sticky top-0 z-40 glass-nav border-b border-black/[0.08]">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6">
        <div class="flex justify-between items-center h-12 gap-3">
            <!-- Brand Wordmark (Left) -->
            <a href="index.php" class="flex items-center group shrink-0" aria-label="GE Tradecom Pvt. Ltd. Home">
                <img src="assets/images/getradecom-logo.png" alt="GE Tradecom Pvt. Ltd." class="h-8 w-auto object-contain transition-transform duration-300 group-hover:scale-[1.03]">
            </a>

            <!-- Centered Single-Row Navigation with Gliding Hover Pill -->
            <nav id="desktop-nav" class="hidden lg:flex items-center relative text-[12px] font-normal text-[#1d1d1f]/85">
                <div id="nav-hover-pill"></div>
                <a href="products.php?category=Mac" data-curtain="Mac" class="nav-trigger relative z-10 px-2 xl:px-2.5 py-1.5 hover:text-[#1d1d1f] transition <?= $current_page === 'products.php' && $current_cat === 'Mac' ? 'text-[#0071e3] font-medium' : '' ?>">Mac</a>
                <a href="products.php?category=iPad" data-curtain="iPad" class="nav-trigger relative z-10 px-2 xl:px-2.5 py-1.5 hover:text-[#1d1d1f] transition <?= $current_page === 'products.php' && $current_cat === 'iPad' ? 'text-[#0071e3] font-medium' : '' ?>">iPad</a>
                <a href="products.php?category=iPhone" data-curtain="iPhone" class="nav-trigger relative z-10 px-2 xl:px-2.5 py-1.5 hover:text-[#1d1d1f] transition <?= $current_page === 'products.php' && $current_cat === 'iPhone' ? 'text-[#0071e3] font-medium' : '' ?>">iPhone</a>
                <a href="products.php?category=Watch" data-curtain="Watch" class="nav-trigger relative z-10 px-2 xl:px-2.5 py-1.5 hover:text-[#1d1d1f] transition <?= $current_page === 'products.php' && $current_cat === 'Watch' ? 'text-[#0071e3] font-medium' : '' ?>">Watch</a>
                <a href="products.php?category=AirPods" data-curtain="AirPods" class="nav-trigger relative z-10 px-2 xl:px-2.5 py-1.5 hover:text-[#1d1d1f] transition <?= $current_page === 'products.php' && $current_cat === 'AirPods' ? 'text-[#0071e3] font-medium' : '' ?>">AirPods</a>
                <a href="products.php?category=TV+%26+Home" data-curtain="TVHome" class="nav-trigger relative z-10 px-2 xl:px-2.5 py-1.5 hover:text-[#1d1d1f] transition <?= $current_page === 'products.php' && $current_cat === 'TV & Home' ? 'text-[#0071e3] font-medium' : '' ?>">TV &amp; Home</a>
                <span class="text-black/15 px-1 select-none">|</span>
                <a href="about.php" data-curtain="About" class="nav-trigger relative z-10 px-2 xl:px-2.5 py-1.5 hover:text-[#1d1d1f] transition <?= $current_page === 'about.php' ? 'text-[#0071e3] font-medium' : '' ?>">About Us</a>
                <?php if (false): // Hidden temporarily — change false to true to restore Achievements nav ?>
                <a href="achievements.php" data-curtain="Achievements" class="nav-trigger relative z-10 px-2 xl:px-2.5 py-1.5 hover:text-[#1d1d1f] transition <?= $current_page === 'achievements.php' ? 'text-[#0071e3] font-medium' : '' ?>">Achievements</a>
                <?php endif; ?>
                <a href="services.php" data-curtain="Services" class="nav-trigger relative z-10 px-2 xl:px-2.5 py-1.5 hover:text-[#1d1d1f] transition <?= $current_page === 'services.php' ? 'text-[#0071e3] font-medium' : '' ?>">GT Distribution</a>
                <a href="careers.php" data-curtain="Careers" class="nav-trigger relative z-10 px-2 xl:px-2.5 py-1.5 hover:text-[#1d1d1f] transition <?= $current_page === 'careers.php' ? 'text-[#0071e3] font-medium' : '' ?>">Careers</a>
            </nav>

            <!-- Action Controls & Official Apple Authorised Dealer Lockup (Right) -->
            <div class="flex items-center gap-2 shrink-0">
                <a href="business.php"
                        class="hidden sm:inline-flex items-center px-3.5 py-1.5 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[12px] font-medium transition shadow-[0_1px_2px_rgba(0,113,227,0.3)] cursor-pointer whitespace-nowrap">
                    Partner with Us
                </a>
                <span class="hidden md:inline-block h-5 w-px bg-black/15 mx-1.5" aria-hidden="true"></span>
                <img src="assets/images/apple-authorised-distributor.png" alt="Apple Authorised General Trade Distributor" class="hidden md:block h-7 w-auto object-contain shrink-0">
                <button id="mobile-menu-btn" aria-label="Toggle Menu" aria-expanded="false"
                        class="lg:hidden p-2 rounded-full text-[#1d1d1f] hover:bg-black/[0.05] transition cursor-pointer">
                    <div id="apple-burger" class="apple-burger">
                        <span></span>
                        <span></span>
                    </div>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Animated Apple Drawer -->
    <div id="mobile-menu" class="lg:hidden bg-[#fbfbfd]/95 backdrop-blur-xl border-t border-black/[0.06] px-5">
        <div class="mobile-drawer-inner">
            <div class="py-4 space-y-1 text-[17px] font-semibold font-display">
                <a href="products.php" class="mobile-nav-item block py-2 border-b border-black/[0.06] text-[#1d1d1f]" style="transition-delay: 40ms;">All Products</a>
                <a href="products.php?category=iPhone" class="mobile-nav-item block py-1.5 text-[#424245]" style="transition-delay: 80ms;">iPhone</a>
                <a href="products.php?category=Mac" class="mobile-nav-item block py-1.5 text-[#424245]" style="transition-delay: 120ms;">Mac</a>
                <a href="products.php?category=iPad" class="mobile-nav-item block py-1.5 text-[#424245]" style="transition-delay: 160ms;">iPad</a>
                <a href="products.php?category=Watch" class="mobile-nav-item block py-1.5 text-[#424245]" style="transition-delay: 200ms;">Watch</a>
                <a href="products.php?category=AirPods" class="mobile-nav-item block py-1.5 text-[#424245]" style="transition-delay: 240ms;">AirPods</a>
                <a href="products.php?category=TV+%26+Home" class="mobile-nav-item block py-1.5 text-[#424245]" style="transition-delay: 280ms;">TV &amp; Home</a>
                <div class="pt-3 mt-2 border-t border-black/[0.06] space-y-1 text-[15px] font-medium">
                    <a href="about.php" class="mobile-nav-item block py-1.5 text-[#0071e3]" style="transition-delay: 320ms;">About Us &rarr;</a>
                    <a href="achievements.php" class="mobile-nav-item block py-1.5 text-[#1d1d1f]" style="transition-delay: 350ms;">Achievements &amp; Moments</a>
                    <a href="services.php" class="mobile-nav-item block py-1.5 text-[#1d1d1f]" style="transition-delay: 380ms;">GT Distribution &amp; Supply Chain</a>
                    <a href="careers.php" class="mobile-nav-item block py-1.5 text-[#1d1d1f]" style="transition-delay: 420ms;">Careers at GE Tradecom</a>
                    <a href="contact.php" class="mobile-nav-item block py-1.5 text-[#1d1d1f]" style="transition-delay: 500ms;">Contact Us</a>
                </div>
                <div class="pt-3 pb-2 mobile-nav-item" style="transition-delay: 530ms;">
                    <a href="business.php" class="block text-center w-full py-2.5 rounded-full bg-[#0071e3] text-white text-sm font-medium cursor-pointer">
                        Partner with Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Apple Global Nav Curtain Backdrop & Flyout Mega-Menu -->
<div id="nav-curtain-backdrop" aria-hidden="true"></div>
<div id="apple-nav-curtain" role="region" aria-label="Category Menu">
    <div class="curtain-inner">
        <div class="max-w-[1080px] mx-auto px-6 py-10">
            <div id="curtain-content" class="grid grid-cols-12 gap-8"></div>
        </div>
    </div>
</div>

<main class="flex-grow">
