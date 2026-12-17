<?php get_header();
//echo sujoyroy_frontpage_banner();
get_template_part('inc/pagebanner'); ?>

    <!-- about us -->
    <section class="blog-pg p-60">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    
                    <?php if(have_posts()): ?>
                    <?php while(have_posts()): the_post(); ?>

                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-4 shadow-sm">
                                    <div class="img-bx">
                                        <?php the_post_thumbnail(); ?>
                                    </div>
                                    <div class="card-body">
                                        <div class="col p-4 d-flex flex-column position-static">
                                        <strong class="d-inline-block mb-2 text-primary"><?php the_category(); ?></strong>
                                        <?php the_title( '<h3 class="mb-0">', '</h3>' ); ?>
                                        <div class="mb-1 text-muted">Posted on <?php the_time( 'l, F jS, Y' ); ?></div>
                                        <p class="card-text mb-auto"><?php echo sujoyroy_max_charlength_excerpt(120); ?></p>
                                        <a href="<?php the_permalink(); ?>" class="stretched-link">Continue Reading</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                      <div class="row"><div class="col-12"><?php echo sujoyroy_archieve_pagination(); ?></div></div>
					<?php wp_reset_query(); ?>
                    <?php else: ?>
                        <div class="row"><?php echo esc_html_e( 'No Post Found.' ); ?></div>
                    <?php endif; ?>

                </div>
                <?php get_sidebar(); ?>
            </div>
        </div>
    </section>




<?php get_footer();