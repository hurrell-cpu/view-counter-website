<?php
/**
 * Template Name: Landing Page
 *
 * @package ViewCounterTheme
 */

get_header();

$dl  = vc_opt( 'download_url', '#' );
$pro = vc_opt( 'pro_url', '#' );
?>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <?php if ( $badge = get_field( 'hero_badge' ) ) : ?>
        <div class="hero-badge"><div class="hero-badge-dot"></div><?php echo esc_html( $badge ); ?></div>
      <?php endif; ?>

      <h1><?php echo vc_render_heading( get_field( 'hero_heading' ) ); ?></h1>

      <?php if ( $sub = get_field( 'hero_subheading' ) ) : ?>
        <p><?php echo esc_html( $sub ); ?></p>
      <?php endif; ?>

      <div class="hero-actions">
        <?php
        $cta_url  = get_field( 'hero_primary_cta_url' ) ?: $dl;
        $cta_text = get_field( 'hero_primary_cta_text' ) ?: 'Download Free Plugin';
        ?>
        <a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn-primary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          <?php echo esc_html( $cta_text ); ?>
        </a>
        <?php if ( $s_text = get_field( 'hero_secondary_cta_text' ) ) : ?>
          <a href="<?php echo esc_url( get_field( 'hero_secondary_cta_url' ) ?: '#features' ); ?>" class="btn btn-secondary"><?php echo esc_html( $s_text ); ?></a>
        <?php endif; ?>
      </div>

      <?php if ( $note = get_field( 'hero_note' ) ) : ?>
        <p class="hero-note"><?php echo esc_html( $note ); ?></p>
      <?php endif; ?>
    </div>

    <?php get_template_part( 'template-parts/hero', 'preview' ); ?>
  </div>
</section>

<!-- SOCIAL PROOF -->
<?php if ( have_rows( 'social_proof_logos' ) ) : ?>
<section class="social-proof">
  <div class="container">
    <p><?php echo esc_html( get_field( 'social_proof_label' ) ?: 'Trusted by WordPress teams worldwide' ); ?></p>
    <div class="proof-logos">
      <?php while ( have_rows( 'social_proof_logos' ) ) : the_row(); ?>
        <span class="proof-logo"><?php echo esc_html( get_sub_field( 'name' ) ); ?></span>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FEATURES -->
<?php if ( have_rows( 'features' ) ) : ?>
<section class="features" id="features">
  <div class="container">
    <div class="features-header reveal">
      <div class="section-label"><?php echo esc_html( get_field( 'features_label' ) ); ?></div>
      <div class="section-title"><?php echo esc_html( get_field( 'features_title' ) ); ?></div>
      <div class="section-sub"><?php echo esc_html( get_field( 'features_subtitle' ) ); ?></div>
    </div>
    <div class="features-grid">
      <?php while ( have_rows( 'features' ) ) : the_row(); ?>
        <div class="feature-card reveal">
          <div class="feature-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><?php echo get_sub_field( 'icon_svg' ); ?></svg>
          </div>
          <h3><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3>
          <p><?php echo esc_html( get_sub_field( 'description' ) ); ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- HOW IT WORKS -->
<?php if ( have_rows( 'steps' ) ) : ?>
<section class="how-it-works" id="how">
  <div class="container">
    <div class="features-header reveal">
      <div class="section-label"><?php echo esc_html( get_field( 'how_label' ) ); ?></div>
      <div class="section-title"><?php echo esc_html( get_field( 'how_title' ) ); ?></div>
      <div class="section-sub"><?php echo esc_html( get_field( 'how_subtitle' ) ); ?></div>
    </div>
    <div class="steps">
      <?php $step_num = 0; while ( have_rows( 'steps' ) ) : the_row(); $step_num++; ?>
        <div class="step reveal">
          <div class="step-num"><?php echo esc_html( $step_num ); ?></div>
          <h3><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3>
          <p><?php echo esc_html( get_sub_field( 'description' ) ); ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FEATURE HIGHLIGHT -->
<section class="highlight">
  <div class="container">
    <div class="highlight-grid reveal">
      <div class="highlight-text">
        <div class="section-label"><?php echo esc_html( get_field( 'highlight_label' ) ); ?></div>
        <div class="section-title"><?php echo esc_html( get_field( 'highlight_title' ) ); ?></div>
        <p><?php echo esc_html( get_field( 'highlight_description' ) ); ?></p>
        <?php if ( have_rows( 'highlight_checklist' ) ) : ?>
          <ul class="checklist">
            <?php while ( have_rows( 'highlight_checklist' ) ) : the_row(); ?>
              <li>
                <div class="check-icon"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg></div>
                <?php echo esc_html( get_sub_field( 'item' ) ); ?>
                <?php if ( get_sub_field( 'pro_badge' ) ) : ?>
                  <span style="font-size:11px;background:linear-gradient(135deg,#8b2fc6,#7c3aed);color:#fff;padding:2px 8px;border-radius:4px;margin-left:6px;font-weight:600;">PRO</span>
                <?php endif; ?>
              </li>
            <?php endwhile; ?>
          </ul>
        <?php endif; ?>
        <a href="<?php echo esc_url( get_field( 'highlight_cta_url' ) ?: '#pricing' ); ?>" class="btn btn-primary" style="display:inline-flex"><?php echo esc_html( get_field( 'highlight_cta_text' ) ?: 'Explore Pro →' ); ?></a>
      </div>
      <div class="highlight-visual" style="position:relative">
        <div class="highlight-card">
          <div class="hl-card-title"><?php echo esc_html( get_field( 'highlight_card_title' ) ); ?></div>
          <?php if ( have_rows( 'highlight_posts' ) ) : ?>
            <ul class="hl-top-posts">
              <?php $rank = 0; while ( have_rows( 'highlight_posts' ) ) : the_row(); $rank++; ?>
                <li>
                  <div class="hl-post-info">
                    <span class="hl-post-rank"><?php echo esc_html( str_pad( $rank, 2, '0', STR_PAD_LEFT ) ); ?></span>
                    <span class="hl-post-title"><?php echo esc_html( get_sub_field( 'title' ) ); ?></span>
                  </div>
                  <span class="hl-post-views"><?php echo esc_html( get_sub_field( 'views' ) ); ?></span>
                </li>
              <?php endwhile; ?>
            </ul>
          <?php endif; ?>
        </div>
        <div class="hl-floating-card">
          <div class="fl-label"><?php echo esc_html( get_field( 'highlight_stat_label' ) ); ?></div>
          <div class="fl-value"><?php echo esc_html( get_field( 'highlight_stat_value' ) ); ?></div>
          <div class="fl-change"><?php echo esc_html( get_field( 'highlight_stat_change' ) ); ?></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PRICING -->
