<?php
/**
 * Output helpers shared by the templates.
 */

defined( 'ABSPATH' ) || exit;

function phcc_acf_active() {
	return function_exists( 'get_field' );
}

/** A Site Settings value. */
function phcc_opt( $name, $default = '' ) {
	if ( ! phcc_acf_active() ) {
		return $default;
	}
	$value = get_field( $name, 'option' );
	return ( null === $value || '' === $value || false === $value || array() === $value ) ? $default : $value;
}

function phcc_asset( $path ) {
	return PHCC_URI . '/assets/' . ltrim( $path, '/' );
}

function phcc_img_id( $id ) {
	return is_array( $id ) ? (int) ( isset( $id['ID'] ) ? $id['ID'] : 0 ) : (int) $id;
}

/** <img> for an attachment ID. Lazy unless 'loading' => false. */
function phcc_img( $id, $attrs = array(), $size = 'full' ) {
	$id = phcc_img_id( $id );
	if ( ! $id ) {
		return '';
	}
	$attrs = array_filter( array_merge( array( 'loading' => 'lazy' ), $attrs ), function ( $v ) {
		return false !== $v && null !== $v;
	} );
	return wp_get_attachment_image( $id, $size, false, $attrs );
}

function phcc_img_url( $id, $size = 'full' ) {
	$id = phcc_img_id( $id );
	return $id ? (string) wp_get_attachment_image_url( $id, $size ) : '';
}

/** style="background-image:url(...)" for an attachment, or ''. */
function phcc_bg( $id, $size = 'full' ) {
	$url = phcc_img_url( $id, $size );
	return $url ? ' style="background-image:url(\'' . esc_url( $url ) . '\');"' : '';
}

function phcc_link_attrs( $link ) {
	return ! empty( $link['target'] ) ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"' : '';
}

/** <a> for an ACF link array. */
function phcc_link( $link, $class = 'uk-button uk-button-primary', $fallback = '' ) {
	if ( empty( $link['url'] ) ) {
		return '';
	}
	$title = ! empty( $link['title'] ) ? $link['title'] : ( $fallback ? $fallback : __( 'Learn More', 'phcc' ) );
	return sprintf( '<a href="%s" class="%s"%s>%s</a>', esc_url( $link['url'] ), esc_attr( $class ), phcc_link_attrs( $link ), esc_html( $title ) );
}

function phcc_anchor_attr( $anchor ) {
	$anchor = sanitize_title( (string) $anchor );
	return $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';
}

function phcc_page_link( $path ) {
	$page = get_page_by_path( $path );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
}

function phcc_phone_href( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );
	if ( 10 === strlen( $digits ) ) {
		$digits = '1' . $digits;
	}
	return 'tel:+' . $digits;
}

/**
 * Escapes a heading and applies the design's marks:
 *   *word*   gold underline        _word_  serif italic
 *   {words}  highlight panel       |       line break on desktop only
 */
function phcc_marks( $text ) {
	$out = esc_html( (string) $text );
	$out = preg_replace( '/\{(.+?)\}/s', '<span class="highlight">$1</span>', $out );
	$out = preg_replace( '/\*(.+?)\*/s', '<span class="underline">$1</span>', $out );
	$out = preg_replace( '/(?<![\w])_(.+?)_(?![\w])/s', '<em>$1</em>', $out );
	return str_replace( '|', '<br class="br-desk" />', $out );
}

/** Instructions shown under heading fields that accept marks. */
function phcc_marks_help() {
	return 'Marks: *word* = gold underline, _word_ = italic, {words} = highlight panel, | = line break (desktop).';
}

/** Top-level menu items with ->children and ->is_current. */
function phcc_menu_tree( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] );
	if ( ! $items ) {
		return array();
	}
	$current = (int) get_queried_object_id();
	if ( is_singular( 'post' ) || is_category() || is_tag() ) {
		$news    = get_page_by_path( 'news' );
		$current = $news ? (int) $news->ID : $current;
	}
	$tree = array();
	foreach ( $items as $item ) {
		$item->is_current = 'post_type' === $item->type && $current && (int) $item->object_id === $current;
		$item->children   = array();
		if ( ! $item->menu_item_parent ) {
			$tree[ $item->ID ] = $item;
		}
	}
	foreach ( $items as $item ) {
		if ( $item->menu_item_parent && isset( $tree[ $item->menu_item_parent ] ) ) {
			$tree[ $item->menu_item_parent ]->children[] = $item;
		}
	}
	return $tree;
}

/** <li><a></a></li> for a menu item; the current page gets uk-active. */
function phcc_menu_li( $item ) {
	return sprintf(
		'<li%s><a href="%s"%s%s>%s</a></li>',
		$item->is_current ? ' class="uk-active"' : '',
		esc_url( $item->url ),
		$item->target ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '',
		$item->is_current ? ' aria-current="page"' : '',
		esc_html( $item->title )
	);
}

