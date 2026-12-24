<?php
$pageTitle = 'Admissions | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';
?>
<section class="bg-slate-50 border-b border-slate-200 py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <p class="text-amber-600 text-sm font-semibold uppercase tracking-wider mb-2">Session 2026–27</p>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0B2A4A]">Admissions</h1>
    <p class="text-slate-600 mt-2 max-w-2xl">Open for Playschool, Nursery to Class IX, and Class XI (Science, Commerce &amp; Humanities).</p>
  </div>
</section>

<section class="py-16 bg-slate-50 border-b border-slate-200">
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

<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-10">
  <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm h-fit">
    <h2 class="text-xl font-bold text-[#0B2545] mb-4">Admission Guidelines</h2>
    <ul class="space-y-3 text-sm text-slate-600 list-disc pl-5">
      <li>Age criteria as per NEP 2020 and CBSE norms.</li>
      <li>Interaction / Entrance assessment for Classes I and above.</li>
      <li>Required documents: Birth Certificate, Transfer Certificate (TC), Report Card, 4 Passport Photos, Aadhaar Copy.</li>
      <li>Transparent fee structure with quarterly payment options.</li>
    </ul>
  </div>

  <div class="lg:col-span-2 bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
    <h2 class="text-2xl font-bold text-[#0B2545] mb-2">Online Admission Enquiry</h2>
    <p class="text-sm text-slate-600 mb-6">Register your child's interest for the upcoming academic session.</p>
    <div id="admFeedback" class="hidden mb-6 p-4 rounded-xl text-sm"></div>
    <form id="admForm" class="space-y-5">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <input type="text" name="studentName" required placeholder="Student's Full Name *" class="w-full px-4 py-2.5 rounded-xl border border-slate-300" />
        <input type="text" name="parentName" required placeholder="Parent / Guardian Name *" class="w-full px-4 py-2.5 rounded-xl border border-slate-300" />
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <input type="tel" name="phone" required placeholder="Mobile Number *" class="w-full px-4 py-2.5 rounded-xl border border-slate-300" />
        <input type="email" name="email" placeholder="Email" class="w-full px-4 py-2.5 rounded-xl border border-slate-300" />
        <select name="gradeApplyingFor" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white">
          <option>Playschool</option><option>Nursery</option><option>KG</option>
          <option>Class I</option><option>Class II</option><option>Class III</option>
          <option>Class IV</option><option>Class V</option><option>Class VI</option>
          <option>Class VII</option><option>Class VIII</option><option>Class IX</option><option>Class XI</option>
        </select>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <input type="text" name="previousSchool" placeholder="Previous School (if any)" class="w-full px-4 py-2.5 rounded-xl border border-slate-300" />
        <input type="text" name="address" placeholder="Residential Address" class="w-full px-4 py-2.5 rounded-xl border border-slate-300" />
      </div>
      <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-[#0B2545] font-bold px-7 py-3.5 rounded-xl shadow transition">Submit Admission Enquiry</button>
    </form>
  </div>
</section>

<script>
  document.getElementById('admForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const payload = Object.fromEntries(new FormData(e.target).entries());
    const fb = document.getElementById('admFeedback');
    try {
      const res = await fetch('api/admissions.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      if (!res.ok) throw new Error('Failed');
      fb.className = 'mb-6 p-4 rounded-xl text-sm bg-emerald-50 text-emerald-800 border border-emerald-200';
      fb.textContent = 'Admission enquiry submitted successfully! Our team will contact you soon.';
      fb.classList.remove('hidden');
      e.target.reset();
    } catch {
      fb.className = 'mb-6 p-4 rounded-xl text-sm bg-red-50 text-red-800 border border-red-200';
      fb.textContent = 'Failed to submit admission enquiry.';
      fb.classList.remove('hidden');
    }
  });
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
