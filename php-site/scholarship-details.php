<?php
$id = $_GET['id'] ?? '';
$siteDataFile = __DIR__ . '/data/site_data.json';
$sch = null;
$razorpayKeyId = 'rzp_test_YOUR_KEY_HERE';
$upiId = 'saraswatischool@sbi';

$allScholarships = [];
$schStories = [];
if (file_exists($siteDataFile)) {
  $sd = json_decode(file_get_contents($siteDataFile), true);
  if (!empty($sd['razorpay_key_id'])) $razorpayKeyId = $sd['razorpay_key_id'];
  if (!empty($sd['upi_id'])) $upiId = $sd['upi_id'];
  $allScholarships = $sd['scholarships'] ?? [];
  $schStories = $sd['scholarStories'] ?? [];
  foreach ($allScholarships as $item) {
    if (($item['id'] ?? '') === $id) {
      $sch = $item;
      break;
    }
  }
  if (!$sch && !empty($allScholarships[0])) {
    $sch = $allScholarships[0];
  }
}
if (empty($schStories)) {
  $schStories = [
    ['name' => 'Riya Sharma', 'subtitle' => 'Class XII, Medical Stream', 'quote' => 'The District Level Scholarship waived 100% of my tuition fees and boosted my confidence for NEET.', 'img' => 'assets/images/ims12.jpg'],
    ['name' => 'Aarav Verma', 'subtitle' => 'Class XI, Non-Medical', 'quote' => 'Transparent online registration and instant Razorpay confirmation made applying effortless.', 'img' => 'assets/images/ims14.jpg'],
    ['name' => 'Ananya Malik', 'subtitle' => 'Class X, Merit Scholar', 'quote' => 'Winning the Subject Enrichment Test earned me a trophy, certificate, and career mentorship.', 'img' => 'assets/images/ims15.jpg'],
  ];
}
$relatedScholarships = array_slice(array_values(array_filter($allScholarships, fn($x) => ($x['id'] ?? '') !== ($sch['id'] ?? ''))), 0, 3);

$pageTitle = ($sch['title'] ?? 'Scholarship Details') . ' | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';

$fee = intval($sch['fee'] ?? 200);
$currentUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . ($_SERVER['REQUEST_URI'] ?? '');
$qrApplyUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=' . urlencode($currentUrl);
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
<!-- Top Full-Width Hero Banner (Wings for Her / Scholarship Support Style) -->
<section class="relative w-full overflow-hidden bg-slate-950 text-white">
  <img src="<?php echo htmlspecialchars($sch['img'] ?? 'assets/images/ims12.jpg'); ?>" alt="<?php echo htmlspecialchars($sch['title'] ?? 'Scholarship'); ?>" class="absolute inset-0 w-full h-full object-cover opacity-35" />
  <div class="absolute inset-0 bg-gradient-to-r from-[#070B5E]/95 via-slate-900/80 to-slate-900/45"></div>
  <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
    <a href="scholarship.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-300 hover:text-white mb-5 transition">← Back to All Scholarships</a>
    <div class="max-w-2xl space-y-4">
      <span class="inline-block bg-amber-400/20 border border-amber-300/40 text-amber-300 text-xs font-bold uppercase tracking-widest px-3.5 py-1 rounded-full">
        Saraswati Merit &amp; Girl Child Initiative • <?php echo htmlspecialchars($sch['year'] ?? '2026-27'); ?>
      </span>
      <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight">
        <?php echo htmlspecialchars($sch['title'] ?? 'District Level Open Scholarship'); ?>
      </h1>
      <p class="text-base sm:text-lg font-bold text-sky-300">
        Because Education Shouldn't Wait — Up to <?php echo htmlspecialchars($sch['award'] ?? '100% Tuition Waiver'); ?>
      </p>
      <p class="text-sm sm:text-base text-slate-200 leading-relaxed">
        Saraswati Shiksha Sansthan's dedicated scholarship &amp; talent support program empowers deserving students across Sonepat with tuition waivers, cash prizes, and CBSE board mentorship.
      </p>
      <div class="flex flex-wrap gap-3 pt-2">
        <button type="button" onclick="openApplyModal(<?php echo htmlspecialchars(json_encode($sch['title'] ?? 'Scholarship')); ?>, <?php echo $fee; ?>)"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-7 py-3 rounded-full shadow-lg transition text-sm">
          Apply Now (₹<?php echo $fee; ?>) →
        </button>
        <a href="contact.php" class="bg-white/10 hover:bg-white hover:text-slate-900 border border-white/50 text-white font-bold px-7 py-3 rounded-full transition text-sm">
          Partner / Contact Us ↗
        </a>
      </div>
    </div>
  </div>
