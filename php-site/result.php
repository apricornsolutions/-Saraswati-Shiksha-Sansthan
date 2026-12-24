<?php
$pageTitle = 'Result | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';
$results = [
  ['year' => '2025–26', 'x' => '100% Pass', 'xii' => '100% Pass', 'note' => 'Highest 98.4% in Senior Secondary'],
  ['year' => '2024–25', 'x' => '100% Pass', 'xii' => '100% Pass', 'note' => '95%+ Distinctions across streams'],
  ['year' => '2023–24', 'x' => '100% Pass', 'xii' => '100% Pass', 'note' => 'Toppers in Science, Commerce & Arts'],
];
?>

<!-- Hero Banner -->
<section class="relative h-60 sm:h-72 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims1.jpg" alt="Board Results" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center text-center px-4">
    <p class="text-amber-300 text-xs sm:text-sm font-bold uppercase tracking-widest mb-2">Academic Track Record</p>
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">Board Results</h1>
  </div>
</section>

<!-- Result Posters (Swiper Auto-Slider) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<section class="py-16 bg-white overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
      <div>
        <h2 class="text-3xl sm:text-4xl font-serif font-bold text-emerald-800">School Toppers – Result at a Glance</h2>
        <p class="text-sm text-slate-500 mt-1">Celebrating our CBSE Class XII &amp; Class X Board Exam Toppers</p>
      </div>
      <div class="flex items-center gap-2">
        <button type="button" class="res-prev w-10 h-10 rounded-full border border-slate-300 hover:bg-emerald-800 hover:text-white hover:border-emerald-800 text-slate-700 flex items-center justify-center transition">←</button>
        <button type="button" class="res-next w-10 h-10 rounded-full border border-slate-300 hover:bg-emerald-800 hover:text-white hover:border-emerald-800 text-slate-700 flex items-center justify-center transition">→</button>
      </div>
    </div>
    <div class="swiper resultSwiper pb-10">
      <div class="swiper-wrapper">
        <?php
        $resSlides = [
          ['img' => $siteData['resultPage']['result12Img'] ?? 'assets/images/ims19.jpg', 'label' => 'Class XII Board Exam Result'],
          ['img' => $siteData['resultPage']['result10Img'] ?? 'assets/images/ims18.jpg', 'label' => 'Class X Board Exam Result'],
          ['img' => 'assets/images/ims1.jpg', 'label' => 'Academic Excellence & Achievers'],
        ];
        foreach ($resSlides as $rs): ?>
          <div class="swiper-slide h-auto">
            <div class="group h-full bg-slate-50 p-3 rounded-2xl border border-slate-200 shadow-md overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-amber-400">
              <img src="<?php echo htmlspecialchars($rs['img']); ?>" alt="<?php echo htmlspecialchars($rs['label']); ?>" class="w-full h-80 sm:h-96 object-cover rounded-xl" />
              <p class="text-center font-bold text-[#0B2A4A] text-sm mt-3 mb-1"><?php echo htmlspecialchars($rs['label']); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof Swiper === 'undefined') return;
  new Swiper('.resultSwiper', {
    slidesPerView: 1,
    spaceBetween: 24,
    loop: true,
    autoplay: { delay: 3400, disableOnInteraction: false },
    speed: 750,
    pagination: { el: '.resultSwiper .swiper-pagination', clickable: true },
    navigation: { nextEl: '.res-next', prevEl: '.res-prev' },
    breakpoints: { 768: { slidesPerView: 2 } }
  });
});
</script>

<!-- Session-Wise Pass Percentage -->
<section class="py-14 bg-slate-50 border-y border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h3 class="text-2xl sm:text-3xl font-serif font-bold text-[#0B2A4A] text-center mb-10">Consistent 100% Board Results</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <?php foreach ($results as $r): ?>
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
          <div class="text-amber-600 font-bold text-sm mb-3">Session <?php echo $r['year']; ?></div>
          <div class="text-sm font-semibold text-slate-700">Class X: <?php echo $r['x']; ?></div>
          <div class="text-sm font-semibold text-slate-700 mt-1">Class XII: <?php echo $r['xii']; ?></div>
          <p class="text-xs text-slate-500 mt-4 pt-3 border-t border-slate-100"><?php echo $r['note']; ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Subject-Wise Highest Marks -->
<section class="py-14 bg-white">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h3 class="text-2xl sm:text-3xl font-serif font-bold text-emerald-800 mb-8">Subject-Wise Highest Marks</h3>
    <div class="flex flex-wrap justify-center gap-3">
      <?php
      $subStr = $siteData['resultPage']['subjects'] ?? 'Yoga: 100, Social Science: 98, Accountancy: 97, Hindi: 97, IT: 96, Chemistry: 95, PHE: 95, Science: 95, English: 94, B.St: 93, Pol. Science: 92, IP: 91';
      $subjects = array_filter(array_map('trim', explode(',', $subStr)));
      foreach ($subjects as $sub): ?>
        <span class="px-4 py-2 rounded-full bg-amber-100 text-[#0B2A4A] font-bold text-xs sm:text-sm border border-amber-300 shadow-sm">
          <?php echo $sub; ?>
        </span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
