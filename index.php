<?php

/**
 * Reservmall som ligger sist i mallhierarkin
 * Används bara om ingen annan mallfil passar
 */
get_header();
?>
<main id="main-content">
    <!-- Sidhuvud under headern med h1 endast utanför loopen -->
    <section class="page-header">
        <div class="container">
            <h1>
                <?php
                if (is_singular()) {
                    // Enskild sida eller inlägg
                    echo esc_html(get_the_title(get_queried_object_id()));
                } elseif (is_archive()) {
                    // Arkivsida, om det är kategorier
                    the_archive_title();
                } elseif (is_search()) {
                    // Sökresultat
                    echo esc_html('Sökresultat för: ' . get_search_query());
                } else {
                    // Alla övriga sidor
                    echo esc_html(get_bloginfo('name'));
                }
                ?>
            </h1>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <?php if (have_posts()) : ?>
                <?php
                // Loopar igenom innehållet som matchar sidförfrågan
                while (have_posts()) :
                    the_post();
                ?>
                    <article <?php post_class('entry-content'); ?>>
                        <?php if (is_singular()) : ?>
                            <!-- Om det är en enskild sida eller ett inlägg -->
                            <?php
                            // Visar eventuell utvald bild
                            if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('cykelnord-card', array('class' => 'rounded-img')); ?>
                            <?php endif; ?>
                            <?php
                            // Visar innehållet
                            the_content(); ?>
                        <?php else : ?>
                            <!-- Skriver ut rubrik som länk -->
                            <h2>
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <?php
                            // Visar utdrag från inlägg
                            the_excerpt(); ?>
                        <?php endif; ?>
                    </article>
                <?php endwhile; ?>

                <?php
                // Paginering om sidan har fler poster än som ryms, just nu max 6 inlägg/sida
                if (! is_singular()) {
                    the_posts_pagination(
                        array(
                            'prev_text'          => 'Föregående',
                            'next_text'          => 'Nästa',
                            'screen_reader_text' => 'Sidnavigering',
                        )
                    );
                }
                ?>
            <?php else : ?>
                <!-- Meddelande som visas om inget innehåll hittades -->
                <p>Det finns inget innehåll att visa här.</p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-secondary">Till startsidan</a>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php
get_footer();
