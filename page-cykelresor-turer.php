<?php

/**
 * Mall för själva översiktssidan till Cykelresor & turer.
 */
get_header();
?>
<main id="main-content">
    <?php
    // Loopar igenom innehållet på sidan Cykelresor & turer
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            // Hämtar ut id och titel för att kunna skriva ut i brödsmulorna och i rubriken
            $page_id    = get_the_ID();
            $page_title = (string) get_post_field('post_title', $page_id, 'raw');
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
                    <!-- Överskriften på sidan med ingress och rubrik -->
                    <div class="page-header-row">
                        <div>
                            <p class="eyebrow">Guidade resor</p>
                            <h1><?php echo esc_html($page_title); ?></h1>
                            <?php if (trim(get_the_content()) !== '') : ?>
                                <div class="entry-content">
                                    <?php the_content(); ?>
                                </div>
                            <?php else : ?>
                                <p>Följ med oss på guidade turer på gravel, MTB och landsväg genom små grupper med lokal guide och planerade rutter.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Listar alla publicerade cykelresor efter titeln i stigande ordning -->
            <section class="section">
                <div class="container">
                    <?php
                    $trips_query = new WP_Query(
                        array(
                            'post_type'      => 'cykelresa',
                            'post_status'    => 'publish',
                            'posts_per_page' => -1,
                            'orderby'        => array(
                                'menu_order' => 'ASC',
                                'title'      => 'ASC',
                            ),
                        )
                    );

                    if ($trips_query->have_posts()) :
                    ?>
                        <div class="grid-3">
                            <?php
                            while ($trips_query->have_posts()) :
                                // Hämtar in data om respektive cykelresa för att skriva ut i korten
                                $trips_query->the_post();
                                $trip_id        = get_the_ID();
                                $raw_trip_title = (string) get_post_field('post_title', $trip_id, 'raw');
                                $badge          = trim((string) get_post_meta($trip_id, 'badge', true));
                                $distance       = trim((string) get_post_meta($trip_id, 'distance', true));
                                $elevation      = trim((string) get_post_meta($trip_id, 'elevation', true));
                                $price          = trim((string) get_post_meta($trip_id, 'price', true));

                                $meta_parts = array();
                                // Tillger variablerna för att skriva ut längd och höjdskillnad i korten
                                if ($distance !== '') {
                                    $meta_parts[] = esc_html($distance);
                                }
                                if ($elevation !== '') {
                                    $meta_parts[] = esc_html($elevation);
                                }
                                // Excerpt hämtas för att skriva ut i korten
                                $excerpt = '';
                                if (has_excerpt()) {
                                    $excerpt = html_entity_decode(wp_strip_all_tags(get_the_excerpt()), ENT_QUOTES, 'UTF-8');
                                }
                            ?>
                                <article <?php post_class('card'); ?>>
                                    <!-- Bild för turen -->
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('cykelnord-card'); ?>
                                    <?php endif; ?>

                                    <div class="card-body">
                                        <!-- Vilken kategori turen är -->
                                        <?php if ($badge !== '') : ?>
                                            <span class="badge"><?php echo esc_html($badge); ?></span>
                                        <?php endif; ?>
                                        <!-- Rubrik-->
                                        <h2><?php echo esc_html($raw_trip_title); ?></h2>
                                        <!-- Längd på tur samt höjdskillnaden -->
                                        <?php if (! empty($meta_parts)) : ?>
                                            <p class="meta-text"><?php echo implode(' &middot; ', $meta_parts); ?></p>
                                        <?php endif; ?>
                                        <!-- Excerpt -->
                                        <?php if ($excerpt !== '') : ?>
                                            <p><?php echo esc_html($excerpt); ?></p>
                                        <?php endif; ?>
                                        <!-- Skriver ut pris och knapp för att läsa mer -->
                                        <div class="card-footer">
                                            <?php if ($price !== '') : ?>
                                                <span class="card-price"><?php echo esc_html($price); ?></span>
                                            <?php endif; ?>
                                            <!-- Läs mer-knapp -->
                                            <a href="<?php the_permalink(); ?>" class="btn btn-primary" aria-label="<?php echo esc_attr('Läs mer om ' . $raw_trip_title); ?>">
                                                Läs mer
                                                <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            <?php
                            endwhile;
                            wp_reset_postdata();
                            ?>
                        </div>
                        <!-- Om inga cykelresor är publicerade, skrivs en alternativ text ut -->
                    <?php else : ?>
                        <p>Inga cykelresor är publicerade just nu.</p>
                    <?php endif; ?>
                </div>
            </section>
    <?php
        endwhile;
    endif;
    ?>
</main>
<?php
get_footer();
