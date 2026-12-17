
<?php
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
} ?>

<section class="inner-banner" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/banner2.jpg);">
      <div class="ban-overlay">
          <div class="container">
              <div class="row align-items-center">
                  <div class="col-lg-12 text-center">
                    <?php echo sujoyroy_banner_title(); ?>
                  </div>
                  <div class="col-lg-12">
                      <ul class="brdcrmb d-flex">
                      <?php echo sujoyroy_breadcrumb(); ?>
                      </ul>
                  </div>
              </div>
          </div>
      </div>
</section>
