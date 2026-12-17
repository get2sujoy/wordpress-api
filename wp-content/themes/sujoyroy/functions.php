<?php

if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}

require_once get_template_directory() . '/inc/theme-supports.php';
require_once get_template_directory() . '/inc/theme-enque.php';
require_once get_template_directory() . '/inc/theme-menu.php';
require_once get_template_directory() . '/inc/theme-extrafunc.php';
// require_once get_template_directory() . '/inc/theme-htmlcompress.php';
require_once get_template_directory() . '/inc/template.php';
// require_once get_template_directory() . '/inc/shortcode.php';
// require_once get_template_directory() . '/inc/option.php';
// require_once get_template_directory() . '/inc/metabox.php';
require_once get_template_directory() . '/inc/cptui.php';
require_once get_template_directory() . '/inc/widget.php';
require_once get_template_directory() . '/inc/event.php';





function sujoyroy_footer_admin () {
echo '<p>Developed By <stron>Sujoy Roy</strong> | Powered by : <a href="#" target="_blank">Sujoy Roy</a></p>';
}
add_filter('admin_footer_text', 'sujoyroy_footer_admin');
    
// Theme Support  
function sujoyroy_custom_dashboard_widgets() {
    global $wp_meta_boxes;
     
    wp_add_dashboard_widget('custom_help_widget', 'Theme Support', 'sujoy_dashboard_help');
    }
     
    function sujoy_dashboard_help() {
    echo '<p>Welcome to <strong>'. get_bloginfo('name'). '!</strong> Need help? Contact the developer <a href="mailto:get2222sujoy@gmail.com">here</a>. For WordPress Theme & Plugin Development Visit: <a href="#" target="_blank">Sujoy Roy</a></p>';
}
add_action('wp_dashboard_setup', 'sujoyroy_custom_dashboard_widgets');



    add_filter('site_transient_update_plugins', 'my_remove_update_nag');
    function my_remove_update_nag($value) {
     unset($value->response[ 'advanced-custom-fields-pro/acf.php' ]);
     return $value;
    }

