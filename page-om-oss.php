<?php

/**
 * Mall för sidan om oss som beskriver företaget samt vad dem erbjuder
 */
get_header();
?>
<main id="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            // Hämtar ut id, titel samt om det finns en utvald bild för sidan
            $page_id = get_the_ID();
            $page_title = (string)get_post_field('post_title', $page_id, 'raw');
            $image = has_post_thumbnail($page_id);
            $caption    = $image ? trim((string) wp_get_attachment_caption(get_post_thumbnail_id($page_id))) : '';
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
                    <!-- Sidhuvudet under header med titel och beskrivning -->
                    <div class="page-header-row">
                        <div>
                            <p class="eyebrow">Vilka vi är</p>
                            <h1><?php echo esc_html($page_title); ?></h1>
                            <p>Vi på CykelNord arrangerar guidade cykelresor och mekkurser med utgångspunkt i Sundsvall och norra Sverige. CykelNord grundades i Sundsvall av <strong>Roger Öhlin</strong>, som fortfarande leder många av våra turer och kurser i mekarskolan.</p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Vad företaget har att erbjuda -->
            <section class="section">
                <!-- Om det finns en utvald bild, skrivs den ut genom att lägga till klassen grid-2 -->
                <div class="container <?php echo $image ? 'grid-2' : ''; ?> about-intro">
                    <div>
                        <p class="eyebrow">Vårt upplägg</p>
                        <!-- Skriver ut innehållet för om oss-sidan via wp-admin -->
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </div>
                    <!-- Om bilden finns skrivs den ut till höger om innehållet, ingen lazy loading på bilden -->
                    <?php if ($image) : ?>
                        <figure class="about-figure">
                            <?php
                            the_post_thumbnail(
                                'cykelnord-card',
                                array(
                                    'class'   => 'rounded-img',
                                    'loading' => 'eager',
                                )
                            );
                            ?>
                            <!-- Skriver ut eventuell bildtext under bilden -->
                            <?php if ($caption !== '') : ?>
                                <figcaption class="fig-text"><?php echo esc_html($caption); ?></figcaption>
                            <?php endif; ?>
                        </figure>
                    <?php endif; ?>
                </div>
            </section>
            <!--Snabb fakta med mer information om företaget-->
            <section class="section section-surface">
                <div class="container">
                    <p class="eyebrow">Snabbfakta</p>
                    <h2>CykelNord i korthet</h2>
                    <!--Description-list element för mer detaljerad info-->
                    <dl class="fact-list">
                        <div class="fact-item">
                            <dt>Bas</dt>
                            <dd>Sundsvall (turer i Sverige)</dd>
                        </div>
                        <div class="fact-item">
                            <dt>Cykling</dt>
                            <dd>Gravel, MTB &amp; landsväg</dd>
                        </div>
                        <div class="fact-item">
                            <dt>Grupper</dt>
                            <dd>6&ndash;10 cyklister per guide</dd>
                        </div>
                        <div class="fact-item">
                            <dt>Verkstad</dt>
                            <dd>Verkstadsgatan 12, Sundsvall</dd>
                        </div>
                    </dl>
                </div>
            </section>
            <!--CTA för att leda användarna vidare, för att exempelvis boka en tur-->
            <section class="section section-dark">
                <div class="container about-cta">
                    <div>
                        <p class="eyebrow">Nästa steg</p>
                        <h2>Utforska säsongens turer och kurser</h2>
                        <p>Se våra kommande cykelresor eller hör av dig om du vill boka ett eget upplägg för kompisgänget eller företaget.</p>
                    </div>
                    <!--CTA-knappar för andra sidor-->
                    <div class="about-cta-actions">
                        <a href="<?php echo esc_url(home_url('/cykelresor-turer/')); ?>" class="btn btn-primary">
                            Se cykelresor
                            <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a href="<?php echo esc_url(home_url('/mekarskola/')); ?>" class="btn btn-secondary">Mekarskola</a>
                    </div>
                </div>
            </section>
        <?php endwhile; ?>
    <?php endif; ?>
</main>
<!-- Skriver ut sidfoten -->
<?php
get_footer();
