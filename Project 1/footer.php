<?php
/**
 * Footer template — Aura Estates
 * Copyright, agency links and closing tags.
 *
 * @package Aura_Estates
 */
?>
<footer class="site-footer">
    <div class="u-container site-footer__inner">

        <div class="site-footer__brand-col">
            <a class="site-footer__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                <?php esc_html_e( 'Aura Estates', 'aura-estates' ); ?>
            </a>
            <p class="site-footer__tagline">
                <?php esc_html_e( 'Exquisite living, redefined. Representing the finest properties across the United Kingdom.', 'aura-estates' ); ?>
            </p>
        </div>

        <div class="site-footer__links-col">
            <h4 class="site-footer__heading"><?php esc_html_e( 'Connect', 'aura-estates' ); ?></h4>
            <ul class="site-footer__list">
                <li><a class="site-footer__link" href="https://instagram.com"><?php esc_html_e( 'Instagram', 'aura-estates' ); ?></a></li>
                <li><a class="site-footer__link" href="https://linkedin.com"><?php esc_html_e( 'LinkedIn', 'aura-estates' ); ?></a></li>
                <li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/journal/' ) ); ?>"><?php esc_html_e( 'Journal', 'aura-estates' ); ?></a></li>
            </ul>
        </div>

        <div class="site-footer__legal-col">
            <ul class="site-footer__list site-footer__list--inline">
                <li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'aura-estates' ); ?></a></li>
                <li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/terms-of-service/' ) ); ?>"><?php esc_html_e( 'Terms of Service', 'aura-estates' ); ?></a></li>
                <li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/cookie-policy/' ) ); ?>"><?php esc_html_e( 'Cookie Policy', 'aura-estates' ); ?></a></li>
                <li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/sustainability/' ) ); ?>"><?php esc_html_e( 'Sustainability', 'aura-estates' ); ?></a></li>
                <li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/careers/' ) ); ?>"><?php esc_html_e( 'Careers', 'aura-estates' ); ?></a></li>
            </ul>
            <p class="site-footer__legal">
                &copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php esc_html_e( 'Aura Estates. All rights reserved. Registered in England &amp; Wales.', 'aura-estates' ); ?>
            </p>
        </div>

    </div>
</footer>

<script>
    (function () {
        'use strict';

        // Sticky header background on scroll
        var header = document.getElementById('site-header');
        if (header) {
            var onScroll = function () {
                if (window.scrollY > 50) {
                    header.classList.add('is-scrolled');
                } else {
                    header.classList.remove('is-scrolled');
                }
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        }

        // Mobile navigation drawer
        var toggle = document.getElementById('nav-toggle');
        var drawer = document.getElementById('site-nav-drawer');
        if (toggle && drawer) {
            toggle.addEventListener('click', function () {
                var open = drawer.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }

        // Scroll reveal (progressive enhancement)
        var reveals = document.querySelectorAll('.reveal');
        if ('IntersectionObserver' in window && reveals.length) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-active');
                        io.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -100px 0px' });
            reveals.forEach(function (el) { io.observe(el); });
        } else {
            reveals.forEach(function (el) { el.classList.add('is-active'); });
        }
    })();
</script>

<?php wp_footer(); ?>
</body>
</html>
