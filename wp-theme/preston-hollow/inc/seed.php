<?php
/**
 * Tools > Preston Hollow Setup: one click imports the approved static-site content (photos,
 * pages and their sections, team, featured investments, news, menus and Site Settings).
 * Safe to run again: anything that already exists is left alone.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'flush_rewrite_rules' );

add_action( 'admin_menu', function () {
	add_management_page( __( 'Preston Hollow Setup', 'phcc' ), __( 'Preston Hollow Setup', 'phcc' ), 'manage_options', 'phcc-setup', 'phcc_seed_screen' );
} );

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( get_option( 'phcc_seeded' ) || ! current_user_can( 'manage_options' ) || ( $screen && 'tools_page_phcc-setup' === $screen->id ) ) {
		return;
	}
	printf( '<div class="notice notice-info"><p>%s <a href="%s">%s</a></p></div>', esc_html__( 'The Preston Hollow theme is active.', 'phcc' ), esc_url( admin_url( 'tools.php?page=phcc-setup' ) ), esc_html__( 'Import the site content', 'phcc' ) );
} );

function phcc_seed_screen() {
	$report = get_transient( 'phcc_seed_report' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Preston Hollow Setup', 'phcc' ); ?></h1>
		<?php if ( isset( $_GET['phcc_seeded'] ) && $report ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<?php delete_transient( 'phcc_seed_report' ); ?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Import finished.', 'phcc' ); ?></strong></p><ul style="list-style:disc;margin-left:20px">
				<?php foreach ( $report as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?>
			</ul></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Imports the approved Preston Hollow content: photos into the Media Library, the pages with their sections, the team by department, the featured investments, news stories, the main and footer menus, and Site Settings. Home becomes the front page.', 'phcc' ); ?></p>
		<p><?php esc_html_e( 'Anything that already exists with the same name is left alone, so it is safe to run more than once.', 'phcc' ); ?></p>
		<?php if ( ! function_exists( 'update_field' ) ) : ?>
			<div class="notice notice-error inline"><p><?php esc_html_e( 'Activate Advanced Custom Fields PRO first.', 'phcc' ); ?></p></div>
		<?php else : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="phcc_seed">
				<?php wp_nonce_field( 'phcc_seed' ); ?>
				<?php submit_button( get_option( 'phcc_seeded' ) ? __( 'Run the import again', 'phcc' ) : __( 'Import content', 'phcc' ) ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

add_action( 'admin_post_phcc_seed', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'phcc' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'phcc_seed' );
	if ( ! function_exists( 'update_field' ) ) {
		wp_die( esc_html__( 'Advanced Custom Fields PRO must be active.', 'phcc' ) );
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	$report = phcc_seed();
	update_option( 'phcc_seeded', time(), false );
	set_transient( 'phcc_seed_report', $report, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'tools.php?page=phcc-setup&phcc_seeded=1' ) );
	exit;
} );

/* ---------------------------------------------------------------------- Helpers */

