<?php

function mitema_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'galley',
        'caption',
        'style',
        'script',
    ));
    add_theme_support('custom-logo');
}

add_action('after_setup_theme', 'mitema_setup');

function mitema_assets()
{
    wp_enqueue_style(
        'mitema-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('version')
    );
    wp_enqueue_script(
        'mitema-main',
        get_template_directory_uri() . '/js/main.js',
        array(),
        wp_get_theme()->get( 'Version' ),
        array( 'in_footer' => true )
    );
}
add_action('wp_enqueue_scripts', 'mitema_assets');
