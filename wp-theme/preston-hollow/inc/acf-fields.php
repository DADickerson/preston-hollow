<?php
/**
 * ACF field groups, registered in PHP so they travel with the theme.
 * Keys come from names: field_{group}_{parent}_{name}, e.g. field_phcc_page_sections.
 * inc/seed.php relies on this.
 */

defined( 'ABSPATH' ) || exit;

function phcc_f( $type, $name, $label, $extra = array() ) {
	return array_merge( array( 'type' => $type, 'name' => $name, 'label' => $label ), $extra );
}
function phcc_f_image( $name = 'image', $label = 'Photo', $extra = array() ) {
	return phcc_f( 'image', $name, $label, array_merge( array( 'return_format' => 'id', 'preview_size' => 'medium' ), $extra ) );
}
function phcc_f_link( $name = 'button', $label = 'Button', $extra = array() ) {
	return phcc_f( 'link', $name, $label, array_merge( array( 'return_format' => 'array' ), $extra ) );
}
function phcc_f_text( $name = 'text', $label = 'Text', $rows = 3, $extra = array() ) {
	return phcc_f( 'textarea', $name, $label, array_merge( array( 'rows' => $rows, 'new_lines' => '' ), $extra ) );
}
function phcc_f_marked( $name, $label, $rows = 2 ) {
	return phcc_f_text( $name, $label, $rows, array( 'instructions' => phcc_marks_help() ) );
}
function phcc_f_editor( $name = 'text', $label = 'Text' ) {
	return phcc_f( 'wysiwyg', $name, $label, array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ) );
}
function phcc_f_heading( $name = 'heading', $label = 'Heading' ) {
	return phcc_f( 'text', $name, $label );
}
function phcc_f_anchor() {
	return phcc_f( 'text', 'anchor', 'Anchor', array( 'instructions' => 'Optional. Lets links jump here, e.g. "careers" for /about/#careers.', 'wrapper' => array( 'width' => 30 ) ) );
}

function phcc_acf_keyify( array $fields, $prefix ) {
	foreach ( $fields as $i => $field ) {
		$fields[ $i ]['key'] = 'field_' . $prefix . '_' . $field['name'];
		if ( ! empty( $field['sub_fields'] ) ) {
			$fields[ $i ]['sub_fields'] = phcc_acf_keyify( $field['sub_fields'], $prefix . '_' . $field['name'] );
		}
		if ( ! empty( $field['layouts'] ) ) {
			$layouts = array();
			foreach ( $field['layouts'] as $name => $layout ) {
				$key                  = 'layout_' . $prefix . '_' . $field['name'] . '_' . $name;
				$layout['key']        = $key;
				$layout['name']       = $name;
				$layout['display']    = isset( $layout['display'] ) ? $layout['display'] : 'block';
				$layout['sub_fields'] = phcc_acf_keyify( isset( $layout['sub_fields'] ) ? $layout['sub_fields'] : array(), $prefix . '_' . $field['name'] . '_' . $name );
				$layouts[ $key ]      = $layout;
			}
			$fields[ $i ]['layouts'] = $layouts;
		}
	}
	return $fields;
}

function phcc_add_group( $key, $title, $fields, $location, $extra = array() ) {
	acf_add_local_field_group( array_merge( array(
		'key'      => 'group_' . $key,
		'title'    => $title,
		'fields'   => phcc_acf_keyify( $fields, $key ),
		'location' => $location,
	), $extra ) );
}

