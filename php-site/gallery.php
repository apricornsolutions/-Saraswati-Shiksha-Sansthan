<?php
$pageTitle = 'Image Gallery | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';

$allFiles = array_values(array_diff(scandir(__DIR__ . '/assets/images/'), ['.', '..']));
$galleryItems = [];
foreach ($allFiles as $f) {
  $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
  if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) continue;
  $title = ucwords(str_replace(['-', '_'], ' ', pathinfo($f, PATHINFO_FILENAME)));
  $cat = 'Campus & Events';
  if (stripos($f, 'social') !== false) $cat = 'Social Camp';
  elseif (stripos($f, 'saraswati') !== false) $cat = 'Campus';
  $galleryItems[] = [
    'title' => $title,
    'cat' => $cat,
    'img' => 'assets/images/' . rawurlencode($f),
  ];
}
?>

<!-- Hero Banner -->
<section class="relative h-60 sm:h-72 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/saraswati-im1.jpg" alt="Image Gallery" class="w-full h-full object-cover opacity-55" />
  <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center text-center px-4">
    <p class="text-amber-300 text-xs sm:text-sm font-bold uppercase tracking-widest mb-2">Life at Saraswati • <?php echo count($galleryItems); ?> Photos</p>
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">Image Gallery</h1>
  </div>
</section>

<!-- Gallery Grid (AOS Pop-Up on Scroll) -->
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
<section class="py-16 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    <?php foreach ($galleryItems as $idx => $it): ?>
      <div data-aos="zoom-in-up" data-aos-delay="<?php echo ($idx % 4) * 80; ?>" data-aos-duration="650" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-amber-400">
        <div class="h-56 overflow-hidden bg-slate-100">
          <img src="<?php echo $it['img']; ?>" alt="<?php echo htmlspecialchars($it['title']); ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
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
