<?php

// Lägger till navigeringsmenyer
function cykelnord_register_menus()
{
    register_nav_menus(array(
        'main-menu' => 'Huvudmeny',
        'footer-explore' => 'Sidfot - Utforska',
        'footer-terms' => 'Sidfot - Villkor',
    ));
}
add_action('after_setup_theme', 'cykelnord_register_menus');

// Dynamisk titel som skiljer sig mellan sidor -> för SEO
function cykelnord_setup()
{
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

// Lägger till bildformat för kort på cykelresor
add_image_size( 'cykelnord-card', 800, 600, true );


/* Skapar så att det går att lägga till egna typer av inlägg för cykelresor och workshops
 Dyker upp i adminpanelen som egna menyer */
function cykelnord_register_simple_types()
{
    // Cykelresor
    register_post_type(
        'cykelresa',
        array(
            'labels'       => array(
                'name'          => 'Cykelresor',
                'singular_name' => 'Cykelresa',
            ),
            'public'       => true,
            'has_archive'  => false,
            'rewrite'      => array('slug' => 'cykelresa'),
            'menu_icon'    => 'dashicons-location-alt',
            'supports'     => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
            'show_in_rest' => true,
        )
    );
    // Workshops 
    register_post_type(
        'workshop',
        array(
            'labels'       => array(
                'name'          => 'Workshops',
                'singular_name' => 'Workshop',
            ),
            'public'       => false,
            'show_ui'      => true,
            'menu_icon'    => 'dashicons-admin-tools',
            'supports'     => array('title', 'editor', 'custom-fields'),
            'show_in_rest' => true,
        )
    );
}
add_action('init', 'cykelnord_register_simple_types');