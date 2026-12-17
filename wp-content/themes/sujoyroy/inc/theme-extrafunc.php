<?php

if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}



function sujoyroy_max_charlength_excerpt($charlength) {
    $excerpt = get_the_excerpt();
    $charlength++;

    if ( mb_strlen( $excerpt ) > $charlength ) {
        $subex = mb_substr( $excerpt, 0, $charlength - 5 );
        $exwords = explode( ' ', $subex );
        $excut = - ( mb_strlen( $exwords[ count( $exwords ) - 1 ] ) );
        if ( $excut < 0 ) {
            echo mb_substr( $subex, 0, $excut );
        } else {
            echo $subex;
        }
        // echo '[...]';
    } else {
        echo $excerpt;
    }
}

/*======== Banner Title ========*/
function sujoyroy_banner_title() {
    if(is_archive() ) :
        the_archive_title( '<h1 class="banner-title">', '</h1>' );
        elseif (is_home()) : { ?>
         <h1 class="banner-title"><?php echo single_post_title(); ?></h1>
          <?php } elseif ( is_category() ) :
        the_category();
        elseif(is_tag() ) :
          the_tags( '<h1 class="banner-title">', ' | ', '</h1>' );
        elseif(is_tag() ) :
            the_tags( '<h1 class="banner-title">', ' | ', '</h1>' );
        elseif(is_single() ) :
          the_title('<h1 class="banner-title">', '</h1>');
        elseif(is_search()) :
           ?><h1 class="banner-title"><?php echo the_search_query();?></h1><?php
        else :
          the_title('<h1 class="banner-title">', '</h1>');
        endif;
}


/*== Breadcrumb ==*/
function  sujoyroy_breadcrumb() {
    echo '<li>';
    echo '<a href="'.home_url().'" rel="dofollow">Home</a>';
    echo '</li>';
    echo '<b>/</b>';
    if (is_category() || is_single()) {
        echo '<li>';
           if(has_category()){
              the_category(' &bull; ');
           } else {
             $post_type = get_post_type( get_the_ID() );
             $posttypelink = home_url();
             echo '<a href="'.$posttypelink.'/'.$post_type.'" rel="dofollow">'.$post_type.'</a>';
             echo '</li>';
           }
           if (is_single()) {
            echo '<b>/</b>';
              echo '<li>';
              the_title();
              echo '</li>';
           }
    
    } elseif (is_home()) {
        echo '<li>';
        echo single_post_title();
        echo '</li>';
    } elseif (is_page()) {
        echo '<li>';
        echo the_title();
        echo '</li>';
    }  elseif(is_tag()){
        echo '<li>';
        echo single_tag_title();
        echo '</li>';
    } elseif (is_search()) {
        echo '<li>';
        echo "Search Results for... ";
        echo '"<em>';
        echo the_search_query();
        echo '</em>"';
        echo '</li>';
    }
}

function is_post_type($type){
    global $wp_query;
    if($type == get_post_type($wp_query->post->ID)) 
        return true;
    return false;
}


// Theme pagination
function sujoyroy_custom_pagination() {
    global $blogquery;
    $big = 999999999; // need an unlikely integer
    $pages = paginate_links( array(
            'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
            'format' => '?paged=%#%',
            'current' => max( 1, get_query_var('paged') ),
            'total' => $blogquery->max_num_pages,
            'prev_next' => false,
            'type'  => 'array',
            'prev_next'   => TRUE,
            'prev_text'    => __('« Previous'),
            'next_text'    => __('Next »'),
        ) );
        if( is_array( $pages ) ) {
            $paged = ( get_query_var('paged') == 0 ) ? 1 : get_query_var('paged');
            echo '<ul class="pagination">';
            foreach ( $pages as $page ) { ?>
                <li class="page-link"><?php echo $page; ?></li>
            <?php }
           echo '</ul>';
        }
}

