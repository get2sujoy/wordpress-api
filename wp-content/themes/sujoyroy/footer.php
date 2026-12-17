	<!-- Main Footer -->
	<footer id="contact" class="main-footer" style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/background/map-pattern.png)">
		<!-- Upper Section -->
		<div class="upper-section">
			<div class="clearfix">
				
				<!-- Info Block -->
				<div class="info-block">
					<div class="block-inner" style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/background/pattern-1.png)">
						<div class="content">
							<div class="icon flaticon-message-1"></div>
							<h4><a href="mailto:<?php the_field('email', 'option'); ?>"><?php the_field('email', 'option'); ?></a></h4>
							<div class="title">Online support</div>
						</div>
					</div>
				</div>
				
				<!-- Info Block -->
				<div class="info-block">
					<div class="block-inner" style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/background/pattern-1.png)">
						<div class="content">
							<div class="icon flaticon-telephone"></div>
							<h4><a href="tel:<?php the_field('phone_number', 'option'); ?>"><?php the_field('phone_number', 'option'); ?></a></h4>
							<div class="title">Hotline Number</div>
						</div>
					</div>
				</div>
				
				<!-- Info Block -->
				<div class="info-block">
					<div class="block-inner" style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/background/pattern-1.png)">
						<div class="content">
							<div class="icon flaticon-placeholder-filled-point"></div>
							<h4>Address <br> <?php the_field('address', 'option'); ?></h4>
						</div>
					</div>
				</div>
				
			</div>
		</div>
		
		<div class="auto-container">
			<!--Widgets Section-->
            <div class="widgets-section">
            	<div class="row clearfix">
                	
                    <!--Column-->
                    <div class="big-column col-lg-5 col-md-12 col-sm-12">
						<div class="row clearfix">
					
							<!-- Footer Column -->
							<div class="footer-column col-lg-7 col-md-6 col-sm-12">
								<div class="footer-widget logo-widget">
									<div class="logo">
										<?php $footer_light_logo = get_field('footer_light_logo', 'option');
										if($footer_light_logo) {
											echo '<a href="'.site_url().'"><img src="'.$footer_light_logo['url'].'" alt="'.$footer_light_logo['alt'].'" /></a>';
										} ?>
									</div>
									<div class="text"><?php the_field('footer_text', 'option'); ?></div>
									
								</div>
							</div>
							
							<!-- Footer Column -->
							<div class="footer-column col-lg-5 col-md-6 col-sm-12">
								<div class="footer-widget links-widget">
									<h4>Quick Links</h4>
									<?php
											wp_nav_menu( array(
															'theme_location'    => 'q-links-menu',
															'container'         => 'false',
															'menu_class'        => 'list-link',
															'menu_id'        => 'q-links-menu',
															'fallback_cb'          => 'sujoyroy_quick_links_menu_fallback',
															'walker'            => new Sujoyroy_Walker_Nav_Menu(),
											) );
									?>
									
								</div>
							</div>
							
						</div>
					</div>
					
					<!--Column-->
                    <div class="big-column col-lg-7 col-md-12 col-sm-12">
						<div class="row clearfix">
						
							<!-- Footer Column -->
							<div class="footer-column col-lg-7 col-md-6 col-sm-12">
								<div class="footer-widget news-widget">
									<h4>Recent Post</h4>
									<div class="widget-content">

									<?php $blog_arg_three = array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 2, ) ?>
									<?php $blog_query_three = new WP_Query( $blog_arg_three ) ?>
									<?php while($blog_query_three->have_posts()): $blog_query_three->the_post(); ?>
										<article class="post">
											<figure class="post-thumb"><a href="<?php the_permalink(); ?>"><?php echo the_post_thumbnail(); ?></a></figure>
											<div class="text"><a href="<?php the_permalink(); ?>"><?php echo sujoyroy_max_charlength_excerpt(70); ?></a></div>
											<div class="post-info"><?php echo get_the_date('F j, Y'); ?></div>
										</article>
									<?php endwhile; wp_reset_query(); ?>
										
										
									</div>
								</div>
							</div>
						
							<!-- Footer Column -->
							<div class="footer-column col-lg-5 col-md-6 col-sm-12">
								<div class="footer-widget logo-widget">
									<h4>Social Media</h4>
									<ul class="social-icons">
										<?php 
											$facebook_url = get_field('facebook_url', 'option');
											$linkedin_url = get_field('linkedin_url', 'option'); 
											$instagram_url = get_field('instagram_url', 'option'); 
											$twitter_url = get_field('twitter_url', 'option'); 

										if($facebook_url) {echo '<li><a href="'.$facebook_url.'"><span class="fab fa-facebook-f"></span></a></li>';}
										if($twitter_url) {echo '<li><a href="'.$twitter_url.'"><span class="fab fa-twitter"></span></a></li>';}
										if($instagram_url) {echo '<li><a href="'.$instagram_url.'"><span class="fab fa-instagram"></span></a></li>';}
										if($linkedin_url) {echo '<li><a href="'.$linkedin_url.'"><span class="fab fa-linkedin"></span></a></li>';}

										?>
									</ul>
								</div>
							</div>
							
						</div>
					</div>
					
				</div>
			</div>
			
		</div>
		
		<!-- Footer Bottom -->
		<div class="footer-bottom-two">
			<div class="auto-container">
				<div class="clearfix">
					<div class="pull-left">
						<?php echo sujoyroy_copyright(); ?>
					</div>
					<div class="pull-right">
						<?php
                            wp_nav_menu( array(
                                            'theme_location'    => 'ft-bm-menu',
                                            'container'         => 'false',
                                            'menu_class'        => 'footer-nav',
                                            'menu_id'        => 'ft-bm-menu',
                                            'fallback_cb'          => 'sujoyroy_footer_bottom_menu_fallback',
                                            'walker'            => new Sujoyroy_Walker_Nav_Menu(),
                             ) );
                        ?>
					</div>
				</div>
			</div>
		</div>
		
	</footer>
	<!-- End Main Footer -->	
	<!-- sidebar cart item -->
	<div class="xs-sidebar-group info-group">
		<div class="xs-overlay xs-bg-black"></div>
		<div class="xs-sidebar-widget">
			<div class="sidebar-widget-container">
				<div class="widget-heading">
					<a href="#" class="close-side-widget">
						X
					</a>
				</div>
				<div class="sidebar-textwidget">
					
					<!-- Sidebar Info Content -->
				<div class="sidebar-info-contents">
					<div class="content-inner">
						<div class="logo">
							<?php $footer_light_logo = get_field('footer_light_logo', 'option');
							if($footer_light_logo) {
								echo '<a href="'.site_url().'"><img src="'.$footer_light_logo['url'].'" alt="'.$footer_light_logo['alt'].'" /></a>';
							} ?>
						</div>
							<p class="text"><?php the_field('footer_text', 'option'); ?></p>
							<a href="<?php the_field('donate_now_button_link', 'option'); ?>" class="theme-btn btn-style-two"><span class="txt">Donate Now</span></a>
						</div>
						<div class="contact-info">
							<h2>Contact Info</h2>
							<ul class="list-style-two">
								<li><span class="icon flaticon-map-1"></span><?php the_field('address', 'option'); ?></li>
								<li><span class="icon flaticon-telephone"></span><?php the_field('phone_number', 'option'); ?></li>
								<li><span class="icon flaticon-message-1"></span><?php the_field('email', 'option'); ?></li>
								<li><span class="icon flaticon-timetable"></span><?php the_field('working_hours', 'option'); ?></li>
							</ul>
						</div>
					</div>
				</div>
					
				</div>
			</div>
		</div>
	</div>
	<!-- END sidebar widget item -->


</div>


<!-- xs modal -->
<div class="zoom-anim-dialog mfp-hide modal-searchPanel" id="modal-popup-2">
    <div class="xs-search-panel">
	<?php echo get_template_part('search-form'); ?>
        <!-- <form action="#" method="POST" class="xs-search-group">
            <input type="search" class="form-control" name="search" id="search" placeholder="Search">
            <button type="submit" class="search-button"><i class="icon flaticon-magnifying-glass-1"></i></button>
        </form> -->
    </div>
</div><!-- End xs modal -->
<!-- end language switcher strart -->


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Contact Now</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
		 	<?php echo do_shortcode('[contact-form-7 id="168" title="Contact Us"]'); ?>
      </div>
    </div>
  </div>
</div>

<!--Scroll to top-->
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-arrow-up"></span></div>
<?php wp_footer(); ?>
</body>
</html>