<?php


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GAUSHALA_LP_VERSION', '1.0.0' );
define( 'GAUSHALA_LP_DIR', plugin_dir_path( __FILE__ ) );
define( 'GAUSHALA_LP_URL', plugin_dir_url( __FILE__ ) );

require_once GAUSHALA_LP_DIR . 'includes/data.php';

/**
 * Map of custom WordPress Page Templates registered by this plugin.
 */
function gaushala_lp_get_templates() {
	return array(
		'gaushala-exact'    => array(
			'label' => __( 'Gaushala Landing — Exact Replica', 'gaushala-landing-pages' ),
			'file'  => GAUSHALA_LP_DIR . 'templates/template-exact.php',
		),
		'gaushala-creative' => array(
			'label' => __( 'Gaushala Landing — Creative Premium', 'gaushala-landing-pages' ),
			'file'  => GAUSHALA_LP_DIR . 'templates/template-creative.php',
		),
	);
}

/**
 * Register templates in the WordPress Page Attributes -> Template dropdown.
 */
function gaushala_lp_register_page_templates( $templates ) {
	foreach ( gaushala_lp_get_templates() as $slug => $info ) {
		$templates[ $slug ] = $info['label'];
	}
	return $templates;
}
add_filter( 'theme_page_templates', 'gaushala_lp_register_page_templates' );

/**
 * Load our standalone landing page template when assigned to the current page.
 */
function gaushala_lp_load_page_template( $template ) {
	if ( is_page() ) {
		$assigned  = get_page_template_slug( get_queried_object_id() );
		$templates = gaushala_lp_get_templates();
		if ( $assigned && isset( $templates[ $assigned ] ) && file_exists( $templates[ $assigned ]['file'] ) ) {
			return $templates[ $assigned ]['file'];
		}
	}
	return $template;
}
add_filter( 'template_include', 'gaushala_lp_load_page_template', 99 );

/**
 * Enqueue template-specific CSS & JS only when one of our landing templates is active.
 */
