<?php

if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}

function sujoyroy_theme_custom_logo_setup() {
    $defaults = array(
        'height'               => 50,
        'width'                => 200,
        'flex-height'          => true,
        'flex-width'           => true,
        'header-text'          => array( 'site-title', 'site-description' ),
        'unlink-homepage-logo' => true, 
    );
 
    add_theme_support( 'custom-logo', $defaults );
}
add_action( 'after_setup_theme', 'sujoyroy_theme_custom_logo_setup' );

add_filter( 'get_custom_logo', 'change_logo_class' );
function change_logo_class( $html ) {
    $html = str_replace( 'custom-logo', 'logo_light', $html );
    $html = str_replace( 'custom-logo-link', 'navbar-brand page-scroll', $html );
    return $html;
}

function sujoyroy_theme_setup(){ 
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('post-formats',array('aside','image', 'video'));
    add_theme_support('html5',array('search-form'));
 
}
add_action('after_setup_theme', 'sujoyroy_theme_setup');

//Remove junk from head
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'feed_links', 2);
remove_action('wp_head', 'index_rel_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('wp_head', 'start_post_rel_link', 10, 0);
remove_action('wp_head', 'parent_post_rel_link', 10, 0);
remove_action('wp_head', 'adjacent_posts_rel_link', 10, 0);
//remove_action('welcome_panel', 'wp_welcome_panel'); //welcome_panel

//REMOVE WP EMOJI
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
//remove_filter( 'wp_robots', 'wp_robots_max_image_preview_large' );

//Add Filter 
//add_filter( 'show_admin_bar', '__return_false' );
//add_filter( 'wp_sitemaps_enabled', '__return_false' );
add_filter( 'use_block_editor_for_post', '__return_false' );


function sujoyroy_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Sidebar Widget', 'sujoyroy' ),
        'id'            => 'blogsidebar',
        'description'   => __( 'Widgets in this area will be shown on all blog page', 'sujoyroy' ),
        'before_widget' => '<div class="sidebar_widget_style2"><div class="blog_widget">',
        'after_widget'  => '</div></div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ) );

}
add_action( 'widgets_init', 'sujoyroy_widgets_init' );


function sujoyroy_footer_widgets_init() {
register_sidebar( array(
    'name'          => __( 'Footer Widget', 'sujoyroy' ),
    'id'            => 'topfooter',
    'description'   => __( 'Widgets in this area will be shown on all top footer section', 'sujoyroy' ),
    'before_widget' => '<div class="col-md-3 py-3"><div class="entryfooter">',
    'after_widget'  => '</div></div>',
    'before_title'  => '<h3 class="mb-4">',
    'after_title'   => '</h3>',
) );
}
add_action( 'widgets_init', 'sujoyroy_footer_widgets_init' );



add_action('acf/init', 'my_acf_op_init');
function my_acf_op_init() {

    // Check function exists.
    if( function_exists('acf_add_options_page') ) {

        // Add parent.
        $parent = acf_add_options_page(array(
        'page_title' 	=> 'Theme General Settings',
		'menu_title'	=> 'Theme Options',
		'menu_slug' 	=> 'theme-general-settings',
		'capability'	=> 'edit_posts',
		'position' => '60',
		'updated_message' => __("Options Updated", 'acf'),
		'redirect'		=> false
        ));

        // Add sub page.
        $child = acf_add_options_page(array(
            'page_title'  => __('Slider Settings'),
            'menu_title'  => __('Slider'),
            'parent_slug' => $parent['menu_slug'],
		));
		
		$child = acf_add_options_page(array(
            'page_title'  => __('Social Icon Settings'),
            'menu_title'  => __('Social Icon'),
            'parent_slug' => $parent['menu_slug'],
		));
		
    }
}

function add_responsive_class($content)
{
    $content = mb_convert_encoding($content, 'HTML-ENTITIES', "UTF-8");
    if (!empty($content)) {
        $document = new DOMDocument();
        libxml_use_internal_errors(true);
        $document->loadHTML(utf8_decode($content));

        $imgs = $document->getElementsByTagName('img');
        foreach ($imgs as $img) {
            $classes = $img->getAttribute('class');
            $img->setAttribute('class', $classes . ' img-fluid');
        }

        $html = $document->saveHTML();
        return $html;
    }
}
add_filter('the_content', 'add_responsive_class');
add_filter('acf_the_content', 'add_responsive_class');