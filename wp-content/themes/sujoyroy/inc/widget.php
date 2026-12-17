<?php 

if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}



 //Search Form widget

 class Sujoyroy_Search_Form_Widget extends WP_Widget {
 
    function __construct() {
 
        parent::__construct(
            'sujoyroy_search',  // Base ID
            'Theme Search Form'   // Name
        );
 
        add_action( 'widgets_init', function() {
            register_widget( 'Sujoyroy_Search_Form_Widget' );
        });
 
    }
 
    public $args = array(
        'before_title'  => '<h3>',
        'after_title'   => '<h3>',
        'before_widget' => '<div class="sidebar_widget_style2"><div class="blog_widget">',
        'after_widget'  => '</div></div>',
    );
 
    public function widget( $args, $instance ) {
 
        echo $args['before_widget'];
 
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
 
        echo get_template_part('search-form');
 
        echo $args['after_widget'];
 
    }
 
    public function form( $instance ) {
 
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( '', 'sujoyroy' );
        ?>
        <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'sujoyroy' ); ?></label>
        <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
 
    }
 
    public function update( $new_instance, $old_instance ) {
 
        $instance = array();
 
        $instance['title'] = ( !empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['text'] = ( !empty( $new_instance['text'] ) ) ? $new_instance['text'] : '';
 
        return $instance;
    }
 
}
$my_widget = new Sujoyroy_Search_Form_Widget();
//End Search Form widget



//Category widget


class Sujoyroy_Category_Widget extends WP_Widget {
 
    function __construct() {
 
        parent::__construct(
            'sujoyroy_search_form',  // Base ID
            'Theme Category'   // Name
        );
 
        add_action( 'widgets_init', function() {
            register_widget( 'Sujoyroy_Category_Widget' );
        });
 
    }
 
    public $args = array(
        'before_title'  => '<h3>',
        'after_title'   => '<h3>',
        'before_widget' => '<div class="sidebar_widget_style2"><div class="blog_widget">',
        'after_widget'  => '</div></div>',
    );
 
    public function widget( $args, $instance ) {
 
        echo $args['before_widget'];
 
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
 
        echo get_template_part('inc/widget/categorywp');
 
        echo $args['after_widget'];
 
    }
 
    public function form( $instance ) {
 
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( '', 'sujoyroy' );
        ?>
        <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'sujoyroy' ); ?></label>
        <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
 
    }
 
    public function update( $new_instance, $old_instance ) {
 
        $instance = array();
 
        $instance['title'] = ( !empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['text'] = ( !empty( $new_instance['text'] ) ) ? $new_instance['text'] : '';
 
        return $instance;
    }
 
}
$my_widget = new Sujoyroy_Category_Widget();

// End Category Widget

// Start Popular Post Widget

class Sujoyroy_Popular_Post_Widget extends WP_Widget {
 
    function __construct() {
 
        parent::__construct(
            'Sujoyroy_Popular_Post',  // Base ID
            'Theme Popular Post'   // Name
        );
 
        add_action( 'widgets_init', function() {
            register_widget( 'Sujoyroy_Popular_Post_Widget' );
        });
 
    }
 
    public $args = array(
        'before_title'  => '<h3>',
        'after_title'   => '<h3>',
        'before_widget' => '<div class="sidebar_widget_style2"><div class="blog_widget">',
        'after_widget'  => '</div></div>',
    );
 
    public function widget( $args, $instance ) {
 
        echo $args['before_widget'];
 
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
 
        echo get_template_part('inc/widget/popularpostwp');
 
        echo $args['after_widget'];
 
    }
 
    public function form( $instance ) {
 
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( '', 'sujoyroy' );
        ?>
        <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'sujoyroy' ); ?></label>
        <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
 
    }
 
    public function update( $new_instance, $old_instance ) {
 
        $instance = array();
 
        $instance['title'] = ( !empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['text'] = ( !empty( $new_instance['text'] ) ) ? $new_instance['text'] : '';
 
        return $instance;
    }
 
}
$my_widget = new Sujoyroy_Popular_Post_Widget();

