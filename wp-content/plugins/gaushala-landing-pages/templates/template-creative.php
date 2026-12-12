<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$img_url = defined( 'GAUSHALA_LP_URL' ) ? GAUSHALA_LP_URL . 'assets/images/' : 'assets/images/';
$data    = gaushala_lp_get_data( $img_url );
$meta    = $data['meta'];
$imgs    = $data['images'];
$bank    = $data['bank'];
$seo     = $data['seo_section'];

$raised_pct    = min( 100, round( ( $data['fundraiser']['raised'] / $data['fundraiser']['goal'] ) * 100, 1 ) );
$circumference = 2 * M_PI * 42;
$dash_offset   = $circumference * ( 1 - ( $raised_pct / 100 ) );

$contrib_rows = array(
	array_slice( $data['contributors'], 0, 7 ),
	array_slice( $data['contributors'], 7, 7 ),
);
?>
<!DOCTYPE html>
<html <?php echo function_exists( 'language_attributes' ) ? '' : 'lang="en"'; ?><?php if ( function_exists( 'language_attributes' ) ) { language_attributes(); } ?>>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo esc_html( $meta['title'] ); ?></title>
	<meta name="description" content="<?php echo esc_attr( $meta['description'] ); ?>">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Noto+Sans+Devanagari:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<?php if ( function_exists( 'wp_head' ) ) { wp_head(); } ?>
	<?php if ( ! function_exists( 'wp_enqueue_style' ) || defined( 'GAUSHALA_LP_PREVIEW' ) ) : ?>
		<link rel="stylesheet" href="<?php echo esc_url( ( defined( 'GAUSHALA_LP_URL' ) ? GAUSHALA_LP_URL : '' ) . 'assets/css/creative.css' ); ?>">
	<?php endif; ?>
