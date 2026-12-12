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

$raised_pct = min( 100, round( ( $data['fundraiser']['raised'] / $data['fundraiser']['goal'] ) * 100, 2 ) );
$circumference = 2 * M_PI * 42; // r = 42 in 100x100 viewBox
$dash_offset   = $circumference * ( 1 - ( $raised_pct / 100 ) );

$contrib_rows = array(
	array_slice( $data['contributors'], 0, 5 ),
	array_slice( $data['contributors'], 5, 5 ),
	array_slice( $data['contributors'], 9, 5 ),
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
	<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<?php if ( function_exists( 'wp_head' ) ) { wp_head(); } ?>
	<?php if ( ! function_exists( 'wp_enqueue_style' ) || defined( 'GAUSHALA_LP_PREVIEW' ) ) : ?>
		<link rel="stylesheet" href="<?php echo esc_url( ( defined( 'GAUSHALA_LP_URL' ) ? GAUSHALA_LP_URL : '' ) . 'assets/css/exact.css' ); ?>">
	<?php endif; ?>
</head>
<body class="gaushala-exact-body">
<div class="gaushala-exact-wrap">

	<!-- Top Announcement Bar -->
	<div class="lp-notice-bar">
		<?php echo esc_html( $meta['notice'] ); ?>
	</div>

	<!-- Hero + Overlay Header -->
	<div class="lp-hero-wrapper">
		<header class="lp-header">
			<div class="lp-header-inner">
				<a href="<?php echo esc_url( $meta['home_url'] ); ?>" class="lp-logo-link" aria-label="Gupt Vrindavan Dham">
					<img src="<?php echo esc_url( $imgs['logo'] ); ?>" alt="HKM Logo">
				</a>
				<div class="lp-header-actions">
					<a href="<?php echo esc_url( $meta['whatsapp_url'] ); ?>" target="_blank" rel="noopener" class="lp-icon-pill" aria-label="WhatsApp Support">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
					</a>
					<a href="<?php echo esc_url( $meta['login_url'] ); ?>" target="_blank" rel="noopener" class="lp-icon-pill" aria-label="Donor login">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
					</a>
					<a href="#form" class="lp-header-donate">Donate</a>
				</div>
			</div>
		</header>

		<section id="home" class="lp-hero-section">
			<a href="#form" class="lp-hero-link" aria-label="Donate Now for Gau Seva">
				<img src="<?php echo esc_url( $imgs['hero_banner'] ); ?>" alt="Gau Seva Hero Banner" class="lp-hero-img-desktop">
				<!-- <img src="<?php echo esc_url( $imgs['hero_banner_mobile'] ); ?>" alt="Gau Seva Mobile Banner" class="lp-hero-img-mobile"> -->
			</a>
		</section>
	</div>

	<main>
		<!-- Section 2: Mission Stats -->
		<section class="lp-mission-section">
			<div class="lp-container lp-mission-grid">
				<div>
					<h1 class="lp-mission-h1"><?php echo esc_html( $data['stats']['heading'] ); ?></h1>
					<p class="lp-mission-sub"><?php echo esc_html( $data['stats']['subtitle'] ); ?></p>
				</div>
				<?php foreach ( $data['stats']['items'] as $stat ) : ?>
					<div class="lp-stat-box">
						<div class="lp-stat-num">
							<span><?php echo esc_html( $stat['value'] ); ?></span>
							<span>+</span>
						</div>
						<div class="lp-stat-label"><?php echo esc_html( $stat['label'] ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- Section 3: Fundraiser Progress & Money Allocation -->
		<section class="lp-fundraiser-section">
			<div class="lp-container lp-fundraiser-grid">
				<div class="lp-donut-col">
					<div class="lp-donut-wrap">
						<svg viewBox="0 0 100 100" class="lp-donut-svg" aria-hidden="true">
							<circle cx="50" cy="50" r="42" fill="none" stroke="#edcba6" stroke-width="11"></circle>
							<circle cx="50" cy="50" r="42" fill="none" stroke="#4e8a00" stroke-width="11"
								stroke-dasharray="<?php echo esc_attr( number_format( $circumference, 2, '.', '' ) ); ?>"
								stroke-dashoffset="<?php echo esc_attr( number_format( $dash_offset, 2, '.', '' ) ); ?>"></circle>
						</svg>
						<div class="lp-donut-center">
							<div class="lp-donut-label">Amount Raised</div>
							<div class="lp-donut-amount"><?php echo esc_html( $data['fundraiser']['raised_fmt'] ); ?></div>
						</div>
					</div>
					<div class="lp-donut-caption">
						<?php echo esc_html( $data['fundraiser']['raised_fmt'] ); ?> <span>Amount raised out of a goal of</span> <?php echo esc_html( $data['fundraiser']['goal_fmt'] ); ?>
					</div>
				</div>

				<div>
					<h2 class="lp-spent-title"><?php echo esc_html( $data['fundraiser']['heading'] ); ?></h2>
					<div class="lp-table-wrap">
						<table class="lp-spent-table">
							<thead>
								<tr>
									<th>Material</th>
									<th>Quantity</th>
									<th class="lp-col-price">Price/Unit</th>
									<th>Total Amount</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $data['fundraiser']['rows'] as $row ) : ?>
									<tr>
										<td>
											<div class="lp-mat-cell">
												<span class="lp-green-dot"></span>
												<span><?php echo esc_html( $row['material'] ); ?></span>
											</div>
										</td>
										<td><?php echo esc_html( $row['qty'] ); ?></td>
										<td class="lp-col-price"><?php echo esc_html( $row['price'] ); ?></td>
										<td><?php echo esc_html( $row['total'] ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 4: Serve Gau Mata + Video -->
		<section class="lp-serve-section">
			<div class="lp-container">
				<img src="<?php echo esc_url( $imgs['prop_2'] ); ?>" alt="" class="lp-filigree">
				<div class="lp-serve-grid">
					<div class="lp-video-box">
						<iframe
							src="<?php echo esc_url( $meta['youtube_url'] ); ?>"
							title="4000 Abandoned Cows Waiting for Shelter and Love"
							loading="lazy"
							allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
							allowfullscreen></iframe>
					</div>
					<div class="lp-serve-copy">
						<h2 class="lp-serve-title"><?php echo esc_html( $data['serve']['heading'] ); ?></h2>
						<?php foreach ( $data['serve']['intro'] as $p ) : ?>
							<p><?php echo wp_kses_post( $p ); ?></p>
						<?php endforeach; ?>
						<div id="lp-serve-more-box" class="lp-serve-more">
							<?php foreach ( $data['serve']['more'] as $p ) : ?>
								<p><?php echo wp_kses_post( $p ); ?></p>
							<?php endforeach; ?>
						</div>
						<div>
							<button type="button" id="lp-serve-more-btn" class="lp-readmore-btn">Read More</button>
						</div>
						<a href="#form" class="lp-btn-primary">Donate Now</a>
					</div>
				</div>
				<img src="<?php echo esc_url( $imgs['prop_2'] ); ?>" alt="" class="lp-filigree lp-filigree-rot">
			</div>
		</section>

		<!-- Section 5: Gaushala Seva Cards -->
		<section class="lp-seva-section">
			<div class="lp-container">
				<div class="lp-seva-bar">
					<span class="lp-seva-bar-title">GAUSHALA SEVA</span>
					<div class="lp-view-toggle" role="group" aria-label="View layout toggle">
						<button type="button" class="lp-view-btn" data-seva-view="list" aria-label="List view">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="3.5" cy="6" r="1"/><circle cx="3.5" cy="12" r="1"/><circle cx="3.5" cy="18" r="1"/></svg>
						</button>
						<button type="button" class="lp-view-btn is-active" data-seva-view="grid" aria-label="Grid view">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
						</button>
					</div>
				</div>

				<div id="lp-seva-grid" class="lp-seva-grid">
					<?php foreach ( $data['seva_items'] as $item ) : ?>
						<article class="lp-seva-card">
							<div class="lp-seva-thumb">
								<img src="<?php echo esc_url( $item['img'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy">
							</div>
							<div class="lp-seva-info">
								<div class="lp-seva-name"><?php echo esc_html( $item['title'] ); ?></div>
								<div class="lp-seva-bottom">
									<span class="lp-seva-price"><?php echo esc_html( $item['amount_fmt'] ); ?></span>
									<button type="button"
										class="lp-seva-add"
										data-add-seva
										data-seva-title="<?php echo esc_attr( $item['title'] ); ?>"
										data-seva-amount="<?php echo esc_attr( $item['amount'] ); ?>">
										<span>Add</span>
										<span>+</span>
									</button>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- Section 6: Blessings for Our Donors -->
		<section class="lp-blessings-section">
			<div class="lp-container">
				<img src="<?php echo esc_url( $imgs['prop_2'] ); ?>" alt="" class="lp-filigree">
				<div class="lp-blessings-grid">
					<div class="lp-blessings-slider">
						<?php foreach ( $imgs['blessings'] as $idx => $slide ) : ?>
							<div class="lp-blessing-slide<?php echo 0 === $idx ? ' is-active' : ''; ?>">
								<img src="<?php echo esc_url( $slide['src'] ); ?>" alt="<?php echo esc_attr( $slide['alt'] ); ?>" loading="lazy">
							</div>
						<?php endforeach; ?>
						<div class="lp-blessing-dots">
							<?php foreach ( $imgs['blessings'] as $idx => $slide ) : ?>
								<button type="button" class="lp-blessing-dot<?php echo 0 === $idx ? ' is-active' : ''; ?>" aria-label="Slide <?php echo esc_attr( $idx + 1 ); ?>"></button>
							<?php endforeach; ?>
						</div>
					</div>
					<div>
						<h2 class="lp-blessings-h2"><?php echo esc_html( $data['blessings']['heading'] ); ?></h2>
						<p><?php echo esc_html( $data['blessings']['intro'] ); ?></p>
						<ol class="lp-blessings-list">
							<?php foreach ( $data['blessings']['items'] as $b ) : ?>
								<li><?php echo esc_html( $b ); ?></li>
							<?php endforeach; ?>
						</ol>
						<a href="#form" class="lp-btn-primary">Donate Now</a>
					</div>
				</div>
				<img src="<?php echo esc_url( $imgs['prop_2'] ); ?>" alt="" class="lp-filigree lp-filigree-rot">
			</div>
		</section>

		<!-- Section 7: Respected Contributors -->
		<section id="contributors" class="lp-contributors-section">
			<div class="lp-container">
				<h2 id="lp-heading-contrib" class="lp-sec-heading-center">Respected Contributors</h2>
			</div>
			<div class="lp-marquee-stack">
				<?php foreach ( $contrib_rows as $r_idx => $row_items ) : ?>
					<div class="lp-marquee-row<?php echo 1 === $r_idx ? ' is-reverse' : ''; ?>">
						<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
							<?php foreach ( $row_items as $donor ) : ?>
								<div class="lp-donor-chip">
									<div class="lp-donor-avatar"><?php echo esc_html( strtoupper( substr( $donor['name'], 0, 1 ) ) ); ?></div>
									<div>
										<div class="lp-donor-name"><?php echo esc_html( $donor['name'] ); ?></div>
										<div class="lp-donor-amt">Donated <?php echo esc_html( $donor['amount'] ); ?></div>
										<div class="lp-donor-time"><?php echo esc_html( $donor['time'] ); ?></div>
									</div>
								</div>
							<?php endforeach; ?>
						<?php endfor; ?>
					</div>
				<?php endforeach; ?>
			</div>
			<div style="text-align:center;margin-top:1.75rem;">
				<button type="button" id="lp-contrib-more-btn" class="lp-outline-btn">View More</button>
			</div>
		</section>

		<!-- Section 8: Donation Form & Bank/UPI Details -->
		<section id="form" class="lp-form-section">
			<div class="lp-container">
				<h2 id="lp-heading-donate" class="lp-sec-heading-center">Donate for Gau Seva</h2>
				<div class="lp-form-card">
					<div class="lp-form-split">
						<!-- Left Form -->
						<form id="lp-exact-donation-form" novalidate>
							<div class="lp-form-top-row">
								<div>
									<label class="lp-field-label" for="lp-select-seva">Select Seva</label>
									<select id="lp-select-seva" name="seva_name" class="lp-select">
										<option value="">Select Seva</option>
										<?php foreach ( $data['seva_items'] as $item ) : ?>
											<option value="<?php echo esc_attr( $item['title'] ); ?>" data-amount="<?php echo esc_attr( $item['amount'] ); ?>">
												<?php echo esc_html( $item['title'] ); ?> (<?php echo esc_html( $item['amount_fmt'] ); ?>)
											</option>
										<?php endforeach; ?>
									</select>
								</div>
								<div>
									<label class="lp-field-label" for="lp-amount-input">
										<span>Amount</span>
										<span title="Enter any custom amount or select a Seva" style="display:inline-flex;align-items:center;justify-content:center;width:16px;height:16px;border-radius:9999px;background:#b66a1a;color:#fff;font-size:11px;">?</span>
									</label>
									<div class="lp-amount-wrap">
										<span class="lp-rupee-prefix">₹</span>
										<input id="lp-amount-input" name="amount" type="number" min="1" placeholder="Enter Amount" class="lp-input" required>
									</div>
								</div>
							</div>

							<div class="lp-form-subcard">
								<div class="lp-form-fields-grid">
									<div>
										<label class="lp-field-label" for="lp-full-name">Full Name</label>
										<input id="lp-full-name" name="full_name" type="text" placeholder="Your Full Name" class="lp-input" required>
									</div>
									<div>
										<label class="lp-field-label" for="lp-whatsapp">WhatsApp Number</label>
										<div class="lp-phone-group">
											<select name="country_code" class="lp-country-code" aria-label="Country code">
												<option value="+91">🇮🇳 +91</option>
												<option value="+1">🇺🇸 +1</option>
												<option value="+44">🇬🇧 +44</option>
												<option value="+971">🇦🇪 +971</option>
												<option value="+61">🇦🇺 +61</option>
											</select>
											<input id="lp-whatsapp" name="whatsapp" type="tel" placeholder="WhatsApp Number" class="lp-input" required>
										</div>
									</div>
									<div>
										<label class="lp-field-label" for="lp-pincode">Pincode</label>
										<input id="lp-pincode" name="pincode" type="text" placeholder="City Pincode" class="lp-input">
									</div>
								</div>

								<label class="lp-checkbox-row">
									<input type="checkbox" name="birthday_sankalp" value="1">
									<span>I would like to receive Sankalp and Aarti video on my birthday.</span>
								</label>

								<div class="lp-donate-submit-wrap">
									<button type="submit" class="lp-donate-submit">Donate</button>
								</div>
							</div>
						</form>

						<!-- Right UPI & Bank Panel -->
						<div class="lp-bank-panel">
							<div class="lp-bank-split">
								<div class="lp-qr-box">
									<div class="lp-bank-heading" style="justify-content:center;">For UPI &amp; QR</div>
									<img src="<?php echo esc_url( $imgs['upi_qr'] ); ?>" alt="Gaushala UPI QR Code" class="lp-qr-img">
									<button type="button" class="lp-copy-inline is-dark" data-copy-text="<?php echo esc_attr( $bank['upi_id'] ); ?>">
										<span><?php echo esc_html( $bank['upi_id'] ); ?></span>
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
									</button>
								</div>
								<div>
									<div class="lp-bank-heading">
										<span>For Bank Transfer</span>
										<button type="button" class="lp-copy-inline" aria-label="Copy all bank details"
											data-copy-text="<?php echo esc_attr( "Account Name: {$bank['account_name']}\nAccount Number: {$bank['account_no']}\nBank Name: {$bank['bank_name']}\nIFSC Code: {$bank['ifsc']}" ); ?>">
											<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
										</button>
									</div>
									<div class="lp-bank-line">
										Account Name:<br>
										<button type="button" class="lp-copy-inline" data-copy-text="<?php echo esc_attr( $bank['account_name'] ); ?>">
											<span><?php echo esc_html( $bank['account_name'] ); ?></span>
											<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
										</button>
									</div>
									<div class="lp-bank-line">
										Account Number:
										<button type="button" class="lp-copy-inline" data-copy-text="<?php echo esc_attr( $bank['account_no'] ); ?>">
											<span><?php echo esc_html( $bank['account_no'] ); ?></span>
											<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
										</button>
									</div>
									<div class="lp-bank-line">
										Bank Name:
										<button type="button" class="lp-copy-inline" data-copy-text="<?php echo esc_attr( $bank['bank_name'] ); ?>">
											<span><?php echo esc_html( $bank['bank_name'] ); ?></span>
											<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
										</button>
									</div>
									<div class="lp-bank-line">
										IFSC Code:
										<button type="button" class="lp-copy-inline" data-copy-text="<?php echo esc_attr( $bank['ifsc'] ); ?>">
											<span><?php echo esc_html( $bank['ifsc'] ); ?></span>
											<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
										</button>
									</div>
								</div>
							</div>

							<div class="lp-bank-note">
								(Kindly send us a screenshot for your seva entry on <a href="<?php echo esc_url( $meta['whatsapp_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $meta['whatsapp'] ); ?></a>)
							</div>

							<div class="lp-legal-note">
								*80G available as per Income Tax Act 1961 and rules made there under.<br>
								<strong>Tax Exemption Certificate Ref. No.:</strong> <?php echo esc_html( $bank['tax_ref'] ); ?><br>
								*By proceeding , you are agreeing to our <a href="<?php echo esc_url( $meta['terms_url'] ); ?>" target="_blank" rel="noopener">Terms &amp; Conditions</a> &amp; <a href="<?php echo esc_url( $meta['privacy_url'] ); ?>" target="_blank" rel="noopener">Privacy Policy</a>
							</div>

							<div style="font-weight:700;color:var(--lp-primary);font-size:0.95rem;margin-bottom:0.25rem;">Support</div>
							<div class="lp-support-row">
								<span>For more information please contact:</span>
								<a href="<?php echo esc_url( $meta['whatsapp_url'] ); ?>" target="_blank" rel="noopener" class="lp-support-link"><?php echo esc_html( $meta['whatsapp'] ); ?></a>
								<a href="mailto:<?php echo esc_attr( $meta['email'] ); ?>" class="lp-support-link"><?php echo esc_html( $meta['email'] ); ?></a>
							</div>

							<div class="lp-trust-row">
								<span class="lp-pill-green">Tax Benefits &#9432;</span>
								<span class="lp-pill-orange">Assured &#9432;</span>
								<img src="<?php echo esc_url( $imgs['supported_payments'] ); ?>" alt="PhonePe Paytm UPI Mastercard Visa" class="lp-payments-img">
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 9: Daily Cow Care -->
		<section class="lp-care-section">
			<div class="lp-container">
				<h2 id="lp-heading-care" class="lp-care-h2"><?php echo esc_html( $data['daily_care']['heading'] ); ?></h2>
				<p class="lp-care-quote"><?php echo esc_html( $data['daily_care']['quote'] ); ?></p>
				<p class="lp-care-sub"><?php echo esc_html( $data['daily_care']['subtitle'] ); ?></p>
				<img src="<?php echo esc_url( $imgs['prop_1'] ); ?>" alt="" class="lp-filigree" style="max-width:260px;">

				<div class="lp-care-carousel-wrap">
					<button type="button" class="lp-carousel-arrow prev" data-care-nav="prev" aria-label="Previous cow care slide">&lsaquo;</button>
					<div id="lp-care-track" class="lp-care-track">
						<?php foreach ( $data['daily_care']['cards'] as $card ) : ?>
							<div class="lp-care-card">
								<img src="<?php echo esc_url( $card['img'] ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" loading="lazy">
								<div class="lp-care-pill-box">
									<button type="button" class="lp-care-pill-btn">
										<span><?php echo esc_html( $card['title'] ); ?></span>
										<svg class="lp-chev" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
									</button>
									<div class="lp-care-desc"><?php echo esc_html( $card['desc'] ); ?></div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
					<button type="button" class="lp-carousel-arrow next" data-care-nav="next" aria-label="Next cow care slide">&rsaquo;</button>
				</div>
			</div>
		</section>

		<!-- Section 10: Testimonials -->
		<section class="lp-testimonials-section">
			<div class="lp-container">
				<div class="lp-testi-header">
					<div class="lp-testi-title-wrap">
						<span class="lp-thumbs-badge">&#128077;</span>
						<h2 id="lp-heading-testi" class="lp-testi-h2">Testimonials</h2>
					</div>
					<div class="lp-testi-nav">
						<button type="button" class="lp-round-nav-btn" data-testi-nav="prev" aria-label="Previous testimonial">&lsaquo;</button>
						<button type="button" class="lp-round-nav-btn" data-testi-nav="next" aria-label="Next testimonial">&rsaquo;</button>
					</div>
				</div>

				<div id="lp-testi-track" class="lp-testi-track">
					<?php foreach ( $data['testimonials'] as $t ) : ?>
						<article class="lp-testi-card">
							<div>
								<div class="lp-testi-avatar-wrap">
									<img src="<?php echo esc_url( $t['img'] ); ?>" alt="<?php echo esc_attr( $t['name'] ); ?>" class="lp-testi-avatar" loading="lazy">
									<span class="lp-quote-badge">&rdquo;</span>
								</div>
								<p class="lp-testi-quote"><?php echo esc_html( $t['quote'] ); ?></p>
							</div>
							<div>
								<div class="lp-testi-author"><?php echo esc_html( $t['name'] ); ?></div>
								<div class="lp-testi-role"><?php echo esc_html( $t['role'] ); ?></div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- Section 11: Gallery -->
		<section class="lp-gallery-section">
			<div class="lp-container">
				<h2 id="lp-heading-gallery" class="lp-gallery-h2">Gallery</h2>
				<div class="lp-gallery-bar"></div>
				<div class="lp-coverflow">
					<button type="button" class="lp-carousel-arrow prev" data-gallery-nav="prev" aria-label="Previous photo">&lsaquo;</button>
					<?php foreach ( $imgs['gallery'] as $g_idx => $g_src ) : ?>
						<div class="lp-coverflow-item">
							<img src="<?php echo esc_url( $g_src ); ?>" alt="Gaushala Gallery Photo <?php echo esc_attr( $g_idx + 1 ); ?>" loading="lazy">
						</div>
					<?php endforeach; ?>
					<button type="button" class="lp-carousel-arrow next" data-gallery-nav="next" aria-label="Next photo">&rsaquo;</button>
				</div>
				<div class="lp-gallery-dots">
					<?php foreach ( $imgs['gallery'] as $g_idx => $g_src ) : ?>
						<button type="button" class="lp-gallery-dot<?php echo 0 === $g_idx ? ' is-active' : ''; ?>" aria-label="Photo <?php echo esc_attr( $g_idx + 1 ); ?>"></button>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- Section 12: FAQ -->
		<section class="lp-faq-section">
			<div class="lp-container lp-faq-grid">
				<div>
					<div class="lp-faq-title-row">
						<span class="lp-faq-qbadge">?</span>
						<h2 id="lp-heading-faq" class="lp-faq-h2">Frequently Asked Question!</h2>
					</div>
					<p class="lp-faq-intro">Gupt Vrindavan Dham, the largest temple in Rajasthan, is not only a place of worship but a beacon of social service and cultural preservation.</p>
				</div>
				<div>
					<div class="lp-faq-list">
						<?php foreach ( $data['faqs'] as $f_idx => $faq ) : ?>
							<div class="lp-faq-item<?php echo $f_idx >= 5 ? ' is-hidden-faq' : ''; ?>">
								<button type="button" class="lp-faq-trigger">
									<span><?php echo esc_html( $faq['q'] ); ?></span>
									<span class="lp-faq-plus">+</span>
								</button>
								<div class="lp-faq-answer"><?php echo esc_html( $faq['a'] ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
					<div style="text-align:center;margin-top:1.25rem;">
						<button type="button" id="lp-faq-more-btn" class="lp-outline-btn" data-expanded="0">View More</button>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 13: Gaushala Donation Seva SEO Card -->
		<section class="lp-seo-section">
			<div class="lp-container">
				<h2 class="lp-sec-heading-center"><?php echo esc_html( $seo['heading'] ); ?></h2>
				<div class="lp-seo-card">
					<h4><?php echo esc_html( $seo['subheading'] ); ?></h4>
					<div id="lp-seo-body" class="lp-seo-body">
						<p><?php echo esc_html( $seo['intro'] ); ?></p>
						<p><?php echo wp_kses_post( $seo['shloka'] ); ?></p>
						<p><strong><?php echo esc_html( $seo['tagline'] ); ?></strong></p>
						<p><?php echo esc_html( $seo['body_1'] ); ?></p>
						<p><strong><?php echo esc_html( $seo['list_title'] ); ?></strong></p>
						<ul class="lp-seo-list">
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
						<div class="lp-seo-fade"></div>
					</div>
					<button type="button" id="lp-seo-toggle" class="lp-seo-toggle">Read More</button>
				</div>
			</div>
		</section>
	</main>

	<!-- Footer -->
	<footer class="lp-footer">
		<div class="lp-container">
			<a href="<?php echo esc_url( $meta['home_url'] ); ?>">
				<img src="<?php echo esc_url( $imgs['logo'] ); ?>" alt="HKM Jaipur" class="lp-footer-logo">
			</a>
			<div class="lp-socials-row">
				<a href="<?php echo esc_url( $meta['socials']['youtube'] ); ?>" target="_blank" rel="noopener" class="lp-social-btn" aria-label="YouTube">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.2 31.2 0 0 0 0 12a31.2 31.2 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.2 31.2 0 0 0 24 12a31.2 31.2 0 0 0-.5-5.8zM9.6 15.6V8.4L15.8 12l-6.2 3.6z"/></svg>
				</a>
				<a href="<?php echo esc_url( $meta['socials']['instagram'] ); ?>" target="_blank" rel="noopener" class="lp-social-btn" aria-label="Instagram">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
				</a>
				<a href="<?php echo esc_url( $meta['socials']['twitter'] ); ?>" target="_blank" rel="noopener" class="lp-social-btn" aria-label="X Twitter">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
				</a>
				<a href="<?php echo esc_url( $meta['socials']['facebook'] ); ?>" target="_blank" rel="noopener" class="lp-social-btn" aria-label="Facebook">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
				</a>
			</div>
			<div class="lp-footer-bottom">
				<div>&copy;2026 Gupt Vrindavan Dham. All rights Reserved.</div>
				<div class="lp-footer-links">
					<a href="<?php echo esc_url( $meta['account_url'] ); ?>" target="_blank" rel="noopener">Donor Login</a> &nbsp;|&nbsp;
					<a href="<?php echo esc_url( $meta['terms_url'] ); ?>" target="_blank" rel="noopener">Terms of Use</a> &nbsp;|&nbsp;
					<a href="<?php echo esc_url( $meta['privacy_url'] ); ?>" target="_blank" rel="noopener">Privacy Policy</a>
				</div>
			</div>
		</div>
	</footer>

	<!-- Sticky Bottom Bar -->
	<div class="lp-sticky-bar">
		<div class="lp-sticky-inner">
			<span class="lp-sticky-label">Gau Seva</span>
			<a href="#form" class="lp-sticky-cta">Donate Now</a>
		</div>
	</div>

	<!-- Floating Widgets -->
	<div class="lp-floating-widgets">
		<button type="button" id="lp-hindi-btn" class="lp-hindi-btn" aria-label="हिंदी में अनुवाद करें">
			<span>हिंदी</span>
		</button>
		<a href="<?php echo esc_url( $meta['whatsapp_url'] ); ?>" target="_blank" rel="noopener" class="lp-chat-btn" aria-label="Chat with us">
			<img src="<?php echo esc_url( $imgs['chat_icon'] ); ?>" alt="Chat with us">
		</a>
	</div>

	<!-- Contributors Modal -->
	<div id="lp-contrib-modal" class="lp-modal-backdrop" role="dialog" aria-modal="true" aria-label="All Respected Contributors">
		<div class="lp-modal">
			<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
				<h3 style="margin:0;color:var(--lp-primary);">Respected Contributors</h3>
				<button type="button" id="lp-contrib-close" style="background:none;border:none;font-size:1.5rem;line-height:1;">&times;</button>
			</div>
			<div style="display:grid;gap:0.65rem;">
				<?php foreach ( $data['contributors'] as $donor ) : ?>
					<div class="lp-donor-chip" style="min-width:0;justify-content:space-between;">
						<div style="display:flex;align-items:center;gap:0.75rem;">
							<div class="lp-donor-avatar"><?php echo esc_html( strtoupper( substr( $donor['name'], 0, 1 ) ) ); ?></div>
							<div>
								<div class="lp-donor-name" style="max-width:none;"><?php echo esc_html( $donor['name'] ); ?></div>
								<div class="lp-donor-time"><?php echo esc_html( $donor['time'] ); ?></div>
							</div>
						</div>
						<div class="lp-donor-amt"><?php echo esc_html( $donor['amount'] ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<div id="lp-exact-toast" class="lp-toast" role="status" aria-live="polite"></div>
</div>
<?php if ( function_exists( 'wp_footer' ) ) { wp_footer(); } ?>
<?php if ( ! function_exists( 'wp_enqueue_script' ) || defined( 'GAUSHALA_LP_PREVIEW' ) ) : ?>
	<script src="<?php echo esc_url( ( defined( 'GAUSHALA_LP_URL' ) ? GAUSHALA_LP_URL : '' ) . 'assets/js/exact.js' ); ?>"></script>
<?php endif; ?>
</body>
</html>
