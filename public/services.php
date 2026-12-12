<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$page_title = 'General Trade Distribution & Capabilities';
$page_description = 'Apple General Trade (GT) distribution capabilities from GE Tradecom Pvt. Ltd. — channel management, product allocation, retail network development, supply chain and trade marketing across Assam.';
require_once __DIR__ . '/../app/includes/header.php';

$flash = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);
?>

<?php if ($flash): ?>
<div class="bg-[#f5f5f7] border-b border-[#d2d2d7] text-[#1d1d1f] text-[13px] py-3 px-4 text-center font-medium">
    <span class="inline-block w-2 h-2 rounded-full bg-[#30d158] mr-2"></span><?= e($flash) ?>
</div>
<?php endif; ?>

<section class="hero-light-stage border-b border-black/[0.06] py-14">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
        <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Apple General Trade Distribution &middot; <?= e(SITE_NAME) ?></span>
        <h1 class="font-display text-4xl sm:text-5xl font-semibold tracking-tight text-[#1d1d1f] mt-1">GT Distribution &amp; Channel Capabilities</h1>
        <p class="text-[#6e6e73] text-[15px] sm:text-[17px] mt-2 max-w-2xl">
            Exclusively focused on Apple General Trade (GT) distribution across Assam &mdash; combining structured inventory allocation, retail network development, market execution, and trade marketing.
        </p>
    </div>
</section>

