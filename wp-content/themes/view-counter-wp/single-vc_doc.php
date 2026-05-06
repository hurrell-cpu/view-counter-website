<?php
/**
 * Single Doc template — sidebar nav + content.
 *
 * @package ViewCounterTheme
 */

get_header();

$nav_groups  = vc_get_docs_nav();
$current_id  = get_the_ID();

// Get prev/next docs for footer nav
$all_docs = get_posts( array(
	'post_type'      => 'vc_doc',
	'posts_per_page' => 100,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
) );
$prev_doc = null;
$next_doc = null;
foreach ( $all_docs as $i => $d ) {
	if ( $d->ID === $current_id ) {
		$prev_doc = $i > 0 ? $all_docs[ $i - 1 ] : null;
		$next_doc = isset( $all_docs[ $i + 1 ] ) ? $all_docs[ $i + 1 ] : null;
		break;
	}
}
?>

<div class="docs-layout">
	<!-- Sidebar -->
	<aside class="docs-sidebar">
		<div class="docs-sidebar-header">
			<h2>Documentation</h2>
			<p>View Counter WP</p>
		</div>
		<div class="docs-sidebar-search">
			<input type="text" placeholder="Search docs..." id="docs-search" />
		</div>
		<nav>
			<?php foreach ( $nav_groups as $group ) : ?>
				<?php if ( $group['label'] ) : ?>
					<div class="docs-nav-group">
						<div class="docs-nav-group-label"><?php echo esc_html( $group['label'] ); ?></div>
				<?php else : ?>
					<div class="docs-nav-group">
				<?php endif; ?>
					<ul>
						<?php foreach ( $group['docs'] as $doc ) : ?>
							<li<?php echo $doc->ID === $current_id ? ' class="is-active"' : ''; ?>>
								<a href="<?php echo esc_url( get_permalink( $doc ) ); ?>"><?php echo esc_html( get_the_title( $doc ) ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</nav>
	</aside>

	<!-- Content -->
	<main class="docs-content">
		<button class="docs-sidebar-toggle">☰ Menu</button>

		<?php while ( have_posts() ) : the_post(); ?>

		<div class="docs-breadcrumb">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'vc_doc' ) ); ?>">Docs</a>
			<?php
			$cats = get_the_terms( $current_id, 'doc_category' );
			if ( $cats && ! is_wp_error( $cats ) ) :
				$cat = $cats[0];
			?>
				<span> / </span>
				<a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
			<?php endif; ?>
			<span> / </span>
			<span><?php the_title(); ?></span>
		</div>

		<h1><?php the_title(); ?></h1>

		<?php if ( $excerpt = get_field( 'doc_excerpt' ) ) : ?>
			<div class="docs-excerpt"><?php echo esc_html( $excerpt ); ?></div>
		<?php endif; ?>

		<?php
		// Build on-page TOC from sections
		if ( have_rows( 'doc_sections' ) ) :
			$sections = array();
			while ( have_rows( 'doc_sections' ) ) : the_row();
				$sections[] = array(
					'title'   => get_sub_field( 'section_title' ),
					'content' => get_sub_field( 'section_content' ),
					'callout_type' => get_sub_field( 'callout_type' ),
					'callout_text' => get_sub_field( 'callout_text' ),
				);
			endwhile;

			if ( count( $sections ) > 1 ) :
		?>
			<div class="docs-toc">
				<div class="docs-toc-title">On this page</div>
				<ul>
					<?php foreach ( $sections as $i => $sec ) : ?>
						<li><a href="#section-<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $sec['title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>

			<div class="docs-article">
				<?php foreach ( $sections as $i => $sec ) : ?>
					<h2 id="section-<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $sec['title'] ); ?></h2>
					<?php echo $sec['content']; // WYSIWYG - already sanitized by WP ?>

					<?php if ( $sec['callout_type'] && $sec['callout_text'] ) : ?>
						<div class="docs-callout is-<?php echo esc_attr( $sec['callout_type'] ); ?>">
							<div class="docs-callout-title">
								<?php
								$labels = array( 'info' => 'Note', 'tip' => 'Tip', 'warning' => 'Warning' );
								echo esc_html( $labels[ $sec['callout_type'] ] ?? 'Note' );
								?>
							</div>
							<?php echo wp_kses_post( $sec['callout_text'] ); ?>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>

		<?php else : ?>
			<!-- Fallback: use standard WP content editor -->
			<div class="docs-article">
				<?php the_content(); ?>
			</div>
		<?php endif; ?>

		<?php endwhile; ?>

		<!-- Prev / Next -->
		<?php if ( $prev_doc || $next_doc ) : ?>
			<div class="docs-nav-footer">
				<?php if ( $prev_doc ) : ?>
					<a href="<?php echo esc_url( get_permalink( $prev_doc ) ); ?>" class="docs-nav-link">
						<div class="docs-nav-link-label">← Previous</div>
						<div class="docs-nav-link-title"><?php echo esc_html( get_the_title( $prev_doc ) ); ?></div>
					</a>
				<?php else : ?>
					<div></div>
				<?php endif; ?>
				<?php if ( $next_doc ) : ?>
					<a href="<?php echo esc_url( get_permalink( $next_doc ) ); ?>" class="docs-nav-link is-next">
						<div class="docs-nav-link-label">Next →</div>
						<div class="docs-nav-link-title"><?php echo esc_html( get_the_title( $next_doc ) ); ?></div>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</main>
</div>

<?php get_footer();
