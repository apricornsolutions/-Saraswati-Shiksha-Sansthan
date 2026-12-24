<?php
$pageTitle = 'Scholarships 2026 | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';

$siteDataFile = __DIR__ . '/data/site_data.json';
$scholarships = [];
$razorpayKeyId = 'rzp_test_YOUR_KEY_HERE';
$upiId = 'saraswatischool@sbi';
if (file_exists($siteDataFile)) {
  $sd = json_decode(file_get_contents($siteDataFile), true);
  $scholarships = $sd['scholarships'] ?? [];
  if (!empty($sd['razorpay_key_id'])) $razorpayKeyId = $sd['razorpay_key_id'];
  if (!empty($sd['upi_id'])) $upiId = $sd['upi_id'];
}
$schPage = $siteData['schPage'] ?? [];
$schStories = !empty($siteData['scholarStories']) ? $siteData['scholarStories'] : [
  ['name' => 'Riya Sharma', 'subtitle' => 'Class XII, Medical Stream', 'quote' => 'The District Level Scholarship waived 100% of my tuition fees and boosted my confidence for NEET.', 'img' => 'assets/images/ims12.jpg'],
  ['name' => 'Aarav Verma', 'subtitle' => 'Class XI, Non-Medical', 'quote' => 'Transparent online registration and instant Razorpay confirmation made applying effortless.', 'img' => 'assets/images/ims14.jpg'],
  ['name' => 'Ananya Malik', 'subtitle' => 'Class X, Merit Scholar', 'quote' => 'Winning the Subject Enrichment Test earned me a trophy, certificate, and career mentorship.', 'img' => 'assets/images/ims15.jpg'],
];
$schBanners = !empty($siteData['schBanners']) ? $siteData['schBanners'] : [
  ['title' => 'District Level Open Scholarship 2026–27', 'img' => 'assets/images/hero-campus.jpg'],
  ['title' => 'Subject Enrichment Test & Drawing Competition', 'img' => 'assets/images/ims12.jpg'],
  ['title' => 'Up to 100% Tuition Fee Waiver', 'img' => 'assets/images/ims14.jpg'],
];
?>

<!-- Latest News Ticker (Upgraded Scrolling Style) -->
<div class="bg-[#0B2A4A] text-white border-b border-white/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center gap-4 py-2 overflow-hidden">
    <span class="bg-amber-400 text-[#0B2A4A] text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shrink-0 shadow-sm">📢 Latest News</span>
    <div class="overflow-hidden whitespace-nowrap flex-1">
      <div class="animate-marquee text-xs sm:text-sm font-medium text-blue-50">
        <span class="mx-6"><?php echo htmlspecialchars($schPage['ticker'] ?? 'District Level Open Scholarship 2026-27 is Live! • Drawing Competition Registrations Open • Up to 100% Tuition Fee Waiver'); ?></span>
        <span class="mx-6"><?php echo htmlspecialchars($schPage['ticker'] ?? 'District Level Open Scholarship 2026-27 is Live! • Drawing Competition Registrations Open • Up to 100% Tuition Fee Waiver'); ?></span>
      </div>
    </div>
  </div>
</div>

<!-- Full-Width Auto-Scrolling Scholarship Hero Banner Slider (Upgraded Overlay & CTA) -->
<section class="relative w-full h-[380px] sm:h-[460px] lg:h-[520px] overflow-hidden bg-slate-900">
  <?php foreach ($schBanners as $bi => $bn): ?>
    <div class="sch-banner-slide absolute inset-0 transition-opacity duration-700 <?php echo $bi === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'; ?>">
      <img src="<?php echo htmlspecialchars($bn['img'] ?? 'assets/images/hero-campus.jpg'); ?>" alt="<?php echo htmlspecialchars($bn['title'] ?? ''); ?>" class="w-full h-full object-cover object-center" />
      <div class="absolute inset-0 bg-gradient-to-r from-[#070B5E]/90 via-[#070B5E]/55 to-transparent"></div>
      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
        <div class="max-w-xl text-white space-y-4">
          <span class="inline-flex items-center gap-2 bg-amber-400/20 border border-amber-300/40 text-amber-300 text-xs font-bold uppercase tracking-widest px-3.5 py-1.5 rounded-full backdrop-blur-sm">
            🎓 Open Scholarship • 2026–27
          </span>
          <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight drop-shadow">
            <?php echo htmlspecialchars($bn['title'] ?? 'District Level Open Scholarship 2026–27'); ?>
          </h1>
          <p class="text-xs sm:text-base text-blue-100/90 leading-relaxed">
            Win up to <strong>100% Tuition Fee Waiver</strong>, Cash Prizes &amp; Merit Certificates across Medical, Non-Medical, Commerce, Arts &amp; Drawing Competition.
          </p>
          <div class="flex flex-wrap gap-3 pt-2">
            <a href="#schGrid" class="bg-amber-400 hover:bg-amber-500 text-[#0B2A4A] font-extrabold text-xs sm:text-sm px-6 py-3 rounded-full shadow-lg transition">
              Explore Scholarships →
            </a>
            <a href="#website-tour" class="bg-white/15 hover:bg-white/25 backdrop-blur-sm border border-white/30 text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-full transition">
              ▶ Watch Tour
            </a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (count($schBanners) > 1): ?>
    <button type="button" onclick="moveSchBanner(-1)" class="hidden sm:flex absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-amber-400 hover:text-[#0B2A4A] text-white backdrop-blur-md border border-white/25 items-center justify-center text-xl transition">‹</button>
    <button type="button" onclick="moveSchBanner(1)" class="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-amber-400 hover:text-[#0B2A4A] text-white backdrop-blur-md border border-white/25 items-center justify-center text-xl transition">›</button>
    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex gap-2">
      <?php foreach ($schBanners as $bi => $_): ?>
        <button type="button" onclick="goSchBanner(<?php echo $bi; ?>)" class="sch-banner-dot h-2.5 rounded-full transition-all <?php echo $bi === 0 ? 'w-8 bg-amber-400' : 'w-2.5 bg-white/50'; ?>"></button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Full-Width Search Hero Banner (Scholarlify Style - Image 1) -->
