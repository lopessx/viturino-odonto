<?php
/**
 * Location template part for front page
 *
 * @package viturino-odonto
 */
?>
<section id="localizacao" class="front-location" role="region" aria-labelledby="location-heading">
	<div class="wrap location-wrap">
		<div class="location-info">
			<p class="section-tag"><?php esc_html_e( 'Minha missão', 'viturino-odonto' ); ?></p>
			<h2 id="location-heading"><?php esc_html_e( 'Atendimento humanizado', 'viturino-odonto' ); ?></h2>
			<p>"Cresci vendo pessoas muito próximas com vergonha de sorrir e medo de ir ao dentista. Por isso, transformei a odontologia na minha missão de tornar o atendimento algo leve, seguro e profundamente humanizado. Meu propósito vai além de devolver a função; quero resgatar a autoestima para que cada paciente sinta segurança ao sorrir novamente. É por isso que busco a excelência todos os dias, pois acredito que cada sorriso merece o melhor cuidado possível."</p>
            <p class="text-secondary">- Dra. Eduarda Viturino</p>
		</div>

		<div class="location-visual">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/imagem-pose-1.webp' ); ?>" alt="<?php esc_attr_e( 'Ambiente sofisticado do consultório', 'viturino-odonto' ); ?>">
		</div>
	</div>
</section>
