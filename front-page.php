<?php
/**
 * Front page landing template.
 *
 * @package Studio_Marant
 */

get_header();

while ( have_posts() ) :
	the_post();

	$featured_projects = function_exists( 'studio_marant_get_landing_featured_projects' ) ? studio_marant_get_landing_featured_projects() : array();
	$overlay_video     = function_exists( 'get_field' ) ? get_field( 'landing_overlay_video' ) : null;
	$project_items     = array();
	$project_terms     = get_terms(
		array(
			'taxonomy'   => 'project_category',
			'hide_empty' => true,
		)
	);

	foreach ( $featured_projects as $featured_project ) {
		$thumbnail_id = get_post_thumbnail_id( $featured_project );

		if ( ! $thumbnail_id ) {
			continue;
		}

		$project_items[] = array(
			'id'             => $featured_project->ID,
			'title'          => get_the_title( $featured_project ),
			'url'            => get_permalink( $featured_project ),
			'short_client'   => function_exists( 'get_field' ) ? get_field( 'project_short_client_name', $featured_project->ID ) : '',
			'overview_year'  => function_exists( 'get_field' ) ? get_field( 'project_year', $featured_project->ID ) : '',
			'preview_title'  => '',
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

	foreach ( $project_items as $project_index => $project_item ) {
		$preview_parts = array_filter(
			array(
				$project_item['short_client'],
				$project_item['overview_year'],
			)
		);

		$project_items[ $project_index ]['preview_title'] = implode( ', ', $preview_parts );
	}

	$landing_item_count    = max( count( $project_items ), 1 );
	$landing_visible_count = min( $landing_item_count, 3 );
	$landing_item_width    = min( 100, ( 100 / $landing_visible_count ) * 1.38 );
	$landing_set_width     = $landing_item_width * $landing_item_count;
	$landing_start_offset  = $landing_item_count > 1 ? 50 - ( $landing_item_width * 1.5 ) : 0;
	$landing_end_offset    = $landing_start_offset - $landing_set_width;
	$landing_track_style   = sprintf(
		'--landing-desktop-item-width: %1$svw; --landing-desktop-set-width: %2$svw; --landing-desktop-start: %3$svw; --landing-desktop-end: %4$svw; --landing-mobile-set-height: %5$dvh; --landing-mobile-end: -%5$dvh; --landing-project-count: %6$d;',
		number_format( $landing_item_width, 6, '.', '' ),
		number_format( $landing_set_width, 6, '.', '' ),
		number_format( $landing_start_offset, 6, '.', '' ),
		number_format( $landing_end_offset, 6, '.', '' ),
		100 * $landing_item_count,
		$landing_item_count
	);
	?>

	<main id="primary" class="site-main landing-page studio-entry" data-studio-entry>
		<section class="landing-hero" data-centered-carousel="revealed" aria-label="<?php echo esc_attr__( 'Studio Marant landing visual', 'studio-marant' ); ?>">
			<?php if ( ! empty( $project_items ) ) : ?>
				<div class="landing-hero__marquee" aria-label="<?php echo esc_attr__( 'Featured projects', 'studio-marant' ); ?>">
					<div class="landing-hero__project-track" style="<?php echo esc_attr( $landing_track_style ); ?>">
						<?php for ( $set_index = 0; $set_index < 4; $set_index++ ) : ?>
							<ul class="landing-hero__project-list"<?php echo 0 !== $set_index ? ' aria-hidden="true"' : ''; ?>>
								<?php foreach ( $project_items as $project_item ) : ?>
									<li class="landing-hero__project-item">
										<a
											class="landing-hero__project-link"
											href="<?php echo esc_url( $project_item['url'] ); ?>"
											data-entry-reveal
											data-project-preview
											data-preview-image="<?php echo esc_url( $project_item['preview_image'] ); ?>"
											data-preview-srcset="<?php echo esc_attr( $project_item['preview_srcset'] ); ?>"
											data-preview-sizes="<?php echo esc_attr( $project_item['preview_sizes'] ); ?>"
											data-preview-title="<?php echo esc_attr( $project_item['preview_title'] ); ?>"
											aria-label="<?php echo esc_attr( $project_item['title'] ); ?>"
											<?php echo 0 !== $set_index ? ' tabindex="-1"' : ''; ?>
										>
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
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endfor; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $overlay_video && function_exists( 'studio_marant_render_video' ) ) : ?>
				<?php
				studio_marant_render_video(
					$overlay_video,
					array(
						'behavior'        => 'autoplay',
						'autoplay'        => true,
						'muted'           => true,
						'loop'            => true,
						'controls'        => false,
						'class'           => 'landing-hero__video',
						'container_class' => 'landing-hero__video-wrap',
					)
				);
				?>
			<?php endif; ?>
		</section>

		<div class="project-hover-preview" data-project-hover-preview aria-hidden="true">
			<div class="project-hover-preview__inner">
				<img class="project-hover-preview__image" src="" alt="" decoding="async">
				<p class="project-hover-preview__title"></p>
			</div>
		</div>

		<div class="home-mobile-project-preview" data-home-mobile-project-preview aria-hidden="true">
			<a class="home-mobile-project-preview__image-wrap" data-home-mobile-project-image-link href="#">
				<img class="home-mobile-project-preview__image" src="" alt="" decoding="async">
			</a>
			<div class="home-mobile-project-preview__content">
				<p class="home-mobile-project-preview__title"></p>
				<a class="home-mobile-project-preview__link" href="#">
					<?php esc_html_e( 'See More', 'studio-marant' ); ?>
				</a>
			</div>
		</div>

		<section id="studio-home-content" class="studio-entry__home" aria-label="<?php echo esc_attr__( 'Studio Marant homepage content', 'studio-marant' ); ?>">
			<div class="home-template__nav-band layout-padding" aria-label="<?php echo esc_attr__( 'Homepage navigation', 'studio-marant' ); ?>">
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

				<nav class="home-template__category-nav" aria-label="<?php echo esc_attr__( 'Project categories', 'studio-marant' ); ?>">
					<ul class="main-menu">
						<li><a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ?: home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'All', 'studio-marant' ); ?></a></li>
						<?php if ( ! is_wp_error( $project_terms ) && ! empty( $project_terms ) ) : ?>
							<?php foreach ( $project_terms as $project_term ) : ?>
								<?php $project_term_icon = function_exists( 'get_field' ) ? get_field( 'project_category_icon', 'project_category_' . $project_term->term_id ) : null; ?>
								<li>
									<a class="home-template__category-link<?php echo $project_term_icon ? ' has-icon' : ''; ?>" href="<?php echo esc_url( get_term_link( $project_term ) ); ?>">
										<span class="home-template__category-label"><?php echo esc_html( $project_term->name ); ?></span>
										<?php if ( $project_term_icon && function_exists( 'studio_marant_render_icon' ) ) : ?>
											<span class="home-template__category-icon" aria-hidden="true">
												<?php studio_marant_render_icon( $project_term_icon, array( 'class' => 'home-template__category-icon-media', 'alt' => '' ) ); ?>
											</span>
										<?php endif; ?>
									</a>
								</li>
							<?php endforeach; ?>
						<?php endif; ?>
					</ul>
				</nav>

				<button class="home-template__mobile-menu-toggle" type="button" data-home-mobile-menu-toggle aria-expanded="false">
					<span data-home-mobile-menu-label><?php esc_html_e( 'Menu', 'studio-marant' ); ?></span>
				</button>
			</div>

		</section>
	</main>

	<?php
endwhile;

get_footer();
