<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
} ?>
<div class="categories_widget"><ul>
    <?php 
        $args = array(
                                'taxonomy'      => 'category',
                                'parent'        => 0, // get top level categories
                                'orderby'       => 'name',
                                'order'         => 'ASC',
                                'hierarchical'  => 1,
                                'pad_counts'    => 0
    );

    $categories = get_categories( $args );
    foreach ( $categories as $category ){
        $category_id = get_cat_ID( $category->name );
        echo '<li><a href="' . get_category_link( $category_id ) .'">'. $category->name . '<span> ['. $category->count .']</span> <i class="fa fa-angle-right" aria-hidden="true"></i></a></li>';

          } ?>                   
</ul></div>