// End Popular Post


// Start Recent Post Widget
class Sujoyroy_Recent_Post_Widget extends WP_Widget {
 
    function __construct() {
 
        parent::__construct(
            'Sujoyroy_Recent_Post_display',  // Base ID
            'Theme Recent Post'   // Name
        );
 
        add_action( 'widgets_init', function() {
            register_widget( 'Sujoyroy_Recent_Post_Widget' );
        });
 
    }
 
    public $args = array(
        'before_title'  => '<h3>',
        'after_title'   => '<h3>',
        'before_widget' => '<div class="sidebar_widget_style2"><div class="blog_widget">',
        'after_widget'  => '</div></div>',
    );
 
    public function widget( $args, $instance ) {
 
        echo $args['before_widget'];
 
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
 
        echo get_template_part('inc/widget/recentpostwp');
 
        echo $args['after_widget'];
 
    }
 
    public function form( $instance ) {
 
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( '', 'sujoyroy' );
        ?>
        <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'sujoyroy' ); ?></label>
        <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
 
    }
 
    public function update( $new_instance, $old_instance ) {
 
        $instance = array();
 
        $instance['title'] = ( !empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['text'] = ( !empty( $new_instance['text'] ) ) ? $new_instance['text'] : '';
 
        return $instance;
    }
 
}
$my_widget = new Sujoyroy_Recent_Post_Widget();
// End Popular Post

//Start Tag Widget

class Sujoyroy_Tag_Widget extends WP_Widget {
 
    function __construct() {
 
        parent::__construct(
            'Sujoyroy_Tag_Widget',  // Base ID
            'Theme Tag'   // Name
        );
 
        add_action( 'widgets_init', function() {
            register_widget( 'Sujoyroy_Tag_Widget' );
        });
 
    }
 
    public $args = array(
        'before_title'  => '<h3>',
        'after_title'   => '<h3>',
        'before_widget' => '<div class="sidebar_widget_style2"><div class="blog_widget">',
        'after_widget'  => '</div></div>',
    );
 
    public function widget( $args, $instance ) {
 
        echo $args['before_widget'];
 
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
 
        echo get_template_part('inc/widget/tagwp');
 
        echo $args['after_widget'];
 
    }
 
    public function form( $instance ) {
 
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( '', 'sujoyroy' );
        ?>
        <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'sujoyroy' ); ?></label>
        <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
 
    }
 
    public function update( $new_instance, $old_instance ) {
 
        $instance = array();
 
        $instance['title'] = ( !empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['text'] = ( !empty( $new_instance['text'] ) ) ? $new_instance['text'] : '';
 
        return $instance;
    }
 
}
$my_widget = new Sujoyroy_Tag_Widget();

// End Tag Widget



