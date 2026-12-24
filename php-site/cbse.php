<?php
$pageTitle = 'CBSE Mandatory Documents | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';

$schoolInfoTable = [
  ['NAME OF THE SCHOOL', 'Saraswati Shiksha Sansthan High School'],
  ['AFFILIATION NO', '531202'],
  ['SCHOOL CODE', '41184'],
  ['NAME OF THE PRINCIPAL', 'Dr. Ankur Rohilla'],
  ['QUALIFICATION OF THE PRINCIPAL', 'M.Ph. M.Sc. Ph.D.'],
  ['CONTACT DETAILS', '8168191962'],
  ['ADDRESS OF THE SCHOOL', 'Murthal Road, Vikas Nagar, Haryana'],
  ['EMAIL', 'SARASWATISCHOOL02@GMAIL.COM'],
  ['WEBSITE', 'WWW.SARASWATISNP.COM'],
];

$docsInfo = [
  'COPIES OF AFFILIATION AND RECENT EXTENSION.',
  'SOCIETY REGISTRATION COPY',
  'NO OBJECTION CERTIFICATE',
  'RECOGNITION CERTIFICATE UNDER RTE ACT 2009',
  'BUILDING SAFETY CERTIFICATE',
  'BUILDING BUILDUP AREA CERTIFICATE',
  'LAND CERTIFICATE',
  'FIRE SAFETY',
  'COPY OF DEO CERTIFICATE BY THE SCHOOL',
  'HEALTH N HYGIENE',
  'WATER TESTING',
];

$resultAcademics = [
  ['FEE STRUCTURE OF THE SCHOOL', 'https://www.saraswatisnp.com/downloads/cbse/FeeStructure2026-27.pdf'],
  ['ANNUAL ACADEMIC CALENDAR', 'academics.php'],
  ['SMC', 'mandatory-disclosure.php'],
  ['LIST OF PTA MEMBERS', 'parent-school-partnership.php'],
  ['RESULT OF THE BOARD EXAMINATION', 'https://www.saraswatisnp.com/downloads/cbse/result-2026.pdf'],
];

$staffTeaching = [
  ['PRINCIPAL', '1'],
  ['TOTAL NO OF TEACHERS', '62'],
  ['PGT', '16'],
  ['TGT', '17'],
  ['PRT', '17'],
  ['TEACHERS SECTION RATIO', '35:1'],
  ['DETAILS OF SPECIAL EDUCATOR', 'Ms. Kamakshi'],
  ['DETAILS OF COUNSELLOR AND WELLNESS TEACHER', 'Ms. Prerna'],
];

$faculty = [
  [1, 'MANJU', 'PGT', 'M.A'], [2, 'SUSHIL', 'PRT', 'M.A'], [3, 'LALITA', 'PGT', 'M.A'],
  [4, 'CHANDERMA SHARMA', 'PRT', 'M.A'], [5, 'Shilpa Kalra', 'OTHER', '12th'], [6, 'REETA KALRA', 'HM', 'M.A'],
  [7, 'ANKUR ROHILLA', 'PRINCIPAL', 'M.PH M.Sc'], [8, 'PREETI', 'OTHER', 'BA'], [9, 'Shiv shakti', 'TGT', 'M.A'],
  [10, 'Jyoti', 'TGT', 'M.Com'], [11, 'INDU', 'PGT', 'MSC'], [12, 'Komal', 'TGT', 'M.Sc'],
  [13, 'Anisha', 'PRT', 'MA'], [14, 'Shavika Achitra', 'TGT', 'M.Com'], [15, 'Jyoti', 'OTHER', 'B.Com'],
  [16, 'Swati Gakhar', 'TGT', 'MBA'], [17, 'Anupama Sharma', 'SPECIAL EDUCATOR', 'M.A.'], [18, 'Nandini', 'PRT', 'B.A.'],
  [19, 'Jully Prabha', 'PGT', 'M.SC'], [20, 'Nisha', 'PRT', 'M.A.'], [21, 'Raj Rani', 'PRT', 'M.A.'],
  [22, 'HARDEEP', 'PGT', 'MSC'], [23, 'ANITA RANI', 'PGT', 'M.PHIL'], [24, 'Ashruta', 'PRT', 'MBA'],
  [25, 'Aarti Garg', 'PRT', 'B.A.'], [26, 'Ritu Sharma', 'TGT', 'M.A.'], [27, 'KAVITA', 'TGT', 'BA'],
  [28, 'LATIKA LUTHRA', 'TGT', 'M.SC.'], [29, 'UPASNA', 'PGT', 'MASTERS IN YOGA SCIENCE'],
  [30, 'REENA RANI', 'OTHER', 'M.A'], [31, 'ISHA PANCHAL', 'PRT', 'MA'],
];
?>

