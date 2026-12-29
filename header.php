<?php
/*
 * Headern för webbplatsen, dynamiskt
*/
?>

<!DOCTYPE html>
<html <?php
        // Aktuella språket
        language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Hämtar in externa fonter från google fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20,400,0,0&icon_names=arrow_downward,arrow_forward,arrow_back,arrow_upward,close,menu,search,calendar_today,location_on,group&display=swap">
    <!-- Hämtar in css och js -->
    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri()); ?>/src/css/style.css">
    <script src="<?php echo esc_url(get_template_directory_uri()); ?>/src/js/main.js" defer></script>
    <script src="<?php echo esc_url(get_template_directory_uri()); ?>/src/js/filter-trips.js" defer></script>
    <!-- Länkar till favicon och wp-head -->
    <?php get_template_part('favicon') ?>
    <?php wp_head(); ?>
</head>

<?php
// Skriver ut navigeringsmeny och logotyp i headern
?>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <header class="site-header">
        <div class="header-inner">
            <!--Logotyp som länkar till startsidan -->
            <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" aria-label="CykelNord - Till startsidan">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo/logotyp.png'); ?>" alt="" id="logo" width="260" height="71">
            </a>
            <!-- Knapp (hamburgermeny) för att öppna navigeringsmenyn -->
            <button type="button" id="open-sidebarbutton" class="nav-toggle" aria-controls="navbar" aria-expanded="false" aria-label="Öppna meny">
                <!-- Hamburgermeny-ikonen -->
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" aria-hidden="true" focusable="false">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
                <span>Meny</span>
            </button>
            <!-- Huvudmenyn med navigeringslänkar -->
            <nav class="main-nav" id="navbar" aria-label="Huvudmeny">
                <!-- Knapp för att stänga huvudmeny på mobiler -->
                <button type="button" id="close-sidebarbutton" class="nav-close" aria-label="Stäng meny">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true" focusable="false">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                    <span>Stäng</span>
                </button>
                <!-- Skriver ut navigeringsmenyn -->
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'main-menu',
                        'container'      => false,
                        'items_wrap'     => '<ul>%3$s</ul>',
                        'fallback_cb'    => false,
                    )
                );
                ?>
            </nav>
        </div>
        <!-- Overlay för mobilläge -->
        <div id="overlay" aria-hidden="true"></div>
    </header>