<?php
/**
 * Studio Marant site settings helpers.
 *
 * @package Studio_Marant
 */

if ( ! function_exists( 'studio_marant_get_site_setting' ) ) {
	/**
	 * Read an ACF option field safely.
	 *
	 * @param string $field_name Option field name.
	 * @return mixed
	 */
	function studio_marant_get_site_setting( $field_name ) {
		if ( ! function_exists( 'get_field' ) || empty( $field_name ) ) {
			return null;
		}

		return get_field( $field_name, 'options' );
	}
}

if ( ! function_exists( 'studio_marant_get_site_logo' ) ) {
	/**
	 * Get the main site logo.
	 *
	 * @return array|false
	 */
	function studio_marant_get_site_logo() {
		$logo = studio_marant_get_site_setting( 'site_logo' );

		return is_array( $logo ) ? $logo : false;
	}
}

if ( ! function_exists( 'studio_marant_get_site_white_logo' ) ) {
	/**
	 * Get the white site logo.
	 *
	 * @return array|false
	 */
	function studio_marant_get_site_white_logo() {
		$logo = studio_marant_get_site_setting( 'site_white_logo' );

		return is_array( $logo ) ? $logo : false;
	}
}

if ( ! function_exists( 'studio_marant_get_site_address' ) ) {
	/**
	 * Get the global studio address.
	 *
	 * @return string
	 */
	function studio_marant_get_site_address() {
		$address = studio_marant_get_site_setting( 'site_address' );

		return is_string( $address ) ? $address : '';
	}
}

if ( ! function_exists( 'studio_marant_render_site_logo' ) ) {
	/**
	 * Render the main site logo linked to the homepage.
	 *
	 * @param array $args Render arguments.
	 * @return string|void
	 */
	function studio_marant_render_site_logo( $args = array() ) {
		$logo = studio_marant_get_site_logo();

		if ( ! $logo ) {
			return;
		}

		$defaults = array(
			'class'      => 'site-logo',
			'alt'        => get_bloginfo( 'name' ),
			'link_class' => 'site-logo-link',
			'echo'       => true,
			'variant'    => 'default',
		);
		$args     = wp_parse_args( $args, $defaults );
		$logo     = 'white' === $args['variant'] && function_exists( 'studio_marant_get_site_white_logo' ) && studio_marant_get_site_white_logo() ? studio_marant_get_site_white_logo() : $logo;

		ob_start();
		?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo esc_attr( $args['link_class'] ); ?>" rel="home">
			<?php
			if ( function_exists( 'studio_marant_render_responsive_picture' ) ) {
				studio_marant_render_responsive_picture(
					$logo,
					array(
						'class'      => $args['class'],
						'alt'        => $args['alt'],
						'sizes'      => '(max-width: 767px) 160px, 220px',
						'size_group' => 'small',
					)
				);
			} else {
				printf(
					'<img src="%1$s" alt="%2$s" class="%3$s" />',
					esc_url( $logo['url'] ?? '' ),
					esc_attr( $args['alt'] ),
					esc_attr( $args['class'] )
				);
			}
			?>
		</a>
		<?php
		$output = ob_get_clean();

		if ( $args['echo'] ) {
			echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return;
		}

		return $output;
	}
}
