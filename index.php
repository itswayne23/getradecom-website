<?php
require_once 'config/db.php';
$page_title = 'Corporate Portfolio — Apple Distribution & Assam Channel Network';
require_once 'includes/header.php';

// Fetch featured products from MySQL
$stmt = $pdo->query("SELECT * FROM products WHERE is_featured = 1 AND is_active = 1 ORDER BY FIELD(slug, 'iphone-duo','iphone-18-pro-max','iphone-18-pro','macbook-neo','imac','ipad-pro','apple-watch-ultra-4','airpods-5','apple-homeview'), id ASC LIMIT 9");
$featured_products = $stmt->fetchAll();

// Flash message after form submission
$flash = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);
?>

<?php if ($flash): ?>
<div class="bg-[#f5f5f7] border-b border-[#d2d2d7] text-[#1d1d1f] text-[13px] py-3 px-4 text-center font-medium">
    <span class="inline-block w-2 h-2 rounded-full bg-[#30d158] mr-2"></span><?= e($flash) ?>
</div>
<?php endif; ?>

<!-- Hero 1: GE Tradecom Pvt Ltd Executive Portfolio Stage -->
<section class="relative bg-[#020308] text-white overflow-hidden border-b border-white/10">
    <!-- Sweeping Blue & Magenta Wave Background -->
    <svg class="absolute inset-0 w-full h-full pointer-events-none select-none" viewBox="0 0 1440 680" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <defs>
            <linearGradient id="wave-blue-fill" x1="0%" y1="0%" x2="70%" y2="85%">
                <stop offset="0%" stop-color="#0055cc" stop-opacity="0.72"/>
                <stop offset="45%" stop-color="#0071e3" stop-opacity="0.32"/>
                <stop offset="100%" stop-color="#020308" stop-opacity="0"/>
            </linearGradient>
            <linearGradient id="wave-blue-rim" x1="0%" y1="55%" x2="55%" y2="0%">
                <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.95"/>
                <stop offset="55%" stop-color="#0ea5e9" stop-opacity="0.45"/>
                <stop offset="100%" stop-color="#0071e3" stop-opacity="0"/>
            </linearGradient>
            <linearGradient id="wave-purple-fill" x1="100%" y1="100%" x2="35%" y2="35%">
                <stop offset="0%" stop-color="#86198f" stop-opacity="0.78"/>
                <stop offset="45%" stop-color="#6b21a8" stop-opacity="0.38"/>
                <stop offset="100%" stop-color="#020308" stop-opacity="0"/>
            </linearGradient>
            <linearGradient id="wave-purple-rim" x1="42%" y1="100%" x2="100%" y2="30%">
                <stop offset="0%" stop-color="#c026d3" stop-opacity="0"/>
                <stop offset="45%" stop-color="#e879f9" stop-opacity="0.65"/>
                <stop offset="100%" stop-color="#f0abfc" stop-opacity="0.95"/>
            </linearGradient>
            <linearGradient id="glass-sheen-blue" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#38bdf8" stop-opacity="0"/>
                <stop offset="28%" stop-color="#7dd3fc" stop-opacity="0.16"/>
                <stop offset="50%" stop-color="#ffffff" stop-opacity="0.38"/>
                <stop offset="72%" stop-color="#7dd3fc" stop-opacity="0.16"/>
                <stop offset="100%" stop-color="#0071e3" stop-opacity="0"/>
            </linearGradient>
            <linearGradient id="glass-sheen-purple" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#c026d3" stop-opacity="0"/>
                <stop offset="28%" stop-color="#f0abfc" stop-opacity="0.16"/>
                <stop offset="50%" stop-color="#ffffff" stop-opacity="0.36"/>
                <stop offset="72%" stop-color="#f0abfc" stop-opacity="0.16"/>
                <stop offset="100%" stop-color="#86198f" stop-opacity="0"/>
            </linearGradient>
            <clipPath id="clip-blue-wave">
                <path d="M-80,360 C180,210 380,95 660,-40 L-80,-40 Z"/>
                <path d="M-60,340 C160,215 360,115 620,-20 L560,140 C320,250 150,360 -60,520 Z"/>
            </clipPath>
            <clipPath id="clip-purple-wave">
                <path d="M1520,210 C1230,360 980,500 620,720 L1520,720 Z"/>
            </clipPath>
            <filter id="wave-blur-lg" x="-20%" y="-20%" width="140%" height="140%">
                <feGaussianBlur stdDeviation="42"/>
            </filter>
            <filter id="wave-blur-sm" x="-10%" y="-10%" width="120%" height="120%">
                <feGaussianBlur stdDeviation="2.5"/>
            </filter>
        </defs>

        <rect width="1440" height="680" fill="#020308"/>

        <!-- Top-left luminous blue wave + full-area glass reflection -->
        <g class="hero-wave-breathe">
            <path d="M-80,360 C180,210 380,95 660,-40 L-80,-40 Z" fill="url(#wave-blue-fill)" filter="url(#wave-blur-lg)"/>
            <path d="M-60,340 C160,215 360,115 620,-20 L560,140 C320,250 150,360 -60,520 Z" fill="url(#wave-blue-fill)" opacity="0.75" filter="url(#wave-blur-lg)"/>
        </g>
        <g clip-path="url(#clip-blue-wave)">
            <rect x="-120" y="-80" width="380" height="680" fill="url(#glass-sheen-blue)" filter="url(#wave-blur-lg)" class="hero-glass-sheen"/>
        </g>
        <path d="M-40,335 C175,205 370,105 615,-15" fill="none" stroke="url(#wave-blue-rim)" stroke-width="4" filter="url(#wave-blur-sm)"/>
        <path d="M-40,335 C175,205 370,105 615,-15" fill="none" stroke="url(#wave-blue-rim)" stroke-width="1.5"/>

        <!-- Bottom-right luminous magenta/purple wave + full-area glass reflection -->
        <g class="hero-wave-breathe-delayed">
            <path d="M1520,210 C1230,360 980,500 620,720 L1520,720 Z" fill="url(#wave-purple-fill)" filter="url(#wave-blur-lg)"/>
        </g>
        <g clip-path="url(#clip-purple-wave)">
            <rect x="1140" y="120" width="420" height="680" fill="url(#glass-sheen-purple)" filter="url(#wave-blur-lg)" class="hero-glass-sheen-delayed"/>
        </g>
        <path d="M1500,225 C1210,375 960,515 650,700" fill="none" stroke="url(#wave-purple-rim)" stroke-width="4.5" filter="url(#wave-blur-sm)"/>
        <path d="M1500,225 C1210,375 960,515 650,700" fill="none" stroke="url(#wave-purple-rim)" stroke-width="1.5"/>
    </svg>

    <div class="relative z-10 max-w-[1080px] mx-auto px-4 sm:px-6 pt-16 sm:pt-24 pb-14 text-center">
        <h1 class="font-display text-4xl sm:text-6xl lg:text-[68px] font-semibold tracking-tight leading-[1.05] mb-4">
            Official Apple <span class="text-[#86868b] font-normal">Distributor for</span> <span class="ai-gradient-text">Assam</span>
        </h1>

        <p class="text-[17px] sm:text-[20px] text-[#a1a1a6] font-normal max-w-3xl mx-auto leading-relaxed mb-8">
            Bringing genuine Apple innovation closer to every corner of Assam.
        </p>

        <div class="flex flex-wrap justify-center items-center gap-3.5 mb-12">
            <a href="products.php" class="btn-tactile px-7 py-3 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white font-medium text-[15px] transition shadow-[0_6px_24px_rgba(0,113,227,0.35)]">
                Explore Product Portfolio
            </a>
            <a href="about.php" class="btn-tactile px-7 py-3 rounded-full bg-transparent hover:bg-white/10 text-[#2997ff] border border-[#2997ff]/60 font-medium text-[15px] transition">
                About GE Tradecom
            </a>
            <button onclick="openEnquiryModal('retail_trade', 'Retail Trade Enquiry')" class="px-5 py-3 text-[15px] font-medium text-[#f5f5f7] hover:text-[#2997ff] apple-link-arrow transition cursor-pointer">
                <span>Retail Trade Enquiry</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
