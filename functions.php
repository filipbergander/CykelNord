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
// Bildformat för större bilder som visas i mallen template-column.php
add_image_size('large', 1200, 900, true);


/* Skapar så att det går att lägga till egna typer av inlägg för cykelresor och workshops
 dyker upp i adminpanelen som egna menyer */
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
                'name'          => 'Mekarkurser',
                'singular_name' => 'Mekarkurs',
            ),
            'public'       => true,
            'has_archive'  => false,
            'rewrite'      => array('slug' => 'mekarkurs'),
            'menu_icon'    => 'dashicons-admin-tools',
            'supports'     => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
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
            'title'    => 'Startsida (widget) - informationspuff under hero',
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
            'workshop_location',
            'price',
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

// Klass på body beroende på sommar/vinter som anpassas via wp-admin 
add_filter('body_class', function ($classes) {
    $season = get_theme_mod('cn_season', 'vinter');
    $classes[] = ('sommar' === $season) ? 'cn-sommar' : 'cn-vinter';
    return $classes;
});


// Säkerställer att endast 'vinter' eller 'sommar' kan sparas som säsongstema
function cykelnord_sanitize_cn_season($value)
{
    return ('sommar' === $value) ? 'sommar' : 'vinter';
}


//Lägger till val av sommar-/vintertema under Utseende -> Anpassa
function cykelnord_register_season_customizer($wp_customize)
{
    // Menyvalet i Anpassaren på wp-admin för att välja mellan sommar och vintertema
    $wp_customize->add_section('cn_season_section', array(
        'title'    => 'Säsongstema vinter/sommar',
        'priority' => 30,
    ));
    // Inställningen sparas med standardvärdet sommar
    $wp_customize->add_setting('cn_season', array(
        'default'           => 'sommar',
        'sanitize_callback' => 'cykelnord_sanitize_cn_season',
    ));

    // Radioknappar för att skifta mellan säsongerna vinter/sommar
    $wp_customize->add_control('cn_season', array(
        'label'   => 'Valt säsongstema',
        'section' => 'cn_season_section',
        'type'    => 'radio',
        'choices' => array(
            'vinter' => 'Vinter',
            'sommar' => 'Sommar',
        ),
    ));
    // Hero-bild för vinter (sparar bildens ID från Mediabiblioteket)
    $wp_customize->add_setting('cn_hero_vinter', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control(
        new WP_Customize_Media_Control(
            $wp_customize,
            'cn_hero_vinter',
            array(
                'label'     => 'Hero-bild (vinter)',
                'section'   => 'cn_season_section',
                'mime_type' => 'image',
            )
        )
    );

    // Hero-bild för sommar (sparar bildens ID från Mediabiblioteket)
    $wp_customize->add_setting('cn_hero_sommar', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control(
        new WP_Customize_Media_Control(
            $wp_customize,
            'cn_hero_sommar',
            array(
                'label'     => 'Hero-bild (sommar)',
                'section'   => 'cn_season_section',
                'mime_type' => 'image',
            )
        )
    );
}
// Funktionen läggs till i anpassaren på wp-admin
add_action('customize_register', 'cykelnord_register_season_customizer');

// Tar bort den extra anmälnings-raden som event tickets lägger in via the_content
add_action('init', function () {
    if (class_exists('Tribe__Tickets__Tickets_View')) {
        remove_filter(
            'the_content',
            array(Tribe__Tickets__Tickets_View::instance(), 'inject_link_template_the_content'),
            9
        );
    }
}, 20);