/** Renders the page's flexible-content sections. Returns false when there are none. */
function phcc_render_sections( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! phcc_acf_active() || ! have_rows( 'sections', $post_id ) ) {
		return false;
	}
	while ( have_rows( 'sections', $post_id ) ) {
		the_row();
		get_template_part( 'template-parts/sections/' . str_replace( '_', '-', get_row_layout() ) );
	}
	return true;
}

/* ----------------------------------------------------------------------
 * Team, investments, news
 * ---------------------------------------------------------------------- */

/** Team members in a department (term ID), by Order then name. */
function phcc_team( $term_id = 0 ) {
	$args = array(
		'post_type'      => 'team_member',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	);
	if ( $term_id ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'department', 'terms' => (int) $term_id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	return get_posts( $args );
}

function phcc_job_title( $post ) {
	return (string) get_post_meta( is_object( $post ) ? $post->ID : $post, 'job_title', true );
}

/** Investments chosen in a field, or all of them by Order. */
function phcc_investments( $ids = array(), $exclude = 0 ) {
	$args = array(
		'post_type'      => 'investment',
		'post_status'    => 'publish',
		'posts_per_page' => 8,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'post__not_in'   => $exclude ? array( (int) $exclude ) : array(),
	);
	if ( $ids ) {
		$args['post__in'] = array_map( 'intval', (array) $ids );
		$args['orderby']  = 'post__in';
	}
	return get_posts( $args );
}

/** Latest published stories. */
function phcc_stories( $count = 4, $offset = 0, $exclude = 0 ) {
	return get_posts( array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'numberposts'         => $count,
		'offset'              => $offset,
		'post__not_in'        => $exclude ? array( (int) $exclude ) : array(),
		'ignore_sticky_posts' => true,
	) );
}

/** The design's short date, 03/14/26. */
function phcc_date( $post = null ) {
	return get_the_date( 'm/d/y', $post );
}

/** The four-tile news mosaic (wide, narrow / narrow, wide). */
function phcc_news_tiles( $posts ) {
	if ( ! $posts ) {
		return '';
	}
	$cols   = array( 'uk-width-3-5@m', 'uk-width-expand@m', 'uk-width-2-5@m', 'uk-width-expand@m' );
	$inner  = array( 'uk-width-3-5@m', 'uk-width-4-5@m', 'uk-width-4-5@m', 'uk-width-3-5@m' );
	$canvas = array( 720, 480, 480, 720 );
	$out    = '<div class="uk-grid-collapse uk-margin-large" uk-grid>';
	foreach ( array_values( $posts ) as $i => $post ) {
		$k     = $i % 4;
		$image = get_post_thumbnail_id( $post );
		$out  .= '<div class="' . $cols[ $k ] . '"><div class="uk-cover-container news-tile">';
		$out  .= '<canvas width="' . $canvas[ $k ] . '" height="450"></canvas>';
		$out  .= $image ? phcc_img( $image, array( 'uk-cover' => '', 'alt' => '' ), 'phcc-tile' ) : '<div class="uk-position-cover uk-background-primary"></div>';
		$out  .= '<div class="uk-position-bottom uk-overlay uk-overlay-gradient uk-padding"><div class="' . $inner[ $k ] . '">';
		$out  .= '<div class="date">' . esc_html( phcc_date( $post ) ) . '</div>';
		$out  .= '<h3 class="uk-text-large uk-margin-remove tile-title">' . esc_html( get_the_title( $post ) ) . '</h3>';
		$out  .= '</div></div>';
		$out  .= '<a href="' . esc_url( get_permalink( $post ) ) . '" class="uk-position-cover tile-link"><span class="uk-hidden-visually">' . esc_html( get_the_title( $post ) ) . '</span></a>';
		$out  .= '</div></div>';
	}
	return $out . '</div>';
}

/** The row of tall investment cards. */
function phcc_investment_cards( $posts ) {
	if ( ! $posts ) {
		return '';
	}
	$out = '<div class="uk-child-width-expand@m uk-child-width-1-2 uk-grid-collapse investment-cards" uk-grid>';
	foreach ( $posts as $post ) {
		$image = get_post_meta( $post->ID, 'card_image', true );
		$image = $image ? $image : get_post_thumbnail_id( $post );
		$out  .= '<div><div class="uk-cover-container overlay-multiply"' . phcc_bg( $image, 'phcc-portrait' ) . '>';
		$out  .= '<canvas width="400" height="600"></canvas>';
		$out  .= '<div class="uk-position-center uk-text-center uk-text-contrast">';
		$out  .= '<h2 class="uk-margin-remove">' . esc_html( get_the_title( $post ) ) . '</h2>';
		$label = get_post_meta( $post->ID, 'card_label', true );
		$out  .= $label ? '<p class="uk-text-uppercase uk-margin-remove s2 font8">' . esc_html( $label ) . '</p>' : '';
		$out  .= '<hr /></div>';
		$out  .= '<a href="' . esc_url( get_permalink( $post ) ) . '" class="uk-position-cover tile-link"><span class="uk-hidden-visually">' . esc_html( get_the_title( $post ) ) . '</span></a>';
		$out  .= '</div></div>';
	}
	return $out . '</div>';
}
