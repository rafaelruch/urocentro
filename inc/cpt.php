<?php
/** CPT Serviços + taxonomia de áreas. Cada serviço vira uma página real. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {

    register_post_type( 'servico', array(
        'labels' => array(
            'name'               => 'Serviços',
            'singular_name'      => 'Serviço',
            'add_new'            => 'Adicionar novo',
            'add_new_item'       => 'Adicionar novo serviço',
            'edit_item'          => 'Editar serviço',
            'new_item'           => 'Novo serviço',
            'view_item'          => 'Ver serviço',
            'search_items'       => 'Buscar serviços',
            'not_found'          => 'Nenhum serviço encontrado',
            'menu_name'          => 'Serviços',
        ),
        'public'        => true,
        'has_archive'   => 'tratamentos',
        'rewrite'       => array( 'slug' => 'tratamentos', 'with_front' => false ),
        'menu_icon'     => 'dashicons-heart',
        'menu_position' => 20,
        'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
        'show_in_rest'  => true,
    ) );

    register_taxonomy( 'area_servico', 'servico', array(
        'labels' => array(
            'name'          => 'Áreas',
            'singular_name' => 'Área',
            'menu_name'     => 'Áreas',
        ),
        'public'            => true,
        'hierarchical'      => true,
        'show_admin_column' => true,
        'rewrite'           => array( 'slug' => 'area', 'with_front' => false ),
        'show_in_rest'      => true,
    ) );
} );

/** Ordena o arquivo de serviços pelo campo "ordem" (menu_order). */
add_action( 'pre_get_posts', function ( $q ) {
    if ( is_admin() || ! $q->is_main_query() ) { return; }
    if ( $q->is_post_type_archive( 'servico' ) || $q->is_tax( 'area_servico' ) ) {
        $q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
        $q->set( 'posts_per_page', 24 );
    }
} );