</section>

<main class="bg-[#F8FAFC] min-h-screen py-10">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

    <!-- Top Hero Split -->
    <section data-aos="zoom-in-up" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-md">
      <div class="lg:col-span-7 space-y-5">
        <h1 class="text-3xl sm:text-4xl font-bold text-[#0F172A] leading-tight">
          <?php echo htmlspecialchars($sch['title'] ?? 'District Level Open Scholarship'); ?>
        </h1>

        <div class="flex flex-wrap items-center gap-3 text-xs">
          <span class="bg-slate-200/70 text-slate-700 font-bold px-3 py-1 rounded-full">#<?php echo strtoupper(htmlspecialchars($sch['id'] ?? 'SCH26')); ?></span>
          <span class="bg-amber-100 text-amber-800 font-bold px-3 py-1 rounded-full">🎓 <?php echo htmlspecialchars($sch['status'] ?? 'Live'); ?> • <?php echo htmlspecialchars($sch['year'] ?? '2026-27'); ?></span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-slate-200">
            <div class="p-4">
              <p class="text-xs text-slate-500">🏅 Amount / Award</p>
              <p class="text-base font-bold text-[#0F172A] mt-1"><?php echo htmlspecialchars($sch['award'] ?? 'Up to 100% Waiver'); ?></p>
            </div>
            <div class="p-4">
              <p class="text-xs text-slate-500">📅 Deadline</p>
              <p class="text-base font-bold text-[#0F172A] mt-1"><?php echo htmlspecialchars($sch['deadline'] ?? '31 Dec 2026'); ?></p>
            </div>
          </div>
          <div class="p-4 border-t border-slate-200">
            <p class="text-xs text-slate-500">👤 Who can apply</p>
            <p class="text-sm font-semibold text-slate-800 mt-1"><?php echo htmlspecialchars($sch['eligibility'] ?? 'All eligible students'); ?></p>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-5 pt-2">
          <button type="button" onclick="openApplyModal(<?php echo htmlspecialchars(json_encode($sch['title'] ?? 'Scholarship')); ?>, <?php echo $fee; ?>)"
                  class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-7 py-3.5 rounded-full shadow-lg transition text-sm">
            Apply Now →
          </button>
          <div class="flex items-center gap-3">
            <span class="text-xs text-slate-500">or scan the QR<br>to apply</span>
            <img src="<?php echo $qrApplyUrl; ?>" alt="QR Code" class="w-16 h-16 rounded-lg border border-slate-200 bg-white p-1" />
          </div>
        </div>
      </div>

      <div class="lg:col-span-5">
        <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-md bg-white">
          <img src="<?php echo htmlspecialchars($sch['img'] ?? 'assets/images/ims12.jpg'); ?>" alt="<?php echo htmlspecialchars($sch['title'] ?? ''); ?>" class="w-full h-64 sm:h-72 object-cover" />
        </div>
      </div>
    </section>

    <?php
      $lines = function($str) {
        return array_values(array_filter(array_map('trim', explode("\n", (string)$str))));
      };
      $hlList = $lines($sch['highlights'] ?? '');
      $objList = $lines($sch['objectives'] ?? '');
      $benList = $lines($sch['benefits'] ?? '');
      $eligList = $lines($sch['eligibility_details'] ?? '');
      $docList = $lines($sch['documents'] ?? '');
      $stepList = $lines($sch['steps_to_apply'] ?? '');
      $selList = $lines($sch['selection_process'] ?? '');
    ?>

    <!-- About the Program + Quick Facts Table -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
      <h2 class="text-xl sm:text-2xl font-bold text-[#0F172A] border-l-4 border-blue-600 pl-3">About the Program</h2>
      <p class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
        <?php echo htmlspecialchars(!empty($sch['about_program']) ? $sch['about_program'] : ('The ' . ($sch['title'] ?? '') . ' is organized by Saraswati Shiksha Sansthan Sr. Sec. School, Sonepat (Affiliated to CBSE, New Delhi) to recognize and reward meritorious students across the district.')); ?>
      </p>

      <div>
        <h3 class="text-base font-bold text-[#0F172A] mb-3"><?php echo htmlspecialchars($sch['title'] ?? 'Scholarship'); ?>: Quick Facts</h3>
        <div class="overflow-x-auto border border-slate-200 rounded-xl">
          <table class="w-full text-sm text-left border-collapse">
            <tbody class="divide-y divide-slate-200">
              <tr class="bg-slate-50"><th class="p-3 font-bold text-slate-700 w-48">Detail</th><th class="p-3 font-bold text-slate-700">Information</th></tr>
              <tr><td class="p-3 font-medium text-slate-600">Scholarship Name</td><td class="p-3 text-slate-800"><?php echo htmlspecialchars($sch['title'] ?? ''); ?></td></tr>
              <?php if (!empty($sch['supported_by'])): ?><tr><td class="p-3 font-medium text-slate-600">Supported By</td><td class="p-3 text-slate-800"><?php echo htmlspecialchars($sch['supported_by']); ?></td></tr><?php endif; ?>
              <tr><td class="p-3 font-medium text-slate-600">Who Can Apply</td><td class="p-3 text-slate-800"><?php echo htmlspecialchars($sch['eligibility'] ?? ''); ?></td></tr>
              <tr><td class="p-3 font-medium text-slate-600">Award Amount</td><td class="p-3 text-slate-800 font-semibold"><?php echo htmlspecialchars($sch['award'] ?? ''); ?></td></tr>
              <?php if (!empty($sch['duration'])): ?><tr><td class="p-3 font-medium text-slate-600">Duration</td><td class="p-3 text-slate-800"><?php echo htmlspecialchars($sch['duration']); ?></td></tr><?php endif; ?>
              <?php if (!empty($sch['min_marks'])): ?><tr><td class="p-3 font-medium text-slate-600">Minimum Marks</td><td class="p-3 text-slate-800"><?php echo htmlspecialchars($sch['min_marks']); ?></td></tr><?php endif; ?>
              <?php if (!empty($sch['income_limit'])): ?><tr><td class="p-3 font-medium text-slate-600">Family Income Limit</td><td class="p-3 text-slate-800"><?php echo htmlspecialchars($sch['income_limit']); ?></td></tr><?php endif; ?>
              <?php if (!empty($sch['categories'])): ?><tr><td class="p-3 font-medium text-slate-600">Categories</td><td class="p-3 text-slate-800"><?php echo htmlspecialchars($sch['categories']); ?></td></tr><?php endif; ?>
              <tr><td class="p-3 font-medium text-slate-600">Last Date</td><td class="p-3 text-slate-800"><?php echo htmlspecialchars($sch['deadline'] ?? ''); ?></td></tr>
              <tr><td class="p-3 font-medium text-slate-600">Mode</td><td class="p-3 text-slate-800"><?php echo htmlspecialchars($sch['mode'] ?? 'Online'); ?></td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <?php if (!empty($hlList)): ?>
        <div>
          <h3 class="text-base font-bold text-[#0F172A] mb-2">Key Highlights</h3>
          <ul class="list-disc pl-5 space-y-1.5 text-sm text-slate-600">
            <?php foreach ($hlList as $item): ?><li><?php echo htmlspecialchars($item); ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if (!empty($objList)): ?>
        <div>
          <h3 class="text-base font-bold text-[#0F172A] mb-2">Program Objectives</h3>
          <ul class="list-disc pl-5 space-y-1.5 text-sm text-slate-600">
            <?php foreach ($objList as $item): ?><li><?php echo htmlspecialchars($item); ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    </section>

    <!-- Benefits -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-4">
      <h2 class="text-xl sm:text-2xl font-bold text-[#0F172A] border-l-4 border-blue-600 pl-3">Benefits</h2>
      <?php if (!empty($benList)): ?>
        <ol class="list-decimal pl-5 space-y-2 text-sm sm:text-base text-slate-600">
          <?php foreach ($benList as $item): ?><li><?php echo htmlspecialchars($item); ?></li><?php endforeach; ?>
        </ol>
      <?php else: ?>
        <ul class="list-disc pl-5 space-y-2 text-sm sm:text-base text-slate-600">
          <li><strong>Award:</strong> <?php echo htmlspecialchars($sch['award'] ?? 'Up to 100% Tuition Waiver'); ?></li>
          <li>Merit certificates &amp; trophies for top rankers.</li>
        </ul>
      <?php endif; ?>
    </section>

    <!-- Eligibility -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-4">
      <h2 class="text-xl sm:text-2xl font-bold text-[#0F172A] border-l-4 border-blue-600 pl-3">Eligibility</h2>
      <?php if (!empty($eligList)): ?>
        <ol class="list-decimal pl-5 space-y-2 text-sm sm:text-base text-slate-600">
          <?php foreach ($eligList as $item): ?><li><?php echo htmlspecialchars($item); ?></li><?php endforeach; ?>
        </ol>
      <?php else: ?>
        <ul class="list-disc pl-5 space-y-2 text-sm sm:text-base text-slate-600">
          <li><strong>Eligible Students:</strong> <?php echo htmlspecialchars($sch['eligibility'] ?? ''); ?></li>
          <li><strong>Target Class:</strong> <?php echo htmlspecialchars($sch['class'] ?? 'All Classes'); ?> | <strong>Gender:</strong> <?php echo htmlspecialchars($sch['gender'] ?? 'All'); ?></li>
          <li><strong>Region:</strong> <?php echo htmlspecialchars($sch['state'] ?? 'Haryana'); ?></li>
        </ul>
      <?php endif; ?>
    </section>

    <!-- How to Apply -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
      <h2 class="text-xl sm:text-2xl font-bold text-[#0F172A] border-l-4 border-blue-600 pl-3">How to Apply</h2>
      <div>
        <p class="text-sm font-bold text-slate-800 mb-2">Documents Required</p>
        <?php if (!empty($docList)): ?>
          <ol class="list-decimal pl-5 space-y-1.5 text-sm text-slate-600">
            <?php foreach ($docList as $item): ?><li><?php echo htmlspecialchars($item); ?></li><?php endforeach; ?>
          </ol>
        <?php else: ?>
          <ol class="list-decimal pl-5 space-y-1.5 text-sm text-slate-600">
            <li>Student's Full Name, Father's Name &amp; Contact Number</li>
            <li>Current School Name &amp; Class</li>
            <li>Online Registration Fee: <strong>₹<?php echo $fee; ?></strong> (via Razorpay)</li>
          </ol>
        <?php endif; ?>
      </div>
      <?php if (!empty($stepList)): ?>
        <div>
          <p class="text-sm font-bold text-slate-800 mb-2">Steps to Apply</p>
          <ol class="list-decimal pl-5 space-y-1.5 text-sm text-slate-600">
            <?php foreach ($stepList as $item): ?><li><?php echo htmlspecialchars($item); ?></li><?php endforeach; ?>
          </ol>
        </div>
      <?php endif; ?>
      <?php if (!empty($selList)): ?>
        <div>
          <p class="text-sm font-bold text-slate-800 mb-2">Selection Process</p>
          <ol class="list-decimal pl-5 space-y-1.5 text-sm text-slate-600">
            <?php foreach ($selList as $item): ?><li><?php echo htmlspecialchars($item); ?></li><?php endforeach; ?>
          </ol>
        </div>
      <?php endif; ?>
    </section>

    <!-- Contact Details -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-2">
      <h2 class="text-xl sm:text-2xl font-bold text-[#0F172A] border-l-4 border-blue-600 pl-3 mb-3">Contact Details</h2>
      <p class="text-sm text-slate-600"><strong>Email:</strong> <?php echo htmlspecialchars(!empty($sch['contact_email']) ? $sch['contact_email'] : 'saraswatischool02@gmail.com'); ?></p>
      <p class="text-sm text-slate-600"><strong>Contact:</strong> <?php echo htmlspecialchars(!empty($sch['contact_phone']) ? $sch['contact_phone'] : '8222960965, 9255521868'); ?></p>
    </section>

    <!-- Section 1: Important Dates & Exam Guidelines -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-4">
        <h2 class="text-xl font-bold text-[#0F172A] border-l-4 border-amber-500 pl-3">Important Dates &amp; Milestones</h2>
        <div class="space-y-3 text-sm">
          <div class="flex items-center justify-between py-2 border-b border-slate-100">
            <span class="text-slate-600">Application Status</span>
            <span class="bg-emerald-100 text-emerald-700 font-bold text-xs px-3 py-1 rounded-full"><?php echo htmlspecialchars($sch['status'] ?? 'Live'); ?></span>
          </div>
          <div class="flex items-center justify-between py-2 border-b border-slate-100">
            <span class="text-slate-600">Registration Deadline</span>
            <span class="font-bold text-[#0F172A]"><?php echo htmlspecialchars($sch['deadline'] ?? '31 Dec 2026'); ?></span>
          </div>
          <div class="flex items-center justify-between py-2 border-b border-slate-100">
            <span class="text-slate-600">Academic Session</span>
            <span class="font-bold text-[#0F172A]"><?php echo htmlspecialchars($sch['year'] ?? '2026-27'); ?></span>
          </div>
          <div class="flex items-center justify-between py-2">
            <span class="text-slate-600">Registration Fee</span>
            <span class="font-bold text-blue-700">₹<?php echo $fee; ?> (Online via Razorpay)</span>
          </div>
        </div>
      </div>

      <div class="bg-gradient-to-br from-[#0B2A4A] to-[#123B66] rounded-2xl p-6 sm:p-8 text-white shadow-md space-y-4">
        <h2 class="text-xl font-bold border-l-4 border-amber-400 pl-3">Exam Day Guidelines</h2>
        <ul class="space-y-2.5 text-sm text-slate-200">
          <li class="flex items-start gap-2"><span class="text-amber-300">✓</span><span>Carry your printed/digital Registration ID &amp; School ID card.</span></li>
          <li class="flex items-start gap-2"><span class="text-amber-300">✓</span><span>Report at Murthal Road, Sonepat campus 30 minutes before exam time.</span></li>
          <li class="flex items-start gap-2"><span class="text-amber-300">✓</span><span>Bring your own blue/black ballpoint pen (drawing sheet provided for Drawing Competition).</span></li>
          <li class="flex items-start gap-2"><span class="text-amber-300">✓</span><span>Every participant receives an official Certificate of Participation.</span></li>
        </ul>
      </div>
    </section>

    <!-- Section 2: Scholar Stories (Blue Gradient + View Story Modal) -->
    <section class="bg-gradient-to-r from-[#0A3463] via-[#12529C] to-[#1D63ED] rounded-3xl p-7 sm:p-10 text-white shadow-xl">
      <div class="text-center max-w-xl mx-auto mb-8">
        <span class="inline-block bg-white/15 text-blue-100 text-[11px] font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-2">Student Voices</span>
        <h2 class="text-2xl sm:text-3xl font-bold">Scholar Stories</h2>
        <p class="text-blue-100 text-xs sm:text-sm mt-1">Inspiring journeys of students who won scholarships at Saraswati Shiksha Sansthan.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <?php foreach (array_slice($schStories, 0, 3) as $st): ?>
          <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl overflow-hidden flex flex-col sm:flex-row sm:h-48 shadow-lg">
            <img src="<?php echo htmlspecialchars($st['img'] ?? 'assets/images/ims12.jpg'); ?>" alt="<?php echo htmlspecialchars($st['name'] ?? ''); ?>" class="w-full sm:w-28 h-40 sm:h-full object-cover object-top shrink-0" />
            <div class="p-4 flex flex-col justify-between flex-1 min-w-0">
              <div>
                <h3 class="font-bold text-sm text-white truncate"><?php echo htmlspecialchars($st['name'] ?? ''); ?></h3>
                <p class="text-[11px] italic text-blue-200 mb-1.5 truncate"><?php echo htmlspecialchars($st['subtitle'] ?? ''); ?></p>
                <p class="text-xs text-blue-50 leading-relaxed line-clamp-3"><?php echo htmlspecialchars($st['quote'] ?? ''); ?></p>
              </div>
              <button type="button" onclick='openDetailStoryModal(<?php echo json_encode($st, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)' class="mt-2 text-left text-xs font-bold text-amber-300 hover:text-white transition">
                View Story →
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Section 3: Related Scholarships -->
    <?php if (!empty($relatedScholarships)): ?>
      <section class="space-y-5">
        <div class="flex items-center justify-between">
          <h2 class="text-xl sm:text-2xl font-bold text-[#0F172A] border-l-4 border-blue-600 pl-3">More Scholarships You Can Apply For</h2>
          <a href="scholarship.php" class="text-xs font-bold text-blue-600 hover:underline">View All →</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <?php foreach ($relatedScholarships as $rs): ?>
            <a href="scholarship-details.php?id=<?php echo urlencode($rs['id'] ?? ''); ?>" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-blue-400 hover:-translate-y-1 transition-all duration-300 flex flex-col">
              <div class="h-36 overflow-hidden bg-slate-100">
                <img src="<?php echo htmlspecialchars($rs['img'] ?? 'assets/images/ims12.jpg'); ?>" alt="<?php echo htmlspecialchars($rs['title'] ?? ''); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
              </div>
              <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                <div>
                  <h3 class="font-bold text-sm text-[#0F172A] group-hover:text-blue-600 transition line-clamp-2"><?php echo htmlspecialchars($rs['title'] ?? ''); ?></h3>
                  <p class="text-xs text-slate-500 mt-1">🏅 <?php echo htmlspecialchars($rs['award'] ?? ''); ?></p>
                </div>
                <div class="flex items-center justify-between text-xs pt-2 border-t border-slate-100">
                  <span class="text-slate-500">📅 <?php echo htmlspecialchars($rs['deadline'] ?? ''); ?></span>
                  <span class="text-blue-600 font-bold">View Details →</span>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- New Section: Past Achievers & Campus Moments Slider (Swiper) -->
    <section data-aos="fade-up" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm overflow-hidden">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
          <span class="text-xs font-bold uppercase tracking-widest text-blue-600">Campus Highlights</span>
          <h2 class="text-xl sm:text-2xl font-bold text-[#0F172A] mt-0.5">Past Achievers &amp; Award Moments</h2>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" class="dg-prev w-9 h-9 rounded-full border border-slate-300 hover:bg-blue-600 hover:text-white hover:border-blue-600 text-slate-700 flex items-center justify-center transition">←</button>
          <button type="button" class="dg-next w-9 h-9 rounded-full border border-slate-300 hover:bg-blue-600 hover:text-white hover:border-blue-600 text-slate-700 flex items-center justify-center transition">→</button>
        </div>
      </div>
      <div class="swiper detailGallerySwiper pb-9">
        <div class="swiper-wrapper">
          <?php
          $detailPics = [
            ['img' => 'assets/images/ims1.jpg', 'cap' => 'Merit Award Felicitation'],
            ['img' => 'assets/images/ims12.jpg', 'cap' => 'District Talent Test Participants'],
            ['img' => 'assets/images/ims14.jpg', 'cap' => 'Academic Toppers & Mentors'],
            ['img' => 'assets/images/Sports.jpg', 'cap' => 'Sports & Co-Curricular Champions'],
            ['img' => 'assets/images/ims15.jpg', 'cap' => 'Annual Prize Distribution'],
          ];
          foreach ($detailPics as $dp): ?>
            <div class="swiper-slide">
              <div class="group relative h-52 rounded-2xl overflow-hidden shadow-md border border-slate-200">
                <img src="<?php echo $dp['img']; ?>" alt="<?php echo $dp['cap']; ?>" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500" />
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent p-3.5 text-white text-xs font-bold">
                  <?php echo $dp['cap']; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </section>

    <!-- Ready to Apply Banner -->
    <section class="bg-white rounded-2xl border-l-4 border-blue-600 border border-slate-200 p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
      <div>
        <h3 class="text-xl font-bold text-[#0F172A]">Ready to apply?</h3>
        <p class="text-sm text-slate-600 mt-1">📅 Applications close on <strong><?php echo htmlspecialchars($sch['deadline'] ?? '31 Dec 2026'); ?></strong>.</p>
      </div>
      <button type="button" onclick="openApplyModal(<?php echo htmlspecialchars(json_encode($sch['title'] ?? 'Scholarship')); ?>, <?php echo $fee; ?>)"
              class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-7 py-3 rounded-full shadow transition text-sm shrink-0">
        Apply Now →
      </button>
    </section>

    <!-- Share Section -->
    <section class="text-center space-y-4 py-4">
      <p class="text-sm text-slate-600">Know someone who should apply? Share it.</p>
      <div class="flex flex-wrap justify-center gap-3 text-xs font-semibold">
        <a target="_blank" href="https://wa.me/?text=<?php echo urlencode($sch['title'] . ' - ' . $currentUrl); ?>" class="bg-white border border-slate-200 px-4 py-2 rounded-full hover:bg-slate-50">WhatsApp</a>
        <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($currentUrl); ?>" class="bg-white border border-slate-200 px-4 py-2 rounded-full hover:bg-slate-50">Facebook</a>
        <button type="button" onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied!');" class="bg-white border border-slate-200 px-4 py-2 rounded-full hover:bg-slate-50">🔗 Copy link</button>
      </div>
    </section>
  </div>
