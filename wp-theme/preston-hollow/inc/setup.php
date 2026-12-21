<?php
/**
 * Theme supports, menus, assets, body classes.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_image_size( 'phcc-tile', 1000, 625, true );
	add_image_size( 'phcc-portrait', 600, 900, true );

	register_nav_menus( array(
		'primary' => __( 'Main menu (header and mobile)', 'phcc' ),
		'footer'  => __( 'Footer link columns (top level = column heading)', 'phcc' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'phcc-uikit', phcc_asset( 'css/uikit.min.css' ), array(), PHCC_VERSION );
	wp_enqueue_style( 'phcc-layout', phcc_asset( 'css/layout.css' ), array( 'phcc-uikit' ), PHCC_VERSION );
	wp_enqueue_style( 'phcc-site', phcc_asset( 'css/site.css' ), array( 'phcc-layout' ), PHCC_VERSION );
	wp_enqueue_style( 'phcc-sections', phcc_asset( 'css/sections.css' ), array( 'phcc-site' ), PHCC_VERSION );

	wp_enqueue_script( 'phcc-uikit', phcc_asset( 'js/uikit.min.js' ), array(), PHCC_VERSION, false );
	wp_enqueue_script( 'phcc-uikit-icons', phcc_asset( 'js/uikit-icons.min.js' ), array( 'phcc-uikit' ), PHCC_VERSION, false );
	wp_enqueue_script( 'phcc-site', phcc_asset( 'js/site.js' ), array( 'phcc-uikit' ), PHCC_VERSION, array( 'strategy' => 'defer', 'in_footer' => false ) );
} );

add_action( 'wp_head', function () {
	echo '<meta name="theme-color" content="#143975">' . "\n";
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" type="image/png" href="%s">' . "\n", esc_url( phcc_asset( 'images/favicon.png' ) ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( phcc_asset( 'images/apple-touch-icon.png' ) ) );
}, 5 );

// Meta description: the page's field, else the excerpt.
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || ! is_singular() ) {
		return;
	}
	$desc = phcc_acf_active() ? get_field( 'meta_description' ) : '';
	if ( ! $desc && has_excerpt() ) {
		$desc = get_the_excerpt();
	}
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
	}
}, 2 );

/*
 * The header floats over the photo at the top of a page. Pages that start on white
 * (no Hero or Title Band first) get a solid navy bar so the white logo shows.
 */
add_filter( 'body_class', function ( $classes ) {
	$floats = false;
	if ( is_page() ) {
		$layouts = get_post_meta( get_queried_object_id(), 'sections', true );
		$floats  = is_array( $layouts ) && $layouts && in_array( $layouts[0], array( 'hero', 'title_band' ), true );
		$classes[] = 'page-' . get_post_field( 'post_name', get_queried_object_id() );
	}
	if ( ! $floats ) {
		$classes[] = 'has-solid-header';
	}
	return $classes;
} );

// Pages and investments are built from fields, so they use the classic screen.
add_filter( 'use_block_editor_for_post_type', function ( $use, $post_type ) {
	return in_array( $post_type, array( 'page', 'investment' ), true ) ? false : $use;
}, 10, 2 );

// Search covers pages, stories and investments.
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post_type', array( 'page', 'post', 'investment' ) );
		$query->set( 'posts_per_page', 12 );
	}
} );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
