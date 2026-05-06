<?php
/**
 * Template Name: Changelog
 * @package ViewCounterTheme
 */
get_header();
?>
<div class="inner-page">
	<div class="container">
		<div class="inner-page-header">
			<div class="section-label"><?php echo esc_html( get_field( 'changelog_label' ) ?: 'Changelog' ); ?></div>
			<h1 class="section-title"><?php echo esc_html( get_field( 'changelog_heading' ) ?: 'What\'s new in View Counter' ); ?></h1>
			<p class="section-sub"><?php echo esc_html( get_field( 'changelog_subheading' ) ?: 'Release history and version notes.' ); ?></p>
		</div>

		<div class="changelog-timeline">
			<?php
			$releases = get_posts( array(
				'post_type'      => 'vc_changelog',
				'posts_per_page' => 50,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
			) );
			$first = true;
			foreach ( $releases as $release ) :
				$version = get_the_title( $release );
				$date    = get_field( 'release_date', $release->ID );
				$changes = get_field( 'changes', $release->ID );
			?>
			<div class="changelog-entry">
				<div class="changelog-version-row">
					<span class="changelog-version"><?php echo esc_html( $version ); ?></span>
					<?php if ( $first ) : ?><span class="changelog-tag">Latest</span><?php $first = false; endif; ?>
				</div>
				<?php if ( $date ) : ?>
					<div class="changelog-date"><?php echo esc_html( $date ); ?></div>
				<?php endif; ?>
				<?php if ( $changes ) : ?>
					<ul class="changelog-list">
						<?php foreach ( $changes as $change ) : ?>
							<li>
								<?php if ( ! empty( $change['type'] ) ) : ?>
									<span class="changelog-type changelog-type-<?php echo esc_attr( $change['type'] ); ?>"><?php echo esc_html( ucfirst( $change['type'] ) ); ?></span>
								<?php endif; ?>
								<?php echo esc_html( $change['description'] ); ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<?php endforeach; ?>
		</div>

		<?php echo do_shortcode( '[vc_email_capture title="Stay in the loop" description="Get notified when we ship new features and updates." button="Subscribe"]' ); ?>
	</div>
</div>
<?php get_footer();
