<?php
/**
 * News story: title and story beside the photo, the investment cards, an optional
 * second block (e.g. a results chart), then more stories.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$story_id = get_the_ID();
	$extra_h  = phcc_acf_active() ? get_field( 'extra_heading' ) : '';
	$extra_t  = phcc_acf_active() ? get_field( 'extra_text' ) : '';
	$extra_i  = phcc_acf_active() ? get_field( 'extra_image' ) : 0;
	?>
	<article class="uk-section uk-section-default">
		<div class="uk-container">
			<div class="uk-flex-middle uk-grid-large" uk-grid>
				<div class="<?php echo has_post_thumbnail() ? 'uk-width-1-2@m' : 'uk-width-2-3@m'; ?>">
					<p class="date story-date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
					<h1 class="uk-text-primary"><?php the_title(); ?></h1>
					<div class="entry-content"><?php the_content(); ?></div>
				</div>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="uk-width-1-2@m uk-flex-first@m">
						<?php the_post_thumbnail( 'large', array( 'loading' => false ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</article>

	<?php echo phcc_investment_cards( phcc_investments() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<?php if ( $extra_h || $extra_t ) : ?>
		<div class="uk-section uk-section-default">
			<div class="uk-container">
				<div class="uk-flex-middle uk-grid-large" uk-grid>
					<div class="<?php echo $extra_i ? 'uk-width-1-2@m' : 'uk-width-2-3@m'; ?>">
						<?php if ( $extra_h ) : ?><h2 class="uk-text-primary uk-h1"><?php echo esc_html( $extra_h ); ?></h2><?php endif; ?>
						<div class="entry-content"><?php echo wp_kses_post( $extra_t ); ?></div>
					</div>
					<?php if ( $extra_i ) : ?>
						<div class="uk-width-1-2@m"><?php echo phcc_img( $extra_i, array(), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php $more = phcc_stories( 4, 0, $story_id ); ?>
	<?php if ( $more ) : ?>
		<div class="uk-section uk-section-default">
			<div class="uk-container">
				<h2 class="uk-text-primary uk-text-center"><?php esc_html_e( 'More News', 'phcc' ); ?></h2>
			</div>
			<?php echo phcc_news_tiles( $more ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p class="uk-text-center uk-padding"><a href="<?php echo esc_url( phcc_page_link( 'news' ) ); ?>" class="uk-button uk-button-primary"><?php esc_html_e( 'All News', 'phcc' ); ?></a></p>
		</div>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
