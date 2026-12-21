<?php

// Lägger till navigeringsmenyer
function cykelnord_register_menus() {
    register_nav_menus(array(
        'main-menu' => 'Huvudmeny',
        'footer-explore' => 'Sidfot - Utforska',
        'footer-terms' => 'Sidfot - Villkor',
    ));
}
add_action('after_setup_theme', 'cykelnord_register_menus');

// Dynamisk titel som skiljer sig mellan sidor -> för SEO
function cykelnord_setup() {
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'cykelnord_setup');

// Aktiverar dynamsik headerbild
add_theme_support('custom-header', array(
    'width' => 1920,
    'height' => 951,
    'flex-height' => true,
    'flex-width' => true,
    'header-text' => false
));

// Aktiverar bilder
add_theme_support('post-thumbnails');
