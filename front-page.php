<?php
/*
Startsidan
 */

get_header();

$theme_uri = get_template_directory_uri();
?>
<main id="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            // Alla anpassade fält på startsidan, går även att skriva dynamiskt genom custom-fields i wp-admin annars default-värde likt nedan
            $page_id                 = get_the_ID();
            $hero_heading            = get_post_meta($page_id, 'hero_heading', true) ?: 'Cykelresor och cykelturer i Sverige och Europa';
            $hero_text               = get_post_meta($page_id, 'hero_text', true) ?: 'Upptäck guidade turer på landsväg, gravel och MTB eller lär dig serva din egen cykel i vår mekarskola.';
            $about_heading           = get_post_meta($page_id, 'about_heading', true) ?: 'Fler fina dagar i sadeln';
            $about_text              = get_post_meta($page_id, 'about_content', true) ?: 'Vi erbjuder guidade cykelresor, cykelturer och inspiration för cyklister i Sverige och Europa. Oavsett om du är nybörjare eller erfaren cyklist, har vi något för dig. Upptäck nya miljöer och äventyr på två hjul!';
            $about_eyebrow            = get_post_meta($page_id, 'about_eyebrow', true) ?: 'Om CykelNord';
            $trips_eyebrow           = get_post_meta($page_id, 'trips_eyebrow', true) ?: 'Våra guidade turer';
            $trips_heading           = get_post_meta($page_id, 'trips_heading', true) ?: 'Utvalda cykelresor';
            $trips_intro             = get_post_meta($page_id, 'trips_intro', true) ?: 'Tre sätt att upptäcka nya vägar: gravel, MTB och landsväg.';
            $workshops_eyebrow       = get_post_meta($page_id, 'workshops_eyebrow', true) ?: 'Mekarskola';
            $workshops_heading       = get_post_meta($page_id, 'workshops_heading', true) ?: 'Meka själv, cykla mer';
            $workshops_text          = get_post_meta($page_id, 'workshops_text', true) ?: 'Lär dig byta slang, justera växlar och ta hand om din cykel. Vi går igenom ett moment i taget, och du får öva på din egen cykel.';
            $workshops_dates_heading = get_post_meta($page_id, 'workshops_dates_heading', true) ?: ('Kommande datum ' . wp_date('Y'));
    ?>
            <!-- Hero med bild och texten ovanpå -->
            <section class="hero">
                <picture class="hero-picture">
                    <?php
                    $header_image = get_header_image();
                    if ($header_image) :
                        $header = get_custom_header();
                    ?>
                        <!-- Skriver ut dynamisk header-bild om det lagts till i wp-admin -->
                        <img
                            src="<?php echo esc_url($header_image); ?>"
                            alt="Cyklister på en skogsväg i Sverige"
                            <?php if (! empty($header->width) && ! empty($header->height)) : ?>
                            width="<?php echo esc_attr($header->width); ?>"
                            height="<?php echo esc_attr($header->height); ?>"
                            <?php endif; ?>
                            fetchpriority="high"
                            loading="eager">
                        <!-- Om ingen bild valts så används standardbilden, som är sommar -->
                    <?php else : ?>
                        <source media="(max-width: 767px)" srcset="<?php echo esc_url($theme_uri . '/images/hero/hero-mobile.webp'); ?>" type="image/webp">
                        <source media="(max-width: 767px)" srcset="<?php echo esc_url($theme_uri . '/images/hero/hero-mobile.jpg'); ?>" type="image/jpeg">
                        <source srcset="<?php echo esc_url($theme_uri . '/images/hero/hero-desktop.webp'); ?>" type="image/webp">
                        <img
                            src="<?php echo esc_url($theme_uri . '/images/hero/hero-desktop.jpg'); ?>"
                            alt="Cyklister på en skogsväg i Sverige"
                            width="1920"
                            height="951"
                            fetchpriority="high"
                            loading="eager">
                    <?php endif; ?>
                </picture>
                <!-- Texten med h1 som ligger ovanpå bilden, samt cta-knapp -->
                <div class="container hero-content">
                    <div class="hero-text">
                        <h1><?php echo esc_html($hero_heading); ?></h1>
                        <p><?php echo esc_html($hero_text); ?></p>
                        <a href="<?php echo esc_url(home_url('/cykelresor-turer/')); ?>" class="btn btn-primary">
                            Utforska våra resor
                            <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </section>
            <!-- Intro till företaget -->
            <section class="section about-intro">
                <div class="container grid-2">
                    <div>
                        <p class="eyebrow"><?php echo esc_html($about_eyebrow); ?></p>
                        <h2><?php echo esc_html($about_heading); ?></h2>
                        <p><?php echo esc_html($about_text); ?></p>
                        <a href="<?php echo esc_url(home_url('/om-oss/')); ?>" class="text-link">
                            <span class="text-link-label">Läs mer om CykelNord</span>
                            <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', array('class' => 'rounded-img')); ?>
                    <?php else : ?>
                        <img
                            src="<?php echo esc_url($theme_uri . '/images/intro/intro-image.jpg'); ?>"
                            alt="Två cyklister på en landsväg med kossor i bakgrunden"
                            width="800"
                            height="600"
                            class="rounded-img">
                    <?php endif; ?>
                </div>
            </section>
            <!-- Utvalda resor -->
            <section class="section section-surface">
                <div class="container">
                    <p class="eyebrow"><?php echo esc_html($trips_eyebrow); ?></p>
                    <h2><?php echo esc_html($trips_heading); ?></h2>
                    <p><?php echo esc_html($trips_intro); ?></p>
                    <!-- Respektive resa/tur -->
                    <div class="grid-3 section-cards">
                        <article class="card">
                            <img src="<?php echo esc_url($theme_uri . '/images/trips/gravel-trip.jpg'); ?>" alt="Gravelcyklist på skogsväg" width="800" height="600" loading="lazy">
                            <div class="card-body">
                                <span class="badge">Gravel</span>
                                <h3>Graveläventyr</h3>
                                <p class="meta-text">65 km &middot; 480 hm</p>
                                <div class="card-footer">
                                    <span class="card-price">995 kr</span>
                                    <a href="<?php echo esc_url(home_url('/cykelresor-turer/')); ?>" class="btn btn-primary" aria-label="Se resan: Graveläventyr">
                                        Se resan
                                        <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                        <!-- Respektive resa/tur -->
                        <article class="card">
                            <img src="<?php echo esc_url($theme_uri . '/images/trips/mtb-trip.jpg'); ?>" alt="MTB-cyklist på stig" width="800" height="600" loading="lazy">
                            <div class="card-body">
                                <span class="badge">MTB</span>
                                <h3>Stigarna i Åre</h3>
                                <p class="meta-text">38 km &middot; 900 hm</p>
                                <div class="card-footer">
                                    <span class="card-price">1 295 kr</span>
                                    <a href="<?php echo esc_url(home_url('/cykelresor-turer/')); ?>" class="btn btn-primary" aria-label="Se resan: Stigarna i Åre">
                                        Se resan
                                        <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                        <!-- Respektive resa/tur -->
                        <article class="card">
                            <img src="<?php echo esc_url($theme_uri . '/images/trips/road-trip.jpg'); ?>" alt="Landsvägscyklister på väg" width="800" height="600" loading="lazy">
                            <div class="card-body">
                                <span class="badge">Landsväg</span>
                                <h3>Alnö runt</h3>
                                <p class="meta-text">60 km &middot; 400 hm</p>
                                <div class="card-footer">
                                    <span class="card-price">890 kr</span>
                                    <a href="<?php echo esc_url(home_url('/cykelresor-turer/')); ?>" class="btn btn-primary" aria-label="Se resan: Alnö runt">
                                        Se resan
                                        <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                    <!-- För att gå till alla resor och turer -->
                    <a href="<?php echo esc_url(home_url('/cykelresor-turer/')); ?>" class="btn btn-secondary">
                        Alla cykelresor &amp; turer
                        <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </section>
            <!-- Mekarskolan och kommande datum -->
            <section class="section section-dark">
                <div class="container workshop-layout">
                    <div>
                        <p class="eyebrow"><?php echo esc_html($workshops_eyebrow); ?></p>
                        <h2><?php echo esc_html($workshops_heading); ?></h2>
                        <p class="workshop-text"><?php echo esc_html($workshops_text); ?></p>
                        <a href="<?php echo esc_url(home_url('/mekarskola/')); ?>" class="btn btn-primary">
                            Utforska mekarskolan
                            <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                    <!-- Kommande datum -->
                    <div class="workshop-dates">
                        <h3><?php echo esc_html($workshops_dates_heading); ?></h3>
                        <ul class="date-list">
                            <li class="date-item">
                                <time datetime="2026-06-15">15 juni</time>
                                <h4>Lär dig meka med en Gravelcykel</h4>
                                <p class="meta-text">6 platser kvar</p>
                            </li>
                            <li class="date-item">
                                <time datetime="2026-06-22">22 juni</time>
                                <h4>Laga punktering</h4>
                                <p class="meta-text">Begränsat antal platser</p>
                            </li>
                            <li class="date-item">
                                <time datetime="2026-06-29">29 juni</time>
                                <h4>Växlar &amp; bromsar</h4>
                                <p class="meta-text">Begränsat antal platser</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>
            <!-- Nyheter som hämtar in de tre senaste inläggen -->
            <section class="section">
                <div class="container">
                    <p class="eyebrow">Från CykelNord</p>
                    <h2>Nyheter</h2>
                    <div class="grid-3 section-cards">
                        <?php
                        $latest_news = new WP_Query(
                            array(
                                'post_type'           => 'post',
                                'posts_per_page'      => 3,
                                'post_status'         => 'publish',
                                'ignore_sticky_posts' => true,
                            )
                        );

                        if ($latest_news->have_posts()) :
                            while ($latest_news->have_posts()) :
                                $latest_news->the_post();
                        ?>
                                <!-- Skriver ut bilderna med lazy loading -->
                                <article class="card">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('medium_large', array('loading' => 'lazy')); ?>
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>" class="meta-text">
                                            <?php echo esc_html(get_the_date('j F Y')); ?>
                                        </time>
                                        <h3><?php the_title(); ?></h3>
                                        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 18, '...')); ?></p>
                                        <a href="<?php the_permalink(); ?>" class="btn btn-secondary" aria-label="<?php echo esc_attr('Läs mer om ' . get_the_title()); ?>">
                                            Läs mer
                                            <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                                        </a>
                                    </div>
                                </article>
                            <?php
                            endwhile;
                            wp_reset_postdata();
                        // Om inga nyheter finns publicerade visas denna text
                        else :
                            ?>
                            <p>Inga nyheter har publicerats.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
    <?php
        endwhile;
    endif;
    ?>
</main>
<?php get_footer(); ?>