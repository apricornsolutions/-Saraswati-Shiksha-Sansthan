<?php
$dataFile = __DIR__ . '/../data/site_data.json';

$defaultData = [
    'schoolInfo' => [
        'name' => 'Saraswati Shiksha Sansthan Sr. Sec. School',
        'shortName' => 'Saraswati Shiksha Sansthan',
        'tagline' => 'Empowering Young Minds Since 1987',
        'location' => 'Sonipat, Haryana',
        'address' => 'Murthal Road, Near ASR CNG Filling Station, Vikas Nagar / Jeevan Vihar, Sonipat, Haryana – 131001',
        'affiliationNo' => '531202',
        'schoolCode' => '41184',
        'trust' => 'Shiksha Bharti Mahan Vidyalaya Educational Society Trust (Est. 1987)',
        'email' => 'saraswatischool02@gmail.com',
        'phone' => '+91-130-2211202',
        'mobile' => '8222960965, 9255521868',
        'officeHours' => 'Monday – Saturday: 8:00 AM – 2:30 PM',
        'campusArea' => '4+ Acres Green Campus',
        'announcement' => '📢 Admissions Open for Academic Session 2026–27 (Playschool to Class XII) • CBSE Affiliation No: 531202 • School Code: 41184 • Annual Sports & Cultural Meet 2026',
    ],
    'notices' => [
        ['id' => 'n1', 'title' => 'Admissions Open for Academic Session 2026-27 (Nursery to Class XII)', 'category' => 'Admission', 'date' => '2026-12-01'],
        ['id' => 'n2', 'title' => 'CBSE Board Examination Date Sheet & Pre-Board Schedule', 'category' => 'Academic', 'date' => '2026-12-10'],
        ['id' => 'n3', 'title' => 'Annual Sports & Cultural Meet 2026', 'category' => 'Event', 'date' => '2026-12-15'],
        ['id' => 'n4', 'title' => 'Parent-Teacher Meeting (PTM) Notification', 'category' => 'Circular', 'date' => '2026-12-18'],
    ],
    'heroSlides' => [
        ['id' => 'h1', 'url' => 'assets/images/ims1.jpg', 'caption' => 'Saraswati Shiksha Sansthan Campus'],
        ['id' => 'h2', 'url' => 'assets/images/ims14.jpg', 'caption' => 'Modern Smart Classrooms'],
        ['id' => 'h3', 'url' => 'assets/images/ims15.jpg', 'caption' => 'Interactive Learning Environment'],
        ['id' => 'h4', 'url' => 'assets/images/ims13.jpg', 'caption' => 'Student Activities & Excellence'],
        ['id' => 'h5', 'url' => 'assets/images/ims12.jpg', 'caption' => '4+ Acres Lush Green Campus'],
    ],
    'homeSections' => [
        'welcomeTitle' => 'Welcome to Saraswati Shiksha Sansthan',
        'welcomeText' => "Since 1987, Saraswati Shiksha Sansthan Sr. Sec. School has been dedicated to nurturing confident, creative, and compassionate learners. We believe in unlocking every child's unique potential through a holistic CBSE approach that seamlessly integrates academic excellence, creativity, and strong values (sanskar), all within a supportive and enriching 4+ acre campus.",
        'welcomeImg1' => 'assets/images/ims1.jpg',
        'welcomeImg2' => 'assets/images/ims14.jpg',
        'awardTitle' => 'School Excellence Award',
        'awardText' => 'Congratulations to our Chairman Sir – Sukhpriya Shastri Ji. Token of recognition given to S-7 for contribution in maintaining the highest standard of education by Chief Guest: Dr. Gajendra Singh (Yudhishter – Main Character of Mahabharata).',
        'bestSchoolTitle' => 'Best School Upto XII',
        'bestSchoolText' => 'Schools are developing and implementing classroom activities to help students in building physical and academic skills. Advanced learning platforms with the help of technology have definitely changed the way educators teach and students learn.',
    ],
    'advantageCards' => [
        ['id' => 'adv1', 'title' => 'Innovative Teaching Methodology', 'img' => 'assets/images/ims14.jpg'],
        ['id' => 'adv2', 'title' => 'Experienced & Caring Faculty', 'img' => 'assets/images/ims15.jpg'],
        ['id' => 'adv3', 'title' => 'State-Of-The-Art Infrastructure', 'img' => 'assets/images/ims1.jpg'],
        ['id' => 'adv4', 'title' => 'Focus On Life Skills & Values', 'img' => 'assets/images/ims12.jpg'],
    ],
    'blogs' => [
        ['id' => 'b1', 'date' => 'December 11, 2026', 'title' => 'BUILDING CONFIDENCE THROUGH CO-CURRICULAR ACTIVITIES', 'img' => 'assets/images/ims14.jpg'],
        ['id' => 'b2', 'date' => 'December 07, 2026', 'title' => 'PREPARING FOR CBSE BOARD EXAMS WITH CONCEPTUAL CLARITY', 'img' => 'assets/images/ims15.jpg'],
        ['id' => 'b3', 'date' => 'December 05, 2026', 'title' => 'IMPORTANCE OF YOGA & SPORTS IN DAILY SCHOOL LIFE', 'img' => 'assets/images/ims12.jpg'],
    ],
    'facilities' => [
        ['id' => 'f1', 'title' => 'Smart Classrooms', 'description' => 'Interactive digital boards and ergonomic seating across spacious, well-ventilated rooms.'],
        ['id' => 'f2', 'title' => 'Science Laboratories', 'description' => 'Dedicated, fully equipped Physics, Chemistry, and Biology labs for practical experimentation.'],
        ['id' => 'f3', 'title' => 'Computer Lab & Wi-Fi', 'description' => 'Modern computing workstations with high-speed internet and guided coding sessions.'],
        ['id' => 'f4', 'title' => 'Rich Library', 'description' => 'Thousands of reference books, encyclopedias, periodicals, and quiet reading zones.'],
        ['id' => 'f5', 'title' => 'Sports & Yoga', 'description' => 'Expansive playgrounds for athletics, cricket, basketball, plus daily yoga and wellness.'],
        ['id' => 'f6', 'title' => 'Music, Dance & Activity', 'description' => 'Dedicated studios for performing arts, fine arts, and cultural expression.'],
        ['id' => 'f7', 'title' => 'Safe Transport', 'description' => 'GPS-enabled bus fleet covering Sonipat and surrounding routes with trained attendants.'],
        ['id' => 'f8', 'title' => '24/7 Campus Security', 'description' => 'CCTV-monitored 4+ acre campus with strict visitor verification and medical room.'],
    ],
];

