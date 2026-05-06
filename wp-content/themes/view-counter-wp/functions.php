<?php
/**
 * ViewCounter Theme functions.
 *
 * @package ViewCounterTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ─── Theme Setup ─── */
function vc_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script', 'search-form' ) );
}
add_action( 'after_setup_theme', 'vc_theme_setup' );

/* ─── Enqueue Assets ─── */
function vc_theme_enqueue() {
	wp_enqueue_style(
		'vc-google-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&family=JetBrains+Mono:wght@400;500&family=Fraunces:opsz,wght@9..144,300;9..144,400;9..144,500;9..144,600;9..144,700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'vc-theme', get_stylesheet_uri(), array( 'vc-google-fonts' ), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'vc_theme_enqueue' );

/* ─── ACF Options Page ─── */
if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page( array(
		'page_title' => 'ViewCounter Settings',
		'menu_title' => 'VC Settings',
		'menu_slug'  => 'viewcounter-settings',
		'capability' => 'manage_options',
		'icon_url'   => 'dashicons-visibility',
		'position'   => 59,
	) );
}

/* ─── ACF JSON Save/Load ─── */
function vc_acf_json_save_point( $path ) {
	return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'vc_acf_json_save_point' );

function vc_acf_json_load_point( $paths ) {
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'vc_acf_json_load_point' );

/* ─── Helper: Get option field with fallback ─── */
function vc_opt( $field, $fallback = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $fallback;
	}
	$val = get_field( $field, 'option' );
	return $val ? $val : $fallback;
}

/* ─── Helper: Render hero heading with {highlight} tags ─── */
function vc_render_heading( $text ) {
	$text = esc_html( $text );
	$text = str_replace( '{highlight}', '<em>', $text );
	$text = str_replace( '{/highlight}', '</em>', $text );
	$text = nl2br( $text );
	return $text;
}

/* ─── Footer Scripts ─── */
function vc_theme_footer_scripts() {
	?>
	<script>
	document.querySelectorAll('.reveal').forEach(function(el){
		new IntersectionObserver(function(entries,obs){
			entries.forEach(function(e,i){
				if(e.isIntersecting){setTimeout(function(){e.target.classList.add('visible')},i*80);obs.unobserve(e.target)}
			});
		},{threshold:0.1,rootMargin:'0px 0px -40px 0px'}).observe(el);
	});
	var nav=document.getElementById('site-nav');
	if(nav)window.addEventListener('scroll',function(){nav.classList.toggle('scrolled',window.scrollY>20)});

	// Docs sidebar toggle (mobile)
	var toggle=document.querySelector('.docs-sidebar-toggle');
	if(toggle)toggle.addEventListener('click',function(){
		document.querySelector('.docs-sidebar').classList.toggle('is-open');
	});

	// Docs smooth scroll to anchors
	document.querySelectorAll('.docs-toc a').forEach(function(a){
		a.addEventListener('click',function(e){
			var target=document.querySelector(this.getAttribute('href'));
			if(target){e.preventDefault();target.scrollIntoView({behavior:'smooth',block:'start'});}
		});
	});
	</script>
	<?php
}
add_action( 'wp_footer', 'vc_theme_footer_scripts' );

