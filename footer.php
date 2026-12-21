<?php

/**
 * Sidfot för cykelnord
 */
?>
<!-- Sidfoten -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid footer-top">
            <section class="footer-section">
                <h2>CykelNord<span class="footer-span" aria-hidden="true">.</span></h2>
                <p>Guidade cykelresor, turer och mekarskola i Sverige och Europa.</p>
            </section>
            <!-- Länkar till Utforska -->
            <section class="footer-section">
                <h2 id="footer-explore">Utforska</h2>
                <!-- Namngav den till footer-explore för länkarna under Utforska -->
                <?php if (has_nav_menu('footer-explore')) : ?>
                    <nav class="footer-nav" aria-labelledby="footer-explore">
                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'footer-explore',
                                'container'      => false,
                                'items_wrap'     => '<ul>%3$s</ul>',
                                'depth'          => 1,
                                'fallback_cb'    => false,
                            )
                        );
                        ?>
                    </nav>
                <?php endif; ?>
            </section>
            <!-- Länkar till villkor -->
            <section class="footer-section">
                <h2 id="footer-terms">Villkor</h2>
                <!-- Namngav den till footer-terms för länkarna under Villkor -->
                <?php if (has_nav_menu('footer-terms')) : ?>
                    <nav class="footer-nav" aria-labelledby="footer-terms">
                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'footer-terms',
                                'container'      => false,
                                'items_wrap'     => '<ul>%3$s</ul>',
                                'depth'          => 1,
                                'fallback_cb'    => false,
                            )
                        );
                        ?>
                    </nav>
                <?php endif; ?>
            </section>
            <!-- Kontaktuppgifterna -->
            <section class="footer-section">
                <h2>Kontakt</h2>
                <address class="footer-contact">
                    <p>E-post: <a href="mailto:info@cykelnord.se" aria-label="E-post: info@cykelnord.se">info@cykelnord.se</a></p>
                    <p>Telefon: <a href="tel:+46771234567" aria-label="Telefon: 0771-23 45 67">0771-23 45 67</a></p>
                </address>
            </section>
        </div>
        <!-- Copyright med nuvarande år samt cykelnord -->
        <div class="footer-bottom">
            <p>&copy; <?php echo esc_html(wp_date('Y')); ?> CykelNord.</p>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>

</html>