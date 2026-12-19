<?php

function mitema_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    add_theme_support('custom-logo');
    register_nav_menus(array(
        'principal' => 'Menú principal',
        'pie' => 'Menú del pie',
    ));
}

add_action('after_setup_theme', 'mitema_setup');

function mitema_assets()
{
    wp_enqueue_style(
        'mitema-style',
        get_stylesheet_uri(),
        array(),
        filemtime(get_stylesheet_directory() . '/style.css')
    );
    wp_enqueue_script(
        'mitema-main',
        get_template_directory_uri() . '/js/main.js',
        array(),
        wp_get_theme()->get('Version'),
        array('in_footer' => true)
    );
}
add_action('wp_enqueue_scripts', 'mitema_assets');

function mitema_widgets()
{
    register_sidebar(array(
        'name' => 'Barra lateral',
        'id' => 'lateral',
        'before_widget' => '<section class="widget">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));
}
add_action('widgets_init', 'mitema_widgets');

function mitema_excerpt_length($length)
{
    return 25;
}
add_filter('excerpt_length', 'mitema_excerpt_length');

function mitema_excerpt_more($more)
{
    return '...';
}
add_filter('excerpt_more', 'mitema_excerpt_more');