//Facebook Script Injection
function bongga_content_after_body_open_tag() { ?>
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v7.0&appId=320288465265139&autoLogAppEvents=1" nonce="53J70Sw2"></script>  
        <?php }
    add_action('after_body_open_tag', 'bongga_content_after_body_open_tag');
    // End Facebook Script Injection
    
    
    // Facebook page plugin widget
    
    class Fb_Page_Widget extends WP_Widget {
     
        function __construct() {
     
            parent::__construct(
                'facebook_page',  // Base ID
                'Facebook Page'   // Name
            );
     
            add_action( 'widgets_init', function() {
                register_widget( 'Fb_Page_Widget' );
            });
     
        }
     
        public $args = array(
            'before_title'  => '<div class="heading-title mb-3"><h3 class="text-white mb-1">',
            'after_title'   => '</h3></div>',
            'before_widget' => '<div class="footer-col py-3">',
            'after_widget'  => '</div>'
        );
     
        public function widget( $args, $instance ) {
     
            echo $args['before_widget'];
     
            if ( ! empty( $instance['title'] ) ) {
                echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
            }
     
            echo '<div class="textwidget">';
    
            ?>
            <P>
            <div class="fb-page" data-href="<?php echo esc_html__( $instance['text'], 'sujoyroy' ); ?>" data-tabs="" data-width="" data-height="" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
            <blockquote cite="<?php echo esc_html__( $instance['text'], 'sujoyroy' ); ?>" class="fb-xfbml-parse-ignore">
            <a href="<?php echo esc_html__( $instance['text'], 'sujoyroy' ); ?>"></a>
            </blockquote>
            </div>
            </p>
            <?php
    
    
     
            echo '</div>';
     
            echo $args['after_widget'];
     
        }
     
        public function form( $instance ) {
     
            $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( '', 'text_domain' );
            $text = ! empty( $instance['text'] ) ? $instance['text'] : esc_html__( '', 'sujoyroy' );
            ?>
            <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'text_domain' ); ?></label>
                <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
            </p>
            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'Text' ) ); ?>"><?php echo esc_html__( 'Enter Your Facebook Page Url:', 'sujoyroy' ); ?></label>
                <input placeholder="<?php echo esc_html__( 'Enter Your Facebook Page Url', 'sujoyroy' ); ?>" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'text' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'text' ) ); ?>" type="text" cols="30" rows="10" value="<?php echo esc_attr( $text ); ?>">
            </p>
            
            <?php
     
        }
     
        public function update( $new_instance, $old_instance ) {
     
            $instance = array();
     
            $instance['title'] = ( !empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
            $instance['text'] = ( !empty( $new_instance['text'] ) ) ? $new_instance['text'] : '';
     
            return $instance;
        }
     
    }
    $my_widget = new Fb_Page_Widget();
    
    //End Facebook page plugin widget
    
    //Facebook page plugin timeline widget
    
    
    class Fb_Page_Timeline_Widget extends WP_Widget {
     
        function __construct() {
     
            parent::__construct(
                'facebook_timeline',  // Base ID
                'Facebook Timeline'   // Name
            );
     
            add_action( 'widgets_init', function() {
                register_widget( 'Fb_Page_Timeline_Widget' );
            });
     
        }
     
        public $args = array(
            'before_title'  => '<div class="heading-title mb-3"><h3 class="text-white mb-1">',
            'after_title'   => '</h3></div>',
            'before_widget' => '<div class="footer-col py-3">',
            'after_widget'  => '</div>'
        );
     
        public function widget( $args, $instance ) {
     
            echo $args['before_widget'];
     
            if ( ! empty( $instance['title'] ) ) {
                echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
            }
     
            echo '<div class="textwidget">';
    
            ?>
            <P>
            <div class="fb-page" data-href="<?php echo esc_html__( $instance['text'], 'sujoyroy' ); ?>" data-tabs="timeline" data-width="" data-height="" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
            <blockquote cite="<?php echo esc_html__( $instance['text'], 'sujoyroy' ); ?>" class="fb-xfbml-parse-ignore">
            <a href="<?php echo esc_html__( $instance['text'], 'sujoyroy' ); ?>"></a>
            </blockquote>
            </div>
            </p>
            <?php
    
    
     
            echo '</div>';
     
            echo $args['after_widget'];
     
        }
     
        public function form( $instance ) {
     
            $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( '', 'text_domain' );
            $text = ! empty( $instance['text'] ) ? $instance['text'] : esc_html__( '', 'sujoyroy' );
            ?>
            <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'text_domain' ); ?></label>
                <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
            </p>
            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'Text' ) ); ?>"><?php echo esc_html__( 'Enter Your Facebook Page Url:', 'sujoyroy' ); ?></label>
                <input placeholder="<?php echo esc_html__( 'Enter Your Facebook Page Url', 'sujoyroy' ); ?>" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'text' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'text' ) ); ?>" type="text" cols="30" rows="10" value="<?php echo esc_attr( $text ); ?>">
            </p>
            
            <?php
     
        }
     
        public function update( $new_instance, $old_instance ) {
     
            $instance = array();
     
            $instance['title'] = ( !empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
            $instance['text'] = ( !empty( $new_instance['text'] ) ) ? $new_instance['text'] : '';
     
            return $instance;
        }
     
    }
    $my_widget = new Fb_Page_Timeline_Widget();
    
    // End Facebook page plugin timeline widget
    
    
    // Start Contact Info Widget
    
    
    class Contact_Info_Widget extends WP_Widget {
     
        function __construct() {
     
            parent::__construct(
                'contact_info',  // Base ID
                'Contact Info'   // Name
            );
     
            add_action( 'widgets_init', function() {
                register_widget( 'Contact_Info_Widget' );
            });
     
        }
     
        public $args = array(
            'before_title'  => '<div class="heading-title mb-3"><h3 class="text-white mb-1">',
            'after_title'   => '</h3></div>',
            'before_widget' => '<div class="footer-col py-3">',
            'after_widget'  => '</div>'
        );
     
        public function widget( $args, $instance ) {
     
            echo $args['before_widget'];
     
            if ( ! empty( $instance['title'] ) ) {
                echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
            }
     
            echo '<div class="textwidget">';
            ?>
    
            <ul class="get-in-touch-list">
            <li class="d-flex align-items-center py-2"><span class="fas fa-map-marker-alt mr-2"></span> <?php echo esc_html__( $instance['text'], 'sujoyroy' ); ?></li>
            <li class="d-flex align-items-center py-2"><span class="fas fa-envelope mr-2"></span> <?php echo esc_html__( $instance['emailid'], 'sujoyroy' ); ?></li>
            <li class="d-flex align-items-center py-2"><span class="fas fa-phone-square mr-2"></span> <?php echo esc_html__( $instance['text_two'], 'sujoyroy' ); ?></li>
            </ul>
    
            <?php
     
            echo '</div>';
     
            echo $args['after_widget'];
     
        }
     
        public function form( $instance ) {
     
            $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Contact Info', 'sujoyroy' );
    
            if ( isset( $instance[ 'text' ] ) ) {
                $text = $instance[ 'text' ];
            }
            else {
                $text = __( '14K Shibapriya Chatterjee Road Sarsuna Kolkata - 700 061', 'sujoyroy' );
            }
    
            if ( isset( $instance[ 'emailid' ] ) ) {
                $emailid = $instance[ 'emailid' ];
            }
            else {
                $emailid = __( 'get2222sujoy@gmail.com', 'sujoyroy' );
            }
            
            if ( isset( $instance[ 'text_two' ] ) ) {
                $text_two = $instance[ 'text_two' ];
            }
            else {
                $text_two = __( '8777875955', 'sujoyroy' );
            }
    
    
            
            ?>
    
            <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'sujoyroy' ); ?></label>
                <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
            </p>
            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'Text' ) ); ?>"><?php echo esc_html__( 'Address:', 'sujoyroy' ); ?></label>
                <input placeholder="<?php echo esc_html__( 'Enter Your Address', 'sujoyroy' ); ?>" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'text' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'text' ) ); ?>" type="text" cols="30" rows="10" value="<?php echo esc_attr( $text ); ?>">
            </p>
             <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'emailid' ) ); ?>"><?php echo esc_html__( 'Email Id:', 'sujoyroy' ); ?></label>
                <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'emailid' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'emailid' ) ); ?>" type="text" cols="30" rows="10" value="<?php echo esc_attr( $emailid ); ?>">
            </p>
            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'contactno' ) ); ?>"><?php echo esc_html__( 'Contact No:', 'sujoyroy' ); ?></label>
                <input placeholder="<?php echo esc_html__( 'Enter Your Contact No', 'sujoyroy' ); ?>" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'text_two' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'text_two' ) ); ?>" type="text" cols="30" rows="10" value="<?php echo esc_attr( $text_two ); ?>">
            </p>
    
            <?php
     
        }
        
     
        public function update( $new_instance, $old_instance ) {
     
            $instance = array();
            
            $instance['title'] = ( !empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
            $instance['text'] = ( !empty( $new_instance['text'] ) ) ? $new_instance['text'] : '';
            $instance['emailid'] = ( !empty( $new_instance['emailid'] ) ) ? $new_instance['emailid'] : 'get2222sujoy@gmail.com';
            $instance['text_two'] = ( !empty( $new_instance['text_two'] ) ) ? $new_instance['text_two'] : '';
            
            return $instance;
        }
    
    
     
    }
    $my_widget = new Contact_Info_Widget();
    
    // End Contact Info Widget

