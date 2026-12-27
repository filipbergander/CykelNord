<?php

/**
 * Mall för 404-sidan
 * Sidan visas om en besökare använder en länk som inte längre finns eller navigerar fel genom t.ex webbläsaren
 */
get_header();

// Hämtar länk till nyhetssidan om en inläggssida är vald i wp-admin
$news_page_id = (int) get_option('page_for_posts');
$news_url     = $news_page_id > 0 ? get_permalink($news_page_id) : home_url('/nyheter/');
?>
<main id="main-content">
    <!-- Sidhuvudet -->
    <section class="page-header">
        <div class="container">
            <!-- Brödsmulor -->
            <nav class="breadcrumbs" aria-label="Navigering för brödsmulor">
                <ol>
                    <li>
                        <a href="<?php echo esc_url(home_url('/')); ?>">Hem</a>
                        <span class="breadcrumb-separator" aria-hidden="true">/</span>
                    </li>
                    <li aria-current="page">Sidan hittades inte</li>
                </ol>
            </nav>
            <!-- 404-text, rubrik och ingress -->
            <p class="eyebrow">Fel 404</p>
            <h1>Sidan kunde inte hittas</h1>
            <p>Länken kan vara gammal, borttagen eller innehålla ett stavfel.</p>
        </div>
    </section>
    <!-- Sökfält samt länkar för att hjälpa besökaren hitta rätt -->
    <section class="section">
        <div class="container">
            <div class="entry-content">
                <p>Prova att söka efter det du letade efter, eller hoppa vidare till någon av sidorna nedan.</p>
                <!-- Sökinput för att söka efter sidor -->
                <div class="error-404-search">
                    <?php get_search_form(); ?>
                </div>
                <!-- Länkar till vanliga sidor -->
                <h2>Vanliga sidor</h2>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/cykelresor-turer/')); ?>">Cykelresor &amp; turer</a></li>
                    <li><a href="<?php echo esc_url(home_url('/mekarskola/')); ?>">Mekarskola</a></li>
                    <li><a href="<?php echo esc_url($news_url); ?>">Nyheter och guider</a></li>
                    <li><a href="<?php echo esc_url(home_url('/kontakt/')); ?>">Kontakt</a></li>
                </ul>
                <!-- Länk till startsidan -->
                <p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-secondary">
                        Till startsidan
                        <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                    </a>
                </p>
            </div>
        </div>
    </section>
</main>
<?php
// sidfoten
get_footer();
