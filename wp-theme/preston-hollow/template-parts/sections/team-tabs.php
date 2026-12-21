<?php
/**
 * Team tabs: one tab per department, filled from Team members in that department.
 */

defined( 'ABSPATH' ) || exit;

$tabs = array();
foreach ( (array) get_sub_field( 'tabs' ) as $row ) {
	$term = ! empty( $row['department'] ) ? get_term( (int) $row['department'], 'department' ) : null;
	if ( $term && ! is_wp_error( $term ) ) {
		$tabs[] = array( 'term' => $term, 'people' => phcc_team( $term->term_id ) );
	}
}
if ( ! $tabs ) {
	return;
}
$anchor = get_sub_field( 'anchor' );
?>
<div class="uk-section uk-section-large uk-section-default"<?php echo phcc_anchor_attr( $anchor ? $anchor : 'team' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<ul class="uk-subnav uk-flex-center uk-margin-top" uk-switcher="connect: + .team-switcher">
		<?php foreach ( $tabs as $tab ) : ?>
			<li><a href="#"><?php echo esc_html( strtoupper( $tab['term']->name ) ); ?></a></li>
		<?php endforeach; ?>
	</ul>
	<ul class="uk-switcher uk-container uk-margin-large-top team-switcher">
		<?php foreach ( $tabs as $tab ) : ?>
			<li>
				<?php if ( $tab['people'] ) : ?>
					<div class="uk-child-width-1-2 uk-child-width-1-3@s uk-child-width-1-5@l uk-flex-center uk-grid-medium" uk-grid>
						<?php foreach ( $tab['people'] as $person ) : ?>
							<?php $linkedin = get_post_meta( $person->ID, 'linkedin', true ); ?>
							<div>
								<div class="team-card">
									<?php if ( has_post_thumbnail( $person ) ) : ?>
										<div class="team-photo"><?php echo get_the_post_thumbnail( $person, 'phcc-portrait', array( 'alt' => get_the_title( $person ) ) ); ?></div>
									<?php else : ?>
										<div class="team-photo team-photo-empty"><span uk-icon="icon: user; ratio: 2.5"></span></div>
									<?php endif; ?>
									<h3 class="uk-text-primary uk-margin-small-top uk-margin-remove-bottom"><?php echo esc_html( get_the_title( $person ) ); ?></h3>
									<p class="uk-text-uppercase s2 font7 uk-margin-remove"><?php echo esc_html( phcc_job_title( $person ) ); ?></p>
									<?php if ( $linkedin ) : ?>
										<a class="team-linkedin" href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener" uk-icon="linkedin" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: name */ __( '%s on LinkedIn', 'phcc' ), get_the_title( $person ) ) ); ?>"></a>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<p class="uk-text-center"><?php esc_html_e( 'Team members for this department are coming soon.', 'phcc' ); ?></p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
