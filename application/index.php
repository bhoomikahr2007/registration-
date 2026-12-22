<?php
/**
 * Hassan Academic Portal - Home Page
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle  = 'Home';
$activePage = 'home';
$bgVariant  = 'campus';

$campuses = get_campuses();
$stats    = get_registration_stats();
$totalCourses = count(get_all_courses());

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section over 3D Campus Background -->
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">
                <span class="eyebrow-dot"></span>
                Admissions Open <?= date('Y') ?> &ndash; <?= date('Y') + 1 ?>
            </span>
            <h1 class="hero-title">
                Shape Your Future at <span class="text-gradient">Hassan&rsquo;s Premier</span> Colleges
            </h1>
            <p class="hero-subtitle">
                Explore linked campuses across Engineering, Medical Sciences, and Degree programs. Submit your online student registration securely through our PHP-powered portal with instant confirmation and backend storage.
            </p>
            <div class="hero-actions">
                <a href="register.php" class="btn btn-primary btn-lg">
                    Register Now
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <a href="campuses.php" class="btn btn-glass btn-lg">
                    Explore Linked Campuses
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat-card">
                    <strong><?= count($campuses) ?></strong>
                    <span>Linked Campuses</span>
                </div>
                <div class="stat-card">
                    <strong><?= $totalCourses ?>+</strong>
                    <span>Degree Programs</span>
                </div>
                <div class="stat-card">
                    <strong>1,230</strong>
                    <span>Annual Intake</span>
                </div>
                <div class="stat-card">
                    <strong class="stat-live" data-target="<?= (int)$stats['total'] ?>"><?= (int)$stats['total'] ?></strong>
                    <span>Registered Students</span>
                </div>
            </div>
        </div>

        <!-- 3D Showcase Stack of Linked Campus Images -->
        <div class="hero-showcase" aria-label="Featured campus preview links">
            <?php
            $showcaseOrder = ['gec', 'hims', 'gdc'];
            foreach ($showcaseOrder as $idx => $cid):
                $c = $campuses[$cid];
            ?>
                <a href="campus-detail.php?id=<?= e($c['id']) ?>" class="showcase-card showcase-pos-<?= $idx + 1 ?> tilt-card" style="--accent: <?= e($c['accent']) ?>;">
                    <img src="<?= e($c['image']) ?>" alt="<?= e($c['name']) ?>">
                    <div class="showcase-overlay">
                        <span class="chip"><?= e($c['category']) ?></span>
                        <strong><?= e($c['short_name']) ?></strong>
                        <small>Click to view campus &rarr;</small>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Linked Colleges Grid Section -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-kicker">Interactive Linked Gallery</span>
                <h2 class="section-title">Click Any Campus Image to Explore</h2>
                <p class="section-desc">Each campus photograph is directly linked to its dedicated college webpage with programs, facilities, and one-click registration.</p>
            </div>
            <a href="campuses.php" class="btn btn-outline">View All Campuses &rarr;</a>
        </div>

        <div class="campus-grid">
            <?php foreach ($campuses as $campus): ?>
                <article class="glass-card campus-card tilt-card" style="--accent: <?= e($campus['accent']) ?>;">
                    <a href="campus-detail.php?id=<?= e($campus['id']) ?>" class="campus-img-link" aria-label="Open <?= e($campus['name']) ?> page">
                        <img src="<?= e($campus['image']) ?>" alt="<?= e($campus['name']) ?>" loading="lazy">
                        <span class="campus-badge"><?= e($campus['badge']) ?></span>
                        <span class="campus-category"><?= e($campus['category']) ?></span>
                        <span class="img-hover-hint">Open College Page &rarr;</span>
                    </a>
                    <div class="campus-body">
                        <h3>
                            <a href="campus-detail.php?id=<?= e($campus['id']) ?>"><?= e($campus['name']) ?></a>
                        </h3>
                        <p><?= e($campus['tagline']) ?></p>
                        <div class="campus-meta">
                            <span>Est. <?= e($campus['established']) ?></span>
                            <span><?= e($campus['intake']) ?></span>
                            <span><?= count($campus['courses']) ?> Courses</span>
                        </div>
                        <div class="campus-actions">
                            <a href="campus-detail.php?id=<?= e($campus['id']) ?>" class="btn btn-glass btn-sm">Campus Details</a>
                            <a href="register.php?campus=<?= e($campus['id']) ?>" class="btn btn-primary btn-sm">Apply Now &rarr;</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How Registration Works -->
<section class="section">
    <div class="container">
        <div class="section-head center">
            <span class="section-kicker">Simple &amp; Verified Process</span>
            <h2 class="section-title">How Our PHP Registration Portal Works</h2>
        </div>

        <div class="steps-grid">
            <div class="glass-card step-card">
                <div class="step-num">01</div>
                <h3>Choose Campus &amp; Course</h3>
                <p>Click any linked college image to inspect facilities, eligibility, and available undergraduate or postgraduate programs.</p>
                <a href="courses.php" class="text-link">Browse Courses &rarr;</a>
            </div>
            <div class="glass-card step-card">
                <div class="step-num">02</div>
                <h3>Submit Validated Form</h3>
                <p>Complete your academic and personal details with instant JavaScript &amp; jQuery validation before secure submission.</p>
                <a href="register.php" class="text-link">Open Registration &rarr;</a>
            </div>
            <div class="glass-card step-card">
                <div class="step-num">03</div>
                <h3>PHP Processing &amp; Confirmation</h3>
                <p>PHP validates, assigns a unique Registration ID, stores your data in the backend database, and renders your printable confirmation.</p>
                <a href="records.php" class="text-link">View Stored Records &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="section">
    <div class="container">
        <div class="glass-panel cta-banner">
            <div>
                <span class="section-kicker">Ready to Begin?</span>
                <h2>Start Your Student Registration Today</h2>
                <p>Get instant confirmation with your unique Registration ID stored safely in our backend database.</p>
            </div>
            <div class="cta-actions">
                <a href="register.php" class="btn btn-primary btn-lg">Register Now &rarr;</a>
                <a href="records.php" class="btn btn-glass btn-lg">View Backend Records</a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
