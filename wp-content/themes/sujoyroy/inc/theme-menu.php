<?php

if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}
register_nav_menus(array(
    'main-menu' => __('Primary Menu'),
    'ft-bm-menu' => __('Footer Bottom Menu'),
    'q-links-menu' => __('Quick Links'),
));

function sujoyroy_primary_menu_fallback() { ?>
      <ul class="navigation clearfix"><li class="current"><a class="nav-link page-scroll active" href="<?php echo home_url(); ?>/wp-admin/nav-menus.php">Set Primary Menu</a></li></ul>
<?php }

function sujoyroy_footer_bottom_menu_fallback() { ?>
    <ul class="footer-nav"><li><a class="nav-link page-scroll active" href="<?php echo home_url(); ?>/wp-admin/nav-menus.php">Set Footer Menu</a></li></ul>
<?php }

function sujoyroy_quick_links_menu_fallback() { ?>
    <ul class="list-link"><li><a href="<?php echo home_url(); ?>/wp-admin/nav-menus.php">Set Quick Links</a></li></ul>
<?php }

require_once get_template_directory() . '/inc/Sujoyroy_Walker_Nav_Menu.php';
add_filter('nav_menu_css_class' , 'special_nav_class' , 10 , 2);
function special_nav_class($classes, $item){
         if( in_array('current-menu-item', $classes) ){
                 $classes[] = 'current';
         }
         return $classes;
    }
