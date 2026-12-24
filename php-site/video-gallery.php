<?php
$pageTitle = 'Video Gallery | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';

$allVideos = array_values(array_diff(scandir(__DIR__ . '/assets/videos/'), ['.', '..']));
$videoItems = [];
foreach ($allVideos as $vf) {
  $ext = strtolower(pathinfo($vf, PATHINFO_EXTENSION));
  if (!in_array($ext, ['mp4', 'webm', 'mov', 'ogg'])) continue;
  $cleanTitle = ucwords(str_replace(['-', '_'], ' ', pathinfo($vf, PATHINFO_FILENAME)));
  $videoItems[] = [
    'title' => $cleanTitle,
    'url' => 'assets/videos/' . rawurlencode($vf),
  ];
}
?>

<!-- Hero Banner -->
<section class="relative h-60 sm:h-72 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/saraswati-im1.jpg" alt="Video Gallery" class="w-full h-full object-cover opacity-55" />
  <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center text-center px-4">
    <p class="text-amber-300 text-xs sm:text-sm font-bold uppercase tracking-widest mb-2">School Highlights • <?php echo count($videoItems); ?> Videos</p>
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">Video Gallery</h1>
  </div>
</section>

<!-- Video Cards (AOS Pop-Up on Scroll) -->
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
<section class="py-16 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
    <?php foreach ($videoItems as $idx => $v): ?>
      <div data-aos="zoom-in-up" data-aos-delay="<?php echo ($idx % 3) * 100; ?>" data-aos-duration="650" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-amber-400">
        <div class="bg-slate-900">
          <video src="<?php echo $v['url']; ?>" controls preload="metadata" class="w-full h-60 object-cover"></video>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 650, once: false, offset: 50 });
</script>
