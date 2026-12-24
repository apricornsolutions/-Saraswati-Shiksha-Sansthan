<?php
$pageTitle = 'Mandatory Disclosure | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner -->
<section class="relative h-64 sm:h-80 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims1.jpg" alt="Mandatory Disclosure" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex items-center justify-center">
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">Mandatory Disclosure</h1>
  </div>
</section>

<section class="py-12 lg:py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
    <!-- Left Main Tables -->
    <div class="lg:col-span-8 space-y-12">
      <!-- 1. General Information -->
      <div>
        <h1 class="text-2xl sm:text-3xl font-serif font-bold text-emerald-800 mb-6 uppercase">Mandatory Disclosure</h1>
        <div class="overflow-x-auto border border-slate-200 rounded-lg">
          <table class="w-full text-sm text-center border-collapse">
            <thead class="bg-[#E59A46] text-white font-bold">
              <tr>
                <th class="py-3.5 px-4 border-r border-white/20 w-16">S.No.</th>
                <th class="py-3.5 px-4 border-r border-white/20">INFORMATION</th>
                <th class="py-3.5 px-4">DETAILS</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-600">
              <?php
              $general = [
                ['1', 'NAME OF THE SCHOOL', strtoupper($schoolInfo['name']) . ', SONIPAT'],
                ['2', 'AFFILIATION NO. (IF APPLICABLE)', $schoolInfo['affiliationNo']],
                ['3', 'SCHOOL CODE (IF APPLICABLE)', $schoolInfo['schoolCode']],
                ['4', 'COMPLETE ADDRESS WITH PIN CODE', strtoupper($schoolInfo['address'])],
                ['5', 'SCHOOL EMAIL ID', $schoolInfo['email']],
                ['6', 'CONTACT DETAILS (LANDLINE/MOBILE)', $schoolInfo['phone'] . ' / ' . $schoolInfo['mobile']],
              ];
              foreach ($general as $row): ?>
                <tr>
                  <td class="py-3.5 px-4 border-r border-slate-200"><?php echo $row[0]; ?></td>
                  <td class="py-3.5 px-4 border-r border-slate-200 font-medium"><?php echo $row[1]; ?></td>
                  <td class="py-3.5 px-4"><?php echo $row[2]; ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- 2. Document Information -->
      <div class="overflow-x-auto border border-slate-200 rounded-lg">
        <table class="w-full text-sm text-center border-collapse">
          <thead class="bg-[#E59A46] text-white font-bold">
            <tr>
              <th class="py-3.5 px-4 border-r border-white/20 w-16">S.No.</th>
              <th class="py-3.5 px-4 border-r border-white/20">DOCUMENT INFORMATION</th>
              <th class="py-3.5 px-4 w-36">DOCUMENT LINKS</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200 text-slate-600">
            <?php
            $docs = [
              'Affiliation/Upgradation Letter & Recent Extension of Affiliation',
              'Societies/Trust Registration Certificate',
              'No Objection Certificate (NOC)',
              'Recognition Certificate Under RTE Act 2009',
              'Building Safety Certificate',
              'Fire Safety Certificate',
              'DEO Certificate for Affiliation/Upgradation/Extension',
              'Water, Health & Sanitization Certificates',
              'School Fee Structure',
              'Annual Academic Calendar',
              'List of School Management Committee',
              'List of Parents Teachers Association Members',
              'School Comprehensive Information',
              'Books Prescribed',
              'Land Certificate',
              'Last Three Year Results Board Examination',
            ];
            foreach ($docs as $i => $doc): ?>
              <tr>
                <td class="py-3 px-4 border-r border-slate-200"><?php echo $i + 1; ?></td>
                <td class="py-3 px-4 border-r border-slate-200"><?php echo $doc; ?></td>
                <td class="py-3 px-4"><a href="#" class="underline text-slate-700 hover:text-emerald-700">Click Here</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- 3. Authorised Uniform & Book Vendors -->
      <div>
        <h2 class="text-2xl font-serif font-bold text-emerald-800 mb-4">Information regarding Authorised Uniform &amp; Book Vendors</h2>
        <div class="overflow-x-auto border border-slate-200 rounded-lg">
          <table class="w-full text-sm text-center border-collapse">
            <thead class="bg-[#E59A46] text-white font-bold">
              <tr>
                <th class="py-3.5 px-4 border-r border-white/20">DOCUMENT</th>
                <th class="py-3.5 px-4 w-36">PDF</th>
              </tr>
            </thead>
            <tbody class="text-slate-600">
              <tr>
                <td class="py-3.5 px-4 border-r border-slate-200">Information regarding Authorised Uniform &amp; Book Vendors</td>
                <td class="py-3.5 px-4"><a href="#" class="underline hover:text-emerald-700">PDF ICON</a></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- 4. Staff (Teaching) -->
      <div>
        <h2 class="text-2xl font-serif font-bold text-emerald-800 mb-4 uppercase">Staff (Teaching)</h2>
        <div class="overflow-x-auto border border-slate-200 rounded-lg">
          <table class="w-full text-sm text-center border-collapse">
            <thead class="bg-[#E59A46] text-white font-bold">
              <tr>
                <th class="py-3.5 px-4 border-r border-white/20 w-16">S.No.</th>
                <th class="py-3.5 px-4 border-r border-white/20">INFORMATION</th>
                <th class="py-3.5 px-4">DETAILS</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-600">
              <tr><td class="py-3 px-4 border-r border-slate-200">1</td><td class="py-3 px-4 border-r border-slate-200">PRINCIPAL</td><td class="py-3 px-4">SARASWATI SHIKSHA SANSTHAN PRINCIPAL</td></tr>
              <tr><td class="py-3 px-4 border-r border-slate-200">2</td><td class="py-3 px-4 border-r border-slate-200">TOTAL NO. OF TEACHERS</td><td class="py-3 px-4">45+</td></tr>
              <tr><td class="py-3 px-4 border-r border-slate-200">3</td><td class="py-3 px-4 border-r border-slate-200">PGT / TGT / PRT</td><td class="py-3 px-4">Qualified CBSE Faculty</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- 5. School Infrastructure -->
      <div>
        <h2 class="text-2xl font-serif font-bold text-emerald-800 mb-4 uppercase">School Infrastructure</h2>
        <div class="overflow-x-auto border border-slate-200 rounded-lg">
          <table class="w-full text-sm text-center border-collapse">
            <thead class="bg-[#E59A46] text-white font-bold">
              <tr>
                <th class="py-3.5 px-4 border-r border-white/20 w-16">S.No.</th>
                <th class="py-3.5 px-4 border-r border-white/20">INFORMATION</th>
                <th class="py-3.5 px-4">DETAILS</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-600">
              <tr><td class="py-3 px-4 border-r border-slate-200">1</td><td class="py-3 px-4 border-r border-slate-200">TOTAL CAMPUS AREA OF THE SCHOOL</td><td class="py-3 px-4">4+ Acres (16,187+ Sq. Mtr)</td></tr>
              <tr><td class="py-3 px-4 border-r border-slate-200">2</td><td class="py-3 px-4 border-r border-slate-200">NO. AND SIZE OF LABORATORIES</td><td class="py-3 px-4">Physics, Chemistry, Biology &amp; Computer Labs</td></tr>
              <tr><td class="py-3 px-4 border-r border-slate-200">3</td><td class="py-3 px-4 border-r border-slate-200">INTERNET FACILITY</td><td class="py-3 px-4">Yes</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Right Sticky Quick Links Sidebar -->
    <aside class="lg:col-span-4 lg:sticky lg:top-28 border border-slate-200 rounded-lg overflow-hidden shadow-sm">
      <div class="bg-[#1A1A1A] text-white text-center font-serif font-bold py-3.5 text-lg tracking-wide">
        QUICK LINKS
      </div>
      <ul class="divide-y divide-slate-100 bg-white text-sm">
        <li><a href="about.php" class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 text-slate-700"><span>→</span> Who we are</a></li>
        <li><a href="vision-mission.php" class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 text-slate-700"><span>→</span> Our Vision &amp; Mission</a></li>
        <li><a href="parent-school-partnership.php" class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 text-slate-700"><span>→</span> Parent School Partnership</a></li>
        <li><a href="mandatory-disclosure.php" class="flex items-center gap-3 px-5 py-3.5 bg-amber-50 font-bold text-[#0B2A4A]"><span>→</span> Mandatory Disclosure</a></li>
        <li><a href="cbse.php" class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 text-slate-700"><span>→</span> Mandatory Committee</a></li>
        <li><a href="admissions.php" class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 text-slate-700"><span>→</span> Transfer Certificate</a></li>
      </ul>
    </aside>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