<section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-14 space-y-14">
    <!-- Four GT Distribution & Supply Capabilities -->
    <div>
        <div class="max-w-2xl mb-8">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Core Distribution</span>
            <h2 class="font-display text-3xl font-semibold tracking-tight text-[#1d1d1f] mt-1">General Trade Distribution Framework</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-8">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">01 / Channel Management</span>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">GT Distribution &amp; Channel Management</h3>
                <p class="text-[14px] text-[#6e6e73] leading-relaxed">
                    Authorised Apple product distribution, planned inventory allocation and reliable supply across Assam&rsquo;s General Trade network.
                </p>
            </div>
            <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-8">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">02 / Inventory Management</span>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Product Availability &amp; Allocation</h3>
                <p class="text-[14px] text-[#6e6e73] leading-relaxed">
                    Structured SKU planning, inventory deployment and stock availability aligned with channel demand.
                </p>
            </div>
            <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-8">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">03 / Retail Network</span>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Retail Network Development</h3>
                <p class="text-[14px] text-[#6e6e73] leading-relaxed">
                    Expanding Apple&rsquo;s GT presence through partner onboarding, market penetration and retail network expansion.
                </p>
            </div>
            <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-8">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">04 / Supply Chain</span>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Distribution &amp; Supply Chain</h3>
                <p class="text-[14px] text-[#6e6e73] leading-relaxed">
                    Efficient stock movement, logistics coordination and timely distribution across the retail network.
                </p>
            </div>
        </div>
    </div>

    <!-- Three GT Execution & Trade Marketing Pillars -->
    <div>
        <div class="max-w-2xl mb-8">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Market Execution &amp; Trade Marketing</span>
            <h2 class="font-display text-3xl font-semibold tracking-tight text-[#1d1d1f] mt-1">Channel Enablement &amp; Activation</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div id="engagement" class="reveal-card motion-card bg-[#161617] text-white rounded-[28px] p-8">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#2997ff]">01 / Partner Enablement</span>
                <h3 class="font-display text-xl font-semibold mt-2 mb-2">Retail Partner Engagement</h3>
                <p class="text-[14px] text-[#a1a1a6] leading-relaxed">
                    Partner communication, business coordination and channel engagement initiatives.
                </p>
            </div>
            <div id="execution" class="reveal-card motion-card bg-[#161617] text-white rounded-[28px] p-8">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#30d158]">02 / Field Operations</span>
                <h3 class="font-display text-xl font-semibold mt-2 mb-2">Sales &amp; Market Execution</h3>
                <p class="text-[14px] text-[#a1a1a6] leading-relaxed">
                    Market coverage, retail productivity, sales planning and field-force coordination.
                </p>
            </div>
            <div id="trade-marketing" class="reveal-card motion-card bg-[#161617] text-white rounded-[28px] p-8">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#bf5af2]">03 / Market Activation</span>
                <h3 class="font-display text-xl font-semibold mt-2 mb-2">Trade Marketing &amp; Market Development</h3>
                <p class="text-[14px] text-[#a1a1a6] leading-relaxed">
                    Retail visibility, product launches, promotional programmes and in-market activation.
                </p>
            </div>
        </div>
    </div>

    <!-- Partner Enquiry Callout -->
    <div class="reveal-card motion-card bg-[#fbfbfd] border border-[#d2d2d7]/70 rounded-[30px] p-8 sm:p-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="max-w-2xl">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Partner with GE Tradecom</span>
            <h2 class="font-display text-2xl font-semibold text-[#1d1d1f] mt-1.5 mb-2">Connect with our General Trade Distribution Desk</h2>
            <p class="text-[14px] text-[#6e6e73] leading-relaxed">
                Whether you are looking to join Assam&rsquo;s Apple General Trade network, request product allocation, or explore consumer offers availability, our Guwahati team reviews enquiries during business hours (Mon&ndash;Sat, 9 AM&ndash;6 PM).
            </p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <button type="button" onclick="openEnquiryModal('retail_trade', 'Retail Trade Enquiry')"
                    class="btn-tactile px-6 py-3 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[13px] font-medium transition cursor-pointer">
                Retail Trade Enquiry
            </button>
            <button type="button" onclick="openEnquiryModal('channel_partner', 'Become a Channel Partner')"
                    class="btn-tactile px-6 py-3 rounded-full bg-[#1d1d1f] hover:bg-black text-white text-[13px] font-medium transition cursor-pointer">
                Become a Channel Partner
            </button>
        </div>
    </div>

    <!-- Privacy Policy, Terms & Conditions & FAQs -->
    <div id="faqs" class="bg-[#f5f5f7] border border-black/[0.04] rounded-[32px] p-8 sm:p-11">
        <h2 class="font-display text-2xl sm:text-3xl font-semibold text-[#1d1d1f] mb-6">Governance, Privacy &amp; Terms</h2>
        <div class="divide-y divide-[#d2d2d7]">
            <details class="py-4 group" open>
                <summary class="flex justify-between items-center font-semibold text-[15px] text-[#1d1d1f] cursor-pointer list-none">
                    <span>Can I buy products directly on this website?</span>
                    <span class="text-[#6e6e73] text-lg group-open:rotate-45 transition-transform">+</span>
                </summary>
                <p class="text-[14px] text-[#6e6e73] mt-2 leading-relaxed">
                    No. <?= e(SITE_NAME) ?> is an Apple Authorised General Trade (GT) Distributor for Assam. This website serves as our corporate distribution portal for retail partner onboarding, portfolio discovery, and trade enquiries.
                </p>
            </details>

            <details id="privacy" class="py-4 group">
                <summary class="flex justify-between items-center font-semibold text-[15px] text-[#1d1d1f] cursor-pointer list-none">
                    <span>Privacy Policy &mdash; How is submitted information handled?</span>
                    <span class="text-[#6e6e73] text-lg group-open:rotate-45 transition-transform">+</span>
                </summary>
                <p class="text-[14px] text-[#6e6e73] mt-2 leading-relaxed">
                    Contact details submitted through Retail Trade Enquiry, Channel Partner onboarding, Career application, or update subscription forms are collected strictly with your consent and used solely by <?= e(SITE_NAME) ?> to respond to your request.
                </p>
            </details>

            <details id="terms" class="py-4 group">
                <summary class="flex justify-between items-center font-semibold text-[15px] text-[#1d1d1f] cursor-pointer list-none">
                    <span>Terms &amp; Conditions</span>
                    <span class="text-[#6e6e73] text-lg group-open:rotate-45 transition-transform">+</span>
                </summary>
                <p class="text-[14px] text-[#6e6e73] mt-2 leading-relaxed">
                    Channel partner onboarding, SKU allocation, and promotional activations are subject to <?= e(SITE_NAME) ?> verification, approved territory scope, and applicable Apple India General Trade guidelines.
                </p>
            </details>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../app/includes/footer.php'; ?>
