<?php
/**
 * ACF: Site Settings page and a notice when ACF PRO is missing.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'acf/init', function () {
	if ( function_exists( 'acf_add_options_page' ) ) {
		acf_add_options_page( array(
			'page_title' => __( 'Site Settings', 'phcc' ),
			'menu_title' => __( 'Site Settings', 'phcc' ),
			'menu_slug'  => 'phcc-settings',
			'capability' => 'edit_theme_options',
			'icon_url'   => 'dashicons-admin-site-alt3',
			'position'   => 59,
		) );
	}
} );

add_action( 'admin_notices', function () {
	if ( ! phcc_acf_active() && current_user_can( 'activate_plugins' ) ) {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'The Preston Hollow theme needs Advanced Custom Fields PRO. Install and activate it to edit page sections.', 'phcc' ) . '</p></div>';
	}
} );
