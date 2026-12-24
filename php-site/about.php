<?php
$pageTitle = 'About Us | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';
?>

<!-- 1. Who We Are Hero Banner -->
<section class="relative h-72 sm:h-96 w-full overflow-hidden bg-slate-900">
  <img src="<?php echo htmlspecialchars($siteData['aboutImages']['aboutHeroImg'] ?? 'assets/images/ims1.jpg'); ?>" alt="Saraswati Shiksha Sansthan Campus" class="w-full h-full object-cover object-top opacity-55" />
  <div class="absolute inset-0 bg-black/35 flex items-center justify-center">
    <h1 class="text-4xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">Who we are</h1>
  </div>
</section>

<!-- 2. Our History (Authentic content from saraswatisnp.com/aboutus.asp) -->
<section class="py-16 lg:py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
    <div class="lg:col-span-4">
      <h2 class="text-3xl sm:text-4xl font-serif font-bold text-emerald-800 sticky top-28">Our History</h2>
    </div>
    <div class="lg:col-span-8 space-y-5 text-slate-600 text-base leading-relaxed border-l border-slate-200 pl-0 lg:pl-10">
      <p>
        The <strong>Saraswati Shiksha Sansthan Sr. Sec. School, Sonipat</strong> is an institution being run by
        <strong>Shiksha Bharti Mahan Vidyalaya Educational Society</strong>, a registered body in 1987. It is spread
        across more than four acres on Murthal Road, Sonipat, Haryana.
      </p>
      <p>
        The School is fully equipped with latest facilities and its infrastructure meets international standards
        with spacious smart classrooms, well-equipped laboratories (Physics, Chemistry, Biology), computer lab,
        rich library, and dedicated rooms for creative activities such as Art, Painting, Music, and Dance.
      </p>
      <p>
        It has now evolved into a well-established, prestigious educational institution imparting quality and
        value-based education to students of all classes from Playschool to Class XII (CBSE Affiliation No.
        <?php echo $schoolInfo['affiliationNo']; ?>, School Code: <?php echo $schoolInfo['schoolCode']; ?>).
      </p>
      <p>
        The school's aim is to make students disciplined, dynamic, and ideal citizens. Continuous efforts are
        being made to impart sound moral values, develop communication skills, and ensure all-around development
        of each and every child. At present, the society is running four institutions in Sonipat.
      </p>
      <div class="pt-4">
        <video src="assets/videos/about%20us%20page.mp4" controls preload="metadata" class="w-full rounded-2xl shadow-lg bg-black max-h-96"></video>
      </div>
    </div>
  </div>
</section>

<!-- 3. Vision & Core Values Split (matching disedge.ac.in) -->
<section class="py-12 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
    <div class="lg:col-span-7 relative rounded-2xl overflow-hidden min-h-[320px] shadow-md">
      <img src="assets/images/ims14.jpg" alt="Campus" class="w-full h-full object-cover object-top" />
      <div class="absolute inset-0 bg-emerald-900/55 flex items-center justify-center p-8 text-center">
        <div class="text-white max-w-md">
          <h3 class="text-2xl sm:text-3xl font-serif font-bold mb-3">Empowering Young Minds Since 1987</h3>
          <p class="text-sm text-emerald-100">Blending modern CBSE academics with timeless Indian values (Sanskar).</p>
        </div>
      </div>
    </div>
    <div class="lg:col-span-5 flex flex-col gap-4 justify-between">
      <div class="bg-[#E59A46] text-white p-6 rounded-xl shadow-sm">
        <h4 class="font-serif font-bold text-lg text-emerald-950 mb-1">CREATIVE THINKING</h4>
        <p class="text-xs sm:text-sm leading-relaxed">Identify, manage, and solve complex problems, think critically, and apply knowledge with insight and purpose.</p>
      </div>
      <div class="bg-[#E59A46] text-white p-6 rounded-xl shadow-sm">
        <h4 class="font-serif font-bold text-lg text-emerald-950 mb-1">CARE FOR ENVIRONMENT</h4>
        <p class="text-xs sm:text-sm leading-relaxed">Emotional strength, eco-consciousness, and responsibility towards nature and our 4+ acre green campus.</p>
      </div>
      <div class="bg-[#E59A46] text-white p-6 rounded-xl shadow-sm">
        <h4 class="font-serif font-bold text-lg text-emerald-950 mb-1">MORAL VALUES &amp; DISCIPLINE</h4>
        <p class="text-xs sm:text-sm leading-relaxed">Building disciplined, compassionate, and confident citizens ready to lead with integrity.</p>
      </div>
    </div>
  </div>
</section>

