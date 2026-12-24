<?php
$pageTitle = 'Saraswati Shiksha Sansthan Sr. Sec. School | Sonipat, Haryana';
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Slider (Dual-Photo Animated Carousel) -->
<style>
  @keyframes heroPopIn {
    0% { opacity: 0; transform: scale(0.72) rotate(-2deg); }
    100% { opacity: 1; transform: scale(1) rotate(0deg); }
  }
  @keyframes heroSlideRight {
    0% { opacity: 0; transform: translateX(85px) scale(0.95); }
    100% { opacity: 1; transform: translateX(0) scale(1); }
  }
  @keyframes heroSlideUp {
    0% { opacity: 0; transform: translateY(70px) scale(0.92); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
  }
  .hero-anim-pop { animation: heroPopIn 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
  .hero-anim-right { animation: heroSlideRight 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
  .hero-anim-up { animation: heroSlideUp 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
</style>
<section class="relative h-[500px] sm:h-[580px] lg:h-[650px] w-full overflow-hidden bg-slate-900">
  <?php foreach ($heroSlides as $i => $slide): ?>
    <div class="hero-slide absolute inset-0 transition-all duration-1000 ease-in-out <?php echo $i === 0 ? 'opacity-100 scale-105' : 'opacity-0 scale-100 pointer-events-none'; ?>">
      <img src="<?php echo $slide['url']; ?>" alt="<?php echo $slide['caption']; ?>" class="w-full h-full object-cover" />
      <div class="absolute inset-0 bg-gradient-to-r from-[#081C34]/90 via-[#0B2A4A]/65 to-[#081C34]/35"></div>
    </div>
  <?php endforeach; ?>

  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
    <div class="max-w-2xl text-white">
      <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm border border-white/25 rounded-full px-4 py-1.5 text-xs sm:text-sm font-semibold text-amber-300 mb-5">
        <?php echo htmlspecialchars($siteData['heroBadge'] ?? ('CBSE Affiliated (No. ' . $schoolInfo['affiliationNo'] . ') • Est. 1987')); ?>
      </div>
      <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-4 drop-shadow">
        <?php echo htmlspecialchars($siteData['heroTitle'] ?? $schoolInfo['name']); ?>
      </h1>
      <p id="heroCaption" class="text-base sm:text-lg text-slate-100 leading-relaxed mb-7 drop-shadow-sm">
        <?php echo htmlspecialchars($siteData['heroSubtitle'] ?? 'Modern Smart Classrooms — Nurturing excellence from Playschool to Class XII on a lush 4+ acre campus in Sonipat.'); ?>
      </p>
      <div class="flex flex-wrap gap-4">
        <a href="admissions.php" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-[#0B2A4A] font-bold px-6 py-3.5 rounded-xl shadow-lg transition">Apply for Admission →</a>
        <a href="contact.php" class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 backdrop-blur-sm border border-white/30 text-white font-semibold px-6 py-3.5 rounded-xl transition">Schedule a Campus Visit</a>
      </div>
    </div>
  </div>

  <button onclick="changeSlide(-1)" class="hidden sm:flex absolute left-5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-amber-400 text-white hover:text-[#0B2A4A] backdrop-blur-md border border-white/25 items-center justify-center transition-all duration-300" aria-label="Previous">‹</button>
  <button onclick="changeSlide(1)" class="hidden sm:flex absolute right-5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-amber-400 text-white hover:text-[#0B2A4A] backdrop-blur-md border border-white/25 items-center justify-center transition-all duration-300" aria-label="Next">›</button>

  <!-- Slide Dots -->
  <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
    <?php foreach ($heroSlides as $i => $_): ?>
      <button onclick="goToSlide(<?php echo $i; ?>)" class="hero-dot h-2.5 rounded-full transition-all duration-300 <?php echo $i === 0 ? 'w-8 bg-amber-400' : 'w-2.5 bg-white/60 hover:bg-white'; ?>" aria-label="Slide <?php echo $i + 1; ?>"></button>
    <?php endforeach; ?>
  </div>

  <!-- Glassmorphic Quick Highlight Pill -->
  <div class="hidden lg:flex items-center gap-4 absolute bottom-6 right-6 z-20 bg-white/15 backdrop-blur-md border border-white/25 text-white px-5 py-2.5 rounded-full text-xs font-semibold shadow-xl">
    <span>🏆 38+ Years Legacy</span>
    <span class="text-white/40">|</span>
    <span>🌿 4+ Acres Campus</span>
    <span class="text-white/40">|</span>
    <span>🎓 100% Board Results</span>
  </div>
</section>

<script>
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.hero-dot');
  const captions = <?php echo json_encode(array_column($heroSlides, 'caption')); ?>;
  const slideUrls = <?php echo json_encode(array_column($heroSlides, 'url')); ?>;
  const floatAnims = ['hero-anim-pop', 'hero-anim-right', 'hero-anim-up'];
  let cur = 0;

  function goToSlide(next) {
    slides[cur].classList.remove('opacity-100', 'scale-105', 'hero-anim-pop', 'hero-anim-right', 'hero-anim-up');
    slides[cur].classList.add('opacity-0', 'scale-100', 'pointer-events-none');
    dots[cur].classList.remove('w-8', 'bg-amber-400');
    dots[cur].classList.add('w-2.5', 'bg-white/60');

    cur = (next + slides.length) % slides.length;
    void slides[cur].offsetWidth;
    slides[cur].classList.add(floatAnims[cur % floatAnims.length]);
    slides[cur].classList.remove('opacity-0', 'scale-100', 'pointer-events-none');
    slides[cur].classList.add('opacity-100', 'scale-105');
    dots[cur].classList.remove('w-2.5', 'bg-white/60');
    dots[cur].classList.add('w-8', 'bg-amber-400');

    document.getElementById('heroCaption').textContent = captions[cur] + ' — Nurturing excellence from Playschool to Class XII on a lush 4+ acre campus in Sonipat.';
  }

  function changeSlide(dir) { goToSlide(cur + dir); }
  setInterval(() => changeSlide(1), 4500);
</script>

<!-- Welcome Section (matching disedge.ac.in) -->
<section class="py-16 lg:py-24 bg-white overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
      <!-- Left: Overlapping Swiper Sliders + Circular Badge -->
      <div class="relative pb-12 sm:pb-16">
        <div class="w-4/5 rounded-2xl overflow-hidden shadow-lg border border-slate-100">
          <div class="swiper welcomeSwiper1 h-64 sm:h-80">
            <div class="swiper-wrapper">
              <?php
              $wSlides1 = [
                $homeSections['welcomeImg1'] ?? 'assets/images/ims1.jpg',
                'assets/images/hero-campus.jpg',
                'assets/images/ims12.jpg',
                'assets/images/ims15.jpg',
              ];
              foreach ($wSlides1 as $ws): ?>
                <div class="swiper-slide">
                  <img src="<?php echo htmlspecialchars($ws); ?>" alt="Saraswati Shiksha Sansthan Campus" class="w-full h-full object-cover object-top" />
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <div class="w-3/5 ml-auto -mt-20 sm:-mt-28 relative z-10 rounded-2xl overflow-hidden shadow-2xl border-4 border-white bg-white">
          <div class="swiper welcomeSwiper2 h-48 sm:h-60">
            <div class="swiper-wrapper">
              <?php
              $wSlides2 = [
                $homeSections['welcomeImg2'] ?? 'assets/images/ims14.jpg',
                'assets/images/ims13.jpg',
                'assets/images/Sports.jpg',
                'assets/images/school-team.jpg',
              ];
              foreach ($wSlides2 as $ws): ?>
                <div class="swiper-slide">
                  <img src="<?php echo htmlspecialchars($ws); ?>" alt="Students at Saraswati Shiksha Sansthan" class="w-full h-full object-cover object-top" />
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <!-- Circular Amber Badge -->
        <a
          href="about.php"
          class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-20 w-28 h-28 sm:w-32 sm:h-32 rounded-full bg-amber-500 hover:bg-amber-600 text-white shadow-xl flex flex-col items-center justify-center text-center p-3 border-4 border-white transition-transform duration-300 hover:scale-105"
        >
          <span class="text-[10px] font-bold uppercase tracking-wider leading-tight">Saraswati</span>
          <span class="text-lg font-extrabold my-0.5">↗</span>
          <span class="text-[10px] font-bold uppercase tracking-wider leading-tight">Estd. 1987</span>
        </a>
      </div>

      <!-- Right: Welcome Text + Outlined EST. 1987 -->
      <div class="space-y-6">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-emerald-800 tracking-tight">
          <?php echo htmlspecialchars($homeSections['welcomeTitle']); ?>
        </h2>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
          <?php echo htmlspecialchars($homeSections['welcomeText']); ?>
        </p>
        <div
          class="text-5xl sm:text-6xl lg:text-7xl font-black tracking-widest select-none"
          style="-webkit-text-stroke: 1.5px #047857; color: transparent;"
        >
          EST. 1987
        </div>
        <div>
          <a
            href="about.php"
            class="inline-flex items-center gap-2 text-emerald-800 hover:text-amber-600 font-bold text-base border-b-2 border-emerald-800 hover:border-amber-600 pb-1 transition"
          >
            Know More About Us <span>↗</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4 Pillars Section (matching disedge.ac.in) -->
<section class="bg-gradient-to-br from-[#062C24] via-[#0A3D31] to-[#062C24] py-16 px-4 sm:px-6 lg:px-8">
  <div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl p-8 sm:p-12">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 items-center">
        <!-- Pillar 1 -->
        <div class="flex flex-col items-center text-center">
          <h3 class="text-base font-bold text-[#0B2A4A]">The Mirror Within</h3>
          <p class="text-xs italic text-slate-500 mb-4">"To know is to grow"</p>
          <div class="relative w-36 h-36 rounded-full border-2 border-dashed border-slate-300 flex items-center justify-center overflow-hidden">
            <div class="absolute bottom-0 inset-x-0 h-1/2 bg-blue-700"></div>
            <div class="relative z-10 w-20 h-20 rounded-full bg-blue-700 text-white font-bold text-sm flex items-center justify-center shadow-md border-4 border-white">Pillar 1</div>
          </div>
        </div>

        <!-- Pillar 2 -->
        <div class="flex flex-col items-center text-center">
          <div class="relative w-36 h-36 rounded-full border-2 border-dashed border-slate-300 flex items-center justify-center overflow-hidden mb-4">
            <div class="absolute top-0 inset-x-0 h-1/2 bg-amber-500"></div>
            <div class="relative z-10 w-20 h-20 rounded-full bg-amber-500 text-white font-bold text-sm flex items-center justify-center shadow-md border-4 border-white">Pillar 2</div>
          </div>
          <h3 class="text-base font-bold text-[#0B2A4A]">The Light of Understanding</h3>
          <p class="text-xs italic text-slate-500 mt-1">"Awareness deepens into wisdom."</p>
        </div>

        <!-- Pillar 3 -->
        <div class="flex flex-col items-center text-center">
          <h3 class="text-base font-bold text-[#0B2A4A]">The Circle of Respect</h3>
          <p class="text-xs italic text-slate-500 mb-4">"Boundaries are bridges of mutual respect."</p>
          <div class="relative w-36 h-36 rounded-full border-2 border-dashed border-slate-300 flex items-center justify-center overflow-hidden">
            <div class="absolute bottom-0 inset-x-0 h-1/2 bg-emerald-900"></div>
            <div class="relative z-10 w-20 h-20 rounded-full bg-emerald-900 text-white font-bold text-sm flex items-center justify-center shadow-md border-4 border-white">Pillar 3</div>
          </div>
        </div>

        <!-- Pillar 4 -->
        <div class="flex flex-col items-center text-center">
          <div class="relative w-36 h-36 rounded-full border-2 border-dashed border-slate-300 flex items-center justify-center overflow-hidden mb-4">
            <div class="absolute top-0 inset-x-0 h-1/2 bg-orange-600"></div>
            <div class="relative z-10 w-20 h-20 rounded-full bg-orange-600 text-white font-bold text-sm flex items-center justify-center shadow-md border-4 border-white">Pillar 4</div>
          </div>
          <h3 class="text-base font-bold text-[#0B2A4A]">The Courage to Act</h3>
          <p class="text-xs italic text-slate-500 mt-1">"From awareness to action."</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- The Saraswati Advantage Section (Royal Blue Auto-Slider Design) -->
<section class="py-16 lg:py-24 bg-[#070B5E] text-white overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end mb-12">
      <div class="lg:col-span-6">
        <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-sky-300 mb-3">
          <span class="w-8 h-[1.5px] bg-sky-400"></span>
          <span>THE JOURNEY</span>
        </div>
        <h2 class="text-3xl sm:text-5xl font-bold leading-tight">
          The <?php echo $schoolInfo['shortName']; ?> Advantage
        </h2>
      </div>
      <div class="lg:col-span-6 lg:pl-12">
        <p class="text-sm sm:text-base text-blue-100/85 leading-relaxed max-w-md">
          Each pillar of our CBSE curriculum prepares students for the next milestone, all the way from Playschool to Class XII.
        </p>
      </div>
    </div>

    <?php
    $advMeta = [
      ['code' => '01', 'sub' => 'SMART LEARNING • PLAYSCHOOL–XII', 'desc' => 'Interactive digital boards, experiential labs, and inquiry-based lessons that build deep conceptual clarity and curiosity.', 'tags' => 'SMART CLASSES • LABS • CONCEPTUAL CLARITY'],
      ['code' => '02', 'sub' => 'MENTORSHIP • 1:30 RATIO', 'desc' => 'Dedicated, caring CBSE educators who guide every child personally, nurturing academic confidence and strong character.', 'tags' => 'EXPERT FACULTY • PERSONAL MENTORING • CARE'],
      ['code' => '03', 'sub' => '4+ ACRES • MODERN CAMPUS', 'desc' => 'Spacious ventilated classrooms, Physics/Chemistry/Biology & Computer labs, library, and expansive sports playgrounds.', 'tags' => 'SCIENCE LABS • LIBRARY • SPORTS ARENA'],
      ['code' => '04', 'sub' => 'HOLISTIC GROWTH • SANSKAR', 'desc' => 'Balancing academics with yoga, performing arts, leadership clubs, and timeless Indian values for confident global citizens.', 'tags' => 'YOGA • CO-CURRICULAR • LEADERSHIP'],
    ];
    $advantages = $siteData['advantageCards'] ?? [
      ['title' => 'Innovative Teaching Methodology', 'img' => 'assets/images/ims14.jpg'],
      ['title' => 'Experienced & Caring Faculty', 'img' => 'assets/images/ims15.jpg'],
      ['title' => 'State-Of-The-Art Infrastructure', 'img' => 'assets/images/ims1.jpg'],
      ['title' => 'Focus On Life Skills & Values', 'img' => 'assets/images/ims12.jpg'],
    ];
    ?>

    <div class="swiper advantageJourneySwiper">
      <div class="swiper-wrapper">
        <?php foreach ($advantages as $idx => $adv):
          $m = $advMeta[$idx % count($advMeta)];
        ?>
          <div class="swiper-slide h-auto">
            <div class="relative h-full bg-white/[0.04] border border-white/15 rounded-2xl p-6 sm:p-7 flex flex-col sm:flex-row gap-6 justify-between overflow-hidden hover:border-sky-400/50 transition-all duration-300">
              <div class="flex-1 flex flex-col justify-between relative z-10">
                <div>
                  <div class="text-5xl font-extrabold text-white/[0.06] leading-none select-none mb-1"><?php echo $m['code']; ?></div>
                  <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-sky-300 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>
                    <span><?php echo $m['sub']; ?></span>
                  </div>
                  <h3 class="text-xl sm:text-2xl font-bold text-white leading-snug mb-3">
                    <?php echo htmlspecialchars($adv['title']); ?>
                  </h3>
                  <p class="text-xs sm:text-sm text-blue-100/80 leading-relaxed">
                    <?php echo $m['desc']; ?>
                  </p>
                </div>
                <p class="text-[10px] font-semibold uppercase tracking-wider text-blue-200/65 mt-6 pt-3 border-t border-white/10">
                  <?php echo $m['tags']; ?>
                </p>
              </div>
              <div class="w-full sm:w-44 md:w-48 h-60 sm:h-72 shrink-0 rounded-xl overflow-hidden shadow-lg border border-white/10">
                <img src="<?php echo htmlspecialchars($adv['img']); ?>" alt="<?php echo htmlspecialchars($adv['title']); ?>" class="w-full h-full object-cover object-top" />
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Bottom Center Prev / Next Arrows -->
    <div class="flex items-center justify-center gap-3 mt-10">
      <button type="button" class="adv-prev w-10 h-10 rounded-full border border-white/25 hover:bg-white hover:text-[#070B5E] text-white flex items-center justify-center transition">←</button>
      <button type="button" class="adv-next w-10 h-10 rounded-full border border-white/25 hover:bg-white hover:text-[#070B5E] text-white flex items-center justify-center transition">→</button>
    </div>
  </div>
</section>

<!-- Stats Bar -->
<section class="bg-white border-b">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
      <?php foreach ($stats as $s): ?>
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
          <div class="text-2xl sm:text-3xl font-extrabold text-[#0B2545]"><?php echo $s['value']; ?></div>
          <div class="text-xs sm:text-sm font-medium text-slate-500 mt-1"><?php echo $s['label']; ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Best School Upto XII Section (Upgraded Design) -->
<section class="py-20 bg-gradient-to-br from-slate-50 via-white to-blue-50/50 border-b border-slate-200/80">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
    <!-- Left Elevated School Profile Card -->
    <div class="lg:col-span-5 group bg-white rounded-3xl border border-slate-200/90 shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
      <div class="h-52 overflow-hidden relative">
        <img src="<?php echo htmlspecialchars($homeSections['bestSchoolImg'] ?? 'assets/images/ims1.jpg'); ?>" alt="Saraswati S-7" class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105" />
        <div class="absolute inset-0 bg-gradient-to-t from-[#0B2A4A]/70 via-transparent to-transparent"></div>
        <span class="absolute top-4 left-4 bg-amber-400 text-[#0B2A4A] text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow">
          CBSE Affiliated • Est. 1987
        </span>
      </div>
      <div class="p-6 sm:p-7 space-y-4">
        <div class="flex items-center gap-3.5">
          <div class="w-12 h-12 rounded-2xl bg-slate-50 border border-slate-200 p-1.5 flex items-center justify-center shrink-0">
            <img src="assets/logo.png" alt="S-7 Logo" class="h-full w-auto object-contain" />
          </div>
          <div>
            <h3 class="font-bold text-[#0B2A4A] text-base leading-snug">Saraswati Shiksha Sansthan Sr. Sec. School Sonipat - S-7</h3>
            <p class="text-xs text-slate-500 mt-0.5">1.8K+ Followers • +91 82229 60965</p>
          </div>
        </div>
        <div class="grid grid-cols-1 gap-2 text-xs text-slate-600 bg-slate-50 rounded-2xl p-3.5 border border-slate-100">
          <p class="flex items-center gap-2"><span class="text-emerald-600 font-bold">✓</span><span>Classes PP1 to 12th (All CBSE Streams)</span></p>
          <p class="flex items-center gap-2"><span class="text-emerald-600 font-bold">✓</span><span>Experienced &amp; Dedicated Faculty (1:30 Ratio)</span></p>
          <p class="flex items-center gap-2"><span class="text-emerald-600 font-bold">✓</span><span>Smart Classrooms, Science Labs &amp; Rich Library</span></p>
        </div>
        <a href="admissions.php" class="block text-center bg-gradient-to-r from-[#0B2A4A] to-blue-700 hover:from-blue-700 hover:to-[#0B2A4A] text-white font-bold text-sm py-3 rounded-xl shadow-md transition">
          Admissions Open 2026–27 →
        </a>
      </div>
    </div>

    <!-- Right Content & Stream Cards -->
    <div class="lg:col-span-7 space-y-6">
      <div class="inline-flex items-center gap-3 text-xs font-bold text-teal-700 uppercase tracking-widest bg-teal-50 border border-teal-200 px-3.5 py-1.5 rounded-full">
        <span>About Us</span>
        <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
        <span>Senior Secondary Excellence</span>
      </div>
      <h2 class="text-3xl sm:text-5xl font-serif font-bold text-[#0B2A4A] leading-tight"><?php echo htmlspecialchars($homeSections['bestSchoolTitle']); ?></h2>
      <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
        <?php echo htmlspecialchars($homeSections['bestSchoolText']); ?>
      </p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-1">
        <?php
        $streams = [
          ['icon' => '🧬', 'name' => 'Science - Medical Stream', 'sub' => 'Physics, Chemistry & Biology'],
          ['icon' => '📐', 'name' => 'Science - Non-Medical Stream', 'sub' => 'Physics, Chemistry & Mathematics'],
          ['icon' => '📊', 'name' => 'Commerce Stream', 'sub' => 'Accountancy, Business & Economics'],
          ['icon' => '🌍', 'name' => 'Humanities Stream', 'sub' => 'History, Pol. Science & Languages'],
          ['icon' => '💻', 'name' => 'Skill Subjects', 'sub' => 'IT, AI & Practical Career Skills'],
        ];
        foreach ($streams as $str): ?>
          <div class="flex items-start gap-3 bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition">
            <span class="w-9 h-9 rounded-xl bg-amber-50 text-lg flex items-center justify-center shrink-0"><?php echo $str['icon']; ?></span>
            <div>
              <p class="text-sm font-bold text-[#0B2A4A]"><?php echo $str['name']; ?></p>
              <p class="text-xs text-slate-500 mt-0.5"><?php echo $str['sub']; ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="flex flex-wrap gap-3 pt-2">
        <a href="academics.php" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-[#0B2A4A] font-bold text-sm px-6 py-3 rounded-xl shadow transition">Explore Academics →</a>
        <a href="book-tour.php" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-300 text-[#0B2A4A] font-bold text-sm px-6 py-3 rounded-xl transition">Book a Campus Tour</a>
      </div>
    </div>
  </div>
</section>

<!-- Awards & Recognitions: School Excellence Award -->
<section class="py-16 bg-white border-b border-slate-200/80">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
    <div class="lg:col-span-4 space-y-4">
      <div class="flex items-center gap-3 text-xs font-bold text-teal-700 uppercase tracking-widest">
        <span>Awards &amp; Recognitions</span>
        <span class="h-0.5 w-10 bg-teal-600"></span>
      </div>
      <h2 class="text-3xl sm:text-4xl font-serif font-bold text-[#0B2A4A] leading-tight">
        <?php echo htmlspecialchars($homeSections['awardTitle']); ?>
      </h2>
      <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
        <?php echo htmlspecialchars($homeSections['awardText']); ?>
      </p>
    </div>

    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
      <div class="group rounded-2xl overflow-hidden shadow-md border border-slate-200 bg-slate-50 p-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
        <img src="<?php echo htmlspecialchars($homeSections['awardImg1'] ?? 'assets/images/ims1.jpg'); ?>" alt="School Excellence Award Ceremony" class="w-full h-72 object-cover rounded-xl transition-transform duration-500 group-hover:scale-105" />
      </div>
      <div class="group rounded-2xl overflow-hidden shadow-md border border-slate-200 bg-slate-50 p-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
        <img src="<?php echo htmlspecialchars($homeSections['awardImg2'] ?? 'assets/images/ims12.jpg'); ?>" alt="School Excellence Award Trophy" class="w-full h-72 object-cover rounded-xl transition-transform duration-500 group-hover:scale-105" />
      </div>
    </div>
  </div>
</section>

<!-- About & Notices -->
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <div class="lg:col-span-2 space-y-5">
      <div class="text-amber-600 font-semibold text-sm uppercase tracking-wider">About Our Institution</div>
      <h2 class="text-3xl font-bold text-[#0B2545]">Shaping Future Leaders Since 1987</h2>
      <p class="text-slate-600 leading-relaxed">
        <?php echo $schoolInfo['name']; ?>, an initiative of the <?php echo $schoolInfo['trust']; ?>, stands as a premier co-educational CBSE institution in Sonipat, Haryana.
      </p>
      <a href="about.php" class="inline-flex items-center gap-1.5 text-[#0B2545] font-bold hover:text-amber-600 transition">Read More About Us →</a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
      <h3 class="text-lg font-bold text-[#0B2545] mb-4">Notice Board</h3>
      <div class="space-y-4">
        <?php foreach ($notices as $n): ?>
          <div class="border-b border-slate-100 last:border-0 pb-3 last:pb-0">
            <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
              <span class="font-semibold text-amber-600"><?php echo $n['category']; ?></span>
              <span><?php echo $n['date']; ?></span>
            </div>
            <h4 class="text-sm font-semibold text-slate-800"><?php echo $n['title']; ?></h4>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Academic Stages -->
<section class="bg-slate-50 py-16 border-t border-slate-200/80">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <h2 class="text-3xl font-bold text-[#0B2545]">Learning Stages</h2>
      <p class="text-slate-600 mt-2">Structured, age-appropriate CBSE education designed to build curiosity, skill, and character.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php foreach ($academicStages as $idx => $st): ?>
        <div class="group bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col justify-between transition-all duration-300 hover:-translate-y-2 hover:shadow-xl hover:border-amber-400">
          <div class="h-1.5 w-full bg-gradient-to-r <?php echo $st['badge']; ?>"></div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="inline-block text-xs font-bold text-white px-3 py-1 rounded-full bg-gradient-to-r <?php echo $st['badge']; ?>"><?php echo $st['grades']; ?></span>
                <span class="text-2xl font-black text-slate-200 group-hover:text-amber-300 transition">0<?php echo $idx + 1; ?></span>
              </div>
              <h3 class="text-xl font-bold text-[#0B2545] mb-2"><?php echo $st['title']; ?></h3>
              <p class="text-sm text-slate-600 leading-relaxed"><?php echo $st['description']; ?></p>
            </div>
            <div class="mt-5 pt-3 border-t border-slate-100">
              <a href="academics.php" class="text-xs font-bold text-emerald-700 group-hover:text-amber-600 inline-flex items-center gap-1 transition">
                Explore Wing <span>→</span>
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Top Achievers Section (Swiper Cube + Toppers Sliders) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<section class="py-20 bg-gradient-to-br from-amber-50/40 via-white to-slate-50 border-t border-slate-200/80 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
    <!-- Left Column: Heading + Class XII & Class X Topper Sliders -->
    <div class="lg:col-span-7 space-y-8">
      <div class="space-y-4">
        <span class="inline-flex items-center gap-2 bg-amber-100/80 border border-amber-300/60 text-amber-900 text-xs font-bold uppercase tracking-widest px-3.5 py-1.5 rounded-full">
          🏆 Board Exam Excellence • 100% Result
        </span>
        <h2 class="text-4xl sm:text-5xl font-serif font-extrabold text-[#0B2A4A] tracking-tight">Top Achievers</h2>
        <p class="text-slate-600 text-sm sm:text-base max-w-lg leading-relaxed">
          Celebrating the stellar academic performance and remarkable milestones of our students at Saraswati Shiksha Sansthan.
        </p>
        <a href="result.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-[#0B2A4A] font-extrabold text-xs sm:text-sm uppercase tracking-wider px-7 py-3.5 rounded-full shadow-lg transition">
          View All Toppers →
        </a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <!-- Class XII Toppers Slider -->
        <div class="bg-white rounded-3xl border border-slate-200/90 border-t-4 border-t-[#0B2A4A] shadow-md hover:shadow-xl transition-all duration-300 p-6 text-center">
          <h3 class="text-sm font-extrabold tracking-widest text-[#0B2A4A] uppercase mb-5">Class XII Toppers</h3>
          <div class="swiper topper12Swiper">
            <div class="swiper-wrapper">
              <?php
              $toppers12 = [
                ['rank' => '1st', 'name' => 'Aarav Sharma', 'score' => '98.4% • Science', 'img' => 'assets/images/ims12.jpg'],
                ['rank' => '2nd', 'name' => 'Priya Verma', 'score' => '97.2% • Commerce', 'img' => 'assets/images/ims14.jpg'],
                ['rank' => '3rd', 'name' => 'Rohan Malik', 'score' => '96.6% • Humanities', 'img' => 'assets/images/ims15.jpg'],
              ];
              foreach ($toppers12 as $t): ?>
                <div class="swiper-slide pb-2">
                  <div class="relative w-36 h-36 mx-auto mb-4">
                    <img src="<?php echo $t['img']; ?>" alt="<?php echo $t['name']; ?>" class="w-full h-full rounded-full object-cover object-top border-4 border-amber-200 shadow-lg" />
                    <span class="absolute top-1 right-1 w-10 h-10 rounded-full bg-rose-600 text-white text-xs font-extrabold flex items-center justify-center shadow-lg border-2 border-white">
                      <?php echo $t['rank']; ?>
                    </span>
                  </div>
                  <p class="font-bold text-[#0B2A4A] text-base"><?php echo $t['name']; ?></p>
                  <span class="inline-block mt-1.5 bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold px-3 py-0.5 rounded-full"><?php echo $t['score']; ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Class X Toppers Slider -->
        <div class="bg-white rounded-3xl border border-slate-200/90 border-t-4 border-t-amber-400 shadow-md hover:shadow-xl transition-all duration-300 p-6 text-center">
          <h3 class="text-sm font-extrabold tracking-widest text-[#0B2A4A] uppercase mb-5">Class X Toppers</h3>
          <div class="swiper topper10Swiper">
            <div class="swiper-wrapper">
              <?php
              $toppers10 = [
                ['rank' => '1st', 'name' => 'Ananya Gupta', 'score' => '98.8% • CBSE X', 'img' => 'assets/images/ims13.jpg'],
                ['rank' => '2nd', 'name' => 'Karan Deswal', 'score' => '97.6% • CBSE X', 'img' => 'assets/images/ims1.jpg'],
                ['rank' => '3rd', 'name' => 'Sneha Joon', 'score' => '96.8% • CBSE X', 'img' => 'assets/images/ims18.jpg'],
              ];
              foreach ($toppers10 as $t): ?>
                <div class="swiper-slide pb-2">
                  <div class="relative w-36 h-36 mx-auto mb-4">
                    <img src="<?php echo $t['img']; ?>" alt="<?php echo $t['name']; ?>" class="w-full h-full rounded-full object-cover object-top border-4 border-amber-200 shadow-lg" />
                    <span class="absolute top-1 right-1 w-10 h-10 rounded-full bg-rose-600 text-white text-xs font-extrabold flex items-center justify-center shadow-lg border-2 border-white">
                      <?php echo $t['rank']; ?>
                    </span>
                  </div>
                  <p class="font-bold text-[#0B2A4A] text-base"><?php echo $t['name']; ?></p>
                  <span class="inline-block mt-1.5 bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold px-3 py-0.5 rounded-full"><?php echo $t['score']; ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column: Big 3D Cube Effect Swiper -->
    <div class="lg:col-span-5 flex justify-center">
      <div class="swiper achieverCubeSwiper w-full max-w-md h-[420px] sm:h-[480px]">
        <div class="swiper-wrapper">
          <?php
          $cubePosters = [
            ['img' => $siteData['resultPage']['result12Img'] ?? 'assets/images/ims19.jpg', 'title' => 'Class XII Board Achievers'],
            ['img' => $siteData['resultPage']['result10Img'] ?? 'assets/images/ims18.jpg', 'title' => 'Class X Board Achievers'],
            ['img' => 'assets/images/ims1.jpg', 'title' => 'Academic & Co-Curricular Stars'],
          ];
          foreach ($cubePosters as $cp): ?>
            <div class="swiper-slide relative rounded-3xl overflow-hidden shadow-2xl bg-white border-4 border-white">
              <img src="<?php echo htmlspecialchars($cp['img']); ?>" alt="<?php echo htmlspecialchars($cp['title']); ?>" class="w-full h-full object-cover" />
              <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#0B2A4A]/90 via-[#0B2A4A]/40 to-transparent p-5 text-white">
                <span class="text-[10px] font-bold uppercase tracking-widest text-amber-300">Saraswati Pride</span>
                <p class="text-lg font-bold leading-snug"><?php echo htmlspecialchars($cp['title']); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof Swiper === 'undefined') return;
  new Swiper('.achieverCubeSwiper', {
    effect: 'cube',
    grabCursor: true,
    loop: true,
    autoplay: { delay: 3200, disableOnInteraction: false },
    cubeEffect: { shadow: true, slideShadows: true, shadowOffset: 20, shadowScale: 0.92 },
    pagination: { el: '.achieverCubeSwiper .swiper-pagination', clickable: true }
  });
  new Swiper('.topper12Swiper', {
    loop: true,
    autoplay: { delay: 2800, disableOnInteraction: false },
    speed: 650
  });
  new Swiper('.topper10Swiper', {
    loop: true,
    autoplay: { delay: 3100, disableOnInteraction: false },
    speed: 650
  });
  new Swiper('.welcomeSwiper1', {
    effect: 'fade',
    fadeEffect: { crossFade: true },
    loop: true,
    autoplay: { delay: 3000, disableOnInteraction: false },
    speed: 900
  });
  new Swiper('.welcomeSwiper2', {
    effect: 'flip',
    loop: true,
    autoplay: { delay: 3400, disableOnInteraction: false },
    speed: 850
  });
  new Swiper('.advantageJourneySwiper', {
    slidesPerView: 1,
    spaceBetween: 24,
    loop: true,
    autoplay: { delay: 3500, disableOnInteraction: false },
    speed: 750,
    navigation: { nextEl: '.adv-next', prevEl: '.adv-prev' },
    breakpoints: { 1024: { slidesPerView: 2 } }
  });
  new Swiper('.beyondBooksSwiper', {
    slidesPerView: 1,
    spaceBetween: 24,
    loop: true,
    autoplay: { delay: 3000, disableOnInteraction: false },
    speed: 700,
    navigation: { nextEl: '.bb-next', prevEl: '.bb-prev' },
    breakpoints: { 640: { slidesPerView: 2 }, 1024: { slidesPerView: 4 } }
  });
  new Swiper('.campusLifeSwiper', {
    slidesPerView: 1,
    spaceBetween: 24,
    loop: true,
    autoplay: { delay: 4000, disableOnInteraction: true },
    speed: 700,
    pagination: { el: '.campusLifeSwiper .swiper-pagination', clickable: true },
    navigation: { nextEl: '.cl-next', prevEl: '.cl-prev' },
    breakpoints: { 768: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
  });
  new Swiper('.campusInspireCubeSwiper', {
    effect: 'cube',
    grabCursor: true,
    loop: true,
    autoplay: { delay: 3200, disableOnInteraction: false },
    cubeEffect: { shadow: true, slideShadows: true, shadowOffset: 20, shadowScale: 0.92 },
    pagination: { el: '.campusInspireCubeSwiper .swiper-pagination', clickable: true }
  });
});
</script>

<!-- Academic Wings Interactive Scroll & Accordion Slider (DPS Sticky Scroll Style) -->
<section id="academicWingsTrack" class="relative w-full h-[380vh] bg-slate-950">
  <div id="academicWingsSection" class="sticky top-0 w-full h-screen min-h-[540px] max-h-[760px] overflow-hidden">
    <div class="flex flex-col md:flex-row h-full w-full">
    <?php
    $wings = [
      [
        'tab' => 'Senior Wing',
        'eyebrow' => 'GROW INTO GREATNESS',
        'title' => 'Where Challenge Meets Excellence',
        'desc' => 'Classes IX to XII — Focused CBSE board preparation across Medical, Non-Medical, Commerce & Humanities with modern labs and mentorship.',
        'img' => 'assets/images/ims1.jpg',
        'bg' => 'bg-[#0B2A4A]',
      ],
      [
        'tab' => 'Primary Wing',
        'eyebrow' => 'LEARN WITH CURIOSITY',
        'title' => 'Building Strong Foundations',
        'desc' => 'Classes I to VIII — Conceptual clarity in Languages, Mathematics, Science, Computer Lab, Sports, and Co-curricular leadership.',
        'img' => 'assets/images/ims14.jpg',
        'bg' => 'bg-[#081C34]',
      ],
      [
        'tab' => 'Pre-Primary Wing',
        'eyebrow' => 'DISCOVER THE DIFFERENCE',
        'title' => 'You Belong Here',
        'desc' => 'Playschool to KG — Joyful activity-based learning, phonics, storytelling, art, and caring early childhood educators.',
        'img' => 'assets/images/ims15.jpg',
        'bg' => 'bg-[#123B66]',
      ],
    ];
    foreach ($wings as $wi => $w):
    ?>
      <div class="wing-panel relative flex overflow-hidden cursor-pointer transition-all duration-1000 ease-in-out border-b md:border-b-0 md:border-r border-white/15 <?php echo $wi === 0 ? 'flex-[6]' : 'flex-[1]'; ?>"
           onclick="activateWing(<?php echo $wi; ?>)">
        <!-- Vertical Side Tab -->
        <div class="w-full md:w-20 shrink-0 <?php echo $w['bg']; ?> text-white flex items-center justify-center py-3 md:py-0 z-20 relative">
          <span class="font-serif font-extrabold text-lg sm:text-2xl tracking-wide md:[writing-mode:vertical-rl] md:rotate-180 whitespace-nowrap select-none">
            <?php echo $w['tab']; ?>
          </span>
        </div>
        <!-- Expanding Photo & Content -->
        <div class="wing-content relative flex-1 overflow-hidden <?php echo $wi === 0 ? 'opacity-100' : 'opacity-40'; ?> transition-opacity duration-500">
          <img src="<?php echo $w['img']; ?>" alt="<?php echo $w['tab']; ?>" class="w-full h-full object-cover object-center scale-105 transition-transform duration-700" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-black/20"></div>
          <div class="wing-text absolute bottom-8 left-6 right-6 sm:bottom-12 sm:left-10 sm:right-10 text-white max-w-xl transition-all duration-500 <?php echo $wi === 0 ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0 pointer-events-none'; ?>">
            <p class="text-xs sm:text-sm font-bold uppercase tracking-[0.2em] text-amber-300 mb-2"><?php echo $w['eyebrow']; ?></p>
            <h3 class="text-2xl sm:text-4xl lg:text-5xl font-serif font-extrabold leading-tight mb-3 drop-shadow"><?php echo $w['title']; ?></h3>
            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed mb-5"><?php echo $w['desc']; ?></p>
            <a href="academics.php" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-[#0B2A4A] font-bold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full shadow transition">
              Explore <?php echo $w['tab']; ?> →
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
  </div>
</section>
<script>
let activeWingIdx = 0;
function activateWing(idx) {
  const panels = document.querySelectorAll('#academicWingsSection .wing-panel');
  if (!panels.length) return;
  activeWingIdx = (idx + panels.length) % panels.length;
  panels.forEach((p, i) => {
    const isActive = i === activeWingIdx;
    p.classList.toggle('flex-[6]', isActive);
    p.classList.toggle('flex-[1]', !isActive);
    const content = p.querySelector('.wing-content');
    const txt = p.querySelector('.wing-text');
    if (content) {
      content.classList.toggle('opacity-100', isActive);
      content.classList.toggle('opacity-40', !isActive);
    }
    if (txt) {
      txt.classList.toggle('translate-y-0', isActive);
      txt.classList.toggle('opacity-100', isActive);
      txt.classList.toggle('translate-y-6', !isActive);
      txt.classList.toggle('opacity-0', !isActive);
      txt.classList.toggle('pointer-events-none', !isActive);
    }
  });
}
window.addEventListener('scroll', function() {
  const track = document.getElementById('academicWingsTrack');
  if (!track) return;
  const rect = track.getBoundingClientRect();
  const scrollable = track.offsetHeight - window.innerHeight;
  if (scrollable <= 0) return;
  if (rect.top <= 0 && rect.bottom >= window.innerHeight) {
    const progress = Math.min(0.999, Math.max(0, -rect.top / scrollable));
    const targetIdx = Math.floor(progress * 3);
    if (targetIdx !== activeWingIdx) {
      activateWing(targetIdx);
    }
  }
}, { passive: true });
</script>

<!-- Visit Our School Online (YouTube Video) -->
<section class="py-16 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="text-center mb-8">
    <div class="text-amber-600 font-semibold text-xs sm:text-sm uppercase tracking-wider mb-2">Virtual Campus Tour</div>
    <h2 class="text-3xl sm:text-4xl font-serif font-bold text-[#0B2545]">Visit our school online</h2>
  </div>
  <div class="rounded-2xl overflow-hidden shadow-2xl border border-slate-200 bg-black aspect-video">
    <iframe
      class="w-full h-full"
      src="https://www.youtube.com/embed/-VfSP0fd-Yc?rel=0"
      title="Saraswati Shiksha Sansthan Sr. Sec. School Sonipat Haryana"
      frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen>
    </iframe>
  </div>
</section>

<!-- Leadership -->
<section class="bg-slate-50 border-t border-slate-200/80 py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <h2 class="text-3xl font-bold text-[#0B2A4A]">Leadership &amp; Vision</h2>
      <p class="text-slate-600 mt-2">Guiding Saraswati Shiksha Sansthan towards excellence</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <?php foreach ($leadershipMessages as $msg): ?>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
          <div class="text-amber-600 text-xs font-bold uppercase tracking-wider mb-2"><?php echo $msg['role']; ?></div>
          <p class="text-slate-600 text-sm leading-relaxed italic mb-4">"<?php echo $msg['quote']; ?>"</p>
          <div class="text-xs font-bold text-[#0B2A4A]"><?php echo $msg['name']; ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 1. Academics That Build the Future -->
<section class="bg-[#E59A46] text-white py-16 lg:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
    <div class="lg:col-span-5 space-y-6">
      <h2 class="text-3xl sm:text-5xl font-serif font-bold leading-tight">Academics That Build the Future</h2>
      <a href="academics.php" class="inline-block text-sm font-bold border-b-2 border-white pb-1 hover:opacity-80 transition">Explore Academics ↗</a>
    </div>
    <div class="lg:col-span-7 space-y-6">
      <p class="text-base sm:text-lg text-white/95 leading-relaxed">
        Our CBSE academic programs from Playschool to Class XII are designed to foster analytical thinking, creativity, and real-world understanding, preparing students for board and competitive success.
      </p>
      <div class="rounded-2xl overflow-hidden shadow-xl">
        <img src="assets/images/ims25.jpg" alt="Academics at Saraswati" class="w-full h-64 sm:h-80 object-cover object-top" />
      </div>
    </div>
  </div>
</section>

<!-- 2. Learning Beyond Books (Swiper Auto-Slider) -->
<section class="py-20 bg-gradient-to-b from-white to-slate-50 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
      <div>
        <span class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-widest px-3.5 py-1 rounded-full mb-2">
          ✨ Holistic Growth
        </span>
        <h2 class="text-3xl sm:text-5xl font-serif font-bold text-emerald-800">Learning Beyond Books</h2>
      </div>
      <div class="flex items-center gap-2.5">
        <button type="button" class="bb-prev w-10 h-10 rounded-full border border-slate-300 hover:bg-emerald-800 hover:text-white hover:border-emerald-800 text-slate-700 flex items-center justify-center transition">←</button>
        <button type="button" class="bb-next w-10 h-10 rounded-full border border-slate-300 hover:bg-emerald-800 hover:text-white hover:border-emerald-800 text-slate-700 flex items-center justify-center transition">→</button>
      </div>
    </div>

    <div class="swiper beyondBooksSwiper pb-4">
      <div class="swiper-wrapper">
        <?php
        $beyond = [
          ['title' => 'Co-Curricular Activities', 'tag' => 'Creativity', 'desc' => 'Arts, rangoli, debates & clubs that spark imagination.', 'img' => 'assets/images/ims28.jpg'],
          ['title' => 'Sports & Fitness', 'tag' => 'Athletics', 'desc' => 'Outdoor & indoor sports under experienced coaches.', 'img' => 'assets/images/ims17.jpg'],
          ['title' => 'Music & Performing Arts', 'tag' => 'Stage & Culture', 'desc' => 'Vocal, dance, and cultural celebrations for confidence.', 'img' => 'assets/images/music.jpg'],
          ['title' => 'Leadership & Social Initiatives', 'tag' => 'Community', 'desc' => 'Student cabinet, yoga & value-based social drives.', 'img' => 'assets/images/ims32.jpg'],
          ['title' => 'Annual Sports & Yoga', 'tag' => 'Wellness', 'desc' => 'Mind-body balance, discipline, and team spirit.', 'img' => 'assets/images/Sports.jpg'],
          ['title' => 'Science & Model Exhibitions', 'tag' => 'Innovation', 'desc' => 'Hands-on projects and experiments beyond textbooks.', 'img' => 'assets/images/science-lab.jpg'],
        ];
        foreach ($beyond as $b): ?>
          <div class="swiper-slide h-auto">
            <a href="beyond-academic.php" class="group block h-full bg-white rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-emerald-400 hover:-translate-y-1.5 transition-all duration-300 overflow-hidden">
              <div class="relative h-56 overflow-hidden bg-slate-100">
                <img src="<?php echo $b['img']; ?>" alt="<?php echo $b['title']; ?>" class="w-full h-full object-cover object-top group-hover:scale-110 transition-transform duration-500" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                <span class="absolute top-3.5 left-3.5 bg-amber-400 text-[#0B2A4A] text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow">
                  <?php echo $b['tag']; ?>
                </span>
              </div>
              <div class="p-5">
                <h3 class="font-serif font-bold text-[#0B2A4A] text-lg group-hover:text-emerald-700 transition"><?php echo $b['title']; ?></h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed"><?php echo $b['desc']; ?></p>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- 3. A Campus Designed to Inspire -->
<section class="py-16 bg-slate-50 border-y border-slate-200/70">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
    <div class="space-y-6">
      <h2 class="text-4xl sm:text-5xl font-serif font-bold text-emerald-800 leading-tight">
        A Campus<br/>Designed<br/>to Inspire
      </h2>
      <p class="text-slate-600 leading-relaxed max-w-md">
        Spread across 4+ acres on Murthal Road, Sonipat, our campus blends modern smart classrooms, science &amp; computer labs, and expansive sports grounds for all-round development.
      </p>
      <a href="facilities.php" class="inline-block bg-[#E59A46] hover:bg-amber-600 text-white font-bold px-6 py-3 rounded-lg shadow transition">
        View Facilities ↗
      </a>
    </div>
    <div class="flex justify-center">
      <div class="swiper campusInspireCubeSwiper w-full max-w-lg h-80 sm:h-96">
        <div class="swiper-wrapper">
          <?php
          $campusCubeSlides = [
            ['img' => 'assets/images/saraswati-im1.jpg', 'title' => 'Saraswati Shiksha Sansthan Campus'],
            ['img' => 'assets/images/hero-campus.jpg', 'title' => '4+ Acres Green Campus'],
            ['img' => 'assets/images/ims1.jpg', 'title' => 'Academic Excellence & Achievers'],
            ['img' => 'assets/images/Sports.jpg', 'title' => 'Expansive Sports Grounds'],
          ];
          foreach ($campusCubeSlides as $cs): ?>
            <div class="swiper-slide relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white bg-white">
              <img src="<?php echo htmlspecialchars($cs['img']); ?>" alt="<?php echo htmlspecialchars($cs['title']); ?>" class="w-full h-full object-cover" />
              <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#0B2A4A]/85 via-[#0B2A4A]/35 to-transparent p-4 text-white">
                <p class="text-sm font-bold"><?php echo htmlspecialchars($cs['title']); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </div>
</section>

<!-- 4. What Our Community Says -->
<section class="bg-[#066839] text-white py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
    <div class="lg:col-span-5 space-y-4">
      <h2 class="text-3xl sm:text-4xl font-serif font-bold uppercase tracking-wide">What Our<br/>Community Says</h2>
      <p class="text-sm text-emerald-100 leading-relaxed">
        At <?php echo $schoolInfo['shortName']; ?>, every parent and student is a valued part of our learning family. Their words reflect the trust, growth, and values they experience every day.
      </p>
    </div>
    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
      <?php
      $parents = [
        ['name' => 'Mrs. Sunita Sharma', 'role' => 'Parent, Class VIII'],
        ['name' => 'Mr. Rajesh Verma', 'role' => 'Parent, Class X'],
        ['name' => 'Mrs. Kavita Dahiya', 'role' => 'Parent, Class V'],
      ];
      foreach ($parents as $p): ?>
        <div class="bg-white text-slate-800 rounded-2xl p-5 shadow-lg flex flex-col justify-between">
          <div>
            <div class="text-xs font-bold text-emerald-700 uppercase mb-2">Happy Parent</div>
            <p class="text-xs text-slate-600 italic leading-relaxed">"The teachers are deeply supportive and the discipline &amp; sanskar at Saraswati Shiksha Sansthan are unmatched in Sonipat."</p>
          </div>
          <div class="mt-4 pt-3 border-t border-slate-100">
            <div class="font-bold text-sm text-[#0B2A4A]"><?php echo $p['name']; ?></div>
            <div class="text-[11px] text-slate-500"><?php echo $p['role']; ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. Campus Life (Swiper Video Slider) -->
<section class="bg-[#E59A46] text-white py-16 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
      <div>
        <p class="text-sm max-w-xs text-white/95 mb-2">Building a vibrant community of creative, disciplined, and confident learners.</p>
        <h2 class="text-4xl sm:text-5xl font-serif font-bold">Campus Life</h2>
      </div>
      <div class="flex items-center gap-2.5">
        <button type="button" class="cl-prev w-10 h-10 rounded-full border border-white/50 hover:bg-white hover:text-[#0B2A4A] text-white flex items-center justify-center transition">←</button>
        <button type="button" class="cl-next w-10 h-10 rounded-full border border-white/50 hover:bg-white hover:text-[#0B2A4A] text-white flex items-center justify-center transition">→</button>
      </div>
    </div>
    <?php
    $campusVideos = [];
    if (is_dir(__DIR__ . '/assets/videos/')) {
      foreach (array_diff(scandir(__DIR__ . '/assets/videos/'), ['.', '..']) as $vf) {
        if (in_array(strtolower(pathinfo($vf, PATHINFO_EXTENSION)), ['mp4', 'webm', 'mov', 'ogg'])) {
          $campusVideos[] = 'assets/videos/' . rawurlencode($vf);
        }
      }
    }
    if (empty($campusVideos)) {
      $campusVideos = ['assets/videos/Home%20page%20video.mp4', 'assets/videos/Home%20page%20v2.mp4', 'assets/videos/frontvideo.mp4'];
    }
    ?>
    <div class="swiper campusLifeSwiper pb-10">
      <div class="swiper-wrapper">
        <?php foreach ($campusVideos as $cv): ?>
          <div class="swiper-slide">
            <div class="rounded-2xl overflow-hidden shadow-xl border-2 border-white/25 bg-black">
              <video src="<?php echo $cv; ?>" controls preload="metadata" class="h-64 w-full object-cover"></video>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>

<!-- 6. Student Experiences & Feedback -->
<section class="py-16 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10">
      <h2 class="text-3xl sm:text-4xl font-serif font-bold text-emerald-800">Student Experiences &amp; Feedback</h2>
      <p class="text-sm text-slate-500 mt-2">Hear directly from our students about their journey at <?php echo $schoolInfo['shortName']; ?></p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <?php
      $feedbacks = [
        ['text' => 'I am proud to be a student at Saraswati Shiksha Sansthan. The teachers are mentors who guide us in both board exams and co-curriculars.', 'author' => 'Ananya, Class XII'],
        ['text' => 'Our science labs and smart classrooms make every concept crystal clear. The school feels like a second home.', 'author' => 'Rohan, Class X'],
        ['text' => 'From morning yoga to inter-school sports, the school balances academics and personality development wonderfully.', 'author' => 'Diya, Class IX'],
      ];
      foreach ($feedbacks as $f): ?>
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
          <div class="text-amber-400 text-sm mb-3">★★★★★</div>
          <p class="text-sm text-slate-600 leading-relaxed mb-4">"<?php echo $f['text']; ?>"</p>
          <div class="text-xs font-bold text-[#0B2A4A]"><?php echo $f['author']; ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Social Media Community Section (Instagram + Facebook) -->
<section class="py-20 bg-white border-t border-slate-200/80">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">

    <!-- 1. Instagram Community Showcase -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      <div class="lg:col-span-5 space-y-5">
        <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-slate-500">
          <span class="w-8 h-[1.5px] bg-slate-400"></span>
          <span>LIFE AT SARASWATI</span>
        </div>
        <h2 class="text-4xl sm:text-5xl font-bold text-[#070B5E] leading-tight">
          A closer look at<br><span class="text-sky-600">our community.</span>
        </h2>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-md">
          Discover the ideas, achievements, celebrations, and everyday moments that bring our campus to life on Instagram.
        </p>
        <div class="pt-1">
          <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer"
             class="inline-flex items-center gap-2.5 bg-[#070B5E] hover:bg-pink-600 text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-xl shadow-lg transition-all duration-300">
            <span>📷</span>
            <span>Follow @saraswatisnp ↗</span>
          </a>
        </div>
        <p class="text-xs text-slate-400 italic">Stories from our classrooms and beyond.</p>
      </div>

      <div class="lg:col-span-7">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden max-w-xl lg:ml-auto">
          <!-- Top Bar -->
          <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-amber-400 via-pink-500 to-purple-600 p-0.5">
                <div class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden">
                  <img src="assets/logo.png" alt="Saraswati" class="w-6 h-6 object-contain" />
                </div>
              </div>
              <div>
                <p class="text-xs font-bold text-slate-800">@saraswatisnp</p>
                <p class="text-[11px] text-slate-500">Saraswati Shiksha Sansthan Sr. Sec. School</p>
              </div>
            </div>
            <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer"
               class="bg-sky-500 hover:bg-sky-600 text-white text-xs font-bold px-4 py-1.5 rounded-lg transition">
              Follow
            </a>
          </div>
          <!-- Profile Info -->
          <div class="flex items-center gap-5 px-6 py-5">
            <div class="w-20 h-20 rounded-full bg-gradient-to-tr from-amber-400 via-pink-500 to-purple-600 p-1 shrink-0">
              <div class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden">
                <img src="assets/logo.png" alt="S-7 Logo" class="w-12 h-12 object-contain" />
              </div>
            </div>
            <div>
              <h3 class="font-bold text-slate-900 text-base">saraswatisnp</h3>
              <p class="text-xs text-slate-500">Saraswati Shiksha Sansthan, Sonipat</p>
              <p class="text-xs text-slate-600 mt-1"><strong>2.5K+</strong> followers • <strong>120+</strong> posts</p>
            </div>
          </div>
          <!-- 6-Post Photo Grid -->
          <div class="grid grid-cols-3 gap-0.5 bg-slate-100">
            <?php
            $instaPosts = ['assets/images/hero-campus.jpg', 'assets/images/ims1.jpg', 'assets/images/Sports.jpg', 'assets/images/ims12.jpg', 'assets/images/ims14.jpg', 'assets/images/ims15.jpg'];
            foreach ($instaPosts as $ip): ?>
              <a href="gallery.php" class="group relative aspect-square overflow-hidden bg-slate-200">
                <img src="<?php echo $ip; ?>" alt="Instagram Post" class="w-full h-full object-cover object-top group-hover:scale-110 transition-transform duration-500" />
              </a>
            <?php endforeach; ?>
          </div>
          <div class="text-center py-3 border-t border-slate-100">
            <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-[#070B5E] hover:text-pink-600 transition">
              View all posts on Instagram ↗
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. Facebook Community Showcase -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center pt-8 border-t border-slate-100">
      <div class="lg:col-span-7 order-2 lg:order-1">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden max-w-xl">
          <!-- Facebook Cover Banner -->
          <div class="relative h-36 bg-[#1877F2] overflow-hidden">
            <img src="assets/images/hero-campus.jpg" alt="Facebook Cover" class="w-full h-full object-cover opacity-80" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
          </div>
          <!-- Profile Info -->
          <div class="px-6 pb-5">
            <div class="flex items-end justify-between -mt-10 relative z-10 mb-3">
              <div class="w-20 h-20 rounded-full bg-white p-1 shadow-lg border border-slate-200 flex items-center justify-center">
                <img src="assets/logo.png" alt="S-7 Logo" class="w-14 h-14 object-contain" />
              </div>
              <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer"
                 class="bg-[#1877F2] hover:bg-blue-700 text-white text-xs font-bold px-5 py-2 rounded-lg shadow transition">
                👍 Follow Page
              </a>
            </div>
            <h3 class="font-bold text-slate-900 text-base">Saraswati Shiksha Sansthan Sr. Sec. School Sonipat - S-7</h3>
            <p class="text-xs text-slate-500 mt-0.5"><strong>1.8K+</strong> Followers • School • Sonipat, Haryana</p>
            <p class="text-xs text-slate-600 mt-2">Official Facebook page for school events, CBSE results, annual functions, sports highlights &amp; parent updates.</p>
          </div>
          <!-- Recent Highlights Grid -->
          <div class="grid grid-cols-3 gap-0.5 bg-slate-100 border-t border-slate-100">
            <?php
            $fbPosts = ['assets/images/school-team.jpg', 'assets/images/science-lab.jpg', 'assets/images/ims13.jpg'];
            foreach ($fbPosts as $fp): ?>
              <a href="gallery.php" class="group relative aspect-video overflow-hidden bg-slate-200">
                <img src="<?php echo $fp; ?>" alt="Facebook Post" class="w-full h-full object-cover object-top group-hover:scale-110 transition-transform duration-500" />
              </a>
            <?php endforeach; ?>
          </div>
          <div class="text-center py-3 border-t border-slate-100">
            <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-[#1877F2] hover:underline transition">
              Visit Official Facebook Page ↗
            </a>
          </div>
        </div>
      </div>

      <div class="lg:col-span-5 order-1 lg:order-2 space-y-5">
        <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-blue-600">
          <span class="w-8 h-[1.5px] bg-blue-500"></span>
          <span>STAY CONNECTED</span>
        </div>
        <h2 class="text-4xl sm:text-5xl font-bold text-[#070B5E] leading-tight">
          Join us on<br><span class="text-[#1877F2]">Facebook.</span>
        </h2>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-md">
          Stay updated with daily school announcements, event photo albums, CBSE topper celebrations, and parent-teacher community highlights.
        </p>
        <div class="pt-1">
          <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer"
             class="inline-flex items-center gap-2.5 bg-[#1877F2] hover:bg-blue-700 text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-xl shadow-lg transition-all duration-300">
            <span>f</span>
            <span>Follow on Facebook ↗</span>
          </a>
        </div>
        <p class="text-xs text-slate-400 italic">Updates, events &amp; campus stories.</p>
      </div>
    </div>

  </div>
</section>

<!-- 7. Enquiries Now Open / Our Campus Banner (Royal Blue Overlay Style) -->
<section class="relative py-28 sm:py-32 bg-[#070B5E] text-white text-center overflow-hidden">
  <img src="assets/images/ims34.jpg" alt="Our Campus" class="absolute inset-0 w-full h-full object-cover opacity-30" />
  <div class="absolute inset-0 bg-[#070B5E]/70"></div>
  <div class="relative z-10 max-w-3xl mx-auto px-4 space-y-5">
    <p class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.25em] text-sky-300">OUR CAMPUS • ADMISSIONS 2026–27</p>
    <h2 class="text-3xl sm:text-5xl font-bold tracking-tight">Where curiosity lives.</h2>
    <p class="text-sm sm:text-base text-blue-100/90 leading-relaxed max-w-2xl mx-auto">
      Every space on our 4+ acre campus—from science labs and smart classrooms to studios, library, and playgrounds—is designed for learning through exploration, experimentation, and practice.
    </p>
    <div class="flex flex-wrap justify-center gap-4 pt-3">
      <a href="facilities.php" class="inline-block border border-white/60 hover:bg-white hover:text-[#070B5E] text-white font-bold text-xs uppercase tracking-[0.18em] px-8 py-3.5 transition duration-300">Explore Campus</a>
      <a href="contact.php" class="inline-block bg-white/15 hover:bg-white hover:text-[#070B5E] border border-white/30 text-white font-bold text-xs uppercase tracking-[0.18em] px-8 py-3.5 transition duration-300">Get in Touch</a>
    </div>
  </div>
</section>

<!-- 8. Frequently Asked Questions -->
<section class="py-16 bg-white">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10">
      <h2 class="text-3xl sm:text-4xl font-serif font-bold text-emerald-800">Frequently Asked Questions</h2>
      <p class="text-sm text-slate-500 mt-2">Find answers to commonly asked questions about <?php echo $schoolInfo['name']; ?>.</p>
    </div>
    <div class="space-y-3">
      <?php
      $faqs = [
        ['q' => 'Q1. What is the admission process at Saraswati Shiksha Sansthan?', 'a' => 'Parents can submit an online enquiry or visit the school office on Murthal Road, Sonipat for registration, interaction, and document verification.'],
        ['q' => 'Q2. Which board is the school affiliated to?', 'a' => 'The school is affiliated to CBSE, New Delhi (Affiliation No. 531202, School Code: 41184).'],
        ['q' => 'Q3. What classes and streams are offered?', 'a' => 'We offer education from Playschool/Nursery to Class XII, with Science (Medical/Non-Medical), Commerce, and Humanities streams in Senior Secondary.'],
        ['q' => 'Q4. Does the school provide safe transport facilities?', 'a' => 'Yes, GPS-enabled buses with trained attendants cover Sonipat and nearby routes.'],
      ];
      foreach ($faqs as $idx => $faq): ?>
        <details class="group bg-slate-50 border border-slate-200 rounded-xl p-4 cursor-pointer" <?php echo $idx === 0 ? 'open' : ''; ?>>
          <summary class="font-bold text-emerald-800 text-sm sm:text-base list-none flex justify-between items-center">
            <span><?php echo $faq['q']; ?></span>
            <span class="text-amber-600 font-bold">+</span>
          </summary>
          <p class="text-sm text-slate-600 mt-3 leading-relaxed"><?php echo $faq['a']; ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 9. Latest From Our Blogs -->
<section class="py-16 bg-slate-50 border-t border-slate-200/80">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
      <h2 class="text-3xl sm:text-4xl font-serif font-bold text-emerald-800">Latest From Our Blogs</h2>
      <a href="academics.php" class="text-sm font-bold text-amber-600 hover:underline">View All →</a>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="relative rounded-2xl overflow-hidden shadow-md h-80 lg:h-auto">
        <img src="assets/images/ims35.jpg" alt="Featured Blog" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>
        <div class="absolute bottom-6 left-6 right-6 text-white">
          <div class="text-xs text-amber-300 mb-2">December 15, 2026</div>
          <h3 class="text-xl sm:text-2xl font-serif font-bold">HOW SMART CLASSROOMS &amp; LABS IMPROVE STUDENT LEARNING</h3>
        </div>
      </div>
      <div class="space-y-4">
        <?php
        $blogs = $siteData['blogs'] ?? [
          ['date' => 'December 11, 2026', 'title' => 'BUILDING CONFIDENCE THROUGH CO-CURRICULAR ACTIVITIES', 'img' => 'assets/images/ims14.jpg'],
          ['date' => 'December 07, 2026', 'title' => 'PREPARING FOR CBSE BOARD EXAMS WITH CONCEPTUAL CLARITY', 'img' => 'assets/images/ims15.jpg'],
          ['date' => 'December 05, 2026', 'title' => 'IMPORTANCE OF YOGA &amp; SPORTS IN DAILY SCHOOL LIFE', 'img' => 'assets/images/ims12.jpg'],
        ];
        foreach ($blogs as $bl): ?>
          <div class="bg-white p-4 rounded-xl border border-slate-200 flex items-center gap-4 shadow-sm">
            <img src="<?php echo $bl['img']; ?>" alt="<?php echo $bl['title']; ?>" class="w-24 h-20 rounded-lg object-cover shrink-0" />
            <div>
              <div class="text-xs text-slate-400 mb-1"><?php echo $bl['date']; ?></div>
              <h4 class="text-sm font-serif font-bold text-slate-800"><?php echo $bl['title']; ?></h4>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
