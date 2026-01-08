<?php
function theme_assets() {

  // Google Font
  wp_enqueue_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap',
    [],
    null
  );

  // Main CSS
  wp_enqueue_style(
    'theme-style',
    get_stylesheet_directory_uri() . '/css/style.min.css', 
    array(), 
    '1.0'
  );
}
add_action('wp_enqueue_scripts', 'theme_assets');


function theme_menu_setup() {
    // Enable theme support for menus
    add_theme_support('menus');

    // Register a primary menu location
    register_nav_menus([
        'primary_menu' => __('Primary Menu', 'practice-theme'),
    ]);
}
add_action('after_setup_theme', 'theme_menu_setup');


// Register Custom Post Type: Services
function register_services_cpt() {

    $labels = array(
        'name'                  => _x('Services', 'Post Type General Name', 'textdomain'),
        'singular_name'         => _x('Service', 'Post Type Singular Name', 'textdomain'),
        'menu_name'             => __('Services', 'textdomain'),
        'all_items'             => __('All Services', 'textdomain'),
        'add_new_item'          => __('Add New Service', 'textdomain'),
        'edit_item'             => __('Edit Service', 'textdomain'),
    );

    $args = array(
        'label'                 => __('Service', 'textdomain'),
        'labels'                => $labels,
        'public'                => true,
        'show_in_rest'          => true,
        'has_archive'           => true,
        'supports'              => array('title', 'editor', 'thumbnail'),
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-hammer',
    );

    register_post_type('services', $args);
}
add_action('init', 'register_services_cpt', 0);


function custom_scripts() {
    wp_enqueue_script(
        'my-script',
        get_stylesheet_directory_uri() . '/js/custom.js',
        array(),
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'custom_scripts');
