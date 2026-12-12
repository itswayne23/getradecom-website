<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$page_title = 'Careers — Build Your Career with GE Tradecom';
$page_description = 'Explore career opportunities at GE Tradecom Pvt. Ltd., an Apple Authorised General Trade (GT) Distributor in Assam. Roles across sales, supply chain, partner coordination and operations.';
require_once __DIR__ . '/../app/includes/header.php';

$departments = [
    [
        'num'   => '01',
        'title' => 'Sales and Marketing',
        'desc'  => 'Join our sales and marketing team to help us reach new markets and expand our retail partner base across Assam.',
        'roles' => ['Sales Representatives', 'Marketing Specialists', 'Account Managers'],
    ],
    [
        'num'   => '02',
        'title' => 'Supply Chain and Logistics',
        'desc'  => 'Be a part of our supply chain and logistics team, ensuring that our Apple products move efficiently and compliantly through the channel.',
        'roles' => ['Supply Chain Coordinators', 'Logistics Managers', 'Inventory Specialists'],
    ],
    [
        'num'   => '03',
        'title' => 'Channel Partner Coordination',
        'desc'  => 'Our channel coordination team supports Assam’s retail partners across order management, SKU allocation updates, and partner onboarding.',
        'roles' => ['Channel Coordinators', 'Partner Desk Executives', 'Order Fulfilment Specialists'],
    ],
    [
        'num'   => '04',
        'title' => 'IT and Technical Services',
        'desc'  => 'Join our IT and technical services team to support our technological infrastructure and provide specialised technical expertise.',
        'roles' => ['IT Support Specialists', 'System Administrators', 'Network Engineers'],
    ],
    [
        'num'   => '05',
        'title' => 'Administrative and Finance',
        'desc'  => 'Support our operations with essential roles in administration, financial governance, and human resources.',
        'roles' => ['Administrative Assistants', 'Financial Analysts', 'Human Resources Coordinators'],
    ],
];
?>

<!-- Careers Hero -->
<section class="hero-titanium-glow text-white overflow-hidden border-b border-white/10">
    <div class="max-w-[960px] mx-auto px-4 sm:px-6 pt-16 sm:pt-20 pb-14 sm:pb-16 text-center">
        <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#2997ff]">Join Our Team</span>
        <h1 class="font-display text-4xl sm:text-6xl font-semibold tracking-tight leading-[1.06] mt-3 mb-4">
            Build Your Career with <span class="ai-gradient-text">GE Tradecom.</span>
        </h1>
        <p class="text-[16px] sm:text-[19px] text-[#a1a1a6] max-w-2xl mx-auto leading-relaxed mb-8">
            At GE Tradecom, we believe that our success is driven by the dedication and talent of our team. As an Apple Authorised General Trade (GT) Distributor, we are committed to providing a dynamic and rewarding work environment that fosters growth, innovation, and professional development.
        </p>
        <div class="flex flex-wrap justify-center gap-3">
            <a href="#openings" class="btn-tactile px-6 py-3 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-[14px] font-medium transition">
                Explore Current Openings
            </a>
            <a href="#apply-form" class="btn-tactile px-6 py-3 rounded-full bg-white/10 hover:bg-white/20 text-white text-[14px] font-medium border border-white/15 transition">
                Submit Your Application
            </a>
        </div>
    </div>
</section>

<!-- Career Opportunities by Department -->
<section id="openings" class="max-w-[1200px] mx-auto px-4 sm:px-6 py-16">
    <div class="max-w-2xl mb-10">
        <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Career Opportunities</span>
        <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight text-[#1d1d1f] mt-1">
            Five departments. One shared standard of excellence.
        </h2>
        <p class="text-[15px] text-[#6e6e73] mt-2 leading-relaxed">
            Whether you are an experienced professional or just starting your career, we have a role that can match your skills and aspirations.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($departments as $dept): ?>
        <div class="reveal-card apple-card bg-[#f5f5f7] border border-black/[0.04] rounded-[28px] p-8 flex flex-col justify-between">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3] mb-2">Department <?= e($dept['num']) ?></div>
                <h3 class="font-display text-2xl font-semibold text-[#1d1d1f] mb-3"><?= e($dept['title']) ?></h3>
                <p class="text-[14px] text-[#424245] leading-relaxed mb-5"><?= e($dept['desc']) ?></p>
                <div class="space-y-2 mb-6">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6e6e73]">Key Roles</div>
                    <?php foreach ($dept['roles'] as $role): ?>
                    <div class="flex items-center gap-2 text-[13px] font-medium text-[#1d1d1f]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#0071e3] shrink-0"></span>
                        <span><?= e($role) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <button type="button" onclick="selectCareerRole('<?= e($dept['title']) ?>', '<?= e($dept['roles'][0]) ?>')"
                    class="btn-tactile w-full py-2.5 rounded-full bg-[#1d1d1f] hover:bg-black text-white text-[13px] font-medium transition cursor-pointer">
                Apply Now
            </button>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- How to Apply -->
