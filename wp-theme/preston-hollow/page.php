<?php
/**
 * Pages: the Sections built in the editor. A page without sections shows its title and text.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	if ( ! phcc_render_sections() ) :
		?>
		<div class="uk-section uk-section-default">
			<div class="uk-container-narrow">
				<h1 class="uk-text-primary"><?php the_title(); ?></h1>
				<div class="entry-content"><?php the_content(); ?></div>
			</div>
		</div>
		<?php
	endif;
endwhile;

get_footer();
