<?php
/**
 * Site header: logo, main menu, search and the phone menu.
 */

defined( 'ABSPATH' ) || exit;

$menu = phcc_menu_tree( 'primary' );
$logo = phcc_opt( 'logo' );
$name = get_bloginfo( 'name' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="uk-hidden-visually skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'phcc' ); ?></a>

<header class="header">
	<div class="uk-container">
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-auto">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-link" rel="home">
					<?php if ( $logo ) : ?>
						<?php echo phcc_img( $logo, array( 'class' => 'logo', 'alt' => $name, 'loading' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php else : ?>
						<img src="<?php echo esc_url( phcc_asset( 'images/logo.png' ) ); ?>" class="logo" alt="<?php echo esc_attr( $name ); ?>" width="596" height="135" />
					<?php endif; ?>
				</a>
			</div>

			<div class="uk-width-expand">
				<?php if ( $menu ) : ?>
					<nav class="uk-navbar-container uk-navbar-transparent uk-visible@m" uk-navbar aria-label="<?php esc_attr_e( 'Main', 'phcc' ); ?>">
						<div class="uk-navbar-right">
							<ul class="uk-navbar-nav">
								<?php foreach ( $menu as $item ) : ?>
									<?php echo phcc_menu_li( $item ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<?php endforeach; ?>
							</ul>
						</div>
					</nav>
					<a href="#offcanvas-nav-primary" class="uk-hidden@m uk-text-contrast menu-toggle" uk-icon="icon: menu; ratio: 1.6" uk-toggle aria-label="<?php esc_attr_e( 'Open menu', 'phcc' ); ?>"></a>
				<?php endif; ?>
			</div>

			<div class="uk-width-auto">
				<a href="#site-search" class="search-toggle" uk-icon="icon: search" uk-toggle aria-label="<?php esc_attr_e( 'Search the site', 'phcc' ); ?>"></a>
			</div>
		</div>
	</div>
</header>

<?php if ( $menu ) : ?>
<div id="offcanvas-nav-primary" uk-offcanvas="overlay: true; flip: true">
	<div class="uk-offcanvas-bar uk-background-dark uk-flex uk-flex-column">
		<button class="uk-offcanvas-close" type="button" uk-close aria-label="<?php esc_attr_e( 'Close menu', 'phcc' ); ?>"></button>
		<ul class="uk-nav uk-nav-primary uk-nav-center uk-margin-auto-vertical">
			<?php foreach ( $menu as $item ) : ?>
				<?php echo phcc_menu_li( $item ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
<?php endif; ?>

<div id="site-search" class="uk-modal-full" uk-modal>
	<div class="uk-modal-dialog uk-flex uk-flex-center uk-flex-middle site-search" uk-height-viewport>
		<button class="uk-modal-close-full" type="button" uk-close aria-label="<?php esc_attr_e( 'Close search', 'phcc' ); ?>"></button>
		<form class="uk-search uk-search-large uk-width-xlarge" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label for="site-search-input" class="uk-hidden-visually"><?php esc_html_e( 'Search', 'phcc' ); ?></label>
			<input id="site-search-input" class="uk-search-input uk-text-center" type="search" name="s" placeholder="<?php esc_attr_e( 'Search...', 'phcc' ); ?>" autocomplete="off">
			<p class="search-results"><small><?php esc_html_e( 'Press Enter to search pages, investments and news.', 'phcc' ); ?></small></p>
		</form>
	</div>
</div>

<main id="main">