<section class="relative w-full py-20 sm:py-24 overflow-hidden bg-slate-900">
  <img src="assets/images/ims1.jpg" alt="Scholarships 2026" class="absolute inset-0 w-full h-full object-cover opacity-35" />
  <div class="absolute inset-0 bg-gradient-to-b from-slate-900/75 via-slate-900/65 to-slate-900/80"></div>
  <div class="relative z-10 max-w-3xl mx-auto px-4 sm:px-6 text-center text-white space-y-5">
    <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
      Scholarships 2026<br>for Deserving Students
    </h2>
    <p class="text-base sm:text-lg font-bold text-amber-300">Your Scholarship, Simplified.</p>
    <p class="text-sm sm:text-base text-slate-200 leading-relaxed max-w-2xl mx-auto">
      Discover verified district-level scholarships at Saraswati Shiksha Sansthan based on your class, stream, gender, and eligibility. Explore Medical, Non-Medical, Commerce, Arts &amp; Drawing competitions.
    </p>
    <div class="max-w-xl mx-auto pt-2">
      <div class="relative flex items-center bg-white rounded-full shadow-2xl overflow-hidden">
        <input id="heroQuickSearch" type="text" placeholder="Search scholarships by name, class, stream or category..." class="w-full pl-6 pr-12 py-3.5 text-sm text-slate-800 focus:outline-none" onkeydown="if(event.key==='Enter'){ runHeroSearch(); }" />
        <button type="button" onclick="runHeroSearch()" class="absolute right-4 text-blue-600 text-lg hover:scale-110 transition">🔍</button>
      </div>
    </div>
    <div class="flex flex-col items-center gap-3 pt-2">
      <button type="button" onclick="runHeroSearch()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-full shadow-lg transition text-sm">
        Find Scholarships →
      </button>
      <a href="#website-tour" class="text-xs sm:text-sm font-semibold text-white/90 hover:text-amber-300 underline underline-offset-4 transition">
        ▶ Watch how it works
      </a>
    </div>
  </div>
</section>

