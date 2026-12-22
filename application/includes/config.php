<?php
/**
 * Hassan Academic Portal - Site Configuration & Campus Catalog
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Kolkata');

define('SITE_NAME', 'Hassan Academic Portal');
define('SITE_TAGLINE', 'Unified College Admissions & Student Registration');
define('DATA_DIR', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data');
define('SQLITE_PATH', DATA_DIR . DIRECTORY_SEPARATOR . 'college_portal.sqlite');
define('JSON_REG_PATH', DATA_DIR . DIRECTORY_SEPARATOR . 'registrations.json');
define('JSON_INQ_PATH', DATA_DIR . DIRECTORY_SEPARATOR . 'inquiries.json');

/**
 * Generate or fetch CSRF token for form & action protection.
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool {
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Safe HTML output escaping helper.
 */
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Linked colleges dataset matching the uploaded Hassan campus images.
 */
function get_campuses(): array {
    return [
        'gec' => [
            'id' => 'gec',
            'name' => 'Government Engineering College, Hassan',
            'short_name' => 'GEC Hassan',
            'category' => 'Engineering',
            'image' => 'assets/images/gec-hassan.jpg',
            'badge' => 'AICTE Approved',
            'established' => '2007',
            'intake' => '420 Seats',
            'location' => 'Dairy Circle, Hassan, Karnataka 573201',
            'phone' => '+91 8172 240444',
            'email' => 'admissions@gechassan.edu.in',
            'tagline' => 'Shaping resilient engineers through rigorous fundamentals, modern laboratories, and industry-ready innovation.',
            'description' => 'Government Engineering College, Hassan (GEC Hassan) is a premier state engineering institution dedicated to accessible, high-quality technical education. With spacious lecture halls, modern computer and electronics labs, active placement training, and a vibrant student innovation culture, the campus prepares graduates for global engineering careers.',
            'facilities' => [
                'Central Digital Library & IEEE E-Resources',
                'High-Speed Computing & AI Research Labs',
                'CAD/CAM & Structural Mechanics Workshops',
                'Placement Cell & Industry Incubation Hub',
                'Boys & Girls Hostel Accommodation',
                'Sports Ground & Auditorium Complex'
            ],
            'courses' => [
                ['code' => 'BE-CSE', 'name' => 'B.E. Computer Science & Engineering', 'duration' => '4 Years', 'level' => 'Undergraduate', 'seats' => 120, 'eligibility' => '10+2 (PCM) with min 45%'],
                ['code' => 'BE-ECE', 'name' => 'B.E. Electronics & Communication', 'duration' => '4 Years', 'level' => 'Undergraduate', 'seats' => 90, 'eligibility' => '10+2 (PCM) with min 45%'],
                ['code' => 'BE-ME',  'name' => 'B.E. Mechanical Engineering', 'duration' => '4 Years', 'level' => 'Undergraduate', 'seats' => 90, 'eligibility' => '10+2 (PCM) with min 45%'],
                ['code' => 'BE-CE',  'name' => 'B.E. Civil Engineering', 'duration' => '4 Years', 'level' => 'Undergraduate', 'seats' => 60, 'eligibility' => '10+2 (PCM) with min 45%'],
                ['code' => 'BE-AIML','name' => 'B.E. Artificial Intelligence & ML', 'duration' => '4 Years', 'level' => 'Undergraduate', 'seats' => 60, 'eligibility' => '10+2 (PCM) with min 45%'],
            ],
            'accent' => '#3b82f6'
        ],
        'hims' => [
            'id' => 'hims',
            'name' => 'Hassan Institute of Medical Sciences, Hassan',
            'short_name' => 'HIMS Hassan',
            'category' => 'Medical',
            'image' => 'assets/images/hims-hassan.jpg',
            'badge' => 'NMC Recognized',
            'established' => '2006',
            'intake' => '250 Seats',
            'location' => 'Sri Chamarajendra Hospital Road, Hassan 573201',
            'phone' => '+91 8172 231699',
            'email' => 'registrar@himshassan.edu.in',
            'tagline' => 'Compassionate clinical excellence paired with advanced medical teaching, diagnostics, and community healthcare.',
            'description' => 'Hassan Institute of Medical Sciences (HIMS) is an autonomous government medical college affiliated with Rajiv Gandhi University of Health Sciences. Backed by a multi-specialty teaching hospital, modern dissection halls, simulation labs, and dedicated research departments, HIMS trains future physicians, nurses, and allied health specialists.',
            'facilities' => [
                'Multi-Specialty Teaching Hospital & Trauma Care',
                'Anatomy, Pathology & Microbiology Labs',
                'Central Medical Library & Clinical Journals',
                'Digital Lecture Theatres & Skills Simulation Lab',
                'Residential Hostels & Campus Cafeteria',
                '24x7 Diagnostic & Blood Bank Center'
            ],
            'courses' => [
                ['code' => 'MBBS',     'name' => 'MBBS (Bachelor of Medicine & Surgery)', 'duration' => '5.5 Years', 'level' => 'Undergraduate', 'seats' => 150, 'eligibility' => '10+2 (PCB) + NEET Qualified'],
                ['code' => 'BSC-NURS', 'name' => 'B.Sc. Nursing', 'duration' => '4 Years', 'level' => 'Undergraduate', 'seats' => 40, 'eligibility' => '10+2 (PCB) with min 45%'],
                ['code' => 'BSC-MLT',  'name' => 'B.Sc. Medical Laboratory Technology', 'duration' => '3.5 Years', 'level' => 'Undergraduate', 'seats' => 30, 'eligibility' => '10+2 (PCB) with min 45%'],
                ['code' => 'BPT',      'name' => 'Bachelor of Physiotherapy (BPT)', 'duration' => '4.5 Years', 'level' => 'Undergraduate', 'seats' => 30, 'eligibility' => '10+2 (PCB) with min 45%'],
            ],
            'accent' => '#06b6d4'
        ],
        'gdc' => [
            'id' => 'gdc',
            'name' => 'Government Science & Degree College, Hassan',
            'short_name' => 'GDC Hassan',
            'category' => 'Degree & Science',
            'image' => 'assets/images/gdc-hassan.jpg',
            'badge' => 'NAAC Accredited',
            'established' => '1965',
            'intake' => '560 Seats',
            'location' => 'Salagame Road, Hassan, Karnataka 573201',
            'phone' => '+91 8172 268215',
            'email' => 'principal@gdchassan.edu.in',
            'tagline' => 'A historic academic campus cultivating foundational science, commerce, computer applications, and liberal arts.',
            'description' => 'With decades of educational service in the Malnad region, Government Science & Degree College, Hassan delivers accessible undergraduate and postgraduate programs across Science, Commerce, Management, and Computer Applications. Its green courtyard, experienced faculty, and scholarship programs empower students from across Karnataka.',
            'facilities' => [
                'Physics, Chemistry & Life Science Laboratories',
                'Computer Applications & Data Lab',
                'Seminar Hall & E-Learning Resource Center',
                'Career Guidance & Competitive Exam Cell',
                'NSS, NCC & Cultural Activity Wings',
                'Spacious Courtyard & Student Common Room'
            ],
            'courses' => [
                ['code' => 'BCA',     'name' => 'BCA (Computer Applications)', 'duration' => '3 Years', 'level' => 'Undergraduate', 'seats' => 120, 'eligibility' => '10+2 in any stream (Math/CS pref.)'],
                ['code' => 'BSC-CS',  'name' => 'B.Sc. Computer Science & Mathematics', 'duration' => '3 Years', 'level' => 'Undergraduate', 'seats' => 100, 'eligibility' => '10+2 (Science) with min 40%'],
                ['code' => 'BCOM',    'name' => 'B.Com (Accounting & Finance)', 'duration' => '3 Years', 'level' => 'Undergraduate', 'seats' => 160, 'eligibility' => '10+2 (Commerce/Any) with min 40%'],
                ['code' => 'BBA',     'name' => 'BBA (Business Administration)', 'duration' => '3 Years', 'level' => 'Undergraduate', 'seats' => 80, 'eligibility' => '10+2 in any stream with min 40%'],
                ['code' => 'MSC-CS',  'name' => 'M.Sc. Computer Science', 'duration' => '2 Years', 'level' => 'Postgraduate', 'seats' => 50, 'eligibility' => 'Relevant Bachelor Degree (50%)'],
                ['code' => 'BA-ECON', 'name' => 'B.A. Economics & Public Policy', 'duration' => '3 Years', 'level' => 'Undergraduate', 'seats' => 50, 'eligibility' => '10+2 in any stream'],
            ],
            'accent' => '#f59e0b'
        ],
    ];
}

function get_campus_by_id(string $id): ?array {
    $campuses = get_campuses();
    return $campuses[$id] ?? null;
}

/**
 * Helper returning flat course list with campus metadata.
 */
function get_all_courses(): array {
    $list = [];
    foreach (get_campuses() as $campus) {
        foreach ($campus['courses'] as $course) {
            $course['campus_id'] = $campus['id'];
            $course['campus_name'] = $campus['name'];
            $course['campus_short'] = $campus['short_name'];
            $course['category'] = $campus['category'];
            $course['image'] = $campus['image'];
            $list[] = $course;
        }
    }
    return $list;
}
