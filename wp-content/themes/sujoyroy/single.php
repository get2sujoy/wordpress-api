<?php 
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}
get_header();
get_template_part('inc/pagebanner');  ?>

<div id="blog" class="section p-60"><div class="container"><div class="row">

<?php if(have_posts()): ?>
    <div class="col-lg-8">
        <?php while(have_posts()): the_post(); ?>
                <div class="blog_post blog_style2">
                        <div class="blog_img">
                                <?php the_post_thumbnail('full', ['class'=>'img-fluid']); ?>
                            <div class="post_category"><?php the_category(); ?></div>
                        </div>
                        <div class="blog_content">
                            <div class="blog_text">
                                <h5 class="blog_title"><?php the_title(); ?></h5>
                                <?php the_content(); 
                                edit_post_link( 'Edit Page', '<p class="mt-2">', '</p>', null, null ); ?>
                                <ul class="list_none blog_meta">
                                <?php $category = get_the_category(); ?>
                                    <li><a href="<?php echo get_category_link($category[0]->cat_ID); ?>"><i class="fa fa-tag" aria-hidden="true"></i></i><?php echo $category[0]->cat_name; ?></a></li>
                                    <li><a href="#"><i class="ion-calendar"></i><?php echo get_the_date('F j, Y'); ?></a></li>
                                    <li><a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" title="<?php echo esc_attr( get_the_author() ); ?>"><i class="fas fa-user"></i> <?php the_author(); ?></a></li>
                                </ul>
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
