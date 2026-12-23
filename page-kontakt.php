<?php

/**
 * Mall för kontaktsidan
 */
get_header();
?>
<main id="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            // Variabler för att hämta ut kontaktuppgifterna från wp-admin genom custom fields, eller använda de defaultvärden som finns i koden nedan
            $page_id         = get_the_ID();
            $page_title      = (string) get_post_field('post_title', $page_id, 'raw');
            $intro_content   = (string) get_post_field('post_content', $page_id);
            $contact_phone   = trim((string) get_post_meta($page_id, 'contact_phone', true)) ?: '0771-23 45 67';
            $contact_email   = trim((string) get_post_meta($page_id, 'contact_email', true)) ?: 'info@cykelnord.se';
            $contact_address = trim((string) get_post_meta($page_id, 'contact_address', true)) ?: 'Verkstadsgatan 12, 852 50 Sundsvall';
            $phone_href      = preg_replace('/[^0-9+]/', '', $contact_phone);
            $form_shortcode  = trim((string) get_post_meta($page_id, 'contact_form_shortcode', true));

            // Kontaktformuläret via contact form 7 på kontaktsidan
            if ($form_shortcode === '') {
                $form_shortcode = '[contact-form-7 id="c3fa252" title="Kontaktformulär" html_class="contact-form"]';
            }
    ?>
            <!-- Kontaktsidans sidhuvud med brödsmulor, rubrik och introtext som kan anpassas i wp-admin -->
            <section class="page-header">
                <div class="container">
                    <!-- Navigering för brödsmulor -->
                    <nav class="breadcrumbs" aria-label="Navigering för brödsmulor">
                        <ol>
                            <li>
                                <a href="<?php echo esc_url(home_url('/')); ?>">Hem</a>
                                <span class="breadcrumb-separator" aria-hidden="true">/</span>
                            </li>
                            <li aria-current="page"><?php echo esc_html($page_title); ?></li>
                        </ol>
                    </nav>
                    <!-- Huvudrubriken för sidan -->
                    <p class="eyebrow">Hör av dig</p>
                    <h1><?php echo esc_html($page_title); ?></h1>
                    <p>Har du frågor om en cykelresa, vill boka plats på mekarskolan eller önskar ett eget upplägg?</p>
                </div>
            </section>
            <!-- Kontaktuppgifter + kontaktformulär -->
            <section class="section">
                <div class="container grid-2 contact-layout">
                    <!-- Kontaktuppgifterna till vänster -->
                    <div class="contact-info">
                        <h2>Kontaktuppgifter</h2>
                        <p>Vi svarar vanligtvis inom en vardag på mejl och telefon.</p>
                        <address class="contact-details">
                            <!-- Telefon, via anpassade fält på wp-admin eller defaultvärden -->
                            <div class="contact-item">
                                <span class="eyebrow">Telefon</span>
                                <a href="<?php echo esc_url('tel:' . $phone_href); ?>" aria-label="<?php echo esc_attr('Telefon: ' . $contact_phone); ?>" class="text-link"><?php echo esc_html($contact_phone); ?></a>
                            </div>
                            <!-- E-posten, via anpassade fält på wp-admin eller defaultvärden -->
                            <div class="contact-item">
                                <span class="eyebrow">E-post</span>
                                <a href="<?php echo esc_url('mailto:' . $contact_email); ?>" aria-label="<?php echo esc_attr('E-post: ' . $contact_email); ?>" class="text-link"><?php echo esc_html($contact_email); ?></a>
                            </div>
                            <!-- Adress, via anpassade fält på wp-admin eller defaultvärden -->
                            <div class="contact-item">
                                <span class="eyebrow">Verkstad &amp; startpunkt</span>
                                <p><?php echo esc_html($contact_address); ?></p>
                            </div>
                        </address>
                    </div>
                    <!-- Kontaktformuläret till höger genom contact form 7 -->
                    <div class="card contact-card">
                        <div class="card-body">
                            <h2>Skicka ett meddelande</h2>
                            <?php
                            // Om contact form 7 är installerat, skriv ut formuläret via shortcode, annars visa ett meddelande om att formuläret inte är tillgängligt just nu
                            if (shortcode_exists('contact-form-7')) {
                                echo apply_shortcodes($form_shortcode);
                            } else {
                                echo '<p>Kontaktformuläret är just nu inte tillgängligt. Hör gärna av dig via e-post eller telefon i stället.</p>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </section>
            <?php if (trim(wp_strip_all_tags($intro_content)) !== '') : ?>
                <!-- Eventuellt innehåll som administreras från wp-admin -->
                <section class="section section-surface">
                    <div class="container">
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
    <?php
        endwhile;
    endif;
    ?>
</main>
<?php
get_footer();
