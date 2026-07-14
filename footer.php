<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package viturino-odonto
 */

?>
	</main><!-- #primary -->

	<footer id="colophon" class="site-footer">
		<div class="site-footer__inner">
			<div class="site-footer__brand">
				<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<img class="site-brand__image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/submarca.webp' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="50" height="50">
				</a>
			</div>

			<div class="site-footer__social">
				<a class="social-media-icons" href="https://www.instagram.com/draeduardaviturino" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/instagram.svg' ); ?>" alt="Instagram">
				</a>
				<a class="social-media-icons" href="https://wa.me/558193031720" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/whatsapp.svg' ); ?>" alt="WhatsApp">
				</a>
			</div>

			<div class="flex-row">
				<p class="text-white"><?php echo esc_html( sprintf( __( '© %d %s. Todos os direitos reservados.', 'viturino-odonto' ), date_i18n( 'Y' ), get_bloginfo( 'name' ) ) ); ?></p>
			</div>
		</div>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
