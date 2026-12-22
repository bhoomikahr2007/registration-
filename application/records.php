<?php
/**
 * Hassan Academic Portal - Backend Stored Records Directory
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle  = 'Submitted Records';
$activePage = 'records';
$bgVariant  = 'portal';

$campuses = get_campuses();
$stats    = get_registration_stats();
$records  = get_all_registrations();

$flash = $_SESSION['records_flash'] ?? null;
unset($_SESSION['records_flash']);

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero compact-hero">
    <div class="container">
        <div class="section-head" style="margin-bottom:0;">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span>Backend Database (<?= e(strtoupper(get_storage_driver())) ?>)</span>
                <h1 class="page-title">Stored <span class="text-gradient">Registration Records</span></h1>
                <p class="page-subtitle">Live directory of all student registrations processed by PHP and persisted in the backend.</p>
            </div>
            <div class="hero-actions">
                <a href="export_csv.php" class="btn btn-glass">Export CSV</a>
                <a href="register.php" class="btn btn-primary">+ New Registration</a>
            </div>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <?php if ($flash): ?>
            <div class="alert-box <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>" style="margin-bottom:1.5rem;">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <!-- KPI Stats -->
        <div class="kpi-grid">
            <div class="glass-card kpi-card">
                <small>Total Registrations</small>
                <strong><?= (int)$stats['total'] ?></strong>
            </div>
            <div class="glass-card kpi-card" style="border-top: 3px solid #3b82f6;">
                <small>GEC Hassan (Engineering)</small>
                <strong><?= (int)$stats['gec'] ?></strong>
            </div>
            <div class="glass-card kpi-card" style="border-top: 3px solid #06b6d4;">
                <small>HIMS Hassan (Medical)</small>
                <strong><?= (int)$stats['hims'] ?></strong>
            </div>
            <div class="glass-card kpi-card" style="border-top: 3px solid #f59e0b;">
                <small>GDC Hassan (Degree)</small>
                <strong><?= (int)$stats['gdc'] ?></strong>
            </div>
        </div>

        <!-- Search & Filter Bar -->
        <div class="catalog-controls glass-panel" style="margin-bottom:1.5rem;">
            <div class="search-wrap">
                <label for="recordSearch" class="sr-only">Search records</label>
                <input type="search" id="recordSearch" class="form-control" placeholder="Search by Reg ID, Name, Email, Phone, Course, or City...">
            </div>
            <div class="filter-bar compact" id="recordFilterBar">
                <button type="button" class="filter-chip active" data-campus="all">All</button>
                <button type="button" class="filter-chip" data-campus="gec">GEC Hassan</button>
                <button type="button" class="filter-chip" data-campus="hims">HIMS Hassan</button>
                <button type="button" class="filter-chip" data-campus="gdc">GDC Hassan</button>
            </div>
        </div>

        <?php if (empty($records)): ?>
            <div class="glass-panel empty-state">
                <h2>No Registrations Stored Yet</h2>
                <p>Submit your first student registration form to see it stored and displayed here in real time from the PHP backend.</p>
                <a href="register.php" class="btn btn-primary btn-lg">Register First Student &rarr;</a>
            </div>
        <?php else: ?>
            <div class="glass-panel table-panel">
                <div class="table-responsive">
                    <table class="data-table" id="recordsTable">
                        <thead>
                            <tr>
                                <th>Reg ID</th>
                                <th>Student</th>
                                <th>Campus</th>
                                <th>Program</th>
                                <th>Score</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($records as $row): ?>
                                <?php
                                $searchBlob = strtolower(implode(' ', [
                                    $row['reg_id'], $row['full_name'], $row['email'],
                                    $row['phone'], $row['course_name'], $row['city'], $row['campus_name']
                                ]));
                                ?>
                                <tr data-campus="<?= e($row['campus_id']) ?>" data-search="<?= e($searchBlob) ?>">
                                    <td>
                                        <a href="confirmation.php?ref=<?= urlencode($row['reg_id']) ?>" class="code-pill link-pill">
                                            <?= e($row['reg_id']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <strong class="cell-primary"><?= e($row['full_name']) ?></strong>
                                        <small class="cell-sub"><?= e($row['email']) ?> &bull; <?= e($row['phone']) ?></small>
                                    </td>
                                    <td>
                                        <span class="chip"><?= e($campuses[$row['campus_id']]['short_name'] ?? $row['campus_id']) ?></span>
                                    </td>
                                    <td><?= e($row['course_name']) ?></td>
                                    <td><strong><?= e(number_format((float)$row['percentage'], 1)) ?>%</strong></td>
                                    <td><small class="cell-sub"><?= e($row['submitted_at']) ?></small></td>
                                    <td>
                                        <div class="row-actions">
                                            <button
                                                type="button"
                                                class="btn btn-glass btn-xs view-record-btn"
                                                data-record='<?= e(json_encode($row, JSON_UNESCAPED_UNICODE)) ?>'
                                            >View</button>
                                            <a href="confirmation.php?ref=<?= urlencode($row['reg_id']) ?>" class="btn btn-glass btn-xs">Receipt</a>
                                            <form action="delete_record.php" method="POST" class="inline-form delete-record-form">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="reg_id" value="<?= e($row['reg_id']) ?>">
                                                <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="empty-state compact-empty" id="recordNoMatch" style="display:none;">
                    <p>No records match your search filter.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Record Details Modal (jQuery controlled) -->
<div class="lightbox-backdrop" id="recordModal" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="glass-panel modal-card">
        <button type="button" class="lightbox-close" id="recordModalClose" aria-label="Close modal">&times;</button>
        <span class="section-kicker">Backend Record Details</span>
        <h2 id="modalRegTitle">Student Details</h2>
        <div id="modalRegBody" class="modal-details-grid"></div>
        <div class="modal-actions">
            <a href="#" id="modalReceiptLink" class="btn btn-primary btn-sm">Open Printable Receipt &rarr;</a>
            <button type="button" class="btn btn-glass btn-sm" id="recordModalCloseBtn">Close</button>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
