<?php 
/*
Template Name: Home 
*/
get_header(); 
?>
<?php if (have_posts()) : the_post(); ?>

<?php 
sujoyroy_frontpage_slider();
sujoyroy_frontpage_cta();
sujoyroy_frontpage_welcome();
sujoyroy_frontpage_cause();
sujoyroy_frontpage_services(); 
sujoyroy_frontpage_event();
sujoyroy_frontpage_cta_two();
sujoyroy_frontpage_volunter();
sujoyroy_frontpage_gallery();
sujoyroy_frontpage_news();
 ?>

<?php 
endif;
get_footer();
?>