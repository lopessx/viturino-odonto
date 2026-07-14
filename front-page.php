<?php
/**
 * Front Page Template
 *
 * @package viturino-odonto
 */

get_header();
?>

<main id="site-content" role="main">
	<?php get_template_part( 'template-parts/hero' ); ?>
	<?php get_template_part( 'template-parts/services' ); ?>
	<?php get_template_part( 'template-parts/location' ); ?>
	<?php get_template_part( 'template-parts/cta' ); ?>
</main>

<?php
get_footer();
