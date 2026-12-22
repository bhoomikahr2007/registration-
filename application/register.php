<?php
/**
 * Hassan Academic Portal - Student Registration Form
 * Uses HTML5, CSS3, JavaScript, jQuery validation & AJAX submission to PHP backend.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle  = 'Student Registration';
$activePage = 'register';
$bgVariant  = 'portal';

$campuses = get_campuses();
$preCampus = strtolower(trim($_GET['campus'] ?? ''));
if (!isset($campuses[$preCampus])) {
    $preCampus = '';
}
$preCourse = trim($_GET['course'] ?? '');

// Retrieve any server-side errors/old input (for non-JS fallback POST)
$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);

if (!empty($old['campus_id']) && isset($campuses[$old['campus_id']])) {
    $preCampus = $old['campus_id'];
}
if (!empty($old['course_name'])) {
    $preCourse = $old['course_name'];
}

// Map courses by campus for instant JS/jQuery dynamic dropdown population
$courseMap = [];
foreach ($campuses as $cid => $c) {
    $courseMap[$cid] = array_map(fn($co) => [
        'name' => $co['name'],
        'code' => $co['code'],
        'duration' => $co['duration'],
    ], $c['courses']);
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero compact-hero">
    <div class="container">
        <span class="eyebrow"><span class="eyebrow-dot"></span>Online Admissions Portal</span>
        <h1 class="page-title">Student <span class="text-gradient">Registration Form</span></h1>
        <p class="page-subtitle">Fill in your accurate details below. Your submission is validated with JavaScript &amp; jQuery, then securely processed and stored by PHP.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container register-layout">
        <!-- Main Registration Form -->
        <div class="glass-panel form-panel">
            <!-- Completion Progress Bar -->
            <div class="form-progress">
                <div class="form-progress-head">
                    <span>Application Progress</span>
                    <strong id="progressPercent">0%</strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" id="progressFill" style="width: 0%;"></div>
                </div>
            </div>

            <!-- Inline Feedback Banner (AJAX / Server Errors) -->
            <div id="formAlert" class="alert-box <?= !empty($errors) ? 'alert-error' : '' ?>" <?= empty($errors) ? 'style="display:none;"' : '' ?> role="alert" aria-live="polite">
                <?php if (!empty($errors)): ?>
                    <strong>Please correct the following errors:</strong>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <form id="registrationForm" action="process_registration.php" method="POST" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                <!-- Section 1: Personal Details -->
                <fieldset class="form-section">
                    <legend><span class="legend-num">1</span> Personal Information</legend>
                    <div class="form-grid">
                        <div class="field-group span-2">
                            <label for="full_name">Full Name <span class="req">*</span></label>
                            <input type="text" id="full_name" name="full_name" class="form-control" required minlength="3" maxlength="120" placeholder="Enter your full name as per records" value="<?= e($old['full_name'] ?? '') ?>">
                            <span class="field-error" data-for="full_name"></span>
                        </div>

                        <div class="field-group">
                            <label for="dob">Date of Birth <span class="req">*</span></label>
                            <input type="date" id="dob" name="dob" class="form-control" required max="<?= date('Y-m-d', strtotime('-15 years')) ?>" value="<?= e($old['dob'] ?? '') ?>">
                            <span class="field-error" data-for="dob"></span>
                        </div>

                        <div class="field-group">
                            <label for="gender">Gender <span class="req">*</span></label>
                            <select id="gender" name="gender" class="form-control" required>
                                <option value="">Select gender</option>
                                <?php foreach (['Female', 'Male', 'Non-Binary', 'Prefer not to say'] as $g): ?>
                                    <option value="<?= e($g) ?>" <?= ($old['gender'] ?? '') === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-for="gender"></span>
                        </div>

                        <div class="field-group">
                            <label for="email">Email Address <span class="req">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" required maxlength="150" placeholder="student@example.com" value="<?= e($old['email'] ?? '') ?>">
                            <span class="field-error" data-for="email"></span>
                        </div>

                        <div class="field-group">
                            <label for="phone">Mobile Number <span class="req">*</span></label>
                            <input type="tel" id="phone" name="phone" class="form-control" required pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number" value="<?= e($old['phone'] ?? '') ?>">
                            <span class="field-error" data-for="phone"></span>
                        </div>
                    </div>
                </fieldset>

                <!-- Section 2: Academic & Campus Selection -->
                <fieldset class="form-section">
                    <legend><span class="legend-num">2</span> Campus &amp; Program Selection</legend>
                    <div class="form-grid">
                        <div class="field-group">
                            <label for="campus_id">Select College / Campus <span class="req">*</span></label>
                            <select id="campus_id" name="campus_id" class="form-control" required>
                                <option value="">Choose a college</option>
                                <?php foreach ($campuses as $c): ?>
                                    <option value="<?= e($c['id']) ?>" <?= $preCampus === $c['id'] ? 'selected' : '' ?>>
                                        <?= e($c['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-for="campus_id"></span>
                        </div>

                        <div class="field-group">
                            <label for="course_name">Preferred Course / Program <span class="req">*</span></label>
                            <select id="course_name" name="course_name" class="form-control" required data-preselected="<?= e($preCourse) ?>">
                                <option value="">Select campus first</option>
                                <?php if ($preCampus !== ''): ?>
                                    <?php foreach ($campuses[$preCampus]['courses'] as $co): ?>
                                        <option value="<?= e($co['name']) ?>" <?= $preCourse === $co['name'] ? 'selected' : '' ?>>
                                            <?= e($co['name']) ?> (<?= e($co['duration']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <span class="field-error" data-for="course_name"></span>
                        </div>

                        <div class="field-group">
                            <label for="qualification">Highest Qualification <span class="req">*</span></label>
                            <select id="qualification" name="qualification" class="form-control" required>
                                <option value="">Select qualification</option>
                                <?php foreach (['12th / PUC (Science - PCM)', '12th / PUC (Science - PCB)', '12th / PUC (Commerce)', '12th / PUC (Arts)', 'Diploma', 'Bachelor Degree'] as $q): ?>
                                    <option value="<?= e($q) ?>" <?= ($old['qualification'] ?? '') === $q ? 'selected' : '' ?>><?= e($q) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-for="qualification"></span>
                        </div>

                        <div class="field-group">
                            <label for="percentage">Aggregate Percentage (%) <span class="req">*</span></label>
                            <input type="number" id="percentage" name="percentage" class="form-control" required min="35" max="100" step="0.01" placeholder="e.g. 86.50" value="<?= e($old['percentage'] ?? '') ?>">
                            <span class="field-error" data-for="percentage"></span>
                        </div>
                    </div>
                </fieldset>

                <!-- Section 3: Guardian & Address -->
                <fieldset class="form-section">
                    <legend><span class="legend-num">3</span> Guardian &amp; Residential Details</legend>
                    <div class="form-grid">
                        <div class="field-group">
                            <label for="guardian_name">Parent / Guardian Name <span class="req">*</span></label>
                            <input type="text" id="guardian_name" name="guardian_name" class="form-control" required minlength="3" maxlength="120" placeholder="Full name" value="<?= e($old['guardian_name'] ?? '') ?>">
                            <span class="field-error" data-for="guardian_name"></span>
                        </div>

                        <div class="field-group">
                            <label for="guardian_phone">Guardian Phone Number <span class="req">*</span></label>
                            <input type="tel" id="guardian_phone" name="guardian_phone" class="form-control" required pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number" value="<?= e($old['guardian_phone'] ?? '') ?>">
                            <span class="field-error" data-for="guardian_phone"></span>
                        </div>

                        <div class="field-group span-2">
                            <label for="address">Street Address <span class="req">*</span></label>
                            <input type="text" id="address" name="address" class="form-control" required minlength="5" maxlength="250" placeholder="House No., Street, Locality" value="<?= e($old['address'] ?? '') ?>">
                            <span class="field-error" data-for="address"></span>
                        </div>

                        <div class="field-group">
                            <label for="city">City / Town <span class="req">*</span></label>
                            <input type="text" id="city" name="city" class="form-control" required maxlength="80" placeholder="e.g. Hassan" value="<?= e($old['city'] ?? 'Hassan') ?>">
                            <span class="field-error" data-for="city"></span>
                        </div>

                        <div class="field-group">
                            <label for="state">State <span class="req">*</span></label>
                            <input type="text" id="state" name="state" class="form-control" required maxlength="80" placeholder="e.g. Karnataka" value="<?= e($old['state'] ?? 'Karnataka') ?>">
                            <span class="field-error" data-for="state"></span>
                        </div>

                        <div class="field-group">
                            <label for="pincode">Pincode <span class="req">*</span></label>
                            <input type="text" id="pincode" name="pincode" class="form-control" required pattern="[0-9]{6}" maxlength="6" placeholder="e.g. 573201" value="<?= e($old['pincode'] ?? '') ?>">
                            <span class="field-error" data-for="pincode"></span>
                        </div>

                        <div class="field-group span-2">
                            <label for="notes">Additional Statement / Notes <small class="muted">(Optional)</small></label>
                            <textarea id="notes" name="notes" class="form-control" rows="3" maxlength="400" placeholder="Any scholarship category, hostel request, or achievements..."><?= e($old['notes'] ?? '') ?></textarea>
                            <div class="char-counter"><span id="notesCount">0</span> / 400</div>
                        </div>
                    </div>
                </fieldset>

                <!-- Declaration -->
                <div class="terms-row">
                    <label class="checkbox-label">
                        <input type="checkbox" id="declaration" name="declaration" value="1" required>
                        <span>I hereby declare that all details entered above are true and accurate to the best of my knowledge.</span>
                    </label>
                    <span class="field-error" data-for="declaration"></span>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-lg" id="submitRegBtn">
                        <span class="btn-label">Submit Registration &rarr;</span>
                        <span class="btn-spinner" style="display:none;">Processing...</span>
                    </button>
                    <button type="reset" class="btn btn-glass btn-lg" id="resetRegBtn">Clear Form</button>
                </div>
            </form>
        </div>

        <!-- Side Panel: Linked Campus Preview & Help -->
        <aside class="register-sidebar">
            <div class="glass-card sidebar-card" id="selectedCampusCard">
                <span class="section-kicker">Selected Campus</span>
                <div id="campusPreviewContent">
                    <?php if ($preCampus !== '' && isset($campuses[$preCampus])): $sc = $campuses[$preCampus]; ?>
                        <a href="campus-detail.php?id=<?= e($sc['id']) ?>" class="sidebar-img-link">
                            <img src="<?= e($sc['image']) ?>" alt="<?= e($sc['name']) ?>">
                        </a>
                        <h3><?= e($sc['name']) ?></h3>
                        <p><?= e($sc['location']) ?></p>
                        <a href="campus-detail.php?id=<?= e($sc['id']) ?>" class="text-link">View Campus Details &rarr;</a>
                    <?php else: ?>
                        <p class="muted">Select a college from the dropdown (or click a linked campus below) to preview its details and load matching programs.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="glass-card sidebar-card">
                <span class="section-kicker">Quick Switch</span>
                <h3 class="mb-sm">Linked Campuses</h3>
                <div class="mini-campus-list">
                    <?php foreach ($campuses as $c): ?>
                        <button type="button" class="mini-campus-btn" data-select-campus="<?= e($c['id']) ?>">
                            <img src="<?= e($c['image']) ?>" alt="<?= e($c['short_name']) ?>">
                            <div>
                                <strong><?= e($c['short_name']) ?></strong>
                                <small><?= e($c['category']) ?></small>
                            </div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="glass-card sidebar-card">
                <span class="section-kicker">Backend Status</span>
                <ul class="status-list">
                    <li><span class="check-dot">&#10003;</span> HTML5 + CSS3 + JS + jQuery Validation</li>
                    <li><span class="check-dot">&#10003;</span> Secure PHP Server Processing</li>
                    <li><span class="check-dot">&#10003;</span> Persistent <?= e(strtoupper(get_storage_driver())) ?> Storage</li>
                    <li><span class="check-dot">&#10003;</span> Instant Printable Confirmation ID</li>
                </ul>
                <a href="records.php" class="btn btn-glass btn-sm w-full mt-sm">View Submitted Records &rarr;</a>
            </div>
        </aside>
    </div>
</section>

<script>
    window.PORTAL_CAMPUSES = <?= json_encode(array_map(fn($c) => [
        'id' => $c['id'],
        'name' => $c['name'],
        'short_name' => $c['short_name'],
        'category' => $c['category'],
        'image' => $c['image'],
        'location' => $c['location'],
        'courses' => array_map(fn($co) => [
            'name' => $co['name'],
            'code' => $co['code'],
            'duration' => $co['duration'],
        ], $c['courses']),
    ], $campuses), JSON_UNESCAPED_SLASHES) ?>;
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