</head>
<body class="gaushala-creative-body">
<div class="cr-wrap">

	<!-- Top Ribbon -->
	<div class="cr-ribbon">
		<?php echo esc_html( $meta['notice'] ); ?>
	</div>

	<!-- Sticky Frosted Header -->
	<header class="cr-header">
		<div class="cr-container cr-nav-inner">
			<a href="<?php echo esc_url( $meta['home_url'] ); ?>" class="cr-brand">
				<img src="<?php echo esc_url( $imgs['logo'] ); ?>" alt="Gupt Vrindavan Dham Logo">
				<span class="cr-brand-text">
					<span class="cr-brand-title">Gupt Vrindavan Dham</span>
					<span class="cr-brand-sub">Sri Sri Krishna Balaram Gaushala</span>
				</span>
			</a>

			<nav class="cr-nav-links" aria-label="Primary Navigation">
				<a href="#mission">Mission</a>
				<a href="#transparency">Transparency</a>
				<a href="#seva">Seva Offerings</a>
				<a href="#testimonials">Testimonials</a>
				<a href="#faq">FAQ</a>
			</nav>

			<div class="cr-nav-actions">
				<a href="<?php echo esc_url( $meta['whatsapp_url'] ); ?>" target="_blank" rel="noopener" class="cr-icon-btn" aria-label="WhatsApp Support">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
				</a>
				<a href="<?php echo esc_url( $meta['login_url'] ); ?>" target="_blank" rel="noopener" class="cr-icon-btn" aria-label="Donor Login">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
				</a>
				<a href="#form" class="cr-cta-pill">Donate Now &rarr;</a>
				<button type="button" id="cr-menu-toggle" class="cr-menu-toggle" aria-label="Toggle Menu">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
				</button>
			</div>
		</div>
		<div id="cr-mobile-drawer" class="cr-mobile-drawer">
			<a href="#mission">Our Mission</a>
			<a href="#transparency">Fund Transparency</a>
			<a href="#seva">Seva Offerings</a>
			<a href="#testimonials">Testimonials</a>
			<a href="#faq">Frequently Asked Questions</a>
		</div>
	</header>

	<!-- Editorial Split Hero -->
	<section id="home" class="cr-hero">
		<img src="<?php echo esc_url( $data['daily_care']['cards'][0]['img'] ); ?>" alt="" class="cr-hero-bg-art" aria-hidden="true">
		<div class="cr-container cr-hero-grid">
			<div>
				<div class="cr-trust-badge">
					<span class="cr-trust-dot"></span>
					<span>Government-Approved Gaushala &bull; 80G Tax Benefits</span>
				</div>
				<h1 class="cr-hero-h1 cr-serif">
					Save Sacred Lives. Shelter <em>20,000+</em> Gau Mata.
				</h1>
				<p class="cr-hero-lead">
					Homeless, sick &amp; accidental cows need your urgent help. Offer your Gau Seva at Gupt Vrindavan Dham, Jaipur — providing nutritious fodder, emergency treatment, and a loving sanctuary.
				</p>
				<div class="cr-hero-ctas">
					<a href="#form" class="cr-cta-pill" style="padding:0.85rem 1.75rem;font-size:0.95rem;">Offer Gau Seva Now &rarr;</a>
					<a href="#story" class="cr-btn-ghost">&#9654; Watch Rescue Story</a>
				</div>
				<div class="cr-hero-highlights">
					<span>&#10003; 30–40 Rescues Daily</span>
					<span>&#10003; 100% Transparent Spending</span>
					<span>&#10003; Instant 80G Certificate</span>
				</div>
			</div>

			<div class="cr-quick-card">
				<div class="cr-quick-card-head">
					<h2 class="cr-quick-card-title cr-serif">Begin Your Gau Seva</h2>
					<span class="cr-80g-chip">80G Tax Exempt</span>
				</div>
				<img src="<?php echo esc_url( $imgs['hero_banner'] ); ?>" alt="Gupt Vrindavan Dham Gau Seva" class="cr-quick-preview-img">
				<div style="font-size:0.82rem;font-weight:700;color:var(--cr-muted);margin-bottom:0.5rem;">Choose a quick Seva amount:</div>
				<div class="cr-quick-amounts">
					<button type="button" class="cr-amt-chip" data-quick-amt="101" data-scroll-form="1">₹101</button>
					<button type="button" class="cr-amt-chip" data-quick-amt="501" data-scroll-form="1">₹501</button>
					<button type="button" class="cr-amt-chip is-active" data-quick-amt="1100" data-scroll-form="1">₹1,100</button>
					<button type="button" class="cr-amt-chip" data-quick-amt="2100" data-scroll-form="1">₹2,100</button>
				</div>
				<a href="#form" class="cr-cta-pill" style="width:100%;justify-content:center;padding:0.82rem 1rem;">Proceed to Donate &rarr;</a>
			</div>
		</div>
	</section>

	<!-- Floating Impact Trio -->
	<section id="mission" class="cr-impact-band">
		<div class="cr-container">
			<div class="cr-impact-card">
				<div>
					<h2 class="cr-impact-title cr-serif"><?php echo esc_html( $data['stats']['heading'] ); ?></h2>
					<p class="cr-impact-sub"><?php echo esc_html( $data['stats']['subtitle'] ); ?></p>
				</div>
				<?php foreach ( $data['stats']['items'] as $stat ) : ?>
					<div class="cr-metric">
						<div class="cr-metric-val"><?php echo esc_html( $stat['value'] ); ?>+</div>
						<div class="cr-metric-lbl"><?php echo esc_html( $stat['label'] ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<main>
		<!-- Fundraiser Transparency Dashboard -->
		<section id="transparency" class="cr-trans-section">
			<div class="cr-container">
				<div class="cr-sec-head" style="margin-bottom:3rem;">
					<span class="cr-eyebrow" style="background:rgba(243,181,98,0.16);color:#f3b562;">100% Accountability</span>
					<h2 class="cr-h2 cr-serif" style="color:#ffffff;"><?php echo esc_html( $data['fundraiser']['heading'] ); ?></h2>
					<p class="cr-sublead" style="color:rgba(255,255,255,0.74);">Every rupee goes directly toward shelter construction, medicines, and daily nutritious fodder.</p>
				</div>

				<div class="cr-trans-grid">
					<div class="cr-goal-panel">
						<div class="cr-ring-box">
							<svg viewBox="0 0 100 100" aria-hidden="true">
								<circle cx="50" cy="50" r="42" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="10"></circle>
								<circle cx="50" cy="50" r="42" fill="none" stroke="#e09132" stroke-width="10" stroke-linecap="round"
									stroke-dasharray="<?php echo esc_attr( number_format( $circumference, 2, '.', '' ) ); ?>"
									stroke-dashoffset="<?php echo esc_attr( number_format( $dash_offset, 2, '.', '' ) ); ?>"></circle>
							</svg>
							<div class="cr-ring-center">
								<div class="cr-ring-pct"><?php echo esc_html( $raised_pct ); ?>%</div>
								<div class="cr-ring-sub">of Goal Raised</div>
							</div>
						</div>
						<div style="font-size:1.35rem;font-weight:800;color:#ffffff;"><?php echo esc_html( $data['fundraiser']['raised_fmt'] ); ?></div>
						<div style="font-size:0.85rem;color:rgba(255,255,255,0.7);">out of goal <?php echo esc_html( $data['fundraiser']['goal_fmt'] ); ?></div>
						<div class="cr-progress-bar-bg">
							<div class="cr-progress-bar-fill" style="width:<?php echo esc_attr( $raised_pct ); ?>%;"></div>
						</div>
						<a href="#form" class="cr-cta-pill" style="width:100%;justify-content:center;margin-top:0.75rem;">Contribute to Goal</a>
					</div>

					<div class="cr-alloc-list">
						<?php foreach ( $data['fundraiser']['rows'] as $row ) : ?>
							<div class="cr-alloc-card">
								<div class="cr-alloc-top">
									<span><?php echo esc_html( $row['material'] ); ?></span>
									<span style="color:#f3b562;"><?php echo esc_html( $row['total'] ); ?></span>
								</div>
								<div class="cr-alloc-meta">
									Qty: <?php echo esc_html( $row['qty'] ); ?> &bull; Price/Unit: ₹<?php echo esc_html( $row['price'] ); ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>

		<!-- Video Story & Skanda Purana Narrative -->
		<section id="story" class="cr-story-section">
			<div class="cr-container cr-story-grid">
				<div class="cr-video-frame">
					<iframe
						src="<?php echo esc_url( $meta['youtube_url'] ); ?>"
						title="4000 Abandoned Cows Waiting for Shelter and Love"
						loading="lazy"
						allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
						allowfullscreen></iframe>
				</div>
				<div>
					<span class="cr-eyebrow">Sacred Purpose</span>
					<h2 class="cr-h2 cr-serif" style="text-align:left;"><?php echo esc_html( $data['serve']['heading'] ); ?></h2>
					<?php foreach ( $data['serve']['intro'] as $p ) : ?>
						<p style="color:var(--cr-ink);margin:0 0 0.85rem;"><?php echo wp_kses_post( $p ); ?></p>
					<?php endforeach; ?>
					<div id="cr-story-more" class="cr-story-more">
						<?php foreach ( $data['serve']['more'] as $p ) : ?>
							<p style="color:var(--cr-ink);margin:0 0 0.85rem;"><?php echo wp_kses_post( $p ); ?></p>
						<?php endforeach; ?>
					</div>
					<div style="display:flex;flex-wrap:wrap;gap:0.85rem;align-items:center;margin-top:1.1rem;">
						<a href="#form" class="cr-cta-pill">Donate Now &rarr;</a>
						<button type="button" id="cr-story-toggle" class="cr-filter-pill">Read Full Story</button>
					</div>
				</div>
			</div>
		</section>

		<!-- Seva Offerings Marketplace -->
		<section id="seva" class="cr-seva-section">
			<div class="cr-container">
				<div class="cr-sec-head">
					<span class="cr-eyebrow">Gaushala Seva</span>
					<h2 class="cr-h2 cr-serif">Choose Your Sacred Seva Offering</h2>
					<p class="cr-sublead">Select any seva below to pre-fill your donation and support daily rescue, medical care, and nourishment.</p>
				</div>

				<div class="cr-seva-controls">
					<div class="cr-filter-pills" role="group" aria-label="Filter Seva Offerings">
						<button type="button" class="cr-filter-pill is-active" data-seva-filter="all">All Offerings</button>
						<button type="button" class="cr-filter-pill" data-seva-filter="feed">Feed &amp; Care</button>
						<button type="button" class="cr-filter-pill" data-seva-filter="medical">Medical</button>
						<button type="button" class="cr-filter-pill" data-seva-filter="shelter">Shelter &amp; Adoption</button>
					</div>
					<div class="cr-filter-pills" role="group" aria-label="Layout Toggle">
						<button type="button" class="cr-filter-pill is-active" data-cr-view="grid">Grid</button>
						<button type="button" class="cr-filter-pill" data-cr-view="list">List</button>
					</div>
				</div>

				<div id="cr-seva-grid" class="cr-seva-grid">
					<?php
					foreach ( $data['seva_items'] as $item ) :
						$cat = 'feed';
						if ( in_array( $item['id'], array( 'medicines-kit', 'cow-treatment-seva' ), true ) ) {
							$cat = 'medical';
						} elseif ( in_array( $item['id'], array( 'cow-shed-seva', 'adopt-calf', 'adopt-cow' ), true ) ) {
							$cat = 'shelter';
						}
						?>
						<article class="cr-seva-card" data-seva-cat="<?php echo esc_attr( $cat ); ?>">
							<div class="cr-seva-media">
								<img src="<?php echo esc_url( $item['img'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy">
								<span class="cr-seva-tag"><?php echo esc_html( $item['tag'] ); ?></span>
							</div>
							<div class="cr-seva-body">
								<h3 class="cr-seva-title"><?php echo esc_html( $item['title'] ); ?></h3>
								<div class="cr-seva-foot">
									<span class="cr-seva-amt"><?php echo esc_html( $item['amount_fmt'] ); ?></span>
									<button type="button"
										class="cr-seva-btn"
										data-cr-select-seva
										data-seva-title="<?php echo esc_attr( $item['title'] ); ?>"
										data-seva-amount="<?php echo esc_attr( $item['amount'] ); ?>">
										Add Seva +
									</button>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- Blessings for Our Donors -->
		<section class="cr-blessings-section">
			<div class="cr-container cr-blessings-grid">
				<div class="cr-blessing-frame">
					<img id="cr-blessing-img" src="<?php echo esc_url( $imgs['blessings'][0]['src'] ); ?>" alt="<?php echo esc_attr( $imgs['blessings'][0]['alt'] ); ?>">
					<div class="cr-blessing-tabs">
						<button type="button" class="cr-blessing-tab is-active"
							data-blessing-src="<?php echo esc_url( $imgs['blessings'][0]['src'] ); ?>"
							data-blessing-alt="<?php echo esc_attr( $imgs['blessings'][0]['alt'] ); ?>">
							80G Tax Benefits
						</button>
						<button type="button" class="cr-blessing-tab"
							data-blessing-src="<?php echo esc_url( $imgs['blessings'][1]['src'] ); ?>"
							data-blessing-alt="<?php echo esc_attr( $imgs['blessings'][1]['alt'] ); ?>">
							Donation Certificate
						</button>
					</div>
				</div>

				<div>
					<span class="cr-eyebrow">Sacred Gratitude</span>
					<h2 class="cr-h2 cr-serif"><?php echo esc_html( $data['blessings']['heading'] ); ?></h2>
					<p style="color:var(--cr-muted);"><?php echo esc_html( $data['blessings']['intro'] ); ?></p>
					<div class="cr-blessing-items">
						<?php foreach ( $data['blessings']['items'] as $idx => $b_text ) : ?>
							<div class="cr-blessing-item">
								<span class="cr-blessing-num"><?php echo esc_html( $idx + 1 ); ?></span>
								<span><?php echo esc_html( preg_replace( '/^\d+\.\s*/', '', $b_text ) ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
					<a href="#form" class="cr-cta-pill">Claim Your Blessings &amp; Donate &rarr;</a>
				</div>
			</div>
		</section>

		<!-- Respected Contributors -->
		<section id="contributors" class="cr-contrib-section">
			<div class="cr-container">
				<div class="cr-sec-head" style="margin-bottom:2rem;">
					<span class="cr-eyebrow">Community of Compassion</span>
					<h2 class="cr-h2 cr-serif">Respected Contributors</h2>
				</div>
			</div>
			<div class="cr-marquee-wrap">
				<?php foreach ( $contrib_rows as $r_idx => $row_items ) : ?>
					<div class="cr-marquee-track<?php echo 1 === $r_idx ? ' is-rev' : ''; ?>">
						<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
							<?php foreach ( $row_items as $donor ) : ?>
								<div class="cr-donor-pill">
									<div class="cr-donor-init"><?php echo esc_html( strtoupper( substr( $donor['name'], 0, 1 ) ) ); ?></div>
									<div>
										<div style="font-weight:700;font-size:0.86rem;color:var(--cr-teak);"><?php echo esc_html( $donor['name'] ); ?></div>
										<div style="font-size:0.78rem;color:var(--cr-gold);font-weight:700;">Donated <?php echo esc_html( $donor['amount'] ); ?> &bull; <span style="color:var(--cr-muted);font-weight:500;"><?php echo esc_html( $donor['time'] ); ?></span></div>
									</div>
								</div>
							<?php endforeach; ?>
						<?php endfor; ?>
					</div>
				<?php endforeach; ?>
			</div>
			<div style="text-align:center;margin-top:1.75rem;">
				<button type="button" id="cr-contrib-more-btn" class="cr-filter-pill">View All Contributors</button>
			</div>
		</section>

		<!-- Conversion-Optimized Donation Hub -->
		<section id="form" class="cr-form-section">
			<div class="cr-container">
				<div class="cr-sec-head" style="margin-bottom:2rem;">
					<span class="cr-eyebrow">Secure &amp; Tax Exempt</span>
					<h2 class="cr-h2 cr-serif">Donate for Gau Seva</h2>
				</div>

				<div class="cr-checkout-card">
					<form id="cr-donation-form" class="cr-checkout-left" novalidate>
						<div class="cr-field-group">
							<span class="cr-label">Quick Amount</span>
							<div class="cr-quick-amounts" style="margin-bottom:0.5rem;">
								<button type="button" class="cr-amt-chip" data-quick-amt="101">₹101</button>
								<button type="button" class="cr-amt-chip" data-quick-amt="501">₹501</button>
								<button type="button" class="cr-amt-chip" data-quick-amt="1100">₹1,100</button>
								<button type="button" class="cr-amt-chip" data-quick-amt="2100">₹2,100</button>
							</div>
						</div>

						<div class="cr-two-col">
							<div class="cr-field-group">
								<label class="cr-label" for="cr-seva-select">Select Seva</label>
								<select id="cr-seva-select" name="seva_name" class="cr-control">
									<option value="">Select Seva</option>
									<?php foreach ( $data['seva_items'] as $item ) : ?>
										<option value="<?php echo esc_attr( $item['title'] ); ?>" data-amount="<?php echo esc_attr( $item['amount'] ); ?>">
											<?php echo esc_html( $item['title'] ); ?> (<?php echo esc_html( $item['amount_fmt'] ); ?>)
										</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="cr-field-group">
								<label class="cr-label" for="cr-amount-input">Amount (₹)</label>
								<input id="cr-amount-input" name="amount" type="number" min="1" placeholder="Enter Amount" class="cr-control" required>
							</div>
						</div>

						<div class="cr-two-col">
							<div class="cr-field-group">
								<label class="cr-label" for="cr-full-name">Full Name</label>
								<input id="cr-full-name" name="full_name" type="text" placeholder="Your Full Name" class="cr-control" required>
							</div>
							<div class="cr-field-group">
								<label class="cr-label" for="cr-whatsapp">WhatsApp Number</label>
								<div style="display:flex;gap:0.4rem;">
									<select name="country_code" class="cr-control" style="width:90px;flex-shrink:0;" aria-label="Country code">
										<option value="+91">🇮🇳 +91</option>
										<option value="+1">🇺🇸 +1</option>
										<option value="+44">🇬🇧 +44</option>
										<option value="+971">🇦🇪 +971</option>
										<option value="+61">🇦🇺 +61</option>
									</select>
									<input id="cr-whatsapp" name="whatsapp" type="tel" placeholder="WhatsApp Number" class="cr-control" required>
								</div>
							</div>
						</div>

						<div class="cr-field-group">
							<label class="cr-label" for="cr-pincode">Pincode</label>
							<input id="cr-pincode" name="pincode" type="text" placeholder="City Pincode" class="cr-control">
						</div>

						<label style="display:flex;align-items:flex-start;gap:0.6rem;font-size:0.86rem;margin:0.5rem 0 1.25rem;cursor:pointer;">
							<input type="checkbox" name="birthday_sankalp" value="1" style="margin-top:0.25rem;accent-color:var(--cr-gold);">
							<span>I would like to receive Sankalp and Aarti video on my birthday.</span>
						</label>

						<button type="submit" class="cr-cta-pill" style="width:100%;justify-content:center;padding:0.9rem 1.25rem;font-size:1rem;">
							Complete Gau Seva Donation &rarr;
						</button>
					</form>

					<div class="cr-checkout-right">
						<div class="cr-pay-tabs" role="tablist">
							<button type="button" class="cr-pay-tab is-active" data-pay-tab="upi">UPI &amp; QR Scan</button>
							<button type="button" class="cr-pay-tab" data-pay-tab="bank">Bank Transfer</button>
						</div>

						<div class="cr-pay-pane is-active" data-pay-pane="upi" style="text-align:center;">
							<img src="<?php echo esc_url( $imgs['upi_qr'] ); ?>" alt="UPI QR Code" style="width:165px;height:165px;margin:0 auto 0.75rem;border-radius:12px;background:#fff;padding:6px;border:1px solid var(--cr-border);">
							<div class="cr-copy-row">
								<span style="font-weight:700;"><?php echo esc_html( $bank['upi_id'] ); ?></span>
								<button type="button" class="cr-copy-mini" data-copy-text="<?php echo esc_attr( $bank['upi_id'] ); ?>">Copy UPI</button>
							</div>
						</div>

						<div class="cr-pay-pane" data-pay-pane="bank">
							<div class="cr-copy-row">
								<span><strong>Account:</strong> <?php echo esc_html( $bank['account_name'] ); ?></span>
								<button type="button" class="cr-copy-mini" data-copy-text="<?php echo esc_attr( $bank['account_name'] ); ?>">Copy</button>
							</div>
							<div class="cr-copy-row">
								<span><strong>A/C No:</strong> <?php echo esc_html( $bank['account_no'] ); ?></span>
								<button type="button" class="cr-copy-mini" data-copy-text="<?php echo esc_attr( $bank['account_no'] ); ?>">Copy</button>
							</div>
							<div class="cr-copy-row">
								<span><strong>Bank:</strong> <?php echo esc_html( $bank['bank_name'] ); ?></span>
								<button type="button" class="cr-copy-mini" data-copy-text="<?php echo esc_attr( $bank['bank_name'] ); ?>">Copy</button>
							</div>
							<div class="cr-copy-row">
								<span><strong>IFSC:</strong> <?php echo esc_html( $bank['ifsc'] ); ?></span>
								<button type="button" class="cr-copy-mini" data-copy-text="<?php echo esc_attr( $bank['ifsc'] ); ?>">Copy</button>
							</div>
						</div>

						<p style="font-size:0.78rem;color:var(--cr-gold);text-align:center;margin:0.85rem 0;">
							Kindly send a screenshot for your seva entry on <a href="<?php echo esc_url( $meta['whatsapp_url'] ); ?>" target="_blank" rel="noopener" style="text-decoration:underline;font-weight:700;"><?php echo esc_html( $meta['whatsapp'] ); ?></a>
						</p>

						<div style="font-size:0.76rem;color:var(--cr-muted);line-height:1.5;border-top:1px solid var(--cr-border);padding-top:0.85rem;">
							*80G available as per Income Tax Act 1961. Ref. No.: <strong><?php echo esc_html( $bank['tax_ref'] ); ?></strong><br>
							*By proceeding, you agree to our <a href="<?php echo esc_url( $meta['terms_url'] ); ?>" target="_blank" rel="noopener" style="text-decoration:underline;color:var(--cr-gold);">Terms &amp; Conditions</a> &amp; <a href="<?php echo esc_url( $meta['privacy_url'] ); ?>" target="_blank" rel="noopener" style="text-decoration:underline;color:var(--cr-gold);">Privacy Policy</a>.
						</div>

						<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:0.65rem;margin-top:0.9rem;">
							<div style="display:flex;gap:0.45rem;">
								<span style="background:#16a34a;color:#fff;font-size:0.72rem;font-weight:700;padding:0.32rem 0.65rem;border-radius:8px;">Tax Benefits</span>
								<span style="background:#f97316;color:#fff;font-size:0.72rem;font-weight:700;padding:0.32rem 0.65rem;border-radius:8px;">Assured</span>
							</div>
							<img src="<?php echo esc_url( $imgs['supported_payments'] ); ?>" alt="Supported Payments" style="height:22px;width:auto;">
						</div>
						<div style="font-size:0.78rem;margin-top:0.75rem;color:var(--cr-muted);">
							Support: <a href="<?php echo esc_url( $meta['whatsapp_url'] ); ?>" style="font-weight:700;color:var(--cr-teak);"><?php echo esc_html( $meta['whatsapp'] ); ?></a> &bull;
							<a href="mailto:<?php echo esc_attr( $meta['email'] ); ?>" style="font-weight:700;color:var(--cr-teak);"><?php echo esc_html( $meta['email'] ); ?></a>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Daily Cow Care -->
		<section class="cr-care-section">
			<div class="cr-container">
				<div class="cr-sec-head">
					<span class="cr-eyebrow"><?php echo esc_html( $data['daily_care']['quote'] ); ?></span>
					<h2 class="cr-h2 cr-serif"><?php echo esc_html( $data['daily_care']['heading'] ); ?></h2>
					<p class="cr-sublead"><?php echo esc_html( $data['daily_care']['subtitle'] ); ?></p>
				</div>
				<div class="cr-care-grid">
					<?php foreach ( $data['daily_care']['cards'] as $card ) : ?>
						<article class="cr-care-tile">
							<img src="<?php echo esc_url( $card['img'] ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" loading="lazy">
							<div class="cr-care-overlay">
								<h3><?php echo esc_html( $card['title'] ); ?></h3>
								<p><?php echo esc_html( $card['desc'] ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- Testimonials -->
		<section id="testimonials" class="cr-testi-section">
			<div class="cr-container">
				<div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:1rem;margin-bottom:2rem;">
					<div>
						<span class="cr-eyebrow" style="background:rgba(243,181,98,0.16);color:#f3b562;">Voices of Support</span>
						<h2 class="cr-h2 cr-serif" style="color:#ffffff;margin-bottom:0;">Testimonials</h2>
					</div>
					<div style="display:flex;gap:0.5rem;">
						<button type="button" class="cr-icon-btn" style="background:rgba(255,255,255,0.1);color:#fff;border-color:rgba(255,255,255,0.2);" data-cr-testi-nav="prev" aria-label="Previous testimonial">&lsaquo;</button>
						<button type="button" class="cr-icon-btn" style="background:rgba(255,255,255,0.1);color:#fff;border-color:rgba(255,255,255,0.2);" data-cr-testi-nav="next" aria-label="Next testimonial">&rsaquo;</button>
					</div>
				</div>

				<div id="cr-testi-track" class="cr-testi-track">
					<?php foreach ( $data['testimonials'] as $t ) : ?>
						<article class="cr-testi-card">
							<p style="margin:0;font-size:0.95rem;line-height:1.65;color:rgba(255,248,238,0.92);">
								<?php echo esc_html( $t['quote'] ); ?>
							</p>
							<div class="cr-testi-person">
								<img src="<?php echo esc_url( $t['img'] ); ?>" alt="<?php echo esc_attr( $t['name'] ); ?>" loading="lazy">
								<div>
									<div style="font-weight:700;color:#f6e3c8;font-size:0.92rem;"><?php echo esc_html( $t['name'] ); ?></div>
									<div style="font-size:0.78rem;color:rgba(255,255,255,0.68);"><?php echo esc_html( $t['role'] ); ?></div>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- Gallery Grid with Lightbox -->
		<section class="cr-gallery-section">
			<div class="cr-container">
				<div class="cr-sec-head">
					<span class="cr-eyebrow">Inside Our Sanctuary</span>
					<h2 class="cr-h2 cr-serif">Gaushala Gallery</h2>
				</div>
				<div class="cr-gallery-grid">
					<?php foreach ( $imgs['gallery'] as $g_idx => $g_src ) : ?>
						<button type="button" class="cr-gallery-btn" data-lb-index="<?php echo esc_attr( $g_idx ); ?>" data-lb-src="<?php echo esc_url( $g_src ); ?>" aria-label="Open gallery photo <?php echo esc_attr( $g_idx + 1 ); ?>">
							<img src="<?php echo esc_url( $g_src ); ?>" alt="Gaushala Gallery <?php echo esc_attr( $g_idx + 1 ); ?>" loading="lazy">
						</button>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- FAQ -->
		<section id="faq" class="cr-faq-section">
			<div class="cr-container cr-faq-grid">
				<div>
					<span class="cr-eyebrow">Questions &amp; Answers</span>
					<h2 class="cr-h2 cr-serif" style="text-align:left;">Frequently Asked Questions</h2>
					<p style="color:var(--cr-muted);">Gupt Vrindavan Dham, the largest temple in Rajasthan, is not only a place of worship but a beacon of social service and cultural preservation.</p>
				</div>
				<div>
					<?php foreach ( $data['faqs'] as $f_idx => $faq ) : ?>
						<div class="cr-faq-card<?php echo $f_idx >= 5 ? ' is-hidden-faq' : ''; ?>">
							<button type="button" class="cr-faq-q">
								<span><?php echo esc_html( $faq['q'] ); ?></span>
								<span>+</span>
							</button>
							<div class="cr-faq-a"><?php echo esc_html( $faq['a'] ); ?></div>
						</div>
					<?php endforeach; ?>
					<button type="button" id="cr-faq-more-btn" class="cr-filter-pill" data-expanded="0" style="margin-top:0.5rem;">View More FAQs</button>
				</div>
			</div>
		</section>

		<!-- Gaushala Donation Seva Charter -->
		<section class="cr-charter-section">
			<div class="cr-container">
				<div class="cr-charter-box">
					<span class="cr-eyebrow"><?php echo esc_html( $seo['heading'] ); ?></span>
					<h2 class="cr-h2 cr-serif" style="margin-bottom:1rem;"><?php echo esc_html( $seo['subheading'] ); ?></h2>
					<div id="cr-charter-body" class="cr-charter-body">
						<p><?php echo esc_html( $seo['intro'] ); ?></p>
						<div class="cr-shloka-quote"><?php echo wp_kses_post( $seo['shloka'] ); ?></div>
						<p><strong><?php echo esc_html( $seo['tagline'] ); ?></strong></p>
						<p><?php echo esc_html( $seo['body_1'] ); ?></p>
						<p><strong><?php echo esc_html( $seo['list_title'] ); ?></strong></p>
						<ul style="padding-left:1.35rem;line-height:1.7;">
							<?php foreach ( $seo['list_items'] as $li ) : ?>
								<li><?php echo esc_html( $li ); ?></li>
							<?php endforeach; ?>
						</ul>
						<p><?php echo wp_kses_post( $seo['body_2'] ); ?></p>
						<p><?php echo esc_html( $seo['body_3'] ); ?></p>
						<p><em><?php echo esc_html( $seo['prabhupada'] ); ?></em></p>
						<p><?php echo esc_html( $seo['body_4'] ); ?></p>
						<p><?php echo esc_html( $seo['body_5'] ); ?></p>
						<p><strong><?php echo esc_html( $seo['closing'] ); ?></strong></p>
						<div class="cr-charter-fade"></div>
					</div>
					<button type="button" id="cr-charter-toggle" class="cr-filter-pill" style="margin-top:1rem;">Read Full Article</button>
				</div>
			</div>
		</section>
	</main>

	<!-- Footer -->
	<footer class="cr-footer">
		<div class="cr-container">
			<img src="<?php echo esc_url( $imgs['logo'] ); ?>" alt="HKM Jaipur" style="height:56px;margin:0 auto 1rem;">
			<div style="display:flex;justify-content:center;gap:0.75rem;margin-bottom:1.5rem;">
				<a href="<?php echo esc_url( $meta['socials']['youtube'] ); ?>" target="_blank" rel="noopener" class="cr-icon-btn" aria-label="YouTube">YT</a>
				<a href="<?php echo esc_url( $meta['socials']['instagram'] ); ?>" target="_blank" rel="noopener" class="cr-icon-btn" aria-label="Instagram">IG</a>
				<a href="<?php echo esc_url( $meta['socials']['twitter'] ); ?>" target="_blank" rel="noopener" class="cr-icon-btn" aria-label="X Twitter">X</a>
				<a href="<?php echo esc_url( $meta['socials']['facebook'] ); ?>" target="_blank" rel="noopener" class="cr-icon-btn" aria-label="Facebook">FB</a>
			</div>
			<div style="border-top:1px solid rgba(255,255,255,0.14);padding-top:1rem;display:flex;flex-wrap:wrap;justify-content:space-between;gap:0.75rem;font-size:0.84rem;">
				<span>&copy;2026 Gupt Vrindavan Dham. All rights Reserved.</span>
				<span>
					<a href="<?php echo esc_url( $meta['account_url'] ); ?>" target="_blank" rel="noopener">Donor Login</a> &nbsp;|&nbsp;
					<a href="<?php echo esc_url( $meta['terms_url'] ); ?>" target="_blank" rel="noopener">Terms of Use</a> &nbsp;|&nbsp;
					<a href="<?php echo esc_url( $meta['privacy_url'] ); ?>" target="_blank" rel="noopener">Privacy Policy</a>
				</span>
			</div>
		</div>
	</footer>

	<!-- Mobile Sticky Donate Bar -->
	<div class="cr-sticky-mobile-cta">
		<span style="color:#f6e3c8;font-weight:700;font-size:0.95rem;">Gau Seva &bull; 80G Tax Exempt</span>
		<a href="#form" class="cr-cta-pill">Donate Now</a>
	</div>

	<!-- Lightbox Modal -->
	<div id="cr-lightbox-modal" class="cr-modal-backdrop" role="dialog" aria-modal="true" aria-label="Gallery Photo Viewer">
		<div style="position:relative;max-width:860px;width:100%;text-align:center;">
			<button type="button" id="cr-lb-close" style="position:absolute;top:-2.5rem;right:0;background:none;border:none;color:#fff;font-size:2rem;line-height:1;">&times;</button>
			<img id="cr-lightbox-img" src="" alt="Gallery Large View" style="max-height:78vh;width:auto;margin:0 auto;border-radius:14px;">
			<div style="display:flex;justify-content:center;gap:1rem;margin-top:1rem;">
				<button type="button" id="cr-lb-prev" class="cr-filter-pill">&lsaquo; Prev</button>
				<button type="button" id="cr-lb-next" class="cr-filter-pill">Next &rsaquo;</button>
			</div>
		</div>
	</div>

	<!-- Contributors Modal -->
	<div id="cr-contrib-modal" class="cr-modal-backdrop" role="dialog" aria-modal="true" aria-label="All Respected Contributors">
		<div style="background:#fff;border-radius:20px;max-width:560px;width:100%;max-height:80vh;overflow-y:auto;padding:1.5rem;">
			<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
				<h3 style="margin:0;color:var(--cr-teak);">Respected Contributors</h3>
				<button type="button" id="cr-contrib-close" style="background:none;border:none;font-size:1.5rem;">&times;</button>
			</div>
			<div style="display:grid;gap:0.65rem;">
				<?php foreach ( $data['contributors'] as $donor ) : ?>
					<div style="display:flex;align-items:center;justify-content:space-between;padding:0.65rem 0.9rem;border-radius:12px;background:var(--cr-bg);">
						<div style="display:flex;align-items:center;gap:0.75rem;">
							<div class="cr-donor-init"><?php echo esc_html( strtoupper( substr( $donor['name'], 0, 1 ) ) ); ?></div>
							<div>
								<div style="font-weight:700;font-size:0.9rem;"><?php echo esc_html( $donor['name'] ); ?></div>
								<div style="font-size:0.75rem;color:var(--cr-muted);"><?php echo esc_html( $donor['time'] ); ?></div>
							</div>
						</div>
						<div style="font-weight:800;color:var(--cr-gold);"><?php echo esc_html( $donor['amount'] ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<div id="cr-toast" class="cr-toast" role="status" aria-live="polite"></div>
</div>
<?php if ( function_exists( 'wp_footer' ) ) { wp_footer(); } ?>
<?php if ( ! function_exists( 'wp_enqueue_script' ) || defined( 'GAUSHALA_LP_PREVIEW' ) ) : ?>
	<script src="<?php echo esc_url( ( defined( 'GAUSHALA_LP_URL' ) ? GAUSHALA_LP_URL : '' ) . 'assets/js/creative.js' ); ?>"></script>
<?php endif; ?>
</body>
</html>
