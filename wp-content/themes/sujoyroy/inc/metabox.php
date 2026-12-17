<?php 
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}


/*Create custom MetaBox*/
function sujoyroy_homepage_matabox()
{

global $post;
if(!empty($post))
    {
        $pageTemplate = get_post_meta($post->ID, '_wp_page_template', true);

        if($pageTemplate == 'sujoycontent.php' )
        {
            add_meta_box('sujoyroy_myskill','My Skill','sujoyroy_myskill_cb','page','advanced','default');
            add_meta_box('sujoyroy_services','Services Section','sujoyroy_services_cb','page','advanced','default');
            add_meta_box('sujoyroy_frontpage_counter','Counter Section','sujoyroy_frontpage_counter_cb','page','advanced','default');
            add_meta_box('sujoyroy_edu_exp_section','Experience And Education Section','sujoyroy_edu_exp_section_cb','page','advanced','default');
            add_meta_box('sujoyroy_frontpage_cta','Call To Action','sujoyroy_frontpage_cta_cb','page','advanced','default');
            add_meta_box('sujoyroy_frontpage_testimonials','Testimonials Section','sujoyroy_frontpage_testimonials_cb','page','advanced','default');
            add_meta_box('sujoyroy_frontpage_blog','Blog Section','sujoyroy_frontpage_blog_cb','page','advanced','default');
        } else {
            add_meta_box('sujoyroy_page_post_banner','Page Banner/Post Banner','sujoyroy_page_post_banner_cb','page','side','default');
        }
            add_meta_box('sujoyroy_page_post_banner','Page Banner/Post Banner','sujoyroy_page_post_banner_cb','post','side','default');
            add_meta_box('sujoyroy_page_post_banner','Page Banner/Post Banner','sujoyroy_page_post_banner_cb','services','side','default');

            add_meta_box('sujoyroy_service_icon','Service Icon','sujoyroy_service_icon_cb','services','advanced','default');
            add_meta_box('sujoyroy_testimonials_designation','Testimonials Designation','sujoyroy_testimonials_designation_cb','testimonials','advanced','default');
            add_meta_box('sujoyroy_experience_year','Experience Year','sujoyroy_experience_year_cb','experience','advanced','default');
            add_meta_box('sujoyroy_education_year','Education Year','sujoyroy_education_year_cb','education','advanced','default');
            add_meta_box('sujoyroy_counter','Counter','sujoyroy_counter_cb','counter','advanced','default');


            add_meta_box('sujoyroy_seo_settings','SEO Settings','sujoyroy_seo_settings_cb','page','advanced','low');
            add_meta_box('sujoyroy_seo_settings','SEO Settings','sujoyroy_seo_settings_cb','post','advanced','low');
            add_meta_box('sujoyroy_seo_settings','SEO Settings','sujoyroy_seo_settings_cb','services','advanced','low');

           
            
    }
}
add_action( 'add_meta_boxes', 'sujoyroy_homepage_matabox' ) ;


