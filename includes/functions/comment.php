<?php 

// Comment list
function travelnest_comments($comment, $args, $depth){
    $GLOBALS['comment'] = $comment;
    extract($args, EXTR_SKIP);
    ?>


<div class="people-content d-flex wow animate fadeInUp" data-wow-duration="600ms" data-wow-delay="0s">
            <?php
            if(get_avatar($comment)) : ?>
                <div class="people-image">
                    <?php echo get_avatar($comment, 70, null, null, array('class'=> 'img-circle')); ?>
                </div>
                <?php endif; ?>
                <div class="people-comment">
                    <div class="name_and_btn d-flex justify-content-between">
                        <div class="">
                            <h4> <?php comment_author(); ?> </h4>
                            <span> <?php comment_time(get_option('date_format')); ?> </span>
                        </div>   
                        <p class="btn btn-reply"><?php comment_reply_link(array_merge( $args, array('reply_text'=>'<i class="bi-reply-all-fill"></i>'.esc_html__('Reply', 'travelnest'), 'depth' => $depth, 'max_depth' => $args['max_depth']))); ?></p>
                            
                    </div>    
                    <p class="default-content"><?php echo get_comment_text(); ?></p>
                </div>
                
        </div>
<?php
}
// Move the comment field to bottom
add_filter( 'comment_form_fields', function ( $fields ) {
    $comment_field = $fields['comment'];
    unset( $fields['comment'] );
    $fields['comment'] = $comment_field;
    return $fields;
});
?>