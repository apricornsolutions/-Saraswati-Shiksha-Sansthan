<?php
$pageTitle = 'Mission & Vision | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner -->
<section class="relative h-72 sm:h-96 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/saraswati-im1.jpg" alt="Mission & Vision" class="w-full h-full object-cover opacity-55" />
  <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
    <h1 class="text-4xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">Mission &amp; Vision</h1>
  </div>
</section>

<!-- Vision & Mission Split Layout -->
<section class="py-16 lg:py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
    <!-- Left Column: Vision + Photo + Future-Ready Learners -->
    <div class="space-y-8">
      <div>
        <h2 class="text-3xl sm:text-4xl font-serif font-bold text-emerald-800 mb-4">Vision</h2>
        <p class="text-slate-600 leading-relaxed">
          To nurture confident, compassionate, and future-ready learners through innovative CBSE education, strong moral values (Sanskar), and global perspectives—empowering every child to think critically, act responsibly, and lead positively in an ever-evolving world.
        </p>
      </div>

      <div class="rounded-2xl overflow-hidden shadow-md border border-slate-100">
        <img src="assets/images/ims12.jpg" alt="Curious Learners at Saraswati" class="w-full h-72 object-cover" />
      </div>

      <div>
        <h3 class="text-2xl font-serif font-bold text-emerald-800 mb-3">Future-Ready Learners</h3>
        <p class="text-slate-600 leading-relaxed">
          Empowering confident, compassionate learners in a safe, inclusive environment that fosters academic excellence, strong values, creativity, collaboration, and lifelong responsible citizenship.
        </p>
      </div>
    </div>

    <!-- Right Column: Campus Photo + Mission -->
    <div class="space-y-8">
      <div class="rounded-2xl overflow-hidden shadow-md border border-slate-100">
        <img src="assets/images/ims13.jpg" alt="Saraswati Shiksha Sansthan Students" class="w-full h-80 sm:h-96 object-cover" />
      </div>

      <div>
        <h2 class="text-3xl sm:text-4xl font-serif font-bold text-emerald-800 mb-4">Mission</h2>
        <p class="text-slate-600 leading-relaxed">
          To provide a supportive and stimulating learning environment that fosters academic excellence, character building, and collaboration—through dedicated educators, modern smart classrooms, and holistic co-curricular experiences that inspire lifelong learning.
        </p>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