/** Imports assets/images/{$file} once; returns the attachment ID. */
function phcc_seed_img( $file, $alt = '' ) {
	static $cache = array();
	if ( isset( $cache[ $file ] ) ) {
		return $cache[ $file ];
	}
	$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_phcc_seed_file', 'meta_value' => $file ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $existing ) {
		return $cache[ $file ] = (int) $existing[0];
	}
	$src = PHCC_DIR . '/assets/images/' . $file;
	if ( ! file_exists( $src ) ) {
		return $cache[ $file ] = 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( basename( $file ) );
	if ( ! $tmp || ! copy( $src, $tmp ) ) {
		return $cache[ $file ] = 0;
	}
	$id = media_handle_sideload( array( 'name' => basename( $file ), 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return $cache[ $file ] = 0;
	}
	update_post_meta( $id, '_phcc_seed_file', $file );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $cache[ $file ] = (int) $id;
}

function phcc_seed_web( $name, $alt = '' ) {
	return phcc_seed_img( 'web/' . $name . '.webp', $alt );
}

/** URL for a seeded page key ("about", "about#careers") or an absolute link as given. */
function phcc_seed_url( $target ) {
	if ( preg_match( '/^(https?:|tel:|mailto:|#)/', $target ) ) {
		return $target;
	}
	$hash   = '';
	$query  = '';
	if ( false !== strpos( $target, '#' ) ) {
		list( $target, $hash ) = explode( '#', $target, 2 );
		$hash                  = '#' . $hash;
	}
	if ( false !== strpos( $target, '?' ) ) {
		list( $target, $query ) = explode( '?', $target, 2 );
	}
	$pages = isset( $GLOBALS['phcc_seed_pages'] ) ? $GLOBALS['phcc_seed_pages'] : array();
	if ( 'home' === $target ) {
		$url = home_url( '/' );
	} else {
		$url = ! empty( $pages[ $target ] ) ? get_permalink( $pages[ $target ] ) : home_url( '/' . $target . '/' );
	}
	if ( $query ) {
		parse_str( $query, $args );
		$url = add_query_arg( $args, $url );
	}
	return $url . $hash;
}

function phcc_seed_link( $target, $title ) {
	$external = (bool) preg_match( '/^https?:/', $target ) && false === strpos( $target, home_url() );
	return array( 'url' => phcc_seed_url( $target ), 'title' => $title, 'target' => $external ? '_blank' : '' );
}

function phcc_seed_find( $post_type, $title ) {
	$found = get_posts( array( 'post_type' => $post_type, 'post_status' => 'any', 'title' => $title, 'numberposts' => 1, 'fields' => 'ids' ) );
	return $found ? (int) $found[0] : 0;
}

function phcc_seed_term( $slug, $name, $taxonomy ) {
	$term = get_term_by( 'slug', $slug, $taxonomy );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$made = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
	return is_wp_error( $made ) ? 0 : (int) $made['term_id'];
}

/* ---------------------------------------------------------------------- Import */

function phcc_seed() {
	$report = array();

	if ( '' === get_option( 'permalink_structure' ) && ! defined( 'PHCC_KEEP_PLAIN_LINKS' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$report[] = 'Permalinks set to "Post name".';
	}
	foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $sample ) {
		$found = get_page_by_path( $sample[0], OBJECT, $sample[1] );
		if ( $found && 'trash' !== $found->post_status ) {
			wp_trash_post( $found->ID );
			$report[] = sprintf( 'Moved the WordPress sample %s to the trash.', $sample[1] );
		}
	}

	// key => [title, slug, order]
	$pages = array(
		'home'      => array( 'Home', 'home', 0 ),
		'about'     => array( 'About', 'about', 1 ),
		'borrowers' => array( 'Borrowers', 'borrowers', 2 ),
		'investors' => array( 'Investors', 'investors', 3 ),
		'impact'    => array( 'Impact', 'impact', 4 ),
		'news'      => array( 'News', 'news', 5 ),
		'connect'   => array( 'Connect', 'connect', 6 ),
		'login'     => array( 'Investor Login', 'login', 7 ),
	);
	$GLOBALS['phcc_seed_pages'] = array();
	$made                       = 0;
	foreach ( $pages as $key => $page ) {
		$found = get_page_by_path( $page[1] );
		if ( $found ) {
			$GLOBALS['phcc_seed_pages'][ $key ] = (int) $found->ID;
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $page[0], 'post_name' => $page[1], 'menu_order' => $page[2] ) );
		if ( $id && ! is_wp_error( $id ) ) {
			$GLOBALS['phcc_seed_pages'][ $key ] = (int) $id;
			$made++;
		}
	}
	$report[] = $made ? sprintf( 'Created %d pages.', $made ) : 'All pages already existed.';

	$report = array_merge( $report, phcc_seed_team(), phcc_seed_posts(), phcc_seed_investments() );

	$filled = 0;
	foreach ( phcc_seed_sections() as $key => $rows ) {
		$id = isset( $GLOBALS['phcc_seed_pages'][ $key ] ) ? $GLOBALS['phcc_seed_pages'][ $key ] : 0;
		if ( $id && ! get_post_meta( $id, 'sections', true ) ) {
			update_field( 'field_phcc_page_sections', $rows, $id );
			$filled++;
		}
	}
	$report[] = $filled ? sprintf( 'Added sections to %d pages.', $filled ) : 'Every page already had sections (left as they were).';

	$descriptions = array(
		'home'      => 'Preston Hollow Community Capital finances projects that strengthen communities across the U.S., backed by $1.4 billion in permanent equity capital.',
		'about'     => 'Meet the Preston Hollow Community Capital team: executive, credit, finance, legal, trading and origination professionals focused on speed, certainty and flexibility.',
		'borrowers' => 'Flexible financing for municipalities, universities, healthcare systems, non-profits and developers, with support from first call to closing and beyond.',
		'investors' => 'Investments in local government, healthcare, education, housing and community infrastructure that aim for strong returns and lasting social benefit.',
		'impact'    => 'Preston Hollow Community Capital supports organizations that enrich the lives of people in underserved communities.',
		'news'      => 'News, closed transactions and stories from Preston Hollow Community Capital.',
		'connect'   => 'Contact Preston Hollow Community Capital about a project, an investment or a career on our team.',
		'login'     => 'Investor login for Preston Hollow Community Capital.',
	);
	foreach ( $descriptions as $key => $desc ) {
		$id = isset( $GLOBALS['phcc_seed_pages'][ $key ] ) ? $GLOBALS['phcc_seed_pages'][ $key ] : 0;
		if ( $id && ! get_post_meta( $id, 'meta_description', true ) ) {
			update_field( 'field_phcc_seo_meta_description', $desc, $id );
		}
	}

	if ( ! empty( $GLOBALS['phcc_seed_pages']['home'] ) && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $GLOBALS['phcc_seed_pages']['home'] );
		$report[] = 'Home is now the front page.';
	}

	if ( ! get_option( 'phcc_options_seeded' ) ) {
		phcc_seed_options();
		update_option( 'phcc_options_seeded', 1, false );
		$report[] = 'Filled in Site Settings (contact details, footer text, social links).';
	}

	$report = array_merge( $report, phcc_seed_menus() );
	flush_rewrite_rules();
	return $report;
}