//Nav Menu Widget

class Sujoyroy_Theme_Navigation_widget extends WP_Widget {

    function __construct() {
        $widget_ops = array( 'description' => __('Use this widget to add one of your custom menu as a link list widget.') );
        parent::__construct( 'custom_menu_widget-1', __('Theme Navigation'), $widget_ops );
    }

    function widget($args, $instance) {
        // Get menu
        $nav_menu = ! empty( $instance['nav_menu'] ) ? wp_get_nav_menu_object( $instance['nav_menu'] ) : false;

        if ( !$nav_menu )
            return;

        $instance['title'] = apply_filters( 'widget_title', empty( $instance['title'] ) ? '' : $instance['title'], $instance, $this->id_base );



        echo $args['before_widget'];

        if ( !empty($instance['title']) )
            echo $args['before_title'] . $instance['title'] . $args['after_title'];

        wp_nav_menu( array( 
            'container'            => 'div',
            'container_class'      => 'categories_widget',
            'before'               => '',
            'after'                => '',
            'link_before'          => '',
            'link_after'           => '<i class="fa fa-angle-right" aria-hidden="true"></i>',
            'menu' => $nav_menu
            ) );

        echo $args['after_widget'];

    }

    function update( $new_instance, $old_instance ) {
        $instance['title'] = strip_tags( stripslashes($new_instance['title']) );
        $instance['nav_menu'] = (int) $new_instance['nav_menu'];
        return $instance;
    }

