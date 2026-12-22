<?php
/**
 * Hassan Academic Portal - CSV Export Endpoint
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$records = get_all_registrations();

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="hassan_registrations_' . date('Ymd_His') . '.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, [
    'Registration ID', 'Full Name', 'DOB', 'Gender', 'Email', 'Phone',
    'Campus', 'Course', 'Qualification', 'Percentage',
    'Guardian Name', 'Guardian Phone', 'Address', 'City', 'State', 'Pincode', 'Notes', 'Submitted At'
]);

foreach ($records as $r) {
    fputcsv($out, [
        $r['reg_id'], $r['full_name'], $r['dob'], $r['gender'], $r['email'], $r['phone'],
        $r['campus_name'], $r['course_name'], $r['qualification'], $r['percentage'],
        $r['guardian_name'], $r['guardian_phone'], $r['address'], $r['city'], $r['state'],
        $r['pincode'], $r['notes'] ?? '', $r['submitted_at']
    ]);
}
fclose($out);
exit;