function phcc_seed_options() {
	$o = 'option';
	update_field( 'field_phcc_opt_address', "Street Address\nCity, ST 00000", $o );
	update_field( 'field_phcc_opt_phone', '(000) 000-0000', $o );
	update_field( 'field_phcc_opt_email', 'info@example.com', $o );
	update_field( 'field_phcc_opt_footer_heading', 'Who We Are', $o );
	update_field( 'field_phcc_opt_footer_about', 'A team dedicated to strengthening communities across the U.S. - with the capital to make it possible.', $o );
	update_field( 'field_phcc_opt_social', array(
		array( 'network' => 'instagram', 'url' => 'https://www.instagram.com/' ),
		array( 'network' => 'facebook', 'url' => 'https://www.facebook.com/' ),
		array( 'network' => 'twitter', 'url' => 'https://x.com/' ),
		array( 'network' => 'youtube', 'url' => 'https://www.youtube.com/' ),
	), $o );
	update_field( 'field_phcc_opt_copyright', 'Preston Hollow Community Capital. All rights reserved.', $o );
	update_field( 'field_phcc_opt_credit', array( 'url' => 'https://dzignz.me', 'title' => 'D-Zignz', 'target' => '_blank' ), $o );
}

/* ---------------------------------------------------------------------- Team */

