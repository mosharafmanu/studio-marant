<?php
/**
 * Project category navigation helpers.
 *
 * @package Studio_Marant
 */

if ( ! function_exists( 'studio_marant_render_project_category_nav' ) ) {
	/**
	 * Render the shared project category navigation.
	 *
	 * @param array $args Render arguments.
	 * @return string|void
	 */
	function studio_marant_render_project_category_nav( $args = array() ) {
		$defaults = array(
			'current_term_id' => 0,
			'class'           => 'home-template__category-nav',
			'menu_class'      => 'main-menu',
			'terms'           => null,
			'all_active'      => false,
			'echo'            => true,
		);
		$args     = wp_parse_args( $args, $defaults );
		$terms    = is_array( $args['terms'] ) ? $args['terms'] : get_terms(
			array(
				'taxonomy'   => 'project_category',
				'hide_empty' => true,
			)
		);
		$archive  = get_post_type_archive_link( 'project' ) ?: home_url( '/projects/' );

		ob_start();
		?>
		<nav class="<?php echo esc_attr( $args['class'] ); ?>" aria-label="<?php echo esc_attr__( 'Project categories', 'studio-marant' ); ?>">
			<ul class="<?php echo esc_attr( $args['menu_class'] ); ?>">
				<li class="<?php echo $args['all_active'] ? 'is-current-term' : ''; ?>">
					<a href="<?php echo esc_url( $archive ); ?>"><?php esc_html_e( 'All', 'studio-marant' ); ?></a>
				</li>
				<?php if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) : ?>
					<?php foreach ( $terms as $term ) : ?>
						<?php
						$term_icon  = function_exists( 'get_field' ) ? get_field( 'project_category_icon', 'project_category_' . $term->term_id ) : null;
						$is_current = (int) $args['current_term_id'] === (int) $term->term_id;
						?>
						<li class="<?php echo $is_current ? 'is-current-term' : ''; ?>">
							<a class="home-template__category-link<?php echo $term_icon ? ' has-icon' : ''; ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>">
								<span class="home-template__category-label"><?php echo esc_html( $term->name ); ?></span>
								<?php if ( $term_icon && function_exists( 'studio_marant_render_icon' ) ) : ?>
									<span class="home-template__category-icon" aria-hidden="true">
										<?php studio_marant_render_icon( $term_icon, array( 'class' => 'home-template__category-icon-media', 'alt' => '' ) ); ?>
									</span>
								<?php endif; ?>
							</a>
						</li>
					<?php endforeach; ?>
				<?php endif; ?>
			</ul>
		</nav>
		<?php
		$output = ob_get_clean();

		if ( $args['echo'] ) {
			echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return;
		}

		return $output;
	}
}