<section class="bg-[#fbfbfd] border-y border-black/[0.06] py-16">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
        <div class="max-w-2xl mb-10">
            <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Hiring Journey</span>
            <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight text-[#1d1d1f] mt-1">How to Apply</h2>
            <p class="text-[15px] text-[#6e6e73] mt-2">
                We are always on the lookout for talented and passionate individuals to join our team. Follow the four steps below to apply.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="reveal-card motion-card bg-white border border-black/[0.05] rounded-[24px] p-7">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Step 01</span>
                <h3 class="font-display text-lg font-semibold text-[#1d1d1f] mt-2 mb-2">Explore Current Openings</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                    Browse our current job openings across departments to review role descriptions, qualifications, and team focus.
                </p>
            </div>
            <div class="reveal-card motion-card bg-white border border-black/[0.05] rounded-[24px] p-7">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Step 02</span>
                <h3 class="font-display text-lg font-semibold text-[#1d1d1f] mt-2 mb-2">Submit Your Application</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                    Select your preferred department and click &ldquo;Apply Now&rdquo; to submit your details, resume link, and cover note.
                </p>
            </div>
            <div class="reveal-card motion-card bg-white border border-black/[0.05] rounded-[24px] p-7">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Step 03</span>
                <h3 class="font-display text-lg font-semibold text-[#1d1d1f] mt-2 mb-2">Interview Process</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                    Shortlisted applicants are contacted by our HR team for phone interviews, in-person discussions, and role assessments.
                </p>
            </div>
            <div class="reveal-card motion-card bg-white border border-black/[0.05] rounded-[24px] p-7">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0071e3]">Step 04</span>
                <h3 class="font-display text-lg font-semibold text-[#1d1d1f] mt-2 mb-2">Join Our Team</h3>
                <p class="text-[13px] text-[#6e6e73] leading-relaxed">
                    Successful candidates receive an official job offer and structured HR onboarding for a smooth transition into GE Tradecom.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Life at GE Tradecom -->
