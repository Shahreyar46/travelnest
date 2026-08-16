<?php
/**
 * The template for displaying search forms
 *
 * @package travelnest
 */
?>
<form method="get" id="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search" class="search-form">
<div class="input-group">
 <input type="text" id="s" name="s" class="form-control" placeholder="<?php esc_attr_e( 'Search...', 'travelnest' ); ?>">
 <button type="submit" id="searchsubmit"><i class='bx bx-paper-plane'></i></button>
 </div>
</form>
