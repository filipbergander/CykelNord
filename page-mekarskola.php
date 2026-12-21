<?php

/**
 * Mall för sidan Mekarskola
 */
get_header();
?>
<!-- Huvudinnehållet på mekarskola-sidan -->
<main id="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            $page_id = get_the_ID();

            // Anpassade fält med reservtexter så sidan fungerar direkt även utan att man fyller i dem i adminpanelen
            $header_eyebrow = trim((string) get_post_meta($page_id, 'header_eyebrow', true));
            if ($header_eyebrow === '') {
                $header_eyebrow = 'Praktiska kurser';
            }
            // Rubriken
            $header_heading = trim((string) get_post_meta($page_id, 'header_heading', true));
            // Introtexten som visas under rubriken
            $header_intro = trim((string) get_post_meta($page_id, 'header_intro', true));
            if ($header_intro === '') {
                $header_intro = 'Lär dig serva, justera och meka med din cykel. Vi erbjuder kurser i mindre grupper med verktyg och personlig handledning på plats.';
            }
            // Lilla texten, ögonbryn, ovanför rubriken
            $workshops_eyebrow = trim((string) get_post_meta($page_id, 'workshops_eyebrow', true));
            if ($workshops_eyebrow === '') {
                $workshops_eyebrow = 'Mekarskola';
            }
            // Rubriken för sektionen med kommande datum
            $workshops_heading = trim((string) get_post_meta($page_id, 'workshops_heading', true));
            if ($workshops_heading === '') {
                $workshops_heading = 'Meka själv, cykla mer';
            }
            // Texten inom sektionen med kommande datum
            $workshops_text = trim((string) get_post_meta($page_id, 'workshops_text', true));
            if ($workshops_text === '') {
                $workshops_text = 'Lär dig byta slang, justera växlar och ta hand om din cykel. Vi går igenom ett moment i taget, och du får öva på din egen cykel.';
            }
            // Kommande datum för mekarskolan
            $workshops_dates_heading = trim((string) get_post_meta($page_id, 'workshops_dates_heading', true));
            if ($workshops_dates_heading === '') {
                $workshops_dates_heading = 'Kommande datum ' . wp_date('Y');
            }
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
                            <li aria-current="page"><?php the_title(); ?></li>
                        </ol>
                    </nav>
                    <div class="page-header-row">
                        <div>
                            <!-- Huvudrubriken och introtexten för sidan -->
                            <p class="eyebrow"><?php echo esc_html($header_eyebrow); ?></p>
                            <?php if ($header_heading !== '') : ?>
                                <h1><?php echo esc_html($header_heading); ?></h1>
                            <?php else : ?>
                                <h1><?php the_title(); ?></h1>
                            <?php endif; ?>
                            <p><?php echo esc_html($header_intro); ?></p>
                        </div>
                        <!-- Knapp för att skrolla ned till FAQ -->
                        <a href="#faq" class="btn btn-secondary page-jump-link">
                            Vanliga frågor
                            <span class="material-symbols-outlined icon" aria-hidden="true">arrow_downward</span>
                        </a>
                    </div>
                </div>
            </section>
            <?php if (trim(get_the_content()) !== '') : ?>
                <!-- Intro med information om mekarskolan, vilket administreras via wp-admin -->
                <section class="section">
                    <div class="container">
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Datum för kommande mekarkurser -->
            <section class="section section-dark">
                <div class="container workshop-layout">
                    <div>
                        <p class="eyebrow"><?php echo esc_html($workshops_eyebrow); ?></p>
                        <h2><?php echo esc_html($workshops_heading); ?></h2>
                        <p class="workshop-text"><?php echo esc_html($workshops_text); ?></p>
                        <a href="<?php echo esc_url(home_url('/kontakt/')); ?>" class="btn btn-primary">
                            Boka plats
                            <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                    <div class="workshop-dates">
                        <h3><?php echo esc_html($workshops_dates_heading); ?></h3>
                        <!-- Hämtar alla kommande workshopdatum från adminpanelen -->
                        <?php
                        $today = wp_date('Y-m-d'); // Dagens datum
                        $upcoming_workshops = new WP_Query(
                            array(
                                'post_type'      => 'workshop',
                                'post_status'    => 'publish',
                                'posts_per_page' => -1,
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
                        // Om det finns kommande datum för mekarskolan så skrivs de ut med datum, titel och antal platser
                        if ($upcoming_workshops->have_posts()) :
                        ?>
                            <ul class="date-list">
                                <?php
                                while ($upcoming_workshops->have_posts()) :
                                    $upcoming_workshops->the_post();
                                    $workshop_id    = get_the_ID();

                                    // Datum och antal platser hämtas från custom fields som lagts till via adminpanelen
                                    $workshop_date  = trim((string) get_post_meta($workshop_id, 'workshop_date', true));
                                    $workshop_spots = trim((string) get_post_meta($workshop_id, 'workshop_spots', true));

                                    // Kontrollerar att datumet är med formatet ÅÅÅÅ-MM-DD och gör det läsbart som t.ex 15 januari
                                    $formatted_date = $workshop_date;
                                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $workshop_date)) {
                                        $timestamp = strtotime($workshop_date . ' 12:00:00'); // Klockslaget 12 läggs till för att undvika tidszonsförskjutning
                                        if ($timestamp !== false) {
                                            $formatted_date = wp_date('j F', $timestamp);
                                        }
                                    }
                                ?>
                                    <!-- Respektive mekarkurs, skriver ut alla mekarkurser inte bara 3 -->
                                    <li class="date-item">
                                        <time datetime="<?php echo esc_attr($workshop_date); ?>"><?php echo esc_html($formatted_date); ?></time>
                                        <h4><?php the_title(); ?></h4>
                                        <?php if ($workshop_spots !== '') : ?>
                                            <p class="meta-text"><?php echo esc_html($workshop_spots); ?></p>
                                        <?php endif; ?>
                                    </li>
                                <?php
                                endwhile;
                            // 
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
            <!-- FAQ om mekarskolan -->
            <section id="faq" class="section section-surface">
                <div class="container">
                    <p class="eyebrow">Bra att veta</p>
                    <h2>Vanliga frågor om mekarskolan</h2>
                    <div class="faq-list">
                        <!-- Fråga och svar -->
                        <details class="faq-item">
                            <summary>Behöver jag ta med egen cykel och egna verktyg?</summary>
                            <ul>
                                <li><strong>Cykel:</strong> Ta gärna med din egen cykel, helst tvättad innan, så tränar du direkt på dina egna cykeldelar.</li>
                                <li><strong>Verktyg:</strong> Alla specialverktyg, mekställ och rengöringsmedel finns att låna på plats i verkstaden.</li>
                                <li><strong>Reservdelar:</strong> Vanliga förbrukningsdelar som slang, kedja och bromsbelägg finns att köpa vid behov.</li>
                            </ul>
                        </details>
                        <!-- Fråga och svar -->
                        <details class="faq-item">
                            <summary>Krävs det några förkunskaper?</summary>
                            <ul>
                                <li><strong>Inga förkunskaper:</strong> Våra grundkurser utgår från start och kräver ingen tidigare mekerfarenhet.</li>
                                <li><strong>Små grupper:</strong> Med högst sex deltagare per gång hinner vi anpassa genomgången efter just din cykelmodell.</li>
                            </ul>
                        </details>
                    </div>
                </div>
            </section>
    <?php
        endwhile;
    endif;
    ?>
</main>
<?php
get_footer();
