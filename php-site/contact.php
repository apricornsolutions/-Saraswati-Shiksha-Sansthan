<?php
$pageTitle = 'Contact Us | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';
?>

<!-- 1. Hero Banner -->
<section class="relative h-60 sm:h-72 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims1.jpg" alt="Contact Saraswati Shiksha Sansthan" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center text-center px-4">
    <p class="text-amber-300 text-xs sm:text-sm font-bold uppercase tracking-widest mb-2">Get In Touch</p>
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">Contact Us</h1>
    <p class="text-slate-200 text-sm mt-2 max-w-xl">We welcome parents, students, and visitors to connect with <?php echo $schoolInfo['name']; ?>, Sonipat.</p>
  </div>
</section>

<!-- 1.5 Announcements & Latest Notices (Same as Home Page) -->
<section class="bg-[#0B2A4A] text-white border-b border-white/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center gap-4 overflow-hidden">
    <span class="bg-amber-400 text-[#0B2A4A] text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shrink-0">📢 Announcements</span>
    <div class="overflow-hidden whitespace-nowrap flex-1">
      <div class="animate-marquee text-xs sm:text-sm font-medium text-blue-50">
        <?php foreach (($notices ?? []) as $n): ?>
          <span class="mx-6">• [<?php echo htmlspecialchars($n['category']); ?>] <?php echo htmlspecialchars($n['title']); ?> (<?php echo htmlspecialchars($n['date']); ?>)</span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($notices)): ?>
