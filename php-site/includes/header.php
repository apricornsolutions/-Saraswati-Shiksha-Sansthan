<?php
require_once __DIR__ . '/config.php';
$currentPage = basename($_SERVER['PHP_SELF']);

// Real-time Website Visit Counter
$visitsFile = __DIR__ . '/../data/visits.json';
$visitsData = file_exists($visitsFile) ? (json_decode(file_get_contents($visitsFile), true) ?: []) : [];
$todayKey = date('Y-m-d');
$visitsData[$todayKey] = ($visitsData[$todayKey] ?? 0) + 1;
@file_put_contents($visitsFile, json_encode($visitsData, JSON_PRETTY_PRINT));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($pageTitle ?? $schoolInfo['name']); ?></title>
  <link rel="icon" type="image/png" href="assets/favicon.png" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Handlee&family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Lora', Georgia, serif;
    }
    h1, h2, h3, h4, .font-serif {
      font-family: 'Handlee', cursive !important;
    }
    @keyframes marquee {
      0% { transform: translateX(0%); }
      100% { transform: translateX(-50%); }
    }
    .animate-marquee {
      display: inline-flex;
      white-space: nowrap;
      animation: marquee 28s linear infinite;
    }
    .animate-marquee:hover {
      animation-play-state: paused;
    }
  </style>
</head>
<body class="bg-white text-slate-900 antialiased flex flex-col min-h-screen">

