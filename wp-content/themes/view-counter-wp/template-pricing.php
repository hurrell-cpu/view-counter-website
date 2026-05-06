<?php
/**
 * Template Name: Pricing Page
 *
 * @package ViewCounterTheme
 */

get_header();
$dl = vc_opt( 'download_url', '#' );
?>

<!-- HERO -->
<section class="pricing-hero">
	<div class="container">
		<div class="section-label"><?php echo esc_html( get_field( 'pricing_label' ) ?: 'Pricing' ); ?></div>
		<h1 class="section-title"><?php echo esc_html( get_field( 'pricing_heading' ) ?: 'Simple, transparent pricing' ); ?></h1>
		<p class="section-sub"><?php echo esc_html( get_field( 'pricing_subheading' ) ?: 'Start free. Upgrade when you need more.' ); ?></p>

		<?php if ( get_field( 'pricing_show_toggle' ) ) : ?>
		<div class="pricing-toggle-wrap">
			<span class="pricing-toggle-label is-active" data-period="annual">Annual <span class="pricing-toggle-save"><?php echo esc_html( get_field( 'pricing_annual_save_label' ) ?: 'Save 20%' ); ?></span></span>
			<button class="pricing-toggle" id="pricing-toggle" aria-label="Toggle billing period">
				<span class="pricing-toggle-knob"></span>
			</button>
			<span class="pricing-toggle-label" data-period="monthly">Monthly</span>
		</div>
		<?php endif; ?>
	</div>
</section>

<!-- PLAN CARDS -->
<?php if ( have_rows( 'pricing_plans' ) ) : ?>
<section class="pricing-cards">
	<div class="container">
		<div class="pricing-grid">
			<?php while ( have_rows( 'pricing_plans' ) ) : the_row();
				$featured      = get_sub_field( 'is_featured' );
				$style         = get_sub_field( 'cta_style' ) ?: 'secondary';
				$annual_price  = get_sub_field( 'annual_price' );
				$monthly_price = get_sub_field( 'monthly_price' );
				$is_free       = get_sub_field( 'is_free' );
			?>
			<div class="price-card<?php echo $featured ? ' featured' : ''; ?>">
				<?php if ( $badge = get_sub_field( 'badge_text' ) ) : ?>
					<div class="price-popular"><?php echo esc_html( $badge ); ?></div>
				<?php endif; ?>

				<h3><?php echo esc_html( get_sub_field( 'name' ) ); ?></h3>
				<div class="price-desc"><?php echo esc_html( get_sub_field( 'description' ) ); ?></div>

				<?php if ( $is_free ) : ?>
					<div class="price-amount"><div class="free-label">$0</div></div>
					<div class="price-period"><?php echo esc_html( get_sub_field( 'period' ) ?: 'Free forever' ); ?></div>
				<?php else : ?>
					<div class="price-amount" data-annual="<?php echo esc_attr( $annual_price ); ?>" data-monthly="<?php echo esc_attr( $monthly_price ); ?>">
						<span class="price-currency">$</span>
						<span class="price-value"><?php echo esc_html( $annual_price ); ?></span>
					</div>
					<div class="price-period" data-annual="<?php echo esc_attr( get_sub_field( 'annual_period' ) ?: 'per year' ); ?>" data-monthly="<?php echo esc_attr( get_sub_field( 'monthly_period' ) ?: 'per month' ); ?>">
						<?php echo esc_html( get_sub_field( 'annual_period' ) ?: 'per year' ); ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'features' ) ) : ?>
					<ul class="price-features">
						<?php while ( have_rows( 'features' ) ) : the_row();
							$included = get_sub_field( 'included' );
						?>
						<li<?php echo ! $included ? ' class="muted"' : ''; ?>>
							<?php if ( $included ) : ?>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
							<?php else : ?>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
							<?php endif; ?>
							<?php echo esc_html( get_sub_field( 'text' ) ); ?>
						</li>
						<?php endwhile; ?>
					</ul>
				<?php endif; ?>

				<a href="<?php echo esc_url( get_sub_field( 'cta_url' ) ?: $dl ); ?>" class="price-btn price-btn-<?php echo esc_attr( $style ); ?>">
					<?php echo esc_html( get_sub_field( 'cta_text' ) ); ?>
				</a>
			</div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- COMPARISON TABLE -->