// Theme pagination
function sujoyroy_archieve_pagination() {
    global $wp_query;
    $big = 999999999; // need an unlikely integer
    $pages = paginate_links( array(
            'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
            'format' => '?paged=%#%',
            'current' => max( 1, get_query_var('paged') ),
            'total' => $wp_query->max_num_pages,
            'prev_next' => false,
            'type'  => 'array',
            'prev_next'   => TRUE,
            'prev_text'    => __('« Previous'),
            'next_text'    => __('Next »'),
        ) );
        if( is_array( $pages ) ) {
            $paged = ( get_query_var('paged') == 0 ) ? 1 : get_query_var('paged');
            echo '<ul class="pagination">';
            foreach ( $pages as $page ) { ?>
                <li class="page-link"><?php echo $page; ?></li>
            <?php }
           echo '</ul>';
        }
}



function sujoyroy_post_navigation(){
        the_post_navigation( array(
            'next_text' => '<div class="next-text"><span class="meta-nav">' . __( 'Next: ', 'sujoyroy' ) . '</span> ' .    '<span class="post-title">%title</span>'.get_the_post_thumbnail($next_post->ID,'paging-thumb').'</div>',
            'prev_text' =>  '<div class="prev-text"><span class="meta-nav">' . __( 'Previous: ', 'ut' ) . '</span> ' .'<span class="post-title">%title</span>'.get_the_post_thumbnail($previous_post->ID,'paging-thumb').'</div>',
            'in_same_term' => $in_same_term,
            'excluded_terms' => $post_ids
        ) );
        
}


function sujoyroy_set_post_views($postID) {
    $count_key = 'sujoyroy_post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    if($count==''){
        $count = 0;
        delete_post_meta($postID, $count_key);
        add_post_meta($postID, $count_key, '0');
    }else{
        $count++;
        update_post_meta($postID, $count_key, $count);
    }
}
//To keep the count accurate, lets get rid of prefetching
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);

function sujoyroy_track_post_views ($post_id) {
    if ( !is_single() ) return;
    if ( empty ( $post_id) ) {
        global $post;
        $post_id = $post->ID;    
    }
    sujoyroy_set_post_views($post_id);
}
add_action( 'wp_head', 'sujoyroy_track_post_views');


//add share btn 
function sujoroy_custom_share_btn (){ ?>
<ul class="socialshare">
    <li class="mr-2"><a class="button facebook" href="http://www.facebook.com/sharer/sharer.php?s=100&p[url]=<?php echo urlencode(get_permalink()); ?>"><i class="ion-social-facebook"></i></a></li>
	<li class="mr-2"><a class="button twitter" href="https://twitter.com/intent/tweet?text=<?php echo urlencode(get_the_title()); ?>+<?php echo get_permalink(); ?>"><i class="ion-social-twitter"></i></a></li>	
    <li><a class="button linkedin" href="https://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink(); ?>"><i class="ion-social-linkedin"></i></i></a></li>  	
</ul>
<?php }


function sujoyroy_copyright() { ?>
    <div class="copyright">Copyrights © <?php echo date('Y'); ?> <a href="<?php site_url(); ?>"><?php echo bloginfo( 'name' ); ?></a> All rights reserved.</div>
<?php }