function phcc_seed_team() {
	$departments = array( 'executive' => 'Executive', 'credit' => 'Credit', 'finance' => 'Finance', 'legal' => 'Legal', 'trading' => 'Trading', 'origination' => 'Origination' );
	$terms       = array();
	foreach ( $departments as $slug => $name ) {
		$terms[ $slug ] = phcc_seed_term( $slug, $name, 'department' );
	}
	$GLOBALS['phcc_seed_departments'] = $terms;

	// [name, title, headshot, department, order]
	$people = array(
		array( 'Jim Thompson', 'Chief Executive Officer', 'about-headshot1', 'executive', 0 ),
		array( 'Ramiro Albarran', 'Managing Director', 'about-headshot2', 'executive', 1 ),
		array( 'Cliff Weiner', 'Managing Director', 'about-headshot3', 'executive', 2 ),
		array( 'Charlie Visconsi', 'Executive, Origination & Structuring', 'about-headshot4', 'executive', 3 ),
		array( 'John Dinan', 'Executive, Legal', 'about-headshot5', 'executive', 4 ),
	);
	foreach ( array( 'credit', 'finance', 'legal', 'trading', 'origination' ) as $dept ) {
		for ( $n = 1; $n <= 3; $n++ ) {
			$people[] = array( sprintf( '%s Team Member %d', $departments[ $dept ], $n ), $departments[ $dept ], '', $dept, $n );
		}
	}

	$made                       = 0;
	$GLOBALS['phcc_seed_execs'] = array();
	foreach ( $people as $person ) {
		$id = phcc_seed_find( 'team_member', $person[0] );
		if ( ! $id ) {
			$id = wp_insert_post( array( 'post_type' => 'team_member', 'post_status' => 'publish', 'post_title' => $person[0], 'menu_order' => $person[4] ) );
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			update_field( 'field_phcc_team_job_title', $person[1], $id );
			wp_set_object_terms( $id, array( $terms[ $person[3] ] ), 'department' );
			if ( $person[2] ) {
				$photo = phcc_seed_web( $person[2], $person[0] );
				if ( $photo ) {
					set_post_thumbnail( $id, $photo );
				}
			}
			$made++;
		}
		if ( 'executive' === $person[3] ) {
			$GLOBALS['phcc_seed_execs'][] = (int) $id;
		}
	}
	return array( $made ? sprintf( 'Added %d team members in 6 departments.', $made ) : 'The team was already there.' );
}

/* ---------------------------------------------------------------------- News */