    function form( $instance ) {
        $title = isset( $instance['title'] ) ? $instance['title'] : '';
        $nav_menu = isset( $instance['nav_menu'] ) ? $instance['nav_menu'] : '';

        // Get menus
        $menus = get_terms( 'nav_menu', array( 'hide_empty' => false ) );

        // If no menus exists, direct the user to go and create some.
        if ( !$menus ) {
            echo '<p>'. sprintf( __('No menus have been created yet. <a href="%s">Create some</a>.'), admin_url('nav-menus.php') ) .'</p>';
            return;
        }
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:') ?></label>
            <input type="text" class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" value="<?php echo $title; ?>" />
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('nav_menu'); ?>"><?php _e('Select Menu:'); ?></label>
            <select id="<?php echo $this->get_field_id('nav_menu'); ?>" name="<?php echo $this->get_field_name('nav_menu'); ?>">
        <?php
            foreach ( $menus as $menu ) {
                $selected = $nav_menu == $menu->term_id ? ' selected="selected"' : '';
                echo '<option'. $selected .' value="'. $menu->term_id .'">'. $menu->name .'</option>';
            }
        ?>
            </select>
        </p>
        <?php
    }
}

add_action( 'widgets_init', 'sujoyroy_register_widgets' );

function sujoyroy_register_widgets() {

      register_widget( 'Sujoyroy_Theme_Navigation_widget' );

}

//End Nav Menu Widget


// Start Social Share
    
class Sujoyroy_Social_Share_Widget extends WP_Widget {
 
    function __construct() {
 
        parent::__construct(
            'Sujoyroy_Social_Share_Widget',  // Base ID
            'Theme Social Share'   // Name
        );
 
        add_action( 'widgets_init', function() {
            register_widget( 'Sujoyroy_Social_Share_Widget' );
        });
 
    }
 
    public $args = array(
        'before_title'  => '<h3>',
        'after_title'   => '<h3>',
        'before_widget' => '<div class="sidebar_widget_style2"><div class="blog_widget">',
        'after_widget'  => '</div></div>',
    );
 
