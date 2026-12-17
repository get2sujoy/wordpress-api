<?php

if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}
function sujoyroy_theme_enqueue_scripts(){
    wp_enqueue_style('roboto-font', 'https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@300;400;500;600&display=swap', false );
    wp_enqueue_style( 'bootstrap-style', get_template_directory_uri().'/css/bootstrap.css', array(), '4.5.0' );
    wp_enqueue_style( 'theme-style', get_template_directory_uri().'/css/style.css', array(), '1.0.0' );
    wp_enqueue_style( 'theme-responsive-style', get_template_directory_uri().'/css/responsive.css', array(), '1.0.0' );

    wp_enqueue_style( 'color-switcher-design-style', get_template_directory_uri().'/css/color-switcher-design.css', array(), '1.0.0' );
    wp_enqueue_style( 'default-theme', get_template_directory_uri().'/css/color-themes/default-theme.css', array(), '1.0.0' );

    wp_enqueue_style( 'style', get_stylesheet_uri() );  

    //wp_enqueue_script("jquery");

    wp_enqueue_script( 'jquery-slim-min-script', get_template_directory_uri().'/js/jquery.js', array(), '1.0.0', true );
    wp_enqueue_script( 'popper-min-script', get_template_directory_uri().'/js/popper.min.js', array(), '1.0.0', true );
    wp_enqueue_script( 'bootstrap-min-script', get_template_directory_uri().'/js/bootstrap.min.js', array(), '1.0.0', true );
    wp_enqueue_script( 'jquery-mCustomScrollbar-script', get_template_directory_uri().'/js/jquery.mCustomScrollbar.concat.min.js', array(), '1.0.0', true );
    wp_enqueue_script( 'jquery-fancybox-script', get_template_directory_uri().'/js/jquery.fancybox.js', array(), '1.0.0', true );
    wp_enqueue_script( 'appear-script', get_template_directory_uri().'/js/appear.js', array(), '1.0.0', true );
    wp_enqueue_script( 'owl-script', get_template_directory_uri().'/js/owl.js', array(), '1.0.0', true );
    wp_enqueue_script( 'wow-script', get_template_directory_uri().'/js/wow.js', array(), '1.0.0', true );
    wp_enqueue_script( 'knob-script', get_template_directory_uri().'/js/knob.js', array(), '1.0.0', true );
    wp_enqueue_script( 'jquery-ui-script', get_template_directory_uri().'/js/jquery-ui.js', array(), '1.0.0', true );
    wp_enqueue_script( 'mixitup-script', get_template_directory_uri().'/js/mixitup.js', array(), '1.0.0', true );
    wp_enqueue_script( 'nav-tool-script', get_template_directory_uri().'/js/nav-tool.js', array(), '1.0.0', true );
    wp_enqueue_script( 'jquery-magnific-popup-script', get_template_directory_uri().'/js/jquery.magnific-popup.min.js', array(), '1.0.0', true );
    wp_enqueue_script( 'main-script', get_template_directory_uri().'/js/main.js', array(), '1.0.0', true );
    wp_enqueue_script( 'alt-script', get_template_directory_uri().'/js/script.js', array(), '1.0.0', true );
    wp_enqueue_script( 'color-settings-script', get_template_directory_uri().'/js/color-settings.js', array(), '1.0.0', true );

    
}
add_action('wp_enqueue_scripts', 'sujoyroy_theme_enqueue_scripts');

