<?php
/**
 * Ajax Load More Block Render
 *
 * @package AjaxLoadMore
 */

$target    = $attributes['target'];
$filter_id = $attributes['id'];

if ( $target && $filter_id ) {
	// Encode shortcode brackets in the output, as WordPress core runs `do_shortcode` over block output again in `the_content`.
	// This prevents request-derived values (e.g. querystring filter values) from running as shortcodes.
	echo alm_encode_shortcode_brackets( do_shortcode( '[ajax_load_more_filters id="' . esc_attr( $filter_id ) . '" target="' . esc_attr( $target ) . '"]' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

} else {
	// Block editor display messages.
	if ( ! $filter_id ) {
		ALM_BLOCK::alm_block_editor_message(
			__( 'Ajax Load More: Filters', 'ajax-load-more' ),
			__( 'Select a filter to display from the block settings.', 'ajax-load-more' )
		);
	} else {
		ALM_BLOCK::alm_block_editor_message(
			__( 'Ajax Load More: Filters', 'ajax-load-more' ),
			__( 'You must enter an Ajax Load More target for this filter.', 'ajax-load-more' )
		);
	}
}
