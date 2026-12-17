<?php 
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}

function sujoyroy_admin_styles() {
    wp_register_style( 'admincss', get_template_directory_uri().'/inc/asset/admin.css', array(), '1.0.0' );
    wp_enqueue_style( 'admincss' );
    
    // jQuery
    wp_enqueue_script('jquery');
    // This will enqueue the Media Uploader script  
    wp_enqueue_media();
    
    wp_enqueue_script( 'adminjs', get_template_directory_uri().'/inc/asset/admin.js', array(), '1.0.0' );
    
    }
    add_action( 'admin_enqueue_scripts', 'sujoyroy_admin_styles' );
    
    
    function sujoyroy_theme_settings_page()
    {
        add_menu_page(
            'Theme Option',
            'Theme Option',
            'manage_options',
            'sujoyroyoption',
            'sujoyroy_theme_settings_page_cb',
            'dashicons-admin-generic',
            60
        );
    
    }
    add_action( 'admin_menu', 'sujoyroy_theme_settings_page' );
    
    
    function sujoyroy_theme_settings_page_cb()
    {
        // Double check user capabilities
        if ( !current_user_can('manage_options') ) {
          return;
        }
        ?>
        <div class="wrap">
          <h1><?php esc_html_e( get_admin_page_title() ); ?></h1>
          <p style="font-size:18px;">Set Up The Basic Globally.</p>
        </div>
    
    <section class="option-page py-5">
      <form method="post" action="options.php">
        <!-- Display necessary hidden fields for settings -->
        <?php settings_fields( 'sujoyroy_theme_settings' ); ?>
        <!-- Display the settings sections for the page -->
        <?php do_settings_sections( 'sujoyroyoption' ); ?>
        <!-- Default Submit Button -->
        <?php submit_button(); ?>
    </form>
    </section>
  
    <?php }
    
    
    
    
    function sujoyroy_theme_settings() {
    
        // If plugin settings don't exist, then create them
        if( false == get_option( 'sujoyroy_theme_settings' ) ) {
            add_option( 'sujoyroy_theme_settings' );
        }
      
        // Define (at least) one section for our fields
        add_settings_section(
          // Unique identifier for the section
          'sujoyroy_theme_settings_section',
          // Section Title
          __( 'Theme Basic Set Up', 'sujoyroyoption' ),
          // Callback for an optional description
          'sujoyroy_theme_settings_callback',
          // Admin page to add section to
          'sujoyroyoption'
        );
    
    
       
        add_settings_field(
          // Unique identifier for field
          'email_settings_input_text',
          // Field Title
          __( 'Email Id:', 'sujoyroyoption'),
          // Callback for field markup
          'email_settings_input_text_callback',
          // Page to go on
          'sujoyroyoption',
          // Section to go in
          'sujoyroy_theme_settings_section'
        );
    
    
        add_settings_field(
            // Unique identifier for field
            'address_settings_input_text',
            // Field Title
            __( 'Address:', 'sujoyroyoption'),
            // Callback for field markup
            'address_settings_input_text_callback',
            // Page to go on
            'sujoyroyoption',
            // Section to go in
            'sujoyroy_theme_settings_section'
          );
    
        add_settings_field(
            // Unique identifier for field
            'phoneno_settings_input_text',
            // Field Title
            __( 'Phone Number:', 'sujoyroyoption'),
            // Callback for field markup
            'phoneno_settings_input_text_callback',
            // Page to go on
            'sujoyroyoption',
            // Section to go in
            'sujoyroy_theme_settings_section'
          );

          add_settings_field(
            // Unique identifier for field
            'dob_settings_input_text',
            // Field Title
            __( 'Death Of Birth:', 'sujoyroyoption'),
            // Callback for field markup
            'dob_settings_input_text_callback',
            // Page to go on
            'sujoyroyoption',
            // Section to go in
            'sujoyroy_theme_settings_section'
          );

          add_settings_field(
            // Unique identifier for field
            'website_settings_input_text',
            // Field Title
            __( 'Website:', 'sujoyroyoption'),
            // Callback for field markup
            'website_settings_input_text_callback',
            // Page to go on
            'sujoyroyoption',
            // Section to go in
            'sujoyroy_theme_settings_section'
          );

          add_settings_field(
            // Unique identifier for field
            'cvdnd_settings_input_text',
            // Field Title
            __( 'CV Download Global Url:', 'sujoyroyoption'),
            // Callback for field markup
            'cvdnd_settings_input_text_callback',
            // Page to go on
            'sujoyroyoption',
            // Section to go in
            'sujoyroy_theme_settings_section'
          );
    
          add_settings_field(
            // Unique identifier for field
            'social_settings_input_text',
            // Field Title
            __( 'Social Link:', 'sujoyroyoption'),
            // Callback for field markup
            'social_settings_input_text_callback',
            // Page to go on
            'sujoyroyoption',
            // Section to go in
            'sujoyroy_theme_settings_section'
          );


          add_settings_field(
            // Unique identifier for field
            'frontpage_banner_settings',
            // Field Title
            __( 'Front Page Banner Setting:', 'sujoyroyoption'),
            // Callback for field markup
            'frontpage_banner_settings_callback',
            // Page to go on
            'sujoyroyoption',
            // Section to go in
            'sujoyroy_theme_settings_section'
          );

          add_settings_field(
            // Unique identifier for field
            'whatsapp_button_settings',
            // Field Title
            __( 'Whatsapp Button Setting:', 'sujoyroyoption'),
            // Callback for field markup
            'whatsapp_button_settings_callback',
            // Page to go on
            'sujoyroyoption',
            // Section to go in
            'sujoyroy_theme_settings_section'
          );
    
    
      
        register_setting(
          'sujoyroy_theme_settings',
          'sujoyroy_theme_settings'
        );
      
      }
      add_action( 'admin_init', 'sujoyroy_theme_settings' );
    
    
    
      
    
    function sujoyroy_theme_settings_callback(){
        echo '';
    }
    function email_settings_input_text_callback() {
    
        $options = get_option( 'sujoyroy_theme_settings' );
      
          $emailid = 'get2222sujoy@gmail.com';
          if( isset( $options[ 'emailid' ] ) ) {
              $emailid = esc_html( $options['emailid'] );
          }
    
        echo '<div class="form-group p-1"><input type="text" class="inputform" id="emailid" name="sujoyroy_theme_settings[emailid]" value="' . $emailid . '" /></div>';
    }
    
    function address_settings_input_text_callback() {
    
        $options = get_option( 'sujoyroy_theme_settings' );
      
          $address = 'get2222sujoy@gmail.com';
          if( isset( $options[ 'address' ] ) ) {
              $address = esc_html( $options['address'] );
          }
    
        echo '<div class="form-group p-1"><input type="text" class="inputform" id="address" name="sujoyroy_theme_settings[address]" value="' . $address . '" /></div>';
    }
    
    function phoneno_settings_input_text_callback() {
    
        $options = get_option( 'sujoyroy_theme_settings' );
      
          $phoneno = '8777875955';
          if( isset( $options[ 'phoneno' ] ) ) {
              $phoneno = esc_html( $options['phoneno'] );
          }
    
        echo '<div class="form-group p-1"><input type="text" class="inputform" id="phoneno" name="sujoyroy_theme_settings[phoneno]" value="' . $phoneno . '" /></div>';
        
    
      }

      function dob_settings_input_text_callback() {
    
        $options = get_option( 'sujoyroy_theme_settings' );
      
          $dob = '15 October 1988';
          if( isset( $options[ 'dob' ] ) ) {
              $dob = esc_html( $options['dob'] );
          }
    
        echo '<div class="form-group p-1"><input type="text" class="inputform" id="phoneno" name="sujoyroy_theme_settings[dob]" value="' . $dob . '" /></div>';
        
    
      }
      

      function website_settings_input_text_callback() {
    
        $options = get_option( 'sujoyroy_theme_settings' );
      
          $website = '#';
          if( isset( $options[ 'website' ] ) ) {
              $website = esc_html( $options['website'] );
          }
    
        echo '<div class="form-group p-1"><input type="text" class="inputform" id="phoneno" name="sujoyroy_theme_settings[website]" value="' . $website . '" /></div>';
        
    
      }

      function cvdnd_settings_input_text_callback() {
    
        $options = get_option( 'sujoyroy_theme_settings' );
      
          $cvdnd = '#';
          if( isset( $options[ 'cvdnd' ] ) ) {
              $cvdnd = esc_html( $options['cvdnd'] );
          }
    
        echo '<div class="form-group p-1"><input type="url" class="inputform" id="phoneno" name="sujoyroy_theme_settings[cvdnd]" value="' . $cvdnd . '" /></div>';
        
    
      }
    
      function social_settings_input_text_callback() {
    
    
        $options = get_option( 'sujoyroy_theme_settings' );
          $fburl = '';
          if( isset( $options[ 'fburl' ] ) ) {
              $fburl = esc_html( $options['fburl'] );
          }
        echo '<div class="form-group p-1"><label>Facebook Url</label><input type="text" class="inputform" id="fburl" name="sujoyroy_theme_settings[fburl]" value="' . $fburl . '" /></div>';
        
    
            $twitterurl = '';
            if( isset( $options[ 'twitterurl' ] ) ) {
                $twitterurl = esc_html( $options['twitterurl'] );
            }
          echo '<div class="form-group p-1"><label>Twitter Url</label><input type="text" class="inputform" id="twitterurl" name="sujoyroy_theme_settings[twitterurl]" value="' . $twitterurl . '" /></div>';
    
          $youtubeurl = '';
            if( isset( $options[ 'youtubeurl' ] ) ) {
                $youtubeurl = esc_html( $options['youtubeurl'] );
            }
          echo '<div class="form-group p-1"><label>Youtube Url</label><input type="text" class="inputform" id="youtubeurl" name="sujoyroy_theme_settings[youtubeurl]" value="' . $youtubeurl . '" /></div>';
    
          $linkedinurl = '';
          if( isset( $options[ 'linkedinurl' ] ) ) {
              $linkedinurl = esc_html( $options['linkedinurl'] );
          }
        echo '<div class="form-group p-1"><label>Linkedin Url</label><input type="text" class="inputform" id="linkedinurl" name="sujoyroy_theme_settings[linkedinurl]" value="' . $linkedinurl . '" /></div>';

        $instagramurl = '';
          if( isset( $options[ 'instagramurl' ] ) ) {
              $instagramurl = esc_html( $options['instagramurl'] );
          }
        echo '<div class="form-group p-1"><label>Instagram Url</label><input type="text" class="inputform" id="instagramurl" name="sujoyroy_theme_settings[instagramurl]" value="' . $instagramurl . '" /></div>';
  
    
      }

