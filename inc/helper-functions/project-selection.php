<?php
/**
 * Project selection helpers.
 *
 * @package Studio_Marant
 */

if ( ! function_exists( 'studio_marant_get_landing_featured_projects' ) ) {
	/**
	 * Get projects selected on the front page landing settings.
	 *
	 * @return WP_Post[]
	 */
	function studio_marant_get_landing_featured_projects() {
		if ( ! function_exists( 'get_field' ) ) {
			return array();
		}

		$front_page_id = (int) get_option( 'page_on_front' );

		if ( ! $front_page_id && is_front_page() ) {
			$front_page_id = get_the_ID();
		}

		if ( ! $front_page_id ) {
			return array();
		}

		$projects = get_field( 'landing_featured_projects', $front_page_id );

		if ( ! is_array( $projects ) ) {
			return array();
		}

		return array_values(
			array_filter(
				$projects,
				static function ( $project ) {
					return $project instanceof WP_Post && 'project' === $project->post_type;
				}
			)
		);
	}
}
