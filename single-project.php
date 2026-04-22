<?php
/**
 * Single project template.
 *
 * @package Studio_Marant
 */

get_header();

while ( have_posts() ) :
	the_post();

	$gallery           = function_exists( 'get_field' ) ? get_field( 'project_gallery' ) : array();
	$short_client     = function_exists( 'get_field' ) ? get_field( 'project_short_client_name' ) : '';
	$overview_year    = function_exists( 'get_field' ) ? get_field( 'project_year' ) : '';
	$detail_date      = function_exists( 'get_field' ) ? get_field( 'project_detail_date' ) : '';
	$location         = function_exists( 'get_field' ) ? get_field( 'project_location' ) : '';
	$featuring        = function_exists( 'get_field' ) ? get_field( 'project_featuring' ) : array();
	$projects_url     = get_post_type_archive_link( 'project' ) ?: home_url( '/projects/' );
	$gallery_items    = array();
	$project_overview = implode( ' ', array_filter( array( $short_client, $overview_year ) ) );

	if ( is_array( $gallery ) ) {
		foreach ( $gallery as $gallery_image ) {
			$image_id = 0;

			if ( is_array( $gallery_image ) && ! empty( $gallery_image['ID'] ) ) {
				$image_id = absint( $gallery_image['ID'] );
			} elseif ( is_numeric( $gallery_image ) ) {
				$image_id = absint( $gallery_image );
			}

			if ( ! $image_id ) {
				continue;
			}

			$gallery_items[] = array(
				'id'             => $image_id,
				'title'          => get_the_title( $image_id ),
				'preview_image'  => wp_get_attachment_image_url( $image_id, 'sm-1200' ),
				'preview_srcset' => wp_get_attachment_image_srcset( $image_id, 'sm-1200' ),
				'preview_sizes'  => '(max-width: 767px) 100vw, 50vw',
				'image'          => array(
					'ID'  => $image_id,
					'url' => wp_get_attachment_url( $image_id ),
					'alt' => get_post_meta( $image_id, '_wp_attachment_image_alt', true ),
				),
			);
		}
	}

	if ( empty( $gallery_items ) && has_post_thumbnail() ) {
		$thumbnail_id     = get_post_thumbnail_id();
		$gallery_items[] = array(
			'id'             => $thumbnail_id,
			'title'          => get_the_title( $thumbnail_id ),
			'preview_image'  => wp_get_attachment_image_url( $thumbnail_id, 'sm-1200' ),
			'preview_srcset' => wp_get_attachment_image_srcset( $thumbnail_id, 'sm-1200' ),
			'preview_sizes'  => '(max-width: 767px) 100vw, 50vw',
			'image'          => array(
				'ID'  => $thumbnail_id,
				'url' => wp_get_attachment_url( $thumbnail_id ),
				'alt' => get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true ),
			),
		);
	}

	$gallery_item_count    = max( count( $gallery_items ), 1 );
	$gallery_visible_count = min( $gallery_item_count, 3 );
	$gallery_item_width    = min( 100, ( 100 / $gallery_visible_count ) * 1.38 );
	$gallery_set_width     = $gallery_item_width * $gallery_item_count;
	$gallery_start_offset  = $gallery_item_count > 1 ? 50 - ( $gallery_item_width * 1.5 ) : 0;
	$gallery_end_offset    = $gallery_start_offset - $gallery_set_width;
	$gallery_track_style   = sprintf(
		'--landing-desktop-item-width: %1$svw; --landing-desktop-set-width: %2$svw; --landing-desktop-start: %3$svw; --landing-desktop-end: %4$svw; --landing-mobile-set-height: %5$dvh; --landing-mobile-end: -%5$dvh;',
		number_format( $gallery_item_width, 6, '.', '' ),
		number_format( $gallery_set_width, 6, '.', '' ),
		number_format( $gallery_start_offset, 6, '.', '' ),
		number_format( $gallery_end_offset, 6, '.', '' ),
		100 * $gallery_item_count
	);
	?>

	<main id="primary" class="site-main single-project-page studio-entry is-home-revealed is-mobile-gallery-step" data-single-project>
		<header class="single-project-mobile-header" aria-label="<?php echo esc_attr__( 'Project overview', 'studio-marant' ); ?>">
			<?php if ( $short_client ) : ?>
				<span><?php echo esc_html( $short_client ); ?></span>
			<?php endif; ?>
			<?php if ( $overview_year ) : ?>
				<span><?php echo esc_html( $overview_year ); ?></span>
			<?php endif; ?>
		</header>

		<section class="landing-hero single-project-gallery" data-centered-carousel="always" data-mobile-native-scroll="true" aria-label="<?php echo esc_attr__( 'Project gallery', 'studio-marant' ); ?>">
			<?php if ( ! empty( $gallery_items ) ) : ?>
				<div class="landing-hero__marquee">
					<div class="landing-hero__project-track" style="<?php echo esc_attr( $gallery_track_style ); ?>">
						<?php for ( $set_index = 0; $set_index < 4; $set_index++ ) : ?>
							<ul class="landing-hero__project-list"<?php echo 0 !== $set_index ? ' aria-hidden="true"' : ''; ?>>
								<?php foreach ( $gallery_items as $gallery_item ) : ?>
									<li class="landing-hero__project-item">
										<button
											class="landing-hero__project-link single-project-gallery__trigger"
											type="button"
											data-single-project-preview-trigger
											data-preview-image="<?php echo esc_url( $gallery_item['preview_image'] ); ?>"
											data-preview-srcset="<?php echo esc_attr( $gallery_item['preview_srcset'] ); ?>"
											data-preview-sizes="<?php echo esc_attr( $gallery_item['preview_sizes'] ); ?>"
											data-preview-alt="<?php echo esc_attr( $gallery_item['image']['alt'] ?: $gallery_item['title'] ); ?>"
											aria-label="<?php echo esc_attr__( 'Preview project image', 'studio-marant' ); ?>"
											<?php echo 0 !== $set_index ? ' tabindex="-1"' : ''; ?>
										>
											<span class="landing-hero__image media">
												<?php if ( function_exists( 'studio_marant_render_responsive_picture' ) ) : ?>
													<?php
													studio_marant_render_responsive_picture(
														$gallery_item['image'],
														array(
															'class'         => 'landing-hero__image-el',
															'alt'           => $gallery_item['image']['alt'] ?: $gallery_item['title'],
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
														$gallery_item['image']['ID'],
														'sm-600',
														false,
														array(
															'class' => 'landing-hero__image-el',
															'alt'   => $gallery_item['image']['alt'] ?: $gallery_item['title'],
														)
													);
													?>
												<?php endif; ?>
											</span>
										</button>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endfor; ?>
					</div>
				</div>
			<?php endif; ?>
		</section>

		<div class="single-project-preview" data-single-project-preview aria-hidden="true">
			<div class="single-project-preview__meta">
				<?php if ( $project_overview ) : ?>
					<span><?php echo esc_html( $project_overview ); ?></span>
				<?php endif; ?>
			</div>
			<div class="single-project-preview__image-wrap">
				<img class="single-project-preview__image" src="" alt="" decoding="async">
			</div>
			<a class="single-project-preview__back" href="<?php echo esc_url( $projects_url ); ?>">
				<?php esc_html_e( 'Back to Projects', 'studio-marant' ); ?>
			</a>
		</div>

		<section class="single-project-content" aria-labelledby="single-project-title">
			<div class="single-project-content__aside">
				<?php if ( $short_client ) : ?>
					<span><?php echo esc_html( $short_client ); ?></span>
				<?php endif; ?>
				<?php if ( $overview_year ) : ?>
					<span><?php echo esc_html( $overview_year ); ?></span>
				<?php endif; ?>
			</div>

			<article class="single-project-content__main">
				<h1 id="single-project-title" class="screen-reader-text"><?php the_title(); ?></h1>

				<?php if ( $detail_date || $location ) : ?>
					<header class="single-project-content__meta">
						<?php if ( $detail_date ) : ?>
							<p><?php echo esc_html( $detail_date ); ?></p>
						<?php endif; ?>
						<?php if ( $location ) : ?>
							<p><?php echo esc_html( $location ); ?></p>
						<?php endif; ?>
					</header>
				<?php endif; ?>

				<div class="single-project-content__body">
					<?php the_content(); ?>
				</div>

				<?php if ( ! empty( $featuring ) && is_array( $featuring ) ) : ?>
					<section class="single-project-featuring" aria-label="<?php echo esc_attr__( 'Featuring', 'studio-marant' ); ?>">
						<h2><?php esc_html_e( 'Featuring:', 'studio-marant' ); ?></h2>
						<ul>
							<?php foreach ( $featuring as $featured_person ) : ?>
								<?php
								$label = isset( $featured_person['project_featuring_label'] ) ? $featured_person['project_featuring_label'] : '';
								$url   = isset( $featured_person['project_featuring_url'] ) ? $featured_person['project_featuring_url'] : '';

								if ( ! $label ) {
									continue;
								}
								?>
								<li>
									<?php if ( $url ) : ?>
										<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $label ); ?></a>
									<?php else : ?>
										<span><?php echo esc_html( $label ); ?></span>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>
			</article>

			<a class="single-project-content__back" href="<?php echo esc_url( $projects_url ); ?>">
				<?php esc_html_e( 'Back to Projects', 'studio-marant' ); ?>
			</a>
		</section>

		<nav class="single-project-mobile-actions" aria-label="<?php echo esc_attr__( 'Project actions', 'studio-marant' ); ?>">
			<a class="single-project-mobile-actions__back" href="<?php echo esc_url( $projects_url ); ?>">
				<?php esc_html_e( 'Back to Projects', 'studio-marant' ); ?>
			</a>
			<button class="single-project-mobile-actions__read" type="button" data-single-project-read-more>
				<?php esc_html_e( 'Read More', 'studio-marant' ); ?>
			</button>
			<button class="single-project-mobile-actions__close" type="button" data-single-project-close>
				<?php esc_html_e( 'Close', 'studio-marant' ); ?>
			</button>
			<button class="single-project-mobile-actions__menu" type="button" data-single-project-mobile-menu-toggle aria-expanded="false">
				<span data-single-project-mobile-menu-label><?php esc_html_e( 'Menu', 'studio-marant' ); ?></span>
			</button>
		</nav>

		<div class="single-project-mobile-menu" data-single-project-mobile-menu aria-hidden="true">
			<nav class="single-project-mobile-menu__nav" aria-label="<?php echo esc_attr__( 'Primary navigation', 'studio-marant' ); ?>">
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
						<li><a href="<?php echo esc_url( $projects_url ); ?>"><?php esc_html_e( 'Projects', 'studio-marant' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'studio-marant' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'studio-marant' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</nav>
		</div>
	</main>

	<?php
endwhile;

get_footer();
