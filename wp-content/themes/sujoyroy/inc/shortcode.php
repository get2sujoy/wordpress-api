<?php
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}

add_action( 'init', 'sujoyroy_services_custom_shortcodes' );
function sujoyroy_services_custom_shortcodes(){
    add_shortcode( 'sujoyroy-services', 'sujoyroy_services_display_posttype' );
}
function sujoyroy_services_display_posttype(){
   ob_start(); 
   echo sujoyroy_page_services();
   return ob_get_clean();
}


add_action( 'init', 'sujoyroy_portfolio_custom_shortcodes' );
function sujoyroy_portfolio_custom_shortcodes(){
    add_shortcode( 'sujoyroy-portfolio', 'sujoyroy_portfolio_display_posttype' );
}
function sujoyroy_portfolio_display_posttype(){
   ob_start(); 
   echo sujoyroy_page_portfolio();
   return ob_get_clean();
}