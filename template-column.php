<?php
/**
 * Template Name: Kolumn med bild överst
 */
get_header();
?>
<main id="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            // Hämtar sidans ID, titel, den utvalda bilden och eventuell eyebrow
            $page_id    = get_the_ID();
            $page_title = (string) get_post_field('post_title', $page_id, 'raw');
            $has_image  = has_post_thumbnail($page_id);
            $eyebrow    = trim((string) get_post_meta($page_id, 'eyebrow', true));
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
                            <?php endif; ?>
                            <h1><?php echo esc_html($page_title); ?></h1>
                        </div>
                    </div>
                </div>
            </section>
            <section class="section">
                <div class="container page-stacked">
                    <!-- Utvald bild överst i full bredd -->
                    <?php if ($has_image) : ?>
                        <div class="page-image-wide-wrap">
                            <?php the_post_thumbnail('large', array('class' => 'rounded-img page-image-wide')); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Sidans innehåll med läsvänlig radlängd -->
                    <div class="entry-content page-stacked-content">
                        <?php the_content(); ?>
                    </div>
                </div>
            </section>
    <?php
        endwhile;
    endif;
    ?>
</main>
<?php
get_footer();