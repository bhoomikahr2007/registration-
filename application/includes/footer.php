    </main>

    <!-- Site Footer -->
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="index.php" class="brand footer-brand-link">
                    <span class="brand-text">
                        <strong><?= e(SITE_NAME) ?></strong>
                        <small><?= e(SITE_TAGLINE) ?></small>
                    </span>
                </a>
                <p class="footer-desc">
                    An integrated multi-page college portal showcasing Hassan's premier Engineering, Medical, and Degree campuses with interactive 3D visuals and PHP backend data storage.
                </p>
                <span class="storage-pill">
                    <span class="dot"></span>
                    Backend Storage: <?= e(strtoupper(get_storage_driver())) ?> Active
                </span>
            </div>

            <div>
                <h4 class="footer-heading">Separate Pages</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Home Overview</a></li>
                    <li><a href="campuses.php">Linked Campuses</a></li>
                    <li><a href="courses.php">Programs &amp; Courses</a></li>
                    <li><a href="register.php">Student Registration</a></li>
                    <li><a href="records.php">Submitted Records</a></li>
                    <li><a href="about.php">About &amp; Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-heading">Linked Colleges</h4>
                <ul class="footer-links">
                    <?php foreach (get_campuses() as $fc): ?>
                        <li>
                            <a href="campus-detail.php?id=<?= e($fc['id']) ?>">
                                <?= e($fc['short_name']) ?> &mdash; <?= e($fc['category']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h4 class="footer-heading">Admissions Desk</h4>
                <ul class="footer-contact">
                    <li>Hassan Academic District, Karnataka 573201</li>
                    <li>Helpdesk: +91 8172 240444</li>
                    <li>Email: admissions@hassanportal.edu.in</li>
                    <li>Mon &ndash; Sat, 9:30 AM &ndash; 5:30 PM IST</li>
                </ul>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. Built with HTML, CSS, JavaScript, jQuery &amp; PHP.</p>
            <p class="footer-tech">3D Layered UI &bull; Secure PHP Processing &bull; Backend Persistence</p>
        </div>
    </footer>

    <!-- Image Lightbox Modal (jQuery controlled) -->
    <div class="lightbox-backdrop" id="lightboxModal" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="lightbox-content">
            <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close preview">&times;</button>
            <img src="" alt="" id="lightboxImg">
            <div class="lightbox-caption">
                <div>
                    <h3 id="lightboxTitle"></h3>
                    <p id="lightboxMeta"></p>
                </div>
                <a href="#" class="btn btn-primary btn-sm" id="lightboxLink">Open College Page &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Scripts: Local jQuery + Fallback + Custom App -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
