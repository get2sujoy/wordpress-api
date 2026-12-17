<?php 
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}

function sujoyroy_frontpage_slider() { ?>
    
	<!--Main Slider-->
    <section class="main-slider">
    	
        <div class="main-slider-carousel owl-carousel owl-theme">

        <?php $i=1; while(have_rows('slider', 'option')): the_row();
            $slide_image = get_sub_field('slide_image', 'option');
            $slide_heading = get_sub_field('slide_heading', 'option');
            $slide_subheading = get_sub_field('slide_subheading', 'option');
            $slide_content = get_sub_field('slide_content', 'option'); ?>
        
            
            <div class="slide" style="background-image:url(<?php echo esc_url( $slide_image['url'] ); ?>)">
                <div class="auto-container">
                	<div class="content <?php if($i % 2 == 0){echo 'center-align';} else{echo '';} ?> clearfix">
						<h1><?php echo $slide_heading; ?><br><span> <?php echo $slide_subheading; ?></span></h1>
						<div class="text"><?php echo $slide_content; ?></div>
                    	<!-- <div class="link-box clearfix">
							<a href="donation.html" class="theme-btn btn-style-one"><span class="txt">Donate Now</span></a>
						</div> -->
                    </div>
                </div>
            </div>

        <?php $i++; endwhile; ?>

        </div>
		
		<!--Scroll Dwwn Btn-->
        <a href="#about"><div class="mouse-btn-down scroll-to-target" data-target=".updated-donation-section">
			<div class="chevron"></div>
			<div class="chevron"></div>
			<div class="chevron"></div>
		</div></a>
		
    </section>
    <!--End Main Slider-->

<?php }


function sujoyroy_frontpage_cta() { ?>

    <!-- donate sec -->
    <section class="call-to-action-section">
		<div class="auto-container">
			<div class="clearfix">
				<div class="pull-left">
					<h2><?php the_field('call_to_action_heading'); ?></h2>
					<div class="text"><?php the_field('call_to_action_subheading'); ?></div>
				</div>
				<div class="pull-right">
					<button type="button" class="theme-btn btn-style-five" data-toggle="modal" data-target="#exampleModal" data-backdrop="static" data-keyboard="false">
						<span class="btn-title">Contact Now</span>
					</button>
				</div>
			</div>
		</div>
	</section>
	
<?php }



function sujoyroy_frontpage_welcome() { ?>
	<!--Welcome Section-->
    <section id="about" class="updated-welcome-section">
    	<div class="auto-container">
        	<div class="row clearfix">
            
            	<!--Content Column / Fact Counter Two-->
            	<div class="content-column col-lg-6 col-md-12 col-sm-12">
                	<div class="inner-box">
                    	<?php the_content(); ?>
                        
                        <!--Fact Counter Two-->
                        <div class="fact-counter">
                        	<div class="clearfix">

                            <?php while(have_rows('counter')): the_row(); ?>                              
                                <div class="inner-column light-bg counter-column wow fadeIn">
                                    <div class="inner">
                                    	<div class="icon-box"><?php echo get_sub_field('counter_icon'); ?></div>
                                        <div class="count-outer count-box">
                                            <span class="count-text" data-speed="4000" data-stop="<?php echo get_sub_field('counter_data'); ?>">0</span>
                                        </div>
                                        <h4 class="counter-title"><?php echo get_sub_field('counter_heading'); ?></h4>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                            
                            </div>
            			</div>
						
                    </div>
                </div>
                <!--Video Column-->
                <div class="column col-lg-6 col-md-12 col-sm-12">
                	<div class="video-box">
                    	<figure class="image">
                        	<?php the_post_thumbnail(); ?>
                        </figure>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
   	<!--End Welcome Section-->


<?php }