<main class="bg-[#F8FAFC] min-h-screen py-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Page Title Banner with Video -->
    <div class="mb-10 bg-gradient-to-r from-[#0B2A4A] via-[#123B66] to-[#1D4ED8] rounded-3xl p-6 sm:p-10 text-white shadow-xl grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-7">
        <span class="inline-block bg-amber-400/20 border border-amber-300/30 text-amber-300 text-[11px] font-bold uppercase tracking-widest px-3.5 py-1 rounded-full mb-3">
          <?php echo htmlspecialchars($schPage['hero_badge'] ?? 'Academic Session 2026–27 • Sonepat'); ?>
        </span>
        <h1 class="text-2xl sm:text-4xl font-bold tracking-tight leading-snug">
          <?php echo htmlspecialchars($schPage['hero_title'] ?? 'Scholarship List 2026: District Level Open Scholarships'); ?>
        </h1>
        <p class="text-slate-200 text-sm sm:text-base mt-2.5">
          <?php echo htmlspecialchars($schPage['hero_subtitle'] ?? 'Browse all scholarships, Subject Enrichment Tests & Drawing Competitions at Saraswati Shiksha Sansthan Sr. Sec. School, Sonepat.'); ?>
        </p>
      </div>
      <div class="lg:col-span-5">
        <div class="rounded-2xl overflow-hidden border border-white/20 shadow-xl bg-black">
          <video src="assets/videos/Home%20page%20video.mp4" autoplay muted loop playsinline controls class="w-full h-52 sm:h-60 object-cover"></video>
        </div>
      </div>
    </div>

    <!-- Website Tour Section (Scholarlify Style - Image 2 with Video Player) -->
    <section id="website-tour" class="mb-12 bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-5 space-y-5">
        <span class="text-xs font-bold uppercase tracking-widest text-blue-600">WEBSITE TOUR</span>
        <h2 class="text-2xl sm:text-4xl font-bold text-[#0F172A] leading-tight">
          <?php echo htmlspecialchars($schPage['tour_title'] ?? 'See How Saraswati Scholarship Works'); ?>
        </h2>
        <p class="text-sm text-slate-600 leading-relaxed">
          <?php echo htmlspecialchars($schPage['tour_subtitle'] ?? 'New here? This short tour shows you how to discover, check eligibility, and apply online step by step.'); ?>
        </p>
        <div class="space-y-3.5 pt-1">
          <div class="flex items-center gap-3"><span class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold shadow-sm">🔍</span><span class="text-sm font-semibold text-slate-800">Find scholarships that suit you</span></div>
          <div class="flex items-center gap-3"><span class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold shadow-sm">✓</span><span class="text-sm font-semibold text-slate-800">Check the eligibility criteria</span></div>
          <div class="flex items-center gap-3"><span class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold shadow-sm">➤</span><span class="text-sm font-semibold text-slate-800">Apply online with Razorpay</span></div>
        </div>
      </div>
      <div class="lg:col-span-7 space-y-4">
        <div class="rounded-2xl overflow-hidden shadow-xl border border-slate-200 bg-slate-900">
          <video src="assets/videos/Home%20page%20video.mp4" controls preload="metadata" class="w-full h-64 sm:h-80 object-cover"></video>
          <div class="bg-[#0B2A4A] text-white px-5 py-3 flex items-center justify-between text-xs sm:text-sm font-bold">
            <span>Saraswati Scholarship Website Tour</span>
            <span class="text-amber-300">2026–27</span>
          </div>
        </div>
        <div class="flex justify-end">
          <a href="#schGrid" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-full text-sm shadow transition">Find Scholarships →</a>
        </div>
      </div>
    </section>

    <!-- Main 2-Column Layout: Left Filters + Right Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

      <!-- Left Sidebar: Filters -->
      <aside class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sticky top-24">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
          <div class="flex items-center gap-2 font-bold text-[#0F172A] text-base">
            <span>▽</span> Filters
          </div>
          <button type="button" onclick="resetFilters()" class="text-xs font-semibold text-blue-600 hover:underline">Reset</button>
        </div>

        <!-- Filter: Class -->
        <div class="py-3.5 border-b border-slate-100">
          <button type="button" onclick="toggleFilter('f-class')" class="w-full flex items-center justify-between text-sm font-semibold text-slate-800">
            <span>Class</span><span class="text-slate-400">⌄</span>
          </button>
          <div id="f-class" class="mt-3 space-y-2 max-h-44 overflow-y-auto pr-1 text-xs text-slate-700">
            <?php foreach (['Class 5','Class 6','Class 8','Class 10','Class 11','Class 12'] as $cl): ?>
              <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" class="flt-class rounded border-slate-300" value="<?php echo $cl; ?>" onchange="applyFilters()" />
                <span><?php echo $cl; ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Filter: Gender -->
        <div class="py-3.5 border-b border-slate-100">
          <button type="button" onclick="toggleFilter('f-gender')" class="w-full flex items-center justify-between text-sm font-semibold text-slate-800">
            <span>Gender</span><span class="text-slate-400">⌄</span>
          </button>
          <div id="f-gender" class="mt-3 space-y-2 text-xs text-slate-700">
            <?php foreach (['All','Female','Male'] as $g): ?>
              <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" class="flt-gender rounded border-slate-300" value="<?php echo $g; ?>" onchange="applyFilters()" />
                <span><?php echo $g; ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Filter: State -->
        <div class="py-3.5 border-b border-slate-100">
          <button type="button" onclick="toggleFilter('f-state')" class="w-full flex items-center justify-between text-sm font-semibold text-slate-800">
            <span>State</span><span class="text-slate-400">⌄</span>
          </button>
          <div id="f-state" class="mt-3 space-y-2 text-xs text-slate-700">
            <?php foreach (['Haryana','Delhi NCR','All India'] as $st): ?>
              <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" class="flt-state rounded border-slate-300" value="<?php echo $st; ?>" onchange="applyFilters()" />
                <span><?php echo $st; ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Filter: Status -->
        <div class="py-3.5 border-b border-slate-100">
          <button type="button" onclick="toggleFilter('f-status')" class="w-full flex items-center justify-between text-sm font-semibold text-slate-800">
            <span>Status</span><span class="text-slate-400">⌄</span>
          </button>
          <div id="f-status" class="mt-3 space-y-2 text-xs text-slate-700">
            <?php foreach (['Live','Always'] as $stt): ?>
              <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" class="flt-status rounded border-slate-300" value="<?php echo $stt; ?>" onchange="applyFilters()" />
                <span><?php echo $stt; ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Filter: Scholarship Year -->
        <div class="pt-3.5">
          <button type="button" onclick="toggleFilter('f-year')" class="w-full flex items-center justify-between text-sm font-semibold text-slate-800">
            <span>Scholarship Year</span><span class="text-slate-400">⌄</span>
          </button>
          <div id="f-year" class="mt-3 space-y-2 text-xs text-slate-700">
            <?php foreach (['2026-27','2025-26'] as $yr): ?>
              <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" class="flt-year rounded border-slate-300" value="<?php echo $yr; ?>" onchange="applyFilters()" />
                <span><?php echo $yr; ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
      </aside>

      <!-- Right Content: Search + Cards -->
      <div class="lg:col-span-9 space-y-6">

        <!-- Filter Scholarships by Your Eligibility Box -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
          <h2 class="text-lg font-bold text-[#0F172A]">Filter Scholarships by Your Eligibility</h2>
          <p class="text-xs sm:text-sm text-slate-500 mt-1 mb-4">
            Choose your class, gender, state, or search below to see scholarships that match your profile. Results update automatically.
          </p>
          <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
              <span class="absolute left-3.5 top-3 text-slate-400 text-sm">🔍</span>
              <input id="schSearch" type="text" oninput="applyFilters()" placeholder="Search scholarships..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500" />
            </div>
            <div class="flex items-center gap-2">
              <span class="text-xs text-slate-500 whitespace-nowrap">Sort by</span>
              <select id="schSort" onchange="applyFilters()" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none">
                <option value="default">Recommended</option>
                <option value="title">Name (A-Z)</option>
                <option value="fee_low">Fee (Low to High)</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Count -->
        <div class="text-sm text-slate-600 font-medium">
          <span id="schCount"><?php echo count($scholarships); ?></span> scholarships found
        </div>

        <!-- 3-Column Scholarship Cards Grid -->
        <div id="schGrid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
          <?php foreach ($scholarships as $s): ?>
            <?php
              $isLive = strtolower($s['status'] ?? 'Live') === 'live';
              $badgeCls = $isLive ? 'bg-emerald-600 text-white' : 'bg-blue-600 text-white';
            ?>
            <div class="sch-card group bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl hover:border-blue-400 hover:-translate-y-1.5 transition-all duration-300 flex flex-col"
                 data-title="<?php echo htmlspecialchars(strtolower($s['title'] ?? '')); ?>"
                 data-class="<?php echo htmlspecialchars($s['class'] ?? ''); ?>"
                 data-gender="<?php echo htmlspecialchars($s['gender'] ?? 'All'); ?>"
                 data-state="<?php echo htmlspecialchars($s['state'] ?? 'Haryana'); ?>"
                 data-status="<?php echo htmlspecialchars($s['status'] ?? 'Live'); ?>"
                 data-year="<?php echo htmlspecialchars($s['year'] ?? '2026-27'); ?>"
                 data-fee="<?php echo intval($s['fee'] ?? 200); ?>">
              <a href="scholarship-details.php?id=<?php echo urlencode($s['id'] ?? ''); ?>" class="block relative h-40 bg-slate-100 overflow-hidden">
                <img src="<?php echo htmlspecialchars($s['img'] ?? 'assets/images/ims12.jpg'); ?>" alt="<?php echo htmlspecialchars($s['title'] ?? ''); ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                <span class="absolute top-3 right-3 text-[11px] font-bold px-2.5 py-0.5 rounded-full shadow <?php echo $badgeCls; ?>">
                  <?php echo htmlspecialchars($s['status'] ?? 'Live'); ?> <?php echo $isLive ? '•' : ''; ?>
                </span>
              </a>
              <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                <div>
                  <h3 class="text-base font-bold text-[#0F172A] leading-snug mb-3">
                    <a href="scholarship-details.php?id=<?php echo urlencode($s['id'] ?? ''); ?>" class="hover:text-blue-600 transition">
                      <?php echo htmlspecialchars($s['title'] ?? ''); ?>
                    </a>
                  </h3>
                  <div class="space-y-1.5 text-xs text-slate-600">
                    <p class="flex items-start gap-2"><span>🏅</span><span><?php echo htmlspecialchars($s['award'] ?? ''); ?></span></p>
                    <p class="flex items-start gap-2"><span>🎓</span><span><?php echo htmlspecialchars($s['eligibility'] ?? ''); ?></span></p>
                  </div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                  <span class="text-slate-500 flex items-center gap-1">📅 <?php echo htmlspecialchars($s['deadline'] ?? ''); ?></span>
                  <button type="button"
                          onclick="openApplyModal(<?php echo htmlspecialchars(json_encode($s['title'] ?? 'Scholarship')); ?>, <?php echo intval($s['fee'] ?? 200); ?>)"
                          class="bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white font-bold px-3.5 py-1.5 rounded-full transition">
                    Apply Now →
                  </button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Scholarship Categories Section (Upgraded Styling) -->
    <section class="mt-20">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-3">
        <div>
          <span class="text-xs font-bold uppercase tracking-widest text-blue-600">Explore By Track</span>
          <h2 class="text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">Scholarship Categories</h2>
        </div>
        <p class="text-xs sm:text-sm text-slate-500 max-w-md">Choose from academic streams, girl-child merit schemes, or creative district-level competitions.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="group bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
          <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition">🔬</div>
          <h3 class="font-bold text-[#0F172A] text-base mb-2">Medical &amp; Non-Medical</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">District Level Open Scholarship / Subject Enrichment Test for PCB &amp; PCM aspirants.</p>
        </div>
        <div class="group bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
          <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition">📊</div>
          <h3 class="font-bold text-[#0F172A] text-base mb-2">Commerce &amp; Arts</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Merit-based scholarships for Accountancy, Business Studies, Economics &amp; Humanities students.</p>
        </div>
        <div class="group bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
          <div class="w-11 h-11 rounded-xl bg-pink-50 text-pink-700 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition">🌟</div>
          <h3 class="font-bold text-[#0F172A] text-base mb-2">Scholarships for Girls</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Special merit programmes designed to support and empower girl students across Sonepat.</p>
        </div>
        <div class="group bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
          <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition">🎨</div>
          <h3 class="font-bold text-[#0F172A] text-base mb-2">Drawing Competition</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">District Level Open Drawing Competition with cash prizes, trophies, and certificates.</p>
        </div>
        <div class="group bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
          <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition">📝</div>
          <h3 class="font-bold text-[#0F172A] text-base mb-2">Subject Enrichment Test</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Evaluate conceptual clarity and win up to 100% tuition fee waiver for 2026-27.</p>
        </div>
        <div class="group bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
          <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition">📞</div>
          <h3 class="font-bold text-[#0F172A] text-base mb-2">School Helpline</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Murthal Road, Sonepat - 131001 (HR) • Call: 8222960965, 9255521868</p>
        </div>
      </div>
    </section>

    <!-- New Section 1: Scholarship Rewards & Benefits -->
    <section class="mt-20 bg-gradient-to-br from-[#0B2A4A] to-[#123B66] rounded-3xl p-8 sm:p-12 text-white shadow-xl">
      <div class="text-center max-w-2xl mx-auto mb-10">
        <span class="inline-block bg-amber-400/20 text-amber-300 text-xs font-bold uppercase tracking-widest px-3.5 py-1 rounded-full mb-3">Why Participate?</span>
        <h2 class="text-2xl sm:text-3xl font-bold">Rewards, Waivers &amp; Recognition</h2>
        <p class="text-slate-300 text-sm mt-2">Every participating student receives a certificate, while top rankers unlock major tuition waivers and cash awards.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-6 text-center">
          <div class="text-3xl mb-3">🏆</div>
          <p class="text-2xl font-extrabold text-amber-300">Up to 100%</p>
          <p class="text-sm font-semibold mt-1">Tuition Fee Waiver</p>
          <p class="text-xs text-slate-300 mt-1">For top district merit rankers across streams</p>
        </div>
        <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-6 text-center">
          <div class="text-3xl mb-3">💰</div>
          <p class="text-2xl font-extrabold text-amber-300">Cash Prizes</p>
          <p class="text-sm font-semibold mt-1">&amp; Merit Trophies</p>
          <p class="text-xs text-slate-300 mt-1">Awarded in both Scholarship &amp; Drawing tests</p>
        </div>
        <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-6 text-center">
          <div class="text-3xl mb-3">📜</div>
          <p class="text-2xl font-extrabold text-amber-300">100%</p>
          <p class="text-sm font-semibold mt-1">Certificates</p>
          <p class="text-xs text-slate-300 mt-1">Official participation certificate for every student</p>
        </div>
        <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-6 text-center">
          <div class="text-3xl mb-3">🎯</div>
          <p class="text-2xl font-extrabold text-amber-300">Free</p>
          <p class="text-sm font-semibold mt-1">Career Counselling</p>
          <p class="text-xs text-slate-300 mt-1">Stream selection &amp; CBSE board mentorship</p>
        </div>
      </div>
    </section>

    <!-- New Section 2: How to Apply & Exam Process -->
    <section class="mt-20">
      <div class="text-center max-w-2xl mx-auto mb-10">
        <span class="text-xs font-bold uppercase tracking-widest text-blue-600">Simple 4-Step Process</span>
        <h2 class="text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">How to Apply &amp; Appear for the Test</h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm relative">
          <span class="w-9 h-9 rounded-full bg-blue-600 text-white font-bold text-sm flex items-center justify-center mb-4">1</span>
          <h3 class="font-bold text-[#0F172A] mb-1.5">Choose Scholarship</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Filter by your class or stream and click <strong>Apply Now</strong> on any live scholarship card.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm relative">
          <span class="w-9 h-9 rounded-full bg-blue-600 text-white font-bold text-sm flex items-center justify-center mb-4">2</span>
          <h3 class="font-bold text-[#0F172A] mb-1.5">Fill Student Details</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Enter student name, father's name, phone number, current school, and preferred stream.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm relative">
          <span class="w-9 h-9 rounded-full bg-amber-500 text-white font-bold text-sm flex items-center justify-center mb-4">3</span>
          <h3 class="font-bold text-[#0F172A] mb-1.5">Pay via Razorpay</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Complete the registration fee securely via UPI, QR, Cards, or NetBanking.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm relative">
          <span class="w-9 h-9 rounded-full bg-emerald-600 text-white font-bold text-sm flex items-center justify-center mb-4">4</span>
          <h3 class="font-bold text-[#0F172A] mb-1.5">Appear at Campus</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Save your Registration ID and appear at Murthal Road, Sonepat campus on the test date.</p>
        </div>
      </div>
    </section>

    <!-- Scholar Stories Section (Scholarlify Blue Gradient Style) -->
    <section class="mt-20 bg-gradient-to-r from-[#0A3463] via-[#12529C] to-[#1D63ED] rounded-3xl p-8 sm:p-12 text-white shadow-xl">
      <div class="text-center max-w-2xl mx-auto mb-10">
        <h2 class="text-2xl sm:text-4xl font-bold">Scholar Stories</h2>
        <p class="text-blue-100 text-sm mt-2">Hear from students who earned their scholarship at Saraswati Shiksha Sansthan.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($schStories as $st): ?>
          <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl overflow-hidden flex flex-col sm:flex-row sm:h-52 shadow-lg">
            <img src="<?php echo htmlspecialchars($st['img'] ?? 'assets/images/ims12.jpg'); ?>" alt="<?php echo htmlspecialchars($st['name'] ?? ''); ?>" class="w-full sm:w-36 h-44 sm:h-full object-cover object-top shrink-0" />
            <div class="p-4 flex flex-col justify-between flex-1 min-w-0">
              <div>
                <h3 class="font-bold text-base text-white truncate"><?php echo htmlspecialchars($st['name'] ?? ''); ?></h3>
                <p class="text-xs italic text-blue-200 mb-2 truncate"><?php echo htmlspecialchars($st['subtitle'] ?? ''); ?></p>
                <p class="text-xs text-blue-50 leading-relaxed line-clamp-3"><?php echo htmlspecialchars($st['quote'] ?? ''); ?></p>
              </div>
              <button type="button"
                      onclick='openStoryModal(<?php echo json_encode($st, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                      class="mt-3 text-left text-xs font-bold text-white hover:text-amber-300 transition inline-flex items-center gap-1">
                View Story →
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Scholar Story Modal -->
    <div id="storyModal" class="hidden fixed inset-0 z-50 bg-black/65 backdrop-blur-sm flex items-center justify-center p-4">
      <div class="bg-white rounded-3xl max-w-3xl w-full h-[520px] max-h-[85vh] overflow-hidden shadow-2xl flex flex-col md:flex-row relative">
        <button type="button" onclick="closeStoryModal()" class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">✕</button>
        <div class="md:w-5/12 shrink-0 bg-gradient-to-b from-[#0A3463] to-[#1D63ED] p-6 sm:p-8 text-white flex flex-col items-center justify-center text-center">
          <img id="storyModalImg" src="" alt="" class="w-44 h-48 object-cover object-center rounded-2xl border-2 border-white/30 shadow-lg mb-4 bg-white/10" />
          <span class="text-[10px] font-bold uppercase tracking-widest text-blue-200">Scholar Story</span>
          <h3 id="storyModalName" class="text-2xl font-bold mt-1"></h3>
          <span id="storyModalSub" class="mt-2 inline-block bg-white/15 text-xs font-semibold px-3 py-1 rounded-full"></span>
        </div>
        <div class="md:w-7/12 flex-1 min-h-0 p-6 sm:p-8 pr-10 overflow-y-auto">
          <div class="text-4xl text-blue-200 font-serif leading-none mb-3">“</div>
          <p id="storyModalQuote" class="text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line"></p>
        </div>
      </div>
    </div>

    <!-- FAQ Section (Scholarlify style) -->
    <section class="mt-20 bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-sm">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-4">
          <span class="text-xs font-bold uppercase tracking-widest text-blue-600">GOT QUESTIONS?</span>
          <h2 class="text-3xl font-bold text-[#0F172A] mt-2">Frequently Asked Questions</h2>
          <p class="text-sm text-slate-500 mt-2">Still unsure about something? <a href="contact.php" class="text-blue-600 font-semibold hover:underline">Contact us</a>.</p>
        </div>
        <div class="lg:col-span-8 divide-y divide-slate-200">
          <?php
          $faqs = [
            ['How often is the scholarship list updated?', 'Our scholarship and competition list is updated regularly for the 2026-27 academic session by the school administration.'],
            ['Can I filter scholarships by my class and gender?', 'Yes, use the Filters sidebar on the left to filter by Class, Gender, State, Status, and Scholarship Year.'],
            ['How do I pay the registration fee?', 'Click "Apply Now" on any scholarship card, fill in your details, and pay securely online using Razorpay (UPI, Cards, NetBanking).'],
            ['Where is the examination venue?', 'Saraswati Shiksha Sansthan Sr. Sec. School, Murthal Road, Sonepat - 131001 (HR).'],
          ];
          foreach ($faqs as $idx => $fq):
          ?>
            <div class="py-4">
              <button type="button" onclick="toggleFaq(<?php echo $idx; ?>)" class="w-full flex items-center justify-between text-left font-semibold text-[#0F172A] text-base">
                <span><?php echo $fq[0]; ?></span>
                <span class="text-xl text-slate-400">+</span>
              </button>
              <p id="faq-<?php echo $idx; ?>" class="hidden text-sm text-slate-600 mt-2 leading-relaxed"><?php echo $fq[1]; ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </div>
