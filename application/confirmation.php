<?php
/**
 * Hassan Academic Portal - Registration Confirmation Page
 * Displays the official confirmation message and stored student details from backend.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle  = 'Registration Confirmation';
$activePage = 'register';
$bgVariant  = 'portal';

$ref = trim($_GET['ref'] ?? ($_SESSION['last_reg_id'] ?? ''));
$record = $ref !== '' ? get_registration_by_ref($ref) : null;
$campus = $record ? get_campus_by_id($record['campus_id']) : null;

include __DIR__ . '/includes/header.php';
?>

<section class="section confirmation-section">
    <div class="container">
        <?php if ($record): ?>
            <div class="glass-panel confirmation-card printable-area">
                <div class="confirm-header">
                    <div class="success-badge" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" width="38" height="38">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <span class="eyebrow"><span class="eyebrow-dot"></span>PHP Submission Verified</span>
                    <h1 class="confirm-title">Registration Successful! Your details have been submitted successfully.</h1>
                    <p class="confirm-sub">
                        Your application has been securely processed by PHP and saved to our backend database (<?= e(strtoupper(get_storage_driver())) ?>). Please keep your Registration ID for future reference.
                    </p>
                    <div class="ref-pill">
                        <span>Registration ID</span>
                        <strong><?= e($record['reg_id']) ?></strong>
                    </div>
                </div>

                <?php if ($campus): ?>
                    <a href="campus-detail.php?id=<?= e($campus['id']) ?>" class="confirm-campus-banner">
                        <img src="<?= e($campus['image']) ?>" alt="<?= e($campus['name']) ?>">
                        <div>
                            <small>Selected Institution</small>
                            <strong><?= e($campus['name']) ?></strong>
                            <span><?= e($record['course_name']) ?></span>
                        </div>
                        <span class="thumb-arrow no-print">&rarr;</span>
                    </a>
                <?php endif; ?>

                <div class="confirm-details-grid">
                    <div class="detail-box">
                        <h3>Applicant Information</h3>
                        <dl>
                            <div><dt>Full Name</dt><dd><?= e($record['full_name']) ?></dd></div>
                            <div><dt>Date of Birth</dt><dd><?= e($record['dob']) ?></dd></div>
                            <div><dt>Gender</dt><dd><?= e($record['gender']) ?></dd></div>
                            <div><dt>Email Address</dt><dd><?= e($record['email']) ?></dd></div>
                            <div><dt>Mobile Number</dt><dd><?= e($record['phone']) ?></dd></div>
                        </dl>
                    </div>

                    <div class="detail-box">
                        <h3>Academic Details</h3>
                        <dl>
                            <div><dt>Campus</dt><dd><?= e($record['campus_name']) ?></dd></div>
                            <div><dt>Program</dt><dd><?= e($record['course_name']) ?></dd></div>
                            <div><dt>Qualification</dt><dd><?= e($record['qualification']) ?></dd></div>
                            <div><dt>Percentage</dt><dd><?= e(number_format((float)$record['percentage'], 2)) ?>%</dd></div>
                            <div><dt>Submitted At</dt><dd><?= e($record['submitted_at']) ?> IST</dd></div>
                        </dl>
                    </div>

                    <div class="detail-box span-2-box">
                        <h3>Guardian &amp; Address</h3>
                        <dl class="two-col-dl">
                            <div><dt>Guardian Name</dt><dd><?= e($record['guardian_name']) ?></dd></div>
                            <div><dt>Guardian Phone</dt><dd><?= e($record['guardian_phone']) ?></dd></div>
                            <div><dt>Residential Address</dt><dd><?= e($record['address']) ?>, <?= e($record['city']) ?>, <?= e($record['state']) ?> - <?= e($record['pincode']) ?></dd></div>
                            <?php if (!empty($record['notes'])): ?>
                                <div><dt>Notes</dt><dd><?= e($record['notes']) ?></dd></div>
                            <?php endif; ?>
                        </dl>
                    </div>
                </div>

                <div class="confirm-actions no-print">
                    <button type="button" class="btn btn-primary" onclick="window.print();">Print Receipt</button>
                    <a href="records.php" class="btn btn-glass">View All Stored Records</a>
                    <a href="register.php" class="btn btn-outline">Register Another Student</a>
                    <a href="index.php" class="btn btn-glass">Back to Home</a>
                </div>
            </div>
        <?php else: ?>
            <div class="glass-panel empty-state">
                <h1>No Registration Record Found</h1>
                <p>We could not find a submission matching that reference ID. Please submit a new student registration or browse all stored records.</p>
                <div class="hero-actions" style="justify-content:center;">
                    <a href="register.php" class="btn btn-primary">Go to Registration Form</a>
                    <a href="records.php" class="btn btn-glass">View Records</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
