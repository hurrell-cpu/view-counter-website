<?php
/**
 * Single blog post template.
 * @package ViewCounterTheme
 */
get_header();
?>
<div class="inner-page blog-single">
	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
		<article class="blog-article">
			<div class="blog-article-header">
				<div class="blog-article-meta">
					<span><?php echo esc_html( get_the_date() ); ?></span>
					<?php $cat = get_the_category(); if ( $cat ) : ?>
						<span class="blog-card-cat"><?php echo esc_html( $cat[0]->name ); ?></span>
					<?php endif; ?>
					<span><?php echo esc_html( ceil( str_word_count( get_the_content() ) / 200 ) ); ?> min read</span>
				</div>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="blog-article-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="blog-article-image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>

			<div class="blog-article-content">
				<?php the_content(); ?>
			</div>

			<div class="blog-article-footer">
				<div class="blog-article-author">
					<?php echo get_avatar( get_the_author_meta( 'ID' ), 48 ); ?>
					<div>
						<div class="blog-author-name"><?php the_author(); ?></div>
						<div class="blog-author-bio"><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></div>
					</div>
				</div>
			</div>
		</article>

		<?php echo do_shortcode( '[vc_email_capture]' ); ?>

		<?php endwhile; ?>
	</div>
</div>
<?php get_footer();