</main>

<!-- Apply & Razorpay Modal -->
<div id="applyModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
    <button type="button" onclick="closeApplyModal()" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">✕</button>
    <h3 id="modalSchTitle" class="text-xl font-bold text-[#0F172A] pr-8">Apply for Scholarship</h3>
    <p class="text-xs text-slate-500 mt-1 mb-5">Registration Fee: <strong id="modalSchFeeText">₹200</strong> (Razorpay Secure Checkout)</p>

    <div id="schSuccessBox" class="hidden mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs"></div>
    <div id="schErrorBox" class="hidden mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs"></div>

    <form id="scholarshipForm" class="space-y-3.5">
      <input type="hidden" name="competition" id="modalCompetition" value="" />
      <input type="hidden" name="amount" id="modalAmount" value="200" />
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <input type="text" name="student_name" required placeholder="Student Name *" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
        <input type="text" name="father_name" required placeholder="Father's Name *" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <input type="tel" name="phone" required placeholder="Phone Number *" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
        <input type="email" name="email" placeholder="Email Address" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <select name="stream" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
          <option value="Medical">Medical</option>
          <option value="Non-Medical">Non-Medical</option>
          <option value="Commerce">Commerce</option>
          <option value="Arts">Arts</option>
          <option value="Drawing">Drawing Competition</option>
        </select>
        <input type="text" name="school_name" placeholder="Current School Name" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
      </div>
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow transition text-sm">
        Pay &amp; Confirm Registration
      </button>
    </form>

    <!-- QR Payment Step (shown when Razorpay live key is not yet set) -->
    <div id="qrPaymentStep" class="hidden text-center space-y-4">
      <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 inline-block mx-auto">
        <img id="qrCodeImg" src="" alt="Scan QR to Pay" class="w-44 h-44 mx-auto rounded-lg" />
      </div>
      <p class="text-xs text-slate-600">
        Scan this QR with any UPI App (GPay, PhonePe, Paytm) to pay <strong id="qrAmountText" class="text-[#0F172A]">₹200</strong>.
      </p>
      <input type="text" id="qrUtrInput" placeholder="Enter UPI Transaction / UTR ID (optional)" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs text-center" />
      <div class="flex gap-2">
        <button type="button" onclick="backToForm()" class="w-1/3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2.5 rounded-xl text-xs">← Back</button>
        <button type="button" onclick="confirmQrPayment()" class="w-2/3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-xs shadow">✓ Payment Done — Confirm</button>
      </div>
    </div>
  </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
