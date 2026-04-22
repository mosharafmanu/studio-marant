<?php
/**
 * Responsive picture helper.
 *
 * Renders responsive picture elements with srcset and sizes. Supports both
 * predefined image tokens (for theme consistency) and the approved shared
 * image-size ladder from docs/IMAGE_SIZE_POLICY.md.
 *
 * @package Studio_Marant
 */

if ( ! function_exists( 'studio_marant_render_responsive_picture' ) ) {
	/**
	 * Render a responsive picture element.
	 *
	 * Generates optimized responsive images using either predefined size tokens
	 * or WordPress-registered image sizes. Supports lazy loading and fetch priority.
	 *
	 * @param array $image ACF image array with 'ID' and 'url' keys, or field name.
	 * @param array $args {
	 *     Optional configuration.
	 *
	 *     @type string $class         CSS class for img tag. Default ''.
	 *     @type string $alt           Alt text. Default uses image meta alt.
	 *     @type string $sizes         Responsive sizes attribute. Default '(max-width: 768px) 100vw, (max-width: 1024px) 50vw, 33vw'.
	 *     @type bool   $lazy          Enable lazy loading. Default true.
	 *     @type string $fetchpriority 'high', 'low', or 'auto'. Default 'auto'.
	 *     @type bool   $echo          Echo or return HTML. Default true.
	 *     @type string $size_group    Predefined token group for consistency. Default null.
	 * }
	 * @return string|void HTML or void if echo is true.
	 */
	function studio_marant_render_responsive_picture( $image, $args = [] ) {
		$default_sizes = '(max-width: 768px) 100vw, (max-width: 1024px) 50vw, 33vw';
		$defaults = [
			'class'              => '',
			'alt'                => '',
			'sizes'              => $default_sizes,
			'lazy'               => true,
			'fetchpriority'      => 'auto',
			'echo'               => true,
			'size_group'         => null,
			'mobile_size_group'  => null,
			'mobile_media_query' => '(max-width: 767px)',
		];
		$args = wp_parse_args( $args, $defaults );

		// Accept array or field name.
		if ( is_array( $image ) && isset( $image['ID'], $image['url'] ) ) {
			$image_data = $image;
		} else {
			$image_data = get_field( $image );
			if ( ! $image_data ) {
				$image_data = get_sub_field( $image );
			}
		}

		if ( ! $image_data || ! isset( $image_data['ID'], $image_data['url'] ) ) {
			return;
		}

		$file_id = intval( $image_data['ID'] );
		$alt     = esc_attr( $args['alt'] ? $args['alt'] : ( $image_data['alt'] ?? '' ) );
		$class   = esc_attr( $args['class'] );
		$sizes   = esc_attr( $args['sizes'] );

		// Use predefined size token if specified.
		if ( ! empty( $args['size_group'] ) ) {
			$token_map = [
				'tiny'    => 'sm-100',
				'small'   => 'sm-300',
				'medium'  => 'sm-600',
				'large'   => 'sm-750',
				'xlarge'  => 'sm-900',
				'max'     => 'sm-1200',
				'sm-100'  => 'sm-100',
				'sm-300'  => 'sm-300',
				'sm-600'  => 'sm-600',
				'sm-750'  => 'sm-750',
				'sm-900'  => 'sm-900',
				'sm-1200' => 'sm-1200',
			];
			$variant_map = [
				'sm-100'  => [ 'sm-100' ],
				'sm-300'  => [ 'sm-100', 'sm-300' ],
				'sm-600'  => [ 'sm-100', 'sm-300', 'sm-600' ],
				'sm-750'  => [ 'sm-300', 'sm-600', 'sm-750' ],
				'sm-900'  => [ 'sm-300', 'sm-600', 'sm-750', 'sm-900' ],
				'sm-1200' => [ 'sm-300', 'sm-600', 'sm-750', 'sm-900', 'sm-1200' ],
			];
			$sizes_map = [
				'sm-100'  => '100px',
				'sm-300'  => '(max-width: 767px) 50vw, 300px',
				'sm-600'  => '(max-width: 767px) 50vw, 600px',
				'sm-750'  => '(max-width: 767px) 100vw, 750px',
				'sm-900'  => '(max-width: 767px) 100vw, 900px',
				'sm-1200' => '(max-width: 767px) 100vw, 1200px',
			];

			if ( isset( $token_map[ $args['size_group'] ] ) ) {
				$token = $token_map[ $args['size_group'] ];
				$token_src = wp_get_attachment_image_src( $file_id, $token );

				if ( ! $token_src ) {
					return;
				}

				$image_meta    = wp_get_attachment_metadata( $file_id );
				$token_url    = $token_src[0];
				$token_width  = $token_src[1];
				$token_height = $token_src[2];
				$srcset_array = [];

				if ( isset( $variant_map[ $token ] ) ) {
					foreach ( $variant_map[ $token ] as $variant ) {
						$variant_src = wp_get_attachment_image_src( $file_id, $variant );
						if ( $variant_src ) {
							$srcset_array[ $variant_src[1] ] = $variant_src[0] . ' ' . $variant_src[1] . 'w';
						}
					}
				}

				if ( ! empty( $image_meta['width'] ) && ! empty( $image_data['url'] ) ) {
					$srcset_array[ intval( $image_meta['width'] ) ] = $image_data['url'] . ' ' . intval( $image_meta['width'] ) . 'w';
				}

				if ( empty( $srcset_array ) ) {
					$srcset_array[ $token_width ] = $token_url . ' ' . $token_width . 'w';
				}
				ksort( $srcset_array );
				$srcset = implode( ', ', $srcset_array );

				$loading_attr = $args['lazy'] ? 'lazy' : 'eager';
				$fetchpriority_attr = '';

				if ( 'auto' !== $args['fetchpriority'] && in_array( $args['fetchpriority'], [ 'high', 'low' ], true ) ) {
					$fetchpriority_attr = ' fetchpriority="' . esc_attr( $args['fetchpriority'] ) . '"';
				}

				$mobile_source = '';
				$mobile_token = '';

				if ( ! empty( $args['mobile_size_group'] ) && isset( $token_map[ $args['mobile_size_group'] ] ) ) {
					$mobile_token = $token_map[ $args['mobile_size_group'] ];
				}

				if ( '' !== $mobile_token ) {
					$mobile_src       = wp_get_attachment_image_src( $file_id, $mobile_token );
					$mobile_srcset    = '';
					$mobile_srcset_array = [];

					if ( $mobile_src ) {
						if ( isset( $variant_map[ $mobile_token ] ) ) {
							foreach ( $variant_map[ $mobile_token ] as $mobile_variant ) {
								$mobile_variant_src = wp_get_attachment_image_src( $file_id, $mobile_variant );
								if ( $mobile_variant_src ) {
									$mobile_srcset_array[ $mobile_variant_src[1] ] = $mobile_variant_src[0] . ' ' . $mobile_variant_src[1] . 'w';
								}
							}
						}

						if ( ! empty( $image_meta['width'] ) && ! empty( $image_data['url'] ) ) {
							$mobile_srcset_array[ intval( $image_meta['width'] ) ] = $image_data['url'] . ' ' . intval( $image_meta['width'] ) . 'w';
						}

						if ( empty( $mobile_srcset_array ) ) {
							$mobile_srcset_array[ $mobile_src[1] ] = $mobile_src[0] . ' ' . $mobile_src[1] . 'w';
						}
						ksort( $mobile_srcset_array );
						$mobile_srcset = implode( ', ', $mobile_srcset_array );

						$mobile_source = sprintf(
							'<source media="%s" srcset="%s" sizes="100vw" />',
							esc_attr( $args['mobile_media_query'] ),
							esc_attr( $mobile_srcset )
						);
					}
				}

				$sizes_attr = $default_sizes === $args['sizes'] && isset( $sizes_map[ $token ] ) ? $sizes_map[ $token ] : $args['sizes'];

				$html = sprintf(
					'<picture>%s<img src="%s" srcset="%s" sizes="%s" width="%d" height="%d" alt="%s" class="%s" loading="%s"%s /></picture>',
					$mobile_source,
					esc_url( $token_url ),
					esc_attr( $srcset ),
					esc_attr( $sizes_attr ),
					esc_attr( $token_width ),
					esc_attr( $token_height ),
					$alt,
					$class,
					esc_attr( $loading_attr ),
					$fetchpriority_attr
				);

				if ( $args['echo'] ) {
					echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					return;
				}

				return $html;
			}
		}

		// Handle SVG images
		$file_path = get_attached_file( $file_id );

		if ( ! file_exists( $file_path ) ) {
			return;
		}

		$extension = strtolower( pathinfo( $file_path, PATHINFO_EXTENSION ) );
		$mime_type = mime_content_type( $file_path );

		if ( $extension === 'svg' && in_array( $mime_type, ['image/svg+xml', 'text/plain'], true ) ) {
			$svg_content = file_get_contents( $file_path );

			if ( strpos( $svg_content, '<svg' ) !== false ) {
				$aria_label = $alt ?: 'SVG Image';
				$class_attr = $class ? ' class="' . $class . '"' : '';
				$svg_tag = preg_replace( '/<svg/', '<svg' . $class_attr . ' role="img" aria-label="' . $aria_label . '"', $svg_content, 1 );
				$svg_tag = preg_replace( '/<\?xml.*?\?>/', '', $svg_tag );

				if ( $args['echo'] ) {
					echo $svg_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					return;
				}

				return $svg_tag;
			}
		} else {
			// Build srcset from registered sizes
			$srcset_array = [];
			$image_meta   = wp_get_attachment_metadata( $file_id );

			if ( $image_meta ) {
				$original_width  = $image_meta['width'] ?? 0;
				$original_height = $image_meta['height'] ?? 0;

				// Add original size first.
				if ( $original_width > 0 ) {
					$srcset_array[] = $image_data['url'] . ' ' . $original_width . 'w';
				}

				// Add only the approved shared registered sizes.
				if ( isset( $image_meta['sizes'] ) && ! empty( $image_meta['sizes'] ) ) {
					$approved_sizes = [ 'thumbnail', 'sm-100', 'sm-300', 'sm-600', 'sm-750', 'sm-900', 'sm-1200' ];

					foreach ( $approved_sizes as $size_name ) {
						if ( empty( $image_meta['sizes'][ $size_name ] ) ) {
							continue;
						}

						$size_url = wp_get_attachment_image_src( $file_id, $size_name );
						if ( $size_url && isset( $size_url[1] ) ) {
							$srcset_array[] = $size_url[0] . ' ' . $size_url[1] . 'w';
						}
					}
				}
			} else {
				// Fallback to original.
				$srcset_array[] = $image_data['url'] . ' 1920w';
			}

			// Sort by width ascending
			usort( $srcset_array, function( $a, $b ) {
				preg_match( '/(\d+)w/', $a, $matches_a );
				preg_match( '/(\d+)w/', $b, $matches_b );
				$width_a = intval( $matches_a[1] ?? 0 );
				$width_b = intval( $matches_b[1] ?? 0 );
				return $width_a - $width_b;
			});

			$srcset = implode( ', ', $srcset_array );

			// Build picture element.
			$html = '<picture>';
			$html .= '<img ';
			$html .= 'src="' . esc_url( $image_data['url'] ) . '" ';
			$html .= 'srcset="' . esc_attr( $srcset ) . '" ';
			$html .= 'sizes="' . $sizes . '" ';
			$html .= 'alt="' . $alt . '" ';
			if ( $class ) {
				$html .= 'class="' . $class . '" ';
			}
			if ( $args['lazy'] ) {
				$html .= 'loading="lazy" ';
			}
			if ( 'auto' !== $args['fetchpriority'] && in_array( $args['fetchpriority'], [ 'high', 'low' ], true ) ) {
				$html .= 'fetchpriority="' . esc_attr( $args['fetchpriority'] ) . '" ';
			}
			$html .= '/>';
			$html .= '</picture>';

			if ( $args['echo'] ) {
				echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} else {
				return $html;
			}
		}
	}
}
