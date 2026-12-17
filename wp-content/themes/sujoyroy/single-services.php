<?php 
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}
get_header();
get_template_part('inc/pagebanner');  ?>

<div id="blog" class="section pb_70"><div class="container"><div class="row">

<?php if(have_posts()): ?>
    <div class="col-lg-9">
        <?php while(have_posts()): the_post(); ?>
                <div class="blog_post blog_style2">
                        <div class="blog_img">
                                <?php the_post_thumbnail('full', ['class'=>'img-fluid']); ?>
                        </div>
                        <div class="blog_content">
                            <div class="blog_text">
                                <h3 class="blog_title"><?php the_title(); ?></h3>
                                <?php the_content(); 
                                edit_post_link( 'Edit Page', '<p class="mt-2">', '</p>', null, null ); ?>
                            </div>
                        </div>
                </div>
        <?php endwhile; ?>
        <!-- <div class="blog_post blog_style2">
             post_navigation
        </div> -->
        <?php if ( comments_open() || get_comments_number() ) {
                comments_template();
        } ?>

    </div>

<?php else: ?>
  <div class="col-md-9 text-center"><h2><?php echo esc_html_e('No Post Found'); ?></h2></div>
<?php endif; ?>
    <?php get_sidebar(); ?>
    
</div></div></div>
<?php get_footer(); ?>
