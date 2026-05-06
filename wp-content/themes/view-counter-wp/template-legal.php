<?php
/**
 * Template Name: Legal Page
 * @package ViewCounterTheme
 */
get_header();
?>
<div class="inner-page legal-page">
	<div class="container">
		<div class="inner-page-header" style="text-align:left;max-width:720px;">
			<h1 class="section-title" style="font-size:32px;"><?php the_title(); ?></h1>
			<p class="section-sub">
				<?php
				printf(
					esc_html__( 'Last updated: %s', 'viewcounter-theme' ),
					esc_html( get_the_modified_date() )
				);
				?>
			</p>
		</div>
		<div class="legal-content">
			<?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
		</div>
	</div>
</div>
<?php get_footer();
