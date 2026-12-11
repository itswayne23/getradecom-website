<?php
require_once 'config/db.php';
$page_title = 'About Us — GE Tradecom Pvt. Ltd.';
require_once 'includes/header.php';

// Moments, Meetings & Milestones Gallery
// Drop real meeting photos into assets/images/about/ and set 'image' => 'assets/images/about/your-photo.jpg'
$moments = [
    [
        'title'    => 'Traditional Assamese Gamosa Welcome',
        'category' => 'Welcome & Inauguration',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Welcoming guests and Apple channel partners with the traditional Assamese Gamosa upon arrival at Jigar 2026.',
        'image'    => 'assets/images/about/jigar-16-gamosa-welcome.jpg',
        'pos'      => 'object-top',
        'accent'   => 'from-[#0a192f] via-[#112240] to-[#1d4ed8]',
    ],
    [
        'title'    => 'Ceremonial Lamp Lighting Inauguration',
        'category' => 'Welcome & Inauguration',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Inaugurating Jigar — Apple Partners Connect 2026 with the traditional lighting of the ceremonial lamp on stage.',
        'image'    => 'assets/images/about/jigar-17-lamp-lighting.jpg',
        'pos'      => 'object-top',
        'accent'   => 'from-[#161617] via-[#2c1654] to-[#6d28d9]',
    ],
    [
        'title'    => 'Jigar 2026 Keynote Address',
        'category' => 'Keynotes & Leadership',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Opening keynote at Jigar — Apple Partners Connect 2026, setting the vision for Assam’s Apple partner ecosystem.',
        'image'    => 'assets/images/about/jigar-01-keynote-address.jpg',
        'pos'      => 'object-top',
        'accent'   => 'from-[#0a192f] via-[#112240] to-[#1d4ed8]',
    ],
    [
        'title'    => 'Channel Strategy & Product Briefing',
        'category' => 'Keynotes & Leadership',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Executive briefing on Apple portfolio growth, customer experience standards, and regional distribution readiness.',
        'image'    => 'assets/images/about/jigar-02-podium-briefing.png',
        'pos'      => 'object-top',
        'accent'   => 'from-[#161617] via-[#2c1654] to-[#6d28d9]',
    ],
    [
        'title'    => '#I ❤️ iPHONE Partner Showcase',
        'category' => 'Partner Summit',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Apple partners posing together at the signature #I ❤️ iPHONE installation during Jigar 2026.',
        'image'    => 'assets/images/about/jigar-18-iphone-stage-group.jpg',
        'pos'      => 'object-top',
        'accent'   => 'from-[#0f172a] via-[#1e293b] to-[#0284c7]',
    ],
    [
        'title'    => 'Jigar — Apple Partners Connect 2026 Group Portrait',
        'category' => 'Partner Summit',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'GE Tradecom leadership alongside Apple channel partners from across Assam gathered on stage at Jigar 2026.',
        'image'    => 'assets/images/about/jigar-03-partners-group.jpg',
        'pos'      => 'object-center',
        'accent'   => 'from-[#0f172a] via-[#1e293b] to-[#0284c7]',
    ],
    [
        'title'    => 'Leadership & Partner Connect',
        'category' => 'Partner Summit',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Warm exchanges and one-on-one conversations strengthening long-term General Trade and channel partnerships.',
        'image'    => 'assets/images/about/jigar-04-leadership-connect.jpg',
        'pos'      => 'object-top',
        'accent'   => 'from-[#18181b] via-[#3f1d2b] to-[#be185d]',
    ],
    [
        'title'    => 'Assamese Welcome & Partner Hospitality',
        'category' => 'Partner Summit',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Partners welcomed with traditional Assamese Gamosa ahead of the evening recognitions and celebrations.',
        'image'    => 'assets/images/about/jigar-05-partner-hospitality.png',
        'pos'      => 'object-top',
        'accent'   => 'from-[#06202a] via-[#0f3d4c] to-[#0d9488]',
    ],
    [
        'title'    => '$ Attach Champion — GE Tradecom Pvt. Ltd.',
        'category' => 'Awards & Recognition',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'A moment of pride as GE Tradecom Pvt. Ltd. is honoured as $ Attach Champion at Jigar Apple Partner Connect 2026.',
        'image'    => 'assets/images/about/jigar-19-attach-champion.jpg',
        'pos'      => 'object-center',
        'accent'   => 'from-[#1c1917] via-[#451a03] to-[#d97706]',
    ],
    [
        'title'    => 'Jigar 2026 $ Attach Award Plaque',
        'category' => 'Awards & Recognition',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Framed Jigar Apple Partner Connect 2026 $ Attach recognition awarded to GE Tradecom Pvt Ltd.',
        'image'    => 'assets/images/about/jigar-20-attach-plaque.jpg',
        'pos'      => 'object-center',
        'accent'   => 'from-[#18181b] via-[#3f1d2b] to-[#be185d]',
    ],
    [
        'title'    => 'Partner Excellence Recognition',
        'category' => 'Awards & Recognition',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Presenting the framed Jigar 2026 memento in appreciation of outstanding regional partner performance.',
        'image'    => 'assets/images/about/jigar-06-award-presentation-1.png',
        'pos'      => 'object-top',
        'accent'   => 'from-[#1c1917] via-[#451a03] to-[#d97706]',
    ],
    [
        'title'    => 'Assam Channel Achievement Honour',
        'category' => 'Awards & Recognition',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Celebrating top-performing Apple partners for consistent customer trust and channel execution.',
        'image'    => 'assets/images/about/jigar-07-award-presentation-2.png',
        'pos'      => 'object-top',
        'accent'   => 'from-[#0a192f] via-[#112240] to-[#1d4ed8]',
    ],
    [
        'title'    => 'Leadership Appreciation Memento',
        'category' => 'Awards & Recognition',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Honouring key contributors to GE Tradecom’s expanding Apple footprint across Assam.',
        'image'    => 'assets/images/about/jigar-08-award-presentation-3.png',
        'pos'      => 'object-top',
        'accent'   => 'from-[#161617] via-[#2c1654] to-[#6d28d9]',
    ],
    [
        'title'    => 'Partner Recognition on Main Stage',
        'category' => 'Awards & Recognition',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Presenting the Assam heritage Jigar 2026 memento to channel partners on the main stage.',
        'image'    => 'assets/images/about/jigar-21-award-presentation-4.png',
        'pos'      => 'object-top',
        'accent'   => 'from-[#0f172a] via-[#1e293b] to-[#0284c7]',
    ],
    [
        'title'    => 'Milestone Award Recipients',
        'category' => 'Awards & Recognition',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Award winners sharing the stage with their Jigar — Apple Partners Connect 2026 mementos.',
        'image'    => 'assets/images/about/jigar-09-award-recipients.jpg',
        'pos'      => 'object-top',
        'accent'   => 'from-[#0f172a] via-[#1e293b] to-[#0284c7]',
    ],
    [
        'title'    => 'Traditional Ganesh Vandana Opening',
        'category' => 'Cultural & Gala',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'An auspicious classical Ganesh Vandana invocation inaugurating the evening cultural showcase.',
        'image'    => 'assets/images/about/jigar-10-ganesh-vandana.png',
        'pos'      => 'object-top',
        'accent'   => 'from-[#18181b] via-[#3f1d2b] to-[#be185d]',
    ],
    [
        'title'    => 'Rhythms of Tradition on Stage',
        'category' => 'Cultural & Gala',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Vibrant percussion and traditional choreography energising the Jigar 2026 main stage.',
        'image'    => 'assets/images/about/jigar-11-cultural-dance.png',
        'pos'      => 'object-center',
        'accent'   => 'from-[#06202a] via-[#0f3d4c] to-[#0d9488]',
    ],
    [
        'title'    => 'Starlight Stage Choreography',
        'category' => 'Cultural & Gala',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Dancers lighting up the evening showcase with high-energy contemporary stage productions.',
        'image'    => 'assets/images/about/jigar-12-stage-showcase.jpg',
        'pos'      => 'object-center',
        'accent'   => 'from-[#1c1917] via-[#451a03] to-[#d97706]',
    ],
    [
        'title'    => 'Ensemble Cultural Performance',
        'category' => 'Cultural & Gala',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Colourful ensemble performance bringing together heritage motifs and modern stagecraft.',
        'image'    => 'assets/images/about/jigar-13-ensemble-performance.png',
        'pos'      => 'object-top',
        'accent'   => 'from-[#0a192f] via-[#112240] to-[#1d4ed8]',
    ],
    [
        'title'    => 'Live Concert & Musical Evening',
        'category' => 'Cultural & Gala',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Live vocal and band performance keeping the celebration vibrant into the night.',
        'image'    => 'assets/images/about/jigar-14-live-music.png',
        'pos'      => 'object-top',
        'accent'   => 'from-[#161617] via-[#2c1654] to-[#6d28d9]',
    ],
    [
        'title'    => 'Gala Banquet & Celebration Dinner',
        'category' => 'Cultural & Gala',
        'date'     => '9 September 2026',
        'location' => 'Hotel Mayfair Spring Valley Resort, Sonapur, Assam',
        'caption'  => 'Partners and leadership dining together beneath the illuminated gala stage at Hotel Mayfair Spring Valley Resort.',
        'image'    => 'assets/images/about/jigar-15-gala-banquet.png',
        'pos'      => 'object-center',
        'accent'   => 'from-[#0f172a] via-[#1e293b] to-[#0284c7]',
    ],
];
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
                        Empowering businesses &amp; consumers.
                    </h3>
                    <p class="text-[14px] text-[#a1a1a6] leading-relaxed">
                        At GE Tradecom, our mission is to empower businesses and consumers by delivering superior Apple products that drive growth and enhance digital experiences, facilitating smooth and successful transactions for all our clients.
                    </p>
                </div>
                <div class="pt-5 border-t border-white/10">
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-[#30d158]">Our Vision</span>
                    <h3 class="font-display text-2xl font-semibold tracking-tight mt-1.5 mb-2">
                        Foremost choice for Apple distribution.
                    </h3>
                    <p class="text-[14px] text-[#a1a1a6] leading-relaxed">
                        Our vision is to become the foremost choice for Apple product distribution worldwide &mdash; leading the industry with innovative approaches, unparalleled customer service, and a steadfast commitment to quality and integrity.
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
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">03 / After-Sales</div>
                <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mb-2">Customer Support</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                    Dedicated support to help our clients with product selection, technical issues, and authorised after-sales services.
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
                <h3 class="font-display text-lg font-semibold text-[#1d1d1f] mb-1.5">Brand &amp; Pricing Alignment</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">Strict alignment with official Apple-defined pricing, merchandising, and regulatory compliance guidelines.</p>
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

<!-- Animated Meetings, Events & Milestones Gallery -->
<section id="moments" class="bg-[#fbfbfd] border-y border-black/[0.06] py-16 overflow-hidden">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 mb-10">
        <div>
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Life at GE Tradecom</span>
            <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight text-[#1d1d1f] mt-1">
                Meetings, Summits &amp; Milestones
            </h2>
            <p class="text-[14px] text-[#6e6e73] mt-2 max-w-xl">
                Highlights from our executive reviews, partner summits, and team moments across Assam. Hover to pause or click any card to expand.
            </p>
        </div>
    </div>

    <!-- Dual-Row Smooth Marquee Showcase -->
    <div id="moments-marquee-view" class="marquee-wrapper space-y-5">
        <?php for ($row = 0; $row < 2; $row++):
            $trackClass = $row === 0 ? 'marquee-track-left' : 'marquee-track-right';
            $rowItems = $row === 0 ? array_slice($moments, 0, 11) : array_slice($moments, 11);
            $loopItems = array_merge($rowItems, $rowItems);
        ?>
        <div class="<?= $trackClass ?> gap-5 px-3">
            <?php foreach ($loopItems as $mIdx => $m):
                $origIdx = array_search($m, $moments, true);
            ?>
            <button type="button" onclick="openMomentLightbox(<?= (int)$origIdx ?>)" aria-label="<?= e($m['title']) ?>"
                    class="group relative w-[320px] sm:w-[370px] h-[230px] rounded-[26px] overflow-hidden shrink-0 border border-black/[0.06] shadow-sm hover:shadow-xl transition-all duration-500 cursor-pointer">
                <?php if (!empty($m['image'])): ?>
                    <img src="<?= e($m['image']) ?>" alt="<?= e($m['title']) ?>"
                         class="absolute inset-0 w-full h-full object-cover <?= e($m['pos'] ?? 'object-center') ?> transition-transform duration-700 group-hover:scale-105">
                <?php else: ?>
                    <div class="absolute inset-0 bg-gradient-to-br <?= e($m['accent']) ?> transition-transform duration-700 group-hover:scale-105"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_20%,rgba(255,255,255,0.16),transparent_55%)]"></div>
                <?php endif; ?>
            </button>
            <?php endforeach; ?>
        </div>
        <?php endfor; ?>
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
                    <h4 class="font-semibold text-[15px] text-[#1d1d1f] mb-1">Global Network</h4>
                    <p class="text-[13px] text-[#6e6e73] leading-relaxed">With a vast network of partners and suppliers, we offer unparalleled reach and distribution capabilities.</p>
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

