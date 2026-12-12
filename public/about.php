<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$page_title = 'About Us';
$page_description = 'Learn about GE Tradecom Pvt. Ltd., an Apple Authorised General Trade (GT) Distributor based in Guwahati, Assam — our mission, values, leadership and channel approach.';
require_once __DIR__ . '/../app/includes/header.php';


?>

<!-- Minimal About Hero -->
<section class="hero-titanium-glow text-white overflow-hidden border-b border-white/10">
    <div class="max-w-[960px] mx-auto px-4 sm:px-6 pt-16 sm:pt-20 pb-14 sm:pb-16 text-center">
        <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#2997ff]">Company Profile</span>
        <h1 class="font-display text-4xl sm:text-6xl font-semibold tracking-tight leading-[1.06] mt-3 mb-4">
            GE Tradecom <span class="ai-gradient-text">Pvt. Ltd.</span>
        </h1>
        <p class="text-[16px] sm:text-[19px] text-[#a1a1a6] max-w-xl mx-auto leading-relaxed">
            Apple Authorised General Trade (GT) Distributor for Assam &mdash; based in Guwahati.
        </p>
    </div>
</section>

<!-- Who We Are, Our Mission & Our Vision -->
<section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-16 space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 reveal-card apple-card bg-[#f5f5f7] border border-black/[0.04] rounded-[30px] p-8 sm:p-11 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Who We Are</span>
                <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight text-[#1d1d1f] mt-2 mb-4">
                    Excellence and reliability in Apple product distribution.
                </h2>
                <p class="text-[15px] text-[#424245] leading-relaxed mb-4">
                    Welcome to GE Tradecom Pvt. Ltd., an Apple Authorised General Trade (GT) Distributor serving Assam. We specialise in providing a comprehensive range of Apple products across the General Trade retail network, ensuring channel partners receive the latest technology with reliable availability.
                </p>
                <p class="text-[15px] text-[#6e6e73] leading-relaxed">
                    Our team is dedicated to Distribution Excellence, Retail Network development, Inventory Management, Market Execution, and Trade Marketing &mdash; bridging market gaps and facilitating smooth, successful transactions.
                </p>
            </div>
            <div class="pt-8 mt-8 border-t border-black/[0.06] flex flex-wrap gap-3">
                <a href="products.php" class="btn-tactile px-6 py-2.5 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[13px] font-medium transition">
                    Explore Product Portfolio
                </a>
                <a href="careers.php" class="btn-tactile px-6 py-2.5 rounded-full bg-white hover:bg-[#e8e8ed] text-[#1d1d1f] border border-[#d2d2d7] text-[13px] font-medium transition">
                    Careers at GE Tradecom
                </a>
                <a href="contact.php" class="btn-tactile px-6 py-2.5 rounded-full bg-white hover:bg-[#e8e8ed] text-[#1d1d1f] border border-[#d2d2d7] text-[13px] font-medium transition">
                    Contact Us
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 reveal-card apple-card bg-[#161617] text-white rounded-[30px] p-8 sm:p-11 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -right-14 -bottom-14 w-56 h-56 rounded-full bg-[#2997ff]/20 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 space-y-6">
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-[#2997ff]">Our Mission</span>
                    <h3 class="font-display text-2xl font-semibold tracking-tight mt-1.5 mb-2">
                        Empowering Assam&rsquo;s General Trade network.
                    </h3>
                    <p class="text-[14px] text-[#a1a1a6] leading-relaxed">
                        At GE Tradecom Pvt. Ltd., our mission is to empower Assam&rsquo;s retail partners by delivering Apple products with structured inventory planning, reliable availability, and disciplined channel execution.
                    </p>
                </div>
                <div class="pt-5 border-t border-white/10">
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-[#30d158]">Our Vision</span>
                    <h3 class="font-display text-2xl font-semibold tracking-tight mt-1.5 mb-2">
                        Foremost choice for Apple distribution.
                    </h3>
                    <p class="text-[14px] text-[#a1a1a6] leading-relaxed">
                        Our vision is to set the benchmark for Apple General Trade distribution in Assam &mdash; leading with operational excellence, partner engagement, and a steadfast commitment to quality and integrity.
                    </p>
                </div>
            </div>
            <div class="relative z-10 pt-8">
                <button onclick="openEnquiryModal('channel_partner', 'Become a Channel Partner')"
                        class="btn-tactile w-full py-3 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[13px] font-medium transition cursor-pointer">
                    Partner with GE Tradecom
                </button>
            </div>
        </div>
    </div>

    <?php if (false): // Hidden temporarily — change false to true to restore Organisation Hierarchy ?>
    <!-- Interactive Animated Organisation Hierarchy -->
    <div id="org-hierarchy" class="pt-10 pb-4">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div class="max-w-2xl">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Organisation Structure</span>
                <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight text-[#1d1d1f] mt-1">
                    Leadership &amp; Channel Hierarchy
                </h2>
                <p class="text-[14px] text-[#6e6e73] mt-2">
                    Explore how our Board of Directors guides Assam&rsquo;s General Trade divisions and field teams. Select any director or division to inspect reporting lines and team roles.
                </p>
            </div>
            <span class="inline-flex items-center gap-2 self-start sm:self-auto px-3.5 py-1.5 rounded-full bg-[#f5f5f7] border border-black/[0.06] text-[11px] font-medium text-[#6e6e73]">
                <span class="w-2 h-2 rounded-full bg-[#0071e3] animate-pulse"></span> Interactive Org Tree
            </span>
        </div>

        <div class="bg-[#fbfbfd] border border-black/[0.06] rounded-[32px] p-5 sm:p-8 lg:p-10 shadow-sm overflow-hidden">
            <!-- Tier 1: Corporate Root -->
            <div class="flex flex-col items-center">
                <button type="button" onclick="selectOrgNode('corporate')" data-org-id="corporate"
                        class="org-node is-active group relative bg-[#161617] text-white rounded-[22px] px-6 py-4 border border-white/15 shadow-lg text-center max-w-sm w-full sm:w-auto cursor-pointer">
                    <div class="flex items-center justify-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#0071e3] to-[#2997ff] flex items-center justify-center text-white font-display font-semibold text-sm shadow-inner shrink-0">
                            GE
                        </div>
                        <div class="text-left">
                            <div class="text-[10px] font-semibold uppercase tracking-widest text-[#2997ff]">Tier 01 &middot; Corporate Governance</div>
                            <div class="font-display text-[16px] font-semibold leading-tight"><?= e(SITE_NAME) ?></div>
                            <div class="text-[11px] text-[#a1a1a6]">Apple Authorised GT Distributor &middot; Assam</div>
                        </div>
                    </div>
                </button>

                <!-- Desktop SVG Connector: Tier 1 -> Tier 2 -->
                <div class="hidden lg:block w-full max-w-[760px] h-12 pointer-events-none" aria-hidden="true">
                    <svg class="w-full h-full" viewBox="0 0 760 48" fill="none" preserveAspectRatio="none">
                        <path class="org-connector-path" d="M380 0 V22 H126 V48" stroke="#0071e3" stroke-opacity="0.35" stroke-width="2" stroke-linecap="round"/>
                        <path class="org-connector-path" d="M380 0 V48" stroke="#0071e3" stroke-opacity="0.55" stroke-width="2" stroke-linecap="round"/>
                        <path class="org-connector-path" d="M380 0 V22 H634 V48" stroke="#0071e3" stroke-opacity="0.35" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="lg:hidden w-0.5 h-6 bg-gradient-to-b from-[#0071e3] to-[#0071e3]/20 my-1" aria-hidden="true"></div>
            </div>

            <!-- Tier 2: Board of Directors -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 max-w-[860px] mx-auto">
                <?php
                $directors = [
                    ['id' => 'dir-gaurav', 'name' => 'Gaurav Jain', 'initials' => 'GJ', 'role' => 'Director', 'focus' => 'Strategic Growth & Apple Channel Governance'],
                    ['id' => 'dir-kc', 'name' => 'K.C. Jindal', 'initials' => 'KJ', 'role' => 'Director', 'focus' => 'Operations, Compliance & Commercial Oversight'],
                    ['id' => 'dir-sanjive', 'name' => 'Sanjive Narain', 'initials' => 'SN', 'role' => 'Director', 'focus' => 'Regional Partnerships & Assam Market Expansion'],
                ];
                foreach ($directors as $d):
                ?>
                <button type="button" onclick="selectOrgNode('<?= e($d['id']) ?>')" data-org-id="<?= e($d['id']) ?>"
                        class="org-node reveal-card bg-white border border-black/[0.07] rounded-[22px] p-4 sm:p-5 text-left shadow-xs cursor-pointer flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-[#1d1d1f] text-white font-display font-semibold text-sm flex items-center justify-center shrink-0">
                        <?= e($d['initials']) ?>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-[#0071e3] block">Board of Directors</span>
                        <div class="font-display text-[16px] font-semibold text-[#1d1d1f] truncate"><?= e($d['name']) ?></div>
                        <div class="text-[12px] text-[#6e6e73] truncate"><?= e($d['role']) ?></div>
                    </div>
                </button>
                <?php endforeach; ?>
            </div>

            <!-- Desktop SVG Connector: Tier 2 -> Tier 3 -->
            <div class="hidden lg:block w-full max-w-[1040px] mx-auto h-14 pointer-events-none" aria-hidden="true">
                <svg class="w-full h-full" viewBox="0 0 1040 56" fill="none" preserveAspectRatio="none">
                    <path class="org-connector-path" d="M520 0 V24 H104 V56" stroke="#0071e3" stroke-opacity="0.3" stroke-width="2" stroke-linecap="round"/>
                    <path class="org-connector-path" d="M520 0 V24 H312 V56" stroke="#0071e3" stroke-opacity="0.35" stroke-width="2" stroke-linecap="round"/>
                    <path class="org-connector-path" d="M520 0 V56" stroke="#0071e3" stroke-opacity="0.5" stroke-width="2" stroke-linecap="round"/>
                    <path class="org-connector-path" d="M520 0 V24 H728 V56" stroke="#0071e3" stroke-opacity="0.35" stroke-width="2" stroke-linecap="round"/>
                    <path class="org-connector-path" d="M520 0 V24 H936 V56" stroke="#0071e3" stroke-opacity="0.3" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="lg:hidden flex justify-center my-2" aria-hidden="true">
                <div class="w-0.5 h-6 bg-gradient-to-b from-[#0071e3]/40 to-[#0071e3]/15"></div>
            </div>

            <!-- Tier 3: Functional Divisions & Placeholder Department Leads -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
                <?php
                $divisions = [
                    ['id' => 'div-supply', 'tag' => '01 / Supply Chain', 'title' => 'GT Distribution & Supply Chain', 'lead' => 'Division Head (Placeholder)', 'initials' => 'SC'],
                    ['id' => 'div-sales', 'tag' => '02 / Execution', 'title' => 'Sales & Market Execution', 'lead' => 'Regional Sales Lead (Placeholder)', 'initials' => 'SM'],
                    ['id' => 'div-retail', 'tag' => '03 / Network', 'title' => 'Retail Network & Partners', 'lead' => 'Channel Partner Lead (Placeholder)', 'initials' => 'RN'],
                    ['id' => 'div-marketing', 'tag' => '04 / Activation', 'title' => 'Trade Marketing & Launches', 'lead' => 'Trade Marketing Lead (Placeholder)', 'initials' => 'TM'],
                    ['id' => 'div-ops', 'tag' => '05 / Support', 'title' => 'IT, Finance & Admin', 'lead' => 'Operations Lead (Placeholder)', 'initials' => 'FA'],
                ];
                foreach ($divisions as $div):
                ?>
                <button type="button" onclick="selectOrgNode('<?= e($div['id']) ?>')" data-org-id="<?= e($div['id']) ?>"
                        class="org-node reveal-card bg-white border border-black/[0.07] rounded-[22px] p-4 text-left shadow-xs cursor-pointer flex flex-col justify-between h-full">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2.5">
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-[#0071e3]"><?= e($div['tag']) ?></span>
                            <span class="w-7 h-7 rounded-full bg-[#f5f5f7] border border-black/[0.06] text-[10px] font-semibold text-[#1d1d1f] flex items-center justify-center shrink-0">
                                <?= e($div['initials']) ?>
                            </span>
                        </div>
                        <div class="font-display text-[15px] font-semibold text-[#1d1d1f] leading-snug mb-1.5"><?= e($div['title']) ?></div>
                    </div>
                    <div class="pt-2.5 mt-2 border-t border-black/[0.05] text-[11px] text-[#6e6e73] flex items-center justify-between gap-1">
                        <span class="truncate"><?= e($div['lead']) ?></span>
                        <span class="text-[#0071e3] font-semibold shrink-0">&rarr;</span>
                    </div>
                </button>
                <?php endforeach; ?>
            </div>

            <!-- Interactive Division & Team Roster Inspector -->
            <div id="org-inspector" class="mt-7 bg-white border border-black/[0.08] rounded-[26px] p-6 sm:p-8 shadow-sm">
                <!-- Populated dynamically by selectOrgNode() -->
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- What We Offer -->
    <div class="pt-8">
        <div class="max-w-2xl mb-8">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">What We Offer</span>
            <h2 class="font-display text-3xl font-semibold tracking-tight text-[#1d1d1f] mt-1">
                Comprehensive Apple products and distribution services.
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[26px] p-7">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">01 / Distribution</div>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mb-2">Product Distribution</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                    Efficient handling and distribution of Apple products, ensuring timely delivery and full compliance with all regulations.
                </p>
            </div>
            <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[26px] p-7">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">02 / Logistics</div>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mb-2">Supply Chain Solutions</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                    Streamlined processes to enhance supply chain efficiency, maintain stock reliability, and reduce operational costs.
                </p>
            </div>
            <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[26px] p-7">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">03 / Channel Enablement</div>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mb-2">Trade Marketing &amp; Partner Engagement</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                    Partner communication, launch readiness, retail visibility, and in-market activation across Assam&rsquo;s General Trade network.
                </p>
            </div>
        </div>
    </div>
    <!-- Execution Role (What We Own) -->
    <div class="pt-4">
        <div class="max-w-2xl mb-8">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Execution Role</span>
            <h2 class="font-display text-3xl font-semibold tracking-tight text-[#1d1d1f] mt-1">
                What we own across the Apple channel.
            </h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="reveal-card motion-card bg-white border border-black/[0.05] rounded-[24px] p-6">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">01</div>
                <h3 class="font-display text-lg font-semibold text-[#1d1d1f] mb-1.5">Inventory Planning &amp; Control</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">Structured SKU forecasting and stock hygiene for reliable product availability and timely fulfilment.</p>
            </div>
            <div class="reveal-card motion-card bg-white border border-black/[0.05] rounded-[24px] p-6">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">02</div>
                <h3 class="font-display text-lg font-semibold text-[#1d1d1f] mb-1.5">Brand &amp; Channel Alignment</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">Strict alignment with official Apple-defined channel, merchandising, and regulatory compliance guidelines.</p>
            </div>
            <div class="reveal-card motion-card bg-white border border-black/[0.05] rounded-[24px] p-6">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">03</div>
                <h3 class="font-display text-lg font-semibold text-[#1d1d1f] mb-1.5">Consistent Channel Execution</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">Disciplined distribution standards and partner alignment recognised with the Jigar 2026 &ldquo;$ Attach Champion&rdquo; award.</p>
            </div>
            <div class="reveal-card motion-card bg-white border border-black/[0.05] rounded-[24px] p-6">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">04</div>
                <h3 class="font-display text-lg font-semibold text-[#1d1d1f] mb-1.5">Retail Network &amp; Trade Marketing</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">Dedicated retail partner support, launch enablement, and trade marketing across Assam&rsquo;s GT network.</p>
            </div>
        </div>
    </div>
</section>

<!-- Core Values, Why GE Tradecom & Leadership Commitment -->
<section id="values" class="max-w-[1200px] mx-auto px-4 sm:px-6 py-16 space-y-12">
    <div>
        <div class="max-w-2xl mb-10">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Core Values</span>
            <h2 class="font-display text-3xl font-semibold tracking-tight text-[#1d1d1f] mt-1">How GE Tradecom operates.</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[26px] p-7">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">01 / Quality</div>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mb-2">Excellence</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                    Striving for excellence in everything we do, from product quality and compliance to customer service.
                </p>
            </div>
            <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[26px] p-7">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">02 / Clients First</div>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mb-2">Customer Satisfaction</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                    Putting our customers first and working diligently to meet their needs and exceed expectations.
                </p>
            </div>
            <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[26px] p-7">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">03 / Forward Thinking</div>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mb-2">Innovation</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                    Continuously seeking innovative solutions to stay ahead in the dynamic tech distribution industry.
                </p>
            </div>
        </div>
    </div>

    <!-- Why GE Tradecom + Leadership Commitment -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 reveal-card apple-card bg-[#f5f5f7] border border-black/[0.04] rounded-[30px] p-8 sm:p-10">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Why GE Tradecom?</span>
            <h3 class="font-display text-2xl sm:text-3xl font-semibold text-[#1d1d1f] mt-1 mb-6">Built for scale, reach, and trust.</h3>
            <div class="space-y-4">
                <div class="bg-white rounded-2xl p-5 border border-black/[0.04]">
                    <h4 class="font-semibold text-[15px] text-[#1d1d1f] mb-1">Expertise</h4>
                    <p class="text-[13px] text-[#6e6e73] leading-relaxed">Our extensive experience in Apple product distribution equips us with the knowledge and skills to manage all aspects efficiently.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-black/[0.04]">
                    <h4 class="font-semibold text-[15px] text-[#1d1d1f] mb-1">Assam Retail Network</h4>
                    <p class="text-[13px] text-[#6e6e73] leading-relaxed">With an extensive network of authorised retail partners across Assam&rsquo;s key cities and towns, we deliver reliable General Trade reach and channel coverage.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-black/[0.04]">
                    <h4 class="font-semibold text-[15px] text-[#1d1d1f] mb-1">Customer-Centric Focus</h4>
                    <p class="text-[13px] text-[#6e6e73] leading-relaxed">We are dedicated to understanding and fulfilling the unique needs of each of our clients.</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 reveal-card apple-card bg-[#161617] text-white rounded-[30px] p-8 sm:p-10 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-widest text-[#2997ff]">Our Commitment</span>
                <h3 class="font-display text-2xl font-semibold mt-1.5 mb-3">Leadership &amp; Governance</h3>
                <p class="text-[14px] text-[#a1a1a6] leading-relaxed mb-6">
                    We are committed to setting new benchmarks in the tech distribution industry through dedication to quality, integrity, and customer satisfaction &mdash; building long-lasting relationships by delivering the best possible Apple products and solutions.
                </p>
                <div class="pt-5 border-t border-white/10">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-[#86868b] mb-3">Board of Directors</div>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach (['Gaurav Jain', 'K.C. Jindal', 'Sanjive Narain'] as $director): ?>
                        <span class="px-3.5 py-1.5 rounded-full bg-white/[0.08] border border-white/10 text-[13px] font-medium text-white">
                            <?= e($director) ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="pt-6 mt-6 border-t border-white/10 text-[13px] text-[#a1a1a6]">
                Whether you need efficient supply chain management or reliable Apple product distribution, we are here to assist you.
            </div>
        </div>
    </div>
</section>

<!-- Jigar 2026 gallery lives on its own page, separate from the Company Profile -->
<section class="max-w-[1200px] mx-auto px-4 sm:px-6 pb-16">
    <div class="reveal-card apple-card bg-[#161617] text-white rounded-[30px] p-8 sm:p-11 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
        <div class="absolute -right-12 -bottom-12 w-56 h-56 rounded-full bg-[#2997ff]/20 blur-3xl pointer-events-none"></div>
        <div class="relative z-10 max-w-xl">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#2997ff]">Jigar 2026 &middot; Apple Partners Connect</span>
            <h2 class="font-display text-2xl sm:text-3xl font-semibold tracking-tight mt-1 mb-2">Partner moments &amp; recognition.</h2>
            <p class="text-[14px] text-[#a1a1a6] leading-relaxed">
                Explore the full Jigar 2026 gallery and GE Tradecom&rsquo;s channel recognition on our dedicated moments page.
            </p>
        </div>
        <a href="achievements.php#moments" class="relative z-10 shrink-0 btn-tactile px-6 py-3 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[13px] font-medium transition">
            View Moments &amp; Recognition
        </a>
    </div>
</section>
<script>
// Interactive Organisation Hierarchy Inspector & Scroll Connector Animation
const ORG_NODES = {
    'corporate': {
        badge: 'Tier 01 · Corporate Governance',
        title: 'GE Tradecom Pvt. Ltd. — Assam',
        summary: 'Apple Authorised General Trade (GT) Distributor operating across Assam with structured inventory planning, retail network development, market execution, and trade marketing.',
        ctaLabel: 'Explore GT Capabilities',
        ctaHref: 'services.php',
        members: [
            { initials: 'GJ', name: 'Gaurav Jain', role: 'Board of Directors', note: 'Strategic Growth & Channel Governance' },
            { initials: 'KJ', name: 'K.C. Jindal', role: 'Board of Directors', note: 'Operations & Commercial Oversight' },
            { initials: 'SN', name: 'Sanjive Narain', role: 'Board of Directors', note: 'Regional Partnerships & Expansion' }
        ]
    },
    'dir-gaurav': {
        badge: 'Board of Directors',
        title: 'Gaurav Jain — Director',
        summary: 'Provides executive leadership for Apple General Trade distribution governance, channel partner alignment, and long-term strategic growth across Assam.',
        ctaLabel: 'Partner with Us',
        ctaHref: 'business.php',
        members: [
            { initials: 'SC', name: 'Division Head (Placeholder)', role: 'GT Distribution & Supply Chain', note: 'Photo & profile pending' },
            { initials: 'SM', name: 'Regional Sales Lead (Placeholder)', role: 'Sales & Market Execution', note: 'Photo & profile pending' }
        ]
    },
    'dir-kc': {
        badge: 'Board of Directors',
        title: 'K.C. Jindal — Director',
        summary: 'Oversees commercial governance, inventory discipline, regulatory compliance, and financial & operational readiness across the distribution network.',
        ctaLabel: 'About GE Tradecom',
        ctaHref: 'about.php#values',
        members: [
            { initials: 'FA', name: 'Operations Lead (Placeholder)', role: 'IT, Finance & Administration', note: 'Photo & profile pending' },
            { initials: 'SC', name: 'Supply Chain Coordinator (Placeholder)', role: 'Inventory & Fulfilment', note: 'Photo & profile pending' }
        ]
    },
    'dir-sanjive': {
        badge: 'Board of Directors',
        title: 'Sanjive Narain — Director',
        summary: 'Guides regional market expansion, retail partner engagement, and flagship trade marketing initiatives across Assam’s key cities and towns.',
        ctaLabel: 'View Achievements',
        ctaHref: 'achievements.php',
        members: [
            { initials: 'RN', name: 'Channel Partner Lead (Placeholder)', role: 'Retail Network & Partners', note: 'Photo & profile pending' },
            { initials: 'TM', name: 'Trade Marketing Lead (Placeholder)', role: 'Trade Marketing & Launches', note: 'Photo & profile pending' }
        ]
    },
    'div-supply': {
        badge: '01 / Supply Chain Division',
        title: 'GT Distribution & Supply Chain',
        summary: 'Manages structured SKU planning, inventory deployment, warehouse coordination, and timely fulfilment across Assam’s General Trade retail network.',
        ctaLabel: 'View Supply Chain',
        ctaHref: 'services.php',
        members: [
            { initials: 'DH', name: 'Division Head (Placeholder)', role: 'Head of Supply Chain', note: 'Photo & info slot ready' },
            { initials: 'IP', name: 'Inventory Planner (Placeholder)', role: 'SKU Allocation & Forecasting', note: 'Photo & info slot ready' },
            { initials: 'LC', name: 'Logistics Coordinator (Placeholder)', role: 'Guwahati Hub Fulfilment', note: 'Photo & info slot ready' }
        ]
    },
    'div-sales': {
        badge: '02 / Field Operations Division',
        title: 'Sales & Market Execution',
        summary: 'Drives market coverage, retail productivity, territory sales planning, and field-force coordination across Assam.',
        ctaLabel: 'Explore Market Execution',
        ctaHref: 'services.php#execution',
        members: [
            { initials: 'RS', name: 'Regional Sales Lead (Placeholder)', role: 'Assam GT Sales Lead', note: 'Photo & info slot ready' },
            { initials: 'TM', name: 'Territory Manager (Placeholder)', role: 'Lower & Central Assam', note: 'Photo & info slot ready' },
            { initials: 'TM', name: 'Territory Manager (Placeholder)', role: 'Upper Assam & Barak Valley', note: 'Photo & info slot ready' }
        ]
    },
    'div-retail': {
        badge: '03 / Partner Network Division',
        title: 'Retail Network & Partner Engagement',
        summary: 'Leads authorised retail partner onboarding, partner communication, business coordination, and channel engagement programmes.',
        ctaLabel: 'Become a Channel Partner',
        ctaHref: 'business.php',
        members: [
            { initials: 'CP', name: 'Channel Partner Lead (Placeholder)', role: 'Partner Network Head', note: 'Photo & info slot ready' },
            { initials: 'PE', name: 'Partner Executive (Placeholder)', role: 'Onboarding & Coordination', note: 'Photo & info slot ready' },
            { initials: 'PE', name: 'Partner Executive (Placeholder)', role: 'Retail Enablement', note: 'Photo & info slot ready' }
        ]
    },
    'div-marketing': {
        badge: '04 / Market Activation Division',
        title: 'Trade Marketing & Launches',
        summary: 'Executes in-store retail visibility, new Apple product launches, promotional programmes, and partner summits such as Jigar 2026.',
        ctaLabel: 'View Trade Marketing',
        ctaHref: 'services.php#trade-marketing',
        members: [
            { initials: 'TM', name: 'Trade Marketing Lead (Placeholder)', role: 'Market Activation Head', note: 'Photo & info slot ready' },
            { initials: 'VM', name: 'Visual Merchandising (Placeholder)', role: 'Retail Display & Launches', note: 'Photo & info slot ready' },
            { initials: 'EC', name: 'Events Coordinator (Placeholder)', role: 'Partner Summits & Activations', note: 'Photo & info slot ready' }
        ]
    },
    'div-ops': {
        badge: '05 / Corporate Support Division',
        title: 'IT, Finance & Administration',
        summary: 'Supports internal business systems, commercial billing, regulatory governance, and human resources across GE Tradecom Pvt. Ltd.',
        ctaLabel: 'Careers at GE Tradecom',
        ctaHref: 'careers.php',
        members: [
            { initials: 'OL', name: 'Operations Lead (Placeholder)', role: 'Finance & Compliance', note: 'Photo & info slot ready' },
            { initials: 'IT', name: 'IT Systems Lead (Placeholder)', role: 'ERP & Channel Systems', note: 'Photo & info slot ready' },
            { initials: 'HR', name: 'HR & Admin Coordinator (Placeholder)', role: 'People & Administration', note: 'Photo & info slot ready' }
        ]
    }
};

function selectOrgNode(nodeId) {
    const data = ORG_NODES[nodeId];
    const panel = document.getElementById('org-inspector');
    if (!data || !panel) return;

    document.querySelectorAll('[data-org-id]').forEach((el) => {
        el.classList.toggle('is-active', el.getAttribute('data-org-id') === nodeId);
    });

    panel.classList.remove('org-panel-enter');
    void panel.offsetWidth;
    panel.classList.add('org-panel-enter');

    const membersHtml = data.members.map((m) => `
        <div class="flex items-center gap-3.5 bg-[#f5f5f7] border border-black/[0.05] rounded-2xl p-3.5">
            <div class="w-11 h-11 rounded-full bg-white border border-black/[0.08] flex items-center justify-center font-display font-semibold text-xs text-[#1d1d1f] shrink-0 shadow-2xs">
                ${m.initials}
            </div>
            <div class="min-w-0">
                <div class="font-semibold text-[13px] text-[#1d1d1f] truncate">${m.name}</div>
                <div class="text-[11px] font-medium text-[#0071e3] truncate">${m.role}</div>
                <div class="text-[11px] text-[#6e6e73] truncate">${m.note}</div>
            </div>
        </div>
    `).join('');

    panel.innerHTML = `
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 mb-5 border-b border-black/[0.06]">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">${data.badge}</span>
                <h3 class="font-display text-2xl font-semibold text-[#1d1d1f] mt-1">${data.title}</h3>
                <p class="text-[13px] text-[#6e6e73] mt-1.5 max-w-2xl leading-relaxed">${data.summary}</p>
            </div>
            <a href="${data.ctaHref}" class="btn-tactile shrink-0 self-start md:self-center px-5 py-2.5 rounded-full bg-[#1d1d1f] hover:bg-black text-white text-[12px] font-medium transition">
                ${data.ctaLabel} &rarr;
            </a>
        </div>
        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#86868b] mb-3">Team &amp; Reporting Roster</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            ${membersHtml}
        </div>
    `;
}

(function() {
    selectOrgNode('corporate');
    const orgSection = document.getElementById('org-hierarchy');
    if (!orgSection) return;
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    orgSection.classList.add('org-hierarchy-visible');
                    io.disconnect();
                }
            });
        }, { threshold: 0.15 });
        io.observe(orgSection);
    } else {
        orgSection.classList.add('org-hierarchy-visible');
    }
})();
</script>

<?php require_once __DIR__ . '/../app/includes/footer.php'; ?>
