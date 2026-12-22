<?php
/**
 * Hassan Academic Portal - Linked Campuses & Interactive Gallery
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle  = 'Campuses & Gallery';
$activePage = 'campuses';
$bgVariant  = 'campus';

$campuses = get_campuses();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow"><span class="eyebrow-dot"></span>Linked Campus Directory</span>
        <h1 class="page-title">Explore Our <span class="text-gradient">Linked Colleges</span></h1>
        <p class="page-subtitle">
            Every college image below is interactively linked. Click an image to visit its dedicated campus page, or use Quick Preview to inspect it in full view.
        </p>

        <div class="filter-bar" id="campusFilterBar" role="tablist" aria-label="Filter campuses by category">
            <button type="button" class="filter-chip active" data-filter="all">All Campuses (<?= count($campuses) ?>)</button>
            <button type="button" class="filter-chip" data-filter="Engineering">Engineering</button>
            <button type="button" class="filter-chip" data-filter="Medical">Medical</button>
            <button type="button" class="filter-chip" data-filter="Degree &amp; Science">Degree &amp; Science</button>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="campus-showcase-list" id="campusGrid">
            <?php foreach ($campuses as $campus): ?>
                <article class="glass-panel campus-row tilt-card" data-category="<?= e($campus['category']) ?>" style="--accent: <?= e($campus['accent']) ?>;">
                    <div class="campus-row-media">
                        <a href="campus-detail.php?id=<?= e($campus['id']) ?>" class="linked-media-frame" title="Open <?= e($campus['name']) ?>">
                            <img src="<?= e($campus['image']) ?>" alt="<?= e($campus['name']) ?>">
                            <span class="campus-badge"><?= e($campus['badge']) ?></span>
                            <span class="media-overlay-label">Visit <?= e($campus['short_name']) ?> Page &rarr;</span>
                        </a>
                        <button
                            type="button"
                            class="btn btn-glass btn-sm lightbox-trigger"
                            data-img="<?= e($campus['image']) ?>"
                            data-title="<?= e($campus['name']) ?>"
                            data-meta="<?= e($campus['category']) ?> &bull; Est. <?= e($campus['established']) ?> &bull; <?= e($campus['location']) ?>"
                            data-link="campus-detail.php?id=<?= e($campus['id']) ?>"
                        >
                            Zoom Photo
                        </button>
                    </div>

                    <div class="campus-row-content">
                        <span class="chip" style="border-color: <?= e($campus['accent']) ?>;"><?= e($campus['category']) ?></span>
                        <h2>
                            <a href="campus-detail.php?id=<?= e($campus['id']) ?>"><?= e($campus['name']) ?></a>
                        </h2>
                        <p class="campus-lead"><?= e($campus['description']) ?></p>

                        <div class="campus-specs">
                            <div><small>Established</small><strong><?= e($campus['established']) ?></strong></div>
                            <div><small>Annual Intake</small><strong><?= e($campus['intake']) ?></strong></div>
                            <div><small>Programs</small><strong><?= count($campus['courses']) ?> Courses</strong></div>
                            <div><small>Contact</small><strong><?= e($campus['phone']) ?></strong></div>
                        </div>

                        <div class="campus-actions">
                            <a href="campus-detail.php?id=<?= e($campus['id']) ?>" class="btn btn-glass">View Dedicated Page</a>
                            <a href="register.php?campus=<?= e($campus['id']) ?>" class="btn btn-primary">Register for <?= e($campus['short_name']) ?> &rarr;</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Compact Linked Thumbnail Strip -->
<section class="section pt-0">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-kicker">Quick Image Links</span>
                <h2 class="section-title">Direct Campus Shortcuts</h2>
            </div>
        </div>
        <div class="thumb-strip">
            <?php foreach ($campuses as $c): ?>
                <a href="register.php?campus=<?= e($c['id']) ?>" class="thumb-link glass-card">
                    <img src="<?= e($c['image']) ?>" alt="Register at <?= e($c['short_name']) ?>">
                    <div>
                        <strong>Register: <?= e($c['short_name']) ?></strong>
                        <small><?= e($c['location']) ?></small>
                    </div>
                    <span class="thumb-arrow">&rarr;</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
