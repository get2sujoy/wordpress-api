<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
} ?>
<?php $recentpost_args = array( 'post_type' => 'post', 'order' => 'desc', 'posts_per_page' => '5',); 
$recentpost_query = new WP_Query( $recentpost_args ); ?>
<div class="recent_news_widget">
    <div class="recent_inner">
                <?php while($recentpost_query->have_posts()): $recentpost_query->the_post(); ?>
                    <div class="recent_item">
                        <a href="<?php the_permalink(); ?>"><h4><?php the_title(); ?></h4></a>
                        <h5> <i class="fa fa-calendar"></i> <?php echo get_the_date('F j, Y'); ?></h5>
                    </div> 
                <?php endwhile; wp_reset_postdata(); ?>
    </div>
</div>  