/* ─── Docs Custom Post Type ─── */
function vc_register_docs_cpt() {
	register_post_type( 'vc_doc', array(
		'labels' => array(
			'name'          => 'Docs',
			'singular_name' => 'Doc',
			'add_new_item'  => 'Add New Doc',
			'edit_item'     => 'Edit Doc',
			'all_items'     => 'All Docs',
			'menu_name'     => 'Docs',
		),
		'public'       => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'docs', 'with_front' => false ),
		'menu_icon'    => 'dashicons-book-alt',
		'menu_position'=> 25,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'show_in_rest' => true,
	) );

	register_taxonomy( 'doc_category', 'vc_doc', array(
		'labels' => array(
			'name'          => 'Doc Categories',
			'singular_name' => 'Doc Category',
		),
		'public'       => true,
		'hierarchical' => true,
		'rewrite'      => array( 'slug' => 'docs/category', 'with_front' => false ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'vc_register_docs_cpt' );

/* ─── Docs: Get sidebar nav grouped by category ─── */
function vc_get_docs_nav() {
	$categories = get_terms( array(
		'taxonomy'   => 'doc_category',
		'hide_empty' => true,
		'orderby'    => 'term_order',
		'order'      => 'ASC',
	) );

	// Fallback: if no categories, just return all docs
	if ( is_wp_error( $categories ) || empty( $categories ) ) {
		$docs = get_posts( array(
			'post_type'      => 'vc_doc',
			'posts_per_page' => 50,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		) );
		return array( array( 'label' => '', 'docs' => $docs ) );
	}

	$nav = array();
	foreach ( $categories as $cat ) {
		$docs = get_posts( array(
			'post_type'      => 'vc_doc',
			'posts_per_page' => 50,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'tax_query'      => array(
				array( 'taxonomy' => 'doc_category', 'field' => 'term_id', 'terms' => $cat->term_id ),
			),
		) );
		if ( ! empty( $docs ) ) {
			$nav[] = array( 'label' => $cat->name, 'docs' => $docs );
		}
	}
	return $nav;
}

/* ─── Conditional CSS per template ─── */
function vc_docs_enqueue() {
	if ( is_singular( 'vc_doc' ) || is_post_type_archive( 'vc_doc' ) ) {
		wp_enqueue_style( 'vc-docs', get_template_directory_uri() . '/assets/css/docs.css', array( 'vc-theme' ), wp_get_theme()->get( 'Version' ) );
	}
	if ( is_page_template( 'template-pricing.php' ) ) {
		wp_enqueue_style( 'vc-pricing', get_template_directory_uri() . '/assets/css/pricing.css', array( 'vc-theme' ), wp_get_theme()->get( 'Version' ) );
	}
	// Pages stylesheet covers changelog, legal, account, and generic inner pages.
	if ( is_page_template( 'template-changelog.php' ) || is_page_template( 'template-legal.php' )
		|| is_page_template( 'template-account.php' ) || is_singular( 'post' ) || is_home() || is_archive() ) {
		wp_enqueue_style( 'vc-pages', get_template_directory_uri() . '/assets/css/pages.css', array( 'vc-theme' ), wp_get_theme()->get( 'Version' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'vc_docs_enqueue' );

/* =========================================================================
   CHANGELOG CPT
   ========================================================================= */
function vc_register_changelog_cpt() {
	register_post_type( 'vc_changelog', array(
		'labels' => array(
			'name' => 'Changelog', 'singular_name' => 'Release',
			'add_new_item' => 'Add Release', 'edit_item' => 'Edit Release',
			'all_items' => 'All Releases', 'menu_name' => 'Changelog',
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-backup',
		'menu_position'=> 26,
		'supports'     => array( 'title', 'page-attributes' ),
		'rewrite'      => false,
	) );
}
add_action( 'init', 'vc_register_changelog_cpt' );

/* =========================================================================
   EMAIL CAPTURE SHORTCODE — [vc_email_capture]
   ========================================================================= */
function vc_email_capture_shortcode( $atts ) {
	$atts = shortcode_atts( array(
		'title'       => 'Get View Counter updates',
		'description' => 'Join our mailing list for release notes, tips, and WordPress insights.',
		'button'      => 'Subscribe',
		'action'      => '', // Set this to your Mailchimp/ConvertKit/etc. form action URL.
	), $atts );

	ob_start();
	?>
	<div class="vc-email-capture">
		<div class="vc-email-capture-text">
			<h3><?php echo esc_html( $atts['title'] ); ?></h3>
			<p><?php echo esc_html( $atts['description'] ); ?></p>
		</div>
		<form class="vc-email-capture-form" method="post" action="<?php echo esc_url( $atts['action'] ); ?>">
			<input type="email" name="EMAIL" placeholder="you@example.com" required />
			<button type="submit"><?php echo esc_html( $atts['button'] ); ?></button>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'vc_email_capture', 'vc_email_capture_shortcode' );

/* =========================================================================
   SEO — Meta tags, Open Graph, Schema (basic, no plugin needed)
   ========================================================================= */
function vc_seo_head() {
	// Meta description.
	$desc = '';
	if ( is_singular() && function_exists( 'get_field' ) ) {
		$desc = get_field( 'seo_description' );
	}
	if ( ! $desc && is_singular() ) {
		$desc = wp_trim_words( get_the_excerpt(), 30, '...' );
	}
	if ( ! $desc ) {
		$desc = get_bloginfo( 'description' );
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}

	// Open Graph.
	if ( is_singular() ) {
		$title = function_exists( 'get_field' ) && get_field( 'seo_title' ) ? get_field( 'seo_title' ) : get_the_title();
		echo '<meta property="og:type" content="article">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '">' . "\n";
		if ( has_post_thumbnail() ) {
			echo '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( null, 'large' ) ) . '">' . "\n";
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}

	// Schema — Organization.
	if ( is_front_page() ) {
		$schema = array(
			'@context' => 'https://schema.org',
			'@type'    => 'SoftwareApplication',
			'name'     => 'View Counter WP',
			'url'      => home_url( '/' ),
			'applicationCategory' => 'WebApplication',
			'operatingSystem'     => 'WordPress',
			'offers'   => array(
				'@type' => 'AggregateOffer',
				'lowPrice'  => '0',
				'highPrice' => '299',
				'priceCurrency' => 'USD',
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}

	// Schema — Blog posts.
	if ( is_singular( 'post' ) ) {
		$schema = array(
			'@context'      => 'https://schema.org',
			'@type'         => 'BlogPosting',
			'headline'      => get_the_title(),
			'datePublished' => get_the_date( 'c' ),
			'dateModified'  => get_the_modified_date( 'c' ),
			'author'        => array( '@type' => 'Person', 'name' => get_the_author() ),
			'url'           => get_permalink(),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'vc_seo_head', 5 );

/* ─── Sitemap: WP has a built-in sitemap at /wp-sitemap.xml since 5.5 ─── */
/* Just ensure our CPTs are included */
function vc_sitemap_post_types( $post_types ) {
	$post_types['vc_doc'] = get_post_type_object( 'vc_doc' );
	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'vc_sitemap_post_types' );