<header id="mainHeader" class="sticky top-0 z-40 w-full bg-gradient-to-b from-slate-50 to-white border-b border-slate-200/80 shadow-sm transition-transform duration-300">
  <!-- Top Navy Announcement Bar -->
  <div class="bg-gradient-to-r from-[#081C34] via-[#0B2A4A] to-[#123962] text-white text-xs py-2 px-4">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 sm:gap-3">
      <div class="w-full sm:flex-1 min-w-0 overflow-hidden">
        <?php
        $tickerText = !empty($notices)
            ? implode('  •  ', array_map(fn($n) => '📢 [' . $n['category'] . '] ' . $n['title'] . ' (' . $n['date'] . ')', $notices))
            : $schoolInfo['announcement'];
        ?>
        <div class="animate-marquee font-medium text-slate-200">
          <span class="pr-12"><?php echo htmlspecialchars($tickerText); ?></span>
          <span class="pr-12"><?php echo htmlspecialchars($tickerText); ?></span>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Header -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between lg:justify-start lg:gap-6 py-4">
      <a href="index.php" class="flex items-center shrink-0">
        <img src="assets/logo.png" alt="<?php echo htmlspecialchars($schoolInfo['name']); ?>" class="h-11 sm:h-12 w-auto object-contain" />
      </a>

      <!-- Desktop Nav -->
      <nav class="hidden lg:flex items-center justify-between flex-1 gap-1">
        <?php
        $nav = [
          ['href' => 'index.php', 'label' => 'HOME'],
          ['href' => 'about.php', 'label' => 'ABOUT US', 'sub' => ['Who We Are', 'Our Vision & Mission', 'Parent School Partnership', 'Mandatory Disclosure', 'Mandatory Committee']],
          ['href' => 'admissions.php', 'label' => 'ADMISSION', 'sub' => ['Admission Policies', 'School Fee', 'School Rules', 'Online Registration']],
          ['href' => 'academics.php', 'label' => 'ACADEMIC', 'sub' => ['Circulars', 'Syllabus', 'Examination']],
          ['href' => 'facilities.php', 'label' => 'FACILITIES', 'sub' => ['Infrastructure', 'Transport', 'Computer Lab', 'Library', 'Physics Lab', 'Chemistry Lab', 'Biology Lab', 'Activity Room', 'Sports', 'Music and Dance', 'Yoga']],
          ['href' => 'beyond-academic.php', 'label' => 'BEYOND ACADEMIC', 'sub' => ['Annual Sports Day', 'Annual Function', 'Annual Exhibition', 'Student Executive Body', 'Co-curricular Activities', 'Organic Farming', 'Counselling', 'Teaching Executives', 'Outstanding Achievements']],
          ['href' => 'result.php', 'label' => 'RESULT'],
          ['href' => 'gallery.php', 'label' => 'GALLERY', 'sub' => ['Img Gallery', 'Video Gallery']],
          ['href' => 'cbse.php', 'label' => 'CBSE'],
          ['href' => 'scholarship.php', 'label' => 'SCHOLARSHIP'],
          ['href' => 'contact.php', 'label' => 'CONTACTS'],
        ];
        foreach ($nav as $item):
          $active = ($currentPage === $item['href']);
        ?>
        <div class="relative group">
          <a href="<?php echo $item['href']; ?>" class="inline-flex items-center gap-1 px-2.5 py-2 rounded-lg text-[11px] font-bold tracking-wide whitespace-nowrap transition <?php echo $active ? 'bg-[#0B2A4A] text-white' : 'text-slate-700 hover:bg-slate-100 hover:text-[#0B2A4A]'; ?>">
            <?php echo $item['label']; ?>
            <?php if (!empty($item['sub'])): ?><span class="text-xs font-bold">+</span><?php endif; ?>
          </a>
          <?php if (!empty($item['sub'])): ?>
          <div class="absolute left-0 top-full mt-1 w-52 bg-white rounded-xl shadow-xl border border-slate-200/80 py-2 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-all duration-200">
            <?php foreach ($item['sub'] as $subLabel):
              $subHref = $item['href'];
              if ($subLabel === 'Who We Are') $subHref = 'about.php';
              elseif ($subLabel === 'Our Vision & Mission') $subHref = 'vision-mission.php';
              elseif ($subLabel === "Chairman's Message") $subHref = 'chairman-message.php';
              elseif ($subLabel === "Principal's Message") $subHref = 'principal-message.php';
              elseif ($subLabel === "Head Mistress's Message") $subHref = 'headmistress-message.php';
              elseif ($subLabel === 'Parent School Partnership') $subHref = 'parent-school-partnership.php';
              elseif ($subLabel === 'Mandatory Disclosure') $subHref = 'mandatory-disclosure.php';
              elseif ($subLabel === 'Mandatory Committee') $subHref = 'cbse.php';
              elseif ($subLabel === 'School Rules') $subHref = 'school-rules.php';
              elseif ($subLabel === 'Online Registration') $subHref = 'online-registration.php';
              elseif ($subLabel === 'School Fee') $subHref = 'school-fee.php';
              elseif ($subLabel === 'Circulars') $subHref = 'circulars.php';
              elseif ($subLabel === 'Syllabus') $subHref = 'syllabus.php';
              elseif ($subLabel === 'Examination') $subHref = 'examination.php';
              elseif ($item['label'] === 'FACILITIES') $subHref = strtolower(str_replace(' ', '-', $subLabel)) . '.php';
              elseif ($item['label'] === 'BEYOND ACADEMIC') $subHref = strtolower(str_replace(' ', '-', $subLabel)) . '.php';
              elseif ($subLabel === 'Img Gallery') $subHref = 'gallery.php';
              elseif ($subLabel === 'Video Gallery') $subHref = 'video-gallery.php';
            ?>
              <a href="<?php echo $subHref; ?>" class="block px-5 py-2.5 text-xs font-semibold text-slate-700 hover:bg-amber-50 hover:text-[#0B2A4A] transition"><?php echo $subLabel; ?></a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>

        <button onclick="openDrawer()" class="p-2.5 rounded-lg bg-slate-100 hover:bg-[#0B2A4A] text-[#0B2A4A] hover:text-white transition" aria-label="Open Quick Enquiry">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
      </nav>

      <button onclick="openDrawer()" class="lg:hidden p-2.5 rounded-lg bg-slate-100 text-[#0B2A4A]" aria-label="Open Menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>
  </div>
</header>

