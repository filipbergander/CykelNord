<?php

/**
 * Mall för sidan till alla nyhetsinlägg
 */
get_header();

// Id för inläggssidan 
$posts_page_id = (int) get_option('page_for_posts');

// Sidans rubrik som hämtas från wp-admin, annars visas "Nyheter" som standard
$news_heading  = $posts_page_id > 0
    ? (string) get_post_field('post_title', $posts_page_id, 'raw')
    : 'Nyheter';
// Introtexten som tom så att variablen alltid finns, men hämtas dynamiskt från wp-admin
$news_intro    = '';

// Hämtar innehållet, om det finns poster, på nyhetssidan
if ($posts_page_id > 0) {
    $raw_intro = (string) get_post_field('post_content', $posts_page_id);
    if (trim($raw_intro) !== '') {
        $news_intro = $raw_intro;
    }
}
?>
<main id="main-content">
    <section class="page-header">
        <div class="container">
            <!-- Navigering för brödsmulor -->
            <nav class="breadcrumbs" aria-label="Navigering för brödsmulor">
                <ol>
                    <li>
                        <a href="<?php echo esc_url(home_url('/')); ?>">Hem</a>
                        <span class="breadcrumb-separator" aria-hidden="true">/</span>
                    </li>
                    <li aria-current="page"><?php echo esc_html($news_heading); ?></li>
                </ol>
            </nav>
            <!-- Sidans rubrik och introtext -->
            <div class="page-header-row">
                <div>
                    <p class="eyebrow">Från CykelNord</p>
                    <h1><?php echo esc_html($news_heading); ?></h1>
                    <p>Guider, packtips och nyheter från våra turer och mekarkurser i Sundsvall.</p>
                </div>
                <?php if ($news_intro !== '') : ?>
                    <!-- Knapp för att skrolla ned till mer information -->
                    <a href="#om-nyheter" class="btn btn-secondary page-jump-link">
                        Läs mer
                        <span class="material-symbols-outlined icon" aria-hidden="true">arrow_downward</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <!-- Skriver ut respektive nyhetsinlägg med utdrag som nyhetskort -->
    <section class="section">
        <div class="container">
            <?php if (have_posts()) : ?>
                <div class="grid-3">
                    <?php
                    while (have_posts()) :
                        the_post();
                        $raw_title = (string) get_post_field('post_title', get_the_ID(), 'raw');
                        $excerpt   = get_the_excerpt();
                        if (! has_excerpt()) {
                            $excerpt = wp_trim_words($excerpt, 18, '...');
                        }
                        $excerpt = wp_strip_all_tags(html_entity_decode($excerpt, ENT_QUOTES, 'UTF-8'));
                    ?>
                        <!-- Respektive nyhetsinlägg med bild -->
                        <article <?php post_class('card'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('cykelnord-card'); ?>
                            <?php endif; ?>
                            <div class="card-body">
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
                                <!-- Datum -->
                                <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>" class="meta-text">
                                    <?php echo esc_html(get_the_date('j F Y')); ?>
                                </time>
                                <!-- Titel och excerpt -->
                                <h2><?php echo esc_html($raw_title); ?></h2>
                                <p><?php echo esc_html($excerpt); ?></p>
                                <!-- Länk till hela inlägget -->
                                <a href="<?php the_permalink(); ?>" class="btn btn-secondary" aria-label="<?php echo esc_attr('Läs mer om ' . $raw_title); ?>">
                                    Läs mer
                                    <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <!-- Paginering av nyhetsposter, om det finns många över 6 -->
                <?php
                the_posts_pagination(
                    array(
                        'mid_size'           => 1,
                        'prev_text'          => 'Föregående',
                        'next_text'          => 'Nästa',
                        'screen_reader_text' => 'Sidnavigering för nyheter',
                    )
                );
                ?>
            <?php else : ?>
                <p>Det finns inga nyheter publicerade ännu.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php if ($news_intro !== '') : ?>
        <!-- Redaktionell text och SEO-innehåll från blockredigeraren i wp-admin -->
        <section id="om-nyheter" class="section section-surface">
            <div class="container">
                <div class="entry-content">
                    <?php echo apply_filters('the_content', $news_intro); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php
get_footer();