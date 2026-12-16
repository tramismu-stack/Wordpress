<?php

function mitema_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',array(
        'search-form','comment-form','comment-list',
        'galley','caption','style','script',
    ));
    add_theme_support('custom-logo');
}

add_action('after_setup_theme','mitema_setup');

function mitema_assets(){
    wp_enqueue_style(
        'mitema-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('version')
    );
}
add_action('wp_enqueue_scripts','mitema_assets');