<!-- Right Slide-Over Drawer -->
<div id="sideDrawer" class="fixed inset-0 z-50 hidden">
  <div onclick="closeDrawer()" class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm"></div>
  <aside class="absolute right-0 top-0 h-full w-full max-w-md bg-white shadow-2xl overflow-y-auto p-8 pt-14 space-y-6">
    <button onclick="closeDrawer()" class="absolute top-0 left-0 w-11 h-11 bg-amber-500 hover:bg-amber-600 text-white flex items-center justify-center font-bold text-xl">✕</button>
    <div class="flex justify-center">
      <img src="assets/logo.png" alt="<?php echo htmlspecialchars($schoolInfo['name']); ?>" class="h-14 w-auto object-contain" />
    </div>
    <p class="text-sm text-slate-600 text-center bg-slate-50 p-4 rounded-xl border border-slate-100">
      At <?php echo $schoolInfo['shortName']; ?>, we nurture every child's potential through a holistic CBSE learning approach.
    </p>
    <div class="lg:hidden grid grid-cols-2 gap-2">
      <a href="index.php" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-[#0B2A4A] hover:text-white text-xs font-bold text-slate-700 text-center transition">HOME</a>
      <a href="about.php" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-[#0B2A4A] hover:text-white text-xs font-bold text-slate-700 text-center transition">ABOUT US</a>
      <a href="admissions.php" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-[#0B2A4A] hover:text-white text-xs font-bold text-slate-700 text-center transition">ADMISSION</a>
      <a href="academics.php" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-[#0B2A4A] hover:text-white text-xs font-bold text-slate-700 text-center transition">ACADEMIC</a>
      <a href="facilities.php" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-[#0B2A4A] hover:text-white text-xs font-bold text-slate-700 text-center transition">FACILITIES</a>
      <a href="beyond-academic.php" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-[#0B2A4A] hover:text-white text-xs font-bold text-slate-700 text-center transition">BEYOND ACADEMIC</a>
      <a href="result.php" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-[#0B2A4A] hover:text-white text-xs font-bold text-slate-700 text-center transition">RESULT</a>
      <a href="gallery.php" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-[#0B2A4A] hover:text-white text-xs font-bold text-slate-700 text-center transition">GALLERY</a>
      <a href="cbse.php" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-[#0B2A4A] hover:text-white text-xs font-bold text-slate-700 text-center transition">CBSE</a>
      <a href="contact.php" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-[#0B2A4A] hover:text-white text-xs font-bold text-slate-700 text-center transition">CONTACTS</a>
    </div>
    <div class="border-t border-slate-200 pt-5">
      <h3 class="text-base font-bold text-[#0B2A4A] mb-3">Quick Admission Enquiry</h3>
      <div id="drawerFeedback" class="hidden mb-3 p-3 rounded-xl text-sm"></div>
      <form id="drawerForm" class="space-y-3">
        <input type="text" name="name" required placeholder="Parent / Student Name *" class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300" />
        <input type="tel" name="phone" required placeholder="Phone Number *" class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300" />
        <input type="email" name="email" required placeholder="Email Address *" class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300" />
        <textarea name="message" rows="3" required placeholder="Your Query *" class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300"></textarea>
        <button type="submit" class="w-full bg-[#0B2A4A] hover:bg-slate-900 text-white font-bold py-2.5 rounded-xl transition">Submit Enquiry</button>
      </form>
    </div>
  </aside>
</div>

<script>
  const header = document.getElementById('mainHeader');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 20) header.classList.add('-translate-y-full');
    else header.classList.remove('-translate-y-full');
  }, { passive: true });

  function openDrawer() { document.getElementById('sideDrawer').classList.remove('hidden'); }
  function closeDrawer() { document.getElementById('sideDrawer').classList.add('hidden'); }

  document.getElementById('drawerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const payload = Object.fromEntries(fd.entries());
    payload.subject = 'Sidebar Quick Enquiry';
    const fb = document.getElementById('drawerFeedback');
    try {
      const res = await fetch('api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      if (!res.ok) throw new Error('Failed');
      fb.className = 'mb-3 p-3 rounded-xl text-sm bg-emerald-50 text-emerald-800 border border-emerald-200';
      fb.textContent = 'Enquiry submitted! We will contact you shortly.';
      fb.classList.remove('hidden');
      e.target.reset();
    } catch {
      fb.className = 'mb-3 p-3 rounded-xl text-sm bg-red-50 text-red-800 border border-red-200';
      fb.textContent = 'Failed to submit enquiry.';
      fb.classList.remove('hidden');
    }
  });
</script>
<main class="flex-1">
