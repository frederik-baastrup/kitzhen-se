<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="site-footer">
	<div class="wrap">
		<div class="foot">
			<div class="foot__about">
				<img src="<?php echo esc_url( playform_asset( 'logo-white.svg' ) ); ?>" alt="<?php echo esc_attr( playform_site( 'name' ) ); ?>" width="144" height="21">
				<p>Vi samlar <?php echo esc_html( playform_site( 'niche' ) ); ?> från butikerna vi samarbetar med på ett ställe, så att du lätt hittar rätt i hela sortimentet.</p>
				<span><?php echo esc_html( playform_site( 'email' ) ); ?></span>
			</div>
			<div class="foot__col">
				<span class="foot__title">Kategorier</span>
				<?php foreach ( array_slice( playform_menu(), 0, 7 ) as $item ) : ?>
					<a href="<?php echo esc_url( playform_category_url( $item['slug'] ) ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
			<div class="foot__col">
				<span class="foot__title">Populärt</span>
				<?php foreach ( playform_footer_popular() as [ $label, $slug ] ) : ?>
					<a href="<?php echo esc_url( playform_category_url( $slug ) ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</div>
			<div class="foot__col">
				<span class="foot__title">Kunskap</span>
				<a href="<?php echo esc_url( playform_guide_url() ); ?>">Köpguider</a>
				<a href="<?php echo esc_url( playform_campaign_url( 'black-friday' ) ); ?>">Black Friday</a>
				<?php if ( function_exists( 'playform_gift_hub' ) && ( $pf_gh = playform_gift_hub( 'jul' ) ) ) : ?><a href="<?php echo esc_url( playform_gift_url( $pf_gh ) ); ?>"><?php echo esc_html( playform_gift_occasions()['jul']['eyebrow'] ); ?></a><?php endif; ?>
				<a href="<?php echo esc_url( home_url( '/guider/' ) ); ?>">Tips &amp; guider</a>
			</div>
			<div class="foot__col">
				<span class="foot__title">Om <?php echo esc_html( playform_site( 'name' ) ); ?></span>
				<a href="<?php echo esc_url( playform_about_url() ); ?>"><?php echo esc_html( playform_about_title() ); ?></a>
				<a href="<?php echo esc_url( playform_how_url() ); ?>"><?php echo esc_html( playform_how_title() ); ?></a>
				<a href="<?php echo esc_url( playform_method_url() ); ?>">Så väljer vi produkter</a>
				<a href="<?php echo esc_url( home_url( '/vara-butiker/' ) ); ?>">Våra butiker</a>
				<a href="<?php echo esc_url( home_url( '/sa-tjanar-vi-pengar/' ) ); ?>">Så tjänar vi pengar</a>
				<a href="<?php echo esc_url( home_url( '/integritetspolicy/' ) ); ?>">Integritetspolicy</a>
				<a href="<?php echo esc_url( home_url( '/cookies/' ) ); ?>">Cookies</a>
			</div>
		</div>
		<div class="foot__bottom">
			<span><?php echo esc_html( playform_site( 'domain' ) ); ?> innehåller annonser. Om du klickar vidare och handlar hos någon av våra partner kan vi få provision. Det kostar inte dig något extra. Priser och lagerstatus kan ha ändrats sedan den senaste uppdateringen.</span>
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( playform_site( 'domain' ) . ' · ' . playform_site( 'company' ) . ' · CVR (DK) ' . playform_site( 'cvr' ) ); ?> · <button type="button" class="foot__link" data-cc-open>Cookieinställningar</button></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
