<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
<body <?php body_class('hidden-bar-wrapper'); ?>>
<div class="page-wrapper">
<!-- Preloader -->
<div class="preloader"></div>

 	<!-- Main Header-->
     <header class="main-header header-style-one">
    	
		<!--Header Top-->
    	<div class="header-top">
    		<div class="auto-container">
				<div class="row clearfix">
					<!--Top Left-->
					<div class="top-left col-lg-5 col-md-12 col-sm-12">
						<ul>
							<li><?php the_field('top_bar_intro_text', 'option'); ?></li>
						</ul>
					</div>
					
					<!--Top Right-->
					<div class="top-right col-lg-7 col-md-12 col-sm-12">
						<div class="question">You have any question? <a href="tel:<?php the_field('phone_number', 'option'); ?>"><?php the_field('phone_number', 'option'); ?></a></div>
						<!--Social Box-->
						<ul class="social-box">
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
    	
    	<!--Header-Upper-->
        <div class="header-upper">
        	<div class="auto-container">
            	<div class="clearfix">
                	
                	<div class="pull-left logo-box">
                        <div class="logo"><a href="<?php echo esc_url(home_url( '/' ) ); ?>">
                                    <?php $custom_logo_id = get_theme_mod( 'custom_logo' );
                                        $logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );
                                        if ( has_custom_logo() ) {
                                        echo '<img class="img-fluid" src="' . esc_url( $logo[0] ) . '">';
                                        } else {
                                        echo '<h1 class="site-title">' . get_bloginfo( 'name' ) . '</h1>';
                                        echo '<p class="site-description">' . get_bloginfo( 'description' ) . '</p>';
                                        }
                                    ?>          
                            </a> 
                        </div>  
                    </div>
                    
                    <div class="pull-right upper-right">
                    	<div class="info-outer d-flex clearfix">
						
							<!--Info Box-->
							<div class="upper-column info-box">
								<div class="icon-box"><span class="flaticon-home-1"></span></div>
								<ul>
									<li><span>Address</span> <br>  <?php the_field('address', 'option'); ?></li>
								</ul>
							</div>
							
							<!--Info Box-->
							<div class="upper-column info-box">
								<div class="icon-box"><span class="flaticon-envelope"></span></div>
								<ul>
									<li><span>Email</span> <br> <?php the_field('email', 'option'); ?></li>
								</ul>
							</div>
							
							<!--Info Box-->
							<div class="upper-column info-box">
								<div class="icon-box"><span class="flaticon-stopwatch"></span></div>
								<ul>
									<li><span>Working Hours</span> <br> <?php the_field('working_hours', 'option'); ?></li>
								</ul>
							</div>
							
                        </div>
						
                    </div>
                    
                </div>
				
            </div>
        </div>
        <!--End Header Upper-->
        
		<!--Header Lower-->
		<div class="header-lower">
			<div class="auto-container">
				<div class="nav-outer clearfix">
					
					<!-- Mobile Navigation Toggler -->
                    <div class="mobile-nav-toggler"><span class="icon flaticon-menu"></span></div>
					
					<!-- Main Menu End-->
					<div class="nav-box">
						<div class="nav-btn nav-toggler navSidebar-button"><span class="icon flaticon-menu-1"></span></div>
					</div>
					
					<!-- Main Menu -->
					<nav class="main-menu navbar-expand-md">
						<div class="navbar-header">
							<!-- Toggle Button -->    	
							<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
						</div>

						<div class="navbar-collapse collapse clearfix" id="navbarSupportedContent">
                                <?php
                                    wp_nav_menu( array(
                                            'theme_location'    => 'main-menu',
                                            'container'         => 'false',
                                            'menu_class'        => 'navigation clearfix',
                                            'menu_id'        => 'main-menu',
                                            'fallback_cb'          => 'sujoyroy_primary_menu_fallback',
                                            'walker'            => new Sujoyroy_Walker_Nav_Menu(),
                                    ) );
                               ?>
							</div>
					</nav>
					
					<!-- Main Menu End-->
					<div class="outer-box clearfix">
						
						<!--Search Btn-->
						<div href="#modal-popup-2" class="navsearch-button xs-modal-popup"><i class="icon flaticon-magnifying-glass-1"></i></div>
						
						<div class="button-box">
							<a href="<?php the_field('donate_now_button_link', 'option'); ?>" class="theme-btn btn-style-two"><span class="txt">Donate Now</span></a>
						</div>
						
					</div>
				</div>
			</div>
		</div>
		<!-- End Header Lower -->
				
		<!-- Mobile Menu  -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><span class="icon fa fa-window-close"></span></div>
            
            <nav class="menu-box mCustomScrollbar _mCS_1 mCS_no_scrollbar"><div id="mCSB_1" class="mCustomScrollBox mCS-light mCSB_vertical mCSB_inside" tabindex="0" style="max-height: 625px;"><div id="mCSB_1_container" class="mCSB_container mCS_y_hidden mCS_no_scrollbar_y" style="position:relative; top:0; left:0;" dir="ltr">
                <div class="nav-logo">
					<a href="<?php echo site_url(); ?>">
						<?php $custom_logo_id = get_theme_mod( 'custom_logo' );
                                        $logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );
                                        if ( has_custom_logo() ) {
                                        echo '<img class="mCS_img_loaded" src="' . esc_url( $logo[0] ) . '">';
                                        } else {
                                        echo '<h1 class="site-title">' . get_bloginfo( 'name' ) . '</h1>';
                                        echo '<p class="site-description">' . get_bloginfo( 'description' ) . '</p>';
                                        }
                        ?>        
					</a>
				</div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
						<div class="navbar-header">
							<!-- Toggle Button -->    	
							<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
						</div>
						
						<div class="navbar-collapse collapse clearfix" id="navbarSupportedContent">
								<ul class="navigation clearfix">
									<?php
										wp_nav_menu( array(
												'theme_location'    => 'main-menu',
												'container'         => 'false',
												'menu_class'        => 'navigation clearfix',
												'menu_id'        => 'main-menu',
												'fallback_cb'          => 'sujoyroy_primary_menu_fallback',
												'walker'            => new Sujoyroy_Walker_Nav_Menu(),
										) );
								?>
									
								</ul>
							</div>
					</div>
            </div><div id="mCSB_1_scrollbar_vertical" class="mCSB_scrollTools mCSB_1_scrollbar mCS-light mCSB_scrollTools_vertical" style="display: none;"><div class="mCSB_draggerContainer"><div id="mCSB_1_dragger_vertical" class="mCSB_dragger" style="position: absolute; min-height: 30px; height: 0px; top: 0px;" oncontextmenu="return false;"><div class="mCSB_dragger_bar" style="line-height: 30px;"></div></div><div class="mCSB_draggerRail"></div></div></div></div></nav>
        </div>
		<!-- End Mobile Menu -->
    
    </header>
    <!--End Main Header -->

