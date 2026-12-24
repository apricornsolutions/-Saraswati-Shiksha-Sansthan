<?php
$pageTitle = 'Parent School Partnership | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner -->
<section class="relative h-72 sm:h-96 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims12.jpg" alt="Parent School Partnership" class="w-full h-full object-cover opacity-55" />
  <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow text-center px-4">Parent School Partnership</h1>
  </div>
</section>

<!-- Intro Split + Full-Width Photo -->
<section class="py-16 lg:py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start border-b border-slate-200 pb-10">
      <div class="lg:col-span-5">
        <h2 class="text-3xl sm:text-4xl font-serif font-bold text-emerald-800">Parent School Partnership</h2>
      </div>
      <div class="lg:col-span-7">
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
          The Parent School Partnership at <?php echo $schoolInfo['shortName']; ?> empowers families as mentors and collaborators through regular PTM engagement, interactive workshops, career guidance, community service, and shared responsibility for holistic student growth.
        </p>
      </div>
    </div>

    <div class="rounded-2xl overflow-hidden shadow-lg border border-slate-100">
      <img src="assets/images/ims13.jpg" alt="Parents and Teachers at Saraswati Shiksha Sansthan" class="w-full h-80 sm:h-[450px] object-cover" />
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
