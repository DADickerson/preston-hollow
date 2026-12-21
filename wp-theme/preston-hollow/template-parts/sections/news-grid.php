<?php
/**
 * News grid: older stories as cards, three across, with page links.
 */

defined( 'ABSPATH' ) || exit;

$per_page = max( 3, (int) get_sub_field( 'per_page' ) );
$offset   = max( 0, (int) get_sub_field( 'offset' ) );
$paged    = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$page_url = get_permalink();
$query    = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $per_page,
	'offset'              => $offset + ( $paged - 1 ) * $per_page,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => false,
) );
if ( ! $query->have_posts() ) {
	return;
}
$pages = (int) ceil( max( 0, $query->found_posts - $offset ) / $per_page );
?>
<div class="uk-section uk-section-default uk-padding-remove-top" id="more-news">
	<div class="uk-container">
		<div class="uk-child-width-1-1 uk-child-width-1-3@s uk-grid-medium uk-grid-match news-grid" uk-grid>
			<?php while ( $query->have_posts() ) : $query->the_post(); ?>
				<div>
					<a href="<?php the_permalink(); ?>" class="uk-card uk-card-default uk-display-block news-card">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="uk-cover-container"><canvas width="600" height="380"></canvas><?php the_post_thumbnail( 'phcc-tile', array( 'uk-cover' => '', 'alt' => '' ) ); ?></div>
						<?php endif; ?>
						<div class="uk-card-body">
							<p class="date uk-margin-remove"><?php echo esc_html( phcc_date() ); ?></p>
							<h3 class="uk-h4 uk-text-primary uk-margin-small-top"><?php the_title(); ?></h3>
						</div>
					</a>
				</div>
			<?php endwhile; ?>
		</div>

		<?php if ( $pages > 1 ) : ?>
			<nav class="uk-margin-large-top" aria-label="<?php esc_attr_e( 'More stories', 'phcc' ); ?>">
				<ul class="uk-pagination uk-flex-center">
					<?php for ( $p = 1; $p <= $pages; $p++ ) : ?>
						<li<?php echo $p === $paged ? ' class="uk-active"' : ''; ?>>
							<?php if ( $p === $paged ) : ?>
								<span aria-current="page"><?php echo (int) $p; ?></span>
							<?php else : ?>
								<a href="<?php echo esc_url( ( 1 === $p ? $page_url : add_query_arg( 'paged', $p, $page_url ) ) . '#more-news' ); ?>"><?php echo (int) $p; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</div>
</div>
<?php
wp_reset_postdata();