<?php if ( have_rows( 'comparison_rows' ) ) : ?>
<section class="pricing-comparison">
	<div class="container">
		<h2 class="section-title" style="text-align:center;margin-bottom:40px;"><?php echo esc_html( get_field( 'comparison_title' ) ?: 'Compare plans' ); ?></h2>
		<div class="comparison-table-wrap">
			<table class="comparison-table">
				<thead>
					<tr>
						<th class="feature-col"><?php esc_html_e( 'Feature', 'viewcounter-theme' ); ?></th>
						<?php if ( have_rows( 'comparison_columns' ) ) :
							while ( have_rows( 'comparison_columns' ) ) : the_row(); ?>
								<th><?php echo esc_html( get_sub_field( 'label' ) ); ?></th>
							<?php endwhile;
						endif; ?>
					</tr>
				</thead>
				<tbody>
					<?php while ( have_rows( 'comparison_rows' ) ) : the_row();
						$is_section = get_sub_field( 'is_section_header' );
					?>
						<?php if ( $is_section ) : ?>
							<tr class="comparison-section-row">
								<td colspan="<?php echo 1 + intval( get_field( 'comparison_column_count' ) ?: 4 ); ?>"><?php echo esc_html( get_sub_field( 'feature' ) ); ?></td>
							</tr>
						<?php else : ?>
							<tr>
								<td class="feature-col">
									<?php echo esc_html( get_sub_field( 'feature' ) ); ?>
									<?php if ( get_sub_field( 'is_pro' ) ) : ?>
										<span class="comparison-pro-badge">Pro</span>
									<?php endif; ?>
								</td>
								<?php if ( have_rows( 'values' ) ) :
									while ( have_rows( 'values' ) ) : the_row();
										$val = get_sub_field( 'value' );
									?>
										<td>
											<?php if ( '✓' === $val || 'yes' === strtolower( $val ) ) : ?>
												<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
											<?php elseif ( '✗' === $val || 'no' === strtolower( $val ) || '—' === $val ) : ?>
												<span class="comparison-dash">—</span>
											<?php else : ?>
												<?php echo esc_html( $val ); ?>
											<?php endif; ?>
										</td>
									<?php endwhile;
								endif; ?>
							</tr>
						<?php endif; ?>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- FINAL CTA -->
<section class="final-cta">
	<div class="container">
		<div class="final-cta-content">
			<h2><?php echo esc_html( get_field( 'pricing_cta_title' ) ?: 'Start tracking views today' ); ?></h2>
			<p><?php echo esc_html( get_field( 'pricing_cta_description' ) ?: 'Free forever. No credit card required. Upgrade anytime.' ); ?></p>
			<a href="<?php echo esc_url( get_field( 'pricing_cta_url' ) ?: $dl ); ?>" class="btn btn-primary">
				<?php echo esc_html( get_field( 'pricing_cta_text' ) ?: 'Download Free Plugin' ); ?>
			</a>
		</div>
	</div>
</section>

<?php if ( get_field( 'pricing_show_toggle' ) ) : ?>
<script>
(function(){
	var toggle = document.getElementById('pricing-toggle');
	if (!toggle) return;
	var isMonthly = false;
	var labels = document.querySelectorAll('.pricing-toggle-label');
	var amounts = document.querySelectorAll('.price-amount[data-annual]');
	var periods = document.querySelectorAll('.price-period[data-annual]');

	toggle.addEventListener('click', function(){
		isMonthly = !isMonthly;
		toggle.classList.toggle('is-monthly', isMonthly);
		labels.forEach(function(l){
			l.classList.toggle('is-active', (l.dataset.period === 'monthly') === isMonthly);
		});
		amounts.forEach(function(el){
			var val = isMonthly ? el.dataset.monthly : el.dataset.annual;
			el.querySelector('.price-value').textContent = val;
		});
		periods.forEach(function(el){
			el.textContent = isMonthly ? el.dataset.monthly : el.dataset.annual;
		});
	});
})();
</script>
<?php endif; ?>

<?php get_footer();
