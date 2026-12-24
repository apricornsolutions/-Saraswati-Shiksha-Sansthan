<?php
$pageTitle = 'Facilities | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';

$facilityList = [
  [
    'id' => 'infrastructure',
    'title' => 'Infrastructure',
    'img' => 'assets/images/ims1.jpg',
    'badge' => '4+ Acres Campus',
    'points' => ['Library', 'Sports Facility', 'Transport Facility', 'Science Labs', 'Integration of Technology', 'Counseling', 'Canteen', 'Activity Room', 'Music and Dance', 'Yoga'],
  ],
  [
    'id' => 'transport',
    'title' => 'Transport',
    'img' => 'assets/images/ims12.jpg',
    'badge' => 'Safe & GPS-Enabled',
    'text' => 'The School has excellent transport facility at some specific rules. The bus charges vary according to the distance from the school. Our buses are regularly inspected by Quality Controllers and each bus carries a staff member with an on-board phone.',
  ],
  [
    'id' => 'computer-lab',
    'title' => 'Computer Lab',
    'img' => 'assets/images/ims14.jpg',
    'badge' => 'Digital Learning',
    'text' => 'We are committed to provide best education to our students and making them aware of the latest technological developments. School has well furnished Computer Lab equipped with modern computers, multimedia facility, digital printers, webcam, and broadband internet.',
  ],
  [
    'id' => 'library',
    'title' => 'Library',
    'img' => 'assets/images/ims15.jpg',
    'badge' => 'Treasure House of Books',
    'text' => 'The opulent Library is a treasure house of books. A rich & various collection of books ranging from journals, periodicals, newspapers, magazines, encyclopedias, reference books & fictions are available. "A Library is the delivery room for the birthplace of ideas, a place where history comes to life."',
  ],
  [
    'id' => 'physics-lab',
    'title' => 'Physics Lab',
    'img' => 'assets/images/ims13.jpg',
    'badge' => 'Science & Discovery',
    'text' => 'Spacious, well-equipped Physics laboratory with modern gadgets and a full-time lab technician to guide practicals: 1. To inculcate a habit of observation. 2. To develop the skills of the child. 3. To develop logical reasoning.',
  ],
  [
    'id' => 'chemistry-lab',
    'title' => 'Chemistry Lab',
    'img' => 'assets/images/ims14.jpg',
    'badge' => 'Practical Excellence',
    'text' => 'Spacious, well-equipped Chemistry laboratory with modern apparatus, charts, and working models guided by a full-time lab technician to build scientific temper, observation, and logical reasoning.',
  ],
  [
    'id' => 'biology-lab',
    'title' => 'Biology Lab',
    'img' => 'assets/images/ims15.jpg',
    'badge' => 'Life Sciences',
    'text' => 'Spacious, well-equipped Biology laboratory with microscopes, specimens, charts, and working models to nurture scientific curiosity and hands-on learning.',
  ],
  [
    'id' => 'activity-room',
    'title' => 'Activity Room',
    'img' => 'assets/images/ims13.jpg',
    'badge' => 'Creative Spaces',
    'text' => 'Dedicated activity rooms including Art room, Dance/Music room, and Junior activity room to develop social skills, motor skills, and all-round development from the elementary level.',
  ],
  [
    'id' => 'sports',
    'title' => 'Sports',
    'img' => 'assets/images/Sports.jpg',
    'badge' => 'Outdoor & Indoor',
    'text' => '"Good Sports facilities are a blessing." Athletics, Cricket, Football, Basketball, Lawn Tennis, Volleyball, Kho-Kho, Handball, Throw ball, Table-Tennis, Badminton, Taekwondo, Karate, Carom and Yoga under trained coaches.',
  ],
  [
    'id' => 'music-and-dance',
    'title' => 'Music and Dance',
    'img' => 'assets/images/musicand%20dance.jpg',
    'badge' => 'Performing Arts',
    'text' => 'Music and dance play an important role in a child\'s overall development intellectually, socially, and emotionally. There is a spacious and well-equipped dance & music room in the school building.',
  ],
  [
    'id' => 'yoga',
    'title' => 'Yoga',
    'img' => 'assets/images/ims12.jpg',
    'badge' => 'Mind & Body Wellness',
    'text' => 'Yoga develops awareness of body, mind and breath, builds attention span and concentration power, augments creativity, relieves fatigue, fosters a positive self-image, and strengthens the body.',
  ],
];

$siteDataFile = __DIR__ . '/data/site_data.json';
if (file_exists($siteDataFile)) {
  $siteData = json_decode(file_get_contents($siteDataFile), true);
  if (!empty($siteData['facilities']) && is_array($siteData['facilities'])) {
    $facilityList = [];
    foreach ($siteData['facilities'] as $af) {
      $facilityList[] = [
        'id' => $af['id'] ?? uniqid('f_'),
        'title' => $af['title'] ?? 'Facility',
        'img' => !empty($af['img']) ? $af['img'] : 'assets/images/ims1.jpg',
        'badge' => $af['badge'] ?? 'Campus Facility',
        'text' => $af['description'] ?? ($af['text'] ?? ''),
        'points' => $af['points'] ?? [],
      ];
    }
  }
}
?>

<!-- Hero Banner -->
<section class="relative h-60 sm:h-72 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims1.jpg" alt="Campus Facilities" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center text-center px-4">
    <p class="text-amber-300 text-xs sm:text-sm font-bold uppercase tracking-widest mb-2">4+ Acres Green Campus</p>
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">Campus Facilities</h1>
  </div>
</section>

<!-- Quick Jump Pills -->
<section class="bg-white border-b border-slate-200 py-4 sticky top-0 z-30">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap gap-2 justify-center">
    <?php foreach ($facilityList as $f): ?>
      <a href="#<?php echo $f['id']; ?>" class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 hover:bg-[#0B2A4A] text-slate-700 hover:text-white transition">
        <?php echo $f['title']; ?>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- Facilities Animated Cards (AOS Pop-Up on Scroll) -->
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
<section class="py-16 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-8">
    <?php foreach ($facilityList as $idx => $f): ?>
      <div id="<?php echo $f['id']; ?>" data-aos="zoom-in-up" data-aos-delay="<?php echo ($idx % 2) * 120; ?>" data-aos-duration="700" class="scroll-mt-24 group bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-amber-400">
        <div class="relative h-56 overflow-hidden">
          <img src="<?php echo $f['img']; ?>" alt="<?php echo $f['title']; ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
          <span class="absolute top-4 left-4 bg-amber-400 text-[#0B2A4A] text-xs font-bold px-3 py-1 rounded-full shadow">
            <?php echo $f['badge']; ?>
          </span>
        </div>
        <div class="p-6 sm:p-8">
          <h2 class="text-2xl font-serif font-bold text-[#0B2A4A] mb-3"><?php echo $f['title']; ?></h2>
          <?php if (!empty($f['points'])): ?>
            <ul class="grid grid-cols-2 gap-2 text-sm text-slate-600 list-disc pl-5">
              <?php foreach ($f['points'] as $pt): ?>
                <li><?php echo $pt; ?></li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed"><?php echo $f['text']; ?></p>
          <?php endif; ?>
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
