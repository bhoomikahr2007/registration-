<?php
/**
 * Hassan Academic Portal - Dedicated Individual Campus Detail Page
 * Reached by clicking any linked campus image (campus-detail.php?id=gec|hims|gdc)
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$id = strtolower(trim($_GET['id'] ?? 'gec'));
$campus = get_campus_by_id($id);
if (!$campus) {
    $campusesAll = get_campuses();
    $campus = reset($campusesAll);
}

$pageTitle  = $campus['short_name'];
$activePage = 'campuses';
$bgVariant  = 'campus';
$otherCampuses = array_filter(get_campuses(), fn($c) => $c['id'] !== $campus['id']);

include __DIR__ . '/includes/header.php';
?>

<section class="detail-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="campuses.php">Campuses</a>
            <span>/</span>
            <strong><?= e($campus['short_name']) ?></strong>
        </nav>

        <div class="detail-grid">
            <div class="detail-copy">
                <div class="detail-badges">
                    <span class="chip" style="border-color: <?= e($campus['accent']) ?>;"><?= e($campus['category']) ?></span>
                    <span class="chip"><?= e($campus['badge']) ?></span>
                </div>
                <h1 class="page-title"><?= e($campus['name']) ?></h1>
                <p class="page-subtitle"><?= e($campus['description']) ?></p>

                <div class="campus-specs detail-specs">
                    <div><small>Established</small><strong><?= e($campus['established']) ?></strong></div>
                    <div><small>Intake Capacity</small><strong><?= e($campus['intake']) ?></strong></div>
                    <div><small>Programs Offered</small><strong><?= count($campus['courses']) ?></strong></div>
                    <div><small>Phone</small><strong><?= e($campus['phone']) ?></strong></div>
                </div>

                <div class="hero-actions">
                    <a href="register.php?campus=<?= e($campus['id']) ?>" class="btn btn-primary btn-lg">
                        Apply to <?= e($campus['short_name']) ?> &rarr;
                    </a>
                    <a href="courses.php?campus=<?= e($campus['id']) ?>" class="btn btn-glass btn-lg">
                        All Programs
                    </a>
                </div>
            </div>

            <div class="detail-media tilt-card">
                <button
                    type="button"
                    class="detail-img-btn lightbox-trigger"
                    data-img="<?= e($campus['image']) ?>"
                    data-title="<?= e($campus['name']) ?>"
                    data-meta="<?= e($campus['location']) ?>"
                    data-link="register.php?campus=<?= e($campus['id']) ?>"
                    aria-label="Enlarge <?= e($campus['name']) ?> photo"
                >
                    <img src="<?= e($campus['image']) ?>" alt="<?= e($campus['name']) ?>">
                    <span class="img-hover-hint">Click to Zoom</span>
                </button>
                <div class="detail-location-bar">
                    <strong>Location:</strong> <?= e($campus['location']) ?>
                    <span>&bull; <?= e($campus['email']) ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Programs Offered at this Campus -->
<section class="section pt-0">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-kicker">Academic Offerings</span>
                <h2 class="section-title">Programs at <?= e($campus['short_name']) ?></h2>
            </div>
        </div>

        <div class="course-grid">
            <?php foreach ($campus['courses'] as $course): ?>
                <article class="glass-card course-card" style="--accent: <?= e($campus['accent']) ?>;">
                    <div class="course-top">
                        <span class="code-pill"><?= e($course['code']) ?></span>
                        <span class="chip"><?= e($course['level']) ?></span>
                    </div>
                    <h3><?= e($course['name']) ?></h3>
                    <dl class="course-meta">
                        <div><dt>Duration</dt><dd><?= e($course['duration']) ?></dd></div>
                        <div><dt>Seats</dt><dd><?= (int)$course['seats'] ?></dd></div>
                        <div class="full"><dt>Eligibility</dt><dd><?= e($course['eligibility']) ?></dd></div>
                    </dl>
                    <a href="register.php?campus=<?= e($campus['id']) ?>&amp;course=<?= urlencode($course['name']) ?>" class="btn btn-primary btn-sm w-full">
                        Register for this Program &rarr;
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Campus Facilities -->
<section class="section pt-0">
    <div class="container">
        <div class="glass-panel facilities-panel">
            <div>
                <span class="section-kicker">Infrastructure</span>
                <h2 class="section-title">Key Campus Facilities</h2>
                <p class="section-desc">Designed to give students hands-on practical training, modern learning spaces, and supportive residential amenities.</p>
            </div>
            <ul class="facility-list">
                <?php foreach ($campus['facilities'] as $fac): ?>
                    <li><span class="check-dot">&#10003;</span> <?= e($fac) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<!-- Linked Other Campuses -->
<section class="section pt-0">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-kicker">Explore More</span>
                <h2 class="section-title">Other Linked Campuses</h2>
            </div>
        </div>
        <div class="campus-grid two-col">
            <?php foreach ($otherCampuses as $other): ?>
                <article class="glass-card campus-card tilt-card" style="--accent: <?= e($other['accent']) ?>;">
                    <a href="campus-detail.php?id=<?= e($other['id']) ?>" class="campus-img-link">
                        <img src="<?= e($other['image']) ?>" alt="<?= e($other['name']) ?>">
                        <span class="campus-category"><?= e($other['category']) ?></span>
                        <span class="img-hover-hint">Open College Page &rarr;</span>
                    </a>
                    <div class="campus-body">
                        <h3><a href="campus-detail.php?id=<?= e($other['id']) ?>"><?= e($other['name']) ?></a></h3>
                        <p><?= e($other['tagline']) ?></p>
                        <div class="campus-actions">
                            <a href="campus-detail.php?id=<?= e($other['id']) ?>" class="btn btn-glass btn-sm">Explore Campus</a>
                            <a href="register.php?campus=<?= e($other['id']) ?>" class="btn btn-primary btn-sm">Apply Now &rarr;</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