function phcc_section_layouts() {
	$items = function ( $name, $label, $sub_fields, $button = 'Add Item' ) {
		return phcc_f( 'repeater', $name, $label, array( 'layout' => 'block', 'button_label' => $button, 'sub_fields' => $sub_fields ) );
	};
	return array(
		'hero'               => array(
			'label'      => 'Hero (photo with title)',
			'sub_fields' => array(
				phcc_f_image( 'image', 'Photo', array( 'wrapper' => array( 'width' => 30 ) ) ),
				phcc_f_marked( 'title', 'Title' ),
				phcc_f_text( 'text', 'Text', 3 ),
				phcc_f( 'select', 'align', 'Alignment', array( 'choices' => array( 'left' => 'Left', 'center' => 'Centered' ), 'default_value' => 'center', 'wrapper' => array( 'width' => 33 ) ) ),
				phcc_f_link( 'button', 'Button (optional)', array( 'wrapper' => array( 'width' => 33 ) ) ),
				phcc_f( 'select', 'button_style', 'Button colour', array( 'choices' => array( 'secondary' => 'Gold', 'primary' => 'Navy' ), 'default_value' => 'secondary', 'wrapper' => array( 'width' => 33 ) ) ),
			),
		),
		'intro'              => array(
			'label'      => 'Intro Statement (patterned background)',
			'sub_fields' => array(
				phcc_f_marked( 'eyebrow', 'Highlighted heading (optional)', 1 ),
				phcc_f_marked( 'statement', 'Statement', 4 ),
				phcc_f( 'select', 'width', 'Statement width', array( 'choices' => array( '5-6' => 'Wide', '4-5' => 'Medium' ), 'default_value' => '5-6', 'wrapper' => array( 'width' => 33 ) ) ),
				phcc_f( 'true_false', 'centered', 'Center the statement', array( 'ui' => 1, 'wrapper' => array( 'width' => 33 ) ) ),
				phcc_f_text( 'lead', 'Lead paragraph (optional)', 3 ),
				phcc_f_editor( 'text', 'More text (optional)' ),
				phcc_f_link( 'button', 'Button (optional)' ),
			),
		),
		'title_band'         => array(
			'label'      => 'Title Band (photo strip with a big heading)',
			'sub_fields' => array(
				phcc_f_image( 'image', 'Photo', array( 'wrapper' => array( 'width' => 30 ) ) ),
				phcc_f_marked( 'title', 'Title', 1 ),
				phcc_f_anchor(),
			),
		),
		'services_accordion' => array(
			'label'      => 'Services Accordion',
			'sub_fields' => array(
				phcc_f_heading( 'heading', 'Heading (optional)' ),
				$items( 'items', 'Rows', array(
					phcc_f( 'text', 'title', 'Title' ),
					phcc_f_image( 'image', 'Photo', array( 'wrapper' => array( 'width' => 30 ) ) ),
					phcc_f_text( 'text', 'Text', 4, array( 'wrapper' => array( 'width' => 70 ) ) ),
				), 'Add Row' ),
			),
		),
		'news_tiles'         => array(
			'label'      => 'News Tiles (four latest stories)',
			'sub_fields' => array(
				phcc_f_heading(),
				phcc_f( 'number', 'offset', 'Skip the newest', array( 'default_value' => 0, 'min' => 0, 'instructions' => 'Usually 0.', 'wrapper' => array( 'width' => 30 ) ) ),
				phcc_f_link( 'button', 'Button (optional)', array( 'wrapper' => array( 'width' => 70 ) ) ),
			),
		),
		'news_grid'          => array(
			'label'      => 'News Grid (older stories, with pages)',
			'sub_fields' => array(
				phcc_f( 'number', 'offset', 'Start after', array( 'default_value' => 4, 'min' => 0, 'instructions' => 'Stories already shown in News Tiles above.', 'wrapper' => array( 'width' => 50 ) ) ),
				phcc_f( 'number', 'per_page', 'Stories per page', array( 'default_value' => 6, 'min' => 3, 'wrapper' => array( 'width' => 50 ) ) ),
			),
		),
		'quote'              => array(
			'label'      => 'Quote Block',
			'sub_fields' => array(
				phcc_f_image( 'image', 'Background', array( 'wrapper' => array( 'width' => 30 ) ) ),
				phcc_f_text( 'quote', 'Quote', 4, array( 'wrapper' => array( 'width' => 70 ) ) ),
				phcc_f( 'text', 'cite', 'Name and title' ),
			),
		),
		'headshot_slider'    => array(
			'label'      => 'Headshot Slider',
			'sub_fields' => array(
				phcc_f( 'relationship', 'people', 'People', array( 'post_type' => array( 'team_member' ), 'filters' => array( 'search', 'taxonomy' ), 'return_format' => 'id', 'instructions' => 'Leadership shown as tall photos. Edit names, titles and headshots under Team.' ) ),
			),
		),
		'team_tabs'          => array(
			'label'      => 'Team Tabs (one tab per department)',
			'sub_fields' => array(
				phcc_f_anchor(),
				$items( 'tabs', 'Tabs', array(
					phcc_f( 'taxonomy', 'department', 'Department', array( 'taxonomy' => 'department', 'field_type' => 'select', 'return_format' => 'id', 'add_term' => 0, 'save_terms' => 0, 'load_terms' => 0 ) ),
				), 'Add Tab' ),
			),
		),
		'focus_slider'       => array(
			'label'      => 'Photo Slider (Areas of Focus / History)',
			'sub_fields' => array(
				phcc_f_heading( 'heading', 'Heading (optional)' ),
				$items( 'items', 'Slides', array(
					phcc_f_image( 'image', 'Photo', array( 'wrapper' => array( 'width' => 30 ) ) ),
					phcc_f( 'text', 'title', 'Title', array( 'wrapper' => array( 'width' => 70 ) ) ),
					phcc_f_text( 'text', 'Text', 2 ),
				), 'Add Slide' ),
			),
		),
		'faq'                => array(
			'label'      => 'FAQ',
			'sub_fields' => array(
				phcc_f_heading(),
				$items( 'items', 'Questions', array(
					phcc_f( 'text', 'question', 'Question' ),
					phcc_f_text( 'answer', 'Answer', 3 ),
				), 'Add Question' ),
			),
		),
		'investment_cards'   => array(
			'label'      => 'Featured Investment Cards',
			'sub_fields' => array(
				phcc_f( 'relationship', 'investments', 'Investments', array( 'post_type' => array( 'investment' ), 'filters' => array( 'search' ), 'return_format' => 'id', 'max' => 6, 'instructions' => 'Leave empty to show every investment in its Order.' ) ),
			),
		),
		'partner_tabs'       => array(
			'label'      => 'Partner Logo Tabs',
			'sub_fields' => array(
				phcc_f_heading( 'heading', 'Heading (optional)' ),
				$items( 'tabs', 'Tabs', array(
					phcc_f( 'text', 'label', 'Tab label', array( 'wrapper' => array( 'width' => 30 ) ) ),
					phcc_f( 'gallery', 'logos', 'Logos', array( 'return_format' => 'id', 'preview_size' => 'thumbnail', 'wrapper' => array( 'width' => 70 ) ) ),
				), 'Add Tab' ),
			),
		),
		'video_testimonials' => array(
			'label'      => 'Video Testimonials',
			'sub_fields' => array(
				$items( 'rows', 'Rows', array(
					phcc_f_image( 'image', 'Video preview', array( 'wrapper' => array( 'width' => 30 ) ) ),
					phcc_f( 'url', 'video', 'Video embed link', array( 'instructions' => 'e.g. https://www.youtube.com/embed/VIDEO_ID?autoplay=1. Empty shows "Video coming soon".', 'wrapper' => array( 'width' => 70 ) ) ),
					phcc_f( 'text', 'name', 'Client', array( 'wrapper' => array( 'width' => 50 ) ) ),
					phcc_f( 'text', 'location', 'Location', array( 'wrapper' => array( 'width' => 50 ) ) ),
					phcc_f_text( 'quote', 'Quote', 3 ),
					phcc_f( 'text', 'cite', 'Name and title' ),
				), 'Add Row' ),
			),
		),
		'button_row'         => array(
			'label'      => 'Button',
			'sub_fields' => array( phcc_f_link( 'button', 'Button' ) ),
		),
		'contact_form'       => array(
			'label'      => 'Contact Form',
			'sub_fields' => array(
				phcc_f_marked( 'eyebrow', 'Heading', 1 ),
				phcc_f_text( 'lead', 'Lead', 2 ),
				phcc_f_text( 'topics', '"I am a..." choices', 5, array( 'instructions' => 'One per line as value | label. Links like /connect/?topic=careers pre-select a choice.' ) ),
				phcc_f( 'text', 'card_heading', 'Contact card heading', array( 'default_value' => 'Headquarters' ) ),
				phcc_f_editor( 'card_text', 'Contact card notes (below the address from Site Settings)' ),
			),
		),
		'login'              => array(
			'label'      => 'Investor Login',
			'sub_fields' => array(
				phcc_f_heading(),
				phcc_f_text( 'text', 'Text', 2 ),
				phcc_f( 'url', 'portal_url', 'Investor portal sign-in address', array( 'instructions' => 'Where the form sends the email and password. Leave empty until the portal exists: the form then only shows a notice.' ) ),
				phcc_f_editor( 'help', 'Note under the form' ),
			),
		),
	);
}