</main>

    <!-- Detail Story Modal -->
    <div id="detailStoryModal" class="hidden fixed inset-0 z-50 bg-black/65 backdrop-blur-sm flex items-center justify-center p-4">
      <div class="bg-white rounded-3xl max-w-3xl w-full h-[520px] max-h-[85vh] overflow-hidden shadow-2xl flex flex-col md:flex-row relative">
        <button type="button" onclick="closeDetailStoryModal()" class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">✕</button>
        <div class="md:w-5/12 shrink-0 bg-gradient-to-b from-[#0A3463] to-[#1D63ED] p-6 sm:p-8 text-white flex flex-col items-center justify-center text-center">
          <img id="dStoryImg" src="" alt="" class="w-44 h-48 object-cover object-center rounded-2xl border-2 border-white/30 shadow-lg mb-4 bg-white/10" />
          <span class="text-[10px] font-bold uppercase tracking-widest text-blue-200">Scholar Story</span>
          <h3 id="dStoryName" class="text-2xl font-bold mt-1"></h3>
          <span id="dStorySub" class="mt-2 inline-block bg-white/15 text-xs font-semibold px-3 py-1 rounded-full"></span>
        </div>
        <div class="md:w-7/12 flex-1 min-h-0 p-6 sm:p-8 pr-10 overflow-y-auto">
          <div class="text-4xl text-blue-200 font-serif leading-none mb-3">“</div>
          <p id="dStoryQuote" class="text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line"></p>
        </div>
      </div>
    </div>

