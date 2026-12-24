<?php
$siteDataFile = __DIR__ . '/../data/site_data.json';
if (file_exists($siteDataFile)) {
  $sd = json_decode(file_get_contents($siteDataFile), true);
  foreach (($sd['facilities'] ?? []) as $fc) {
    if (strtolower(trim($fc['title'] ?? '')) === strtolower(trim($facility['title'] ?? ''))) {
      if (!empty($fc['img'])) $facility['img'] = $fc['img'];
      if (!empty($fc['badge'])) $facility['badge'] = $fc['badge'];
      if (!empty($fc['description'])) $facility['text'] = $fc['description'];
      elseif (!empty($fc['text'])) $facility['text'] = $fc['text'];
      break;
    }
  }
}
$pageTitle = $facility['title'] . ' | Saraswati Shiksha Sansthan';
include __DIR__ . '/header.php';
?>

<!-- 1. Hero Banner -->
<section class="relative h-60 sm:h-72 w-full overflow-hidden bg-slate-900">
  <img src="<?php echo $facility['img']; ?>" alt="<?php echo $facility['title']; ?>" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center text-center px-4">
    <p class="text-amber-300 text-xs sm:text-sm font-bold uppercase tracking-widest mb-2"><?php echo $facility['badge']; ?></p>
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow"><?php echo $facility['title']; ?></h1>
  </div>
</section>

<!-- 2. Main Facility Details -->
<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
    <div class="lg:col-span-5">
      <div class="group rounded-2xl overflow-hidden shadow-lg border border-slate-200 bg-white p-2">
        <img src="<?php echo $facility['img']; ?>" alt="<?php echo $facility['title']; ?>" class="w-full h-72 sm:h-80 object-cover rounded-xl transition-transform duration-500 group-hover:scale-105" />
      </div>
    </div>
    <div class="lg:col-span-7 space-y-5">
      <h2 class="text-3xl font-serif font-bold text-[#0B2A4A]"><?php echo $facility['title']; ?></h2>
      <?php if (!empty($facility['points'])): ?>
        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm sm:text-base text-slate-600 list-disc pl-5">
          <?php foreach ($facility['points'] as $pt): ?>
            <li><?php echo $pt; ?></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="text-slate-600 text-base leading-relaxed"><?php echo $facility['text']; ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- 3. Key Highlights (Extra Section) -->
<section class="py-14 bg-slate-50 border-y border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h3 class="text-2xl sm:text-3xl font-serif font-bold text-emerald-800 text-center mb-10">Key Highlights</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <?php foreach ($facility['highlights'] as $hl): ?>
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-amber-400">
          <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 font-bold flex items-center justify-center mb-4">✓</div>
          <h4 class="font-bold text-[#0B2A4A] text-lg mb-2"><?php echo $hl['title']; ?></h4>
          <p class="text-sm text-slate-600 leading-relaxed"><?php echo $hl['desc']; ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. Campus Tour CTA (Extra Section) -->
<section class="py-12 bg-[#0B2A4A] text-white text-center">
  <div class="max-w-3xl mx-auto px-4 space-y-4">
    <h3 class="text-2xl sm:text-3xl font-serif font-bold">Experience Our Campus in Person</h3>
    <p class="text-sm text-slate-300">Visit <?php echo $schoolInfo['name']; ?> on Murthal Road, Sonipat to explore our <?php echo strtolower($facility['title']); ?> and other facilities.</p>
    <div class="pt-2 flex flex-wrap justify-center gap-4">
      <a href="contact.php" class="bg-amber-400 hover:bg-amber-500 text-[#0B2A4A] font-bold px-6 py-3 rounded-xl transition">Schedule a Visit →</a>
      <a href="facilities.php" class="bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold px-6 py-3 rounded-xl transition">All Facilities</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