function frontpage_banner_settings_callback() {

  echo '<div class="form-group"><label for="image_url">Banner Image</label>';
$options = get_option( 'sujoyroy_theme_settings' );
  
      $banner_img_url = '';
      if( isset( $options[ 'banner_img_url' ] ) ) {
          $banner_img_url = esc_html( $options['banner_img_url'] );
      }
      $banneralt = '';
      if( isset( $options[ 'banneralt' ] ) ) {
          $banneralt = esc_html( $options['banneralt'] );
      }

      $introtext = 'I am Sujoy Roy';
      if( isset( $options[ 'introtext' ] ) ) {
          $introtext = esc_html( $options['introtext'] );
      }
      $beforetypetextt = 'I am';
      if( isset( $options[ 'beforetypetext' ] ) ) {
          $beforetypetext = esc_html( $options['beforetypetext'] );
      }

      $typetextone = 'Web Developer';
      if( isset( $options[ 'typetextone' ] ) ) {
          $typetextone = esc_html( $options['typetextone'] );
      }
      $typetexttwo = 'UI/UX Designer';
      if( isset( $options[ 'typetexttwo' ] ) ) {
          $typetexttwo = esc_html( $options['typetexttwo'] );
      }
      $typetextthree = 'Digital Marketer';
      if( isset( $options[ 'typetextthree' ] ) ) {
          $typetextthree = esc_html( $options['typetextthree'] );
      }
      $bannercontent = 'Type Banner Content';
      if( isset( $options[ 'bannercontent' ] ) ) {
          $bannercontent = esc_html( $options['bannercontent'] );
      }

if($banner_img_url){echo '<p><img class="py-1" style="width:200px;" src="'.$options['banner_img_url'].'" /></p>';}

echo '<div class="row"><div class="col-6"><div class="p-1"><label class="">Image Url</label><input type="text" class="inputform" id="image_url" name="sujoyroy_theme_settings[banner_img_url]" value="' . $banner_img_url . '" /></div></div>';
echo '<div class="col-6"><div class="p-1"><label class="mb-1">Banner Image Alt Tag</label><input type="text" class="inputform" id="banneralt" name="sujoyroy_theme_settings[banneralt]" value="' . $banneralt . '" /></div></div></div>';
echo '<div class="p-1"><input type="button" name="upload-btn" id="upload-btn" class="button-secondary" value="Upload Image"></div>';

echo '<div class="row">';
echo '<div class="col-6"><div class="p-1"><label>Introduction Title</label><input type="text" class="inputform" id="introtext" name="sujoyroy_theme_settings[introtext]" value="' . $introtext . '" /></div></div>';
echo '<div class="col-6"><div class="p-1"><label>Before Type Text</label><input type="text" class="inputform" id="beforetypetext" name="sujoyroy_theme_settings[beforetypetext]" value="' . $beforetypetext . '" /></div></div>';
echo '<div class="col-4"><div class="p-1"><label>Type Text One</label><input type="text" class="inputform" id="typetextone" name="sujoyroy_theme_settings[typetextone]" value="' . $typetextone . '" /></div></div>';
echo '<div class="col-4"><div class="p-1"><label>Type Text Two</label><input type="text" class="inputform" id="typetexttwo" name="sujoyroy_theme_settings[typetexttwo]" value="' . $typetexttwo . '" /></div></div>';
echo '<div class="col-4"><div class="p-1"><label>Type Text Three</label><input type="text" class="inputform" id="typetextthree" name="sujoyroy_theme_settings[typetextthree]" value="' . $typetextthree . '" /></div></div>';
echo '<div class="col-12"><div class="p-1"><label>Banner Content</label><textarea id="bannercontent" class="inputtextarea" name="sujoyroy_theme_settings[bannercontent]">'.$bannercontent.'</textarea></div></div>';

echo '</div>';

echo '</div>';
}

