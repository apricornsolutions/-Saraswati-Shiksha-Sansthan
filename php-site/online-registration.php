<?php
$pageTitle = 'Online Registration | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner -->
<section class="relative h-64 sm:h-72 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims1.jpg" alt="Online Registration" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center text-center px-4">
    <p class="text-amber-300 text-xs sm:text-sm font-bold uppercase tracking-widest mb-2">Session 2026–27</p>
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">Online Registration</h1>
  </div>
</section>

<!-- Registration Form Section -->
<section class="py-16 bg-slate-50">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
    <!-- Left: School Campus Photo & Info -->
    <div class="lg:col-span-5 space-y-6">
      <div class="bg-white p-2.5 rounded-2xl border border-slate-200 shadow-md">
        <img src="assets/images/ims1.jpg" alt="Saraswati Shiksha Sansthan" class="w-full h-72 object-cover rounded-xl" />
      </div>
      <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-2">
        <h3 class="text-lg font-bold text-[#0B2A4A]">Quick Admission Support</h3>
        <p class="text-sm text-slate-600">Fill out the form to register online. Upon submission, your details are saved and sent directly to our Admissions WhatsApp desk.</p>
        <p class="text-xs font-semibold text-emerald-700 pt-1">📞 Helpline: +91-8222960965, +91-9255521868</p>
      </div>
    </div>

    <!-- Right: Animated Book Appointment / Registration Card -->
    <div class="lg:col-span-7">
      <div class="rounded-3xl overflow-hidden shadow-2xl border border-teal-700/20 bg-gradient-to-br from-[#0E7490] via-[#0F766E] to-[#0B4F6C] text-white transition-transform duration-300 hover:shadow-teal-900/20">
        <div class="bg-[#062C3C] py-5 px-8 text-center border-b border-white/10">
          <h2 class="text-2xl sm:text-3xl font-serif font-bold tracking-wide text-white">Book Appointment</h2>
          <p class="text-xs text-amber-300 mt-1">Online Admission Registration (Nursery to Class XII)</p>
        </div>

        <form id="regForm" class="p-6 sm:p-8 space-y-4">
          <div id="regFeedback" class="hidden p-3.5 rounded-xl text-sm font-medium"></div>

          <input
            type="text"
            name="studentName"
            required
            placeholder="Student's Name *"
            class="w-full px-4 py-3 rounded-xl bg-white text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-4 focus:ring-amber-400/50 transition-all duration-200"
          />

          <input
            type="text"
            name="parentName"
            required
            placeholder="Father's Name *"
            class="w-full px-4 py-3 rounded-xl bg-white text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-4 focus:ring-amber-400/50 transition-all duration-200"
          />

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input
              type="tel"
              name="phone"
              required
              placeholder="Mobile No *"
              class="w-full px-4 py-3 rounded-xl bg-white text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-4 focus:ring-amber-400/50 transition-all duration-200"
            />
            <input
              type="email"
              name="email"
              placeholder="Email"
              class="w-full px-4 py-3 rounded-xl bg-white text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-4 focus:ring-amber-400/50 transition-all duration-200"
            />
          </div>

          <select
            name="gradeApplyingFor"
            required
            class="w-full px-4 py-3 rounded-xl bg-white text-slate-800 text-sm focus:outline-none focus:ring-4 focus:ring-amber-400/50 transition-all duration-200"
          >
            <option value="" disabled selected>Select Class *</option>
            <option>Playschool</option><option>Nursery</option><option>KG</option>
            <option>Class I</option><option>Class II</option><option>Class III</option>
            <option>Class IV</option><option>Class V</option><option>Class VI</option>
            <option>Class VII</option><option>Class VIII</option><option>Class IX</option>
            <option>Class XI (Science)</option><option>Class XI (Commerce)</option><option>Class XI (Humanities)</option>
          </select>

          <input
            type="text"
            name="address"
            placeholder="Residential Address"
            class="w-full px-4 py-3 rounded-xl bg-white text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-4 focus:ring-amber-400/50 transition-all duration-200"
          />

          <button
            type="submit"
            class="w-full bg-amber-400 hover:bg-amber-500 text-[#062C3C] font-extrabold py-3.5 rounded-xl shadow-lg transition-all duration-300 hover:scale-[1.02] flex items-center justify-center gap-2 text-base"
          >
            <span>Submit &amp; Send on WhatsApp</span>
            <span>→</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
  document.getElementById('regForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const payload = Object.fromEntries(new FormData(e.target).entries());
    const fb = document.getElementById('regFeedback');

    try {
      await fetch('api/admissions.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });

      const msg =
        `*New Online Registration - Saraswati Shiksha Sansthan*%0A` +
        `Student Name: ${encodeURIComponent(payload.studentName)}%0A` +
        `Father's Name: ${encodeURIComponent(payload.parentName)}%0A` +
        `Mobile: ${encodeURIComponent(payload.phone)}%0A` +
        `Email: ${encodeURIComponent(payload.email || 'N/A')}%0A` +
        `Class: ${encodeURIComponent(payload.gradeApplyingFor)}%0A` +
        `Address: ${encodeURIComponent(payload.address || 'N/A')}`;

      fb.className = 'p-3.5 rounded-xl text-sm font-medium bg-emerald-500/20 border border-emerald-300 text-white';
      fb.textContent = 'Registration saved! Redirecting to WhatsApp...';
      fb.classList.remove('hidden');

      window.open(`https://wa.me/918222960965?text=${msg}`, '_blank');
      e.target.reset();
    } catch {
      fb.className = 'p-3.5 rounded-xl text-sm font-medium bg-red-500/20 border border-red-300 text-white';
      fb.textContent = 'Failed to submit. Please try again.';
      fb.classList.remove('hidden');
    }
  });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