<!-- Apply & Razorpay/QR Modal -->
<div id="applyModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
    <button type="button" onclick="closeApplyModal()" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">✕</button>
    <h3 id="modalSchTitle" class="text-xl font-bold text-[#0F172A] pr-8">Apply for Scholarship</h3>
    <p class="text-xs text-slate-500 mt-1 mb-5">Registration Fee: <strong id="modalSchFeeText">₹<?php echo $fee; ?></strong></p>

    <div id="schSuccessBox" class="hidden mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs"></div>
    <div id="schErrorBox" class="hidden mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs"></div>

    <form id="scholarshipForm" class="space-y-3.5">
      <input type="hidden" name="competition" id="modalCompetition" value="" />
      <input type="hidden" name="amount" id="modalAmount" value="<?php echo $fee; ?>" />
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <input type="text" name="student_name" required placeholder="Student Name *" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
        <input type="text" name="father_name" required placeholder="Father's Name *" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <input type="tel" name="phone" required placeholder="Phone Number *" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
        <input type="email" name="email" placeholder="Email Address" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <select name="stream" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
          <option value="Medical">Medical</option>
          <option value="Non-Medical">Non-Medical</option>
          <option value="Commerce">Commerce</option>
          <option value="Arts">Arts</option>
          <option value="Drawing">Drawing Competition</option>
        </select>
        <input type="text" name="school_name" placeholder="Current School Name" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
      </div>
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow transition text-sm">
        Pay &amp; Confirm Registration
      </button>
    </form>

    <div id="qrPaymentStep" class="hidden text-center space-y-4">
      <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 inline-block mx-auto">
        <img id="qrCodeImg" src="" alt="Scan QR to Pay" class="w-44 h-44 mx-auto rounded-lg" />
      </div>
      <p class="text-xs text-slate-600">Scan this QR with any UPI App to pay <strong id="qrAmountText">₹<?php echo $fee; ?></strong>.</p>
      <input type="text" id="qrUtrInput" placeholder="Enter UPI Transaction / UTR ID (optional)" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs text-center" />
      <div class="flex gap-2">
        <button type="button" onclick="backToForm()" class="w-1/3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2.5 rounded-xl text-xs">← Back</button>
        <button type="button" onclick="confirmQrPayment()" class="w-2/3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-xs shadow">✓ Payment Done — Confirm</button>
      </div>
    </div>
  </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
