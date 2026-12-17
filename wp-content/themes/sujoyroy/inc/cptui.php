<?php 
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}

function sujoyroy_post_type_events() { 

    $labels = array(
        'name'                => _x( 'Events', 'Post Type General Name', 'sujoyroy' ),
        'singular_name'       => _x( 'Events', 'Post Type Singular Name', 'sujoyroy' ),
        'menu_name'           => __( 'Events', 'sujoyroy' ),
        'parent_item_colon'   => __( 'Parent Events', 'sujoyroy' ),
        'all_items'           => __( 'All Events', 'sujoyroy' ),
        'view_item'           => __( 'View Event', 'sujoyroy' ),
        'add_new_item'        => __( 'Event Details', 'sujoyroy' ),
        'add_new'             => __( 'Add New Event', 'sujoyroy' ),
        'edit_item'           => __( 'Edit Event', 'sujoyroy' ),
        'update_item'         => __( 'Update Event', 'sujoyroy' ),
        'search_items'        => __( 'Search Events', 'sujoyroy' ),
        'not_found'           => __( 'Not Found', 'sujoyroy' ),
        'not_found_in_trash'  => __( 'Not found in Trash', 'sujoyroy' ),
    );
    
    $args = array(
        'label'               => __( 'Events', 'sujoyroy' ),
        'description'         => __( 'Events', 'sujoyroy' ),
        'labels'              => $labels,
        'supports'            => array( 'title', 'editor', 'author', 'thumbnail', 'revisions'), 
        'taxonomies'          => array( 'genres'),
        'menu_icon' => 'dashicons-admin-generic',
        'hierarchical'        => true,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_nav_menus'   => true,
        'show_in_admin_bar'   => true,
        'menu_position'       => 7,
        'can_export'          => true,
        'has_archive'         => false,
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'page',
    );
    register_post_type( 'events', $args );

}

add_action( 'init', 'sujoyroy_post_type_events', 0 );



// add_action( 'init', 'add_jobpost_to_json_api', 30 );
// function add_jobpost_to_json_api(){
//     global $wp_post_types;
//     $wp_post_types['jobpost']->show_in_rest = true;
//     $wp_post_types['jobpost']->rest_base = 'sujoyroy';
//     $wp_post_types['jobpost']->rest_controller_class = 'WP_REST_Posts_Controller';
// }





