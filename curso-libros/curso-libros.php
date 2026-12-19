<?php
/**
 * Plugin Name: Curso Libros
 * Description: El tipo de contenido <<libro>> y su taxonomía <<género>>.
 * Version: 1.0
 */

if (!defined('ABSPATH')) {
    exit;
}

function curso_libros_registrar (){
    register_post_type('libro', array(
        'labels' => array(
            'name' => 'Libros',
            'singular_name' => 'Libro',
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-book',
        'show_in_rest' => true,
        'supports' => array(
            'title', 'editor', 'thumbnail', 'excerpt',
        ),
    ));
    register_taxonomy('genero', 'libro', array(
        'labels' => array(
            'name' => 'Géneros',
            'singular_name' => 'Género',
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
    ));
}

add_action('init', 'curso_libros_registrar');