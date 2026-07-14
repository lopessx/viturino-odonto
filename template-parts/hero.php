<?php
/**
 * Hero template part for front page
 *
 * @package viturino-odonto
 */
?>
<section class="site-hero" role="region" aria-labelledby="hero-title">
	<div class="wrap hero-wrap">
		<div class="hero-content">
			<p class="hero-subtitle"><?php esc_html_e( 'Odontologia Estética e Reabilitadora', 'viturino-odonto' ); ?></p>
			<h1 id="hero-title" class="hero-title"><?php echo wp_kses_post( get_theme_mod( 'viturino_hero_title', esc_html__( 'Excelência clínica e estética para o seu sorriso mais radiante.', 'viturino-odonto' ) ) ); ?></h1>
			<p class="hero-description"><?php echo wp_kses_post( get_theme_mod( 'viturino_hero_text', esc_html__( 'A Dra. Eduarda Viturino oferece tratamentos personalizados para realçar sua beleza natural e saúde bucal.', 'viturino-odonto' ) ) ); ?></p>
			<div class="hero-actions" role="group" aria-label="Ações principais">
				<a class="button button--primary" href="https://wa.me/558193031720" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Agende sua consulta', 'viturino-odonto' ); ?></a>
				<a class="button button--ghost" href="#procedimentos"><?php esc_html_e( 'Ver procedimentos', 'viturino-odonto' ); ?></a>
			</div>
		</div>

		<div class="hero-media">
			<div class="hero-image">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/imagem-sorrindo.webp' ); ?>" alt="<?php esc_attr_e( 'Dra. Eduarda Viturino em consultório', 'viturino-odonto' ); ?>">
			</div>
            <!--
			<div class="hero-badge">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/stars.svg' ); ?>" alt="" aria-hidden="true">
				<div>
					<strong>500+</strong>
					<span><?php esc_html_e( 'Sorrisos transformados', 'viturino-odonto' ); ?></span>
				</div>
			</div>
-->
		</div>
	</div>
</section>
