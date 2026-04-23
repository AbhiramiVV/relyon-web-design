    <!-- Footer -->
    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-logo-col">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-badge.svg" alt="Relyon Essentials Logo" style="width: 200px; height: auto;">
            </div>

            <div class="footer-links-col">
                <ul>
                    <li><a href="#">Blog – The Clean Slate</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">No. 1 Toxin Free Home Cleaner</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Refund &amp; Return Policy</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Disclaimer</a></li>
                </ul>
            </div>

            <div class="footer-links-col">
                <ul>
                    <li><a href="#">Our Story</a></li>
                    <li><a href="#">Ingredients</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Reviews</a></li>
                </ul>
            </div>

            <div class="footer-app-col">
                <p class="app-label">App on Mobile</p>
                <div class="app-badges-row">
                    <a href="#" class="app-badge google-play">
                        <i class="fab fa-google-play"></i>
                        <span><small>GET IT ON</small><br>Google Play</span>
                    </a>
                    <a href="#" class="app-badge app-store">
                        <i class="fab fa-apple"></i>
                        <span><small>Download on the</small><br>App Store</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container" style="display: flex; justify-content: flex-end;">
                <span>Relyon Essentials &copy; <?php echo date('Y'); ?> | All Rights Reserved</span>
            </div>
        </div>
    </footer>

    <script>
        // Simple interaction for size pills
        document.querySelectorAll('.size-pill').forEach(pill => {
            pill.addEventListener('click', function () {
                const active = this.parentElement.querySelector('.active');
                if (active) active.classList.remove('active');
                this.classList.add('active');
            });
        });

        // Mobile menu toggle
        const menuToggle = document.querySelector('.menu-toggle');
        const nav = document.querySelector('nav');
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                nav.classList.toggle('open');
            });
        }
    </script>
    <?php wp_footer(); ?>
</body>
</html>