function sujoyroy_frontpage_cause() { ?>
	
	<!-- Causes Section -->
	<section id="featured-cause" class="causes-section" style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/background/1.jpg)">
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title light centered">
				<h2><span class="theme_color"><?php the_field('featured_section_colour_heading'); ?></span> <?php the_field('featured_section_normal_heading'); ?></h2>
				<div class="text"><?php the_field('featured_section_content'); ?></div>
			</div>
			
			<div class="row clearfix">
				
				<?php while(have_rows('featured_section')): the_row();
                $featured_section_image = get_sub_field('featured_section_image');
                $featured_section_heading = get_sub_field('featured_section_heading'); 
                $featured_section_short_content = get_sub_field('featured_section_short_content');  ?>
                    <div class="causes-block col-lg-4 col-md-6 col-sm-12">
                        <div class="inner-box wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <div class="upper-content">
                                <h3><a href="causes-single.html"><?php echo $featured_section_heading; ?></a></h3>
                                <div class="text"><?php echo $featured_section_short_content; ?></div>
                            </div>
                            <div class="image">
                                <a href="#"><img src="<?php echo esc_url( $featured_section_image['url'] ); ?>" alt="<?php echo esc_attr( $featured_section_image['alt'] ); ?>" /></a>
                            </div>
                            <div class="lower-content">
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
				

				
			</div>			
		</div>
	</section>
	<!-- End Causes Section -->
<?php }


function sujoyroy_frontpage_services() { ?>
	<!-- Services Section -->
	<section class="services-section" style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/background/2.jpg)">
		<div class="auto-container">
			<div class="row clearfix">
				
			<?php while(have_rows('services_section')): the_row(); ?>
				<div class="service-block col-lg-3 col-md-6 col-sm-12">
					<div class="inner-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="icon-box">
							<?php echo get_sub_field('services_icon'); ?>
						</div>
						<h4><a href="causes-single.html"><?php echo get_sub_field('services_heading'); ?></a></h4>
						<div class="text"><?php echo get_sub_field('services_short_content'); ?></div>
					</div>
				</div>
            <?php endwhile; ?>
				
				
			</div>
		</div>
	</section>
	<!-- End Services Section -->
<?php }

function sujoyroy_frontpage_event() { ?>
    <!-- Updated Event Section -->
    <section id="events" class="updated-event-section">
		<div class="auto-container">
        	<!-- Sec Title -->
			<div class="sec-title centered">
				<h2><span class="theme_color"><?php the_field('events_section_color_heading'); ?></span> <?php the_field('events_section_normal_heading'); ?></h2>
				<div class="text"><?php the_field('events_section_description'); ?></div>
			</div>
		</div>
		
		<!--Image Column-->
		<div class="image-boxed">
			<div class="image">
                <?php $event_section_banner_image=get_field('event_section_banner_image');
                if($event_section_banner_image) {
                    echo '<img src="'.$event_section_banner_image['url'].'" alt="'.$event_section_banner_image['alt'].'">';
                } ?>
				
			</div>
		</div>
		<!--End Image Column-->
        
		<div class="auto-container">
			<div class="row clearfix">

			<?php while(have_rows('event')): the_row(); ?>
				
				<!-- Event Block -->
				<div class="event-block col-lg-4 col-md-6 col-sm-12">
					<div class="inner-box">
						<div class="image">
							<?php $event_image = get_sub_field('event_image');
							if($event_image) {
								echo '<img src="'.$event_image['url'].'" alt="'.$event_image['alt'].'" />';
							} ?>
							
						</div>
						<!-- Upper Box -->
						<div class="upper-box">
							<div class="upper-inner">
								<div class="date-outer">
									<div class="month"><?php echo get_sub_field('event_date'); ?></div>
								</div>
								<h3><?php echo get_sub_field('event_heading'); ?></h3>
							</div>
						</div>
						<ul class="post-meta">
							<li><a href="#"><span class="icon far fa-clock"></span>Starts <?php echo get_sub_field('event_time'); ?></a></li>
							<li><a href="#"><span class="icon fas fa-map-marker-alt"></span><?php echo get_sub_field('event_location'); ?></a></li>
						</ul>
						<div class="text"><?php echo get_sub_field('event_text'); ?></div>
						<!-- <div class="btns-box clearfix">
							<a href="#" class="theme-btn btn-style-three"><span class="txt">Donate now</span></a>
							<a href="#" class="theme-btn btn-style-four"><span class="btn-title">join us</span></a>
						</div> -->
					</div>
				</div>

			<?php endwhile; ?>


			</div>
					
		</div>
	</section>
<?php }

