<?php

/**
 * Sidfot för cykelnord
 */

/* Hämtar kontaktuppgifterna från kontaktsidan för att kunna visa dem i sidfoten, ändras kontaktuppgifterna på kontaktsidan så ändras de även i sidfoten
 Slipper behöva ändra kontaktuppgifterna på flera ställen */
$contact_page  = get_page_by_path('kontakt');
$contact_id    = $contact_page ? $contact_page->ID : 0;

// Använder variabler till kontaktuppgifterna vilka hämtas från kontaktsidan, har inga angetts finns defaultvärden i koden nedan
$footer_email  = ($contact_id ? trim((string) get_post_meta($contact_id, 'contact_email', true)) : '') ?: 'info@cykelnord.se';
$footer_phone  = ($contact_id ? trim((string) get_post_meta($contact_id, 'contact_phone', true)) : '') ?: '0771-23 45 67';
$phone_href    = preg_replace('/[^0-9+]/', '', $footer_phone);

?>
<!-- Sidfoten -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid footer-top">
            <section class="footer-section">
                <h2>CykelNord<span class="footer-span" aria-hidden="true">.</span></h2>
                <p>Guidade cykelresor, turer och mekarskola i Sverige.</p>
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
            <!-- Kontaktuppgifterna, dynamiska och hämtas via kontaktsidans anpassade fält i adminpanelen -->
            <section class="footer-section">
                <h2>Kontakt</h2>
                <address class="footer-contact">
                    <p>E-post: <a href="<?php echo esc_url('mailto:' . $footer_email); ?>" aria-label="<?php echo esc_attr('E-post: ' . $footer_email); ?>"><?php echo esc_html($footer_email); ?></a></p>
                    <p>Telefon: <a href="<?php echo esc_url('tel:' . $phone_href); ?>" aria-label="<?php echo esc_attr('Telefon: ' . $footer_phone); ?>"><?php echo esc_html($footer_phone); ?></a></p>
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