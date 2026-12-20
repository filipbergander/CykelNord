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


// Aktiverar bilder
add_theme_support('post-thumbnails');
