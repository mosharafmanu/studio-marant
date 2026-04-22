<?php
/**
 * Studio Marant responsive image sizes.
 *
 * Implements the shared image-size ladder from docs/IMAGE_SIZE_POLICY.md.
 *
 * Approved generated widths for the current Studio Marant design system:
 * - 100
 * - 150x150 thumbnail (kept from WordPress core)
 * - 300
 * - 600
 * - 750
 * - 900
 * - 1200
 *
 * These widths use flexible height and are reused across the theme. Section
 * tokens remain stable in the responsive picture helper and map internally to
 * this shared size ladder.
 *
 * @package Studio_Marant
 */

add_action( 'after_setup_theme', 'studio_marant_register_image_sizes' );
function studio_marant_register_image_sizes() {
	add_image_size( 'sm-100', 100, 9999, false );
	add_image_size( 'sm-300', 300, 9999, false );
	add_image_size( 'sm-600', 600, 9999, false );
	add_image_size( 'sm-750', 750, 9999, false );
	add_image_size( 'sm-900', 900, 9999, false );
	add_image_size( 'sm-1200', 1200, 9999, false );
}

/**
 * Set the maximum srcset width.
 *
 * @return int
 */
add_filter( 'max_srcset_image_width', 'studio_marant_max_srcset_image_width' );
function studio_marant_max_srcset_image_width() {
	return 3840;
}

/**
 * Add shared image sizes to the media library dropdown.
 *
 * @param array $sizes Existing media size labels.
 * @return array
 */
add_filter( 'image_size_names_choose', 'studio_marant_custom_image_sizes_choose' );
function studio_marant_custom_image_sizes_choose( $sizes ) {
	return array_merge(
		$sizes,
		array(
			'sm-100'  => __( 'Shared Width 100', 'studio-marant' ),
			'sm-300'  => __( 'Shared Width 300', 'studio-marant' ),
			'sm-600'  => __( 'Shared Width 600', 'studio-marant' ),
			'sm-750'  => __( 'Shared Width 750', 'studio-marant' ),
			'sm-900'  => __( 'Shared Width 900', 'studio-marant' ),
			'sm-1200' => __( 'Shared Width 1200', 'studio-marant' ),
		)
	);
}

/**
 * Enable WebP support for uploads.
 *
 * @param array $mimes Allowed mime types.
 * @return array
 */
add_filter( 'mime_types', 'studio_marant_enable_webp_upload' );
function studio_marant_enable_webp_upload( $mimes ) {
	$mimes['webp'] = 'image/webp';
	return $mimes;
}

/**
 * Disable non-policy default image sizes.
 *
 * Keeps the core thumbnail size and the approved shared custom ladder while
 * avoiding extra near-duplicate core derivatives.
 *
 * @param array $sizes Generated intermediate image sizes.
 * @return array
 */
add_filter( 'intermediate_image_sizes_advanced', 'studio_marant_disable_default_image_sizes' );
function studio_marant_disable_default_image_sizes( $sizes ) {
	unset( $sizes['medium'] );
	unset( $sizes['medium_large'] );
	unset( $sizes['large'] );
	unset( $sizes['1536x1536'] );
	unset( $sizes['2048x2048'] );

	return $sizes;
}
