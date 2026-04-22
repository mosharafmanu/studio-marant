<?php
/**
 * Template Name: About Page
 *
 * About page template.
 *
 * @package Studio_Marant
 */

get_header();

while ( have_posts() ) :
	the_post();

	$background_rows = function_exists( 'get_field' ) ? get_field( 'about_background_colors' ) : array();
	$background_colors = array();

	if ( is_array( $background_rows ) ) {
		foreach ( $background_rows as $background_row ) {
			$color = isset( $background_row['color'] ) ? sanitize_hex_color( $background_row['color'] ) : '';

			if ( $color ) {
				$background_colors[] = $color;
			}
		}
	}

	if ( empty( $background_colors ) ) {
		$background_colors = array( '#f47f2a' );
	}

	$studio_label        = function_exists( 'get_field' ) ? get_field( 'about_studio_label' ) : '';
	$studio_text         = function_exists( 'get_field' ) ? get_field( 'about_studio_text' ) : '';
	$practice_label      = function_exists( 'get_field' ) ? get_field( 'about_practice_label' ) : '';
	$practice_text       = function_exists( 'get_field' ) ? get_field( 'about_practice_text' ) : '';
	$about_image         = function_exists( 'get_field' ) ? get_field( 'about_image' ) : null;
	$team_label          = function_exists( 'get_field' ) ? get_field( 'about_team_label' ) : '';
	$team_text           = function_exists( 'get_field' ) ? get_field( 'about_team_text' ) : '';
	$team_members        = function_exists( 'get_field' ) ? get_field( 'about_team_members' ) : array();
	$collaborators_label = function_exists( 'get_field' ) ? get_field( 'about_collaborators_label' ) : '';
	$collaborators_text  = function_exists( 'get_field' ) ? get_field( 'about_collaborators_text' ) : '';
	$site_address        = function_exists( 'studio_marant_get_site_address' ) ? studio_marant_get_site_address() : '';
	$site_address_html   = $site_address ? wp_kses( $site_address, array( 'br' => array() ) ) : '';
	$projects_url        = get_post_type_archive_link( 'project' ) ?: home_url( '/projects/' );
	?>

	<main
		id="primary"
		class="site-main about-page"
		data-about-page
		data-about-colors="<?php echo esc_attr( wp_json_encode( $background_colors ) ); ?>"
		style="--about-bg: <?php echo esc_attr( $background_colors[0] ); ?>;"
	>
		<section class="about-page__intro layout-padding" aria-labelledby="about-page-title">
			<h1 id="about-page-title" class="screen-reader-text"><?php the_title(); ?></h1>

			<?php if ( $studio_text ) : ?>
				<div class="about-page__copy-block">
					<?php if ( $studio_label ) : ?>
						<p class="about-page__label"><?php echo esc_html( $studio_label ); ?></p>
					<?php endif; ?>
					<div class="about-page__statement"><?php echo wp_kses_post( wpautop( $studio_text ) ); ?></div>
				</div>
			<?php endif; ?>

			<?php if ( $practice_text ) : ?>
				<div class="about-page__copy-block">
					<?php if ( $practice_label ) : ?>
						<p class="about-page__label"><?php echo esc_html( $practice_label ); ?></p>
					<?php endif; ?>
					<div class="about-page__statement"><?php echo wp_kses_post( wpautop( $practice_text ) ); ?></div>
				</div>
			<?php endif; ?>
		</section>

		<nav class="about-page__nav layout-padding" aria-label="<?php echo esc_attr__( 'About page navigation', 'studio-marant' ); ?>">
			<span class="about-page__nav-mark"><?php esc_html_e( 'Z-Art', 'studio-marant' ); ?></span>

			<?php if ( $site_address_html ) : ?>
				<address class="about-page__address"><?php echo $site_address_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></address>
			<?php endif; ?>

			<?php
			if ( function_exists( 'studio_marant_render_site_logo' ) && function_exists( 'studio_marant_get_site_logo' ) && studio_marant_get_site_logo() ) {
				studio_marant_render_site_logo(
					array(
						'class'      => 'about-page__logo-image',
						'link_class' => 'about-page__logo',
						'variant'    => 'white',
					)
				);
			} else {
				?>
				<a class="about-page__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				<?php
			}
			?>

			<?php if ( has_nav_menu( 'headerUtilityMenu' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'headerUtilityMenu',
						'container'      => false,
						'menu_class'     => 'about-page__utility-menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			<?php else : ?>
				<ul class="about-page__utility-menu">
					<li><a href="#"><?php esc_html_e( 'Instagram', 'studio-marant' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Newsletter', 'studio-marant' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'studio-marant' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/legal/' ) ); ?>"><?php esc_html_e( 'Legal', 'studio-marant' ); ?></a></li>
				</ul>
			<?php endif; ?>

			<a class="about-page__back" href="<?php echo esc_url( $projects_url ); ?>">
				<?php esc_html_e( 'Back to Projects', 'studio-marant' ); ?>
			</a>
		</nav>

		<?php if ( is_array( $about_image ) ) : ?>
			<section class="about-page__image-section layout-padding" aria-label="<?php echo esc_attr__( 'Studio image', 'studio-marant' ); ?>">
				<?php if ( function_exists( 'studio_marant_render_responsive_picture' ) ) : ?>
					<?php
					studio_marant_render_responsive_picture(
						$about_image,
						array(
							'class'      => 'about-page__image',
							'alt'        => $about_image['alt'] ?: get_the_title(),
							'sizes'      => '100vw',
							'size_group' => 'max',
						)
					);
					?>
				<?php else : ?>
					<img class="about-page__image" src="<?php echo esc_url( $about_image['url'] ?? '' ); ?>" alt="<?php echo esc_attr( $about_image['alt'] ?? get_the_title() ); ?>">
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<section class="about-page__team layout-padding" aria-label="<?php echo esc_attr__( 'Team', 'studio-marant' ); ?>">
			<?php if ( $team_text ) : ?>
				<div class="about-page__team-statement">
					<?php if ( $team_label ) : ?>
						<p class="about-page__label"><?php echo esc_html( $team_label ); ?></p>
					<?php endif; ?>
					<div class="about-page__statement"><?php echo wp_kses_post( wpautop( $team_text ) ); ?></div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $team_members ) && is_array( $team_members ) ) : ?>
				<dl class="about-page__team-list">
					<?php foreach ( $team_members as $team_member ) : ?>
						<?php
						$role = isset( $team_member['role'] ) ? $team_member['role'] : '';
						$name = isset( $team_member['name'] ) ? $team_member['name'] : '';

						if ( ! $role && ! $name ) {
							continue;
						}
						?>
						<div class="about-page__team-row">
							<?php if ( $role ) : ?>
								<dt><?php echo esc_html( $role ); ?></dt>
							<?php endif; ?>
							<?php if ( $name ) : ?>
								<dd><?php echo esc_html( $name ); ?></dd>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>

			<?php if ( $collaborators_text ) : ?>
				<div class="about-page__collaborators">
					<?php if ( $collaborators_label ) : ?>
						<p class="about-page__label"><?php echo esc_html( $collaborators_label ); ?></p>
					<?php endif; ?>
					<div class="about-page__collaborators-text"><?php echo wp_kses_post( wpautop( $collaborators_text ) ); ?></div>
				</div>
			<?php endif; ?>
		</section>
	</main>

	<?php
endwhile;

get_footer(); ?>
