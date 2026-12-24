<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

$contactsFile = __DIR__ . '/../data/contacts.json';
$admissionsFile = __DIR__ . '/../data/admissions.json';

if ($pdo) {
    $contacts = $pdo->query('SELECT * FROM contacts ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    $admissions = $pdo->query('SELECT id, student_name AS studentName, parent_name AS parentName, phone, email, grade_applying_for AS gradeApplyingFor, previous_school AS previousSchool, address, status, created_at AS createdAt FROM admissions ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
} else {
    $contacts = file_exists($contactsFile) ? (json_decode(file_get_contents($contactsFile), true) ?: []) : [];
    $admissions = file_exists($admissionsFile) ? (json_decode(file_get_contents($admissionsFile), true) ?: []) : [];
}

$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_page') {
        $pg = $_POST['page_key'] ?? 'home';
        $siteData['pages'][$pg] = [
            'title' => trim($_POST['page_title'] ?? ''),
            'subtitle' => trim($_POST['page_subtitle'] ?? ''),
            'content' => trim($_POST['page_content'] ?? ''),
        ];
        db_save_site_data($siteData, $dataFile);
        $successMsg = ucfirst($pg) . ' page content updated!';
    } elseif ($action === 'update_info') {
        $siteData['schoolInfo']['name'] = trim($_POST['name'] ?? $schoolInfo['name']);
        $siteData['schoolInfo']['shortName'] = trim($_POST['shortName'] ?? $schoolInfo['shortName']);
        $siteData['schoolInfo']['phone'] = trim($_POST['phone'] ?? $schoolInfo['phone']);
        $siteData['schoolInfo']['mobile'] = trim($_POST['mobile'] ?? $schoolInfo['mobile']);
        $siteData['schoolInfo']['email'] = trim($_POST['email'] ?? $schoolInfo['email']);
        $siteData['schoolInfo']['address'] = trim($_POST['address'] ?? $schoolInfo['address']);
        $siteData['schoolInfo']['announcement'] = trim($_POST['announcement'] ?? $schoolInfo['announcement']);
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'School Information & Announcement Ticker updated!';
    } elseif ($action === 'add_notice') {
        array_unshift($siteData['notices'], [
            'id' => uniqid('n_'),
            'title' => trim($_POST['title']),
            'category' => trim($_POST['category']),
            'date' => trim($_POST['date']),
        ]);
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'New notice added!';
    } elseif ($action === 'delete_notice') {
        $id = $_POST['id'] ?? '';
        $siteData['notices'] = array_values(array_filter($siteData['notices'], fn($n) => $n['id'] !== $id));
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Notice deleted!';
    } elseif ($action === 'add_hero') {
        $imgUrl = trim($_POST['url'] ?? '');
        if (!empty($_FILES['hero_img']['name'])) {
            if ($_FILES['hero_img']['error'] === UPLOAD_ERR_OK) {
                $fileName = time() . '_' . basename($_FILES['hero_img']['name']);
                if (move_uploaded_file($_FILES['hero_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fileName)) {
                    $imgUrl = 'assets/images/' . rawurlencode($fileName);
                }
            } else {
                $errorMsg = 'Image upload failed (error code ' . $_FILES['hero_img']['error'] . '). Try a smaller image (< 2MB).';
            }
        }
        if ($imgUrl) {
            if (empty($siteData['heroSlides'])) {
                $siteData['heroSlides'] = $defaultData['heroSlides'] ?? [];
            }
            $siteData['heroSlides'][] = [
                'id' => uniqid('h_'),
                'url' => $imgUrl,
                'caption' => trim($_POST['caption'] ?? 'Saraswati Shiksha Sansthan'),
            ];
            db_save_site_data($siteData, $dataFile);
            $successMsg = 'Hero banner slide added!';
        }
    } elseif ($action === 'update_hero') {
        $id = $_POST['id'] ?? '';
        if (empty($siteData['heroSlides'])) {
            $siteData['heroSlides'] = $defaultData['heroSlides'] ?? [];
        }
        foreach ($siteData['heroSlides'] as &$hs) {
            if (($hs['id'] ?? '') === $id) {
                $hs['caption'] = trim($_POST['caption'] ?? '');
                if (!empty($_FILES['hero_img']['name']) && $_FILES['hero_img']['error'] === UPLOAD_ERR_OK) {
                    $fn = time() . '_' . basename($_FILES['hero_img']['name']);
                    if (move_uploaded_file($_FILES['hero_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                        $hs['url'] = 'assets/images/' . rawurlencode($fn);
                    }
                }
            }
        }
        unset($hs);
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Hero banner slide updated!';
    } elseif ($action === 'update_hero_text') {
        $siteData['heroBadge'] = trim($_POST['heroBadge'] ?? '');
        $siteData['heroTitle'] = trim($_POST['heroTitle'] ?? '');
        $siteData['heroSubtitle'] = trim($_POST['heroSubtitle'] ?? '');
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Hero section text updated!';
    } elseif ($action === 'delete_hero') {
        $id = $_POST['id'] ?? '';
        $currentSlides = $siteData['heroSlides'] ?? $heroSlides;
        $siteData['heroSlides'] = array_values(array_filter($currentSlides, fn($h) => ($h['id'] ?? '') !== $id));
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Hero banner slide deleted!';
    } elseif ($action === 'update_home_sections') {
        $siteData['homeSections']['welcomeTitle'] = trim($_POST['welcomeTitle'] ?? '');
        $siteData['homeSections']['welcomeText'] = trim($_POST['welcomeText'] ?? '');
        $siteData['homeSections']['awardTitle'] = trim($_POST['awardTitle'] ?? '');
        $siteData['homeSections']['awardText'] = trim($_POST['awardText'] ?? '');
        $siteData['homeSections']['bestSchoolTitle'] = trim($_POST['bestSchoolTitle'] ?? '');
        $siteData['homeSections']['bestSchoolText'] = trim($_POST['bestSchoolText'] ?? '');
        foreach (['welcomeImg1', 'welcomeImg2', 'awardImg1', 'awardImg2', 'bestSchoolImg'] as $imgField) {
            if (!empty($_FILES[$imgField]['name'])) {
                $fn = time() . '_' . basename($_FILES[$imgField]['name']);
                if (move_uploaded_file($_FILES[$imgField]['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                    $siteData['homeSections'][$imgField] = 'assets/images/' . rawurlencode($fn);
                }
            }
        }
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Home Page sections updated!';
    } elseif ($action === 'add_adv') {
        $imgUrl = 'assets/images/ims1.jpg';
        if (!empty($_FILES['adv_img']['name'])) {
            $fn = time() . '_' . basename($_FILES['adv_img']['name']);
            if (move_uploaded_file($_FILES['adv_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                $imgUrl = 'assets/images/' . rawurlencode($fn);
            }
        }
        $siteData['advantageCards'][] = ['id' => uniqid('adv_'), 'title' => trim($_POST['title']), 'img' => $imgUrl];
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Advantage card added!';
    } elseif ($action === 'update_adv') {
        $id = $_POST['id'] ?? '';
        foreach ($siteData['advantageCards'] as &$advItem) {
            if (($advItem['id'] ?? '') === $id) {
                $advItem['title'] = trim($_POST['title']);
                if (!empty($_FILES['adv_img']['name'])) {
                    $fn = time() . '_' . basename($_FILES['adv_img']['name']);
                    if (move_uploaded_file($_FILES['adv_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                        $advItem['img'] = 'assets/images/' . rawurlencode($fn);
                    }
                }
            }
        }
        unset($advItem);
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Advantage card updated!';
    } elseif ($action === 'delete_adv') {
        $id = $_POST['id'] ?? '';
        $siteData['advantageCards'] = array_values(array_filter($siteData['advantageCards'] ?? [], fn($x) => ($x['id'] ?? '') !== $id));
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Advantage card deleted!';
    } elseif ($action === 'add_blog') {
        $imgUrl = 'assets/images/ims14.jpg';
        if (!empty($_FILES['blog_img']['name'])) {
            $fn = time() . '_' . basename($_FILES['blog_img']['name']);
            if (move_uploaded_file($_FILES['blog_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                $imgUrl = 'assets/images/' . rawurlencode($fn);
            }
        }
        $siteData['blogs'] = $siteData['blogs'] ?? $defaultData['blogs'];
        array_unshift($siteData['blogs'], ['id' => uniqid('b_'), 'date' => date('F d, Y'), 'title' => trim($_POST['title']), 'img' => $imgUrl]);
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Blog post added!';
    } elseif ($action === 'delete_blog') {
        $id = $_POST['id'] ?? '';
        $siteData['blogs'] = array_values(array_filter($siteData['blogs'] ?? [], fn($x) => ($x['id'] ?? '') !== $id));
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Blog post deleted!';
    } elseif ($action === 'add_facility') {
        $imgUrl = 'assets/images/ims1.jpg';
        if (!empty($_FILES['fac_img']['name'])) {
            $fn = time() . '_' . basename($_FILES['fac_img']['name']);
            if (move_uploaded_file($_FILES['fac_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                $imgUrl = 'assets/images/' . rawurlencode($fn);
            }
        }
        $siteData['facilities'][] = [
            'id' => uniqid('f_'),
            'title' => trim($_POST['title']),
            'description' => trim($_POST['description']),
            'img' => $imgUrl,
        ];
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Facility card added!';
    } elseif ($action === 'update_facility') {
        $id = $_POST['id'] ?? '';
        foreach ($siteData['facilities'] as &$f) {
            if (($f['id'] ?? '') === $id) {
                $f['title'] = trim($_POST['title']);
                $f['description'] = trim($_POST['description']);
                if (!empty($_FILES['fac_img']['name'])) {
                    $fn = time() . '_' . basename($_FILES['fac_img']['name']);
                    if (move_uploaded_file($_FILES['fac_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                        $f['img'] = 'assets/images/' . rawurlencode($fn);
                    }
                }
            }
        }
        unset($f);
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Facility card updated!';
    } elseif ($action === 'delete_facility') {
        $id = $_POST['id'] ?? '';
        $siteData['facilities'] = array_values(array_filter($siteData['facilities'], fn($f) => ($f['id'] ?? '') !== $id));
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Facility card deleted!';
    } elseif ($action === 'add_scholarship') {
        $imgUrl = 'assets/images/ims12.jpg';
        if (!empty($_FILES['sch_img']['name'])) {
            $fn = time() . '_' . basename($_FILES['sch_img']['name']);
            if (move_uploaded_file($_FILES['sch_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                $imgUrl = 'assets/images/' . rawurlencode($fn);
            }
        }
        $siteData['scholarships'][] = [
            'id' => uniqid('sch_'),
            'title' => trim($_POST['title']),
            'award' => trim($_POST['award']),
            'eligibility' => trim($_POST['eligibility']),
            'deadline' => trim($_POST['deadline']),
            'class' => trim($_POST['class'] ?? 'Class 10'),
            'gender' => trim($_POST['gender'] ?? 'All'),
            'state' => trim($_POST['state'] ?? 'Haryana'),
            'status' => trim($_POST['status'] ?? 'Live'),
            'year' => trim($_POST['year'] ?? '2026-27'),
            'fee' => intval($_POST['fee'] ?? 200),
            'about_program' => trim($_POST['about_program'] ?? ''),
            'supported_by' => trim($_POST['supported_by'] ?? ''),
            'duration' => trim($_POST['duration'] ?? ''),
            'min_marks' => trim($_POST['min_marks'] ?? ''),
            'income_limit' => trim($_POST['income_limit'] ?? ''),
            'categories' => trim($_POST['categories'] ?? ''),
            'mode' => trim($_POST['mode'] ?? 'Online'),
            'highlights' => trim($_POST['highlights'] ?? ''),
            'objectives' => trim($_POST['objectives'] ?? ''),
            'benefits' => trim($_POST['benefits'] ?? ''),
            'eligibility_details' => trim($_POST['eligibility_details'] ?? ''),
            'documents' => trim($_POST['documents'] ?? ''),
            'steps_to_apply' => trim($_POST['steps_to_apply'] ?? ''),
            'selection_process' => trim($_POST['selection_process'] ?? ''),
            'contact_email' => trim($_POST['contact_email'] ?? ''),
            'contact_phone' => trim($_POST['contact_phone'] ?? ''),
            'img' => $imgUrl,
        ];
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Scholarship added!';
    } elseif ($action === 'update_scholarship') {
        $id = $_POST['id'] ?? '';
        foreach ($siteData['scholarships'] as &$sc) {
            if (($sc['id'] ?? '') === $id) {
                $sc['title'] = trim($_POST['title']);
                $sc['award'] = trim($_POST['award']);
                $sc['eligibility'] = trim($_POST['eligibility']);
                $sc['deadline'] = trim($_POST['deadline']);
                $sc['class'] = trim($_POST['class'] ?? 'Class 10');
                $sc['gender'] = trim($_POST['gender'] ?? 'All');
                $sc['state'] = trim($_POST['state'] ?? 'Haryana');
                $sc['status'] = trim($_POST['status'] ?? 'Live');
                $sc['year'] = trim($_POST['year'] ?? '2026-27');
                $sc['fee'] = intval($_POST['fee'] ?? 200);
                $sc['about_program'] = trim($_POST['about_program'] ?? '');
                $sc['supported_by'] = trim($_POST['supported_by'] ?? '');
                $sc['duration'] = trim($_POST['duration'] ?? '');
                $sc['min_marks'] = trim($_POST['min_marks'] ?? '');
                $sc['income_limit'] = trim($_POST['income_limit'] ?? '');
                $sc['categories'] = trim($_POST['categories'] ?? '');
                $sc['mode'] = trim($_POST['mode'] ?? 'Online');
                $sc['highlights'] = trim($_POST['highlights'] ?? '');
                $sc['objectives'] = trim($_POST['objectives'] ?? '');
                $sc['benefits'] = trim($_POST['benefits'] ?? '');
                $sc['eligibility_details'] = trim($_POST['eligibility_details'] ?? '');
                $sc['documents'] = trim($_POST['documents'] ?? '');
                $sc['steps_to_apply'] = trim($_POST['steps_to_apply'] ?? '');
                $sc['selection_process'] = trim($_POST['selection_process'] ?? '');
                $sc['contact_email'] = trim($_POST['contact_email'] ?? '');
                $sc['contact_phone'] = trim($_POST['contact_phone'] ?? '');
                if (!empty($_FILES['sch_img']['name'])) {
                    $fn = time() . '_' . basename($_FILES['sch_img']['name']);
                    if (move_uploaded_file($_FILES['sch_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                        $sc['img'] = 'assets/images/' . rawurlencode($fn);
                    }
                }
            }
        }
        unset($sc);
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Scholarship updated!';
    } elseif ($action === 'delete_scholarship') {
        $id = $_POST['id'] ?? '';
        $siteData['scholarships'] = array_values(array_filter($siteData['scholarships'] ?? [], fn($sc) => ($sc['id'] ?? '') !== $id));
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Scholarship deleted!';
    } elseif ($action === 'update_sch_page') {
        $siteData['schPage'] = [
            'ticker' => trim($_POST['ticker'] ?? ''),
            'hero_badge' => trim($_POST['hero_badge'] ?? ''),
            'hero_title' => trim($_POST['hero_title'] ?? ''),
            'hero_subtitle' => trim($_POST['hero_subtitle'] ?? ''),
            'tour_title' => trim($_POST['tour_title'] ?? ''),
            'tour_subtitle' => trim($_POST['tour_subtitle'] ?? ''),
        ];
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Scholarship page sections updated!';
    } elseif ($action === 'add_sch_story') {
        $imgUrl = 'assets/images/ims12.jpg';
        if (!empty($_FILES['story_img']['name']) && $_FILES['story_img']['error'] === UPLOAD_ERR_OK) {
            $fn = time() . '_' . basename($_FILES['story_img']['name']);
            if (move_uploaded_file($_FILES['story_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                $imgUrl = 'assets/images/' . rawurlencode($fn);
            }
        }
        $siteData['scholarStories'][] = [
            'id' => uniqid('st_'),
            'name' => trim($_POST['name'] ?? ''),
            'subtitle' => trim($_POST['subtitle'] ?? ''),
            'quote' => trim($_POST['quote'] ?? ''),
            'img' => $imgUrl,
        ];
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Scholar story added!';
    } elseif ($action === 'delete_sch_story') {
        $id = $_POST['id'] ?? '';
        $siteData['scholarStories'] = array_values(array_filter($siteData['scholarStories'] ?? [], fn($st) => ($st['id'] ?? '') !== $id));
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Scholar story deleted!';
    } elseif ($action === 'add_sch_banner') {
        $imgUrl = '';
        if (!empty($_FILES['banner_img']['name']) && $_FILES['banner_img']['error'] === UPLOAD_ERR_OK) {
            $fn = time() . '_' . basename($_FILES['banner_img']['name']);
            if (move_uploaded_file($_FILES['banner_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                $imgUrl = 'assets/images/' . rawurlencode($fn);
            }
        }
        if ($imgUrl) {
            $siteData['schBanners'][] = [
                'id' => uniqid('sb_'),
                'title' => trim($_POST['title'] ?? 'Scholarship Banner'),
                'img' => $imgUrl,
            ];
            db_save_site_data($siteData, $dataFile);
            $successMsg = 'Scholarship hero banner added!';
        }
    } elseif ($action === 'update_sch_banner') {
        $id = $_POST['id'] ?? '';
        foreach ($siteData['schBanners'] as &$sb) {
            if (($sb['id'] ?? '') === $id) {
                $sb['title'] = trim($_POST['title'] ?? '');
                if (!empty($_FILES['banner_img']['name']) && $_FILES['banner_img']['error'] === UPLOAD_ERR_OK) {
                    $fn = time() . '_' . basename($_FILES['banner_img']['name']);
                    if (move_uploaded_file($_FILES['banner_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                        $sb['img'] = 'assets/images/' . rawurlencode($fn);
                    }
                }
            }
        }
        unset($sb);
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Scholarship hero banner updated!';
    } elseif ($action === 'delete_sch_banner') {
        $id = $_POST['id'] ?? '';
        $siteData['schBanners'] = array_values(array_filter($siteData['schBanners'] ?? [], fn($sb) => ($sb['id'] ?? '') !== $id));
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Scholarship hero banner deleted!';
    } elseif ($action === 'upload_photo' && !empty($_FILES['photo']['name'])) {
        $targetDir = __DIR__ . '/../assets/images/';
        $fileName = basename($_FILES['photo']['name']);
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetDir . $fileName)) {
            $successMsg = 'Photo uploaded: assets/images/' . $fileName;
        }
    } elseif ($action === 'add_video') {
        $videoUrl = trim($_POST['video_url'] ?? '');
        if (!empty($_FILES['video_file']['name'])) {
            $fn = time() . '_' . basename($_FILES['video_file']['name']);
            if (move_uploaded_file($_FILES['video_file']['tmp_name'], __DIR__ . '/../assets/videos/' . $fn)) {
                $videoUrl = 'assets/videos/' . rawurlencode($fn);
            }
        }
        if ($videoUrl) {
            $siteData['videos'][] = [
                'id' => uniqid('v_'),
                'title' => trim($_POST['title'] ?? 'School Video'),
                'url' => $videoUrl,
            ];
            db_save_site_data($siteData, $dataFile);
            $successMsg = 'Video added to Video Gallery!';
        }
    } elseif ($action === 'delete_video') {
        $id = $_POST['id'] ?? '';
        $siteData['videos'] = array_values(array_filter($siteData['videos'] ?? [], fn($v) => ($v['id'] ?? '') !== $id));
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Video deleted!';
    } elseif ($action === 'update_cbse') {
        $siteData['cbse'] = [
            'principal' => trim($_POST['principal'] ?? ''),
            'qualification' => trim($_POST['qualification'] ?? ''),
            'contact' => trim($_POST['contact'] ?? ''),
            'totalTeachers' => trim($_POST['totalTeachers'] ?? ''),
            'pgt' => trim($_POST['pgt'] ?? ''),
            'tgt' => trim($_POST['tgt'] ?? ''),
            'prt' => trim($_POST['prt'] ?? ''),
            'videoLink' => trim($_POST['videoLink'] ?? ''),
        ];
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'CBSE Mandatory Information updated!';
    } elseif ($action === 'delete_contact') {
        $id = $_POST['id'] ?? '';
        if ($pdo) {
            $pdo->prepare('DELETE FROM contacts WHERE id = ?')->execute([$id]);
            $contacts = $pdo->query('SELECT * FROM contacts ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $contacts = array_values(array_filter($contacts, fn($c) => ($c['id'] ?? '') !== $id));
            file_put_contents($contactsFile, json_encode($contacts, JSON_PRETTY_PRINT));
        }
        $successMsg = 'Contact message deleted!';
    } elseif ($action === 'delete_admission') {
        $id = $_POST['id'] ?? '';
        if ($pdo) {
            $pdo->prepare('DELETE FROM admissions WHERE id = ?')->execute([$id]);
            $admissions = $pdo->query('SELECT id, student_name AS studentName, parent_name AS parentName, phone, email, grade_applying_for AS gradeApplyingFor, previous_school AS previousSchool, address, status, created_at AS createdAt FROM admissions ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $admissions = array_values(array_filter($admissions, fn($a) => ($a['id'] ?? '') !== $id));
            file_put_contents($admissionsFile, json_encode($admissions, JSON_PRETTY_PRINT));
        }
        $successMsg = 'Admission enquiry deleted!';
    } elseif ($action === 'add_faculty_card') {
        $imgUrl = 'assets/images/ims14.jpg';
        if (!empty($_FILES['fac_img']['name'])) {
            $fn = time() . '_' . basename($_FILES['fac_img']['name']);
            if (move_uploaded_file($_FILES['fac_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                $imgUrl = 'assets/images/' . rawurlencode($fn);
            }
        }
        $siteData['facultyCards'][] = ['id' => uniqid('fc_'), 'name' => trim($_POST['name']), 'role' => trim($_POST['role']), 'img' => $imgUrl];
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Faculty card added!';
    } elseif ($action === 'delete_faculty_card') {
        $id = $_POST['id'] ?? '';
        $siteData['facultyCards'] = array_values(array_filter($siteData['facultyCards'] ?? [], fn($x) => ($x['id'] ?? '') !== $id));
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Faculty card deleted!';
    } elseif ($action === 'update_about_images') {
        foreach (['aboutHeroImg', 'aboutTeamImg', 'chairmanImg', 'principalImg', 'hmImg'] as $f) {
            if (!empty($_FILES[$f]['name'])) {
                $fn = time() . '_' . basename($_FILES[$f]['name']);
                if (move_uploaded_file($_FILES[$f]['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                    $siteData['aboutImages'][$f] = 'assets/images/' . rawurlencode($fn);
                }
            }
        }
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'About Us images updated!';
    } elseif ($action === 'update_admission_page') {
        $siteData['admissionPage']['policyText'] = trim($_POST['policyText'] ?? '');
        $siteData['admissionPage']['rulesText'] = trim($_POST['rulesText'] ?? '');
        if (!empty($_FILES['admImg']['name'])) {
            $fn = time() . '_' . basename($_FILES['admImg']['name']);
            if (move_uploaded_file($_FILES['admImg']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                $siteData['admissionPage']['img'] = 'assets/images/' . rawurlencode($fn);
            }
        }
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Admission Page updated!';
    } elseif ($action === 'add_beyond') {
        $imgUrl = 'assets/images/ims12.jpg';
        if (!empty($_FILES['beyond_img']['name'])) {
            $fn = time() . '_' . basename($_FILES['beyond_img']['name']);
            if (move_uploaded_file($_FILES['beyond_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                $imgUrl = 'assets/images/' . rawurlencode($fn);
            }
        }
        $siteData['beyondCards'][] = [
            'id' => uniqid('by_'),
            'title' => trim($_POST['title']),
            'badge' => trim($_POST['badge'] ?? 'Co-Curricular'),
            'text' => trim($_POST['text']),
            'img' => $imgUrl,
        ];
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Beyond Academic card added!';
    } elseif ($action === 'update_beyond') {
        $id = $_POST['id'] ?? '';
        foreach ($siteData['beyondCards'] as &$bc) {
            if (($bc['id'] ?? '') === $id) {
                $bc['title'] = trim($_POST['title']);
                $bc['badge'] = trim($_POST['badge'] ?? 'Beyond Academic');
                $bc['text'] = trim($_POST['text'] ?? '');
                if (!empty($_FILES['beyond_img']['name'])) {
                    $fn = time() . '_' . basename($_FILES['beyond_img']['name']);
                    if (move_uploaded_file($_FILES['beyond_img']['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                        $bc['img'] = 'assets/images/' . rawurlencode($fn);
                    }
                }
            }
        }
        unset($bc);
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Beyond Academic card updated!';
    } elseif ($action === 'delete_beyond') {
        $id = $_POST['id'] ?? '';
        $siteData['beyondCards'] = array_values(array_filter($siteData['beyondCards'] ?? [], fn($x) => ($x['id'] ?? '') !== $id));
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Beyond Academic card deleted!';
    } elseif ($action === 'update_result_page') {
        $siteData['resultPage']['subjects'] = trim($_POST['subjects'] ?? '');
        foreach (['result12Img', 'result10Img'] as $rf) {
            if (!empty($_FILES[$rf]['name'])) {
                $fn = time() . '_' . basename($_FILES[$rf]['name']);
                if (move_uploaded_file($_FILES[$rf]['tmp_name'], __DIR__ . '/../assets/images/' . $fn)) {
                    $siteData['resultPage'][$rf] = 'assets/images/' . rawurlencode($fn);
                }
            }
        }
        db_save_site_data($siteData, $dataFile);
        $successMsg = 'Result Page updated!';
    }

    $schoolInfo = $siteData['schoolInfo'];
    $notices = $siteData['notices'];
    $facilities = $siteData['facilities'];
    $heroSlides = $siteData['heroSlides'] ?? [];
    $homeSections = $siteData['homeSections'] ?? [];
}

$uploadedImages = array_values(array_diff(scandir(__DIR__ . '/../assets/images/'), ['.', '..']));
$tab = $_GET['tab'] ?? 'dashboard';
$tabs = [
    'dashboard' => 'Dashboard',
    'home' => 'Website Pages',
    'about' => 'Page Sections',
    'admissions' => 'Admissions',
    'contacts' => 'Enquiries',
    'gallery' => 'Media Library',
    'facilities' => 'Facilities',
    'academic' => 'Academics',
    'beyond' => 'Activities & Events',
    'result' => 'Testimonials',
    'awards' => 'Awards',
    'virtual' => 'Virtual Campus',
    'contact_details' => 'Contact Details',
    'menu' => 'Navigation/Menu',
    'seo' => 'SEO Settings',
    'users' => 'Users & Roles',
    'cbse' => 'Settings',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Saraswati School CMS | Admin Panel</title>
  <link rel="icon" type="image/png" href="../assets/favicon.png" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { font-family: 'Inter', sans-serif; }
    main section.bg-white {
      border-top: 3px solid #1D63ED;
      transition: box-shadow 0.25s ease, transform 0.25s ease;
    }
    main section.bg-white:hover {
      box-shadow: 0 10px 30px -10px rgba(10, 25, 49, 0.12);
    }
    main section.bg-white input[type="text"],
    main section.bg-white input[type="email"],
    main section.bg-white input[type="url"],
    main section.bg-white input[type="date"],
    main section.bg-white select,
    main section.bg-white textarea {
      background-color: #F8FAFC;
      border-color: #CBD5E1;
      transition: all 0.2s ease;
    }
    main section.bg-white input:focus,
    main section.bg-white select:focus,
    main section.bg-white textarea:focus {
      background-color: #FFFFFF;
      border-color: #1D63ED;
      box-shadow: 0 0 0 3px rgba(29, 99, 237, 0.15);
      outline: none;
    }
    main section.bg-white .border.rounded-xl,
    main section.bg-white .border.border-slate-200.rounded-xl {
      background: #FFFFFF;
      box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    main section.bg-white .border.rounded-xl:hover,
    main section.bg-white .border.border-slate-200.rounded-xl:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 24px -8px rgba(15, 23, 42, 0.14);
      border-color: #93C5FD;
    }
    main section.bg-white .border.rounded-xl img {
      transition: transform 0.4s ease;
    }
    main section.bg-white .border.rounded-xl:hover img {
      transform: scale(1.04);
    }
    main section.bg-white button.text-rose-600 {
      background: #FFF1F2;
      color: #E11D48;
      padding: 4px 10px;
      border-radius: 9999px;
      font-size: 11px;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.2s ease;
    }
    main section.bg-white button.text-rose-600:hover {
      background: #E11D48;
      color: #FFFFFF;
    }
    main section.bg-white button[type="submit"]:not(.text-rose-600) {
      box-shadow: 0 4px 12px -2px rgba(29, 99, 237, 0.35);
      transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
    }
    main section.bg-white button[type="submit"]:not(.text-rose-600):hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 16px -2px rgba(29, 99, 237, 0.45);
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(14px); }
      to { opacity: 1; transform: translateY(0); }
    }
    main > div, main > section {
      animation: fadeUp 0.45s ease-out both;
    }
    .grid > .bg-white.rounded-2xl {
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .grid > .bg-white.rounded-2xl:hover {
      transform: translateY(-3px);
      box-shadow: 0 14px 28px -10px rgba(10, 25, 49, 0.14);
      border-color: #BFDBFE;
    }
  </style>
</head>
<body class="bg-[#F4F7FE] text-slate-900 min-h-screen flex">

  <!-- Left Dark Navy Sidebar (matching reference) -->
  <aside id="adminSidebar" class="fixed md:static inset-y-0 left-0 z-50 w-64 bg-[#0A1931] text-slate-300 flex flex-col justify-between shrink-0 min-h-screen transition-all duration-300 -translate-x-full md:translate-x-0">
    <div>
      <!-- Brand Crest & Title -->
      <div class="p-5 text-center border-b border-white/10">
        <img src="../assets/favicon.png" alt="S-7" class="w-16 h-16 rounded-full mx-auto bg-white p-1 shadow-lg mb-3" />
        <div class="text-xs font-bold text-white leading-snug">Saraswati Shiksha Sansthan<br/>Sr. Sec. School, Sonipat</div>
        <div class="inline-flex items-center gap-1.5 mt-2 px-3 py-0.5 rounded-full bg-emerald-500/15 text-emerald-400 text-[10px] font-semibold">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Website Admin Panel
        </div>
      </div>

      <!-- Navigation -->
      <nav class="p-3 space-y-1 mt-1 overflow-y-auto max-h-[calc(100vh-220px)]">
        <a href="?tab=dashboard" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition <?php echo $tab === 'dashboard' ? 'bg-[#1D63ED] text-white shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white'; ?>">
          <span>Dashboard</span>
        </a>

        <!-- Website Pages Expandable Submenu -->
        <?php
        $websitePages = [
          'home' => 'Home Page',
          'about' => 'About Us Page',
          'admissions' => 'Admission Page',
          'academic' => 'Academic Page',
          'facilities' => 'Facilities Page',
          'scholarship' => 'Scholarship Page',
          'beyond' => 'Beyond Academic',
          'result' => 'Result Page',
          'gallery' => 'Gallery Page',
          'cbse' => 'CBSE Page',
          'contacts' => 'Contact Us Page',
        ];
        $isPageTab = array_key_exists($tab, $websitePages);
        ?>
        <details <?php echo $isPageTab ? 'open' : ''; ?> class="group">
          <summary class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold cursor-pointer list-none transition <?php echo $isPageTab ? 'bg-[#1D63ED] text-white shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white'; ?>">
            <span>Website Pages</span>
            <span class="text-[10px]">▾</span>
          </summary>
          <div class="pl-4 pr-1 py-1.5 space-y-1">
            <?php foreach ($websitePages as $pKey => $pLabel): ?>
              <a href="?tab=<?php echo $pKey; ?>" class="block px-3 py-1.5 rounded-lg text-[11px] font-medium transition <?php echo $tab === $pKey ? 'bg-white/15 text-amber-300 font-bold' : 'text-slate-400 hover:text-white hover:bg-white/5'; ?>">
                • <?php echo $pLabel; ?>
              </a>
            <?php endforeach; ?>
          </div>
        </details>

        <a href="?tab=contacts" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition text-slate-300 hover:bg-white/10 hover:text-white">
          <span>Enquiries</span>
          <?php if (count($contacts) > 0): ?><span class="px-1.5 py-0.5 rounded-full bg-white/20 text-[10px]"><?php echo count($contacts); ?></span><?php endif; ?>
        </a>
        <a href="?tab=admissions" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition text-slate-300 hover:bg-white/10 hover:text-white">
          <span>Admissions</span>
          <?php if (count($admissions) > 0): ?><span class="px-1.5 py-0.5 rounded-full bg-white/20 text-[10px]"><?php echo count($admissions); ?></span><?php endif; ?>
        </a>
        <a href="?tab=gallery" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition text-slate-300 hover:bg-white/10 hover:text-white">
          <span>Media Library</span>
        </a>
      </nav>
    </div>

    <!-- Bottom CMS Footer -->
    <div class="p-4 border-t border-white/10 text-center space-y-2">
      <a href="logout.php" class="block w-full py-2 rounded-lg bg-rose-600/20 hover:bg-rose-600 text-rose-300 hover:text-white text-xs font-bold transition">Logout</a>
      <div class="text-[11px] font-semibold text-amber-300">Saraswati School CMS</div>
      <div class="text-[10px] text-slate-400">v2.0.0 | Powered by Admin Panel</div>
    </div>
  </aside>

  <!-- Right Main Content -->
  <div class="flex-1 flex flex-col min-w-0">
    <!-- Top White Header -->
    <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-3 flex items-center justify-between gap-4 sticky top-0 z-30">
      <div class="flex items-center gap-3">
        <button onclick="toggleAdminSidebar()" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm" aria-label="Toggle Sidebar">☰</button>
        <span class="text-sm font-bold text-[#0A1931]"><?php echo $tabs[$tab] ?? 'Dashboard'; ?></span>
      </div>

      <div class="hidden md:flex items-center flex-1 max-w-md mx-4">
        <input type="text" placeholder="Search anything... (e.g. pages, students, events)" class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D63ED]" />
      </div>

      <div class="flex items-center gap-3">
        <a href="../index.php" target="_blank" class="px-3.5 py-2 rounded-xl bg-[#0A1931] hover:bg-slate-800 text-white text-xs font-bold transition">View Website →</a>
        <div class="flex items-center gap-2 pl-3 border-l border-slate-200">
          <div class="w-8 h-8 rounded-full bg-[#0A1931] text-white font-bold text-xs flex items-center justify-center">A</div>
          <span class="hidden sm:inline text-xs font-bold text-slate-700">Admin</span>
        </div>
      </div>
    </header>

    <main class="p-5 sm:p-8 space-y-6 flex-1">
      <?php if ($successMsg): ?>
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
          ✓ <?php echo htmlspecialchars($successMsg); ?>
        </div>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'dashboard'): ?>
        <!-- Website Overview Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <h1 class="text-2xl font-extrabold text-[#0A1931]">Website Overview</h1>
            <p class="text-xs text-slate-500 mt-0.5">Manage and monitor your school website from here</p>
          </div>
          <a href="../index.php" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0A1931] text-white text-xs font-bold shadow-sm hover:bg-slate-800 transition">View Website →</a>
        </div>

        <!-- 4 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-bold">📄</div>
            <div>
              <div class="text-xs text-slate-500 font-medium">Total Pages</div>
              <div class="text-2xl font-extrabold text-[#0A1931]">18</div>
              <div class="text-[11px] text-emerald-600 font-semibold">↑ Active &amp; Live</div>
            </div>
          </div>
          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl font-bold">🎓</div>
            <div>
              <div class="text-xs text-slate-500 font-medium">Admission Enquiries</div>
              <div class="text-2xl font-extrabold text-[#0A1931]"><?php echo count($admissions); ?></div>
              <div class="text-[11px] text-emerald-600 font-semibold">↑ Session 2026–27</div>
            </div>
          </div>
          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl font-bold">✓</div>
            <div>
              <div class="text-xs text-slate-500 font-medium">Published Notices</div>
              <div class="text-2xl font-extrabold text-[#0A1931]"><?php echo count($notices); ?></div>
              <div class="text-[11px] text-emerald-600 font-semibold">↑ Live on Home</div>
            </div>
          </div>
          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-xl font-bold">🖼️</div>
            <div>
              <div class="text-xs text-slate-500 font-medium">Media Assets</div>
              <div class="text-2xl font-extrabold text-[#0A1931]"><?php echo count($uploadedImages); ?></div>
              <div class="text-[11px] text-emerald-600 font-semibold">↑ School Photos</div>
            </div>
          </div>
        </div>

        <!-- Middle Row: Website Visits Chart + Recent Enquiries + Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
          <div class="lg:col-span-5 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-3">
              <h3 class="font-bold text-sm text-[#0A1931]">Website Visits (Real-Time)</h3>
              <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg">Live • Last 7 Days</span>
            </div>
            <canvas id="visitsChart" height="145"></canvas>
            <?php
            $vFile = __DIR__ . '/../data/visits.json';
            $vData = file_exists($vFile) ? (json_decode(file_get_contents($vFile), true) ?: []) : [];
            $chartLabels = [];
            $chartValues = [];
            for ($d = 6; $d >= 0; $d--) {
                $dt = date('Y-m-d', strtotime("-{$d} days"));
                $chartLabels[] = date('M d', strtotime($dt));
                $chartValues[] = (int)($vData[$dt] ?? 0);
            }
            ?>
            <script>
              new Chart(document.getElementById('visitsChart'), {
                type: 'line',
                data: {
                  labels: <?php echo json_encode($chartLabels); ?>,
                  datasets: [{
                    label: 'Visits',
                    data: <?php echo json_encode($chartValues); ?>,
                    borderColor: '#1D63ED',
                    backgroundColor: 'rgba(29, 99, 237, 0.12)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#1D63ED',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.35
                  }]
                },
                options: {
                  plugins: { legend: { display: false } },
                  scales: {
                    y: { beginAtZero: true, ticks: { precision: 0, font: { size: 10 } }, grid: { color: '#f1f5f9' } },
                    x: { ticks: { font: { size: 10 } }, grid: { display: false } }
                  }
                }
              });
            </script>
          </div>

          <div class="lg:col-span-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-bold text-sm text-[#0A1931]">Recent Enquiries</h3>
              <a href="?tab=contacts" class="text-xs font-bold text-[#1D63ED] hover:underline">View All →</a>
            </div>
            <div class="space-y-2.5 text-xs">
              <?php if (empty($admissions) && empty($contacts)): ?>
                <p class="text-slate-400">No enquiries submitted yet.</p>
              <?php else: ?>
                <?php foreach (array_slice($admissions, 0, 4) as $a): ?>
                  <div class="flex items-center justify-between py-2 border-b border-slate-100">
                    <div><span class="font-bold text-[#0A1931]"><?php echo htmlspecialchars($a['studentName'] ?? ''); ?></span> <span class="text-slate-400">• <?php echo htmlspecialchars($a['gradeApplyingFor'] ?? ''); ?></span></div>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">New</span>
                  </div>
                <?php endforeach; ?>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>
            </div>
          </div>

          <div class="lg:col-span-3 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-2.5">
            <h3 class="font-bold text-sm text-[#0A1931] mb-3">Quick Actions</h3>
            <a href="?tab=home" class="block text-center py-2.5 rounded-xl bg-[#0A1931] hover:bg-slate-800 text-white text-xs font-bold transition">+ Add Notice / Slide</a>
            <a href="?tab=home" class="block text-center py-2.5 rounded-xl bg-[#1D63ED] hover:bg-blue-700 text-white text-xs font-bold transition">Edit Homepage</a>
            <a href="?tab=facilities" class="block text-center py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">+ Add Facility</a>
            <a href="?tab=gallery" class="block text-center py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold transition">Upload Media</a>
          </div>
        </div>

        <!-- Bottom Row: Frontend Content Status + Recent Updates -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
          <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-bold text-base text-[#0A1931]">Frontend Content Status</h3>
              <a href="?tab=home" class="text-xs font-bold text-[#1D63ED] hover:underline">View All Pages →</a>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-xs sm:text-sm text-left">
                <thead class="text-slate-400 border-b border-slate-200">
                  <tr><th class="py-2.5">Page / Section</th><th>Status</th><th>Last Updated</th><th>Action</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <?php
                  $feRows = [
                    ['home', 'Homepage', '17 Dec 2026, 11:20 AM'],
                    ['about', 'About Us', '16 Dec 2026, 04:15 PM'],
                    ['admissions', 'Admissions', '15 Dec 2026, 03:30 PM'],
                    ['facilities', 'Facilities', '14 Dec 2026, 02:12 PM'],
                    ['academic', 'Academics', '13 Dec 2026, 01:45 PM'],
                    ['beyond', 'Activities & Events', '12 Dec 2026, 05:20 PM'],
                    ['contacts', 'Contact', '11 Dec 2026, 06:10 PM'],
                  ];
                  foreach ($feRows as $r): ?>
                    <tr class="hover:bg-slate-50">
                      <td class="py-3 font-semibold text-[#0A1931]"><?php echo $r[1]; ?></td>
                      <td><span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Published</span></td>
                      <td class="text-xs text-slate-500"><?php echo $r[2]; ?></td>
                      <td class="flex items-center gap-1 py-2.5">
                        <a href="?tab=<?php echo $r[0]; ?>" class="px-3 py-1 rounded-lg border border-slate-200 hover:bg-slate-100 text-xs font-bold">Edit</a>
                        <a href="?tab=<?php echo $r[0]; ?>" class="px-2 py-1 rounded-lg border border-slate-200 hover:bg-slate-100 text-xs">⌄</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-bold text-base text-[#0A1931]">Recent Updates</h3>
              <a href="?tab=home" class="text-xs font-bold text-[#1D63ED] hover:underline">View All →</a>
            </div>
            <div class="space-y-4 text-xs">
              <div class="flex items-start justify-between gap-2">
                <div><div class="font-semibold text-[#0A1931]">Homepage content updated</div><div class="text-slate-400">by Admin • Today</div></div>
                <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-600 font-semibold">Content</span>
              </div>
              <div class="flex items-start justify-between gap-2">
                <div><div class="font-semibold text-[#0A1931]">New activity added: Annual Sports Day</div><div class="text-slate-400">by Admin • Active</div></div>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 font-semibold">Activity</span>
              </div>
              <div class="flex items-start justify-between gap-2">
                <div><div class="font-semibold text-[#0A1931]">Gallery images updated</div><div class="text-slate-400">by Admin • <?php echo count($uploadedImages); ?> Photos</div></div>
                <span class="px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-600 font-semibold">Media</span>
              </div>
              <div class="flex items-start justify-between gap-2">
                <div><div class="font-semibold text-[#0A1931]">Admission form settings updated</div><div class="text-slate-400">by Admin • Session 2026–27</div></div>
                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-600 font-semibold">Settings</span>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'home'): ?>
        <!-- School Info & Announcement -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">School Info &amp; Announcement Ticker</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_info" />
            <div>
              <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Top Announcement Ticker Text</label>
              <input type="text" name="announcement" value="<?php echo htmlspecialchars($schoolInfo['announcement']); ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">School Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($schoolInfo['name']); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Phone Number</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($schoolInfo['phone']); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Mobile / WhatsApp</label>
                <input type="text" name="mobile" value="<?php echo htmlspecialchars($schoolInfo['mobile']); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Email Address</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($schoolInfo['email']); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Campus Address</label>
              <input type="text" name="address" value="<?php echo htmlspecialchars($schoolInfo['address']); ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
            <button type="submit" class="bg-gradient-to-r from-[#1D63ED] to-[#0A1931] hover:opacity-95 text-white font-bold px-7 py-2.5 rounded-xl text-sm shadow-md transition">Save Changes</button>
          </form>
        </section>

        <!-- Hero Slides -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Hero Section Text &amp; Banner Slides (Add / Edit / Delete)</h2>
          <form method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6 p-4 bg-slate-50 rounded-xl border">
            <input type="hidden" name="action" value="update_hero_text" />
            <input type="text" name="heroBadge" value="<?php echo htmlspecialchars($siteData['heroBadge'] ?? 'CBSE Affiliated (No. 531202) • Est. 1987'); ?>" placeholder="Hero Badge" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="text" name="heroTitle" value="<?php echo htmlspecialchars($siteData['heroTitle'] ?? 'Saraswati Shiksha Sansthan Sr. Sec. School'); ?>" placeholder="Hero Title" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <div class="flex gap-2">
              <input type="text" name="heroSubtitle" value="<?php echo htmlspecialchars($siteData['heroSubtitle'] ?? 'Modern Smart Classrooms — Nurturing excellence from Playschool to Class XII on a lush 4+ acre campus in Sonipat.'); ?>" placeholder="Hero Subtitle" class="flex-1 px-3 py-2 rounded-xl border border-slate-300 text-sm" />
              <button type="submit" class="bg-emerald-600 text-white font-bold px-4 py-2 rounded-xl text-sm shrink-0">Save Text</button>
            </div>
          </form>
          <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
            <input type="hidden" name="action" value="add_hero" />
            <input type="text" name="caption" required placeholder="Banner Caption *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="file" name="hero_img" accept="image/*" required class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs" />
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-4 py-2 rounded-xl text-sm">Add Hero Slide</button>
          </form>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <?php foreach ($heroSlides as $h): ?>
              <div class="border rounded-xl overflow-hidden bg-slate-50 flex flex-col">
                <img src="../<?php echo htmlspecialchars($h['url']); ?>" class="w-full h-24 object-cover" />
                <form method="POST" enctype="multipart/form-data" class="p-3 space-y-2 text-xs flex-1 flex flex-col justify-between">
                  <input type="hidden" name="action" value="update_hero" />
                  <input type="hidden" name="id" value="<?php echo htmlspecialchars($h['id'] ?? ''); ?>" />
                  <input type="text" name="caption" value="<?php echo htmlspecialchars($h['caption']); ?>" required class="w-full px-2 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold" />
                  <input type="file" name="hero_img" accept="image/*" class="w-full text-[11px]" />
                  <div class="flex justify-between items-center pt-1">
                    <button type="submit" class="bg-[#1D63ED] text-white font-bold px-3 py-1 rounded-lg">Save</button>
                </form>
                    <form method="POST"><input type="hidden" name="action" value="delete_hero" /><input type="hidden" name="id" value="<?php echo htmlspecialchars($h['id'] ?? ''); ?>" /><button class="text-rose-600 font-bold">Delete</button></form>
                  </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Notices -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Notice Board (Add / Delete)</h2>
          <form method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-6">
            <input type="hidden" name="action" value="add_notice" />
            <input type="text" name="title" required placeholder="Notice Title *" class="sm:col-span-2 px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <select name="category" class="px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white"><option>Admission</option><option>Academic</option><option>Event</option><option>Circular</option></select>
            <div class="flex gap-2"><input type="date" name="date" required value="<?php echo date('Y-m-d'); ?>" class="flex-1 px-3 py-2 rounded-xl border border-slate-300 text-sm" /><button class="bg-[#1D63ED] text-white font-bold px-4 py-2 rounded-xl text-sm">Add</button></div>
          </form>
          <div class="divide-y divide-slate-100">
            <?php foreach ($notices as $n): ?>
              <div class="py-2.5 flex justify-between text-sm">
                <span><strong>[<?php echo htmlspecialchars($n['category']); ?>]</strong> <?php echo htmlspecialchars($n['title']); ?></span>
                <form method="POST"><input type="hidden" name="action" value="delete_notice" /><input type="hidden" name="id" value="<?php echo htmlspecialchars($n['id']); ?>" /><button class="text-xs text-rose-600 font-bold">Delete</button></form>
              </div>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Home Page Sections (Welcome, Best School Upto XII, Award) -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Home Page Sections (Welcome, Best School Upto XII, Award)</h2>
          <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="action" value="update_home_sections" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Welcome Title</label><input type="text" name="welcomeTitle" value="<?php echo htmlspecialchars($homeSections['welcomeTitle'] ?? ''); ?>" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Best School Title</label><input type="text" name="bestSchoolTitle" value="<?php echo htmlspecialchars($homeSections['bestSchoolTitle'] ?? ''); ?>" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Welcome Description</label><textarea name="welcomeText" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"><?php echo htmlspecialchars($homeSections['welcomeText'] ?? ''); ?></textarea></div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Welcome Image 1 (Campus)</label><input type="file" name="welcomeImg1" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-slate-50" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Welcome Image 2 (Students)</label><input type="file" name="welcomeImg2" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-slate-50" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Best School Description</label><textarea name="bestSchoolText" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"><?php echo htmlspecialchars($homeSections['bestSchoolText'] ?? ''); ?></textarea></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Best School Card Image</label><input type="file" name="bestSchoolImg" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-slate-50" /></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Award Title</label><input type="text" name="awardTitle" value="<?php echo htmlspecialchars($homeSections['awardTitle'] ?? ''); ?>" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" /></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Award Description</label><textarea name="awardText" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"><?php echo htmlspecialchars($homeSections['awardText'] ?? ''); ?></textarea></div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Award Image 1</label><input type="file" name="awardImg1" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-slate-50" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Award Image 2</label><input type="file" name="awardImg2" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-slate-50" /></div>
            </div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save Home Sections</button>
          </form>
        </section>

        <!-- Advantage Cards (Add / Delete) -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Advantage Cards (Add / Delete)</h2>
          <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
            <input type="hidden" name="action" value="add_adv" />
            <input type="text" name="title" required placeholder="Card Title *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="file" name="adv_img" accept="image/*" required class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs" />
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-4 py-2 rounded-xl text-sm">Add Advantage Card</button>
          </form>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach (($siteData['advantageCards'] ?? $defaultData['advantageCards']) as $adv): ?>
              <div class="border rounded-xl overflow-hidden bg-slate-50 flex flex-col">
                <img src="../<?php echo htmlspecialchars($adv['img']); ?>" class="w-full h-24 object-cover" />
                <form method="POST" enctype="multipart/form-data" class="p-3 space-y-2 text-xs flex-1 flex flex-col justify-between">
                  <input type="hidden" name="action" value="update_adv" />
                  <input type="hidden" name="id" value="<?php echo htmlspecialchars($adv['id'] ?? ''); ?>" />
                  <input type="text" name="title" value="<?php echo htmlspecialchars($adv['title']); ?>" required class="w-full px-2 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold" />
                  <input type="file" name="adv_img" accept="image/*" class="w-full text-[11px]" />
                  <div class="flex items-center justify-between pt-1">
                    <button type="submit" class="bg-[#1D63ED] text-white font-bold px-3 py-1 rounded-lg">Save</button>
                </form>
                    <form method="POST"><input type="hidden" name="action" value="delete_adv" /><input type="hidden" name="id" value="<?php echo htmlspecialchars($adv['id'] ?? ''); ?>" /><button class="text-rose-600 font-bold">Delete</button></form>
                  </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Latest From Our Blogs (Add / Delete) -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Latest From Our Blogs (Add / Delete)</h2>
          <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
            <input type="hidden" name="action" value="add_blog" />
            <input type="text" name="title" required placeholder="Blog Headline *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="file" name="blog_img" accept="image/*" required class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs" />
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-4 py-2 rounded-xl text-sm">Add Blog Post</button>
          </form>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <?php foreach (($siteData['blogs'] ?? $defaultData['blogs']) as $bl): ?>
              <div class="border rounded-xl overflow-hidden bg-slate-50">
                <img src="../<?php echo htmlspecialchars($bl['img']); ?>" class="w-full h-24 object-cover" />
                <div class="p-3 flex justify-between text-xs">
                  <span class="font-semibold truncate"><?php echo htmlspecialchars($bl['title']); ?></span>
                  <form method="POST"><input type="hidden" name="action" value="delete_blog" /><input type="hidden" name="id" value="<?php echo htmlspecialchars($bl['id'] ?? ''); ?>" /><button class="text-rose-600 font-bold">Delete</button></form>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>

      <?php if (in_array($tab, ['about', 'academic', 'beyond', 'result', 'cbse'])):
        $pgData = $siteData['pages'][$tab] ?? ['title' => ucfirst($tab), 'subtitle' => 'Saraswati Shiksha Sansthan Sr. Sec. School', 'content' => ''];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Edit <?php echo ucfirst($tab); ?> Page</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_page" />
            <input type="hidden" name="page_key" value="<?php echo htmlspecialchars($tab); ?>" />
            <input type="text" name="page_title" value="<?php echo htmlspecialchars($pgData['title']); ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm" />
            <input type="text" name="page_subtitle" value="<?php echo htmlspecialchars($pgData['subtitle']); ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm" />
            <textarea name="page_content" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"><?php echo htmlspecialchars($pgData['content']); ?></textarea>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save Page</button>
          </form>
        </section>

        <?php if ($tab === 'academic'):
          $admPage = $siteData['admissionPage'] ?? ['img' => 'assets/images/ims14.jpg', 'policyText' => '', 'rulesText' => ''];
        ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Academic Page – Admission Policies &amp; Image</h2>
          <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="action" value="update_admission_page" />
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Admission Policies Photo</label><input type="file" name="admImg" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border text-xs bg-slate-50" /></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Registration / Policy Text</label><textarea name="policyText" rows="3" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"><?php echo htmlspecialchars($admPage['policyText'] ?? ''); ?></textarea></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Rules for Admission Text</label><textarea name="rulesText" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"><?php echo htmlspecialchars($admPage['rulesText'] ?? ''); ?></textarea></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save Academic Policies</button>
          </form>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>

        <?php if ($tab === 'result'):
          $resPage = $siteData['resultPage'] ?? ['subjects' => 'Yoga: 100, Social Science: 98, Accountancy: 97, Hindi: 97, IT: 96, Chemistry: 95, PHE: 95, Science: 95, English: 94, B.St: 93, Pol. Science: 92, IP: 91'];
        ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Result Page – Posters &amp; Subject Marks</h2>
          <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="action" value="update_result_page" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Class XII Result Poster</label><input type="file" name="result12Img" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border text-xs bg-slate-50" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Class X Result Poster</label><input type="file" name="result10Img" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border text-xs bg-slate-50" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Subject-Wise Highest Marks (comma separated)</label><textarea name="subjects" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"><?php echo htmlspecialchars($resPage['subjects'] ?? ''); ?></textarea></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save Result Page</button>
          </form>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>

        <?php if ($tab === 'beyond'):
          $beyondList = $siteData['beyondCards'] ?? [];
        ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Beyond Academic Cards (Add / Delete)</h2>
          <form method="POST" enctype="multipart/form-data" class="space-y-3 mb-6 p-4 rounded-xl bg-slate-50 border border-slate-200">
            <input type="hidden" name="action" value="add_beyond" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <input type="text" name="title" required placeholder="Activity Title *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white" />
              <input type="text" name="badge" placeholder="Badge (e.g. Fitness & Teamwork)" class="px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white" />
              <input type="file" name="beyond_img" accept="image/*" required class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-white" />
            </div>
            <textarea name="text" rows="2" required placeholder="Description *" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white"></textarea>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-5 py-2 rounded-xl text-sm">Add Beyond Academic Card</button>
          </form>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($beyondList as $by): ?>
              <div class="border border-slate-200 rounded-xl p-4 bg-slate-50 space-y-2">
                <form method="POST" enctype="multipart/form-data" class="space-y-2 text-xs">
                  <input type="hidden" name="action" value="update_beyond" />
                  <input type="hidden" name="id" value="<?php echo htmlspecialchars($by['id'] ?? ''); ?>" />
                  <div class="flex gap-2 items-center">
                    <img src="../<?php echo htmlspecialchars($by['img'] ?? 'assets/images/ims12.jpg'); ?>" class="w-16 h-12 object-cover rounded-lg" />
                    <input type="text" name="title" value="<?php echo htmlspecialchars($by['title'] ?? ''); ?>" required class="flex-1 px-2.5 py-1.5 rounded-lg border font-bold" />
                  </div>
                  <input type="text" name="badge" value="<?php echo htmlspecialchars($by['badge'] ?? 'Beyond Academic'); ?>" placeholder="Badge" class="w-full px-2.5 py-1.5 rounded-lg border" />
                  <textarea name="text" rows="2" class="w-full px-2.5 py-1.5 rounded-lg border"><?php echo htmlspecialchars($by['text'] ?? ($by['description'] ?? '')); ?></textarea>
                  <input type="file" name="beyond_img" accept="image/*" class="text-[11px]" />
                  <div class="flex justify-between pt-1">
                    <button type="submit" class="bg-[#1D63ED] text-white font-bold px-3 py-1.5 rounded-lg">Save Changes</button>
                </form>
                    <form method="POST"><input type="hidden" name="action" value="delete_beyond" /><input type="hidden" name="id" value="<?php echo htmlspecialchars($by['id'] ?? ''); ?>" /><button class="text-rose-600 font-bold">Delete</button></form>
                  </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>

        <?php if ($tab === 'about'):
          $facCards = $siteData['facultyCards'] ?? [
            ['id' => 'fc1', 'name' => 'Senior Secondary Wing', 'role' => 'Science, Commerce & Humanities Faculty', 'img' => 'assets/images/ims14.jpg'],
            ['id' => 'fc2', 'name' => 'Middle & Primary Wing', 'role' => 'Dedicated Subject & Activity Mentors', 'img' => 'assets/images/ims15.jpg'],
            ['id' => 'fc3', 'name' => 'Pre-Primary Wing', 'role' => 'Early Childhood Educators', 'img' => 'assets/images/ims13.jpg'],
          ];
        ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">About Us Images (Hero, Team, Chairman, Principal, Head Mistress)</h2>
          <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <input type="hidden" name="action" value="update_about_images" />
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Hero Banner Image</label><input type="file" name="aboutHeroImg" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border text-xs bg-slate-50" /></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">The School Team Image</label><input type="file" name="aboutTeamImg" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border text-xs bg-slate-50" /></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Chairman Photo</label><input type="file" name="chairmanImg" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border text-xs bg-slate-50" /></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Photo</label><input type="file" name="principalImg" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border text-xs bg-slate-50" /></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Head Mistress Photo</label><input type="file" name="hmImg" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border text-xs bg-slate-50" /></div>
            <div class="flex items-end"><button type="submit" class="w-full bg-[#1D63ED] text-white font-bold py-2 rounded-xl text-sm">Save About Images</button></div>
          </form>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Faculty &amp; Staff Directory Cards (Add / Delete)</h2>
          <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-6">
            <input type="hidden" name="action" value="add_faculty_card" />
            <input type="text" name="name" required placeholder="Wing / Faculty Name *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="text" name="role" required placeholder="Role / Description *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="file" name="fac_img" accept="image/*" required class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-slate-50" />
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-4 py-2 rounded-xl text-sm">Add Card</button>
          </form>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <?php foreach ($facCards as $fc): ?>
              <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                <img src="../<?php echo htmlspecialchars($fc['img']); ?>" alt="" class="w-full h-24 object-cover" />
                <div class="p-3 flex items-center justify-between gap-2 text-xs">
                  <span class="font-semibold text-slate-700 truncate"><?php echo htmlspecialchars($fc['name']); ?></span>
                  <form method="POST">
                    <input type="hidden" name="action" value="delete_faculty_card" />
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($fc['id'] ?? ''); ?>" />
                    <button type="submit" class="text-rose-600 font-bold hover:underline">Delete</button>
                  </form>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'scholarship'): ?>
        <?php
          $schRegFile = __DIR__ . '/../data/scholarship_registrations.json';
          $schRegs = file_exists($schRegFile) ? (json_decode(file_get_contents($schRegFile), true) ?: []) : [];
          $schPage = $siteData['schPage'] ?? [];
          $schStories = $siteData['scholarStories'] ?? [];
          $schBanners = $siteData['schBanners'] ?? [];
        ?>
        <!-- Scholarship Hero Banner Slider (Add / Edit / Delete) -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5 mb-6">
          <h2 class="text-xl font-bold text-[#0A1931]">Scholarship Hero Banner Slider (Add / Edit / Delete)</h2>
          <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
            <input type="hidden" name="action" value="add_sch_banner" />
            <input type="text" name="title" required placeholder="Banner Title / Alt Text *" class="px-3 py-2 rounded-xl border border-slate-300" />
            <input type="file" name="banner_img" accept="image/*" required class="px-2 py-1.5 rounded-xl border border-slate-300 text-xs" />
            <button type="submit" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-xl">Add Banner Slide</button>
          </form>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <?php foreach ($schBanners as $sb): ?>
              <div class="border rounded-xl overflow-hidden bg-slate-50 flex flex-col">
                <img src="../<?php echo htmlspecialchars($sb['img'] ?? 'assets/images/hero-campus.jpg'); ?>" class="w-full h-24 object-cover" />
                <form method="POST" enctype="multipart/form-data" class="p-3 space-y-2 text-xs">
                  <input type="hidden" name="action" value="update_sch_banner" />
                  <input type="hidden" name="id" value="<?php echo htmlspecialchars($sb['id'] ?? ''); ?>" />
                  <input type="text" name="title" value="<?php echo htmlspecialchars($sb['title'] ?? ''); ?>" class="w-full px-2 py-1.5 rounded-lg border font-semibold" />
                  <input type="file" name="banner_img" accept="image/*" class="w-full text-[11px]" />
                  <div class="flex justify-between items-center pt-1">
                    <button type="submit" class="bg-blue-600 text-white font-bold px-3 py-1 rounded-lg">Save</button>
                </form>
                    <form method="POST"><input type="hidden" name="action" value="delete_sch_banner" /><input type="hidden" name="id" value="<?php echo htmlspecialchars($sb['id'] ?? ''); ?>" /><button class="text-rose-600 font-bold">Delete</button></form>
                  </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
        <!-- Scholarship Page Sections Editor -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5 mb-6">
          <h2 class="text-xl font-bold text-[#0A1931]">Scholarship Page Header, Ticker &amp; Tour Section</h2>
          <form method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <input type="hidden" name="action" value="update_sch_page" />
            <input type="text" name="ticker" value="<?php echo htmlspecialchars($schPage['ticker'] ?? 'District Level Open Scholarship 2026-27 is Live! • Drawing Competition Registrations Open • Up to 100% Tuition Fee Waiver'); ?>" placeholder="Latest News Ticker Text" class="sm:col-span-2 px-3 py-2 rounded-xl border border-slate-300" />
            <input type="text" name="hero_badge" value="<?php echo htmlspecialchars($schPage['hero_badge'] ?? 'Academic Session 2026–27 • Sonepat'); ?>" placeholder="Hero Badge" class="px-3 py-2 rounded-xl border border-slate-300" />
            <input type="text" name="hero_title" value="<?php echo htmlspecialchars($schPage['hero_title'] ?? 'Scholarship List 2026: District Level Open Scholarships'); ?>" placeholder="Hero Title" class="px-3 py-2 rounded-xl border border-slate-300" />
            <input type="text" name="hero_subtitle" value="<?php echo htmlspecialchars($schPage['hero_subtitle'] ?? 'Browse all scholarships, Subject Enrichment Tests & Drawing Competitions at Saraswati Shiksha Sansthan Sr. Sec. School, Sonepat.'); ?>" placeholder="Hero Subtitle" class="sm:col-span-2 px-3 py-2 rounded-xl border border-slate-300" />
            <input type="text" name="tour_title" value="<?php echo htmlspecialchars($schPage['tour_title'] ?? 'See How Saraswati Scholarship Works'); ?>" placeholder="Tour Section Title" class="px-3 py-2 rounded-xl border border-slate-300" />
            <input type="text" name="tour_subtitle" value="<?php echo htmlspecialchars($schPage['tour_subtitle'] ?? 'New here? This short tour shows you how to discover, check eligibility, and apply online step by step.'); ?>" placeholder="Tour Section Subtitle" class="px-3 py-2 rounded-xl border border-slate-300" />
            <button type="submit" class="sm:col-span-2 bg-emerald-600 text-white font-bold px-5 py-2.5 rounded-xl w-fit">Save Scholarship Page Sections</button>
          </form>
        </section>

        <!-- Scholar Stories (Add / Delete) -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5 mb-6">
          <h2 class="text-xl font-bold text-[#0A1931]">Scholar Stories (Add / Delete)</h2>
          <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-sm">
            <input type="hidden" name="action" value="add_sch_story" />
            <input type="text" name="name" required placeholder="Student Name *" class="px-3 py-2 rounded-xl border border-slate-300" />
            <input type="text" name="subtitle" required placeholder="Class / Stream (e.g. Class XII Medical) *" class="px-3 py-2 rounded-xl border border-slate-300" />
            <input type="text" name="quote" required placeholder="Short Story / Quote *" class="px-3 py-2 rounded-xl border border-slate-300" />
            <input type="file" name="story_img" accept="image/*" class="px-2 py-1.5 rounded-xl border border-slate-300 text-xs" />
            <button type="submit" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-xl sm:col-span-4 w-fit">Add Scholar Story</button>
          </form>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <?php foreach ($schStories as $st): ?>
              <div class="border rounded-xl p-3 bg-slate-50 flex items-center gap-3 text-xs">
                <img src="../<?php echo htmlspecialchars($st['img'] ?? 'assets/images/ims12.jpg'); ?>" class="w-12 h-12 rounded-lg object-cover" />
                <div class="flex-1 min-w-0">
                  <p class="font-bold truncate"><?php echo htmlspecialchars($st['name'] ?? ''); ?></p>
                  <p class="text-slate-500 truncate"><?php echo htmlspecialchars($st['subtitle'] ?? ''); ?></p>
                </div>
                <form method="POST"><input type="hidden" name="action" value="delete_sch_story" /><input type="hidden" name="id" value="<?php echo htmlspecialchars($st['id'] ?? ''); ?>" /><button class="text-rose-600 font-bold">Delete</button></form>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
          <h2 class="text-xl font-bold text-[#0A1931]">Scholarships (Add / Edit / Delete)</h2>
          <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 bg-slate-50 rounded-xl border">
            <input type="hidden" name="action" value="add_scholarship" />
            <input type="text" name="title" required placeholder="Scholarship Title *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="text" name="award" required placeholder="Award (e.g. Up to 100% Waiver) *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="text" name="eligibility" required placeholder="Eligibility (e.g. Class 10 & 12) *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="text" name="deadline" required placeholder="Deadline (e.g. 31 Dec 2026) *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="text" name="class" value="Class 10" placeholder="Class (e.g. Class 10)" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <select name="gender" class="px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white"><option value="All">All</option><option value="Female">Female</option><option value="Male">Male</option></select>
            <input type="text" name="state" value="Haryana" placeholder="State" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white"><option value="Live">Live</option><option value="Always">Always</option></select>
            <input type="number" name="fee" value="200" placeholder="Fee (INR)" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="file" name="sch_img" accept="image/*" class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs sm:col-span-2" />
            <details class="sm:col-span-3 bg-white border border-slate-200 rounded-xl p-3 text-xs">
              <summary class="font-bold text-blue-700 cursor-pointer">+ Add Full Details (About, Quick Facts, Highlights, Benefits, Eligibility, Documents, Steps, Selection, Contact)</summary>
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 mt-3">
                <textarea name="about_program" rows="2" placeholder="About the Program" class="sm:col-span-3 px-3 py-2 rounded-lg border"></textarea>
                <input type="text" name="supported_by" placeholder="Supported By (e.g. Saraswati Trust)" class="px-3 py-2 rounded-lg border" />
                <input type="text" name="duration" placeholder="Duration (e.g. 1 Year, Renewable)" class="px-3 py-2 rounded-lg border" />
                <input type="text" name="min_marks" placeholder="Minimum Marks (e.g. 60%+)" class="px-3 py-2 rounded-lg border" />
                <input type="text" name="income_limit" placeholder="Family Income Limit" class="px-3 py-2 rounded-lg border" />
                <input type="text" name="categories" placeholder="Categories (SC, ST, OBC, General)" class="px-3 py-2 rounded-lg border" />
                <input type="text" name="mode" placeholder="Mode (e.g. Online)" class="px-3 py-2 rounded-lg border" />
                <textarea name="highlights" rows="2" placeholder="Key Highlights (1 per line)" class="px-3 py-2 rounded-lg border"></textarea>
                <textarea name="objectives" rows="2" placeholder="Program Objectives (1 per line)" class="px-3 py-2 rounded-lg border"></textarea>
                <textarea name="benefits" rows="2" placeholder="Benefits (1 per line)" class="px-3 py-2 rounded-lg border"></textarea>
                <textarea name="eligibility_details" rows="2" placeholder="Eligibility Details (1 per line)" class="px-3 py-2 rounded-lg border"></textarea>
                <textarea name="documents" rows="2" placeholder="Documents Required (1 per line)" class="px-3 py-2 rounded-lg border"></textarea>
                <textarea name="steps_to_apply" rows="2" placeholder="Steps to Apply (1 per line)" class="px-3 py-2 rounded-lg border"></textarea>
                <textarea name="selection_process" rows="2" placeholder="Selection Process (1 per line)" class="px-3 py-2 rounded-lg border"></textarea>
                <input type="email" name="contact_email" placeholder="Contact Email" class="px-3 py-2 rounded-lg border" />
                <input type="text" name="contact_phone" placeholder="Contact Phone" class="px-3 py-2 rounded-lg border" />
              </div>
            </details>
            <button type="submit" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-xl text-sm">Add Scholarship</button>
          </form>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php foreach (($siteData['scholarships'] ?? []) as $sc): ?>
              <div class="border rounded-xl p-4 bg-slate-50 space-y-2">
                <form method="POST" enctype="multipart/form-data" class="space-y-2 text-xs">
                  <input type="hidden" name="action" value="update_scholarship" />
                  <input type="hidden" name="id" value="<?php echo htmlspecialchars($sc['id'] ?? ''); ?>" />
                  <div class="flex gap-2 items-center">
                    <img src="../<?php echo htmlspecialchars($sc['img'] ?? 'assets/images/ims12.jpg'); ?>" class="w-16 h-12 object-cover rounded-lg" />
                    <input type="text" name="title" value="<?php echo htmlspecialchars($sc['title'] ?? ''); ?>" required class="flex-1 px-2.5 py-1.5 rounded-lg border font-bold" />
                  </div>
                  <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="award" value="<?php echo htmlspecialchars($sc['award'] ?? ''); ?>" placeholder="Award" class="px-2.5 py-1.5 rounded-lg border" />
                    <input type="text" name="eligibility" value="<?php echo htmlspecialchars($sc['eligibility'] ?? ''); ?>" placeholder="Eligibility" class="px-2.5 py-1.5 rounded-lg border" />
                    <input type="text" name="deadline" value="<?php echo htmlspecialchars($sc['deadline'] ?? ''); ?>" placeholder="Deadline" class="px-2.5 py-1.5 rounded-lg border" />
                    <input type="number" name="fee" value="<?php echo intval($sc['fee'] ?? 200); ?>" placeholder="Fee" class="px-2.5 py-1.5 rounded-lg border" />
                    <input type="text" name="class" value="<?php echo htmlspecialchars($sc['class'] ?? ''); ?>" placeholder="Class" class="px-2.5 py-1.5 rounded-lg border" />
                    <input type="text" name="status" value="<?php echo htmlspecialchars($sc['status'] ?? 'Live'); ?>" placeholder="Status" class="px-2.5 py-1.5 rounded-lg border" />
                  </div>
                  <input type="file" name="sch_img" accept="image/*" class="text-[11px]" />
                  <details class="bg-white border border-slate-200 rounded-lg p-2.5">
                    <summary class="font-bold text-blue-700 cursor-pointer">Edit Full Details (About, Facts, Benefits, Eligibility, Steps...)</summary>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2">
                      <textarea name="about_program" rows="2" placeholder="About the Program" class="sm:col-span-2 px-2.5 py-1.5 rounded-lg border"><?php echo htmlspecialchars($sc['about_program'] ?? ''); ?></textarea>
                      <input type="text" name="supported_by" value="<?php echo htmlspecialchars($sc['supported_by'] ?? ''); ?>" placeholder="Supported By" class="px-2.5 py-1.5 rounded-lg border" />
                      <input type="text" name="duration" value="<?php echo htmlspecialchars($sc['duration'] ?? ''); ?>" placeholder="Duration" class="px-2.5 py-1.5 rounded-lg border" />
                      <input type="text" name="min_marks" value="<?php echo htmlspecialchars($sc['min_marks'] ?? ''); ?>" placeholder="Min Marks" class="px-2.5 py-1.5 rounded-lg border" />
                      <input type="text" name="income_limit" value="<?php echo htmlspecialchars($sc['income_limit'] ?? ''); ?>" placeholder="Income Limit" class="px-2.5 py-1.5 rounded-lg border" />
                      <input type="text" name="categories" value="<?php echo htmlspecialchars($sc['categories'] ?? ''); ?>" placeholder="Categories" class="px-2.5 py-1.5 rounded-lg border" />
                      <input type="text" name="mode" value="<?php echo htmlspecialchars($sc['mode'] ?? ''); ?>" placeholder="Mode" class="px-2.5 py-1.5 rounded-lg border" />
                      <textarea name="highlights" rows="2" placeholder="Key Highlights (1 per line)" class="px-2.5 py-1.5 rounded-lg border"><?php echo htmlspecialchars($sc['highlights'] ?? ''); ?></textarea>
                      <textarea name="objectives" rows="2" placeholder="Program Objectives (1 per line)" class="px-2.5 py-1.5 rounded-lg border"><?php echo htmlspecialchars($sc['objectives'] ?? ''); ?></textarea>
                      <textarea name="benefits" rows="2" placeholder="Benefits (1 per line)" class="px-2.5 py-1.5 rounded-lg border"><?php echo htmlspecialchars($sc['benefits'] ?? ''); ?></textarea>
                      <textarea name="eligibility_details" rows="2" placeholder="Eligibility Details (1 per line)" class="px-2.5 py-1.5 rounded-lg border"><?php echo htmlspecialchars($sc['eligibility_details'] ?? ''); ?></textarea>
                      <textarea name="documents" rows="2" placeholder="Documents Required (1 per line)" class="px-2.5 py-1.5 rounded-lg border"><?php echo htmlspecialchars($sc['documents'] ?? ''); ?></textarea>
                      <textarea name="steps_to_apply" rows="2" placeholder="Steps to Apply (1 per line)" class="px-2.5 py-1.5 rounded-lg border"><?php echo htmlspecialchars($sc['steps_to_apply'] ?? ''); ?></textarea>
                      <textarea name="selection_process" rows="2" placeholder="Selection Process (1 per line)" class="px-2.5 py-1.5 rounded-lg border"><?php echo htmlspecialchars($sc['selection_process'] ?? ''); ?></textarea>
                      <input type="email" name="contact_email" value="<?php echo htmlspecialchars($sc['contact_email'] ?? ''); ?>" placeholder="Contact Email" class="px-2.5 py-1.5 rounded-lg border" />
                      <input type="text" name="contact_phone" value="<?php echo htmlspecialchars($sc['contact_phone'] ?? ''); ?>" placeholder="Contact Phone" class="px-2.5 py-1.5 rounded-lg border" />
                    </div>
                  </details>
                  <div class="flex justify-between pt-1">
                    <button type="submit" class="bg-blue-600 text-white font-bold px-3 py-1.5 rounded-lg">Save Changes</button>
                </form>
                    <form method="POST"><input type="hidden" name="action" value="delete_scholarship" /><input type="hidden" name="id" value="<?php echo htmlspecialchars($sc['id'] ?? ''); ?>" /><button class="text-rose-600 font-bold">Delete</button></form>
                  </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 mt-6">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Scholarship Registrations (<?php echo count($schRegs); ?>)</h2>
          <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
              <thead><tr class="bg-slate-100 text-slate-700"><th class="p-2.5">Reg ID</th><th class="p-2.5">Student</th><th class="p-2.5">Father</th><th class="p-2.5">Phone</th><th class="p-2.5">Competition</th><th class="p-2.5">Stream</th><th class="p-2.5">Fee</th><th class="p-2.5">Payment ID</th><th class="p-2.5">Date</th></tr></thead>
              <tbody class="divide-y">
                <?php foreach (array_reverse($schRegs) as $r): ?>
                  <tr>
                    <td class="p-2.5 font-bold text-blue-700"><?php echo htmlspecialchars($r['registration_id'] ?? ''); ?></td>
                    <td class="p-2.5"><?php echo htmlspecialchars($r['student_name'] ?? ''); ?></td>
                    <td class="p-2.5"><?php echo htmlspecialchars($r['father_name'] ?? ''); ?></td>
                    <td class="p-2.5"><?php echo htmlspecialchars($r['phone'] ?? ''); ?></td>
                    <td class="p-2.5"><?php echo htmlspecialchars($r['competition'] ?? ''); ?></td>
                    <td class="p-2.5"><?php echo htmlspecialchars($r['stream'] ?? ''); ?></td>
                    <td class="p-2.5 font-semibold">₹<?php echo intval($r['amount_paid'] ?? 0); ?></td>
                    <td class="p-2.5 text-emerald-700"><?php echo htmlspecialchars($r['razorpay_payment_id'] ?? ''); ?></td>
                    <td class="p-2.5 text-slate-500"><?php echo htmlspecialchars($r['created_at'] ?? ''); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'facilities'): ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Facilities Cards (Add / Edit / Delete)</h2>
          <form method="POST" enctype="multipart/form-data" class="space-y-3 mb-8 p-4 rounded-xl bg-slate-50 border border-slate-200">
            <input type="hidden" name="action" value="add_facility" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <input type="text" name="title" required placeholder="Facility Title *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white" />
              <input type="file" name="fac_img" accept="image/*" class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-white" />
            </div>
            <textarea name="description" rows="2" required placeholder="Description *" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white"></textarea>
            <button class="bg-[#1D63ED] text-white font-bold px-5 py-2 rounded-xl text-sm">Add Facility</button>
          </form>

          <div class="space-y-4">
            <?php foreach ($facilities as $f): ?>
              <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                <form method="POST" enctype="multipart/form-data" class="space-y-3">
                  <input type="hidden" name="action" value="update_facility" />
                  <input type="hidden" name="id" value="<?php echo htmlspecialchars($f['id'] ?? ''); ?>" />
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="title" value="<?php echo htmlspecialchars($f['title']); ?>" class="px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white font-semibold" />
                    <input type="file" name="fac_img" accept="image/*" class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-white" />
                  </div>
                  <textarea name="description" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white"><?php echo htmlspecialchars($f['description']); ?></textarea>
                  <div class="flex items-center justify-between">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-1.5 rounded-lg text-xs">Update</button>
                </form>
                <form method="POST">
                  <input type="hidden" name="action" value="delete_facility" />
                  <input type="hidden" name="id" value="<?php echo htmlspecialchars($f['id'] ?? ''); ?>" />
                  <button class="text-xs text-rose-600 font-bold hover:underline">Delete</button>
                </form>
                  </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'gallery'): ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Video Gallery (Upload Video / Add URL)</h2>
          <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
            <input type="hidden" name="action" value="add_video" />
            <input type="text" name="title" required placeholder="Video Title *" class="px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            <input type="file" name="video_file" accept="video/*" class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-slate-50" />
            <button class="bg-[#1D63ED] text-white font-bold px-5 py-2 rounded-xl text-sm">Upload Video</button>
          </form>
          <div class="divide-y divide-slate-100">
            <?php foreach (($siteData['videos'] ?? []) as $v): ?>
              <div class="py-2.5 flex justify-between items-center text-sm">
                <span class="font-semibold text-slate-800"><?php echo htmlspecialchars($v['title']); ?></span>
                <form method="POST"><input type="hidden" name="action" value="delete_video" /><input type="hidden" name="id" value="<?php echo htmlspecialchars($v['id'] ?? ''); ?>" /><button class="text-xs text-rose-600 font-bold">Delete</button></form>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Media Library (Upload Photos)</h2>
          <form method="POST" enctype="multipart/form-data" class="flex gap-3 mb-6">
            <input type="hidden" name="action" value="upload_photo" />
            <input type="file" name="photo" accept="image/*" required class="flex-1 text-sm border rounded-xl p-2" />
            <button class="bg-[#1D63ED] text-white font-bold px-5 py-2 rounded-xl text-sm">Upload</button>
          </form>
          <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
            <?php foreach ($uploadedImages as $img): ?>
              <div class="border rounded-xl p-1 bg-slate-50 text-center">
                <img src="../assets/images/<?php echo rawurlencode($img); ?>" class="w-full h-16 object-cover rounded-lg" />
                <div class="text-[10px] truncate mt-1"><?php echo htmlspecialchars($img); ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'contacts'): ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Contact &amp; Tour Enquiries (<?php echo count($contacts); ?>)</h2>
          <div class="space-y-3">
            <?php if (empty($contacts)): ?><p class="text-sm text-slate-500">No enquiries yet.</p><?php endif; ?>
            <?php foreach ($contacts as $c): ?>
              <div class="p-4 rounded-xl bg-slate-50 border text-xs flex justify-between items-start gap-4">
                <div><div class="font-bold text-[#0A1931]"><?php echo htmlspecialchars($c['name'] ?? ''); ?> (<?php echo htmlspecialchars($c['phone'] ?? ''); ?>)</div><div class="text-blue-600 font-semibold"><?php echo htmlspecialchars($c['subject'] ?? ''); ?></div><p class="text-slate-600 mt-1"><?php echo htmlspecialchars($c['message'] ?? ''); ?></p></div>
                <form method="POST"><input type="hidden" name="action" value="delete_contact" /><input type="hidden" name="id" value="<?php echo htmlspecialchars($c['id'] ?? ''); ?>" /><button class="text-rose-600 font-bold">Delete</button></form>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'admissions'):
        $admPage = $siteData['admissionPage'] ?? ['img' => 'assets/images/ims14.jpg', 'policyText' => '', 'rulesText' => ''];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Admission Policies &amp; Image</h2>
          <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="action" value="update_admission_page" />
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Admission Policies Photo</label><input type="file" name="admImg" accept="image/*" class="w-full px-3 py-1.5 rounded-xl border text-xs bg-slate-50" /></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Registration / Policy Text</label><textarea name="policyText" rows="3" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="For registration every applicant..."><?php echo htmlspecialchars($admPage['policyText'] ?? ''); ?></textarea></div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Rules for Admission Text</label><textarea name="rulesText" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="Registration for the admission to Pre Nursery..."><?php echo htmlspecialchars($admPage['rulesText'] ?? ''); ?></textarea></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save Admission Page</button>
          </form>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">Online Admissions (<?php echo count($admissions); ?>)</h2>
          <div class="space-y-3">
            <?php if (empty($admissions)): ?><p class="text-sm text-slate-500">No admission applications yet.</p><?php endif; ?>
            <?php foreach ($admissions as $a): ?>
              <div class="p-4 rounded-xl bg-slate-50 border text-xs flex justify-between items-start gap-4">
                <div><div class="font-bold text-[#0A1931]"><?php echo htmlspecialchars($a['studentName'] ?? ''); ?> — <?php echo htmlspecialchars($a['gradeApplyingFor'] ?? ''); ?></div><div class="text-slate-600 mt-1">Parent: <?php echo htmlspecialchars($a['parentName'] ?? ''); ?> | Phone: <?php echo htmlspecialchars($a['phone'] ?? ''); ?></div></div>
                <form method="POST"><input type="hidden" name="action" value="delete_admission" /><input type="hidden" name="id" value="<?php echo htmlspecialchars($a['id'] ?? ''); ?>" /><button class="text-rose-600 font-bold">Delete</button></form>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php if ($tab === 'cbse'):
        $cbseData = $siteData['cbse'] ?? [
          'principal' => 'Dr. Ankur Rohilla',
          'qualification' => 'M.Ph. M.Sc. Ph.D.',
          'contact' => '8168191962',
          'totalTeachers' => '62',
          'pgt' => '16',
          'tgt' => '17',
          'prt' => '17',
          'videoLink' => 'https://youtu.be/-VfSP0fd-Yc?si=o2lhkRXW66msCe2D',
        ];
      ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
          <h2 class="text-xl font-bold text-[#0A1931] mb-4">CBSE Mandatory Information</h2>
          <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_cbse" />
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Principal Name</label><input type="text" name="principal" value="<?php echo htmlspecialchars($cbseData['principal']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Qualification</label><input type="text" name="qualification" value="<?php echo htmlspecialchars($cbseData['qualification']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Contact</label><input type="text" name="contact" value="<?php echo htmlspecialchars($cbseData['contact']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div><label class="block text-xs font-bold text-slate-600 mb-1">Total Teachers</label><input type="text" name="totalTeachers" value="<?php echo htmlspecialchars($cbseData['totalTeachers']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PGT</label><input type="text" name="pgt" value="<?php echo htmlspecialchars($cbseData['pgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">TGT</label><input type="text" name="tgt" value="<?php echo htmlspecialchars($cbseData['tgt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
              <div><label class="block text-xs font-bold text-slate-600 mb-1">PRT</label><input type="text" name="prt" value="<?php echo htmlspecialchars($cbseData['prt']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-600 mb-1">Inspection Video Link</label><input type="url" name="videoLink" value="<?php echo htmlspecialchars($cbseData['videoLink']); ?>" class="w-full px-3 py-2 rounded-xl border text-sm" /></div>
            <button type="submit" class="bg-[#1D63ED] text-white font-bold px-6 py-2.5 rounded-xl text-sm">Save CBSE Info</button>
          </form>
        </section>
      <?php endif; ?>
    </main>
  </div>

  <script>
    function toggleAdminSidebar() {
      const sb = document.getElementById('adminSidebar');
      if (window.innerWidth < 768) sb.classList.toggle('-translate-x-full');
      else sb.classList.toggle('md:hidden');
    }

    // Add Hide/Show toggle button to every section card (collapsed by default)
    document.querySelectorAll('main section.bg-white').forEach((sec) => {
      const h2 = sec.querySelector('h2');
      if (!h2) return;
      h2.classList.add('flex', 'items-center', 'justify-between', 'gap-2', 'mb-0');
      const children = Array.from(sec.children).filter((el) => el !== h2);
      children.forEach((el) => el.classList.add('hidden'));

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.textContent = 'Show';
      btn.className = 'text-xs font-semibold px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-[#1D63ED] hover:text-white text-slate-700 transition';
      btn.onclick = () => {
        const isHidden = btn.textContent === 'Show';
        children.forEach((el) => el.classList.toggle('hidden', !isHidden));
        h2.classList.toggle('mb-4', isHidden);
        h2.classList.toggle('mb-0', !isHidden);
        btn.textContent = isHidden ? 'Hide' : 'Show';
      };
      h2.appendChild(btn);
    });
  </script>
</body>
</html>
