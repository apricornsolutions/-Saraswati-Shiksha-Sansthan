<?php
$pageTitle = 'Academics | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';
?>
<!-- Royal Blue Hero Section (At A Glance Style) -->
<section class="relative bg-[#070B5E] text-white overflow-hidden py-16 lg:py-20">
  <img src="assets/images/ims1.jpg" alt="Academics" class="absolute inset-0 w-full h-full object-cover opacity-20" />
  <div class="absolute inset-0 bg-gradient-to-r from-[#070B5E] via-[#070B5E]/90 to-[#0B1485]/80"></div>

  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <!-- Left Content -->
      <div class="lg:col-span-7 space-y-5">
        <div class="text-[11px] font-bold uppercase tracking-[0.2em] text-blue-200/75">
          <a href="index.php" class="hover:text-white">HOME</a> • <span class="text-sky-300">ACADEMICS</span>
        </div>
        <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-sky-300">
          <span class="w-8 h-[1.5px] bg-sky-400"></span>
          <span>SARASWATI SHIKSHA SANSTHAN</span>
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight">
          The School Year<br><span class="text-sky-300">At A Glance</span>
        </h1>
        <div class="inline-flex items-center gap-2.5 bg-white/10 border border-white/20 rounded-full px-4 py-1.5 text-xs font-semibold text-blue-100">
          <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
          <span>Academic Year 2026–2027 • CBSE Curriculum (Playschool to XII)</span>
        </div>
        <p class="text-sm sm:text-base text-blue-100/85 leading-relaxed max-w-xl">
          Comprehensive CBSE academic stages, structured examinations, syllabus guidelines, parent-teacher partnerships, and holistic campus milestones.
        </p>
        <div class="flex flex-wrap gap-5 pt-2 text-xs font-bold text-white/90">
          <a href="#wings" class="border-b border-sky-400 pb-0.5 hover:text-sky-300 transition">Academic Wings</a>
          <a href="syllabus.php" class="hover:text-sky-300 transition">Syllabus</a>
          <a href="examination.php" class="hover:text-sky-300 transition">Examination</a>
          <a href="circulars.php" class="hover:text-sky-300 transition">Circulars</a>
          <a href="book-tour.php" class="hover:text-sky-300 transition">Book Campus Tour</a>
        </div>
      </div>

      <!-- Right Floating Framed Photo -->
      <div class="lg:col-span-5 flex justify-center lg:justify-end">
        <div class="relative w-full max-w-sm">
          <div class="rounded-2xl overflow-hidden shadow-2xl border-2 border-white/20 bg-white/5 p-1.5">
            <img src="assets/images/ims14.jpg" alt="Students Learning" class="w-full h-80 sm:h-96 object-cover object-top rounded-xl" />
          </div>
          <div class="absolute -bottom-4 -left-4 bg-white text-[#070B5E] rounded-xl px-5 py-3 shadow-2xl border border-slate-100">
            <p class="text-base font-extrabold leading-none">Session 2026–27</p>
            <p class="text-[10px] font-bold uppercase tracking-wider text-blue-600 mt-1">4 CBSE ACADEMIC WINGS</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom 3-Column Metrics Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-14 pt-8 border-t border-white/15">
      <div>
        <p class="text-2xl sm:text-3xl font-extrabold text-white">4 Wings</p>
        <p class="text-xs text-blue-200/80 mt-0.5">Pre-Primary, Primary, Middle &amp; Senior</p>
      </div>
      <div>
        <p class="text-2xl sm:text-3xl font-extrabold text-white">CBSE 531202</p>
        <p class="text-xs text-blue-200/80 mt-0.5">Affiliated Senior Secondary Curriculum</p>
      </div>
      <div>
        <p class="text-2xl sm:text-3xl font-extrabold text-white">100% Results</p>
        <p class="text-xs text-blue-200/80 mt-0.5">Consistent Board &amp; Olympiad Excellence</p>
      </div>
    </div>
  </div>
</section>

<!-- Academic Stages Cards (Upgraded Styling) -->
<section id="wings" class="py-16 bg-gradient-to-b from-slate-50 to-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <span class="text-xs font-bold uppercase tracking-widest text-blue-700">Structured Learning Path</span>
      <h2 class="text-3xl sm:text-4xl font-bold text-[#0B2A4A] mt-1">Academics &amp; Programs</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
      <?php foreach ($academicStages as $st): ?>
        <div class="group bg-white p-8 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-blue-400 hover:-translate-y-1 transition-all duration-300">
          <span class="inline-block text-xs font-bold text-white px-3.5 py-1.5 rounded-full bg-gradient-to-r <?php echo $st['badge']; ?> mb-4 shadow-sm"><?php echo $st['grades']; ?></span>
          <h3 class="text-2xl font-bold text-[#0B2545] group-hover:text-blue-700 transition mb-2"><?php echo $st['title']; ?></h3>
          <p class="text-slate-600 text-sm sm:text-base leading-relaxed"><?php echo $st['description']; ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Admission Policies Section (from saraswatisnp.com/admissionpolicies.asp) -->
<section class="py-16 bg-slate-50 border-t border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
    <div class="lg:col-span-5">
      <div class="rounded-2xl overflow-hidden shadow-lg border border-slate-200 bg-white p-2">
        <img src="<?php echo htmlspecialchars($siteData['admissionPage']['img'] ?? 'assets/images/ims14.jpg'); ?>" alt="Admission Policies - Saraswati Shiksha Sansthan" class="w-full h-72 object-cover rounded-xl" />
      </div>
    </div>

    <div class="lg:col-span-7 space-y-5 text-slate-600 text-sm sm:text-base leading-relaxed">
      <h2 class="text-3xl font-serif font-bold text-[#0B2A4A]">Admission Policies</h2>
      <p>
        For registration every applicant will be required to fill up a Registration form attached with the prospectus and the same will be submitted to the school's office. The class/classes for which registration opens is notified every year. The admission candidates are requested to complete the formalities by the specific date.
      </p>

      <div>
        <h3 class="font-bold text-[#0B2A4A] mb-2">Documents required at the time of Admission</h3>
        <ul class="list-disc pl-5 space-y-1.5">
          <li>Proof of date of Birth from the Municipality or any other competent authority.</li>
          <li>SLC/TC issued by the school last attended (Not applicable to students applying for Pre-Nursery &amp; Nursery).</li>
          <li>Three passport size photographs of the child.</li>
        </ul>
      </div>

      <div>
        <h3 class="font-bold text-[#0B2A4A] mb-1">Withdrawal</h3>
        <p>
          If a student is to be withdrawn from the school, his/her parents must apply for the same in writing at least a week in advance. No school leaving certificate shall be issued until all dues are cleared.
        </p>
      </div>

      <div>
        <h3 class="font-bold text-[#0B2A4A] mb-1">Rules for Admission</h3>
        <p>
          Registration for the admission to Pre Nursery/K.G (P.P.I, II, III) classes start in Dec. / Jan. Registration fee charged is non-refundable. Admission is subject to clearance of very informal interaction with child and his/her admission to other classes depends on the availability of seats.
        </p>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