    public function widget( $args, $instance ) {
 
        echo $args['before_widget'];
 
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
 
        echo sujoroy_custom_share_btn();
 
        echo $args['after_widget'];
 
    }
 
    public function form( $instance ) {
 
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( '', 'sujoyroy' );
        ?>
        <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'sujoyroy' ); ?></label>
        <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
 
    }
 
    public function update( $new_instance, $old_instance ) {
 
        $instance = array();
 
        $instance['title'] = ( !empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['text'] = ( !empty( $new_instance['text'] ) ) ? $new_instance['text'] : '';
 
        return $instance;
    }
 
}
$my_widget = new Sujoyroy_Social_Share_Widget();

// End Social Share




// Start fb and twiiter widget



class Facebook_Page_Plugin_Widget extends WP_Widget {
 
    function __construct() {
 
        parent::__construct(
            'facebook_page_plugin',  // Base ID
            'Facebook Page Plugin'   // Name
        );
 
        add_action( 'widgets_init', function() {
            register_widget( 'Facebook_Page_Plugin_Widget' );
        });
 
    }
 
    public $args = array(
        'before_title'  => '<h4 class="widgettitle">',
        'after_title'   => '</h4>',
        'before_widget' => '<div class="widget-wrap">',
        'after_widget'  => '</div></div>'
    );
 
    public function widget( $args, $instance ) {
 
        echo $args['before_widget'];
 
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
 
        echo '<div class="textwidget">';
        ?>
		<div id="fb-root"></div>
		<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v8.0" nonce="ktdPe2hx"></script>
		
		<div class="fb-page" 
		data-href="<?php echo esc_html__( $instance['url'], 'sujoy_social_feed_plugin' ); ?>" 
		data-tabs="<?php echo esc_html__( $instance['option'], 'sujoy_social_feed_plugin' ); ?>" 
		data-width="<?php echo esc_html__( $instance['width'], 'sujoy_social_feed_plugin' ); ?>" 
		data-height="<?php echo esc_html__( $instance['height'], 'sujoy_social_feed_plugin' ); ?>" 
		data-small-header="<?php echo esc_html__( $instance['smallheader'], 'sujoy_social_feed_plugin' ); ?>" 
		data-adapt-container-width="true" 
		data-hide-cover="<?php echo esc_html__( $instance['hidecover'], 'sujoy_social_feed_plugin' ); ?>" 
		data-show-facepile="<?php echo esc_html__( $instance['facepile'], 'sujoy_social_feed_plugin' ); ?>">
		<blockquote cite="<?php echo esc_html__( $instance['url'], 'sujoy_social_feed_plugin' ); ?>" class="fb-xfbml-parse-ignore">
		<a href="<?php echo esc_html__( $instance['url'], 'sujoy_social_feed_plugin' ); ?>"></a>
		</blockquote>
		</div>

        <!-- <a class="twitter-timeline" data-height="<?php echo esc_html__( $instance['height'], 'sujoy_social_feed_plugin' ); ?>" data-theme="<?php echo esc_html__( $instance['option'], 'sujoy_social_feed_plugin' ); ?>" href="<?php echo esc_html__( $instance['text'], 'sujoy_social_feed_plugin' ); ?>">Tweets</a> 
        <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script> -->


        <?php
        echo '</div>';
 
        echo $args['after_widget'];
 
    }
 
