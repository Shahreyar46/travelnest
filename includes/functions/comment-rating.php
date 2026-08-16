<?php 

//Create the rating interface.
add_action( 'comment_form_logged_in_after', 'travelnest_comment_rating_rating_field' );
add_action( 'comment_form_after_fields', 'travelnest_comment_rating_rating_field' );
function travelnest_comment_rating_rating_field () {
	?>
	<label for="rating">Rating<span class="required">*</span></label>
	<fieldset class="travelnest-comments-rating">
		<span class="star-cb-group">
			<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
				<input type="radio" id="rating-<?php echo esc_attr( $i ); ?>" name="travelnest_rating" value="<?php echo esc_attr( $i ); ?>" />
                <label for="rating-<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $i ); ?> </label>
			<?php endfor; ?>
		</span>
	</fieldset>
	<?php
}

//Save the rating submitted by the user.
add_action( 'comment_post', 'travelnest_comment_rating_save_comment_rating' );
function travelnest_comment_rating_save_comment_rating( $comment_id ) {
	if ( ( isset( $_POST['travelnest_rating'] ) ) && ( '' !== $_POST['travelnest_rating'] ) )
	$rating = intval( $_POST['travelnest_rating'] );
	add_comment_meta( $comment_id, 'travelnest_rating', $rating );
}

//Make the rating required.
add_filter( 'preprocess_comment', 'travelnest_comment_rating_require_rating' );
function travelnest_comment_rating_require_rating( $commentdata ) {
	if ( ! is_admin() && ( ! isset( $_POST['travelnest_rating'] ) || 0 === intval( $_POST['travelnest_rating'] ) ) )
	wp_die( __( 'Error: You did not add a rating. Hit the Back button on your Web browser and resubmit your comment with a rating.', 'travelnest' ) );
	return $commentdata;
}

//Display the rating on a submitted comment.
add_filter( 'comment_text', 'travelnest_comment_rating_display_rating');
function travelnest_comment_rating_display_rating( $comment_text ){

	if ( $rating = get_comment_meta( get_comment_ID(), 'travelnest_rating', true ) ) {
		$stars = '<p class="stars">';
		for ( $i = 1; $i <= $rating; $i++ ) {
			$stars .= '<i class="bx bxs-star"></i>';
		}
		$stars .= '</p>';
		$comment_text = $comment_text . $stars;
		return $comment_text;
	} else {
		return $comment_text;
	}
}
