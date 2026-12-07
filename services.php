<?php
require_once 'config/db.php';
$page_title = 'Distribution Services, Supply Chain & Support';
require_once 'includes/header.php';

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
        <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">What We Offer &middot; GE Tradecom Pvt Ltd</span>
        <h1 class="font-display text-4xl sm:text-5xl font-semibold tracking-tight text-[#1d1d1f] mt-1">Distribution &amp; Channel Services</h1>
        <p class="text-[#6e6e73] text-[15px] sm:text-[17px] mt-2 max-w-2xl">
            Official Apple product distribution, streamlined supply chain solutions, partner-led trade-in &amp; financing information, and channel support across Assam.
        </p>
    </div>
</section>

<section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-14 space-y-12">
    <!-- Core Distributor Offerings (Aligned with Company Profile PDF) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-8">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">01 / Distribution</span>
            <h2 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Product Distribution</h2>
            <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                Efficient handling and distribution of genuine Apple products across Assam, ensuring timely delivery and full compliance with manufacturer and regulatory standards.
            </p>
        </div>
        <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-8">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">02 / Logistics</span>
            <h2 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Supply Chain Solutions</h2>
            <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                Streamlined inventory and supply chain processes designed to improve stock availability, accelerate fulfilment, and reduce operational costs for channel partners.
            </p>
        </div>
        <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-8">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">03 / Channel Desk</span>
            <h2 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Customer &amp; Partner Support</h2>
            <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                Dedicated pre-sales assistance on Apple product selection, stock enquiries, and distribution coordination from our Guwahati office.
            </p>
        </div>
    </div>

    <!-- Trade-In & Financing -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div id="trade-in" class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[30px] p-8 sm:p-9">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Upgrade Journey</span>
            <h2 class="font-display text-2xl font-semibold text-[#1d1d1f] mt-1.5 mb-3">Trade-In &amp; Upgrade Guidance</h2>
            <p class="text-[14px] text-[#424245] leading-relaxed mb-4">
                Where supported by participating verified Assam retail partners, device exchange evaluations depend on physical in-store inspection, working condition, and eligible model lists. Valuation and exchange bonuses are determined solely at partner evaluation.
            </p>
            <ul class="text-[13px] text-[#6e6e73] space-y-2 mb-7 list-disc pl-5">
                <li>Back up your device data, transfer files, and sign out of Apple ID / Find My before evaluation.</li>
                <li>Final exchange eligibility and valuation are subject to inspection and participating partner terms.</li>
            </ul>
            <button onclick="openEnquiryModal('trade_in', 'Trade-In / Upgrade Enquiry')"
                    class="btn-tactile px-6 py-2.5 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[13px] font-medium transition cursor-pointer">
                Request Trade-In Guidance
            </button>
        </div>

        <div id="financing" class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[30px] p-8 sm:p-9">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Payment Options</span>
            <h2 class="font-display text-2xl font-semibold text-[#1d1d1f] mt-1.5 mb-3">Financing &amp; EMI Information</h2>
            <p class="text-[14px] text-[#424245] leading-relaxed mb-4">
                Financing or instalment plans&mdash;where available&mdash;are provided exclusively through currently approved bank, card, NBFC, or finance partners at participating outlets.
            </p>
            <ul class="text-[13px] text-[#6e6e73] space-y-2 mb-7 list-disc pl-5">
                <li>Eligible tenures, processing charges, down payments, and approval rules depend on the issuing partner and active programme terms.</li>
                <li>Confirm active financing availability directly with our Assam desk or participating partner before purchase.</li>
            </ul>
            <button onclick="openEnquiryModal('specialist', 'Financing & Payment Options Query')"
                    class="btn-tactile px-6 py-2.5 rounded-full bg-[#1d1d1f] hover:bg-black text-white text-[13px] font-medium transition cursor-pointer">
                Ask About Approved Options
            </button>
        </div>
    </div>

    <!-- Pickup / Delivery & Apple Hardware Care Clarification -->
    <div id="pickup-delivery" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="reveal-card motion-card bg-[#fbfbfd] border border-[#d2d2d7]/70 rounded-[28px] p-8">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Authorized B2B Purchasing</span>
            <h2 class="font-display text-xl font-semibold text-[#1d1d1f] mt-1.5 mb-2">Looking for Distributor Stock &amp; Allocation?</h2>
            <p class="text-[14px] text-[#6e6e73] leading-relaxed mb-5">
                Connect with GE Tradecom Pvt Ltd to access distributor pricing, confirm Assam warehouse stock availability, and coordinate bulk B2B or retail channel orders with timely fulfilment.
            </p>
            <a href="business.php#b2b-form" class="text-[13px] font-medium text-[#0071e3] hover:underline apple-link-arrow">
                <span>Submit B2B / Partner Stock Enquiry</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div id="apple-care" class="reveal-card motion-card bg-[#161617] text-white rounded-[28px] p-8">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#2997ff]">Important Notice</span>
            <h2 class="font-display text-xl font-semibold mt-1.5 mb-2">Hardware Repair, Care &amp; Warranty</h2>
            <p class="text-[14px] text-[#a1a1a6] leading-relaxed mb-5">
                As an Apple Authorised Distributor, <strong class="text-white">GE Tradecom Pvt Ltd does not operate a repair centre or provide direct hardware servicing/care</strong> for products sold. All Apple hardware repairs, battery replacements, and official warranty/AppleCare+ claims are handled directly by <strong class="text-white">Apple Support</strong> and <strong class="text-white">Apple Authorised Service Providers (AASPs)</strong>.
            </p>
            <a href="https://support.apple.com/en-in" target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 text-[13px] font-medium text-[#2997ff] hover:underline">
                <span>Visit Official Apple Support India</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

    <!-- FAQs & Privacy -->
    <div id="faqs" class="bg-[#f5f5f7] border border-black/[0.04] rounded-[32px] p-8 sm:p-11">
        <h2 class="font-display text-2xl sm:text-3xl font-semibold text-[#1d1d1f] mb-6">Frequently Asked Questions</h2>
        <div class="divide-y divide-[#d2d2d7]">
            <details class="py-4 group" open>
                <summary class="flex justify-between items-center font-semibold text-[15px] text-[#1d1d1f] cursor-pointer list-none">
                    <span>Can I buy directly on this website?</span>
                    <span class="text-[#6e6e73] text-lg group-open:rotate-45 transition-transform">+</span>
                </summary>
                <p class="text-[14px] text-[#6e6e73] mt-2 leading-relaxed">
                    This portal is GE Tradecom Pvt Ltd's corporate portfolio and Assam gateway for product discovery, distribution enquiries, and business fleet consultations.
                </p>
            </details>

            <details class="py-4 group">
                <summary class="flex justify-between items-center font-semibold text-[15px] text-[#1d1d1f] cursor-pointer list-none">
                    <span>Does GE Tradecom provide hardware repair or AppleCare servicing?</span>
                    <span class="text-[#6e6e73] text-lg group-open:rotate-45 transition-transform">+</span>
                </summary>
                <p class="text-[14px] text-[#6e6e73] mt-2 leading-relaxed">
                    No. GE Tradecom Pvt Ltd is an Apple Authorised Distributor focused on product distribution and supply chain solutions. For hardware repairs, diagnostics, battery service, or warranty claims, please visit an official <a href="https://locate.apple.com/in/en/" target="_blank" rel="noopener" class="text-[#0071e3] hover:underline">Apple Authorised Service Provider</a> or contact <a href="https://support.apple.com/en-in" target="_blank" rel="noopener" class="text-[#0071e3] hover:underline">Apple Support India</a>.
                </p>
            </details>

            <details class="py-4 group">
                <summary class="flex justify-between items-center font-semibold text-[15px] text-[#1d1d1f] cursor-pointer list-none">
                    <span>How can I connect with GE Tradecom in Assam?</span>
                    <span class="text-[#6e6e73] text-lg group-open:rotate-45 transition-transform">+</span>
                </summary>
                <p class="text-[14px] text-[#6e6e73] mt-2 leading-relaxed">
                    Visit our <a href="contact.php" class="text-[#0071e3] hover:underline">Contact Us</a> page, email <a href="mailto:<?= e(OFFICIAL_EMAIL) ?>" class="text-[#0071e3] hover:underline"><?= e(OFFICIAL_EMAIL) ?></a>, or call <strong class="text-[#1d1d1f]"><?= e(OFFICIAL_PHONE) ?></strong> (<?= e(OFFICIAL_HOURS) ?>).
                </p>
            </details>

            <details id="privacy" class="py-4 group">
                <summary class="flex justify-between items-center font-semibold text-[15px] text-[#1d1d1f] cursor-pointer list-none">
                    <span>How is my enquiry, stock alert, or subscription information handled?</span>
                    <span class="text-[#6e6e73] text-lg group-open:rotate-45 transition-transform">+</span>
                </summary>
                <p class="text-[14px] text-[#6e6e73] mt-2 leading-relaxed">
                    Details submitted through enquiry, stock notification, consultation, or newsletter forms are protected and used solely to respond to your request or deliver opted-in updates, with clear consent and unsubscribe controls.
                </p>
            </details>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
