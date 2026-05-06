<?php
/**
 * Default template fallback.
 *
 * The main landing page should use the "Landing Page" template.
 * This template handles any other page/post display.
 *
 * @package ViewCounterTheme
 */

get_header();
?>

<main class="container" style="padding: 160px 32px 100px; min-height: 60vh;">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<article>
				<h1><?php the_title(); ?></h1>
				<div><?php the_content(); ?></div>
			</article>
			<?php
		endwhile;
	else :
		?>
		<p><?php esc_html_e( 'No content found.', 'viewcounter-theme' ); ?></p>
		<?php
	endif;
	?>
</main>

<?php get_footer();
