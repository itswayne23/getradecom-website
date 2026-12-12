<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$page_title = 'Channel Partners — Apple General Trade Network';
$page_description = 'Become an Apple General Trade channel partner with GE Tradecom Pvt. Ltd. in Assam — structured SKU planning, product allocation, retail network development and trade marketing support.';
require_once __DIR__ . '/../app/includes/header.php';

$flash = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);
?>

<?php if ($flash): ?>
<div class="bg-[#f5f5f7] border-b border-[#d2d2d7] text-[#1d1d1f] text-[13px] py-3 px-4 text-center font-medium">
    <span class="inline-block w-2 h-2 rounded-full bg-[#30d158] mr-2"></span><?= e($flash) ?>
</div>
<?php endif; ?>

<!-- Channel Partners Hero -->
<section class="hero-titanium-glow text-white py-20 border-b border-white/10">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
        <span class="inline-block text-[11px] font-semibold uppercase tracking-widest text-[#2997ff] mb-3">
            Apple General Trade (GT) Network &mdash; Assam
        </span>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-semibold tracking-tight max-w-3xl leading-[1.08]">
            Partner with GE Tradecom.
        </h1>
        <p class="text-[#a1a1a6] text-[16px] sm:text-[18px] mt-5 max-w-2xl leading-relaxed">
            Join Assam&rsquo;s Apple Authorised General Trade distribution network for structured SKU planning, reliable product allocation, market execution, and trade marketing support.
        </p>
    </div>
</section>

<section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-16">
        <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-7">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">01 / Distribution</span>
            <h2 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">GT Distribution &amp; Channel Management</h2>
            <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                Authorised Apple product distribution, planned inventory allocation and reliable supply across Assam&rsquo;s General Trade network.
            </p>
        </div>

        <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-7">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">02 / Inventory</span>
            <h2 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Product Availability &amp; Allocation</h2>
            <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                Structured SKU planning, inventory deployment and stock availability aligned with channel demand.
            </p>
        </div>

        <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-7">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">03 / Expansion</span>
            <h2 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Retail Network Development</h2>
            <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                Expanding Apple&rsquo;s GT presence through partner onboarding, market penetration and retail network expansion.
            </p>
        </div>

        <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-7">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">04 / Logistics</span>
            <h2 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Distribution &amp; Supply Chain</h2>
            <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                Efficient stock movement, logistics coordination and timely distribution across the retail network.
            </p>
        </div>
    </div>

    <!-- Channel Partner & Retail Trade Enquiry Form -->
    <div id="partner-form" class="bg-[#fbfbfd] border border-[#d2d2d7]/80 rounded-[32px] p-8 sm:p-12 shadow-sm max-w-4xl mx-auto">
        <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Authorised General Trade Onboarding</span>
        <h2 class="font-display text-3xl font-semibold tracking-tight text-[#1d1d1f] mt-1 mb-2">Become a Channel Partner</h2>
        <p class="text-[14px] text-[#6e6e73] mb-8">
            Submit your retail partner or distribution network details below. Our Assam General Trade team reviews enquiries during business hours (Mon&ndash;Sat, 9 AM&ndash;6 PM).
        </p>

        <form action="api/submit-enquiry.php" method="POST" class="space-y-5">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="enquiry">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Enquiry Type *</label>
                    <select name="enquiry_type" class="w-full px-4 py-3 rounded-xl border border-[#d2d2d7] text-sm bg-white focus:outline-none focus:border-[#0071e3]">
                        <option value="channel_partner">Become a Channel Partner</option>
                        <option value="retail_trade">Retail Trade Enquiry</option>
                        <option value="distribution_network">Distribution Network Enquiry</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Store / Partner Name *</label>
                    <input type="text" name="company_name" required placeholder="Your retail store or partner name"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-[#d2d2d7] text-sm focus:outline-none focus:border-[#0071e3]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Contact Full Name *</label>
                    <input type="text" name="full_name" required placeholder="Your full name"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-[#d2d2d7] text-sm focus:outline-none focus:border-[#0071e3]">
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Phone Number *</label>
                    <input type="tel" name="phone" required placeholder="+91 XXXXX XXXXX"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-[#d2d2d7] text-sm focus:outline-none focus:border-[#0071e3]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Email Address *</label>
                    <input type="email" name="email" required placeholder="partner@store.com"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-[#d2d2d7] text-sm focus:outline-none focus:border-[#0071e3]">
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">City / District in Assam *</label>
                    <input type="text" name="district" required placeholder="e.g. Guwahati, Dibrugarh"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-[#d2d2d7] text-sm focus:outline-none focus:border-[#0071e3]">
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Primary Portfolio Focus</label>
                    <select name="product_interest" class="w-full px-4 py-3 rounded-xl border border-[#d2d2d7] text-sm bg-white focus:outline-none focus:border-[#0071e3]">
                        <option value="Full Apple GT Portfolio">Full Apple GT Portfolio</option>
                        <option value="iPhone Lineup">iPhone Lineup</option>
                        <option value="Mac & iPad Lineup">Mac &amp; iPad Lineup</option>
                        <option value="Watch, AirPods & TV">Watch, AirPods &amp; TV &amp; Home</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Market Location &amp; Requirements</label>
                <textarea name="message" rows="4" placeholder="Share your store location, Assam territory, and General Trade requirements..."
                          class="w-full px-4 py-3 rounded-xl bg-white border border-[#d2d2d7] text-sm focus:outline-none focus:border-[#0071e3]"></textarea>
            </div>

            <label class="flex items-start gap-2.5 text-[12px] text-[#6e6e73]">
                <input type="checkbox" name="consent" required class="mt-0.5 accent-[#0071e3]">
                <span>I consent to <?= e(SITE_NAME) ?> contacting me regarding this General Trade channel partner enquiry.</span>
            </label>

            <button type="submit" class="btn-tactile px-8 py-3.5 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-sm font-medium transition cursor-pointer">
                Submit Partner Enquiry
            </button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/../app/includes/footer.php'; ?>
