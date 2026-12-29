<?php
/*
Startsidan
 */

get_header();

// Hämtar valt säsongstema och bildinformationen
$theme_uri = get_template_directory_uri();
$season  = get_theme_mod('cn_season', 'vinter');
$hero_id = (int) get_theme_mod('sommar' === $season ? 'cn_hero_sommar' : 'cn_hero_vinter', 0);
?>
<main id="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            // Alla anpassade fält på startsidan, går även att skriva dynamiskt genom custom-fields i wp-admin annars default-värde likt nedan
            $page_id                 = get_the_ID();
            $hero_heading            = get_post_meta($page_id, 'hero_heading', true) ?: 'Cykelresor och cykelturer i Sverige';
            $hero_text               = get_post_meta($page_id, 'hero_text', true) ?: 'Upptäck guidade turer på landsväg, gravel och MTB eller lär dig serva din egen cykel i vår mekarskola.';
            $about_heading           = get_post_meta($page_id, 'about_heading', true) ?: 'Fler fina dagar i sadeln';
            $about_text              = get_post_meta($page_id, 'about_content', true) ?: 'Vi erbjuder guidade cykelresor, cykelturer och inspiration för cyklister i Sverige. Oavsett om du är nybörjare eller erfaren cyklist, har vi något för dig. Upptäck nya miljöer och äventyr på två hjul!';
            $about_eyebrow            = get_post_meta($page_id, 'about_eyebrow', true) ?: 'Om CykelNord';
            $trips_eyebrow           = get_post_meta($page_id, 'trips_eyebrow', true) ?: 'Våra guidade turer';
            $trips_heading           = get_post_meta($page_id, 'trips_heading', true) ?: 'Utvalda cykelresor';
            $trips_intro             = get_post_meta($page_id, 'trips_intro', true) ?: 'Tre sätt att upptäcka nya vägar: gravel, MTB och landsväg.';
            $workshops_eyebrow       = get_post_meta($page_id, 'workshops_eyebrow', true) ?: 'Mekarskola';
            $workshops_heading       = get_post_meta($page_id, 'workshops_heading', true) ?: 'Meka själv, cykla mer';
            $workshops_text          = get_post_meta($page_id, 'workshops_text', true) ?: 'Lär dig byta slang, justera växlar och ta hand om din cykel. Vi går igenom ett moment i taget, och du får öva på din egen cykel.';
            // Skriver ut kommande datum med året dynamiskt, om inget annat lagts till i custom-fields på wp-admin
            $workshops_dates_heading = get_post_meta($page_id, 'workshops_dates_heading', true) ?: ('Kommande datum ' . wp_date('Y'));
    ?>
            <!-- Hero med bild och texten ovanpå -->
            <section class="hero">
                <picture class="hero-picture">
                    <?php
                    // Den valda temabilden för sommaren eller vintern skrivs ut i första hand
                    if ($hero_id > 0) :
                        echo wp_get_attachment_image(
                            $hero_id,
                            'full',
                            false,
                            array(
                                'class'         => 'hero-image',
                                'sizes'         => '100vw',
                                'loading'       => 'eager',
                                'fetchpriority' => 'high',
                            )
                        );
                    // Om ingen säsongsbild är vald men en generell headerbild är vald i mediabiblioteket
                    elseif (get_header_image()) :
                        $header_image = get_header_image();
                        $header       = get_custom_header();
                    ?>
                        <img
                            src="<?php echo esc_url($header_image); ?>"
                            alt="Cyklister på en skogsväg i Sverige"
                            <?php if (! empty($header->width) && ! empty($header->height)) : ?>
                            width="<?php echo esc_attr($header->width); ?>"
                            height="<?php echo esc_attr($header->height); ?>"
                            <?php endif; ?>
                            fetchpriority="high"
                            loading="eager">
                    <?php
                    // Reserverad fallback hårdkodad bild
                    else :
                    ?>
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
            <!-- Widget under hero med eventuell information, går att justera i adminpanelen -->
            <?php if (get_theme_mod('cykelnord_show_home_notice', true) && is_active_sidebar('home-notice')) : ?>
                <section class="section section-surface home-notice" aria-label="Aktuell information">
                    <div class="container">
                        <?php dynamic_sidebar('home-notice'); ?>
                    </div>
                </section>
            <?php endif; ?>
            <!-- Intro till företaget -->
            <section class="section about-intro">
                <div class="container grid-2">
                    <div>
                        <p class="eyebrow"><?php echo esc_html($about_eyebrow); ?></p>
                        <h2><?php echo esc_html($about_heading); ?></h2>
                        <?php echo wpautop(esc_html($about_text)); ?>
                        <a href="<?php echo esc_url(home_url('/om-oss/')); ?>" class="text-link">
                            <span class="text-link-label">Läs mer om CykelNord</span>
                            <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('cykelnord-card', array('loading' => 'lazy')); ?>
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
                    <!-- Utvalda cykelresor som lagts till via adminpanelen -->
                    <?php
                    // Antalet poster av publicerade cykelresor
                    $trip_counts         = wp_count_posts('cykelresa');
                    $has_published_trips = isset($trip_counts->publish) && (int) $trip_counts->publish > 0;
                    // Loopar igenom och visar de tre senast publicerade resorna
                    $featured_trips = new WP_Query(
                        array(
                            'post_type'      => 'cykelresa',
                            'post_status'    => 'publish',
                            'posts_per_page' => 3,
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                            'meta_query'     => array(
                                array(
                                    'key'   => 'featured',
                                    'value' => '1',
                                ),
                            ),
                        )
                    );
                    // Om det finns utvalda resor så skrivs de ut med de anpassade fälten
                    if ($featured_trips->have_posts()) :
                    ?>
                        <div class="grid-3 section-cards">
                            <?php
                            while ($featured_trips->have_posts()) :
                                $featured_trips->the_post();
                                $trip_id   = get_the_ID();
                                $badge     = get_post_meta($trip_id, 'badge', true);
                                $distance  = get_post_meta($trip_id, 'distance', true);
                                $elevation = get_post_meta($trip_id, 'elevation', true);
                                $price     = get_post_meta($trip_id, 'price', true);

                                // Lägger till distans och höjd om de blivit angivna via admin annars visas de inte
                                $meta_parts = array();
                                if ($distance !== '') {
                                    $meta_parts[] = esc_html($distance);
                                }
                                if ($elevation !== '') {
                                    $meta_parts[] = esc_html($elevation);
                                }
                            ?>
                                <!-- Det dynamiska innehållet för varje cykelresa -->
                                <article class="card">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('cykelnord-card', array('loading' => 'lazy')); ?>
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <!-- Skriver ut badge om den finns -->
                                        <?php if ($badge !== '') : ?>
                                            <span class="badge"><?php echo esc_html($badge); ?></span>
                                        <?php endif; ?>
                                        <h3><?php the_title(); ?></h3>
                                        <!-- Skriver ut distans och höjdskillnad om de finns -->
                                        <?php if (! empty($meta_parts)) : ?>
                                            <p class="meta-text"><?php echo implode(' &middot; ', $meta_parts); ?></p>
                                        <?php endif; ?>
                                        <div class="card-footer">
                                            <!-- Skriver ut pris om det finns -->
                                            <?php if ($price !== '') : ?>
                                                <span class="card-price"><?php echo esc_html($price); ?></span>
                                            <?php endif; ?>
                                            <!-- Länk till den enskilda resan -->
                                            <a href="<?php the_permalink(); ?>" class="btn btn-primary" aria-label="Se resan: <?php the_title_attribute(); ?>">
                                                Se resan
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
                        <!-- Om det inte finns några publicerade resor visas alternativ text -->
                    <?php elseif ($has_published_trips) : ?>
                        <p>Inga utvalda cykelresor finns tillgängliga just nu.</p>
                    <?php else : ?>
                        <p>Inga cykelresor har publicerats än.</p>
                    <?php endif; ?>
                    <!-- Om det finns publicerade resor, så går det navigera till dem via knapp med länk -->
                    <?php if ($has_published_trips) : ?>
                        <a href="<?php echo esc_url(home_url('/cykelresor-turer/')); ?>" class="btn btn-secondary">
                            Alla cykelresor &amp; turer
                            <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                        </a>
                    <?php endif; ?>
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
                    <div class="workshop-dates">
                        <h3><?php echo esc_html($workshops_dates_heading); ?></h3>
                        <!-- Hämtar de 3 kommande workshopsen sorterat efter nästkommande datum från adminpanelen -->
                        <?php
                        $today = wp_date('Y-m-d'); // Dagens datum
                        $upcoming_workshops = new WP_Query(
                            array(
                                'post_type'      => 'workshop',
                                'post_status'    => 'publish',
                                'posts_per_page' => 3,
                                'meta_key'       => 'workshop_date',
                                'meta_type'      => 'DATE',
                                'orderby'        => 'meta_value',
                                'order'          => 'ASC',
                                'meta_query'     => array(
                                    array(
                                        'key'     => 'workshop_date',
                                        'value'   => $today,
                                        'compare' => '>=', // Passerade datum kommer inte visas
                                        'type'    => 'DATE',
                                    ),
                                ),
                            )
                        );
                        // Om det finns kommande datum för mekarskolan så skrivs de ut med datum, titel, utdrag, pris, antal platser och länk
                        if ($upcoming_workshops->have_posts()) :
                        ?>
                            <ul class="date-list">
                                <?php
                                while ($upcoming_workshops->have_posts()) :
                                    $upcoming_workshops->the_post();
                                    $workshop_id    = get_the_ID();
                                    // Datum, antal platser och pris hämtas från custom fields som lagts till via adminpanelen
                                    $workshop_date  = trim((string) get_post_meta($workshop_id, 'workshop_date', true));
                                    $workshop_spots = trim((string) get_post_meta($workshop_id, 'workshop_spots', true));
                                    $price          = trim((string) get_post_meta($workshop_id, 'price', true));
                                    // Kontrollerar direkt om kursen har någon RSVP/biljett vars datumintervall är öppet just nu
                                    $has_booking = false;
                                    if (class_exists('Tribe__Tickets__Tickets')) {
                                        foreach (Tribe__Tickets__Tickets::get_all_event_tickets($workshop_id) as $ticket) {
                                            if (method_exists($ticket, 'date_in_range') && $ticket->date_in_range()) {
                                                $has_booking = true;
                                                break;
                                            }
                                        }
                                    }
                                    // Kontrollerar att datumet är med formatet ÅÅÅÅ-MM-DD och gör det läsbart som t.ex 15 januari
                                    $formatted_date = $workshop_date;
                                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $workshop_date)) {
                                        $timestamp = strtotime($workshop_date . ' 12:00:00'); // Klockslaget 12 läggs till för att undvika tidszonsförskjutning

                                        if ($timestamp !== false) {
                                            $formatted_date = wp_date('j F', $timestamp);
                                        }
                                    }
                                    // Samlar pris och (när ingen öppen RSVP sköter platsantalet) manuellt antal platser
                                    $meta_parts = array();
                                    if ($price !== '') {
                                        $meta_parts[] = esc_html($price);
                                    }
                                    if (! $has_booking && $workshop_spots !== '') {
                                        $spots_text   = is_numeric($workshop_spots) ? $workshop_spots . ' platser' : $workshop_spots;
                                        $meta_parts[] = esc_html($spots_text);
                                    }
                                    $cta_label = $has_booking ? 'Läs mer och boka' : 'Läs mer';
                                ?>
                                    <!-- Skriver ut respektive workshop med länk till den enskilda kursen -->
                                    <li class="date-item">
                                        <time datetime="<?php echo esc_attr($workshop_date); ?>"><?php echo esc_html($formatted_date); ?></time>
                                        <h4><?php the_title(); ?></h4>
                                        <!-- Länk till den enskilda mekarkursen -->
                                        <a href="<?php the_permalink(); ?>" class="text-link" aria-label="<?php echo esc_attr($cta_label . ': ' . get_the_title()); ?>">
                                            <span class="text-link-label"><?php echo esc_html($cta_label); ?></span>
                                            <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                                        </a>
                                    </li>
                                <?php
                                endwhile;
                                wp_reset_postdata();
                                ?>
                            </ul>
                            <!-- Alternativt textmeddelande om inga kommande datum för mekarskolan finns -->
                        <?php else : ?>
                            <p>Inga kommande datum är inplanerade just nu.</p>
                        <?php endif; ?>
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
                        // Om det finns publicerade nyheter så skrivs de ut
                        if ($latest_news->have_posts()) :
                            while ($latest_news->have_posts()) :
                                $latest_news->the_post();
                        ?>
                                <!-- Skriver ut bilderna med lazy loading -->
                                <article class="card">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('cykelnord-card', array('loading' => 'lazy')); ?>
                                    <?php endif; ?>
                                    <!-- Skriver ut datum och titel -->
                                    <div class="card-body">
                                        <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>" class="meta-text">
                                            <?php echo esc_html(get_the_date('j F Y')); ?>
                                        </time>
                                        <h3><?php the_title(); ?></h3>
                                        <!-- Excerpt samt knapp för att läsa mer -->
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
            <!-- Text som läggs in via wp-admin för att förbättra SEO samt extra info -->
            <?php if (trim(wp_strip_all_tags(get_the_content())) !== '') : ?>
                <section class="section section-surface extra-info">
                    <div class="container">
                        <div class="entry-content reading-width">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
    <?php
        endwhile;
    endif;
    ?>
</main>
<?php get_footer(); ?>