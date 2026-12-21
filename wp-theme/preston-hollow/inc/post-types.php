<?php
/**
 * Team members (with departments) and featured investments.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'team_member', array(
		'labels'          => array(
			'name'               => __( 'Team', 'phcc' ),
			'singular_name'      => __( 'Team Member', 'phcc' ),
			'add_new_item'       => __( 'Add Team Member', 'phcc' ),
			'edit_item'          => __( 'Edit Team Member', 'phcc' ),
			'all_items'          => __( 'All Team Members', 'phcc' ),
			'search_items'       => __( 'Search Team', 'phcc' ),
			'not_found'          => __( 'No team members found.', 'phcc' ),
			'featured_image'     => __( 'Headshot', 'phcc' ),
			'set_featured_image' => __( 'Set headshot', 'phcc' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_rest'    => true,
		'menu_position'   => 21,
		'menu_icon'       => 'dashicons-groups',
		'supports'        => array( 'title', 'thumbnail', 'page-attributes' ),
	) );

	register_taxonomy( 'department', 'team_member', array(
		'labels'            => array(
			'name'          => __( 'Departments', 'phcc' ),
			'singular_name' => __( 'Department', 'phcc' ),
			'add_new_item'  => __( 'Add Department', 'phcc' ),
		),
		'public'            => false,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
	) );

	register_post_type( 'investment', array(
		'labels'        => array(
			'name'               => __( 'Investments', 'phcc' ),
			'singular_name'      => __( 'Investment', 'phcc' ),
			'add_new_item'       => __( 'Add Featured Investment', 'phcc' ),
			'edit_item'          => __( 'Edit Investment', 'phcc' ),
			'all_items'          => __( 'All Investments', 'phcc' ),
			'not_found'          => __( 'No investments found.', 'phcc' ),
			'featured_image'     => __( 'Page photo', 'phcc' ),
			'set_featured_image' => __( 'Set page photo', 'phcc' ),
		),
		'public'        => true,
		'show_in_rest'  => true,
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'investments' ),
		'menu_position' => 22,
		'menu_icon'     => 'dashicons-building',
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
	) );
} );

add_filter( 'enter_title_here', function ( $text, $post ) {
	if ( 'team_member' === $post->post_type ) {
		return __( 'Full name', 'phcc' );
	}
	return 'investment' === $post->post_type ? __( 'Card name, e.g. Roosevelt', 'phcc' ) : $text;
}, 10, 2 );

// Team list: headshot and title columns.
add_filter( 'manage_team_member_posts_columns', function ( $cols ) {
	return array_slice( $cols, 0, 1, true ) + array( 'phcc_photo' => __( 'Photo', 'phcc' ) ) + array_slice( $cols, 1, 1, true ) + array( 'phcc_title' => __( 'Title', 'phcc' ) ) + array_slice( $cols, 2, null, true );
} );
add_action( 'manage_team_member_posts_custom_column', function ( $col, $id ) {
	if ( 'phcc_photo' === $col ) {
		echo get_the_post_thumbnail( $id, array( 48, 48 ), array( 'style' => 'width:48px;height:48px;object-fit:cover;border-radius:4px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	} elseif ( 'phcc_title' === $col ) {
		echo esc_html( phcc_job_title( $id ) );
	}
}, 10, 2 );
