<?php
/**
 * Hassan Academic Portal - Programs & Courses Catalog
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle  = 'Courses & Programs';
$activePage = 'courses';
$bgVariant  = 'campus';

$campuses = get_campuses();
$courses  = get_all_courses();
$preCampus = strtolower(trim($_GET['campus'] ?? 'all'));
if ($preCampus !== 'all' && !isset($campuses[$preCampus])) {
    $preCampus = 'all';
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow"><span class="eyebrow-dot"></span>Academic Catalog</span>
        <h1 class="page-title">Explore <span class="text-gradient">Courses &amp; Programs</span></h1>
        <p class="page-subtitle">Filter by campus or search by program name, code, or eligibility. Click any program to open the registration form pre-filled.</p>

        <div class="catalog-controls glass-panel">
            <div class="search-wrap">
                <label for="courseSearch" class="sr-only">Search courses</label>
                <input type="search" id="courseSearch" class="form-control" placeholder="Search courses (e.g., Computer Science, MBBS, BCA, AI)...">
            </div>
            <div class="filter-bar compact" id="courseFilterBar">
                <button type="button" class="filter-chip <?= $preCampus === 'all' ? 'active' : '' ?>" data-campus="all">All (<?= count($courses) ?>)</button>
                <?php foreach ($campuses as $c): ?>
                    <button type="button" class="filter-chip <?= $preCampus === $c['id'] ? 'active' : '' ?>" data-campus="<?= e($c['id']) ?>">
                        <?= e($c['short_name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="course-grid" id="courseGrid">
            <?php foreach ($courses as $course): ?>
                <?php $hidden = ($preCampus !== 'all' && $course['campus_id'] !== $preCampus); ?>
                <article
                    class="glass-card course-card"
                    data-campus="<?= e($course['campus_id']) ?>"
                    data-search="<?= e(strtolower($course['code'] . ' ' . $course['name'] . ' ' . $course['campus_name'] . ' ' . $course['category'] . ' ' . $course['eligibility'])) ?>"
                    <?= $hidden ? 'style="display:none;"' : '' ?>
                >
                    <div class="course-top">
                        <span class="code-pill"><?= e($course['code']) ?></span>
                        <span class="chip"><?= e($course['category']) ?></span>
                    </div>
                    <h3><?= e($course['name']) ?></h3>
                    <a href="campus-detail.php?id=<?= e($course['campus_id']) ?>" class="course-campus-link">
                        <img src="<?= e($course['image']) ?>" alt="<?= e($course['campus_short']) ?>">
                        <span><?= e($course['campus_short']) ?></span>
                    </a>
                    <dl class="course-meta">
                        <div><dt>Duration</dt><dd><?= e($course['duration']) ?></dd></div>
                        <div><dt>Seats</dt><dd><?= (int)$course['seats'] ?></dd></div>
                        <div class="full"><dt>Eligibility</dt><dd><?= e($course['eligibility']) ?></dd></div>
                    </dl>
                    <a href="register.php?campus=<?= e($course['campus_id']) ?>&amp;course=<?= urlencode($course['name']) ?>" class="btn btn-primary btn-sm w-full">
                        Register for Course &rarr;
                    </a>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="empty-state glass-panel" id="courseEmpty" style="display:none;">
            <h3>No matching courses found</h3>
            <p>Try a different keyword or select "All" to view every available program.</p>
            <button type="button" class="btn btn-glass" id="courseResetBtn">Reset Filters</button>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