    public function form( $instance ) {
 
		$title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( '', 'sujoy_social_feed_plugin' );
        $url = ! empty( $instance['url'] ) ? $instance['url'] : esc_html__( '', 'sujoy_social_feed_plugin' );
        $option = ! empty( $instance['option'] ) ? $instance['option'] : esc_html__( '', 'sujoy_social_feed_plugin' );
		$width = ! empty( $instance['width'] ) ? $instance['width'] : esc_html__( '', 'sujoy_social_feed_plugin' );
		$height = ! empty( $instance['height'] ) ? $instance['height'] : esc_html__( '', 'sujoy_social_feed_plugin' );
		$hidecover = ! empty( $instance['hidecover'] ) ? $instance['hidecover'] : esc_html__( 'false', 'sujoy_social_feed_plugin' );
		$smallheader = ! empty( $instance['smallheader'] ) ? $instance['smallheader'] : esc_html__( 'false', 'sujoy_social_feed_plugin' );
		$facepile = ! empty( $instance['facepile'] ) ? $instance['facepile'] : esc_html__( 'true', 'sujoy_social_feed_plugin' );
        ?>
        <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'sujoy_social_feed_plugin' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'url' ) ); ?>"><?php echo esc_html__( 'Enter Profile Url:', 'sujoy_social_feed_plugin' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'url' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'url' ) ); ?>" type="text" value="<?php echo esc_attr( $url ); ?>">
           
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'option' ) ); ?>"><?php echo esc_html__( 'Select Display Tab', 'sujoy_social_feed_plugin' ); ?></label> 
            <select style="margin-left:10px;" name="<?php echo esc_attr( $this->get_field_name( 'option' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'option' ) ); ?>">
            <option value='timeline'<?php echo ($option=='timeline')?'selected':''; ?>>timeline</option>
			<option value='events'<?php echo ($option=='events')?'selected':''; ?>>events</option>
			<option value='messages'<?php echo ($option=='messages')?'selected':''; ?>>messages</option>
			<option value='none'<?php echo ($option=='none')?'selected':''; ?>>none</option>
            </select>
        </p>
       
            <label for="<?php echo esc_attr( $this->get_field_id( 'height' ) ); ?>"><?php echo esc_html__( 'Set Facebook Feed Width & Height (Px), Default value is width: 340px, height:500px. The pixel width of the plugin. Min. is 180 & Max. is 500, The pixel height of the plugin. Min. is 70.', 'text_domain' ); ?></label>
		</p>
		<p>    
			<input style="width:30%; margin-left:10px;" placeholder="340" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'width' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'width' ) ); ?>" type="number" value="<?php echo esc_attr( $width ); ?>">
			<input style="width:30%; margin-left:10px;" placeholder="500" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'height' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'height' ) ); ?>" type="number" value="<?php echo esc_attr( $height ); ?>">  
        </p>
		<p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'hidecover' ) ); ?>"><?php echo esc_html__( 'Hide cover photo in the header, default is false.', 'text_domain' ); ?></label></br>
            <select style="margin-left:10px;" name="<?php echo esc_attr( $this->get_field_name( 'hidecover' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'hidecover' ) ); ?>">
            <option value='false'<?php echo ($hidecover=='false')?'selected':''; ?>>false</option>
			<option value='true'<?php echo ($hidecover=='true')?'selected':''; ?>>true</option>
            </select>
        </p>
		<p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'smallheader' ) ); ?>"><?php echo esc_html__( 'Use the small header instead, default is false.', 'text_domain' ); ?></label></br>
            <select style="margin-left:10px;" name="<?php echo esc_attr( $this->get_field_name( 'smallheader' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'smallheader' ) ); ?>">
            <option value='false'<?php echo ($smallheader=='false')?'selected':''; ?>>false</option>
			<option value='true'<?php echo ($smallheader=='true')?'selected':''; ?>>true</option>
            </select>
        </p>
		<p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'facepile' ) ); ?>"><?php echo esc_html__( 'Show profile photos when friends like this, default is true.', 'text_domain' ); ?></label></br>
            <select style="margin-left:10px;" name="<?php echo esc_attr( $this->get_field_name( 'facepile' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'facepile' ) ); ?>">
            <option value='true'<?php echo ($facepile =='true')?'selected':''; ?>>true</option>
			<option value='false'<?php echo ($facepile =='false')?'selected':''; ?>>false</option>
            </select>
        </p>
		
		   
        
        <?php
 
    }
 
    public function update( $new_instance, $old_instance ) {
 
        $instance = array();
 
		$instance['title'] = ( !empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['url'] = ( !empty( $new_instance['url'] ) ) ? $new_instance['url'] : '';
        $instance['option'] = ( !empty( $new_instance['option'] ) ) ? $new_instance['option'] : '';
		$instance['width'] = ( !empty( $new_instance['width'] ) ) ? $new_instance['width'] : '';
		$instance['height'] = ( !empty( $new_instance['height'] ) ) ? $new_instance['height'] : '';
		$instance['hidecover'] = ( !empty( $new_instance['hidecover'] ) ) ? $new_instance['hidecover'] : '';
		$instance['smallheader'] = ( !empty( $new_instance['smallheader'] ) ) ? $new_instance['smallheader'] : '';
		$instance['facepile'] = ( !empty( $new_instance['facepile'] ) ) ? $new_instance['facepile'] : '';
	
 
        return $instance;
    }
 
}
$my_widget = new Facebook_Page_Plugin_Widget();