require_once __DIR__ . '/db.php';

if (!file_exists($dataFile)) {
    db_save_site_data($defaultData, $dataFile);
}

$siteData = db_get_site_data($dataFile);
if (!is_array($siteData) || empty($siteData)) {
    $siteData = $defaultData;
    db_save_site_data($siteData, $dataFile);
}

$schoolInfo = $siteData['schoolInfo'] ?? $defaultData['schoolInfo'];
$notices = $siteData['notices'] ?? $defaultData['notices'];
$facilities = $siteData['facilities'] ?? $defaultData['facilities'];
$heroSlides = $siteData['heroSlides'] ?? $defaultData['heroSlides'];
$homeSections = $siteData['homeSections'] ?? $defaultData['homeSections'];

$stats = [
    ['label' => 'Years of Legacy', 'value' => '38+'],
    ['label' => 'Campus Area', 'value' => '4+ Acres'],
    ['label' => 'CBSE Affiliation', 'value' => $schoolInfo['affiliationNo']],
    ['label' => 'Board Results', 'value' => '100%'],
];

$academicStages = [
    [
        'title' => 'Pre-Primary Wing',
        'grades' => 'Playschool – KG',
        'description' => 'Joyful, activity-based foundational learning focusing on motor skills, phonics, storytelling, and social confidence.',
        'badge' => 'from-amber-500 to-orange-600',
    ],
    [
        'title' => 'Primary Wing',
        'grades' => 'Classes I – V',
        'description' => 'Strong conceptual grounding in Languages, Mathematics, Environmental Studies, and creative arts.',
        'badge' => 'from-sky-500 to-blue-600',
    ],
    [
        'title' => 'Middle Wing',
        'grades' => 'Classes VI – VIII',
        'description' => 'Inquiry-driven CBSE curriculum with hands-on science labs, computer literacy, and co-curricular clubs.',
        'badge' => 'from-emerald-500 to-teal-600',
    ],
    [
        'title' => 'Senior Secondary Wing',
        'grades' => 'Classes IX – XII',
        'description' => 'Focused academic mentoring across Science, Commerce, and Humanities streams for board & competitive excellence.',
        'badge' => 'from-indigo-600 to-blue-900',
    ],
];

$leadershipMessages = [
    [
        'role' => "Chairman's Message",
        'name' => 'Shiksha Bharti Mahan Vidyalaya Educational Society Trust',
        'quote' => 'Since 1987, our mission has been to nurture disciplined, compassionate, and intellectually curious citizens who lead with integrity.',
    ],
    [
        'role' => "Principal's Message",
        'name' => 'Principal, Saraswati Shiksha Sansthan',
        'quote' => 'We blend strong CBSE academic rigor with values, sports, and technology so every child discovers their unique potential.',
    ],
    [
        'role' => "Head Mistress's Message",
        'name' => 'Head Mistress, Primary & Middle Wing',
        'quote' => 'Every child learns differently. Our supportive teachers create a warm, encouraging environment where curiosity thrives.',
    ],
];