<!-- Lightbox Modal for Moments Gallery -->
<div id="moment-lightbox" class="apple-modal-overlay fixed inset-0 z-50 hidden bg-black/75 backdrop-blur-md flex items-center justify-center p-4">
    <div class="apple-modal-panel bg-[#161617] text-white border border-white/15 rounded-[30px] max-w-3xl w-full overflow-hidden shadow-2xl relative">
        <button onclick="closeMomentLightbox()" class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-black/50 hover:bg-black/80 text-white flex items-center justify-center transition cursor-pointer" aria-label="Close">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div id="lb-visual" class="h-64 sm:h-80 w-full relative flex items-center justify-center bg-gradient-to-br from-[#0a192f] to-[#1d4ed8]"></div>

        <div class="p-7 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                <span id="lb-category" class="text-[11px] font-semibold uppercase tracking-wider text-[#2997ff]"></span>
                <span id="lb-meta" class="text-[12px] text-[#a1a1a6]"></span>
            </div>
            <h3 id="lb-title" class="font-display text-2xl font-semibold mb-2"></h3>
            <p id="lb-caption" class="text-[14px] text-[#a1a1a6] leading-relaxed mb-6"></p>

            <div class="flex justify-between items-center pt-4 border-t border-white/10">
                <button type="button" onclick="stepMomentLightbox(-1)" class="px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 text-xs font-medium transition cursor-pointer">&larr; Previous</button>
                <button type="button" onclick="stepMomentLightbox(1)" class="px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 text-xs font-medium transition cursor-pointer">Next &rarr;</button>
            </div>
        </div>
    </div>
</div>

<script>
const MOMENTS = <?= json_encode($moments, JSON_UNESCAPED_SLASHES) ?>;
let currentMomentIdx = 0;

function openMomentLightbox(idx) {
    currentMomentIdx = (idx + MOMENTS.length) % MOMENTS.length;
    const m = MOMENTS[currentMomentIdx];
    if (!m) return;

    const vis = document.getElementById('lb-visual');
    if (m.image) {
        vis.className = 'h-72 sm:h-96 w-full relative bg-black flex items-center justify-center';
        vis.innerHTML = `<img src="${m.image}" alt="${m.title}" class="w-full h-full object-contain">`;
    } else {
        vis.className = `h-64 sm:h-80 w-full relative flex items-center justify-center bg-gradient-to-br ${m.accent}`;
        vis.innerHTML = `<div class="text-center px-6"><div class="text-xs uppercase tracking-widest text-white/60 mb-2">Photo Slot Ready</div><div class="font-display text-xl text-white/90">${m.title}</div></div>`;
    }

    document.getElementById('lb-category').textContent = m.category;
    document.getElementById('lb-meta').textContent = `${m.date} · ${m.location}`;
    document.getElementById('lb-title').textContent = m.title;
    document.getElementById('lb-caption').textContent = m.caption;

    showSpringModal(document.getElementById('moment-lightbox'));
}

function stepMomentLightbox(delta) {
    openMomentLightbox(currentMomentIdx + delta);
}

function closeMomentLightbox() {
    hideSpringModal(document.getElementById('moment-lightbox'));
}

document.getElementById('moment-lightbox')?.addEventListener('click', (e) => {
    if (e.target.id === 'moment-lightbox') closeMomentLightbox();
});
document.addEventListener('keydown', (e) => {
    const lb = document.getElementById('moment-lightbox');
    if (lb && !lb.classList.contains('hidden')) {
        if (e.key === 'Escape') closeMomentLightbox();
        if (e.key === 'ArrowRight') stepMomentLightbox(1);
        if (e.key === 'ArrowLeft') stepMomentLightbox(-1);
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
