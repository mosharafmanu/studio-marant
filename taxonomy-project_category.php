<?php
/**
 * Project category archive template.
 *
 * @package Studio_Marant
 */

get_header();

$current_term = get_queried_object();
$project_terms = get_terms(
	array(
		'taxonomy'   => 'project_category',
		'hide_empty' => true,
	)
);

$term_color = '';
$current_term_icon = null;

if ( $current_term instanceof WP_Term && function_exists( 'get_field' ) ) {
	$term_color        = get_field( 'project_category_color', 'project_category_' . $current_term->term_id );
	$current_term_icon = get_field( 'project_category_icon', 'project_category_' . $current_term->term_id );
}

$term_color = sanitize_hex_color( $term_color ) ?: '#f47f2a';

$term_projects = array();

if ( $current_term instanceof WP_Term ) {
	$term_projects = get_posts(
		array(
			'post_type'        => 'project',
			'posts_per_page'   => -1,
			'post_status'      => 'publish',
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'tax_query'        => array(
				array(
					'taxonomy' => 'project_category',
					'field'    => 'term_id',
					'terms'    => $current_term->term_id,
				),
			),
			'suppress_filters' => false,
		)
	);
}
?>

<main id="primary" class="site-main project-term-page">
	<?php if ( $current_term instanceof WP_Term ) : ?>
		<section class="project-term-hero" style="--project-term-color: <?php echo esc_attr( $term_color ); ?>;" aria-labelledby="project-term-title">
			<?php
			if ( function_exists( 'studio_marant_render_project_category_nav' ) ) {
				studio_marant_render_project_category_nav(
					array(
						'current_term_id' => $current_term->term_id,
						'class'           => 'project-term-hero__mobile-nav home-template__category-nav',
						'terms'           => is_wp_error( $project_terms ) ? array() : $project_terms,
					)
				);
			}
			?>

			<p id="project-term-title" class="project-term-hero__name"><?php echo esc_html( $current_term->name ); ?></p>

			<?php if ( term_description( $current_term ) ) : ?>
				<div class="project-term-hero__description">
					<?php echo wp_kses_post( term_description( $current_term ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $current_term_icon && function_exists( 'studio_marant_render_icon' ) ) : ?>
				<span class="project-term-hero__mobile-icon" aria-hidden="true">
					<?php studio_marant_render_icon( $current_term_icon, array( 'class' => 'project-term-hero__mobile-icon-media', 'alt' => '' ) ); ?>
				</span>
			<?php endif; ?>
		</section>
	<?php endif; ?>

	<div class="home-template__nav-band layout-padding" aria-label="<?php echo esc_attr__( 'Project category navigation', 'studio-marant' ); ?>">
		<nav class="home-template__primary-nav" aria-label="<?php echo esc_attr__( 'Primary navigation', 'studio-marant' ); ?>">
			<?php
			if ( has_nav_menu( 'mainMenu' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'mainMenu',
						'container'      => false,
						'menu_class'     => 'main-menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
			} else {
				?>
				<ul class="main-menu">
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ?: home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'Projects', 'studio-marant' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'studio-marant' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'studio-marant' ); ?></a></li>
				</ul>
				<?php
			}
			?>
		</nav>

		<?php
		if ( function_exists( 'studio_marant_render_site_logo' ) && function_exists( 'studio_marant_get_site_logo' ) && studio_marant_get_site_logo() ) {
			studio_marant_render_site_logo(
				array(
					'class'      => 'home-template__logo-image',
					'link_class' => 'home-template__logo',
				)
			);
		} else {
			?>
			<a class="home-template__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php bloginfo( 'name' ); ?>
			</a>
			<?php
		}
		?>

		<?php
		if ( function_exists( 'studio_marant_render_project_category_nav' ) ) {
			studio_marant_render_project_category_nav(
				array(
					'current_term_id' => $current_term instanceof WP_Term ? $current_term->term_id : 0,
					'terms'           => is_wp_error( $project_terms ) ? array() : $project_terms,
				)
			);
		}
		?>
	</div>

	<section class="projects-archive" aria-labelledby="project-term-projects-title">
		<h1 id="project-term-projects-title" class="screen-reader-text">
			<?php echo esc_html( $current_term instanceof WP_Term ? $current_term->name : __( 'Projects', 'studio-marant' ) ); ?>
		</h1>

		<?php if ( ! empty( $term_projects ) ) : ?>
			<ul class="projects-archive__list">
				<?php foreach ( $term_projects as $term_project ) : ?>
					<?php
					$date_label    = function_exists( 'get_field' ) ? get_field( 'project_date_label', $term_project->ID ) : '';
					$list_subtitle = function_exists( 'get_field' ) ? get_field( 'project_list_subtitle', $term_project->ID ) : '';
					?>
					<li class="projects-archive__item">
						<a class="projects-archive__link" href="<?php echo esc_url( get_permalink( $term_project ) ); ?>">
							<span class="projects-archive__date"><?php echo esc_html( $date_label ); ?></span>
							<span class="projects-archive__content">
								<span class="projects-archive__title"><?php echo esc_html( get_the_title( $term_project ) ); ?></span>
								<?php if ( $list_subtitle ) : ?>
									<span class="projects-archive__subtitle"><?php echo esc_html( $list_subtitle ); ?></span>
								<?php endif; ?>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</section>

	<a class="projects-archive__mobile-close" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ?: home_url( '/projects/' ) ); ?>">
		<?php esc_html_e( 'Close', 'studio-marant' ); ?>
	</a>
</main>

<?php
get_footer();
