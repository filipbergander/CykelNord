<?php

/**
 * Template Name: Sida med juridisk information och policy samt villkor
 * Varje undersida för villkoren använder denna mall
 */
get_header();
?>
<main>
    <div class="section">
        <div class="container">
            <?php
            while (have_posts()) :
                the_post();
            ?>
            <!-- Klasser och id för article-elementet -->
                <article id="post-<?php the_ID(); ?>" <?php post_class('legal-content'); ?>>
            <!-- Skriver ut information samt titeln -->
                    <p class="eyebrow">Information</p>
                    <h1><?php the_title(); ?></h1>
                    <!-- Hämtar in datum från när sidan senast uppdaterades -->
                    <p class="legal-updated">
                        Senast uppdaterad:
                        <time datetime="<?php echo esc_attr(get_the_modified_date('Y-m-d')); ?>">
                            <?php echo esc_html(get_the_modified_date('j F Y')); ?>
                        </time>
                    </p>
                    <!-- Skriver ut innehållet på sidan -->
                    <?php the_content(); ?>
                </article>
            <?php endwhile; ?>
        </div>
    </div>
</main>
            <!-- Skriver ut sidfoten -->
<?php
get_footer();
