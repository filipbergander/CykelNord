<?php

/**
 * Standardmall för undersidor
 */
get_header();
?>
<main>
    <div class="container">
        <!-- Loopar -->
        <?php if (have_posts()) : ?>
            <?php
            while (have_posts()) :
                the_post();
            ?>
                <!-- Omformar med article-element samt id och klass-->
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <!-- Skriver ut titel och innehåll -->
                    <h1><?php the_title(); ?></h1>
                    <div class="section">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</main>
            <!-- Skriver ut sidfoten -->
<?php
get_footer();
