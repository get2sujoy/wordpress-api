<?php get_header();
//echo sujoyroy_frontpage_banner();
get_template_part('inc/pagebanner'); ?>
<div id="about" class="abt-us section p-60"><div class="container">
<?php if(have_posts()): ?>
<div class="row"><?php while (have_posts()) : the_post();  ?>
    <div class="col-lg-4 col-md-12 animation" data-animation="fadeInUp" data-animation-delay="0.1s">
        <?php if(has_post_thumbnail()) { ?>
            <div class="about_img2">
                <?php the_post_thumbnail('full', ['class' => 'img-fluid']); ?>
            </div>
        <?php } ?>            
    </div>
    <div class="<?php if(has_post_thumbnail()){echo 'col-lg-8';} else {echo 'col-lg-12';} ?> animation" data-animation="fadeInUp" data-animation-delay="0.2s">
                <?php the_content(); 
                edit_post_link( 'Edit Page', '<p class="mt-2">', '</p>', null, null ); ?>
    </div>
<?php endwhile; ?></div>
<?php else: ?>
 <h2><?php echo esc_html_e('No Post Found.') ?></h2>
<?php endif; ?>       
</div></div>

<?php get_footer(); ?>