function phcc_seed_posts() {
	$cat = phcc_seed_term( 'news', 'News', 'category' );
	if ( $cat ) {
		update_option( 'default_category', $cat );
	}

	$placeholder_body = '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad.</p>';

	// [title, excerpt, content, image, days ago, extra block]
	$stories = array(
		array(
			'Roosevelt University Completes Successful Debt Restructuring',
			'Roosevelt University refinanced $195 million of debt, freeing funds to complete its turnaround plan.',
			'<p>Chicago, IL, [DATE] – Roosevelt University, a leading higher education institution dedicated to social justice and to making higher education available to all students who qualify academically, regardless of their background, today announced that it has completed a successful debt restructuring that provides significant relief from debt service obligations and allows the University to reallocate funds towards completion of its turnaround plan.</p><p>The refinancing, which closed in late September, included refunding of $195 million of debt.</p>',
			'story-img2',
			3,
			array( 'extra_heading' => 'By the Numbers', 'extra_text' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim.</p>', 'extra_image' => 'story-graph.png' ),
		),
		array( 'Financing Closes for a New Community Health Center', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.', $placeholder_body, 'photo-news02', 12, null ),
		array( 'Partnership Brings Infrastructure Upgrades to a Growing City', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.', $placeholder_body, 'photo-news03', 24, null ),
		array( 'Senior Living Community Breaks Ground', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.', $placeholder_body, 'photo-news04', 37, null ),
		array( 'Team News: New Managing Director Joins Origination', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.', $placeholder_body, 'photo-news01', 51, null ),
		array( 'Opportunity Zone Project Reaches Completion', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.', $placeholder_body, 'photo-focus03', 66, null ),
	);

	$made                         = 0;
	$GLOBALS['phcc_seed_stories'] = array();
	foreach ( $stories as $story ) {
		$id = phcc_seed_find( 'post', $story[0] );
		if ( ! $id ) {
			$id = wp_insert_post( array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $story[0],
				'post_excerpt'  => $story[1],
				'post_content'  => $story[2],
				'post_date'     => gmdate( 'Y-m-d H:i:s', time() - $story[4] * DAY_IN_SECONDS ),
				'post_category' => $cat ? array( $cat ) : array(),
			) );
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			$photo = phcc_seed_web( $story[3] );
			if ( $photo ) {
				set_post_thumbnail( $id, $photo );
			}
			if ( $story[5] ) {
				update_field( 'field_phcc_post_extra_heading', $story[5]['extra_heading'], $id );
				update_field( 'field_phcc_post_extra_text', $story[5]['extra_text'], $id );
				update_field( 'field_phcc_post_extra_image', phcc_seed_img( $story[5]['extra_image'], 'Chart of debt service before and after the refinancing' ), $id );
			}
			$made++;
		}
		$GLOBALS['phcc_seed_stories'][] = (int) $id;
	}
	return array( $made ? sprintf( 'Added %d news stories.', $made ) : 'The news stories were already there.' );
}

/* ---------------------------------------------------------------------- Investments */

function phcc_seed_investments() {
	$placeholder = '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad.</p>';
	// [name, label, location, headline, content, card photo, page photo, story index]
	$items = array(
		array( 'Roosevelt', 'University', 'Chicago, IL', 'Successful Debt Restructuring', '<p>Roosevelt University, a leading higher education institution dedicated to social justice and to making higher education available to all students who qualify academically, regardless of their background, completed a successful debt restructuring that provides significant relief from debt service obligations and allows the University to reallocate funds towards completion of its turnaround plan. The refinancing, which closed in late September, included refunding of $195 million of debt.</p>', 'photo-borrowers-roosevelt', 'story-img2', 0 ),
		array( 'Richmond', 'University Medical Center', '', 'Headline for the Richmond Financing', $placeholder, 'photo-borrowers-richmond', 'story-img1', null ),
		array( 'Pinecrest', 'Mixed-use Development', '', 'Headline for the Pinecrest Financing', $placeholder, 'photo-borrowers-pinecrest', 'featured-img1', null ),
		array( 'Brooks', 'Opportunity Zone', '', 'Headline for the Brooks Financing', $placeholder, 'photo-borrowers-brooks', 'ali-section', null ),
	);
	$made                             = 0;
	$GLOBALS['phcc_seed_investments'] = array();
	foreach ( $items as $order => $item ) {
		$id = phcc_seed_find( 'investment', $item[0] );
		if ( ! $id ) {
			$id = wp_insert_post( array( 'post_type' => 'investment', 'post_status' => 'publish', 'post_title' => $item[0], 'post_content' => $item[4], 'menu_order' => $order ) );
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			update_field( 'field_phcc_investment_headline', $item[3], $id );
			update_field( 'field_phcc_investment_card_label', $item[1], $id );
			update_field( 'field_phcc_investment_location', $item[2], $id );
			update_field( 'field_phcc_investment_card_image', phcc_seed_web( $item[5], $item[0] . ' ' . $item[1] ), $id );
			$photo = phcc_seed_web( $item[6] );
			if ( $photo ) {
				set_post_thumbnail( $id, $photo );
			}
			if ( null !== $item[7] && ! empty( $GLOBALS['phcc_seed_stories'][ $item[7] ] ) ) {
				update_field( 'field_phcc_investment_story', $GLOBALS['phcc_seed_stories'][ $item[7] ], $id );
			}
			$made++;
		}
		$GLOBALS['phcc_seed_investments'][] = (int) $id;
	}
	return array( $made ? sprintf( 'Added %d featured investments.', $made ) : 'The featured investments were already there.' );
}

/* ---------------------------------------------------------------------- Sections */

function phcc_seed_sections() {
	$hero = function ( $image, $title, $text = '', $align = 'center', $button = null ) {
		return array( 'acf_fc_layout' => 'hero', 'image' => phcc_seed_web( $image ), 'title' => $title, 'text' => $text, 'align' => $align, 'button' => $button, 'button_style' => 'secondary' );
	};
	$intro = function ( $args ) {
		return array_merge( array( 'acf_fc_layout' => 'intro', 'eyebrow' => '', 'statement' => '', 'width' => '5-6', 'centered' => 0, 'lead' => '', 'text' => '', 'button' => null ), $args );
	};
	$band = function ( $image, $title, $anchor = '' ) {
		return array( 'acf_fc_layout' => 'title_band', 'image' => phcc_seed_web( $image ), 'title' => $title, 'anchor' => $anchor );
	};
	$accordion = function ( $heading, $titles ) {
		$items = array();
		foreach ( $titles as $title ) {
			$items[] = array( 'title' => $title, 'image' => phcc_seed_web( 'photo-home01' ), 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut.' );
		}
		return array( 'acf_fc_layout' => 'services_accordion', 'heading' => $heading, 'items' => $items );
	};
	$slider = function ( $heading ) {
		$items = array();
		foreach ( array( 'photo-focus01', 'photo-focus02', 'photo-focus03', 'photo-focus01', 'photo-focus02', 'photo-focus03' ) as $n => $photo ) {
			$items[] = array( 'image' => phcc_seed_web( $photo ), 'title' => 'Title ' . ( $n + 1 ), 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.' );
		}
		return array( 'acf_fc_layout' => 'focus_slider', 'heading' => $heading, 'items' => $items );
	};
	$partners = function ( $heading ) {
		$logos = array( phcc_seed_img( 'partner-logo01.png', 'Partner logo' ), phcc_seed_img( 'partner-logo02.png', 'Partner logo' ), phcc_seed_img( 'partner-logo03.png', 'Partner logo' ) );
		$tabs  = array();
		foreach ( array( 'Municipalities', 'Higher Ed', 'Healthcare', 'Non-Profits' ) as $label ) {
			$tabs[] = array( 'label' => $label, 'logos' => array_filter( $logos ) );
		}
		return array( 'acf_fc_layout' => 'partner_tabs', 'heading' => $heading, 'tabs' => $tabs );
	};
	$cards = array( 'acf_fc_layout' => 'investment_cards', 'investments' => array() );
	$first_investment = ! empty( $GLOBALS['phcc_seed_investments'][0] ) ? get_permalink( $GLOBALS['phcc_seed_investments'][0] ) : phcc_seed_url( 'borrowers' );

	$s = array();

	$s['home'] = array(
		$hero( 'hero-home', 'Only one thing is more solid than our capital. *Our word.*', 'When you work with Preston Hollow Community Capital you will have deeply experienced and committed leaders on your side. We are patient, yet persistent. We do exactly what we say we will do. And we get it done.', 'left' ),
		$intro( array(
			'eyebrow'   => 'Committed to Financing Your _Positive Impact_',
			'statement' => 'We are a team of executive management, origination, structuring, credit, legal, trading and business operations professionals dedicated to strengthening communities across the U.S., like yours.',
			'lead'      => 'Our resources of $1.4 billion in permanent equity capital and over $3 billion in investment capacity make it possible.',
			'button'    => phcc_seed_link( 'about', 'Learn More' ),
		) ),
		$band( 'bg-title', 'Our Core *Services*' ),
		$accordion( '', array( 'Municipal Finance', 'Social Impact Investing', 'Infrastructure Finance' ) ),
		array( 'acf_fc_layout' => 'news_tiles', 'heading' => 'Read About The Difference We’re Making', 'offset' => 0, 'button' => phcc_seed_link( 'news', 'Read More' ) ),
	);

	$faq = array();
	for ( $n = 1; $n <= 6; $n++ ) {
		$faq[] = array( 'question' => 'Frequently asked question ' . $n . '?', 'answer' => 'Lorem ipsum dolor sit amet.' );
	}
	$tabs = array();
	foreach ( (array) $GLOBALS['phcc_seed_departments'] as $term_id ) {
		$tabs[] = array( 'department' => $term_id );
	}
	$s['about'] = array(
		$hero( 'hero-about', 'Speed. Certainty. *Flexibility.*', 'It is what we are about and what we deliver to each and every project.' ),
		$intro( array(
			'eyebrow'   => 'Invested in Making a _Difference_',
			'statement' => 'Our borrowers are focused on solving societal challenges. They want to address local needs and strengthen the communities they serve.',
			'lead'      => 'Even before we work with them, we are invested in financing projects that create measurable, long-term social benefits. We work side by side with local government and nonprofit leaders crafting financing transactions to achieve their objectives. Every project tackles one or more of the United Nations Sustainable Development Goals, and we meet them head on, as well as secure an acceptable financial return to our investors.',
		) ),
		array( 'acf_fc_layout' => 'quote', 'image' => phcc_seed_web( 'about-section-gradient' ), 'quote' => 'The Preston Hollow team is uniquely suited to serve the needs of our clients and shareholders by employing the imagination and ingenuity gained through their decades of experience in the industry.', 'cite' => 'Jim Thompson, Chairman and CEO' ),
		array( 'acf_fc_layout' => 'headshot_slider', 'people' => (array) $GLOBALS['phcc_seed_execs'] ),
		array( 'acf_fc_layout' => 'team_tabs', 'anchor' => 'team', 'tabs' => $tabs ),
		$slider( 'History' ),
		$band( 'bg-title3', '*Join Our Team*', 'careers' ),
		$intro( array(
			'statement' => '{We are always _on the lookout_} for highly accomplished professionals in origination, trading, credit, corporate development and legal.',
			'text'      => '<p>Current Openings: <a href="' . esc_url( phcc_seed_url( 'connect?topic=careers#contact-form' ) ) . '">Asset Manager</a></p>',
			'button'    => phcc_seed_link( 'connect?topic=careers#contact-form', 'Contact' ),
		) ),
		array( 'acf_fc_layout' => 'faq', 'heading' => 'Frequently Asked Questions', 'items' => $faq ),
	);

	$quote = 'We were impressed with Preston Hollow’s commitment to learn about healthcare in North Dakota. We consider them to be a great friend and great partner. They have been engaged even after the completion of the project.';
	$s['borrowers'] = array(
		$hero( 'hero-borrowers', 'Transforming Visions |Into *Reality*' ),
		$intro( array( 'statement' => 'We work closely with you, staying involved throughout the process offering flexible solutions and unmatched support, in order to {create a better _future_} for those you serve.', 'width' => '4-5' ) ),
		$band( 'bg-title', 'Featured *Investments*' ),
		$cards,
		$accordion( 'What We Do', array( 'Invest with Long-Term Social Impact', 'Create Custom Solutions', 'Work Collaboratively with Dealers & Their Customers', 'Pursue Related Investments', 'Trade', 'Thoughtfully Manage Our Investments' ) ),
		$partners( 'Forming Partnerships Across Industries' ),
		$band( 'bg-title2', 'Working with Developers to |Move Projects *Forward*' ),
		$intro( array( 'statement' => 'We pride ourselves on {solving _complex issues_} by identifying financing alternatives that other companies may not be willing or able to extend to their developer partners. We are deeply experienced at navigating public and private collaborations.', 'centered' => 1 ) ),
		array( 'acf_fc_layout' => 'video_testimonials', 'rows' => array(
			array( 'image' => phcc_seed_web( 'video-preview01' ), 'video' => '', 'name' => 'Howard University', 'location' => 'Washington, D.C.', 'quote' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi.', 'cite' => 'Name, Title' ),
			array( 'image' => phcc_seed_web( 'video-preview02' ), 'video' => '', 'name' => 'Missouri Slope', 'location' => 'North Dakota', 'quote' => $quote, 'cite' => 'Reier Thompson, President & CEO' ),
		) ),
		array( 'acf_fc_layout' => 'button_row', 'button' => array( 'url' => $first_investment, 'title' => 'View More', 'target' => '' ) ),
	);

	$s['investors'] = array(
		$hero( 'hero-investors', 'Great Returns For Investors. |Better Communities *For All.*' ),
		$intro( array( 'statement' => 'We are just as dedicated to generating {excellent returns on _investment_} as we are to helping those who need it most.', 'width' => '4-5' ) ),
		$band( 'bg-title', 'Featured *Investments*' ),
		$cards,
		$accordion( 'Core Investing Overview', array( 'Local Government Projects', 'Community-level Infrastructure', 'Healthcare Infrastructure', 'Education Infrastructure', 'Public Private Partnerships', 'Housing (Senior and Workforce Living)' ) ),
		$slider( 'Areas of Focus' ),
	);

	$s['impact'] = array(
		$hero( 'hero-impact', 'Driven by a Bigger *Purpose.*', 'There’s a reason why “Community” is in our name. Our goal is to make them better.' ),
		$intro( array( 'statement' => 'Preston Hollow Community Capital is proud to {support _organizations_} dedicated to enriching the lives of those in underserved communities.', 'width' => '4-5' ) ),
		$partners( '' ),
		$band( 'bg-title3', '*Sustainability*' ),
		$slider( '' ),
	);

	$s['news'] = array(
		$hero( 'hero-about', '*News* & Stories', 'Closed transactions, community milestones and updates from our team.', 'left', phcc_seed_link( 'connect', 'Contact' ) ),
		array( 'acf_fc_layout' => 'news_tiles', 'heading' => 'Read About The Difference We’re Making', 'offset' => 0, 'button' => null ),
		array( 'acf_fc_layout' => 'news_grid', 'offset' => 4, 'per_page' => 6 ),
	);

	$s['connect'] = array(
		$hero( 'hero-investors', 'Let’s *Connect.*', 'Whether you have a project in mind, want to invest, or want to join our team, we would like to hear from you.' ),
		array(
			'acf_fc_layout' => 'contact_form',
			'eyebrow'       => 'How Can We _Help?_',
			'lead'          => 'Send us a note and the right member of our team will get back to you.',
			'topics'        => "borrower | Borrower with a project\ninvestor | Investor\ncareers | Job seeker\nmedia | Member of the media\nother | Other",
			'card_heading'  => 'Headquarters',
			'card_text'     => '<h4>Careers</h4><p>Interested in joining the team? Choose “Job seeker” on the form or see <a href="' . esc_url( phcc_seed_url( 'about#careers' ) ) . '">current openings</a>.</p><h4>Investors</h4><p>Existing investors can sign in through the <a href="' . esc_url( phcc_seed_url( 'login' ) ) . '">investor login</a>.</p>',
		),
	);

	$s['login'] = array(
		$band( 'bg-title2', 'Investor *Login*' ),
		array(
			'acf_fc_layout' => 'login',
			'heading'       => 'Welcome Back',
			'text'          => 'Sign in to view your investment reports and documents.',
			'portal_url'    => '',
			'help'          => '<p>Not an investor yet? <a href="' . esc_url( phcc_seed_url( 'connect?topic=investor#contact-form' ) ) . '">Get in touch</a></p>',
		),
	);

	return $s;
}

/* ---------------------------------------------------------------------- Menus */

function phcc_seed_menus() {
	$main   = array(
		array( 'about', 'About' ),
		array( 'borrowers', 'Borrowers' ),
		array( 'investors', 'Investors' ),
		array( 'impact', 'Impact' ),
		array( 'news', 'News' ),
		array( 'connect', 'Connect' ),
		array( 'login', 'Login' ),
	);
	$first  = ! empty( $GLOBALS['phcc_seed_investments'][0] ) ? get_permalink( $GLOBALS['phcc_seed_investments'][0] ) : phcc_seed_url( 'borrowers' );
	$footer = array(
		array( '#', 'Explore', array(
			array( 'about', 'About' ),
			array( 'borrowers', 'Borrowers' ),
			array( 'investors', 'Investors' ),
			array( 'impact', 'Impact' ),
		) ),
		array( '#', 'Stay Informed', array(
			array( 'news', 'News' ),
			array( $first, 'Featured Investments' ),
			array( phcc_seed_url( 'about#careers' ), 'Careers' ),
			array( 'login', 'Investor Login' ),
		) ),
	);
	return array_filter( array( phcc_seed_menu( 'Main Menu', 'primary', $main ), phcc_seed_menu( 'Footer Columns', 'footer', $footer ) ) );
}

function phcc_seed_menu( $name, $location, $items ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$existing  = wp_get_nav_menu_object( $name );
	if ( $existing ) {
		if ( empty( $locations[ $location ] ) ) {
			$locations[ $location ] = $existing->term_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
		return '';
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return '';
	}
	foreach ( $items as $item ) {
		phcc_seed_menu_item( $menu_id, $item, 0 );
	}
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return sprintf( 'Built the "%s" menu.', $name );
}

function phcc_seed_menu_item( $menu_id, $item, $parent ) {
	$pages = $GLOBALS['phcc_seed_pages'];
	$args  = array( 'menu-item-title' => $item[1], 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent );
	if ( ! empty( $pages[ $item[0] ] ) ) {
		$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $item[0] ] );
	} else {
		$external = (bool) preg_match( '/^https?:/', $item[0] ) && false === strpos( $item[0], home_url() );
		$args    += array( 'menu-item-type' => 'custom', 'menu-item-url' => $item[0], 'menu-item-target' => $external ? '_blank' : '' );
	}
	$id = wp_update_nav_menu_item( $menu_id, 0, $args );
	if ( ! is_wp_error( $id ) && ! empty( $item[2] ) ) {
		foreach ( $item[2] as $child ) {
			phcc_seed_menu_item( $menu_id, $child, $id );
		}
	}
}
