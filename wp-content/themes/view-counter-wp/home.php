<?php
/**
 * Blog index template.
 * @package ViewCounterTheme
 */
get_header();
?>
<div class="inner-page blog-page">
	<div class="container">
		<div class="inner-page-header">
			<div class="section-label"><?php esc_html_e( 'Blog', 'viewcounter-theme' ); ?></div>
			<h1 class="section-title"><?php esc_html_e( 'Insights & Updates', 'viewcounter-theme' ); ?></h1>
			<p class="section-sub"><?php esc_html_e( 'WordPress tips, product updates, and content strategy insights.', 'viewcounter-theme' ); ?></p>
		</div>

		<?php if ( have_posts() ) : ?>
		<div class="blog-grid">
			<?php while ( have_posts() ) : the_post(); ?>
			<a href="<?php the_permalink(); ?>" class="blog-card">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="blog-card-image"><?php the_post_thumbnail( 'medium_large' ); ?></div>
				<?php endif; ?>
				<div class="blog-card-body">
					<div class="blog-card-meta">
						<span><?php echo esc_html( get_the_date() ); ?></span>
						<?php $cat = get_the_category(); if ( $cat ) : ?>
							<span class="blog-card-cat"><?php echo esc_html( $cat[0]->name ); ?></span>
						<?php endif; ?>
					</div>
					<h2><?php the_title(); ?></h2>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '...' ) ); ?></p>
				</div>
			</a>
			<?php endwhile; ?>
		</div>

		<div class="blog-pagination">
			<?php
			the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => '← Previous',
				'next_text' => 'Next →',
			) );
			?>
		</div>
		<?php else : ?>
			<p style="text-align:center;color:var(--slate-500);padding:60px 0;"><?php esc_html_e( 'No posts yet. Check back soon.', 'viewcounter-theme' ); ?></p>
		<?php endif; ?>
	</div>
</div>
<?php get_footer();