const RAZORPAY_KEY = <?php echo json_encode($razorpayKeyId); ?>;
const UPI_ID = <?php echo json_encode($upiId); ?>;
let pendingPayload = null;

function toggleFilter(id) {
  document.getElementById(id).classList.toggle('hidden');
}
function toggleFaq(idx) {
  document.getElementById('faq-' + idx).classList.toggle('hidden');
}
function resetFilters() {
  document.querySelectorAll('aside input[type="checkbox"]').forEach(cb => cb.checked = false);
  document.getElementById('schSearch').value = '';
  document.getElementById('schSort').value = 'default';
  applyFilters();
}
function getChecked(cls) {
  return Array.from(document.querySelectorAll('.' + cls + ':checked')).map(cb => cb.value);
}
function applyFilters() {
  const q = document.getElementById('schSearch').value.trim().toLowerCase();
  const classes = getChecked('flt-class');
  const genders = getChecked('flt-gender');
  const states = getChecked('flt-state');
  const statuses = getChecked('flt-status');
  const years = getChecked('flt-year');
  const sort = document.getElementById('schSort').value;

  const grid = document.getElementById('schGrid');
  const cards = Array.from(grid.querySelectorAll('.sch-card'));
  let visible = [];

  cards.forEach(card => {
    const okQ = !q || card.dataset.title.includes(q);
    const okC = !classes.length || classes.includes(card.dataset.class);
    const okG = !genders.length || genders.includes(card.dataset.gender) || card.dataset.gender === 'All';
    const okSt = !states.length || states.includes(card.dataset.state);
    const okStatus = !statuses.length || statuses.includes(card.dataset.status);
    const okYr = !years.length || years.includes(card.dataset.year);

    if (okQ && okC && okG && okSt && okStatus && okYr) {
      card.classList.remove('hidden');
      visible.push(card);
    } else {
      card.classList.add('hidden');
    }
  });

  if (sort === 'title') {
    visible.sort((a, b) => a.dataset.title.localeCompare(b.dataset.title));
  } else if (sort === 'fee_low') {
    visible.sort((a, b) => Number(a.dataset.fee) - Number(b.dataset.fee));
  }
  visible.forEach(c => grid.appendChild(c));
  document.getElementById('schCount').textContent = visible.length;
}

