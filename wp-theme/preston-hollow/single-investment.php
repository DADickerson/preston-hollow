<?php
/**
 * Featured investment: name and summary beside the photo, then the other investments.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$story    = phcc_acf_active() ? (int) get_field( 'story' ) : 0;
	$label    = phcc_acf_active() ? get_field( 'card_label' ) : '';
	$location = phcc_acf_active() ? get_field( 'location' ) : '';
	$headline = phcc_acf_active() ? get_field( 'headline' ) : '';
	?>
	<article class="uk-section uk-section-default">
		<div class="uk-container">
			<div class="uk-flex-middle uk-grid-large" uk-grid>
				<div class="uk-width-1-2@m">
					<?php if ( $label || $location ) : ?>
						<p class="uk-text-uppercase s2 font7 uk-margin-remove investment-meta"><?php echo esc_html( implode( ' · ', array_filter( array( get_the_title() . ' ' . $label, $location ) ) ) ); ?></p>
					<?php endif; ?>
					<h1 class="uk-text-primary"><?php echo esc_html( $headline ? $headline : get_the_title() ); ?></h1>
					<div class="entry-content"><?php the_content(); ?></div>
					<?php if ( $story && 'publish' === get_post_status( $story ) ) : ?>
						<p class="uk-text-left"><a href="<?php echo esc_url( get_permalink( $story ) ); ?>" class="uk-button uk-button-primary"><?php esc_html_e( 'Read More', 'phcc' ); ?></a></p>
					<?php endif; ?>
				</div>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="uk-width-1-2@m uk-flex-first@m"><?php the_post_thumbnail( 'large', array( 'loading' => false ) ); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</article>

	<?php $others = phcc_investments( array(), get_the_ID() ); ?>
	<?php if ( $others ) : ?>
		<div class="uk-container"><h2 class="uk-text-primary uk-text-center"><?php esc_html_e( 'More Featured Investments', 'phcc' ); ?></h2></div>
		<div class="uk-margin-medium-top"><?php echo phcc_investment_cards( $others ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<div class="uk-section uk-section-small"></div>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
