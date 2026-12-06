<?php
if (!isset($basePath)) {
    $basePath = getBasePath();
}
$logoUrl = 'https://static.vecteezy.com/system/resources/previews/010/318/439/non_2x/car-rental-logo-design-inspiration-vector.jpg';
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <!-- Column 1: Brand -->
        <div class="footer-col">
            <div class="footer-brand">
                <img src="<?php echo e($logoUrl); ?>" alt="CAR RENTAL Logo" class="footer-logo">
                <span class="footer-brand-name">CAR RENTAL</span>
            </div>
            <p class="footer-desc">
                Convenient, reliable, and well-maintained car rental services tailored for personal, family, and business journeys.
            </p>
        </div>

        <!-- Column 2: Quick Links -->
        <div class="footer-col">
            <h3 class="footer-heading">Quick Links</h3>
            <ul class="footer-links">
                <li><a href="<?php echo e($basePath); ?>index.php">Home</a></li>
                <li><a href="<?php echo e($basePath); ?>pages/about.php">About</a></li>
                <li><a href="<?php echo e($basePath); ?>pages/service.php">Service</a></li>
                <li><a href="<?php echo e($basePath); ?>pages/contact.php">Contact</a></li>
            </ul>
        </div>

        <!-- Column 3: Contact Us & Social Media -->
        <div class="footer-col">
            <h3 class="footer-heading">Contact Us</h3>
            <ul class="footer-contact">
                <li>
                    <strong>Phone:</strong>
                    <a href="tel:9898989898">9898989898</a>
                </li>
                <li>
                    <strong>Email:</strong>
                    <a href="mailto:car@gmail.com">car@gmail.com</a>
                </li>
            </ul>
            <div class="footer-social" aria-label="Social Media">
                <span class="social-badge" title="Facebook" aria-label="Facebook">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                </span>
                <span class="social-badge" title="Instagram" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg>
                </span>
                <span class="social-badge" title="YouTube" aria-label="YouTube">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.95C17.93 4.78 12 4.78 12 4.78s-5.93 0-7.64.46A2.75 2.75 0 0 0 2.42 7.2 28.8 28.8 0 0 0 2 12a28.8 28.8 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.95c1.71.46 7.64.46 7.64.46s5.93 0 7.64-.46a2.75 2.75 0 0 0 1.94-1.95A28.8 28.8 0 0 0 22 12a28.8 28.8 0 0 0-.42-4.81zM10 15V9l5.2 3L10 15z"/></svg>
                </span>
                <span class="social-badge" title="WhatsApp" aria-label="WhatsApp">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.81 14.11c-.25.7-1.44 1.34-1.98 1.41-.51.07-1.14.1-1.84-.12-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.29-5.06-4.49-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.18 1.03-2.48.27-.3.59-.38.79-.38h.57c.18 0 .42-.07.66.5.25.59.84 2.05.91 2.2.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.31.4-.45.53-.15.15-.3.31-.13.61.18.3.78 1.29 1.68 2.09 1.15 1.03 2.13 1.35 2.43 1.5.3.15.48.13.66-.07.18-.2.76-.88.96-1.18.2-.3.4-.25.66-.15.27.1 1.7.8 1.99.95.3.15.49.22.56.35.08.13.08.75-.17 1.45z"/></svg>
                </span>
            </div>
        </div>
    </div>

</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo e($basePath); ?>static/js/index.js"></script>
<script src="<?php echo e($basePath); ?>static/js/index.js"></script>
</body>
</html>
