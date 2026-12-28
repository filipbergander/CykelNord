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
add_image_size('cykelnord-card', 800, 600, true);
add_image_size('large', 1200, 900, true);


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

// Widget för allmän information på startsidan under hero, som administreras via adminpanelen
function cykelnord_widgets_init()
{
    register_sidebar(
        array(
            'name'          => 'Startsida - informationsruta under hero',
            'id'            => 'home-notice',
            'description'   => 'Visas mellan hero och intro på startsidan. Om den är tom visas den inte.',
            'before_widget' => '<div class="home-notice-widget">',
            'after_widget'  => '</div>',
            'before_title'  => '<h2>',
            'after_title'   => '</h2>',
        )
    );
}
add_action('widgets_init', 'cykelnord_widgets_init');

// Gör det möjligt att visa eller dölja widgeten via adminpanelen under Utseende -> Anpassa -> Startsida - informationspuff under hero
function cykelnord_customize_home_notice($wp_customize)
{
    // Lägger till puffen som ett eget menyval i adminpanelen under Utseende -> Anpassa
    $wp_customize->add_section(
        'cykelnord_home_notice_section',
        array(
            'title'    => 'Startsida - informationspuff under hero',
            'priority' => 30,
        )
    );
    // Lägger till inställningen för att visa eller inte visa widgeten på startsidan
    $wp_customize->add_setting(
        'cykelnord_show_home_notice',
        array(
            'default'           => true,
            'sanitize_callback' => 'wp_validate_boolean',
        )
    );
    // Kontroll för att visa eller inte visa widgeten på startsidan
    $wp_customize->add_control(
        'cykelnord_show_home_notice',
        array(
            'label'   => 'Visa informationsrutan under hero',
            'section' => 'cykelnord_home_notice_section',
            'type'    => 'checkbox',
        )
    );
}
add_action('customize_register', 'cykelnord_customize_home_notice');

// Visar enbart de anpassade fälten i adminpanelen för de olika typerna av inlägg och sidor
function cykelnord_filter_custom_field_keys($keys, $post)
{
    if (! $post) {
        return $keys;
    }

    // Fält som bara visas på cykelresor
    if ($post->post_type === 'cykelresa') {
        return array(
            'badge',
            'distance',
            'elevation',
            'price',
            'featured',
        );
    }

    // Fält som bara visas på poster för mekarskolan med datum och antal platser
    if ($post->post_type === 'workshop') {
        return array(
            'workshop_date',
            'workshop_spots',
        );
    }

    // Vanliga inlägg och nyheter utan egna anpassade fält
    if ($post->post_type === 'post') {
        return array();
    }

    // Specifika undersidor samt startsidan
    if ($post->post_type === 'page') {
        if ((int) get_option('page_on_front') === (int) $post->ID) {
            return array(
                'hero_heading',
                'hero_text',
                'about_heading',
                'about_content',
                'about_eyebrow',
                'trips_eyebrow',
                'trips_heading',
                'trips_intro',
                'workshops_heading',
                'workshops_text',
                'workshops_dates_heading',
            );
        }

        // På sidan mekarskola finns dessa fält
        if ($post->post_name === 'mekarskola') {
            return array(
                'header_eyebrow',
                'header_heading',
                'header_intro',
                'workshops_eyebrow',
                'workshops_heading',
                'workshops_text',
                'workshops_dates_heading',
            );
        }


        // På sidan kontakt finns dessa fält
        if ($post->post_name === 'kontakt') {
            return array(
                'contact_email',
                'contact_phone',
                'contact_address',
            );
        }
        // Övriga sidor utan egna fält
        return array(
            'eyebrow',
        );
    }

    return $keys;
}
add_filter('postmeta_form_keys', 'cykelnord_filter_custom_field_keys', 10, 2);
