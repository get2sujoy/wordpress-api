<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
} ?>
<?php $popularpost = new WP_Query( array( 'posts_per_page' => 5, 'meta_key' => 'sujoyroy_post_views_count', 'orderby' => 'meta_value_num', 'order' => 'DESC'  ) ); ?>
<div class="recent_news_widget">
    <div class="recent_inner">
                <?php while($popularpost->have_posts()): $popularpost->the_post(); ?>
                    <div class="recent_item">
                        <a href="<?php the_permalink(); ?>"><h4><?php the_title(); ?></h4></a>
                        <h5> <i class="fa fa-calendar"></i> <?php echo get_the_date('F j, Y'); ?></h5>
                    </div> 
                <?php endwhile; wp_reset_postdata(); ?>
    </div>
</div>  