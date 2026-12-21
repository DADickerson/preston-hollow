<?php
/**
 * Partner logos by industry: tabs, each with a sliding row of logos.
 */

defined( 'ABSPATH' ) || exit;

$heading = get_sub_field( 'heading' );
$tabs    = array_filter( (array) get_sub_field( 'tabs' ), function ( $tab ) {
	return ! empty( $tab['label'] );
} );
if ( ! $tabs ) {
	return;
}
?>
<div class="uk-section uk-section-default partner-tabs">
	<?php if ( $heading ) : ?>
		<div class="uk-container">
			<h2 class="uk-text-primary uk-text-center"><?php echo esc_html( $heading ); ?></h2>
		</div>
	<?php endif; ?>

	<ul class="uk-subnav uk-flex-center uk-margin-top" uk-switcher="connect: + .partner-switcher">
		<?php foreach ( $tabs as $tab ) : ?>
			<li><a href="#"><?php echo esc_html( $tab['label'] ); ?></a></li>
		<?php endforeach; ?>
	</ul>
	<ul class="uk-switcher uk-margin-large-top partner-switcher">
		<?php foreach ( $tabs as $tab ) : ?>
			<?php
			$logos = array_values( array_filter( (array) $tab['logos'] ) );
			// Short lists are repeated so the slider always has a full row to move.
			$row = $logos;
			while ( $row && count( $row ) < 10 ) {
				$row = array_merge( $row, $logos );
			}
			?>
			<li>
				<?php if ( $row ) : ?>
					<div uk-slider="center: true; autoplay: true; autoplay-interval: 2500">
						<ul class="uk-slider-items uk-child-width-1-5@m uk-child-width-1-2 uk-child-width-1-3@s uk-flex-middle uk-grid-large">
							<?php foreach ( $row as $i => $logo ) : ?>
								<li<?php echo $i >= count( $logos ) ? ' aria-hidden="true"' : ''; ?>><?php echo phcc_img( $logo, array( 'class' => 'partner-logo' ), 'medium' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
