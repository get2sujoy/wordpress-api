<?php

if ( post_password_required() )
    return;
?>
 
<div id="comments" class="comments-area">
    
    <?php if ( have_comments() ) : ?><div class="blog_post blog_style2">
        <h2 class="comments-title">
            <?php
                printf( _nx( 'One thought on "%2$s"', '%1$s thoughts on "%2$s"', get_comments_number(), 'comments title', 'twentythirteen' ),
                    number_format_i18n( get_comments_number() ), '<span>' . get_the_title() . '</span>' );
            ?>
        </h2>
 
        <ul class="comment-list">
            <?php
                wp_list_comments( array(
                    'walker'            => null,
                    'max_depth'         => '',
                    'style'             => 'ul',
                    'callback'          => null,
                    'end-callback'      => null,
                    'type'              => 'all',
                    'page'              => '',
                    'per_page'          => '',
                    'avatar_size'       => 32,
                    'reverse_top_level' => null,
                    'reverse_children'  => '',
                    'format'            => 'html5', // or 'xhtml' if no 'HTML5' theme support
                    'short_ping'        => false,   // @since 3.6
                    'echo'              => true     // boolean, default is true
                ) );
            ?>
        </ol><!-- .comment-list -->
 
        <?php
            // Are there comments to navigate through?
            if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) :
        ?>
        <nav class="navigation comment-navigation" role="navigation">
            <h1 class="screen-reader-text section-heading"><?php _e( 'Comment navigation', 'sujoyroy' ); ?></h1>
            <div class="nav-previous"><?php previous_comments_link( __( '&larr; Older Comments', 'sujoyroy' ) ); ?></div>
            <div class="nav-next"><?php next_comments_link( __( 'Newer Comments &rarr;', 'sujoyroy' ) ); ?></div>
        </nav><!-- .comment-navigation -->
        <?php endif; // Check for comment navigation ?>
 
        <?php if ( ! comments_open() && get_comments_number() ) : ?>
        <p class="no-comments"><?php _e( 'Comments are closed.' , 'sujoyroy' ); ?></p>
        <?php endif; ?>
 
    </div><?php endif; // have_comments() ?>
    
    

    <?php 
    //Declare Vars
            $comment_send = 'Submit Comment';
            $comment_reply = 'Leave a Message';
            $comment_reply_to = 'Reply';
            $comment_author = 'Name';
            $comment_email = 'E-Mail';
            $comment_body = 'Type Your Comment';
            $comment_url = 'Website';
            $comment_cookies_1 = ' By commenting you accept the';
            $comment_cookies_2 = ' Privacy Policy';
            $comment_before = 'Registration isn\'t required.';
            $comment_cancel = 'Cancel Reply';
 
            //Array
            $comments_args = array(
                //Define Fields
                'fields' => array(
                    //Author field
                    'author' => '<div class="form-group col-md-4"><input class="form-control" id="author" name="author" aria-required="true" placeholder="' . $comment_author .'"></input></div>',
                    //Email Field
                    'email' => '<div class="form-group col-md-4"><input class="form-control" id="email" name="email" placeholder="' . $comment_email .'"></input></div>',
                    //URL Field
                    'url' => '<div class="form-group col-md-4"><input class="form-control" id="url" name="url" placeholder="' . $comment_url .'"></input></div>',
                    //Cookies
                    'cookies' => '<div class="form-group col-md-12"><input type="checkbox" required>' . $comment_cookies_1 . '<a href="' . get_privacy_policy_url() . '">' . $comment_cookies_2 . '</a></div>',
                ),

                'class_form' => __( 'sujoy-comment-form row' ),
                'class_container'=> __( 'comment-respond blog_post blog_style2' ),
                // Change the title of send button
                'label_submit' => __( $comment_send ),
                // Change the title of the reply section
                'title_reply' => __( $comment_reply ),
                // Change the title of the reply section
                'title_reply_to' => __( $comment_reply_to ),
                //Cancel Reply Text
                'cancel_reply_link' => __( $comment_cancel ),
                // Redefine your own textarea (the comment body).
                'comment_field' => '<div class="form-group col-md-12"><textarea class="form-control" cols="45" rows="4" id="comment" name="comment" aria-required="true" placeholder="' . $comment_body .'"></textarea></div>',
                //Submit Button ID
                'id_submit' => __( 'comment-submit' ),
                'class_submit' => __( 'theme-btn btn-style-four' ),
                'submit_field' => '<div class="form-group col-md-12">%1$s %2$s</div>',
                'comment_notes_before' => '',
                'comment_notes_after' => '<div class="form-group col-md-12"><p class="form-allowed-tags">' .
            __( 'You may use these <abbr title="HyperText Markup Language">HTML</abbr> tags and attributes:', 'bongga' ) .
            '</p><div class="alert alert-info">' . allowed_tags() . '</div></div>'

            );
          comment_form( $comments_args ); ?>


</div><!-- #comments -->




    