<?php
$pageTitle = 'Book a School Tour | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';
?>

<!-- 1. Hero Banner -->
<section class="relative h-72 sm:h-96 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims1.jpg" alt="Book a School Tour" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center text-center px-4 space-y-4">
    <span class="bg-amber-400 text-[#0B2A4A] font-bold px-5 py-2 rounded-full text-sm shadow-lg">
      📅 Book a School Tour
    </span>
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">
      Admissions Open for Session 2026–27
    </h1>
  </div>
</section>

<!-- 2. Reserve Your Visit Form -->
<section class="py-16 bg-slate-50">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-6 sm:p-10">
      <h2 class="text-2xl sm:text-3xl font-serif font-bold text-[#0B2A4A] mb-1">Reserve Your Visit</h2>
      <p class="text-sm text-slate-500 mb-6">Please fill out the form below. All fields are required.</p>

      <div id="tourFeedback" class="hidden mb-6 p-4 rounded-xl text-sm font-medium"></div>

      <form id="tourForm" class="space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Parent's Full Name *</label>
            <input type="text" name="name" required placeholder="e.g. Rajesh Sharma" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0B2A4A]" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Child's Prospective Class *</label>
            <select name="class" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#0B2A4A]">
              <option value="" disabled selected>-- Select Prospective Class --</option>
              <option>Playschool</option><option>Nursery</option><option>KG</option>
              <option>Class I – V</option><option>Class VI – VIII</option>
              <option>Class IX – X</option><option>Class XI – XII</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Mobile Number (10 digits) *</label>
            <input type="tel" name="phone" required placeholder="9876543210" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0B2A4A]" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Address *</label>
            <input type="email" name="email" required placeholder="rajesh.sharma@example.com" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0B2A4A]" />
          </div>
        </div>

        <button type="submit" class="w-full bg-[#0B3B68] hover:bg-[#082B4D] text-white font-bold py-3.5 rounded-xl shadow-md transition flex items-center justify-center gap-2">
          <span>Schedule My School Tour</span>
          <span>→</span>
        </button>
      </form>
    </div>
  </div>
</section>

<!-- 3. Frequently Asked Questions -->
<section class="py-16 bg-white">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10">
      <span class="inline-block bg-amber-100 text-amber-800 text-[11px] font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-3">Got Questions?</span>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0B2A4A]">Frequently Asked Questions</h2>
      <p class="text-sm text-slate-500 mt-2">Everything you need to know about our admissions process, eligibility criteria, timings, and campus facilities.</p>
    </div>
    <div class="space-y-3">
      <?php
      $tourFaqs = [
        ['q' => 'What is the minimum age criterion for Nursery and Kindergarten?', 'a' => 'For Nursery admissions, the child must be 3+ years of age as of March 31st of the academic entry year. For LKG, 4+ years, and for UKG, 5+ years.'],
        ['q' => 'What are the school operational hours across different grades?', 'a' => 'School hours are Monday to Saturday from 8:00 AM to 2:00 PM (with seasonal adjustments).'],
        ['q' => 'How is the School Campus Tour conducted and what does it include?', 'a' => 'Our guided campus tour includes visits to smart classrooms, Physics/Chemistry/Biology/Computer labs, library, sports grounds, and an interaction with our admissions counselor.'],
      ];
      foreach ($tourFaqs as $idx => $faq): ?>
        <details class="group bg-slate-50 border border-slate-200 rounded-xl p-5 cursor-pointer" <?php echo $idx === 0 ? 'open' : ''; ?>>
          <summary class="font-bold text-[#0B2A4A] text-sm sm:text-base list-none flex justify-between items-center">
            <span><?php echo $faq['q']; ?></span>
            <span class="text-amber-600 font-bold">+</span>
          </summary>
          <p class="text-sm text-slate-600 mt-3 leading-relaxed"><?php echo $faq['a']; ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. Follow Our Journey -->
<section class="py-16 bg-slate-50 border-t border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <span class="inline-block bg-amber-100 text-amber-800 text-[11px] font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-3">Follow Our Journey</span>
    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0B2A4A] mb-2">From Our School Community</h2>
    <p class="text-sm text-slate-500 mb-10">See the latest moments and activities from Saraswati Shiksha Sansthan.</p>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
      <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm"><img src="assets/images/ims14.jpg" alt="Community 1" class="w-full h-64 object-cover" /></div>
      <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm"><img src="assets/images/ims13.jpg" alt="Community 2" class="w-full h-64 object-cover" /></div>
      <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm"><img src="assets/images/ims12.jpg" alt="Community 3" class="w-full h-64 object-cover" /></div>
    </div>
  </div>
</section>

<script>
  document.getElementById('tourForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = Object.fromEntries(new FormData(e.target).entries());
    const fb = document.getElementById('tourFeedback');
    try {
      await fetch('api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: fd.name,
          phone: fd.phone,
          email: fd.email,
          subject: 'School Tour Booking (' + fd.class + ')',
          message: 'Prospective Class: ' + fd.class
        })
      });
      fb.className = 'mb-6 p-4 rounded-xl text-sm font-medium bg-emerald-50 text-emerald-800 border border-emerald-200';
      fb.textContent = 'School tour scheduled! Redirecting to WhatsApp...';
      fb.classList.remove('hidden');
      const msg = `*Book a School Tour*%0AParent: ${encodeURIComponent(fd.name)}%0AClass: ${encodeURIComponent(fd.class)}%0AMobile: ${encodeURIComponent(fd.phone)}%0AEmail: ${encodeURIComponent(fd.email)}`;
      window.open(`https://wa.me/918222960965?text=${msg}`, '_blank');
      e.target.reset();
    } catch {
      fb.className = 'mb-6 p-4 rounded-xl text-sm font-medium bg-red-50 text-red-800 border border-red-200';
      fb.textContent = 'Failed to schedule tour. Please try again.';
      fb.classList.remove('hidden');
    }
  });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