// Return an alternate title, without prefix, for every type used in the get_the_archive_title().
add_filter('get_the_archive_title', function ($title) {
    if ( is_category() ) {
        $title = single_cat_title( '', false );
    } elseif ( is_tag() ) {
        $title = single_tag_title( '', false );
    } elseif ( is_author() ) {
        $title = '<span class="vcard">' . get_the_author() . '</span>';
    } elseif ( is_year() ) {
        $title = get_the_date( _x( 'Y', 'yearly archives date format' ) );
    } elseif ( is_month() ) {
        $title = get_the_date( _x( 'F Y', 'monthly archives date format' ) );
    } elseif ( is_day() ) {
        $title = get_the_date( _x( 'F j, Y', 'daily archives date format' ) );
    } elseif ( is_tax( 'post_format' ) ) {
        if ( is_tax( 'post_format', 'post-format-aside' ) ) {
            $title = _x( 'Asides', 'post format archive title' );
        } elseif ( is_tax( 'post_format', 'post-format-gallery' ) ) {
            $title = _x( 'Galleries', 'post format archive title' );
        } elseif ( is_tax( 'post_format', 'post-format-image' ) ) {
            $title = _x( 'Images', 'post format archive title' );
        } elseif ( is_tax( 'post_format', 'post-format-video' ) ) {
            $title = _x( 'Videos', 'post format archive title' );
        } elseif ( is_tax( 'post_format', 'post-format-quote' ) ) {
            $title = _x( 'Quotes', 'post format archive title' );
        } elseif ( is_tax( 'post_format', 'post-format-link' ) ) {
            $title = _x( 'Links', 'post format archive title' );
        } elseif ( is_tax( 'post_format', 'post-format-status' ) ) {
            $title = _x( 'Statuses', 'post format archive title' );
        } elseif ( is_tax( 'post_format', 'post-format-audio' ) ) {
            $title = _x( 'Audio', 'post format archive title' );
        } elseif ( is_tax( 'post_format', 'post-format-chat' ) ) {
            $title = _x( 'Chats', 'post format archive title' );
        }
    } elseif ( is_post_type_archive() ) {
        $title = post_type_archive_title( '', false );
    } elseif ( is_tax() ) {
        $title = single_term_title( '', false );
    } else {
        $title = __( 'Archives' );
    }
    return $title;
});





function custom_login_logo() {
    ?>
    <?php 
     $custom_logo_id = get_theme_mod( 'custom_logo' );
     $logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );
    ?>
    <style type="text/css">
    body.login div#login h1 a {
    background-image: url('<?php echo esc_url( $logo[0] ); ?>'); 
    padding-bottom: 20px;
    background-size: 180px;
    width: 180px;
    height: 96px;
    }
    .login #backtoblog a, .login #nav a {
    color: #ffffff!important;}
    </style>
    <?php
    } 
add_action( 'login_enqueue_scripts', 'custom_login_logo' );


/*== Limit Login ==*/
function unitel_attempted_login( $user, $username, $password ) {
    if ( get_transient( 'attempted_login' ) ) {
        $datas = get_transient( 'attempted_login' );
    
        if ( $datas['tried'] >= 3 ) {
            $until = get_option( '_transient_timeout_' . 'attempted_login' );
            $time = time_to_go( $until );
    
            return new WP_Error( 'too_many_tried',  sprintf( __( '<strong>ERROR</strong>: You have reached authentication limit, you will be able to try again in %1$s.' ) , $time ) );
        }
    }
    
    return $user;
    }
    add_filter( 'authenticate', 'unitel_attempted_login', 30, 3 ); 
    
    function login_failed( $username ) {
    if ( get_transient( 'attempted_login' ) ) {
        $datas = get_transient( 'attempted_login' );
        $datas['tried']++;
    
        if ( $datas['tried'] <= 3 )
            set_transient( 'attempted_login', $datas , 300 );
    } else {
        $datas = array(
            'tried'     => 1
        );
        set_transient( 'attempted_login', $datas , 300 );
    }
    }
    add_action( 'wp_login_failed', 'login_failed', 10, 1 ); 
    
    function time_to_go($timestamp)
    {
    
    // converting the mysql timestamp to php time
    $periods = array(
        "second",
        "minute",
        "hour",
        "day",
        "week",
        "month",
        "year"
    );
    $lengths = array(
        "60",
        "60",
        "24",
        "7",
        "4.35",
        "12"
    );
    $current_timestamp = time();
    $difference = abs($current_timestamp - $timestamp);
    for ($i = 0; $difference >= $lengths[$i] && $i < count($lengths) - 1; $i ++) {
        $difference /= $lengths[$i];
    }
    $difference = round($difference);
    if (isset($difference)) {
        if ($difference != 1)
            $periods[$i] .= "s";
            $output = "$difference $periods[$i]";
            return $output;
    }
    }



    
    