function sujoyroy_frontpage_cta_two() { ?>


	<!-- Call To Action Section -->
	<section class="call-to-action-section">
		<div class="auto-container">
			<div class="clearfix">
				<div class="pull-left">
					<h2><?php the_field('call_to_action_second_heading'); ?></h2>
					<div class="text"><?php the_field('call_to_action_second_text'); ?></div>
				</div>
				<div class="pull-right">
					<button type="button" class="theme-btn btn-style-five" data-toggle="modal" data-target="#exampleModal" data-backdrop="static" data-keyboard="false">
						<span class="btn-title">Contact Now</span>
					</button>
					
				</div>
			</div>
		</div>
	</section>
	<!-- End Call To Action Section -->

<?php }

function sujoyroy_frontpage_volunter() { ?>

	<!-- Volunter Section -->
	<section id="volunteer" class="volunter-section">
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title centered">
				<h2><span class="theme_color"><?php the_field('team_section_color_heading'); ?> </span> <?php the_field('team_section_normal_heading'); ?></h2>
				<div class="text"><?php the_field('team_section_short_description'); ?></div>
			</div>
			<div class="row clearfix">
				
				<?php while(have_rows('team_member')): the_row();
					$team_member_image = get_sub_field('team_member_image');
					$team_member_role = get_sub_field('team_member_role');
					$team_member_name = get_sub_field('team_member_name');
					$team_member_short_description = get_sub_field('team_member_short_description');
					$team_member_short_description = get_sub_field('team_member_short_description');
					$team_member_facebook_url = get_sub_field('team_member_facebook_url');
					$team_member_twitter_url = get_sub_field('team_member_twitter_url');
					$team_member_linkdin_url = get_sub_field('team_member_linkdin_url'); ?>
					<div class="team-block-two col-lg-4 col-md-6 col-sm-12">
						<div class="inner-box">
							<div class="image">
								<?php if($team_member_image) {
									echo '<img src="'.$team_member_image['url'].'" alt="'.$team_member_image['alt'].'" />';
								} ?>
								
								<div class="overlay-box">
									<div class="overlay-inner">
										<h3><?php echo $team_member_name; ?></h3>
									</div>
								</div>
								<!-- Overlay Box Two -->
								<div class="overlay-box-two">
									<div class="overlay-inner-two">
										<div class="title"><?php echo $team_member_role; ?></div>
										<h4><?php echo $team_member_name; ?></h4>
										<div class="text"><?php echo $team_member_short_description; ?></div>
										<div class="social-box">
											<?php 
												if($team_member_facebook_url) {echo '<a href="'.$team_member_facebook_url.'"><span class="fab fa-facebook-f"></span></a>';}
												if($team_member_twitter_url) {echo '<a href="'.$team_member_twitter_url.'"><span class="fab fa-twitter"></span></a>';}
												if($team_member_linkdin_url) {echo '<a href="'.$team_member_linkdin_url.'"><span class="fab fa-linkedin"></span></a>';}
											 ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?php endwhile; ?>
				
			
				
			</div>
		</div>
	</section>
	<!-- End Volunter Section -->

<?php }


