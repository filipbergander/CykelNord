<?php

/**
 * Standardmall för undersidor
 */
get_header();
?>
<main>
     <?php
     if (have_posts()) : ?>
        <?php
        while (have_posts()) :
            the_post();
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
                <li aria-current="page"><?php echo esc_html(the_title()); ?></li>
                </ol>
            </nav>
            <p class="eyebrow">Om oss</p>
             <h1><?php the_title(); ?></h1>
                    <div class="section">
                    <?php the_content(); ?>
                </div>
        </div>
    </section>
            <?php endwhile; ?>
    <?php endif; ?>
    <!-- Loopar -->
            <!-- Omformar med article-element samt id och klass-->
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <p class="eyebrow">Undersida</p>
                <!-- Skriver ut titel och innehåll -->
                <h1><?php the_title(); ?></h1>
                <div class="section">
                    <?php the_content(); ?>
                </div>
            </article>
    </div>
</main>
<!-- Skriver ut sidfoten -->
<?php
get_footer();
