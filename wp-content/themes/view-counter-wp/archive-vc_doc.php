<?php
/**
 * Docs archive (index page).
 *
 * @package ViewCounterTheme
 */

get_header();
$nav_groups = vc_get_docs_nav();
?>

<div class="docs-index">
	<div class="container">
		<div class="docs-index-header">
			<h1>Documentation</h1>
			<p>Everything you need to get started with View Counter WP</p>
		</div>

		<?php foreach ( $nav_groups as $group ) : ?>
			<?php if ( $group['label'] ) : ?>
				<h2 style="font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:2px;color:var(--purple-600);margin:40px 0 16px;"><?php echo esc_html( $group['label'] ); ?></h2>
			<?php endif; ?>
			<div class="docs-index-grid">
				<?php foreach ( $group['docs'] as $doc ) :
					$excerpt = get_field( 'doc_excerpt', $doc->ID );
					$icon = get_field( 'doc_icon', $doc->ID );
				?>
					<a href="<?php echo esc_url( get_permalink( $doc ) ); ?>" class="docs-index-card">
						<div class="card-icon">
							<?php if ( $icon ) : ?>
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><?php echo $icon; ?></svg>
							<?php else : ?>
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
							<?php endif; ?>
						</div>
						<h3><?php echo esc_html( get_the_title( $doc ) ); ?></h3>
						<?php if ( $excerpt ) : ?>
							<p><?php echo esc_html( $excerpt ); ?></p>
						<?php endif; ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>

<?php get_footer();