function sujoyroy_frontpage_gallery() { ?>
    <!-- Gallery sec -->
	<section id="tgallery" class="gallery-section">
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title centered">
				<h2><span class="theme_color">Our Gallery</span>  Projects</h2>
				<div class="text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Rem autem voluptatem obcaecati! <br> ipsum dolor sit Rem autem voluptatem obcaecati</div>
			</div>
			
			<!--MixitUp Galery-->
            <div class="mixitup-gallery">
                
                <!--Filter-->
                <div class="filters clearfix">
                	
                	<ul class="filter-tabs filter-btns text-center clearfix">
                        <li class="filter active" data-role="button" data-filter="all">All</li>
							<?php while(have_rows('filter_gallery')): the_row(); ?>
								<li class="filter" data-role="button" data-filter=".<?php echo get_sub_field('gallery_filter_id'); ?>"><?php echo get_sub_field('gallery_filter_title'); ?></li>
							<?php endwhile; ?>
                        <!-- <li class="filter" data-role="button" data-filter=".charity">CHARITY</li>
                        <li class="filter" data-role="button" data-filter=".food">FOOD HELP</li>
                        <li class="filter" data-role="button" data-filter=".water">CLEAN WATER</li> -->
                    </ul>
                    
                </div>
                
                <div class="filter-list row clearfix" id="MixItUp292D8D">
					<?php while(have_rows('filter_gallery')): the_row(); ?>
						<?php $gallery_images=get_sub_field('gallery_image');
						if($gallery_images) {
							foreach($gallery_images as $gallery_image) { ?>
								<div class="gallery-block mix <?php echo get_sub_field('gallery_filter_id'); ?> col-lg-4 col-md-6 col-sm-12" style="display: inline-block;">
									<div class="inner-box">
										<div class="image">
											<img src="<?php echo esc_url( $gallery_image['url'] ); ?>" alt="<?php echo esc_attr( $gallery_image['alt'] ); ?>">
											<div class="overlay-box">
												<a href="<?php echo esc_url( $gallery_image['url'] ); ?>" data-fancybox="gallery" data-caption="" class="search-icon"><span class="icon flaticon-search"></span></a>
												<div class="content">
													<h4><a href="projects-detail.html"><?php echo esc_html( $gallery_image['description'] ); ?></a></h4>
													<div class="category"><?php echo esc_html( $gallery_image['caption'] ); ?></div>
												</div>
												<!-- <a href="projects-detail.html" class="arrow flaticon-right-arrow-1"></a> -->
											</div>
										</div>
									</div>
								</div>
							<?php }
					
						
						} ?>
					<?php endwhile; ?>
						
					
					
				</div>
			</div>
			
			<!-- <div class="load-more-btn text-center">
				<a href="#" class="theme-btn btn-style-three"><span class="txt">load more</span></a>
			</div> -->
			
		</div>
	</section>
<?php }

function sujoyroy_frontpage_news() { ?>
    	
	<!-- News Section -->
	<section id="blog" class="news-section">
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title centered">
				<h2><span class="theme_color">Our Latest </span> News</h2>
			</div>
			
			<div class="row clearfix">
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					
					
				<?php $blog_arg_one = array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 1,) ?>
				 <?php $blog_query_one = new WP_Query( $blog_arg_one ) ?>
				 <?php while($blog_query_one->have_posts()): $blog_query_one->the_post(); ?>
					<div class="news-block">
						<div class="inner-box wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="image">
								<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail(); ?></a>
							</div>
							<div class="lower-content">
								<div class="content">
									<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<ul class="post-meta">
										<li><a href="#"><span class="icon flaticon-chat-comment-oval-speech-bubble-with-text-lines"></span> Comments <?php echo get_comments_number(); ?></a></li>
										<li><a href="#"><span class="icon far fa-folder-open"></span><?php the_category( ', '); ?></a></li>
									</ul>
									<div class="text"><?php echo sujoyroy_max_charlength_excerpt(210); ?></div>
									<a href="<?php the_permalink(); ?>" class="read-more">Read More</a>
								</div>
							</div>
						</div>
					</div>
				<?php endwhile; wp_reset_query(); ?>
					
				</div>
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">

				<?php $blog_arg_two = array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 3, ) ?>
				 <?php $blog_query_two = new WP_Query( $blog_arg_two ) ?>
				 <?php while($blog_query_two->have_posts()): $blog_query_two->the_post(); ?>	
					<!-- News Block -->
					<div class="news-block-two">
						<div class="inner-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="image-layer" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/resource/news-2.jpg)"></div>
							<div class="content">
								<div class="date-outer">
									<div class="month"><?php echo get_the_date( 'F' ); ?></div>
									<div class="date"><?php echo get_the_date( 'd' ); ?></div>
								</div>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<div class="text"><?php echo sujoyroy_max_charlength_excerpt(150); ?> <a href="<?php the_permalink(); ?>">Read More</a></div>
								<ul class="post-meta">
									<li><a href="#"><span class="icon flaticon-chat-comment-oval-speech-bubble-with-text-lines"></span>Comments <?php echo get_comments_number(); ?></a></li>
									<li><a href="#"><span class="icon far fa-folder-open"></span><?php the_category( ', '); ?></a></li>
								</ul>
							</div>
						</div>
					</div>
				<?php endwhile; wp_reset_query(); ?>
					
				</div>
			
			</div>
			
		</div>
	</section>
	<!-- End News Section -->
<?php }