<?php
/**
 * Hassan Academic Portal - About & Contact Page
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle  = 'About & Contact';
$activePage = 'about';
$bgVariant  = 'campus';

$campuses = get_campuses();
$contactFlash = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero compact-hero">
    <div class="container">
        <span class="eyebrow"><span class="eyebrow-dot"></span>Hassan Academic Network</span>
        <h1 class="page-title">About &amp; <span class="text-gradient">Admissions Helpdesk</span></h1>
        <p class="page-subtitle">Connecting Engineering, Medical, and Science &amp; Degree campuses in Hassan through one unified, modern digital admissions portal.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container about-grid">
        <div class="glass-panel about-card">
            <span class="section-kicker">Our Mission</span>
            <h2>Unified Education Access in Hassan</h2>
            <p>
                The Hassan Academic Portal streamlines student discovery and admission registration across premier government institutions in Hassan, Karnataka. Prospective students can inspect linked campus photographs, compare programs, verify eligibility, and submit applications from any device.
            </p>
            <p>
                Every submission is validated client-side with JavaScript and jQuery, then securely processed by PHP and persisted in the backend database (<?= e(strtoupper(get_storage_driver())) ?>) with a printable confirmation receipt.
            </p>

            <h3 class="mt-md mb-sm">Linked Institutions</h3>
            <div class="mini-campus-list">
                <?php foreach ($campuses as $c): ?>
                    <a href="campus-detail.php?id=<?= e($c['id']) ?>" class="mini-campus-btn">
                        <img src="<?= e($c['image']) ?>" alt="<?= e($c['name']) ?>">
                        <div>
                            <strong><?= e($c['name']) ?></strong>
                            <small><?= e($c['location']) ?> &bull; <?= e($c['phone']) ?></small>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="glass-panel about-card">
            <span class="section-kicker">Send an Inquiry</span>
            <h2>Contact Admissions Desk</h2>

            <div id="contactAlert" class="alert-box <?= $contactFlash ? ($contactFlash['type'] === 'success' ? 'alert-success' : 'alert-error') : '' ?>" <?= $contactFlash ? '' : 'style="display:none;"' ?>>
                <?= $contactFlash ? e($contactFlash['message']) : '' ?>
            </div>

            <form id="contactForm" action="process_contact.php" method="POST" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="field-group">
                    <label for="c_name">Your Name <span class="req">*</span></label>
                    <input type="text" id="c_name" name="name" class="form-control" required placeholder="Full name">
                </div>
                <div class="form-grid" style="margin-top:0.9rem;">
                    <div class="field-group">
                        <label for="c_email">Email Address <span class="req">*</span></label>
                        <input type="email" id="c_email" name="email" class="form-control" required placeholder="you@example.com">
                    </div>
                    <div class="field-group">
                        <label for="c_phone">Phone (Optional)</label>
                        <input type="tel" id="c_phone" name="phone" class="form-control" maxlength="10" placeholder="10-digit number">
                    </div>
                </div>
                <div class="field-group" style="margin-top:0.9rem;">
                    <label for="c_campus">Campus of Interest</label>
                    <select id="c_campus" name="campus_id" class="form-control">
                        <option value="">General Inquiry</option>
                        <?php foreach ($campuses as $c): ?>
                            <option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field-group" style="margin-top:0.9rem;">
                    <label for="c_subject">Subject <span class="req">*</span></label>
                    <input type="text" id="c_subject" name="subject" class="form-control" required placeholder="e.g. Hostel availability or counseling dates">
                </div>
                <div class="field-group" style="margin-top:0.9rem;">
                    <label for="c_message">Message <span class="req">*</span></label>
                    <textarea id="c_message" name="message" class="form-control" rows="4" required placeholder="How can we help you?"></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-full" style="margin-top:1.1rem;" id="contactSubmitBtn">
                    Send Message &rarr;
                </button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
