<?php
/**
 * Project archive template.
 *
 * @package Studio_Marant
 */

get_header();

$project_terms = get_terms(
	array(
		'taxonomy'   => 'project_category',
		'hide_empty' => true,
	)
);

$archive_projects = get_posts(
	array(
		'post_type'        => 'project',
		'posts_per_page'   => -1,
		'post_status'      => 'publish',
		'orderby'          => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'suppress_filters' => false,
	)
);

$featured_projects = function_exists( 'studio_marant_get_landing_featured_projects' ) ? studio_marant_get_landing_featured_projects() : array();

if ( empty( $featured_projects ) ) {
	$featured_projects = $archive_projects;
}

$project_items = array();

foreach ( $featured_projects as $featured_project ) {
	$thumbnail_id = get_post_thumbnail_id( $featured_project );

	if ( ! $thumbnail_id ) {
		continue;
	}

	$short_client  = function_exists( 'get_field' ) ? get_field( 'project_short_client_name', $featured_project->ID ) : '';
	$overview_year = function_exists( 'get_field' ) ? get_field( 'project_year', $featured_project->ID ) : '';
	$preview_title = implode( ', ', array_filter( array( $short_client, $overview_year ) ) );

	$project_items[] = array(
		'id'             => $featured_project->ID,
		'title'          => get_the_title( $featured_project ),
		'url'            => get_permalink( $featured_project ),
		'preview_title'  => $preview_title,
		'preview_image'  => wp_get_attachment_image_url( $thumbnail_id, 'sm-900' ),
		'preview_srcset' => wp_get_attachment_image_srcset( $thumbnail_id, 'sm-900' ),
		'preview_sizes'  => '(max-width: 767px) 82vw, 24vw',
		'image'          => array(
			'ID'  => $thumbnail_id,
			'url' => wp_get_attachment_url( $thumbnail_id ),
			'alt' => get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true ),
		),
	);
}

$project_item_count    = max( count( $project_items ), 1 );
$project_visible_count = min( $project_item_count, 3 );
$project_item_width    = min( 100, ( 100 / $project_visible_count ) * 1.38 );
$project_set_width     = $project_item_width * $project_item_count;
$project_start_offset  = $project_item_count > 1 ? 50 - ( $project_item_width * 1.5 ) : 0;
$project_end_offset    = $project_start_offset - $project_set_width;
$project_track_style   = sprintf(
	'--landing-desktop-item-width: %1$svw; --landing-desktop-set-width: %2$svw; --landing-desktop-start: %3$svw; --landing-desktop-end: %4$svw; --landing-mobile-set-height: %5$dvh; --landing-mobile-end: -%5$dvh;',
	number_format( $project_item_width, 6, '.', '' ),
	number_format( $project_set_width, 6, '.', '' ),
	number_format( $project_start_offset, 6, '.', '' ),
	number_format( $project_end_offset, 6, '.', '' ),
	100 * $project_item_count
);
?>

<main id="primary" class="site-main landing-page studio-entry projects-archive-page is-home-revealed" data-studio-entry>
	<section class="landing-hero" data-centered-carousel="always" data-centered-carousel-autoplay="false" data-centered-carousel-click="false" aria-label="<?php echo esc_attr__( 'Featured projects', 'studio-marant' ); ?>">
		<?php if ( ! empty( $project_items ) ) : ?>
			<div class="landing-hero__marquee">
				<div class="landing-hero__project-track" style="<?php echo esc_attr( $project_track_style ); ?>">
					<?php for ( $set_index = 0; $set_index < 4; $set_index++ ) : ?>
						<ul class="landing-hero__project-list"<?php echo 0 !== $set_index ? ' aria-hidden="true"' : ''; ?>>
							<?php foreach ( $project_items as $project_item ) : ?>
								<li class="landing-hero__project-item">
									<div class="landing-hero__project-link" aria-hidden="true">
										<span class="landing-hero__image media">
											<?php if ( function_exists( 'studio_marant_render_responsive_picture' ) ) : ?>
												<?php
												studio_marant_render_responsive_picture(
													$project_item['image'],
													array(
														'class'         => 'landing-hero__image-el',
														'alt'           => $project_item['image']['alt'] ?: $project_item['title'],
														'sizes'         => '(max-width: 767px) 100vw, 33vw',
														'lazy'          => false,
														'fetchpriority' => 'high',
														'size_group'    => 'medium',
													)
												);
												?>
											<?php else : ?>
												<?php
												echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
													$project_item['image']['ID'],
													'sm-600',
													false,
													array(
														'class' => 'landing-hero__image-el',
														'alt'   => $project_item['image']['alt'] ?: $project_item['title'],
													)
												);
												?>
											<?php endif; ?>
										</span>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endfor; ?>
				</div>
			</div>
		<?php endif; ?>
	</section>

	<div class="home-template__nav-band projects-archive__filter-nav layout-padding" aria-label="<?php echo esc_attr__( 'Project archive navigation', 'studio-marant' ); ?>">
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
					'all_active' => true,
					'terms'      => is_wp_error( $project_terms ) ? array() : $project_terms,
				)
			);
		}
		?>
	</div>

	<section class="projects-archive" aria-labelledby="projects-archive-title">
		<h1 id="projects-archive-title" class="screen-reader-text"><?php esc_html_e( 'All Projects', 'studio-marant' ); ?></h1>

		<?php if ( ! empty( $archive_projects ) ) : ?>
			<ul class="projects-archive__list">
				<?php foreach ( $archive_projects as $archive_project ) : ?>
					<?php
					$date_label    = function_exists( 'get_field' ) ? get_field( 'project_date_label', $archive_project->ID ) : '';
					$list_subtitle = function_exists( 'get_field' ) ? get_field( 'project_list_subtitle', $archive_project->ID ) : '';
					?>
					<li class="projects-archive__item">
						<a class="projects-archive__link" href="<?php echo esc_url( get_permalink( $archive_project ) ); ?>">
							<span class="projects-archive__date"><?php echo esc_html( $date_label ); ?></span>
							<span class="projects-archive__content">
								<span class="projects-archive__title"><?php echo esc_html( get_the_title( $archive_project ) ); ?></span>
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

	<a class="projects-archive__mobile-close" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php esc_html_e( 'Close', 'studio-marant' ); ?>
	</a>
</main>

<?php
get_footer();
