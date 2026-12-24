</main>
<footer class="bg-gradient-to-b from-white to-slate-50 text-slate-700 border-t border-slate-200 pt-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 items-start">
      <!-- Left: Logo & Campus Visual -->
      <div class="space-y-4">
        <a href="index.php" class="inline-block">
          <img src="assets/logo.png" alt="<?php echo htmlspecialchars($schoolInfo['name']); ?>" class="h-14 w-auto object-contain" />
        </a>
        <div class="group relative rounded-2xl overflow-hidden shadow-md border border-slate-200 transition-all duration-300 hover:shadow-xl">
          <img
            src="assets/images/ims1.jpg"
            alt="<?php echo htmlspecialchars($schoolInfo['name']); ?>"
            class="w-full h-44 object-cover transition-transform duration-500 group-hover:scale-105"
          />
          <div class="bg-gradient-to-r from-[#0B2A4A] to-[#123962] text-white text-xs font-semibold px-4 py-2.5 text-center">
            CBSE Affiliation No: <?php echo $schoolInfo['affiliationNo']; ?>
          </div>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="text-emerald-800 font-serif font-bold text-lg border-b-2 border-emerald-800 inline-block pb-1 mb-4">
          Quick Links
        </h4>
        <ul class="space-y-2.5 text-sm">
          <li><a href="index.php" class="inline-block hover:text-emerald-700 hover:translate-x-1.5 transition-all duration-200">→ Home</a></li>
          <li><a href="about.php" class="inline-block hover:text-emerald-700 hover:translate-x-1.5 transition-all duration-200">→ About</a></li>
          <li><a href="contact.php" class="inline-block hover:text-emerald-700 hover:translate-x-1.5 transition-all duration-200">→ Contact</a></li>
          <li><a href="facilities.php" class="inline-block hover:text-emerald-700 hover:translate-x-1.5 transition-all duration-200">→ Facilities</a></li>
          <li><a href="gallery.php" class="inline-block hover:text-emerald-700 hover:translate-x-1.5 transition-all duration-200">→ Gallery</a></li>
        </ul>
      </div>

      <!-- Parent Section -->
      <div>
        <h4 class="text-emerald-800 font-serif font-bold text-lg border-b-2 border-emerald-800 inline-block pb-1 mb-4">
          Parent Section
        </h4>
        <ul class="space-y-2.5 text-sm">
          <li><a href="contact.php" class="inline-block hover:text-emerald-700 hover:translate-x-1.5 transition-all duration-200">→ Parent Login</a></li>
          <li><a href="school-fee.php" class="inline-block hover:text-emerald-700 hover:translate-x-1.5 transition-all duration-200">→ Online Fees Payments</a></li>
          <li><a href="admissions.php" class="inline-block font-bold text-slate-900 hover:text-emerald-700 hover:translate-x-1.5 transition-all duration-200">→ Admission</a></li>
          <li><a href="result.php" class="inline-block hover:text-emerald-700 hover:translate-x-1.5 transition-all duration-200">→ Result</a></li>
          <li><a href="cbse.php" class="inline-block hover:text-emerald-700 hover:translate-x-1.5 transition-all duration-200">→ CBSE</a></li>
          <li><a href="admin/login.php" class="inline-block text-amber-600 font-semibold hover:text-emerald-700 hover:translate-x-1.5 transition-all duration-200">→ Admin Login</a></li>
        </ul>
      </div>

      <!-- Information -->
      <div>
        <h4 class="text-emerald-800 font-serif font-bold text-lg border-b-2 border-emerald-800 inline-block pb-1 mb-4">
          Information
        </h4>
        <ul class="space-y-2.5 text-sm text-slate-600">
          <li>📍 <?php echo $schoolInfo['address']; ?></li>
          <li>✉️ <?php echo $schoolInfo['email']; ?></li>
          <li>📞 <?php echo $schoolInfo['phone']; ?></li>
          <li>📱 <?php echo $schoolInfo['mobile']; ?></li>
          <li>🕒 <?php echo $schoolInfo['officeHours']; ?></li>
        </ul>
        <div class="flex items-center gap-2.5 mt-4">
          <a href="#" class="w-9 h-9 rounded-full border border-amber-500 text-amber-600 flex items-center justify-center text-xs font-bold hover:bg-amber-500 hover:text-white hover:-translate-y-1 hover:shadow-md transition-all duration-200">f</a>
          <a href="#" class="w-9 h-9 rounded-full border border-amber-500 text-amber-600 flex items-center justify-center text-xs font-bold hover:bg-amber-500 hover:text-white hover:-translate-y-1 hover:shadow-md transition-all duration-200">in</a>
          <a href="#" class="w-9 h-9 rounded-full border border-amber-500 text-amber-600 flex items-center justify-center text-xs font-bold hover:bg-amber-500 hover:text-white hover:-translate-y-1 hover:shadow-md transition-all duration-200">▶</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Green & Orange Accent Strip -->
  <div class="h-2 w-full flex">
    <div class="w-1/2 bg-emerald-800"></div>
    <div class="w-1/2 bg-[#E59A46]"></div>
  </div>

  <!-- Bottom Copyright Bar -->
  <div class="bg-[#1A1A1A] text-slate-300 text-xs py-4 text-center px-4">
    Copyright © <?php echo date('Y'); ?> All Rights Reserved by <span class="text-amber-400 font-semibold"><?php echo $schoolInfo['shortName']; ?></span>
  </div>
</footer>

<!-- Floating Book a Tour Button (Bottom Left) -->
<a
  href="book-tour.php"
  class="fixed bottom-4 left-4 sm:bottom-6 sm:left-6 z-50 inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-[#0B2A4A] font-bold px-4 py-2.5 sm:px-5 sm:py-3 rounded-full shadow-2xl transition-transform duration-300 hover:scale-105 text-xs sm:text-sm"
>
  <span>📅</span>
  <span>Book a Tour</span>
</a>

<!-- Floating WhatsApp Icon -->
<a
  href="https://wa.me/918222960965?text=Hello%20Saraswati%20Shiksha%20Sansthan%2C%20I%20would%20like%20to%20enquire%20about%20admissions."
  target="_blank"
  rel="noopener noreferrer"
  aria-label="Chat on WhatsApp"
  class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 w-12 h-12 sm:w-14 sm:h-14 flex items-center justify-center bg-[#25D366] hover:bg-[#1EBE5D] text-white rounded-full shadow-2xl transition-transform duration-300 hover:scale-110"
>
  <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24" aria-hidden="true">
    <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.328-5.141-4.531-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406.016.578.016.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.156.328-.313.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.281 1.672 2.078 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.781.844 2.094 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/>
  </svg>
</a>
</body>
</html>