<!-- 4. Leadership Messages (Swiper Auto-Slider) -->
<section class="py-16 bg-gradient-to-b from-white to-slate-50 overflow-hidden">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
      <div>
        <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Guiding Vision</span>
        <h2 class="text-3xl sm:text-4xl font-serif font-bold text-emerald-800">Leadership &amp; Messages</h2>
      </div>
      <div class="flex items-center gap-2">
        <button type="button" class="ldr-prev w-10 h-10 rounded-full border border-slate-300 hover:bg-emerald-800 hover:text-white hover:border-emerald-800 text-slate-700 flex items-center justify-center transition">←</button>
        <button type="button" class="ldr-next w-10 h-10 rounded-full border border-slate-300 hover:bg-emerald-800 hover:text-white hover:border-emerald-800 text-slate-700 flex items-center justify-center transition">→</button>
      </div>
    </div>

    <div class="swiper leadershipSwiper pb-10">
      <div class="swiper-wrapper">
        <!-- Chairman -->
        <div class="swiper-slide">
          <div class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-md grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-4 text-center">
              <div class="rounded-2xl overflow-hidden border-4 border-amber-100 shadow-md">
                <img src="<?php echo htmlspecialchars($siteData['aboutImages']['chairmanImg'] ?? 'assets/images/ims1.jpg'); ?>" alt="Chairman" class="w-full h-64 object-cover object-top" />
              </div>
              <div class="font-bold text-[#0B2A4A] mt-3 text-base">Chairman</div>
            </div>
            <div class="md:col-span-8 space-y-3 text-sm sm:text-base text-slate-600 leading-relaxed">
              <span class="inline-block bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full">Message 01</span>
              <h3 class="text-2xl font-serif font-bold text-[#0B2A4A]">From the Desk of Chairman</h3>
              <p class="font-semibold text-slate-800">Dear Parents,</p>
              <p>Education is the means to transmit the light of life and spread the radiance of it in the ambience in which we live. Academic excellence with character and personality are our ultimate goals. We believe in motivating and getting the best out of children paired with emphasis on holistic development of child.</p>
              <p>We pride ourselves on creating a culture of learning where students are free to express their interest in variety of fields while developing their character. S-7 is on the path to provide a niche where learning is not just a set of instruction but a pattern beyond books, beyond instruction. I thank all for having faith in us and entrusting us with the responsibilities of bringing out best in their child.</p>
              <p class="font-bold text-[#0B2A4A]">(Chairman)</p>
            </div>
          </div>
        </div>

        <!-- Principal -->
        <div class="swiper-slide">
          <div class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-md grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-4 text-center">
              <div class="rounded-2xl overflow-hidden border-4 border-amber-100 shadow-md">
                <img src="<?php echo htmlspecialchars($siteData['aboutImages']['principalImg'] ?? 'assets/images/ims14.jpg'); ?>" alt="Principal" class="w-full h-64 object-cover object-top" />
              </div>
              <div class="font-bold text-[#0B2A4A] mt-3 text-base">Principal</div>
            </div>
            <div class="md:col-span-8 space-y-3 text-sm sm:text-base text-slate-600 leading-relaxed">
              <span class="inline-block bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full">Message 02</span>
              <h3 class="text-2xl font-serif font-bold text-[#0B2A4A]">From the Desk of Principal</h3>
              <p class="italic font-medium text-slate-800">"It is better to light a candle than to curse the darkness" is time tested adage. Keeping this in mind our aim is not to transfer just the printed materials from books to the brains. We impart education to the budding talents in a holistic and homely environment for their all round development.</p>
              <p>To achieve the highest goals of education the school has a promising note of providing the best teachers and state of art facilities related to teaching as well as co curricular activities. Dedication and commitment of the faculties, active support and cooperation of the parents and the enthusiastic efforts of the students have made the teaching learning smooth, productive and meaningful.</p>
              <p class="font-bold text-[#0B2A4A]">(Principal)</p>
            </div>
          </div>
        </div>

        <!-- Head Mistress -->
        <div class="swiper-slide">
          <div class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-md grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-4 text-center">
              <div class="rounded-2xl overflow-hidden border-4 border-amber-100 shadow-md">
                <img src="<?php echo htmlspecialchars($siteData['aboutImages']['hmImg'] ?? 'assets/images/ims15.jpg'); ?>" alt="Head Mistress" class="w-full h-64 object-cover object-top" />
              </div>
              <div class="font-bold text-[#0B2A4A] mt-3 text-base">Head Mistress</div>
            </div>
            <div class="md:col-span-8 space-y-3 text-sm sm:text-base text-slate-600 leading-relaxed">
              <span class="inline-block bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full">Message 03</span>
              <h3 class="text-2xl font-serif font-bold text-[#0B2A4A]">From the Desk of Head Mistress</h3>
              <p class="font-semibold text-slate-800">Dear Parents,</p>
              <p>The purpose of education is not just to produce academicians but also to develop humane and sensitive citizens. At S-7 we accord prime importance to the behavioral discipline, moral integrity and cognitive developments of our students.</p>
              <p>We motivate and train the teachers to provide an atmosphere of discovery where students are encouraged to be creative &amp; curious instead of routinely loading the children with academic burden. Mutual, continuous and dedicated efforts of all parents, teachers &amp; students will definitely help the school to reach heights.</p>
              <p class="font-bold text-[#0B2A4A]">(Head Mistress)</p>
            </div>
          </div>
        </div>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>