function whatsapp_button_settings_callback() {

$options = get_option( 'sujoyroy_theme_settings' );
  
      $whatsapp_img_url = '';
      if( isset( $options[ 'whatsapp_img_url' ] ) ) {
          $whatsapp_img_url = esc_html( $options['whatsapp_img_url'] );
      }

      $whatsapp_introtext = '';
      if( isset( $options[ 'whatsapp_introtext' ] ) ) {
          $whatsapp_introtext = esc_html( $options['whatsapp_introtext'] );
      }

if($whatsapp_img_url){echo '<p><img class="py-1" style="width:50px;" src="'.$options['whatsapp_img_url'].'" /></p>';}
echo '<div class="form-group row"><div class="col-6">';
echo '<div class="p-1"><label class="">Whatsapp Image Url</label><input type="text" class="inputform whatsimgurl" id="whatsimgurl" name="sujoyroy_theme_settings[whatsapp_img_url]" value="' . $whatsapp_img_url . '" /></div>';
echo '<div class="p-1"><input type="button" name="upload-btn" id="upload-btn2" class="button-secondary" value="Upload Image"></div></div>';
echo '<div class="col-6"><div class="p-1"><label class="mb-1">Whatsapp Intro Text</label><input type="text" class="inputform" id="banneralt" name="sujoyroy_theme_settings[whatsapp_introtext]" value="' . $whatsapp_introtext . '" /></div></div>';
echo '</div>';
 }
    
    
      

    
    
    
    
    
    
    
    
    
    
      
      