<!-- Hero Banner -->
<section class="relative h-60 sm:h-72 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims1.jpg" alt="CBSE Mandatory Documents" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center text-center px-4">
    <p class="text-amber-300 text-xs sm:text-sm font-bold uppercase tracking-widest mb-2">Affiliation No: 531202 • School Code: 41184</p>
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">CBSE Mandatory Documents</h1>
  </div>
</section>

<!-- Quick Highlights -->
<section class="bg-white border-b border-slate-200 py-8">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-amber-400"><div class="text-2xl font-extrabold text-[#0B2A4A]">531202</div><div class="text-xs text-slate-500 mt-1">CBSE Affiliation</div></div>
    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-amber-400"><div class="text-2xl font-extrabold text-[#0B2A4A]">41184</div><div class="text-xs text-slate-500 mt-1">School Code</div></div>
    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-amber-400"><div class="text-2xl font-extrabold text-emerald-700">62</div><div class="text-xs text-slate-500 mt-1">Total Teachers</div></div>
    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-amber-400"><div class="text-2xl font-extrabold text-amber-600">100%</div><div class="text-xs text-slate-500 mt-1">Class X Result</div></div>
  </div>
</section>

<section class="py-14 bg-slate-50">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

    <!-- 1. School Information -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-xl">
      <div class="bg-[#0B2A4A] text-white font-bold py-3.5 px-6 text-center tracking-wide">SCHOOL INFORMATION</div>
      <table class="w-full text-sm border-collapse">
        <tbody class="divide-y divide-slate-200">
          <?php foreach ($schoolInfoTable as $row): ?>
            <tr class="hover:bg-slate-50">
              <th class="py-3.5 px-6 text-left font-semibold text-[#0B2A4A] w-1/2 border-r border-slate-200"><?php echo $row[0]; ?></th>
              <td class="py-3.5 px-6 text-slate-700"><?php echo $row[1]; ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- 2. Documents and Information -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-xl">
      <div class="bg-[#E59A46] text-white font-bold py-3.5 px-6 text-center tracking-wide">DOCUMENTS AND INFORMATION</div>
      <table class="w-full text-sm border-collapse">
        <tbody class="divide-y divide-slate-200">
          <?php foreach ($docsInfo as $doc): ?>
            <tr class="hover:bg-slate-50">
              <td class="py-3.5 px-6 text-slate-700 font-medium border-r border-slate-200"><?php echo $doc; ?></td>
              <?php
                $docLinks = [
                  'COPIES OF AFFILIATION AND RECENT EXTENSION.' => 'https://www.saraswatisnp.com/downloads/cbse/Affiliation.pdf',
                  'SOCIETY REGISTRATION COPY' => 'https://www.saraswatisnp.com/downloads/cbse/society%20certificate.pdf',
                  'RECOGNITION CERTIFICATE UNDER RTE ACT 2009' => 'https://www.saraswatisnp.com/downloads/cbse/Recognition.pdf',
                  'BUILDING SAFETY CERTIFICATE' => 'https://www.saraswatisnp.com/downloads/cbse/Building-safety.pdf',
                  'LAND CERTIFICATE' => 'https://www.saraswatisnp.com/downloads/cbse/land-certificate.pdf',
                  'FIRE SAFETY' => 'https://www.saraswatisnp.com/downloads/cbse/Fire-Safety.jpeg',
                  'HEALTH N HYGIENE' => 'https://www.saraswatisnp.com/downloads/cbse/Health-Hygiene.pdf',
                  'WATER TESTING' => 'https://www.saraswatisnp.com/downloads/cbse/Water-testing.pdf',
                ];
                $docUrl = $docLinks[$doc] ?? 'mandatory-disclosure.php';
                $isExternal = str_starts_with($docUrl, 'http');
              ?>
              <td class="py-3.5 px-6 w-40 text-center"><a href="<?php echo $docUrl; ?>" <?php echo $isExternal ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="text-teal-700 font-bold hover:underline">VIEW</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- 3. Result and Academics -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-xl">
      <div class="bg-[#0B2A4A] text-white font-bold py-3.5 px-6 text-center tracking-wide">RESULT AND ACADEMICS</div>
      <table class="w-full text-sm border-collapse">
        <tbody class="divide-y divide-slate-200">
          <?php foreach ($resultAcademics as $ra): ?>
            <tr class="hover:bg-slate-50">
              <td class="py-3.5 px-6 text-slate-700 font-medium border-r border-slate-200"><?php echo $ra[0]; ?></td>
              <td class="py-3.5 px-6 w-40 text-center"><a href="<?php echo $ra[1]; ?>" <?php echo str_starts_with($ra[1], 'http') ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="text-teal-700 font-bold hover:underline">VIEW</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- 4. Staff (Teaching) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-xl">
      <div class="bg-[#E59A46] text-white font-bold py-3.5 px-6 text-center tracking-wide">STAFF (TEACHING)</div>
      <table class="w-full text-sm border-collapse">
        <tbody class="divide-y divide-slate-200">
          <?php foreach ($staffTeaching as $st): ?>
            <tr class="hover:bg-slate-50">
              <th class="py-3.5 px-6 text-left font-semibold text-[#0B2A4A] w-1/2 border-r border-slate-200"><?php echo $st[0]; ?></th>
              <td class="py-3.5 px-6 text-slate-700"><?php echo $st[1]; ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- 5. Board Results (Class X & XII) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-xl">
        <div class="bg-[#0B2A4A] text-white font-bold py-3 px-5 text-center">RESULT CLASS X (2025–2026)</div>
        <table class="w-full text-xs sm:text-sm text-center">
          <thead class="bg-slate-100 text-[#0B2A4A] font-bold"><tr><th class="py-2.5">Registered</th><th>Passed</th><th>Pass %</th></tr></thead>
          <tbody><tr><td class="py-3">103</td><td>103</td><td class="font-bold text-emerald-700">100%</td></tr></tbody>
        </table>
      </div>
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-xl">
        <div class="bg-[#0B2A4A] text-white font-bold py-3 px-5 text-center">RESULT CLASS XII (2025–2026)</div>
        <table class="w-full text-xs sm:text-sm text-center">
          <thead class="bg-slate-100 text-[#0B2A4A] font-bold"><tr><th class="py-2.5">Registered</th><th>Passed</th><th>Pass %</th></tr></thead>
          <tbody><tr><td class="py-3">70</td><td>68</td><td class="font-bold text-emerald-700">97%</td></tr></tbody>
        </table>
      </div>
    </div>

    <!-- 6. School Infrastructure -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-xl">
      <div class="bg-[#E59A46] text-white font-bold py-3.5 px-6 text-center tracking-wide">SCHOOL INFRASTRUCTURE</div>
      <table class="w-full text-sm border-collapse">
        <tbody class="divide-y divide-slate-200">
          <tr><th class="py-3 px-6 text-left w-1/2 border-r border-slate-200">TOTAL CAMPUS AREA OF THE SCHOOL</th><td class="py-3 px-6">5850 Sq. Mtr</td></tr>
          <tr><th class="py-3 px-6 text-left border-r border-slate-200">NO AND SIZE OF THE CLASSROOMS (IN SQ MTR)</th><td class="py-3 px-6">48 and 56</td></tr>
          <tr><th class="py-3 px-6 text-left border-r border-slate-200">NUMBER AND SIZE OF LABORATORIES INCLUDING COMPUTER LABS</th><td class="py-3 px-6">7 and 60</td></tr>
          <tr><th class="py-3 px-6 text-left border-r border-slate-200">INTERNET FACILITIES / GIRLS TOILETS / BOYS TOILETS</th><td class="py-3 px-6">YES • 10 Girls • 10 Boys</td></tr>
          <tr><th class="py-3 px-6 text-left border-r border-slate-200">INSPECTION VIDEO LINK</th><td class="py-3 px-6"><a href="https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D" target="_blank" class="text-teal-700 font-bold underline">Watch on YouTube ↗</a></td></tr>
        </tbody>
      </table>
    </div>

    <!-- 7. Faculty Details -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-xl">
      <div class="bg-[#0B2A4A] text-white font-bold py-3.5 px-6 text-center tracking-wide">FACULTY DETAILS (31 MEMBERS)</div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
          <thead class="bg-slate-100 text-[#0B2A4A] font-bold">
            <tr><th class="py-3 px-4 text-left">SL NO.</th><th class="py-3 px-4 text-left">TEACHER NAME</th><th class="py-3 px-4 text-left">DESIGNATION</th><th class="py-3 px-4 text-left">QUALIFICATION</th></tr>
          </thead>
          <tbody class="divide-y divide-slate-200">
            <?php foreach ($faculty as $f): ?>
              <tr class="hover:bg-slate-50">
                <td class="py-2.5 px-4"><?php echo $f[0]; ?></td>
                <td class="py-2.5 px-4 font-semibold text-slate-800"><?php echo $f[1]; ?></td>
                <td class="py-2.5 px-4 text-slate-600"><?php echo $f[2]; ?></td>
                <td class="py-2.5 px-4 text-slate-600"><?php echo $f[3]; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