class Twitter_Widget extends WP_Widget {
 
    function __construct() {
 
        parent::__construct(
            'twitter_widget',  // Base ID
            'Twitter Widget'   // Name
        );
 
        add_action( 'widgets_init', function() {
            register_widget( 'twitter_widget' );
        });
 
    }
 
    public $args = array(
        'before_title'  => '<h4 class="widgettitle">',
        'after_title'   => '</h4>',
        'before_widget' => '<div class="widget-wrap">',
        'after_widget'  => '</div></div>'
    );
 
    public function widget( $args, $instance ) {
 
        echo $args['before_widget'];
 
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
 
        echo '<div class="textwidget">';
        ?>
        <a class="twitter-timeline" data-height="<?php echo esc_html__( $instance['height'], 'text_domain' ); ?>" data-theme="<?php echo esc_html__( $instance['option'], 'text_domain' ); ?>" href="<?php echo esc_html__( $instance['text'], 'text_domain' ); ?>">Tweets</a> 
        <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
        <?php
        echo '</div>';
 
        echo $args['after_widget'];
 
    }
 
    public function form( $instance ) {
 
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( '', 'text_domain' );
        $text = ! empty( $instance['text'] ) ? $instance['text'] : esc_html__( '', 'text_domain' );
        $option = ! empty( $instance['option'] ) ? $instance['option'] : esc_html__( '', 'text_domain' );
        $height = ! empty( $instance['height'] ) ? $instance['height'] : esc_html__( '', 'text_domain' );
        ?>
        <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'text_domain' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'Text' ) ); ?>"><?php echo esc_html__( 'Enter Profile Url:', 'text_domain' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'text' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'text' ) ); ?>" type="text" value="<?php echo esc_attr( $text ); ?>">
           
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'option' ) ); ?>"><?php echo esc_html__( 'Select Timeline Color:', 'text_domain' ); ?></label> 
            <select style="margin-left:10px;" name="<?php echo esc_attr( $this->get_field_name( 'option' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'option' ) ); ?>">
            <option value='light'<?php echo ($option=='light')?'selected':''; ?>>light</option>
            <option value='dark'<?php echo ($option=='dark')?'selected':''; ?>>dark</option>
            </select>
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'height' ) ); ?>"><?php echo esc_html__( 'Set Twitter Feed Height (Px):', 'text_domain' ); ?></label>
            <input style="width:30%; margin-left:10px;" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'height' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'height' ) ); ?>" type="number" value="<?php echo esc_attr( $height ); ?>">
           
        </p>
           
        
        <?php
 
    }
 
    public function update( $new_instance, $old_instance ) {
 
        $instance = array();
 
        $instance['title'] = ( !empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['text'] = ( !empty( $new_instance['text'] ) ) ? $new_instance['text'] : '';
        $instance['option'] = ( !empty( $new_instance['option'] ) ) ? $new_instance['option'] : '';
        $instance['height'] = ( !empty( $new_instance['height'] ) ) ? $new_instance['height'] : '';
 
        return $instance;
    }
 
}
$my_widget = new Twitter_Widget();















