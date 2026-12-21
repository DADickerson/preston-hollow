<?php
/**
 * Preston Hollow Community Capital theme.
 */

defined( 'ABSPATH' ) || exit;

define( 'PHCC_VERSION', '1.0.0' );
define( 'PHCC_DIR', get_template_directory() );
define( 'PHCC_URI', get_template_directory_uri() );

require PHCC_DIR . '/inc/setup.php';
require PHCC_DIR . '/inc/helpers.php';
require PHCC_DIR . '/inc/post-types.php';
require PHCC_DIR . '/inc/acf.php';
require PHCC_DIR . '/inc/acf-fields.php';
require PHCC_DIR . '/inc/contact.php';
require PHCC_DIR . '/inc/seed.php';

require get_template_directory() . '/inc/meta-description.php';
