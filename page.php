<?php

/**
 * Standardmall för undersidor
 */
get_header();
?>
<main>
     <?php if (have_posts()) : ?>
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
                        <a href="index.html">Hem</a>
                        <span class="breadcrumb-separator" aria-hidden="true">/</span>
                    </li>
                    <li aria-current="page"></li>
                </ol>
            </nav>
            <p class="eyebrow">Om oss</p>
             <h1><?php the_title(); ?></h1>
                    <div class="section">
                    <?php the_content(); ?>
                </div>
        </div>
    </section>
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
        <?php endwhile; ?>
    <?php endif; ?>
    </div>
</main>
<!-- Skriver ut sidfoten -->
<?php
get_footer();