function sujoyroy_myskill_cb($post, $args)
{
    $myskillheading = get_post_meta($post->ID, 'myskillheading', true);
    $skillcontent = get_post_meta($post->ID, 'skillcontent', true);

    $skillarea1 = get_post_meta($post->ID, 'skillarea1', true);
    $skillpercentage1 = get_post_meta($post->ID, 'skillpercentage1', true);
    $skillarea2 = get_post_meta($post->ID, 'skillarea2', true);
    $skillpercentage2 = get_post_meta($post->ID, 'skillpercentage2', true);
    $skillarea3 = get_post_meta($post->ID, 'skillarea3', true);
    $skillpercentage3 = get_post_meta($post->ID, 'skillpercentage3', true);
    $skillarea4 = get_post_meta($post->ID, 'skillarea4', true);
    $skillpercentage4 = get_post_meta($post->ID, 'skillpercentage4', true);
?>
<div class="row">

<div class="form-group col-12">
<div class="p-1">
<h2>Heading:</h2>
<input class="inputform" type="text" name="myskillheading" value="<?php echo $myskillheading; ?>" />
</div>
</div>

<div class="form-group col-12">
<div class="p-1">
<h2>My Skill Content:</h2>
<textarea id="skillcontent" class="inputtextarea" name="skillcontent"><?php echo $skillcontent; ?></textarea>
</div>
</div>

<div class="form-group col-6">
<div class="p-1">
<h2>My Skill Area:</h2>
<input class="inputform" type="text" id="skillarea1" name="skillarea1" value="<?php echo $skillarea1; ?>" />
</div>
</div>

<div class="form-group col-6">
<div class="p-1">
<h2>Skill Area Percentage:</h2>
<input class="inputform" type="number" id="skillpercentage1" name="skillpercentage1" value="<?php echo $skillpercentage1; ?>" />
</div>
</div>

<div class="form-group col-6">
<div class="p-1">
<h2>My Skill Area:</h2>
<input class="inputform" type="text" id="skillarea2" name="skillarea2" value="<?php echo $skillarea2; ?>" />
</div>
</div>

<div class="form-group col-6">
<div class="p-1">
<h2>Skill Area Percentage:</h2>
<input class="inputform" type="number" id="skillpercentage2" name="skillpercentage2" value="<?php echo $skillpercentage2; ?>" />
</div>
</div>

<div class="form-group col-6">
<div class="p-1">
<h2>My Skill Area:</h2>
<input class="inputform" type="text" id="skillarea3" name="skillarea3" value="<?php echo $skillarea3; ?>" />
</div>
</div>

<div class="form-group col-6">
<div class="p-1">
<h2>Skill Area Percentage:</h2>
<input class="inputform" type="number" id="skillpercentage3" name="skillpercentage3" value="<?php echo $skillpercentage3; ?>" />
</div>
</div>

<div class="form-group col-6">
<div class="p-1">
<h2>My Skill Area:</h2>
<input class="inputform" type="text" id="skillarea4" name="skillarea4" value="<?php echo $skillarea4; ?>" />
</div>
</div>

<div class="form-group col-6">
<div class="p-1">
<h2>Skill Area Percentage:</h2>
<input class="inputform" type="number" id="skillpercentage4" name="skillpercentage4" value="<?php echo $skillpercentage4; ?>" />
</div>
</div>

</div>
<?php }

function sujoyroy_service_icon_cb($post, $args) { 
$servicesicon = get_post_meta($post->ID, 'servicesicon', true); ?>
<div class="row">

<div class="form-group col-12">
<div class="p-1">
<h2>Services Icon Class:</h2>
<input class="inputform" type="text" id="servicesicon" name="servicesicon" value="<?php echo $servicesicon; ?>" />
</div>
</div>

</div>
<?php }

function sujoyroy_services_cb($post, $args) { 
    $servicesheading = get_post_meta($post->ID, 'servicesheading', true);
    $servicescontent = get_post_meta($post->ID, 'servicescontent', true); ?>
    <div class="row">
    
    <div class="form-group col-12">
    <div class="p-1">
    <h2>Services Heading:</h2>
    <input class="inputform" type="text" name="servicesheading" value="<?php echo $servicesheading; ?>" />
    </div>
    </div>
    <div class="form-group col-12">
    <div class="p-1">
    <h2>Services Content:</h2>
    <textarea id="servicescontent" class="inputtextarea" name="servicescontent"><?php echo $servicescontent; ?></textarea>
    </div>
    </div>
    <div class="form-group col-12">
    <div class="p-1">
    <span style="font-size:20px;">For Adding Or Editing Service:  </span><a class="button button-primary button-large" href="edit.php?post_type=services">Click Here</a>
    </div>
    </div>
    
    </div>
<?php }

