<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$page_title = 'Achievements & Recognition';
$page_description = 'Recognition and moments from GE Tradecom Pvt. Ltd. — Apple Authorised General Trade (GT) Distributor for Assam, including the Jigar 2026 $ Attach Champion honour.';
require_once __DIR__ . '/../app/includes/header.php';
// #region agent log
@file_put_contents(__DIR__ . '/../.cursor/debug-219fae.log', json_encode(['sessionId'=>'219fae','hypothesisId'=>'A','location'=>'public/achievements.php:6','message'=>'jigar include resolution','data'=>['attempt'=>__DIR__.'/includes/jigar-moments.php','attemptExists'=>is_file(__DIR__.'/includes/jigar-moments.php'),'appInclude'=>__DIR__.'/../app/includes/jigar-moments.php','appIncludeExists'=>is_file(__DIR__.'/../app/includes/jigar-moments.php')],'timestamp'=>(int)round(microtime(true)*1000)])."\n", FILE_APPEND);
// #endregion
require_once __DIR__ . '/includes/jigar-moments.php';

$awards = [
    [
        'title'   => '$ Attach Champion — GE Tradecom Pvt. Ltd.',
        'badge'   => 'Top Honour',
        'date'    => '9 September 2026',
        'caption' => 'GE Tradecom Pvt. Ltd. honoured as $ Attach Champion at Jigar — Apple Partners Connect 2026 in Sonapur, Assam.',
        'image'   => 'assets/images/events/jigar-2026/jigar-19-attach-champion.jpg',
        'pos'     => 'object-top',
    ],
    [
        'title'   => 'Jigar 2026 $ Attach Award Plaque',
        'badge'   => 'Award Plaque',
        'date'    => '9 September 2026',
        'caption' => 'Framed Jigar Apple Partner Connect 2026 $ Attach recognition awarded to GE Tradecom Pvt. Ltd.',
        'image'   => 'assets/images/events/jigar-2026/jigar-20-attach-plaque.jpg',
        'pos'     => 'object-center',
    ],
    [
        'title'   => 'Partner Excellence Recognition',
        'badge'   => 'Partner Awards',
        'date'    => '9 September 2026',
        'caption' => 'Presenting the framed Jigar 2026 memento in appreciation of outstanding Apple channel partnership in Assam.',
        'image'   => 'assets/images/events/jigar-2026/jigar-06-award-presentation-1.png',
        'pos'     => 'object-top',
    ],
    [
        'title'   => 'Channel Partner Felicitation',
        'badge'   => 'Partner Awards',
        'date'    => '9 September 2026',
        'caption' => 'Honouring Assam channel partners on stage with commemorative Jigar 2026 awards and framed citations.',
        'image'   => 'assets/images/events/jigar-2026/jigar-07-award-presentation-2.png',
        'pos'     => 'object-top',
    ],
    [
        'title'   => 'Regional Growth Award Ceremony',
        'badge'   => 'Channel Growth',
        'date'    => '9 September 2026',
        'caption' => 'Celebrating high-performing Apple retail partners driving General Trade growth across Assam.',
        'image'   => 'assets/images/events/jigar-2026/jigar-08-award-presentation-3.png',
        'pos'     => 'object-top',
    ],
    [
        'title'   => 'Partner Recognition on Main Stage',
        'badge'   => 'Main Stage',
        'date'    => '9 September 2026',
        'caption' => 'Presenting the Assam heritage Jigar 2026 memento to channel partners on the main stage.',
        'image'   => 'assets/images/events/jigar-2026/jigar-21-award-presentation-4.png',
        'pos'     => 'object-top',
    ],
    [
        'title'   => 'Milestone Award Recipients',
        'badge'   => 'Jigar 2026',
        'date'    => '9 September 2026',
        'caption' => 'Award winners sharing the stage with their Jigar — Apple Partners Connect 2026 recognition.',
        'image'   => 'assets/images/events/jigar-2026/jigar-09-award-recipients.jpg',
        'pos'     => 'object-top',
    ],
];
?>