<section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-16">
    <div class="max-w-2xl mb-10">
        <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Workplace Culture</span>
        <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight text-[#1d1d1f] mt-1">Life at GE Tradecom</h2>
        <p class="text-[15px] text-[#6e6e73] mt-2 leading-relaxed">
            We believe that a positive work environment is essential for productivity and job satisfaction. We organise events and activities to foster team spirit and help our people connect and unwind.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="reveal-card motion-card bg-[#161617] text-white rounded-[26px] p-8">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#2997ff] mb-2">01 / Collaboration</div>
            <h3 class="font-display text-xl font-semibold mb-2">Team Building Activities</h3>
            <p class="text-[14px] text-[#a1a1a6] leading-relaxed">
                Regular team-building events designed to strengthen collaboration, cross-department trust, and teamwork.
            </p>
        </div>
        <div class="reveal-card motion-card bg-[#161617] text-white rounded-[26px] p-8">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#30d158] mb-2">02 / People First</div>
            <h3 class="font-display text-xl font-semibold mb-2">Wellness Programs</h3>
            <p class="text-[14px] text-[#a1a1a6] leading-relaxed">
                Initiatives focused on promoting physical health, balance, and overall well-being among our employees.
            </p>
        </div>
        <div class="reveal-card motion-card bg-[#161617] text-white rounded-[26px] p-8">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#bf5af2] mb-2">03 / Community</div>
            <h3 class="font-display text-xl font-semibold mb-2">Social Events</h3>
            <p class="text-[14px] text-[#a1a1a6] leading-relaxed">
                Celebrations, outings, and partner gatherings that create a strong sense of community and belonging.
            </p>
        </div>
    </div>
</section>

<!-- Online Career Application Form -->
<section id="apply-form" class="max-w-[960px] mx-auto px-4 sm:px-6 pb-8">
    <div class="bg-[#fbfbfd] border border-[#d2d2d7]/80 rounded-[32px] p-8 sm:p-10 shadow-sm">
        <span class="text-[11px] font-semibold uppercase tracking-widest text-[#0071e3]">Apply Online</span>
        <h2 class="font-display text-2xl sm:text-3xl font-semibold text-[#1d1d1f] mt-1 mb-2">Submit Your Career Application</h2>
        <p class="text-[14px] text-[#6e6e73] mb-6">
            Together, let&rsquo;s achieve new heights of success in the tech distribution industry. Share your details and resume link below or email <a href="mailto:<?= e(OFFICIAL_EMAIL) ?>" class="text-[#0071e3] hover:underline"><?= e(OFFICIAL_EMAIL) ?></a>.
        </p>

        <form action="api/submit-enquiry.php" method="POST" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="enquiry">
            <input type="hidden" name="enquiry_type" value="career">
            <input type="hidden" name="district" value="Guwahati / Assam">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Department *</label>
                    <select id="career-dept" name="product_interest" required
                            class="w-full px-4 py-2.5 rounded-xl border border-[#d2d2d7] text-sm bg-white focus:outline-none focus:border-[#0071e3]">
                        <option value="Career — Sales and Marketing">Sales and Marketing</option>
                        <option value="Career — Supply Chain and Logistics">Supply Chain and Logistics</option>
                        <option value="Career — Channel Partner Coordination">Channel Partner Coordination</option>
                        <option value="Career — IT and Technical Services">IT and Technical Services</option>
                        <option value="Career — Administrative and Finance">Administrative and Finance</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Preferred Role *</label>
                    <input id="career-role" type="text" name="company_name" required placeholder="e.g. Account Manager / Logistics Manager"
                           class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#d2d2d7] text-sm focus:outline-none focus:border-[#0071e3]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Full Name *</label>
                    <input type="text" name="full_name" required placeholder="Your full name"
                           class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#d2d2d7] text-sm focus:outline-none focus:border-[#0071e3]">
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Mobile Number *</label>
                    <input type="tel" name="phone" required placeholder="10-digit mobile number"
                           class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#d2d2d7] text-sm focus:outline-none focus:border-[#0071e3]">
                </div>
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Email Address *</label>
                <input type="email" name="email" required placeholder="you@example.com"
                       class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#d2d2d7] text-sm focus:outline-none focus:border-[#0071e3]">
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-[#1d1d1f] mb-1.5">Cover Letter &amp; Resume / Portfolio Link *</label>
                <textarea name="message" rows="4" required placeholder="Briefly share your relevant experience, cover note, and a Google Drive / LinkedIn resume link..."
                          class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#d2d2d7] text-sm focus:outline-none focus:border-[#0071e3]"></textarea>
            </div>

            <label class="flex items-start gap-2.5 text-[12px] text-[#6e6e73]">
                <input type="checkbox" name="consent" required class="mt-0.5 accent-[#0071e3]">
                <span>I consent to <?= e(SITE_NAME) ?> reviewing my application details for recruitment and HR onboarding communication.</span>
            </label>

            <button type="submit" class="btn-tactile px-7 py-3 rounded-full bg-[#0071e3] hover:bg-[#0077ed] text-white text-sm font-medium transition cursor-pointer">
                Submit Application
            </button>
        </form>
    </div>
</section>

<script>
function selectCareerRole(dept, role) {
    const deptSelect = document.getElementById('career-dept');
    const roleInput = document.getElementById('career-role');
    if (deptSelect) {
        deptSelect.value = 'Career — ' + dept;
    }
    if (roleInput) {
        roleInput.value = role;
    }
    const formEl = document.getElementById('apply-form');
    if (formEl) {
        formEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}
</script>

<?php require_once __DIR__ . '/../app/includes/footer.php'; ?>