add_action( 'acf/include_fields', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	phcc_add_group( 'phcc_page', 'Page Sections', array(
		phcc_f( 'flexible_content', 'sections', 'Sections', array(
			'button_label' => 'Add Section',
			'instructions' => 'Build the page from sections, top to bottom. Pages that start with a Hero or Title Band get the see-through header.',
			'layouts'      => phcc_section_layouts(),
		) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ) ), array( 'hide_on_screen' => array( 'the_content' ), 'menu_order' => 0 ) );

	phcc_add_group( 'phcc_seo', 'Search Engines', array(
		phcc_f_text( 'meta_description', 'Meta description', 2, array( 'instructions' => 'About 150 characters, shown by Google under the page title.', 'maxlength' => 300 ) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ) ), array( 'position' => 'side', 'menu_order' => 10 ) );

	phcc_add_group( 'phcc_team', 'Team Member', array(
		phcc_f( 'text', 'job_title', 'Title', array( 'instructions' => 'e.g. Managing Director' ) ),
		phcc_f( 'url', 'linkedin', 'LinkedIn profile (optional)' ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'team_member' ) ) ), array( 'position' => 'acf_after_title' ) );

	phcc_add_group( 'phcc_investment', 'Investment Card', array(
		phcc_f( 'text', 'headline', 'Page headline', array( 'instructions' => 'Big heading on the investment page, e.g. Successful Debt Restructuring. Empty = the name.' ) ),
		phcc_f( 'text', 'card_label', 'Card label', array( 'instructions' => 'Small caps line under the name, e.g. University Medical Center.', 'wrapper' => array( 'width' => 50 ) ) ),
		phcc_f( 'text', 'location', 'Location (optional)', array( 'wrapper' => array( 'width' => 50 ) ) ),
		phcc_f_image( 'card_image', 'Card photo (tall)', array( 'instructions' => 'Falls back to the page photo.', 'wrapper' => array( 'width' => 50 ) ) ),
		phcc_f( 'post_object', 'story', 'Related news story', array( 'post_type' => array( 'post' ), 'return_format' => 'id', 'allow_null' => 1, 'instructions' => 'Adds a "Read More" button to the story.', 'wrapper' => array( 'width' => 50 ) ) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'investment' ) ) ), array( 'position' => 'acf_after_title' ) );

	phcc_add_group( 'phcc_post', 'Story: Second Block (optional)', array(
		phcc_f_heading( 'extra_heading', 'Heading' ),
		phcc_f_editor( 'extra_text', 'Text' ),
		phcc_f_image( 'extra_image', 'Chart or photo', array( 'instructions' => 'Shown beside the text, e.g. a results chart.' ) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ) ) );

	phcc_add_group( 'phcc_opt', 'Site Settings', array(
		phcc_f( 'tab', 'tab_brand', 'Logos' ),
		phcc_f_image( 'logo', 'Header logo (white)', array( 'wrapper' => array( 'width' => 50 ) ) ),
		phcc_f_image( 'footer_logo', 'Footer logo', array( 'wrapper' => array( 'width' => 50 ) ) ),
		phcc_f( 'tab', 'tab_contact', 'Contact' ),
		phcc_f_text( 'address', 'Address', 2, array( 'new_lines' => 'br' ) ),
		phcc_f( 'text', 'phone', 'Phone', array( 'wrapper' => array( 'width' => 50 ) ) ),
		phcc_f( 'email', 'email', 'Email', array( 'wrapper' => array( 'width' => 50 ) ) ),
		phcc_f( 'email', 'form_recipient', 'Contact form messages go to', array( 'instructions' => 'Empty = the site admin email.' ) ),
		phcc_f( 'tab', 'tab_footer', 'Footer' ),
		phcc_f_heading( 'footer_heading', 'First column heading' ),
		phcc_f_text( 'footer_about', 'First column text', 3 ),
		phcc_f( 'repeater', 'social', 'Social links', array(
			'layout'       => 'table',
			'button_label' => 'Add Link',
			'sub_fields'   => array(
				phcc_f( 'select', 'network', 'Network', array( 'choices' => array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'twitter' => 'X / Twitter', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube' ) ) ),
				phcc_f( 'url', 'url', 'Address' ),
			),
		) ),
		phcc_f( 'text', 'copyright', 'Copyright line', array( 'instructions' => 'The year is added in front.' ) ),
		phcc_f_link( 'credit', 'Site credit' ),
	), array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'phcc-settings' ) ) ) );
} );