<?php if ( have_rows( 'pricing_plans' ) ) : ?>
<section class="pricing" id="pricing">
  <div class="container">
    <div class="pricing-header reveal">
      <div class="section-label"><?php echo esc_html( get_field( 'pricing_label' ) ); ?></div>
      <div class="section-title"><?php echo esc_html( get_field( 'pricing_title' ) ); ?></div>
      <div class="section-sub"><?php echo esc_html( get_field( 'pricing_subtitle' ) ); ?></div>
    </div>
    <div class="pricing-grid">
      <?php while ( have_rows( 'pricing_plans' ) ) : the_row();
        $featured = get_sub_field( 'is_featured' );
        $style    = get_sub_field( 'cta_style' ) ?: 'secondary';
      ?>
        <div class="price-card<?php echo $featured ? ' featured' : ''; ?> reveal">
          <?php if ( $badge = get_sub_field( 'badge_text' ) ) : ?>
            <div class="price-popular"><?php echo esc_html( $badge ); ?></div>
          <?php endif; ?>
          <h3><?php echo esc_html( get_sub_field( 'name' ) ); ?></h3>
          <div class="price-desc"><?php echo esc_html( get_sub_field( 'description' ) ); ?></div>
          <?php
          $price = get_sub_field( 'price' );
          // Parse price - if it starts with $ extract number, otherwise show as-is
          if ( preg_match( '/^\$(\d+)$/', $price, $m ) ) : ?>
            <div class="price-amount"><span class="price-currency">$</span><span class="price-value"><?php echo esc_html( $m[1] ); ?></span></div>
          <?php elseif ( '$0' === $price ) : ?>
            <div class="price-amount"><div class="free-label">$0</div></div>
          <?php else : ?>
            <div class="price-amount"><div class="free-label"><?php echo esc_html( $price ); ?></div></div>
          <?php endif; ?>
          <div class="price-period"><?php echo esc_html( get_sub_field( 'period' ) ); ?></div>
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
          <a href="<?php echo esc_url( get_sub_field( 'cta_url' ) ?: $dl ); ?>" class="price-btn price-btn-<?php echo esc_attr( $style ); ?>"><?php echo esc_html( get_sub_field( 'cta_text' ) ); ?></a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- TESTIMONIALS -->
<?php if ( have_rows( 'testimonials' ) ) : ?>
<section class="testimonials">
  <div class="container">
    <div class="testimonials-header reveal">
      <div class="section-label"><?php echo esc_html( get_field( 'testimonials_label' ) ); ?></div>
      <div class="section-title"><?php echo esc_html( get_field( 'testimonials_title' ) ); ?></div>
    </div>
    <div class="testimonial-grid">
      <?php while ( have_rows( 'testimonials' ) ) : the_row(); ?>
        <div class="testimonial-card reveal">
          <div class="tc-stars"><?php echo esc_html( str_repeat( '★', (int) get_sub_field( 'stars' ) ) . str_repeat( '☆', 5 - (int) get_sub_field( 'stars' ) ) ); ?></div>
          <div class="tc-quote">"<?php echo esc_html( get_sub_field( 'quote' ) ); ?>"</div>
          <div class="tc-author">
            <div class="tc-avatar"><?php echo esc_html( get_sub_field( 'initials' ) ); ?></div>
            <div><div class="tc-name"><?php echo esc_html( get_sub_field( 'name' ) ); ?></div><div class="tc-role"><?php echo esc_html( get_sub_field( 'role' ) ); ?></div></div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FINAL CTA -->
<section class="final-cta">
  <div class="container">
    <div class="final-cta-content reveal">
      <h2><?php echo esc_html( get_field( 'cta_title' ) ); ?></h2>
      <p><?php echo esc_html( get_field( 'cta_description' ) ); ?></p>
      <a href="<?php echo esc_url( get_field( 'cta_button_url' ) ?: $dl ); ?>" class="btn btn-primary"><?php echo esc_html( get_field( 'cta_button_text' ) ); ?></a>
    </div>
  </div>
</section>

<?php get_footer();