function sujoyroy_frontpage_counter_cb($post, $args) { ?>
<div class="row">
    <div class="form-group col-12">
    <div class="p-1">
    <span style="font-size:20px;">For Adding Or Editing Counter:  </span><a class="button button-primary button-large" href="edit.php?post_type=counter">Click Here</a>
    </div>
    </div>
</div>
<?php }

function sujoyroy_edu_exp_section_cb($post, $args){
    $experienceheading = get_post_meta($post->ID, 'experienceheading', true);
    $educationheading = get_post_meta($post->ID, 'educationheading', true); ?>
<div class="row">
    <div class="form-group col-6">
    <div class="p-1">
    <h2>Experience Heading</h2>
    <input class="inputform" type="text" id="experienceheading" name="experienceheading" value="<?php echo $experienceheading; ?>" />
    </div>
    </div>
    <div class="form-group col-6">
    <div class="p-1">
    <h2>Education Heading</h2>
    <input class="inputform" type="text" id="educationheading" name="educationheading" value="<?php echo $educationheading; ?>" />
    </div>
    </div>
    <div class="form-group col-6">
    <div class="p-1">
    <span style="font-size:20px;">For Adding Or Editing Experience:  </span><a class="button button-primary button-large" href="edit.php?post_type=experience">Click Here</a>
    </div>
    </div>
    <div class="form-group col-6">
    <div class="p-1">
    <span style="font-size:20px;">For Adding Or Editing Education:  </span><a class="button button-primary button-large" href="edit.php?post_type=education">Click Here</a>
    </div>
    </div>
</div>
<?php }

function sujoyroy_frontpage_cta_cb($post, $args) {
    $fctabgimg = get_post_meta($post->ID, 'fctabgimg', true);
    $fctaheading = get_post_meta($post->ID, 'fctaheading', true);
    $fctatext = get_post_meta($post->ID, 'fctatext', true);  ?>
<div class="row">
    <div class="form-group col-12">
    <?php if($fctabgimg) echo '<img style="width:250px;" src="'.$fctabgimg.'" />'; ?>
    <input style="margin:10px 0px;" type="text" class="inputform" id="image_url" name="fctabgimg" value="<?php echo $fctabgimg; ?>" />
    <input type="button" name="upload-btn" id="upload-btn" class="button-secondary" value="Upload Image">
    </div>
    <div class="form-group col-12">
    <div class="p-1">
    <h2>Call To Action Heading</h2>
    <input class="inputform" type="text" id="fctaheading" name="fctaheading" value="<?php echo $fctaheading; ?>" />
    </div>
    </div>
    <div class="form-group col-12">
    <div class="p-1">
    <h2>Call To Action Text</h2>
    <textarea id="fctatext" class="inputtextarea" name="fctatext"><?php echo $fctatext; ?></textarea>
    </div>
    </div>
</div>
<?php }

function sujoyroy_frontpage_testimonials_cb($post, $args) { 
    $ftestimonialheading = get_post_meta($post->ID, 'ftestimonialheading', true); 
    $ftestimonialtext = get_post_meta($post->ID, 'ftestimonialtext', true); ?>
<div class="row">
    <div class="form-group col-12">
    <div class="p-1">
    <h2>Testimonial Heading</h2>
    <input class="inputform" type="text" id="ftestimonialheading" name="ftestimonialheading" value="<?php echo $ftestimonialheading; ?>" />
    </div>
    </div>
    <div class="form-group col-12">
    <div class="p-1">
    <h2>Testimonial Text</h2>
    <textarea id="ftestimonialtext" class="inputtextarea" name="ftestimonialtext"><?php echo $ftestimonialtext; ?></textarea>
    </div>
    </div>
    <div class="form-group col-12">
    <div class="p-1">
    <span style="font-size:20px;">For Adding Or Editing Testimonials:  </span><a class="button button-primary button-large" href="edit.php?post_type=testimonials">Click Here</a>
    </div>
    </div>
</div>
<?php }