function gaushala_lp_enqueue_assets() {
	if ( ! is_page() ) {
		return;
	}

	$assigned = get_page_template_slug( get_queried_object_id() );
	if ( 'gaushala-exact' === $assigned ) {
		wp_enqueue_style( 'gaushala-lp-exact', GAUSHALA_LP_URL . 'assets/css/exact.css', array(), GAUSHALA_LP_VERSION );
		wp_enqueue_script( 'gaushala-lp-exact', GAUSHALA_LP_URL . 'assets/js/exact.js', array(), GAUSHALA_LP_VERSION, true );
		wp_localize_script(
			'gaushala-lp-exact',
			'gaushalaLpAjax',
			array(
				'url'   => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'gaushala_lp_pledge_nonce' ),
			)
		);
	} elseif ( 'gaushala-creative' === $assigned ) {
		wp_enqueue_style( 'gaushala-lp-creative', GAUSHALA_LP_URL . 'assets/css/creative.css', array(), GAUSHALA_LP_VERSION );
		wp_enqueue_script( 'gaushala-lp-creative', GAUSHALA_LP_URL . 'assets/js/creative.js', array(), GAUSHALA_LP_VERSION, true );
		wp_localize_script(
			'gaushala-lp-creative',
			'gaushalaLpAjax',
			array(
				'url'   => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'gaushala_lp_pledge_nonce' ),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'gaushala_lp_enqueue_assets', 99 );

/**
 * Register a Custom Post Type in WP Admin to store submitted Seva pledges.
 */
function gaushala_lp_register_pledge_cpt() {
	register_post_type(
		'gaushala_pledge',
		array(
			'labels'       => array(
				'name'          => __( 'Gaushala Pledges', 'gaushala-landing-pages' ),
				'singular_name' => __( 'Gaushala Pledge', 'gaushala-landing-pages' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-heart',
			'supports'     => array( 'title', 'custom-fields' ),
			'capabilities' => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'gaushala_lp_register_pledge_cpt' );

/**
 * Handle AJAX Seva pledge submissions from either landing page.
 */
function gaushala_lp_handle_pledge_submission() {
	check_ajax_referer( 'gaushala_lp_pledge_nonce', 'nonce' );

	$full_name    = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$country_code = isset( $_POST['country_code'] ) ? sanitize_text_field( wp_unslash( $_POST['country_code'] ) ) : '+91';
	$whatsapp     = isset( $_POST['whatsapp'] ) ? sanitize_text_field( wp_unslash( $_POST['whatsapp'] ) ) : '';
	$seva_name    = isset( $_POST['seva_name'] ) ? sanitize_text_field( wp_unslash( $_POST['seva_name'] ) ) : 'General Gau Seva';
	$amount       = isset( $_POST['amount'] ) ? absint( wp_unslash( $_POST['amount'] ) ) : 0;
	$pincode      = isset( $_POST['pincode'] ) ? sanitize_text_field( wp_unslash( $_POST['pincode'] ) ) : '';
	$birthday     = ! empty( $_POST['birthday_sankalp'] ) ? 'Yes' : 'No';
	$template     = isset( $_POST['template'] ) ? sanitize_text_field( wp_unslash( $_POST['template'] ) ) : 'exact';

	if ( empty( $full_name ) || empty( $whatsapp ) || $amount <= 0 ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in your name, WhatsApp number, and a valid amount.', 'gaushala-landing-pages' ) ), 400 );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'gaushala_pledge',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s — ₹%d (%s)', $full_name, $amount, $seva_name ? $seva_name : 'Gau Seva' ),
		)
	);

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error( array( 'message' => __( 'Could not record pledge.', 'gaushala-landing-pages' ) ), 500 );
	}

	update_post_meta( $post_id, '_gaushala_seva_name', $seva_name );
	update_post_meta( $post_id, '_gaushala_amount', $amount );
	update_post_meta( $post_id, '_gaushala_whatsapp', trim( $country_code . ' ' . $whatsapp ) );
	update_post_meta( $post_id, '_gaushala_pincode', $pincode );
	update_post_meta( $post_id, '_gaushala_birthday_sankalp', $birthday );
	update_post_meta( $post_id, '_gaushala_template', $template );

	wp_send_json_success(
		array(
			'id'      => $post_id,
			'message' => __( 'Seva pledge recorded successfully.', 'gaushala-landing-pages' ),
		)
	);
}
add_action( 'wp_ajax_gaushala_lp_submit_pledge', 'gaushala_lp_handle_pledge_submission' );
add_action( 'wp_ajax_nopriv_gaushala_lp_submit_pledge', 'gaushala_lp_handle_pledge_submission' );

/**
 * Auto-create both landing pages on plugin activation if they do not exist yet.
 */
function gaushala_lp_activate_plugin() {
	$pages = array(
		array(
			'slug'     => 'gau-seva-exact',
			'title'    => 'Gau Seva — Same-to-Same',
			'template' => 'gaushala-exact',
		),
		array(
			'slug'     => 'gau-seva-creative',
			'title'    => 'Gau Seva — Creative Premium',
			'template' => 'gaushala-creative',
		),
	);

	foreach ( $pages as $p ) {
		$existing = get_page_by_path( $p['slug'] );
		if ( ! $existing ) {
			$page_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $p['title'],
					'post_name'    => $p['slug'],
					'post_content' => '',
				)
			);
			if ( $page_id && ! is_wp_error( $page_id ) ) {
				update_post_meta( $page_id, '_wp_page_template', $p['template'] );
			}
		}
	}
}
register_activation_hook( __FILE__, 'gaushala_lp_activate_plugin' );

/**
 * Add quick links on the Plugins list row for convenience.
 */
function gaushala_lp_plugin_action_links( $links ) {
	$exact_page    = get_page_by_path( 'gau-seva-exact' );
	$creative_page = get_page_by_path( 'gau-seva-creative' );
	$extra         = array();

	if ( $exact_page ) {
		$extra[] = '<a href="' . esc_url( get_permalink( $exact_page->ID ) ) . '" target="_blank">View Exact Page</a>';
	}
	if ( $creative_page ) {
		$extra[] = '<a href="' . esc_url( get_permalink( $creative_page->ID ) ) . '" target="_blank">View Creative Page</a>';
	}

	return array_merge( $extra, $links );
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'gaushala_lp_plugin_action_links' );
