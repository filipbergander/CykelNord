<?php

/**
 * Template Name: Bild till vänster och textinnehåll till höger
 */
get_header();
?>
<main id="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            // Hämtar sidans ID, titel i råformat och om en utvald bild är vald
            $page_id    = get_the_ID();
            $page_title = (string) get_post_field('post_title', $page_id, 'raw');
            $has_image  = has_post_thumbnail($page_id);
            $eyebrow = trim((string) get_post_meta($page_id, 'eyebrow', true));
    ?>
            <section class="page-header">
                <div class="container">
                    <!-- Navigering för brödsmulor -->
                    <nav class="breadcrumbs" aria-label="Navigering för brödsmulor">
                        <ol>
                            <li>
                                <a href="<?php echo esc_url(home_url('/')); ?>">Hem</a>
                                <span class="breadcrumb-separator" aria-hidden="true">/</span>
                            </li>
                            <!-- Nuvarande sida -->
                            <li aria-current="page"><?php echo esc_html($page_title); ?></li>
                        </ol>
                    </nav>
                    <!-- Sidhuvudet med rubrik -->
                    <div class="page-header-row">
                        <div>
                            <!-- Dynamiska ögonbryn från anpassade fält -->
                            <?php if ($eyebrow !== '') : ?>
                                <p class="eyebrow"><?php echo esc_html($eyebrow); ?></p>
                                <!-- Om inget angetts för "eyebrow" i anpassade fält visas bara CykelNord -->
                            <?php else : ?>
                                <p class="eyebrow">CykelNord</p>
                            <?php endif; ?>
                            <h1><?php echo esc_html($page_title); ?></h1>
                        </div>
                    </div>
                </div>
            </section>
            <section class="section">
                <!-- Lägger till grid-2 om det finns en utvald bild på sidan -->
                <div class="container<?php echo $has_image ? ' grid-2 page-split' : ''; ?>">
                    <!-- Utvald bild till vänster-->
                    <?php if ($has_image) : ?>
                        <div class="page-image-wrap">
                            <?php the_post_thumbnail('cykelnord-card', array('class' => 'rounded-img page-image')); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Textinnehållet på högra sidan om bilden -->
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                </div>
            </section>
    <?php
        endwhile;
    endif;
    ?>
</main>
<!-- Skriver ut sidfoten -->
<?php
get_footer();