<!-- Achievements Hero -->
<section class="hero-titanium-glow text-white py-20 border-b border-white/10">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
        <span class="inline-block text-[11px] font-semibold uppercase tracking-widest text-[#2997ff] mb-3">
            Recognition &amp; Milestones &middot; <?= e(SITE_NAME) ?>
        </span>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-semibold tracking-tight max-w-3xl leading-[1.08]">
            Achievements &amp; Recognition.
        </h1>
        <p class="text-[#a1a1a6] text-[16px] sm:text-[18px] mt-5 max-w-2xl leading-relaxed">
            Celebrating GE Tradecom&rsquo;s milestones as an Apple Authorised General Trade (GT) Distributor in Assam &mdash; highlighted by our <strong class="text-white font-medium">$ Attach Champion</strong> honour at Jigar 2026.
        </p>
    </div>
</section>

<!-- Featured Recognition Spotlight -->
<section class="max-w-[1200px] mx-auto px-4 sm:px-6 pt-16 pb-10">
    <div class="reveal-card bg-[#f5f5f7] border border-black/[0.05] rounded-[32px] p-8 sm:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-6 space-y-5">
            <span class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-widest text-[#0071e3] bg-white px-3 py-1 rounded-full border border-black/[0.05]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#30d158]"></span> Jigar &mdash; Apple Partners Connect 2026
            </span>
            <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight text-[#1d1d1f] leading-tight">
                $ Attach Champion &mdash; GE Tradecom Pvt. Ltd.
            </h2>
            <p class="text-[15px] text-[#6e6e73] leading-relaxed">
                On 9 September 2026 at Hotel Mayfair Spring Valley Resort, Sonapur, Assam, GE Tradecom Pvt. Ltd. was honoured as <strong class="text-[#1d1d1f]">$ Attach Champion</strong> at Jigar &mdash; Apple Partners Connect 2026, recognising disciplined General Trade execution and channel partner growth across Assam.
            </p>
            <div class="flex flex-wrap gap-3 pt-1">
                <a href="#awards" class="btn-tactile px-6 py-2.5 rounded-full bg-[#1d1d1f] hover:bg-black text-white text-[13px] font-medium transition">
                    View Award Highlights
                </a>
                <a href="business.php" class="btn-tactile px-6 py-2.5 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[13px] font-medium transition">
                    Partner with Us
                </a>
            </div>
        </div>
        <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="rounded-[24px] overflow-hidden border border-black/[0.06] bg-white shadow-sm aspect-[4/3]">
                <img src="assets/images/events/jigar-2026/jigar-19-attach-champion.jpg" alt="$ Attach Champion — GE Tradecom Pvt. Ltd."
                     class="w-full h-full object-cover object-top">
            </div>
            <div class="rounded-[24px] overflow-hidden border border-black/[0.06] bg-white shadow-sm aspect-[4/3]">
                <img src="assets/images/events/jigar-2026/jigar-20-attach-plaque.jpg" alt="Jigar 2026 $ Attach Award Plaque"
                     class="w-full h-full object-cover object-center">
            </div>
        </div>
    </div>
</section>

<!-- Core Distribution Milestones -->
<section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10">
    <div class="max-w-2xl mb-8">
        <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Distribution Milestones</span>
        <h2 class="font-display text-3xl font-semibold tracking-tight text-[#1d1d1f] mt-1">Channel Excellence Across Assam</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-7">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">01 / Recognition</span>
            <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">$ Attach Champion 2026</h3>
            <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                Awarded at Jigar &mdash; Apple Partners Connect 2026 for high-standard General Trade channel performance in Assam.
            </p>
        </div>

        <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-7">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">02 / Governance</span>
            <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Apple Authorised GT</h3>
            <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                Operating exclusively as an Apple Authorised General Trade Distributor with structured channel governance.
            </p>
        </div>

        <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-7">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">03 / Regional Reach</span>
            <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Assam Market Coverage</h3>
            <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                Extensive distribution coverage connecting Apple&rsquo;s product portfolio across Assam&rsquo;s key cities, towns, and retail markets.
            </p>
        </div>

        <div class="reveal-card motion-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-7">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">04 / Partner Summits</span>
            <h3 class="font-display text-xl font-semibold text-[#1d1d1f] mt-2 mb-2">Jigar 2026 Partner Connect</h3>
            <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                Bringing together Assam&rsquo;s retail partners in Sonapur to recognise growth, launch readiness, and channel collaboration.
            </p>
        </div>
    </div>
</section>

<!-- Jigar 2026 Awards & Recognition Gallery -->
<section id="awards" class="max-w-[1200px] mx-auto px-4 sm:px-6 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Jigar 2026 &middot; Sonapur, Assam</span>
            <h2 class="font-display text-3xl font-semibold tracking-tight text-[#1d1d1f] mt-1">Awards &amp; Recognition Moments</h2>
        </div>
        <a href="#moments" class="text-[13px] font-medium text-[#0071e3] hover:underline apple-link-arrow">
            View all <?= count($moments) ?> Jigar 2026 moments
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($awards as $award): ?>
        <article class="reveal-card motion-card bg-white border border-black/[0.06] rounded-[26px] overflow-hidden shadow-sm flex flex-col">
            <div class="aspect-[4/3] bg-[#f5f5f7] overflow-hidden">
                <img src="<?= e($award['image']) ?>" alt="<?= e($award['title']) ?>"
                     class="w-full h-full object-cover <?= e($award['pos']) ?> transition-transform duration-700 hover:scale-105">
            </div>
            <div class="p-6 flex-1 flex flex-col">
                <div class="mb-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]"><?= e($award['badge']) ?></span>
                </div>
                <h3 class="font-display text-lg font-semibold text-[#1d1d1f] mb-2"><?= e($award['title']) ?></h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed"><?= e($award['caption']) ?></p>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- Jigar 2026 Event Gallery — separate from the Company Profile -->
<section id="moments" class="bg-[#fbfbfd] border-y border-black/[0.06] py-16 overflow-hidden">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 mb-10">
        <div>
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Jigar 2026 &middot; Event Gallery</span>
            <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight text-[#1d1d1f] mt-1">
                Moments from Jigar &mdash; Apple Partners Connect 2026
            </h2>
            <p class="text-[14px] text-[#6e6e73] mt-2 max-w-xl">
                Highlights from our partner summit, awards, and team moments across Assam. Hover to pause or click any card to expand.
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

<!-- Partner CTA -->
<section class="max-w-[1200px] mx-auto px-4 sm:px-6 pt-6 pb-8">
    <div class="reveal-card ai-ring bg-[#161617] text-white rounded-[32px] p-10 sm:p-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="max-w-xl">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#2997ff]">Assam General Trade Network</span>
            <h2 class="font-display text-2xl sm:text-3xl font-semibold tracking-tight mt-1 mb-2">Grow with GE Tradecom.</h2>
            <p class="text-[#a1a1a6] text-[14px] leading-relaxed">
                Explore our General Trade distribution capabilities and connect with our team to become an authorised retail channel partner in Assam.
            </p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="business.php" class="btn-tactile px-6 py-3 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[13px] font-medium transition">
                Partner with Us
            </a>
            <a href="about.php" class="btn-tactile px-6 py-3 rounded-full bg-white/10 hover:bg-white/20 text-white text-[13px] font-medium transition">
                Company Profile
            </a>
        </div>
    </div>
</section>

<!-- Lightbox Modal for Jigar 2026 Moments Gallery -->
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

<?php require_once __DIR__ . '/../app/includes/footer.php'; ?>
