<?php
$pageTitle = 'School Rules | Saraswati Shiksha Sansthan';
include __DIR__ . '/includes/header.php';

$rules = [
  'Every student must carry the Almanac and Identity Card to school every day.',
  'Students who come to school on their own should reach the school before the bell rings.',
  'The bell before a class or assembly is a signal for all to go to the assembly or to their respective classrooms promptly and in silence.',
  'Changing of classrooms between periods should be done in an orderly manner & silently.',
  'Students should be habitually clean & always neatly dressed. The school uniform should be worn on all working days and on all school functions.',
  'All boys (except Sikhs) must have their hair short. Girls must tie their hair neatly with white band or ribbons.',
  'Care must be taken of all school property. No student should damage any school furniture, write or draw anything on the walls. Recovery for any damage will be made from the concerned student.',
  'No books other than text books or library books, magazines or newspapers should be brought to the school.',
  'Lending or borrowing of money or other articles is strictly prohibited.',
  'The school is not responsible for the loss of any valuable articles brought by the children to the school. Expensive watches, fountain pens, or jewellery should not be brought.',
  'Students who commute to school with their escorts should never leave before the escort arrives. In case of delay, they should report to the school office.',
  'The school reserves the right to suspend students whose progress in studies is unsatisfactory or whose conduct is harmful to other students.',
  'Parents and guardians of all students should meet the teachers on PTM days to note the progress of their wards.',
  'Parents and guardians should not meet their wards or teachers without the prior permission of the Principal.',
  'The school premises and surrounding areas are under surveillance of CCTV cameras.',
  'The school is a non-smoking zone. Consumption of alcohol and narcotics is strictly prohibited in the school premises.',
  'The name, class and section of the pupil should be clearly marked on all belongings including water bottles, blazers, and jerseys.',
  'A student who fails twice in the same class will not be permitted to continue his/her studies in the school.',
  'Late comers, uniform defaulters and students who do not do their homework regularly will be sent home.',
  'A student who uses unfair means during tests/exams will be given no marks in the subject and a Yellow Card will be given.',
  'Students are not allowed to use the school telephone without the permission of the office.',
  'Office bearers will wear their respective badges daily.',
  'Students using the school bus must maintain discipline in the bus. Bus facility will be withdrawn if discipline is not maintained.',
  'A sick student should not be sent to school. In case of emergency, the person must carry a letter from the parent to take the student home.',
  'Students are not allowed to go to a relative/friend\'s home from school, nor distribute chocolates/gifts on birthdays.',
  'Parents are requested to send lunch box or art/craft material along with the student; any packet sent later will not be accepted due to security reasons.',
  'Parents are requested to send their ward in proper school uniform. Without proper uniform, students will not be allowed in the class.',
];
?>

<!-- Hero Banner -->
<section class="relative h-64 sm:h-80 w-full overflow-hidden bg-slate-900">
  <img src="assets/images/ims15.jpg" alt="School Rules" class="w-full h-full object-cover opacity-50" />
  <div class="absolute inset-0 bg-black/45 flex items-center justify-center">
    <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-wide drop-shadow">School Rules &amp; Code of Conduct</h1>
  </div>
</section>

<!-- Rules Section -->
<section class="py-16 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
    <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
      <div class="bg-white p-2 rounded-2xl border border-slate-200 shadow-sm">
        <img src="assets/images/ims14.jpg" alt="Saraswati Students" class="w-full h-64 object-cover rounded-xl" />
      </div>
      <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h3 class="text-lg font-bold text-emerald-800 mb-2">Discipline &amp; Sanskar</h3>
        <p class="text-sm text-slate-600 leading-relaxed">
          At <?php echo $schoolInfo['shortName']; ?>, we believe discipline is the foundation of character and academic excellence.
        </p>
      </div>
    </div>

    <div class="lg:col-span-8 bg-white p-6 sm:p-10 rounded-2xl border border-slate-200 shadow-sm">
      <h2 class="text-2xl sm:text-3xl font-serif font-bold text-[#0B2A4A] mb-6">General School Rules</h2>
      <ol class="space-y-3.5 text-sm sm:text-base text-slate-600 leading-relaxed list-decimal pl-5">
        <?php foreach ($rules as $rule): ?>
          <li class="pl-1"><?php echo htmlspecialchars($rule); ?></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
