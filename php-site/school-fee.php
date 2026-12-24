<?php
$pageTitle = 'School Fee (2026-27) | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';

$feeCards = [
  ['class' => 'CLASS – PP I TO II', 'annual' => '₹2,100', 'monthly' => '₹2,950'],
  ['class' => 'CLASS – III', 'annual' => '₹2,300', 'monthly' => '₹2,950'],
  ['class' => 'CLASS – IV', 'annual' => '₹2,300', 'monthly' => '₹3,200'],
  ['class' => 'CLASS – V', 'annual' => '₹2,300', 'monthly' => '₹3,350'],
  ['class' => 'CLASS – VI', 'annual' => '₹2,500', 'monthly' => '₹3,450'],
  ['class' => 'CLASS – VII TO VIII', 'annual' => '₹2,500', 'monthly' => '₹3,550'],
  ['class' => 'CLASS – IX – X', 'annual' => '₹2,500', 'monthly' => '₹3,650'],
  ['class' => 'CLASS – XI (Arts / Comm / Med / N.Med)', 'annual' => '₹2,600', 'monthly' => '₹4,050'],
  ['class' => 'CLASS – XII (Arts / Comm / Med / N.Med)', 'annual' => '₹2,600', 'monthly' => '₹4,150'],
];
?>

<!-- Hero Banner -->
<section class="relative h-60 sm:h-72 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims1.jpg" alt="School Fee Structure" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center text-center px-4">
    <p class="text-amber-300 text-xs sm:text-sm font-bold uppercase tracking-widest mb-2">Session 2026–2027</p>
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">School Fee Structure</h1>
  </div>
</section>

<!-- Fee Rules -->
<section class="py-12 bg-white border-b border-slate-200">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
      <h2 class="text-2xl font-serif font-bold text-[#0B2A4A] mb-4">Fee Rules</h2>
      <ol class="space-y-2.5 text-sm sm:text-base text-slate-600 list-decimal pl-5">
        <li>Parents are requested to deposit the fee at the school counter from the 1st to 10th of every month.</li>
        <li>Fine will be charged for late submission of fees (Rs. 10/- per day after the 10th day of every month).</li>
        <li>Fee once deposited will not be refunded.</li>
        <li>In case of non-payment of dues by the last working day of the month, the name of the defaulting student will be struck off.</li>
        <li>Re-Admission shall entirely depend on the discretion of the Principal.</li>
      </ol>
    </div>
  </div>
</section>

<!-- Animated Fee Structure Cards -->
<section class="py-16 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl sm:text-4xl font-serif font-bold text-emerald-800">FEE STRUCTURE (2026–2027)</h2>
      <p class="text-sm text-slate-500 mt-2">Transparent &amp; affordable fee structure across all classes</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
      <?php foreach ($feeCards as $card): ?>
        <div class="group bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-amber-400">
          <div class="bg-gradient-to-r from-[#0B2A4A] to-[#123962] text-white py-4 px-5 text-center font-bold text-sm tracking-wide">
            <?php echo $card['class']; ?>
          </div>
          <div class="p-6 space-y-3 text-sm">
            <div class="flex justify-between py-2 border-b border-slate-100">
              <span class="text-slate-600 font-medium">Form</span>
              <span class="font-bold text-[#0B2A4A]">₹400</span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-100">
              <span class="text-slate-600 font-medium">Admission Charges</span>
              <span class="font-bold text-[#0B2A4A]">₹12,000 <span class="text-xs font-normal text-slate-500">(One time)</span></span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-100">
              <span class="text-slate-600 font-medium">Annual Charges</span>
              <span class="font-bold text-[#0B2A4A]"><?php echo $card['annual']; ?></span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-100">
              <span class="text-slate-600 font-medium">Monthly Fees</span>
              <span class="font-extrabold text-emerald-700 text-base"><?php echo $card['monthly']; ?></span>
            </div>
            <div class="pt-2 text-[11px] text-slate-500 leading-relaxed">
              <p><strong>Note:</strong> 1. Transport Fee charged for 12 months. 2. Late fee fine Rs. 10/- per day after 10th of every month.</p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
