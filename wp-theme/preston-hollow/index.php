<?php
/**
 * Search results, archives and "not found".
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_search() ) {
	/* translators: %s: search words */
	$heading = sprintf( __( 'Results for “%s”', 'phcc' ), get_search_query() );
} elseif ( is_404() ) {
	$heading = __( 'Page not found', 'phcc' );
} elseif ( is_archive() ) {
	$heading = wp_strip_all_tags( get_the_archive_title() );
} else {
	$heading = __( 'News', 'phcc' );
}
$types = array( 'post' => __( 'News', 'phcc' ), 'page' => __( 'Page', 'phcc' ), 'investment' => __( 'Investment', 'phcc' ) );
?>
<div class="uk-section uk-section-default uk-background-cover" style="background-image:url('<?php echo esc_url( phcc_asset( 'images/web/bg-pattern.webp' ) ); ?>');">
	<div class="uk-container-narrow">
		<h1 class="uk-text-primary"><?php echo esc_html( $heading ); ?></h1>

		<form class="uk-margin-medium-bottom search-again" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="uk-form-label uk-display-block" for="search-again"><?php echo esc_html( is_404() ? __( 'Try a search', 'phcc' ) : __( 'Search again', 'phcc' ) ); ?></label>
			<div class="uk-flex">
				<input class="uk-input" id="search-again" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
				<button class="uk-button uk-button-primary" type="submit"><?php esc_html_e( 'Search', 'phcc' ); ?></button>
			</div>
		</form>

		<?php if ( ! is_404() && have_posts() ) : ?>
			<ul class="uk-list uk-list-divider search-list">
				<?php while ( have_posts() ) : the_post(); ?>
					<li>
						<p class="uk-text-uppercase s2 font7 uk-margin-remove"><?php echo esc_html( isset( $types[ get_post_type() ] ) ? $types[ get_post_type() ] : '' ); ?><?php echo 'post' === get_post_type() ? ' · ' . esc_html( phcc_date() ) : ''; ?></p>
						<h2 class="uk-h3 uk-margin-small"><a class="uk-text-primary" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php if ( has_excerpt() || 'post' === get_post_type() ) : ?><p class="uk-margin-remove"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p><?php endif; ?>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php elseif ( is_404() ) : ?>
			<p class="uk-text-large"><?php esc_html_e( 'The page you were looking for has moved or no longer exists.', 'phcc' ); ?></p>
			<p><a class="uk-button uk-button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'phcc' ); ?></a></p>
		<?php else : ?>
			<p class="uk-text-large"><?php esc_html_e( 'Nothing matched. Try another word, or send us a message.', 'phcc' ); ?></p>
			<p><a class="uk-button uk-button-primary" href="<?php echo esc_url( phcc_page_link( 'connect' ) ); ?>"><?php esc_html_e( 'Connect', 'phcc' ); ?></a></p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
