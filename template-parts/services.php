<?php
/**
 * Services grid template part for front page
 *
 * @package viturino-odonto
 */
?>
<section id="procedimentos" class="front-services" role="region" aria-labelledby="services-heading">
	<div class="wrap">
		<header class="section-header">
			<p class="section-tag"><?php esc_html_e( 'Procedimentos', 'viturino-odonto' ); ?></p>
			<h2 id="services-heading"><?php esc_html_e( 'Tratamentos personalizados para cada detalhe do seu sorriso.', 'viturino-odonto' ); ?></h2>
		</header>

		<div class="services-grid" role="list">
			<article class="service-card" role="listitem">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/clareamento.svg' ); ?>" alt="" aria-hidden="true">
				<h3><?php esc_html_e( 'Clareamento', 'viturino-odonto' ); ?></h3>
			</article>
			<article class="service-card" role="listitem">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/proteses.svg' ); ?>" alt="" aria-hidden="true">
				<h3><?php esc_html_e( 'Prótese', 'viturino-odonto' ); ?></h3>
			</article>
			<article class="service-card" role="listitem">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/facetas.svg' ); ?>" alt="" aria-hidden="true">
				<h3><?php esc_html_e( 'Facetas', 'viturino-odonto' ); ?></h3>
			</article>
			<article class="service-card" role="listitem">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/canal.svg' ); ?>" alt="" aria-hidden="true">
				<h3><?php esc_html_e( 'Tratamento de Canal', 'viturino-odonto' ); ?></h3>
			</article>
			<article class="service-card" role="listitem">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/siso.svg' ); ?>" alt="" aria-hidden="true">
				<h3><?php esc_html_e( 'Extração de sisos', 'viturino-odonto' ); ?></h3>
			</article>
			<article class="service-card" role="listitem">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/gengivoplastia.svg' ); ?>" alt="" aria-hidden="true">
				<h3><?php esc_html_e( 'Gengivoplastia', 'viturino-odonto' ); ?></h3>
			</article>
			<article class="service-card service-card--wide" role="listitem">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/clinica-geral.svg' ); ?>" alt="" aria-hidden="true">
				<h3><?php esc_html_e( 'Clínica Geral', 'viturino-odonto' ); ?></h3>
			</article>
		</div>
	</div>
</section>