function sujoyroy_frontpage_blog_cb($post, $args){
    $fblogheading = get_post_meta($post->ID, 'fblogheading', true); 
    $fblogtext = get_post_meta($post->ID, 'fblogtext', true); ?>
<div class="row">
    <div class="form-group col-12">
    <div class="p-1">
    <h2>Blog Heading</h2>
    <input class="inputform" type="text" id="fblogheading" name="fblogheading" value="<?php echo $fblogheading; ?>" />
    </div>
    </div>
    <div class="form-group col-12">
    <div class="p-1">
    <h2>Blog Text</h2>
    <textarea id="fblogtext" class="inputtextarea" name="fblogtext"><?php echo $fblogtext; ?></textarea>
    </div>
    </div>
    <div class="form-group col-12">
    <div class="p-1">
    <span style="font-size:20px;">For Adding Or Editing Blog Post:  </span><a class="button button-primary button-large" href="edit.php">Click Here</a>
    </div>
    </div>
</div>
<?php }


function sujoyroy_testimonials_designation_cb($post, $args) {
$designation = get_post_meta($post->ID, 'designation', true); ?>
<div class="row">
    <div class="form-group col-12">
    <div class="p-1">
    <h2>Designation</h2>
    <input class="inputform" type="text" id="designation" name="designation" value="<?php echo $designation; ?>" />
    </div>
    </div>
</div>
<?php }

function sujoyroy_experience_year_cb($post, $args) {
    $experience_year = get_post_meta($post->ID, 'experience_year', true);
    $experience_company = get_post_meta($post->ID, 'experience_company', true); ?>
    <div class="row">
        <div class="form-group col-6">
        <div class="p-1">
        <h2>Year</h2>
        <input class="inputform" type="text" id="experience_year" name="experience_year" value="<?php echo $experience_year; ?>" />
        </div>
        </div>
        <div class="form-group col-6">
        <div class="p-1">
        <h2>Company</h2>
        <input class="inputform" type="text" id="experience_company" name="experience_company" value="<?php echo $experience_company; ?>" />
        </div>
        </div>
    </div>
<?php }

function sujoyroy_education_year_cb($post, $args) {
    $education_year = get_post_meta($post->ID, 'education_year', true);
    $education_college = get_post_meta($post->ID, 'education_college', true);  ?>
    <div class="row">
        <div class="form-group col-6">
        <div class="p-1">
        <h2>Year</h2>
        <input class="inputform" type="text" id="education_year" name="education_year" value="<?php echo $education_year; ?>" />
        </div>
        </div>
        <div class="form-group col-6">
        <div class="p-1">
        <h2>College/Institution</h2>
        <input class="inputform" type="text" id="education_college" name="education_college" value="<?php echo $education_college; ?>" />
        </div>
        </div>
    </div>
<?php }

function sujoyroy_counter_cb($post, $args) {
    $counterno = get_post_meta($post->ID, 'counterno', true);
    $countericlass = get_post_meta($post->ID, 'countericlass', true);  ?>
    <div class="row">
        <div class="form-group col-6">
        <div class="p-1">
        <h2>Counter No</h2>
        <input class="inputform" type="number" id="counterno" name="counterno" value="<?php echo $counterno; ?>" />
        </div>
        </div>
        <div class="form-group col-6">
        <div class="p-1">
        <h2>Icon Class</h2>
        <input class="inputform" type="text" id="countericlass" name="countericlass" value="<?php echo $countericlass; ?>" />
        </div>
        </div>
    </div>
<?php }

function sujoyroy_page_post_banner_cb($post, $args) { 
    $pagebanner = get_post_meta($post->ID, 'pagebanner', true); ?>
<div class="row">
    <div class="form-group col-12">
    <?php if($pagebanner) echo '<img style="width:100%;" src="'.$pagebanner.'" />'; ?>
    <input style="margin:10px 0px;" type="text" class="inputform" id="image_url" name="pagebanner" value="<?php echo $pagebanner; ?>" />
    <input type="button" name="upload-btn" id="upload-btn" class="button-secondary" value="Upload Image">
    </div>
</div>
<?php }


