<?php

/**
 * Mall för alla enskilda nyhetsinlägg
 */
get_header();
?>
<main id="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();

            // Hämtar nyhetssidan för att länka i brödsmulorna
            $news_page_id = (int) get_option('page_for_posts');
            $news_url     = $news_page_id > 0 ? get_permalink($news_page_id) : home_url('/nyheter/');
    ?>
            <article <?php post_class('single-news'); ?>>
                <section class="page-header">
                    <div class="container">
                        <!-- Navigering för brödsmulor -->
                        <nav class="breadcrumbs" aria-label="Navigering för brödsmulor">
                            <ol>
                                <li>
                                    <a href="<?php echo esc_url(home_url('/')); ?>">Hem</a>
                                    <span class="breadcrumb-separator" aria-hidden="true">/</span>
                                </li>
                                <li>
                                    <a href="<?php echo esc_url($news_url); ?>">Nyheter</a>
                                    <span class="breadcrumb-separator" aria-hidden="true">/</span>
                                </li>
                                <li aria-current="page"><?php the_title(); ?></li>
                            </ol>
                        </nav>
                        <!-- Rubrik och metadata med datum för nyhetsinlägget -->
                        <div class="single-news-header">
                            <p class="eyebrow">Nyhet</p>
                            <h1><?php the_title(); ?></h1>
                            <p class="meta-text">
                                Publicerad
                                <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                                    <?php echo esc_html(get_the_date('j F Y')); ?>
                                </time>
                            </p>
                            <!-- Kategorier -->
                            <?php
                            $categories = get_the_category();
                            if (! empty($categories)) :
                            ?>
                                <div class="post-categories">
                                    <?php foreach ($categories as $category) : ?>
                                        <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="badge">
                                            <?php echo esc_html($category->name); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
                <!-- Nyhetsinnehållet med bild och text -->
                <section class="section">
                    <div class="container">
                        <div class="entry-content single-news-content">
                            <!-- Utvald bild  -->
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="single-news-image-wrap">
                                    <?php the_post_thumbnail('cykelnord-card', array('class' => 'rounded-img single-news-image')); ?>
                                </div>
                            <?php endif; ?>
                            <!-- Innehållet för nyhetsinlägget som administreras från wp-admin -->
                            <?php the_content(); ?>
                            <!-- Footer för nyhetsinlägget för att gå tillbaka till nyhetssidan -->
                            <div class="single-news-footer">
                                <a href="<?php echo esc_url($news_url); ?>" class="text-link">
                                    <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
                                    <span class="text-link-label">Alla nyheter</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </article>
    <?php
        endwhile;
    endif;
    ?>
</main>
<?php
get_footer();