<!-- 5. The School Team & Faculty Directory -->
<section class="py-16 bg-slate-50 border-t border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
    <div class="text-center">
      <h2 class="text-3xl sm:text-4xl font-serif font-bold text-emerald-800 mb-6">The School Team</h2>
      <div class="rounded-2xl overflow-hidden shadow-lg bg-white">
        <img src="<?php echo htmlspecialchars($siteData['aboutImages']['aboutTeamImg'] ?? 'assets/images/ims12.jpg'); ?>" alt="Saraswati School Team" class="w-full h-80 sm:h-[480px] object-cover object-[center_65%]" />
      </div>
    </div>

    <div>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <h2 class="text-3xl font-serif font-bold text-emerald-800">Faculty &amp; Staff Directory</h2>
        <div class="flex items-center gap-2">
          <button type="button" class="fac-prev w-10 h-10 rounded-full border border-slate-300 hover:bg-emerald-800 hover:text-white hover:border-emerald-800 text-slate-700 flex items-center justify-center transition">←</button>
          <button type="button" class="fac-next w-10 h-10 rounded-full border border-slate-300 hover:bg-emerald-800 hover:text-white hover:border-emerald-800 text-slate-700 flex items-center justify-center transition">→</button>
        </div>
      </div>
      <div class="swiper facultySwiper pb-10">
        <div class="swiper-wrapper">
          <?php
          $convenors = $siteData['facultyCards'] ?? [
            ['name' => 'Senior Secondary Wing', 'role' => 'Science, Commerce & Humanities Faculty', 'img' => 'assets/images/ims14.jpg'],
            ['name' => 'Middle & Primary Wing', 'role' => 'Dedicated Subject & Activity Mentors', 'img' => 'assets/images/ims15.jpg'],
            ['name' => 'Pre-Primary Wing', 'role' => 'Early Childhood Educators', 'img' => 'assets/images/ims13.jpg'],
          ];
          foreach ($convenors as $c): ?>
            <div class="swiper-slide h-auto">
              <div class="group h-full bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-xl hover:border-emerald-400 transition-all duration-300 text-center">
                <div class="h-60 overflow-hidden bg-slate-100">
                  <img src="<?php echo htmlspecialchars($c['img']); ?>" alt="<?php echo htmlspecialchars($c['name']); ?>" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" />
                </div>
                <div class="p-5">
                  <h3 class="font-bold text-[#0B2A4A] text-base"><?php echo htmlspecialchars($c['name']); ?></h3>
                  <p class="text-xs text-slate-500 mt-1"><?php echo htmlspecialchars($c['role']); ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
      <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
      <script>
      document.addEventListener('DOMContentLoaded', function() {
        if (typeof Swiper === 'undefined') return;
        new Swiper('.leadershipSwiper', {
          slidesPerView: 1,
          spaceBetween: 24,
          loop: true,
          autoplay: { delay: 4500, disableOnInteraction: false },
          speed: 800,
          pagination: { el: '.leadershipSwiper .swiper-pagination', clickable: true },
          navigation: { nextEl: '.ldr-next', prevEl: '.ldr-prev' }
        });
        new Swiper('.facultySwiper', {
          slidesPerView: 1,
          spaceBetween: 24,
          loop: true,
          autoplay: { delay: 3200, disableOnInteraction: false },
          speed: 700,
          pagination: { el: '.facultySwiper .swiper-pagination', clickable: true },
          navigation: { nextEl: '.fac-next', prevEl: '.fac-prev' },
          breakpoints: { 640: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
        });
      });
      </script>
    </div>
  </div>
</section>

<!-- Campus Location Map -->
<section class="py-12 bg-white border-t border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-2xl sm:text-3xl font-serif font-bold text-emerald-800 text-center mb-6">Find Us on Google Maps</h2>
    <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
      <iframe
        title="Saraswati Shiksha Sansthan Sr. Sec. School Sonipat Location"
        src="https://www.google.com/maps?q=Saraswati+Shiksha+Sansthan+Sr.+Sec.+School+Murthal+Rd+Sonipat+Haryana+131001&output=embed"
        class="w-full h-80 sm:h-96 border-0"
        loading="lazy"
      ></iframe>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