function sujoyroy_seo_settings_cb($post, $args){
    $seometatitle = get_post_meta($post->ID, 'seometatitle', true); 
    $seometadesc = get_post_meta($post->ID, 'seometadesc', true); ?>
<div class="row">
    <div class="form-group col-12">
    <div class="p-1">
    <h2 style="font-size:20px;">SEO Meta Title</h2>
    <input class="inputform" type="text" id="seometatitle" name="seometatitle" value="<?php echo $seometatitle; ?>" />
    </div>
    </div>
    <div class="form-group col-12">
    <div class="p-1">
    <h2 style="font-size:20px;">SEO Meta Description</h2>
    <textarea id="seometadesc" class="inputtextarea" name="seometadesc"><?php echo $seometadesc; ?></textarea>
    </div>
    </div>
</div>
<?php }



function sujoyroy_save_homepage_metabox() { global $post;
    
    update_post_meta($post->ID, 'myskillheading', $_POST['myskillheading']);
    update_post_meta($post->ID, 'skillcontent', $_POST['skillcontent']);
    update_post_meta($post->ID, 'skillarea1', $_POST['skillarea1']);
    update_post_meta($post->ID, 'skillpercentage1', $_POST['skillpercentage1']);
    update_post_meta($post->ID, 'skillarea2', $_POST['skillarea2']);
    update_post_meta($post->ID, 'skillpercentage2', $_POST['skillpercentage2']);
    update_post_meta($post->ID, 'skillarea3', $_POST['skillarea3']);
    update_post_meta($post->ID, 'skillpercentage3', $_POST['skillpercentage3']);
    update_post_meta($post->ID, 'skillarea4', $_POST['skillarea4']);
    update_post_meta($post->ID, 'skillpercentage4', $_POST['skillpercentage4']);

    update_post_meta($post->ID, 'servicesicon', $_POST['servicesicon']);

    update_post_meta($post->ID, 'servicesheading', $_POST['servicesheading']);
    update_post_meta($post->ID, 'servicescontent', $_POST['servicescontent']);

    update_post_meta($post->ID, 'designation', $_POST['designation']);

    update_post_meta($post->ID, 'experience_year', $_POST['experience_year']);
    update_post_meta($post->ID, 'experience_company', $_POST['experience_company']);
    update_post_meta($post->ID, 'education_year', $_POST['education_year']);
    update_post_meta($post->ID, 'education_college', $_POST['education_college']);

    update_post_meta($post->ID, 'counterno', $_POST['counterno']);
    update_post_meta($post->ID, 'countericlass', $_POST['countericlass']);

    update_post_meta($post->ID, 'experienceheading', $_POST['experienceheading']);
    update_post_meta($post->ID, 'educationheading', $_POST['educationheading']);

    update_post_meta($post->ID, 'fctabgimg', $_POST['fctabgimg']);
    update_post_meta($post->ID, 'fctaheading', $_POST['fctaheading']);
    update_post_meta($post->ID, 'fctatext', $_POST['fctatext']);

    update_post_meta($post->ID, 'ftestimonialheading', $_POST['ftestimonialheading']);
    update_post_meta($post->ID, 'ftestimonialtext', $_POST['ftestimonialtext']);

    update_post_meta($post->ID, 'fblogheading', $_POST['fblogheading']);
    update_post_meta($post->ID, 'fblogtext', $_POST['fblogtext']);

    update_post_meta($post->ID, 'pagebanner', $_POST['pagebanner']);

    update_post_meta($post->ID, 'seometatitle', $_POST['seometatitle']);
    update_post_meta($post->ID, 'seometadesc', $_POST['seometadesc']);

}
add_action('save_post','sujoyroy_save_homepage_metabox');
        