</section>

<!-- iPhone Duo Showcase Video -->
<section id="iphone-duo-showcase" class="bg-white border-b border-black/[0.06] overflow-hidden">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-8 sm:py-10 flex justify-center">
        <video class="w-full max-w-[960px] h-auto block mx-auto"
               autoplay muted loop playsinline preload="auto"
               poster="assets/images/products/iphone-duo-star-white.png"
               aria-label="iPhone Duo unfolding showcase animation">
            <source src="assets/videos/iphone-duo-hero.mp4" type="video/mp4">
        </video>
    </div>
</section>

<!-- Two-Up Apple Promo Grid (Company Profile + Become a Channel Partner) -->
<section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Tile 1: Company Profile (Separated from Jigar 2026 Gallery) -->
        <div class="reveal-card apple-card rounded-[28px] bg-[#161617] text-white p-9 sm:p-11 flex flex-col justify-between min-h-[320px] relative overflow-hidden">
            <div class="absolute -right-12 -bottom-12 w-56 h-56 rounded-full bg-[#0071e3]/20 blur-3xl pointer-events-none"></div>
            <div class="relative z-10">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-[#2997ff]">Company Profile &middot; <?= e(SITE_NAME) ?></span>
                <h3 class="font-display text-3xl font-semibold tracking-tight mt-2 mb-2">Apple Authorised GT Distributor</h3>
                <p class="text-[15px] text-[#a1a1a6] max-w-md leading-relaxed mb-5">
                    <?= e(SITE_NAME) ?> is an Apple Authorised General Trade (GT) Distributor serving Assam&rsquo;s retail network with structured SKU allocation, supply chain reliability, and market execution.
                </p>
                <div class="flex flex-wrap gap-2">
                    <?php foreach (['Distribution Excellence', 'Retail Network', 'Inventory Management', 'Market Execution', 'Trade Marketing'] as $strength): ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/[0.08] border border-white/10 text-[11px] text-[#f5f5f7]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#30d158]"></span>
                        <?= e($strength) ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="relative z-10 pt-8 flex flex-wrap gap-3">
                <a href="about.php" class="btn-tactile px-5 py-2.5 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[13px] font-medium transition">
                    Explore Company Profile
                </a>
            </div>
        </div>

        <!-- Tile 2: Become a Channel Partner -->
        <div class="reveal-card apple-card rounded-[28px] bg-[#f5f5f7] text-[#1d1d1f] p-9 sm:p-11 flex flex-col justify-between min-h-[320px] border border-black/[0.04] relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-52 h-52 rounded-full bg-[#0071e3]/10 blur-3xl pointer-events-none"></div>
            <div class="relative z-10">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Authorised General Trade Network</span>
                <h3 class="font-display text-3xl font-semibold tracking-tight mt-2 mb-2">Partner with GE Tradecom</h3>
                <p class="text-[15px] text-[#6e6e73] max-w-md leading-relaxed">
                    Onboard with GE Tradecom Pvt. Ltd. for Assam General Trade Apple distribution, planned SKU allocation, and retail partner enablement.
                </p>
            </div>
            <div class="relative z-10 pt-8 flex flex-wrap gap-3">
                <a href="business.php" class="btn-tactile px-5 py-2.5 rounded-full bg-[#1d1d1f] hover:bg-black text-white text-[13px] font-medium transition">
                    Become a Channel Partner
                </a>
                <button type="button" onclick="openEnquiryModal('distribution_network', 'Distribution Network Enquiry')"
                        class="btn-tactile px-5 py-2.5 rounded-full bg-white hover:bg-[#e8e8ed] text-[#1d1d1f] border border-[#d2d2d7] text-[13px] font-medium transition cursor-pointer">
                    Distribution Network Enquiry
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Four Homepage Highlights (General Trade Distribution) -->
<section class="hero-light-stage border-y border-black/[0.06]">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-16">
        <div class="max-w-3xl mb-10">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Apple General Trade Distribution &middot; <?= e(SITE_NAME) ?></span>
            <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight text-[#1d1d1f] mt-1">
                Core strengths across Assam&rsquo;s General Trade network.
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="reveal-card apple-card bg-white rounded-[26px] p-7 border border-black/[0.04]">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">01 / Coverage</span>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Regional Reach</h3>
                <p class="text-[14px] text-[#6e6e73] leading-relaxed">
                    Extensive distribution coverage across Assam&rsquo;s key cities, towns and retail markets.
                </p>
            </div>
            <div class="reveal-card apple-card bg-white rounded-[26px] p-7 border border-black/[0.04]">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">02 / Governance</span>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Distribution Excellence</h3>
                <p class="text-[14px] text-[#6e6e73] leading-relaxed">
                    Authorised Apple distribution with structured GT channel management and governance.
                </p>
            </div>
            <div class="reveal-card apple-card bg-white rounded-[26px] p-7 border border-black/[0.04]">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">03 / Expansion</span>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Retail Network Development</h3>
                <p class="text-[14px] text-[#6e6e73] leading-relaxed">
                    Expanding market presence through retail partner development and channel expansion.
                </p>
            </div>
            <div class="reveal-card apple-card bg-white rounded-[26px] p-7 border border-black/[0.04]">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">04 / Fulfilment</span>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Supply Chain Excellence</h3>
                <p class="text-[14px] text-[#6e6e73] leading-relaxed">
                    Efficient inventory planning, product availability and reliable distribution fulfilment.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Category Quick Strip (Apple Store Shelf) -->
<section class="bg-white border-b border-black/[0.06]">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-8">
            <h2 class="font-display text-2xl sm:text-[32px] font-semibold tracking-tight text-[#1d1d1f]">
                Product Portfolio. <span class="text-[#6e6e73] font-normal">Explore every Apple category.</span>
            </h2>
            <a href="products.php" class="text-[14px] font-medium text-[#0071e3] hover:underline apple-link-arrow shrink-0">
                <span>Browse &amp; compare all models</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
            <?php
            $categories = [
                ['name' => 'iPhone', 'sub' => 'Titanium & Pro'],
                ['name' => 'Mac', 'sub' => 'Apple Silicon'],
                ['name' => 'iPad', 'sub' => 'Touch & Pencil'],
                ['name' => 'Watch', 'sub' => 'Health & Fitness'],
                ['name' => 'AirPods', 'sub' => 'Spatial Audio'],
                ['name' => 'TV & Home', 'sub' => 'Smart Living'],
            ];
            foreach ($categories as $cat): ?>
            <a href="products.php?category=<?= urlencode($cat['name']) ?>"
               class="reveal-card apple-card bg-[#f5f5f7] hover:bg-[#ededf0] rounded-[22px] p-5 text-center flex flex-col items-center justify-center border border-black/[0.03]">
                <div class="w-12 h-12 mb-3 rounded-2xl bg-white shadow-sm flex items-center justify-center text-[#1d1d1f]">
                    <?= render_category_icon($cat['name']) ?>
                </div>
                <div class="font-semibold text-[14px] text-[#1d1d1f] tracking-tight"><?= e($cat['name']) ?></div>
                <div class="text-[11px] text-[#6e6e73] mt-0.5"><?= e($cat['sub']) ?></div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products Grid (Live from MySQL) -->
<section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-8">
        <div>
            <h2 class="font-display text-3xl sm:text-[34px] font-semibold tracking-tight text-[#1d1d1f]">
                Featured lineup. <span class="text-[#6e6e73] font-normal">Hardware across our Assam channel.</span>
            </h2>
            <p class="text-[#6e6e73] text-[14px] mt-1">Explore official specifications, request consumer offers availability, or connect with our General Trade desk.</p>
        </div>
        <a href="products.php" class="text-[14px] font-medium text-[#0071e3] hover:underline apple-link-arrow shrink-0">
            <span>View &amp; compare all</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($featured_products as $p): ?>
        <article class="reveal-card apple-card bg-[#f5f5f7] rounded-[28px] p-7 flex flex-col justify-between border border-black/[0.04]">
            <div>
                <div class="flex justify-between items-center mb-5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#6e6e73]"><?= e($p['category']) ?></span>
                    <?php if (!empty($p['badge'])): ?>
                    <span class="text-[10px] font-semibold uppercase tracking-wider bg-[#1d1d1f] text-white px-2.5 py-0.5 rounded-full"><?= e($p['badge']) ?></span>
                    <?php endif; ?>
                </div>

                <?php
                    $homeColorImgs = get_product_color_images($p['slug']);
                    $homeImg = !empty($homeColorImgs) ? reset($homeColorImgs) : ($p['image_url'] ?? '');
                    $homeVisualId = 'home-visual-' . (int)$p['id'];
                ?>
                <div class="py-4 mb-5 flex items-center justify-center min-h-[175px]">
                    <?= render_product_visual($p['category'], false, $homeImg, $p['name'], $homeVisualId, 'card') ?>
                </div>

                <h3 class="font-display text-2xl font-semibold tracking-tight text-[#1d1d1f] mb-1"><?= e($p['name']) ?></h3>
                <p class="text-[14px] text-[#6e6e73] mb-4 leading-snug"><?= e($p['tagline']) ?></p>

                <?php if (!empty($p['colors'])): ?>
                <div class="mb-6">
                    <?= render_color_swatches($p['colors'], true, $p['slug'], $homeVisualId) ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <button onclick="openEnquiryModal('retail_trade', '<?= e($p['name']) ?>')" class="btn-tactile flex-1 py-2.5 px-3 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[12px] font-medium transition cursor-pointer">
                    Enquire
                </button>
                <button onclick="openEnquiryModal('stock_notify', '<?= e($p['name']) ?>')" class="btn-tactile py-2.5 px-3.5 rounded-full bg-white hover:bg-[#e8e8ed] text-[#1d1d1f] text-[12px] font-medium border border-[#d2d2d7] transition cursor-pointer" title="Notify when configuration is in stock">
                    Notify
                </button>
                <a href="product-details.php?slug=<?= urlencode($p['slug']) ?>" class="btn-tactile py-2.5 px-4 rounded-full bg-white hover:bg-[#e8e8ed] text-[#1d1d1f] text-[12px] font-medium border border-[#d2d2d7] transition">
                    Specs
                </a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- Apple Store Style Horizontal Value Rail ("Channel Services & Programmes") -->
<section class="bg-[#f5f5f7] py-16 border-y border-black/[0.05] overflow-hidden">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
        <div class="flex items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="font-display text-3xl sm:text-[34px] font-semibold tracking-tight text-[#1d1d1f]">
                    Channel ecosystem. <span class="text-[#6e6e73] font-normal">General Trade execution &amp; enablement.</span>
                </h2>
            </div>
            <div class="hidden sm:flex items-center gap-2 shrink-0">
                <button type="button" onclick="scrollValueRail(-340)" aria-label="Scroll left"
                        class="w-9 h-9 rounded-full bg-white border border-black/10 hover:bg-[#e8e8ed] flex items-center justify-center text-[#1d1d1f] transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" onclick="scrollValueRail(340)" aria-label="Scroll right"
                        class="w-9 h-9 rounded-full bg-white border border-black/10 hover:bg-[#e8e8ed] flex items-center justify-center text-[#1d1d1f] transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <div id="value-rail" class="flex gap-5 overflow-x-auto no-scrollbar pb-2">
            <a href="services.php#engagement" class="snap-start shrink-0 w-[290px] sm:w-[300px] apple-card bg-white rounded-[26px] p-7 block border border-black/[0.04]">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Partner Enablement</span>
                <h3 class="font-display text-xl font-semibold mt-2 mb-2 text-[#1d1d1f]">Retail Partner Engagement</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">Partner communication, business coordination and channel engagement initiatives.</p>
            </a>

            <a href="services.php#execution" class="snap-start shrink-0 w-[290px] sm:w-[300px] apple-card bg-white rounded-[26px] p-7 block border border-black/[0.04]">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Field Operations</span>
                <h3 class="font-display text-xl font-semibold mt-2 mb-2 text-[#1d1d1f]">Sales &amp; Market Execution</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">Market coverage, retail productivity, sales planning and field-force coordination.</p>
            </a>

            <a href="services.php#trade-marketing" class="snap-start shrink-0 w-[290px] sm:w-[300px] apple-card bg-white rounded-[26px] p-7 block border border-black/[0.04]">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Market Activation</span>
                <h3 class="font-display text-xl font-semibold mt-2 mb-2 text-[#1d1d1f]">Trade Marketing &amp; Market Development</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">Retail visibility, product launches, promotional programmes and in-market activation.</p>
            </a>

            <a href="about.php#moments" class="snap-start shrink-0 w-[290px] sm:w-[300px] apple-card bg-white rounded-[26px] p-7 block border border-black/[0.04]">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Event Gallery</span>
                <h3 class="font-display text-xl font-semibold mt-2 mb-2 text-[#1d1d1f]">Jigar 2026 Highlights</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">Moments from Jigar &mdash; Apple Partners Connect 2026 in Sonapur, Assam.</p>
            </a>

            <a href="careers.php" class="snap-start shrink-0 w-[290px] sm:w-[300px] apple-card bg-white rounded-[26px] p-7 block border border-black/[0.04]">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Join Our Team</span>
                <h3 class="font-display text-xl font-semibold mt-2 mb-2 text-[#1d1d1f]">Careers at GE Tradecom</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">Explore openings across Sales, Supply Chain, Partner Coordination, IT, and Administration.</p>
            </a>
        </div>
    </div>
</section>

<!-- Talk to a Specialist Banner -->
<section class="max-w-[1200px] mx-auto px-4 sm:px-6 pt-16">
    <div class="reveal-card ai-ring bg-[#161617] text-white rounded-[32px] p-10 sm:p-14 flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-hidden">
        <div class="absolute -left-16 -top-16 w-64 h-64 rounded-full bg-[#2997ff]/15 blur-3xl pointer-events-none"></div>
        <div class="max-w-xl relative z-10">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#2997ff]"><?= e(SITE_NAME) ?> &middot; General Trade</span>
            <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight mt-1 mb-3">Partner with GE Tradecom.</h2>
            <p class="text-[#a1a1a6] text-[15px] leading-relaxed">
                Connect with our Assam General Trade distribution team for retail trade enquiries, channel partner onboarding, or distribution network coordination.
            </p>
        </div>
        <div class="flex flex-wrap gap-3 relative z-10">
            <button onclick="openEnquiryModal('channel_partner', 'Become a Channel Partner')" class="btn-tactile px-6 py-3 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[14px] font-medium transition cursor-pointer">
                Become a Channel Partner
            </button>
            <button onclick="openEnquiryModal('retail_trade', 'Retail Trade Enquiry')" class="btn-tactile px-6 py-3 rounded-full bg-white text-[#1d1d1f] hover:bg-[#f5f5f7] text-[14px] font-medium transition cursor-pointer">
                Retail Trade Enquiry
            </button>
        </div>
    </div>
</section>

<script>
(function() {
    const rail = document.getElementById('value-rail');
    if (!rail || rail.children.length < 2) return;

    function getStepWidth() {
        return rail.children[1].offsetLeft - rail.children[0].offsetLeft;
    }

    let isPaused = false;
    let pauseTimer = null;
    let lastTs = null;
    let scrollPos = rail.scrollLeft;
    const speedPxPerSec = 42;
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function pauseTemporarily(ms) {
        isPaused = true;
        clearTimeout(pauseTimer);
        pauseTimer = setTimeout(() => {
            scrollPos = rail.scrollLeft;
            isPaused = false;
            lastTs = null;
        }, ms);
    }

    function recycleForward() {
        const step = getStepWidth();
        if (step <= 0) return;
        while (scrollPos >= step) {
            rail.appendChild(rail.firstElementChild);
            scrollPos -= step;
            rail.scrollLeft = scrollPos;
        }
    }

    window.scrollValueRail = function(delta) {
        const step = getStepWidth();
        if (step <= 0) return;
        const amount = delta > 0 ? step : -step;

        if (amount < 0 && rail.scrollLeft < step) {
            rail.prepend(rail.lastElementChild);
            rail.scrollLeft += step;
        } else if (amount > 0 && rail.scrollLeft + rail.clientWidth + step > rail.scrollWidth) {
            rail.appendChild(rail.firstElementChild);
            rail.scrollLeft -= step;
        }

        scrollPos = rail.scrollLeft;
        pauseTemporarily(1600);
        rail.scrollBy({ left: amount, behavior: 'smooth' });
    };

    rail.addEventListener('mouseenter', () => { isPaused = true; });
    rail.addEventListener('mouseleave', () => { scrollPos = rail.scrollLeft; isPaused = false; lastTs = null; });
    rail.addEventListener('focusin', () => { isPaused = true; });
    rail.addEventListener('focusout', () => { scrollPos = rail.scrollLeft; isPaused = false; lastTs = null; });
    rail.addEventListener('pointerdown', () => pauseTemporarily(2000), { passive: true });
    rail.addEventListener('touchstart', () => pauseTemporarily(2000), { passive: true });

    if (!reducedMotion) {
        function tick(ts) {
            if (lastTs !== null && !isPaused) {
                const dt = Math.min(ts - lastTs, 64) / 1000;
                scrollPos += speedPxPerSec * dt;
                rail.scrollLeft = scrollPos;
                recycleForward();
            }
            lastTs = ts;
            requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }
})();
</script>

<?php require_once 'includes/footer.php'; ?>
