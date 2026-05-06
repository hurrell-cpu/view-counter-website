<?php
/**
 * Template Name: Account / License Portal
 * @package ViewCounterTheme
 */
get_header();
?>
<div class="inner-page">
	<div class="container">
		<div class="inner-page-header">
			<div class="section-label"><?php echo esc_html( get_field( 'account_label' ) ?: 'Account' ); ?></div>
			<h1 class="section-title"><?php echo esc_html( get_field( 'account_heading' ) ?: 'License & Account' ); ?></h1>
			<p class="section-sub"><?php echo esc_html( get_field( 'account_subheading' ) ?: 'Manage your View Counter Pro license, downloads, and billing.' ); ?></p>
		</div>

		<div class="account-grid">
			<!-- License Status -->
			<div class="account-card">
				<div class="account-card-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg></div>
				<h2><?php esc_html_e( 'License Key', 'viewcounter-theme' ); ?></h2>
				<p><?php echo esc_html( get_field( 'account_license_description' ) ?: 'Enter your View Counter Pro license key to activate premium features.' ); ?></p>
				<div class="account-key-row">
					<input type="text" placeholder="XXXX-XXXX-XXXX-XXXX" disabled />
					<button class="btn btn-primary" disabled><?php esc_html_e( 'Activate', 'viewcounter-theme' ); ?></button>
				</div>
				<p class="account-note"><?php echo esc_html( get_field( 'account_license_note' ) ?: 'License activation is handled inside the WordPress plugin. Go to View Counter → License in your wp-admin.' ); ?></p>
			</div>

			<!-- Downloads -->
			<div class="account-card">
				<div class="account-card-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></div>
				<h2><?php esc_html_e( 'Downloads', 'viewcounter-theme' ); ?></h2>
				<?php if ( have_rows( 'account_downloads' ) ) : ?>
					<div class="account-downloads">
						<?php while ( have_rows( 'account_downloads' ) ) : the_row(); ?>
							<a href="<?php echo esc_url( get_sub_field( 'url' ) ); ?>" class="account-download-item">
								<span class="account-download-name"><?php echo esc_html( get_sub_field( 'label' ) ); ?></span>
								<span class="account-download-meta"><?php echo esc_html( get_sub_field( 'version' ) ); ?></span>
							</a>
						<?php endwhile; ?>
					</div>
				<?php else : ?>
					<p><?php esc_html_e( 'No downloads available. Purchase a Pro license to access plugin downloads.', 'viewcounter-theme' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<!-- Billing / Support links -->
		<?php if ( have_rows( 'account_links' ) ) : ?>
		<div class="account-links-grid">
			<?php while ( have_rows( 'account_links' ) ) : the_row(); ?>
				<a href="<?php echo esc_url( get_sub_field( 'url' ) ); ?>" class="account-link-card" target="<?php echo get_sub_field( 'new_tab' ) ? '_blank' : '_self'; ?>" rel="noopener">
					<h3><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3>
					<p><?php echo esc_html( get_sub_field( 'description' ) ); ?></p>
					<span class="account-link-arrow">→</span>
				</a>
			<?php endwhile; ?>
		</div>
		<?php endif; ?>
	</div>
</div>
<?php get_footer();
