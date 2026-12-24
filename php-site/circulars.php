<?php
$pageTitle = 'Circulars | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';
?>
<section class="relative h-56 sm:h-64 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims1.jpg" alt="Circulars" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex items-center justify-center">
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">Circulars</h1>
  </div>
</section>

<section class="py-16 bg-slate-50">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
    <div class="md:col-span-5">
      <div class="bg-white p-2.5 rounded-2xl border border-slate-200 shadow-md">
        <img src="assets/images/ims1.jpg" alt="Saraswati Shiksha Sansthan" class="w-full h-72 object-cover rounded-xl" />
      </div>
    </div>
    <div class="md:col-span-7 bg-white p-8 rounded-2xl border border-slate-200 shadow-sm space-y-4">
      <h2 class="text-3xl font-serif font-bold text-[#0B2A4A]">Circulars</h2>
      <p class="text-slate-600 text-base">Circulars will be uploaded soon.</p>
      <div class="pt-4 border-t border-slate-100 text-xs text-slate-500">
        For urgent academic circulars, please contact the school office at <?php echo $schoolInfo['phone']; ?>.
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
