<?php 
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}
get_header();
get_template_part('inc/pagebanner');  ?>

<div id="blog" class="section pb_70"><div class="container"><div class="row">

<?php if(have_posts()): ?>
    <div class="col-lg-9">
    <div class="row">
        <?php while(have_posts()): the_post(); ?>
            <div class="col-lg-6 col-md-6">
                <div class="blog_post blog_style2">
                        <div class="blog_img">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('full', ['class'=>'img-fluid']); ?>
                            </a>
                            <div class="post_category"><?php the_category(); ?></div>
                        </div>
                        <div class="blog_content">
                            <div class="blog_text">
                                <h5 class="blog_title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                                <ul class="list_none blog_meta">
                                    <li><a href="<?php the_permalink(); ?>"><i class="ion-calendar"></i><?php echo get_the_date('l F j, Y'); ?></a></li>
                                    <?php if(comments_open()) {
                                    echo '<li><a href="'.get_the_permalink().'"><i class="ion-chatboxes"></i>'.get_comments_number().'</a></li>';
                                    } ?>
                                </ul>
                            </div>
                        </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <div class="sujoyroy-pagination"><?php sujoyroy_custom_pagination(); ?></div>
    </div>

<?php else: ?>
  <div class="col-md-9 text-center"><h2><?php echo esc_html_e('No Post Found'); ?></h2></div>
<?php endif; ?>
    <?php get_sidebar(); ?>
    
</div></div></div>
<?php get_footer(); ?>