function openApplyModal(title, fee) {
  document.getElementById('modalSchTitle').textContent = title;
  document.getElementById('modalSchFeeText').textContent = '₹' + fee;
  document.getElementById('modalCompetition').value = title;
  document.getElementById('modalAmount').value = fee;
  document.getElementById('schSuccessBox').classList.add('hidden');
  document.getElementById('schErrorBox').classList.add('hidden');
  document.getElementById('scholarshipForm').classList.remove('hidden');
  document.getElementById('qrPaymentStep').classList.add('hidden');
  document.getElementById('applyModal').classList.remove('hidden');
}
function closeApplyModal() {
  document.getElementById('applyModal').classList.add('hidden');
}
function openStoryModal(st) {
  document.getElementById('storyModalImg').src = st.img || 'assets/images/ims12.jpg';
  document.getElementById('storyModalName').textContent = st.name || '';
  document.getElementById('storyModalSub').textContent = st.subtitle || '';
  document.getElementById('storyModalQuote').textContent = st.quote || '';
  document.getElementById('storyModal').classList.remove('hidden');
}
function closeStoryModal() {
  document.getElementById('storyModal').classList.add('hidden');
}
function runHeroSearch() {
  const val = document.getElementById('heroQuickSearch').value.trim();
  document.getElementById('schSearch').value = val;
  applyFilters();
  document.getElementById('schGrid').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Scholarship Hero Banner Auto-Slider
const schBannerSlides = document.querySelectorAll('.sch-banner-slide');
const schBannerDots = document.querySelectorAll('.sch-banner-dot');
let schBannerIdx = 0;
function goSchBanner(n) {
  if (!schBannerSlides.length) return;
  schBannerIdx = (n + schBannerSlides.length) % schBannerSlides.length;
  schBannerSlides.forEach((s, i) => {
    s.classList.toggle('opacity-100', i === schBannerIdx);
    s.classList.toggle('z-10', i === schBannerIdx);
    s.classList.toggle('opacity-0', i !== schBannerIdx);
    s.classList.toggle('z-0', i !== schBannerIdx);
  });
  schBannerDots.forEach((d, i) => {
    d.classList.toggle('w-7', i === schBannerIdx);
    d.classList.toggle('bg-white', i === schBannerIdx);
    d.classList.toggle('w-2.5', i !== schBannerIdx);
    d.classList.toggle('bg-white/50', i !== schBannerIdx);
  });
}
function moveSchBanner(step) { goSchBanner(schBannerIdx + step); }
if (schBannerSlides.length > 1) { setInterval(() => moveSchBanner(1), 4000); }
function backToForm() {
  document.getElementById('qrPaymentStep').classList.add('hidden');
  document.getElementById('scholarshipForm').classList.remove('hidden');
}
function confirmQrPayment() {
  if (!pendingPayload) return;
  const utr = document.getElementById('qrUtrInput').value.trim();
  const payId = utr ? ('UPI_' + utr) : ('QR_PAID_' + Date.now());
  saveRegistration(pendingPayload, payId);
}

function saveRegistration(payload, paymentId) {
  const errBox = document.getElementById('schErrorBox');
  const okBox = document.getElementById('schSuccessBox');
  payload.razorpay_payment_id = paymentId || '';
  fetch('api/scholarship-register.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  })
  .then(r => r.json())
  .then(res => {
    if (res.success) {
      document.getElementById('qrPaymentStep').classList.add('hidden');
      document.getElementById('scholarshipForm').classList.remove('hidden');
      okBox.innerHTML = '<strong>Registration Confirmed!</strong> ID: <strong>' + res.registration_id + '</strong> | Payment: <strong>' + (paymentId || 'Confirmed') + '</strong>';
      okBox.classList.remove('hidden');
      document.getElementById('scholarshipForm').reset();
      pendingPayload = null;
    } else {
      errBox.textContent = res.message || 'Could not save registration.';
      errBox.classList.remove('hidden');
    }
  })
  .catch(() => {
    errBox.textContent = 'Network error while saving registration.';
    errBox.classList.remove('hidden');
  });
}

document.getElementById('scholarshipForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const form = e.target;
  const errBox = document.getElementById('schErrorBox');
  const okBox = document.getElementById('schSuccessBox');
  errBox.classList.add('hidden');
  okBox.classList.add('hidden');

  const fee = Number(form.amount.value || 200);
  const payload = {
    student_name: form.student_name.value.trim(),
    father_name: form.father_name.value.trim(),
    phone: form.phone.value.trim(),
    email: form.email.value.trim(),
    competition: form.competition.value,
    stream: form.stream.value,
    school_name: form.school_name.value.trim(),
    amount: fee
  };
  pendingPayload = payload;

  if (!RAZORPAY_KEY || RAZORPAY_KEY.includes('YOUR_KEY_HERE') || typeof Razorpay === 'undefined') {
    errBox.textContent = 'Razorpay API Key is not configured. Please set razorpay_key_id in data/site_data.json.';
    errBox.classList.remove('hidden');
    return;
  }

  const rzp = new Razorpay({
    key: RAZORPAY_KEY,
    amount: fee * 100,
    currency: 'INR',
    name: 'Saraswati Shiksha Sansthan',
    description: payload.competition,
    prefill: { name: payload.student_name, email: payload.email, contact: payload.phone },
    theme: { color: '#2563EB' },
    handler: function(response) { saveRegistration(payload, response.razorpay_payment_id); }
  });
  rzp.open();
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