<section class="py-10 bg-amber-50/50 border-b border-amber-200/60">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-xl sm:text-2xl font-serif font-bold text-[#0B2A4A] mb-5">Latest Announcements &amp; Notices</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <?php foreach ($notices as $n): ?>
        <div class="bg-white rounded-2xl border border-amber-200/80 p-4 shadow-sm hover:shadow-md transition">
          <div class="flex items-center justify-between gap-2 mb-2">
            <span class="text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full"><?php echo htmlspecialchars($n['category']); ?></span>
            <span class="text-[11px] text-slate-500"><?php echo htmlspecialchars($n['date']); ?></span>
          </div>
          <p class="text-sm font-bold text-[#0B2A4A] leading-snug"><?php echo htmlspecialchars($n['title']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 2. 4 Animated Contact Cards -->
<section class="py-12 bg-white border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="group bg-slate-50 p-6 rounded-2xl border border-slate-200 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-amber-400">
      <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl mb-4 transition-transform duration-300 group-hover:scale-110">📍</div>
      <h3 class="text-base font-bold text-[#0B2A4A] mb-1">Campus Address</h3>
      <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Murthal Road, Near ASR CNG Pump, Sonepat, Haryana, INDIA</p>
    </div>

    <div class="group bg-slate-50 p-6 rounded-2xl border border-slate-200 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-amber-400">
      <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-xl mb-4 transition-transform duration-300 group-hover:scale-110">📞</div>
      <h3 class="text-base font-bold text-[#0B2A4A] mb-1">Phone &amp; Helpline</h3>
      <p class="text-xs sm:text-sm text-slate-600">8222960965<br/>9255521868</p>
    </div>

    <div class="group bg-slate-50 p-6 rounded-2xl border border-slate-200 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-amber-400">
      <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl mb-4 transition-transform duration-300 group-hover:scale-110">✉️</div>
      <h3 class="text-base font-bold text-[#0B2A4A] mb-1">Email Address</h3>
      <p class="text-xs sm:text-sm text-slate-600 break-all"><?php echo $schoolInfo['email']; ?></p>
    </div>

    <div class="group bg-slate-50 p-6 rounded-2xl border border-slate-200 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-amber-400">
      <div class="w-11 h-11 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-xl mb-4 transition-transform duration-300 group-hover:scale-110">🕒</div>
      <h3 class="text-base font-bold text-[#0B2A4A] mb-1">Office Hours</h3>
      <p class="text-xs sm:text-sm text-slate-600"><?php echo $schoolInfo['officeHours']; ?></p>
    </div>
  </div>
</section>

<!-- 3. Campus Card + Send Us a Message Form -->
<section class="py-16 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
    <!-- Left: School Campus Card -->
    <div class="lg:col-span-5 bg-gradient-to-br from-[#0B2A4A] via-[#0F355C] to-[#123962] text-white rounded-3xl border border-slate-700/40 shadow-xl overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
      <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 to-emerald-500"></div>
      <img src="assets/images/ims1.jpg" alt="Saraswati Shiksha Sansthan" class="w-full h-64 object-cover" />
      <div class="p-6 sm:p-8 space-y-4">
        <span class="inline-block bg-amber-400/20 text-amber-300 text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Admissions &amp; Support</span>
        <h3 class="text-xl sm:text-2xl font-serif font-bold text-white"><?php echo $schoolInfo['name']; ?></h3>
        <p class="text-sm text-slate-200 leading-relaxed">
          Have questions about admissions, fee structure, or transport? Reach out to our office directly or send us a message using the form.
        </p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="https://wa.me/918222960965" target="_blank" class="flex-1 text-center bg-[#25D366] hover:bg-[#1EBE5D] text-white font-bold text-xs py-3 rounded-xl shadow-lg transition hover:scale-[1.02]">
            Chat on WhatsApp
          </a>
          <a href="tel:8222960965" class="flex-1 text-center bg-amber-400 hover:bg-amber-500 text-[#0B2A4A] font-bold text-xs py-3 rounded-xl shadow-lg transition hover:scale-[1.02]">
            Call Now
          </a>
        </div>
      </div>
    </div>

    <!-- Right: Enquiry Form -->
    <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden transition-all duration-300 hover:shadow-2xl">
      <div class="h-1.5 w-full bg-gradient-to-r from-[#0B2A4A] via-emerald-600 to-amber-400"></div>
      <div class="p-8 sm:p-10">
      <h2 class="text-2xl sm:text-3xl font-serif font-bold text-[#0B2A4A] mb-2">Send Us a Message</h2>
      <p class="text-sm text-slate-600 mb-6">Fill out the form below for admission enquiries, campus visits, or general questions.</p>
      <div id="contactFeedback" class="hidden mb-6 p-4 rounded-xl text-sm"></div>
      <form id="contactForm" class="space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <input type="text" name="name" required placeholder="Full Name *" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0B2A4A] transition" />
          <input type="tel" name="phone" required placeholder="Phone Number *" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0B2A4A] transition" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <input type="email" name="email" required placeholder="Email Address *" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0B2A4A] transition" />
          <select name="subject" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#0B2A4A] transition">
            <option>Admission Enquiry</option>
            <option>Campus Visit</option>
            <option>Fee Structure</option>
            <option>Transport Enquiry</option>
            <option>General Feedback</option>
          </select>
        </div>
        <textarea name="message" rows="4" required placeholder="Write your query here..." class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0B2A4A] transition"></textarea>
        <button type="submit" class="w-full sm:w-auto bg-amber-400 hover:bg-amber-500 text-[#0B2A4A] font-extrabold px-8 py-3.5 rounded-xl shadow-md transition-all duration-300 hover:scale-[1.02]">
          Submit Enquiry →
        </button>
      </form>
      </div>
    </div>
  </div>
</section>

<script>
  document.getElementById('contactForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const payload = Object.fromEntries(new FormData(e.target).entries());
    const fb = document.getElementById('contactFeedback');
    try {
      const res = await fetch('api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      if (!res.ok) throw new Error('Failed');
      fb.className = 'mb-6 p-4 rounded-xl text-sm bg-emerald-50 text-emerald-800 border border-emerald-200';
      fb.textContent = 'Thank you for contacting us! Our admissions office will get back to you shortly.';
      fb.classList.remove('hidden');
      e.target.reset();
    } catch {
      fb.className = 'mb-6 p-4 rounded-xl text-sm bg-red-50 text-red-800 border border-red-200';
      fb.textContent = 'Failed to send message. Please try again.';
      fb.classList.remove('hidden');
    }
  });
</script>

<!-- 4. Get In Touch + Campus Location Map -->
<section class="py-14 bg-white border-t border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-8">
      <p class="text-amber-600 text-xs font-bold uppercase tracking-widest mb-1">Visit Our Campus</p>
      <h2 class="text-3xl font-serif font-bold text-[#0B2A4A]">Get In Touch</h2>
    </div>
    <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-md bg-white">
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
