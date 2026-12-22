<?php
//SPECIFICERA CSS-REGLER PER SIDA
function hihatsound_enqueue_styles() {
    //global css
    wp_enqueue_style('hihatsound-styles', get_template_directory_uri() . '/css/styles.css');
    
    //startsida
    if (is_front_page()) {
        wp_enqueue_style('hihatsound-frontpage', get_template_directory_uri() . '/css/front-page.css');
    }

    //poddklippning
    if (is_page_template('templates/template.podd.php')) {
        wp_enqueue_style('hihatsound-poddklippning', get_template_directory_uri() . '/css/podd.css');
    }

    //eventplanering
    if (is_page_template('templates/template.event.php')) {
        wp_enqueue_style('hihatsound-eventplanering', get_template_directory_uri() . '/css/event.css');
    }

    //kurs
    if (is_page_template('templates/template.course.php')) { 
        wp_enqueue_style('hihatsound-kurs', get_template_directory_uri() . '/css/course.css');
    }

    //om mig
    if (is_page_template('templates/template.about.php')) {
        wp_enqueue_style('hihatsound-om-mig', get_template_directory_uri() . '/css/about.css');
    }

    //kontakt
    if (is_page_template('templates/template.contact.php')) { 
        wp_enqueue_style('hihatsound-kontakt', get_template_directory_uri() . '/css/contact.css');
    }

    //huvudmeny - javascript
    $script_path = get_template_directory() . "/javascript/main.js";

    wp_enqueue_script(
        'hihatsound-main',
        get_template_directory_uri() . '/javascript/main.js',
        array(),
        file_exists($script_path) ? filemtime($script_path) : '1.0',
        true
    );

}

add_action('wp_enqueue_scripts', 'hihatsound_enqueue_styles');


//LÄGG TILL MENY
add_action('init', 'register_my_menus');

function register_my_menus() {
    register_nav_menus(array(
        'main-menu' => 'Huvudmeny'
    ));  
}


//BLÄDDERGALLERI
function enqueue_event_gallery_script() {

    if (is_page_template('templates/template.event.php')) {

        $script_path = get_stylesheet_directory() . '/javascript/event-gallery.js';

        wp_enqueue_script(
            'event-gallery',
            get_stylesheet_directory_uri() . '/javascript/event-gallery.js',
            [],
            file_exists($script_path) ? filemtime($script_path) : '1.0',
            true
        );

    }

}

add_action('wp_enqueue_scripts', 'enqueue_event_gallery_script');



//BILDHANTERING
//Aktivera post thumbnail
add_theme_support('post-thumbnails');

//egna bildstorlekar till post thumbnail
//mindre bilder som presenterar tjänster eller steg i processen
add_image_size('info-image', 200, 250, array('center', 'center'));
// add_image_size('info-image', ['class' => 'info-image']);

//stora bilder som tar upp hela skärmens bredd
add_image_size('decoration-image', ['class' => 'decoration-image']);

add_image_size('podd-image', 100, 100, array('center', 'center'));