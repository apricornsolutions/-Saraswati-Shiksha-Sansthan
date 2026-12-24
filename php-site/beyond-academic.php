<?php
$pageTitle = 'Beyond Academic | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';

$beyondSections = [
  [
    'id' => 'annual-sports-day',
    'title' => 'Annual Sports Day',
    'badge' => 'Fitness & Teamwork',
    'img' => 'assets/images/ims12.jpg',
    'text' => 'Sports are a crucial part of a student\'s growth and development. The students are given practice through participation in sports and games regularly during the year. Every alternative year sports day is celebrated where every child is motivated to participate to improve physical & mental health, time management, discipline, leadership, and self-confidence.',
  ],
  [
    'id' => 'annual-function',
    'title' => 'Annual Function',
    'badge' => '100% Participation',
    'img' => 'assets/images/ims13.jpg',
    'text' => 'Every alternative year Annual function is organised. Every student is given platform through 100% participation. It helps students showcase their talents, overcome stage fright, gain confidence, and learn teamwork while bringing teachers, students, management, and parents together.',
  ],
  [
    'id' => 'annual-exhibition',
    'title' => 'Annual Exhibition',
    'badge' => 'Innovation & Models',
    'img' => 'assets/images/ims14.jpg',
    'text' => 'The school organizes exhibitions every year for displaying models, projects, and artwork of all students. Exhibition improves creativity, allows students to think beyond textbooks, and sharpens analytical, creative, and scientific skills.',
  ],
  [
    'id' => 'student-executive-body',
    'title' => 'Student Executive Body',
    'badge' => 'Student Leadership',
    'img' => 'assets/images/ims15.jpg',
    'text' => 'The cabinet is responsible for maintaining discipline in the school and shoulders the responsibility of organizing cultural programs and competitions. Being the student representative, the cabinet acts as an important link between students and school management.',
  ],
  [
    'id' => 'co-curricular',
    'title' => 'Co-curricular Activities',
    'badge' => 'Clubs & Recreation',
    'img' => 'assets/images/ims13.jpg',
    'text' => 'Co-curricular Activities at our campus consist of clubs and recreational experiences carried on within leisure, helping students socialize, build confidence, and grow holistically.',
  ],
  [
    'id' => 'organic-farming',
    'title' => 'Organic Farming',
    'badge' => 'Eco-Consciousness',
    'img' => 'assets/images/ims12.jpg',
    'text' => 'Organic farming is a motivated initiative of our school to pass on the baton of sustainable living to the future generation. Students participate in farming and gardening projects that connect them with nature and teach environmental respect.',
  ],
  [
    'id' => 'counselling',
    'title' => 'Counselling',
    'badge' => 'Student Well-being',
    'img' => 'assets/images/ims14.jpg',
    'text' => 'Counseling and guidance sessions are offered to students as per their age group requirement to resolve personal and interpersonal problems, diagnose learning difficulties, and identify strengths and aptitudes.',
  ],
  [
    'id' => 'teaching-executives',
    'title' => 'Teaching Executives',
    'badge' => '1:30 Faculty Ratio',
    'img' => 'assets/images/ims15.jpg',
    'text' => 'The teaching staff comprises expert Facilitators, Co-ordinators (Kirti - PRT, Nisha - PRT, Shivshakti - TGT, Lalita - PGT), and Teaching Executives working with a 1:30 Faculty-Student ratio.',
  ],
  [
    'id' => 'outstanding-achievements',
    'title' => 'Outstanding Achievements',
    'badge' => 'Pride of S-7',
    'img' => 'assets/images/ims1.jpg',
    'text' => 'The school has created a benchmark for itself in terms of accomplishments drawn by its students in academics, sports, performing arts, adventurous activities, overseas admissions, and placements.',
  ],
];

$siteDataFile = __DIR__ . '/data/site_data.json';
if (file_exists($siteDataFile)) {
  $sd = json_decode(file_get_contents($siteDataFile), true);
  if (!empty($sd['beyondCards']) && is_array($sd['beyondCards'])) {
    $beyondSections = [];
    foreach ($sd['beyondCards'] as $bc) {
      $beyondSections[] = [
        'id' => $bc['id'] ?? uniqid('by_'),
        'title' => $bc['title'] ?? 'Activity',
        'badge' => $bc['badge'] ?? 'Beyond Academic',
        'img' => !empty($bc['img']) ? $bc['img'] : 'assets/images/ims12.jpg',
        'text' => $bc['text'] ?? ($bc['description'] ?? ''),
      ];
    }
  }
}
?>

<!-- Hero Banner -->
<section class="relative h-60 sm:h-72 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims13.jpg" alt="Beyond Academic" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center text-center px-4">
    <p class="text-amber-300 text-xs sm:text-sm font-bold uppercase tracking-widest mb-2">Co-Curricular Excellence</p>
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">Beyond Academics</h1>
  </div>
</section>

<!-- Alternating Animated Sections (AOS Pop-Up on Scroll) -->
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
<section class="py-16 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
    <?php
    $allBeyond = $beyondSections;
    foreach ($allBeyond as $idx => $sec): ?>
      <div id="<?php echo $sec['id']; ?>" data-aos="zoom-in-up" data-aos-duration="700" class="scroll-mt-24 group bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-center transition-all duration-300 hover:shadow-xl hover:border-amber-400">
        <div class="lg:col-span-5 h-64 lg:h-72 overflow-hidden <?php echo $idx % 2 === 1 ? 'lg:order-2' : ''; ?>">
          <img src="<?php echo $sec['img']; ?>" alt="<?php echo $sec['title']; ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
        </div>
        <div class="lg:col-span-7 p-6 sm:p-10 space-y-3 <?php echo $idx % 2 === 1 ? 'lg:order-1' : ''; ?>">
          <span class="inline-block bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full">
            <?php echo $sec['badge']; ?>
          </span>
          <h2 class="text-2xl sm:text-3xl font-serif font-bold text-[#0B2A4A]"><?php echo $sec['title']; ?></h2>
          <p class="text-slate-600 text-sm sm:text-base leading-relaxed"><?php echo $sec['text']; ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 700, once: false, offset: 60 });
</script>