const RAZORPAY_KEY = <?php echo json_encode($razorpayKeyId); ?>;
const UPI_ID = <?php echo json_encode($upiId); ?>;
let pendingPayload = null;

function openApplyModal(title, fee) {
  document.getElementById('modalSchTitle').textContent = title;
  document.getElementById('modalSchFeeText').textContent = '₹' + fee;
  document.getElementById('modalCompetition').value = title;
  document.getElementById('modalAmount').value = fee;
  document.getElementById('schSuccessBox').classList.add('hidden');
  document.getElementById('schErrorBox').classList.add('hidden');
  document.getElementById('scholarshipForm').classList.remove('hidden');
  document.getElementById('qrPaymentStep').classList.add('hidden');
  document.getElementById('applyModal').classList.remove('hidden');
}
function closeApplyModal() { document.getElementById('applyModal').classList.add('hidden'); }
function openDetailStoryModal(st) {
  document.getElementById('dStoryImg').src = st.img || 'assets/images/ims12.jpg';
  document.getElementById('dStoryName').textContent = st.name || '';
  document.getElementById('dStorySub').textContent = st.subtitle || '';
  document.getElementById('dStoryQuote').textContent = st.quote || '';
  document.getElementById('detailStoryModal').classList.remove('hidden');
}
function closeDetailStoryModal() { document.getElementById('detailStoryModal').classList.add('hidden'); }
function backToForm() {
  document.getElementById('qrPaymentStep').classList.add('hidden');
  document.getElementById('scholarshipForm').classList.remove('hidden');
}
function confirmQrPayment() {
  if (!pendingPayload) return;
  const utr = document.getElementById('qrUtrInput').value.trim();
  saveRegistration(pendingPayload, utr ? ('UPI_' + utr) : ('QR_PAID_' + Date.now()));
}
function saveRegistration(payload, paymentId) {
  const errBox = document.getElementById('schErrorBox');
  const okBox = document.getElementById('schSuccessBox');
  payload.razorpay_payment_id = paymentId || '';
  fetch('api/scholarship-register.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  })
  .then(r => r.json())
  .then(res => {
    if (res.success) {
      document.getElementById('qrPaymentStep').classList.add('hidden');
      document.getElementById('scholarshipForm').classList.remove('hidden');
      okBox.innerHTML = '<strong>Registration Confirmed!</strong> ID: <strong>' + res.registration_id + '</strong> | Payment: <strong>' + (paymentId || 'Confirmed') + '</strong>';
      okBox.classList.remove('hidden');
      document.getElementById('scholarshipForm').reset();
      pendingPayload = null;
    } else {
      errBox.textContent = res.message || 'Could not save registration.';
      errBox.classList.remove('hidden');
    }
  });
}

document.getElementById('scholarshipForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const form = e.target;
  const fee = Number(form.amount.value || 200);
  const payload = {
    student_name: form.student_name.value.trim(),
    father_name: form.father_name.value.trim(),
    phone: form.phone.value.trim(),
    email: form.email.value.trim(),
    competition: form.competition.value,
    stream: form.stream.value,
    school_name: form.school_name.value.trim(),
    amount: fee
  };
  pendingPayload = payload;
  if (!RAZORPAY_KEY || RAZORPAY_KEY.includes('YOUR_KEY_HERE') || typeof Razorpay === 'undefined') {
    const errBox = document.getElementById('schErrorBox');
    errBox.textContent = 'Razorpay API Key is not configured. Please set razorpay_key_id in data/site_data.json.';
    errBox.classList.remove('hidden');
    return;
  }
  new Razorpay({
    key: RAZORPAY_KEY, amount: fee * 100, currency: 'INR',
    name: 'Saraswati Shiksha Sansthan', description: payload.competition,
    prefill: { name: payload.student_name, email: payload.email, contact: payload.phone },
    theme: { color: '#2563EB' },
    handler: function(response) { saveRegistration(payload, response.razorpay_payment_id); }
  }).open();
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 700, once: false, offset: 60 });
  if (typeof Swiper !== 'undefined') {
    new Swiper('.detailGallerySwiper', {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      autoplay: { delay: 3000, disableOnInteraction: false },
      speed: 700,
      pagination: { el: '.detailGallerySwiper .swiper-pagination', clickable: true },
      navigation: { nextEl: '.dg-next', prevEl: '.dg-prev' },
      breakpoints: { 640: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
    });
  }
</script>
