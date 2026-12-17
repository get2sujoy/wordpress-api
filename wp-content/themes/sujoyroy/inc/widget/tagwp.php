<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
} ?>

<div class="recent_news_widget">
    <div class="recent_inner">
        <ul>
            <?php
            $tags = get_tags( array('orderby' => 'count', 'order' => 'DESC', 'number'=>50) );
                foreach ( (array) $tags as $tag ) {
                echo '<li><a href="' . get_tag_link ($tag->term_id) . '" rel="tag" title="'. $tag->name.'" >' . $tag->name . '</a></li>';
                }
            ?>
        </ul>
    </div>
</div>
        