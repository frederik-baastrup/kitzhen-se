<?php
/**
 * Produktside.
 */
defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$product = wc_get_product( get_the_ID() );
	if ( ! $product ) {
		continue;
	}
	$id       = $product->get_id();
	$d        = playform_card_data( $product );
	$offers   = class_exists( '\Playform\Feeds\Frontend' ) ? \Playform\Feeds\Frontend::offers( $id ) : [];
	$history  = class_exists( '\Playform\Feeds\Frontend' ) ? \Playform\Feeds\Frontend::history( $id, 90 ) : [];
	$attrs    = (array) get_post_meta( $id, '_pf_attributes', true );
	$cat_slug = (string) get_post_meta( $id, '_pf_category', true );
	$cat_term = $cat_slug ? get_term_by( 'slug', $cat_slug, 'product_cat' ) : null;
	// Den mest præcise kategori, produktet ligger i (fx Kettlebells frem for Vægte & kettlebells).
	foreach ( (array) wp_get_post_terms( get_the_ID(), 'product_cat' ) as $pt ) {
		if ( $pt instanceof WP_Term && ( ! $cat_term || count( get_ancestors( $pt->term_id, 'product_cat', 'taxonomy' ) ) > count( get_ancestors( $cat_term->term_id, 'product_cat', 'taxonomy' ) ) ) ) {
			$cat_term = $pt;
		}
	}
	$best     = $offers[0] ?? null;
	$shops_n  = count( array_unique( array_column( $offers, 'shop' ) ) );
	$restock  = (string) get_post_meta( $id, '_pf_restock_date', true );
	$text     = trim( get_the_content() );
	$feed_txt = (string) get_post_meta( $id, '_pf_feed_description', true );
	$ean      = (string) get_post_meta( $id, '_pf_ean', true );

	$facts = [];
	if ( ! empty( $attrs['max_speed'] ) ) {
		$facts[] = 'Upp till ' . rtrim( rtrim( number_format( (float) $attrs['max_speed'], 1, ',', '' ), '0' ), ',' ) . ' km/t';
	}
	if ( ! empty( $attrs['max_weight'] ) ) {
		$facts[] = 'Max ' . (int) $attrs['max_weight'] . ' kg maxvikt för användare';
	}
	if ( ! empty( $attrs['weight_kg'] ) ) {
		$facts[] = rtrim( rtrim( number_format( (float) $attrs['weight_kg'], 1, ',', '' ), '0' ), ',' ) . ' kg';
	}
	if ( ! empty( $attrs['foldable'] ) ) {
		$facts[] = 'Hopfällbar';
	}
	if ( ! empty( $attrs['incline'] ) ) {
		$facts[] = 'Med incline';
	}

	$crumbs = [ [ 'Startsida', home_url( '/' ) ] ];
	if ( $cat_term ) {
		foreach ( array_reverse( get_ancestors( $cat_term->term_id, 'product_cat', 'taxonomy' ) ) as $aid ) {
			$a = get_term( $aid, 'product_cat' );
			if ( $a instanceof WP_Term ) {
				$crumbs[] = [ $a->name, get_term_link( $a ) ];
			}
		}
		$crumbs[] = [ $cat_term->name, get_term_link( $cat_term ) ];
	}
	$crumbs[] = [ $product->get_name(), '' ];

	if ( $best && ! $best['in_stock'] && $restock ) {
		$stock_txt = 'Väntas i lager ' . wp_date( 'j F', strtotime( $restock ) );
	} elseif ( $best && $best['in_stock'] ) {
		$stock_txt = 'I lager hos ' . $best['shop'];
	} else {
		$stock_txt = 'Ej i lager just nu';
	}
	?>
	<section class="wrap pd-top">
		<?php playform_breadcrumbs( $crumbs ); ?>
		<div class="pd">
			<div class="pd__media">
				<?php if ( $d['image'] ) : ?>
					<img src="<?php echo esc_url( $d['image'] ); ?>" alt="<?php echo esc_attr( $d['name'] ); ?>" fetchpriority="high">
				<?php else : ?>
					<span class="pcard__ph"><?php echo playform_icon( 'product', 160, 1 ); // phpcs:ignore ?></span>
				<?php endif; ?>
				<span class="pcard__badges">
					<?php $pct = playform_save_pct( (float) $d['price'], (float) $d['was'] ); ?>
					<?php if ( $d['sale'] ) : ?><span class="badge badge--sale"><?php echo $pct ? esc_html( '−' . $pct . ' % hos ' . $d['shop'] ) : 'Erbjudande hos ' . esc_html( $d['shop'] ); ?></span><?php endif; ?>
					<?php if ( $d['foldable'] ) : ?><span class="badge">Hopfällbar</span><?php endif; ?>
				</span>
			</div>

			<div class="pd__info">
				<div class="pd__head">
					<?php if ( $d['brand'] ) : ?><span class="pd__brand"><?php echo esc_html( $d['brand'] ); ?></span><?php endif; ?>
					<h1><?php echo esc_html( $d['name'] ); ?></h1>
					<?php if ( $facts ) : ?>
						<ul class="pd__chips">
							<?php foreach ( $facts as $f ) : ?><li><?php echo esc_html( $f ); ?></li><?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>

				<div class="pricebox">
					<div class="pricebox__top">
						<div>
							<span class="muted"><?php echo $shops_n > 1 ? 'Lägsta pris just nu' : 'Pris'; ?></span>
							<?php $is_was = $d['was'] > $d['price']; ?>
							<span class="pricebox__row">
								<span class="pricebox__price<?php echo $is_was ? ' is-sale' : ''; ?>"><?php echo esc_html( playform_kr( $d['price'] ) ); ?></span>
								<?php if ( $is_was ) : ?><span class="pricebox__save">Spara <?php echo esc_html( playform_kr( $d['was'] - $d['price'] ) ); ?> (<?php echo (int) $pct; ?> %)</span><?php endif; ?>
							</span>
							<?php if ( $is_was ) : ?>
								<?php if ( 'shop' === $d['was_src'] ) : ?>
									<span class="pricebox__ref">Butikens tidigare pris <s><?php echo esc_html( playform_kr( $d['was'] ) ); ?></s> · enligt <?php echo esc_html( $d['shop'] ); ?></span>
								<?php else : ?>
									<span class="pricebox__ref">Tidigare pris <s><?php echo esc_html( playform_kr( $d['was'] ) ); ?></s> · lägsta pris hos <?php echo esc_html( $d['shop'] ); ?> 30 dagar före erbjudandet</span>
								<?php endif; ?>
							<?php elseif ( $d['drop'] && $d['ref'] ) : ?>
								<span class="pricebox__ref">Lägsta pris 30 dagar före, uppmätt av oss: <?php echo esc_html( playform_kr( $d['ref'] ) ); ?></span>
							<?php endif; ?>
						</div>
						<span class="stock<?php echo $best && $best['in_stock'] ? ' stock--in' : ''; ?>"><span class="stock__dot"></span><?php echo esc_html( $stock_txt ); ?></span>
					</div>
					<?php if ( $best ) : ?>
						<a href="<?php echo esc_url( playform_aff_url( $best['url'], get_post_field( 'post_name', $id ), 'produktside' ) ); ?>" class="btn-shop" rel="sponsored nofollow noopener" referrerpolicy="strict-origin-when-cross-origin" target="_blank">Se pris hos <?php echo esc_html( $best['shop'] ); ?> <?php echo playform_icon( 'external', 18 ); // phpcs:ignore ?></a>
						<span class="adnote"><b>Annons</b>Vi får provision om du köper via knappen.</span>
						<ul class="pricebox__chips">
							<?php
							$bits = [];
							if ( $best['delivery'] ) {
								$bits[] = [ 'clock', 'Leverans ' . $best['delivery'] ];
							}
							if ( $best['shipping'] !== null ) {
								$bits[] = [ 'truck', $best['shipping'] > 0 ? 'Frakt ' . playform_kr( $best['shipping'] ) : 'Fri frakt' ];
							}
							$bits[] = [ 'store', 'Säljs av ' . $best['shop'] ];
							foreach ( $bits as [ $ic, $tx ] ) :
								?>
								<li><?php echo playform_icon( $ic, 14, 1.4 ); // phpcs:ignore ?><span><?php echo esc_html( $tx ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>

				<?php if ( $shops_n > 1 ) : ?>
					<a href="#priser" class="pd__compare">Jämför priser från <?php echo (int) $shops_n; ?> butiker ↓</a>
				<?php endif; ?>

				<?php if ( $best ) : ?>
					<p class="pd__legal">Du skickas vidare till <?php echo esc_html( $best['shop'] ); ?>, där du slutför köpet. Priset är inkl. moms<?php $u = playform_last_update_label(); echo $u ? ' och uppdaterades ' . esc_html( $u ) : ''; ?>.</p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="usps" aria-label="Så fungerar <?php echo esc_attr( playform_site( 'name' ) ); ?>">
		<ul class="wrap usps__in">
			<li><?php echo playform_icon( 'refresh', 18, 1.4 ); // phpcs:ignore ?><span><b>Uppdateras varje dag</b>Pris och lager direkt från butiken</span></li>
			<li><?php echo playform_icon( 'store', 18, 1.4 ); // phpcs:ignore ?><span><b>Du handlar hos butiken</b>Butikens villkor för leverans och retur</span></li>
			<li><?php echo playform_icon( 'tag', 18, 1.4 ); // phpcs:ignore ?><span><b>Butikernas egna erbjudanden</b>Högst 14 dagar gamla</span></li>
			<li><?php echo playform_icon( 'grid', 18, 1.4 ); // phpcs:ignore ?><span><b>Utrustning från flera butiker</b>Från butikerna vi samarbetar med</span></li>
		</ul>
	</section>

	<?php
	// Blokkene under toppen parres to og to, så der ikke står halvtomme rækker:
	// flere butikker: Sammenlign | Prishistorik, så Om produktet | Specifikationer.
	// én butik:        Om produktet | Specifikationer, så Prishistorik.
	ob_start();
	?>
	<div>
		<h2>Jämför priser</h2>
		<p class="muted"><?php echo (int) $shops_n; ?> butiker säljer den här produkten. Sorterat efter lägsta pris inkl. frakt – känner vi inte till frakten räknar vi med 0 kr.</p>
		<div class="offers">
			<?php
			// Samlet pris = pris + fragt (fragt kendes ikke altid). "Billigst" sættes på alle butikker med den laveste samlede pris.
			$totals   = array_map( static fn( $o ) => (float) $o['price'] + (float) ( $o['shipping'] ?? 0 ), $offers );
			$in_stock = array_filter( $offers, static fn( $o ) => ! empty( $o['in_stock'] ) );
			$best_tot = $in_stock ? min( array_intersect_key( $totals, $in_stock ) ) : ( $totals ? min( $totals ) : 0 );
			foreach ( $offers as $i => $o ) :
				$is_best = ! empty( $o['in_stock'] ) && abs( $totals[ $i ] - $best_tot ) < 0.5;
				// Butikkens eget tilbud (højst Sales::DAYS dage gammelt) – samme regler som produktkortet: kontrolleret førpris
				// fra vores prishistorik, ellers butikkens førpris (10. nov. 2026).
				$o_sale = null;
				if ( ! empty( $o['in_stock'] ) && ! empty( $o['sale_since'] ) && (float) ( $o['list_price'] ?? 0 ) > (float) $o['price'] && (float) $o['price'] > 0 && class_exists( '\\Playform\\Feeds\\Sales' ) ) {
					$o_days = \Playform\Feeds\Sales::DAYS;
					if ( $o['sale_since'] >= gmdate( 'Y-m-d', strtotime( current_time( 'Y-m-d' ) . ' -' . ( $o_days - 1 ) . ' days' ) ) ) {
						$o_ref = \Playform\Feeds\Sales::reference( (int) $id, (string) ( $o['shop_key'] ?? $o['shop'] ), (float) $o['price'], (string) $o['sale_since'] );
						$o_was = $o_ref ?: (float) $o['list_price'];
						if ( $o_was > (float) $o['price'] ) {
							$o_sale = [ 'was' => $o_was, 'pct' => playform_save_pct( (float) $o['price'], $o_was ), 'save' => $o_was - (float) $o['price'], 'label' => $o_ref ? 'Lägsta pris 30 dagar före erbjudandet' : 'Butikens tidigare pris' ];
						}
					}
				}
				?>
				<div class="offer<?php echo $is_best ? ' offer--best' : ''; ?>">
					<span class="offer__shop">
						<b><?php echo esc_html( $o['shop'] ); ?></b>
						<?php if ( $is_best ) : ?><span class="badge badge--accent" title="Lägsta pris inkl. frakt">Billigast<span class="gt-long"> inkl. frakt</span></span><?php endif; ?><?php if ( $o_sale && $o_sale['pct'] > 0 ) : ?><span class="badge badge--sale">Erbjudande −<?php echo (int) $o_sale['pct']; ?> %</span><?php endif; ?>
						<span class="stock<?php echo $o['in_stock'] ? ' stock--in' : ''; ?>"><span class="stock__dot"></span><?php echo $o['in_stock'] ? 'I lager' : 'Ej i lager'; ?></span>
					</span>
					<span class="offer__meta"><?php echo esc_html( trim( ( $o['delivery'] ? 'Leverans ' . $o['delivery'] : '' ) ) ); ?><br><?php echo $o['shipping'] === null ? '' : esc_html( $o['shipping'] > 0 ? 'Frakt ' . playform_kr( $o['shipping'] ) : 'Fri frakt' ); ?></span>
					<span class="offer__price"><?php echo esc_html( playform_kr( $o['price'] ) ); ?><?php if ( $o_sale ) : ?><small class="offer__was"><s title="<?php echo esc_attr( $o_sale['label'] ); ?>"><?php echo esc_html( playform_kr( $o_sale['was'] ) ); ?></s> · spara <?php echo esc_html( playform_kr( $o_sale['save'] ) ); ?></small><?php endif; ?><small class="offer__ship"><?php echo $o['shipping'] === null ? 'frakt: se butiken' : esc_html( $o['shipping'] > 0 ? '+ frakt ' . playform_kr( $o['shipping'] ) : 'fri frakt' ); ?></small></span>
					<a href="<?php echo esc_url( playform_aff_url( $o['url'], get_post_field( 'post_name', $id ), 'produktside-prisliste' ) ); ?>" class="btn-out" rel="sponsored nofollow noopener" referrerpolicy="strict-origin-when-cross-origin" target="_blank">Till butiken</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	$compare_html = ob_get_clean();
	if ( $shops_n < 2 ) {
		$compare_html = '';
	}

	ob_start();
	if ( count( $history ) >= 2 ) :
		?>
		<div>
			<h2>Prishistorik</h2>
			<p class="muted">Lägsta pris per dag, uppmätt av <?php echo esc_html( playform_site( 'name' ) ); ?></p>
			<?php get_template_part( 'template-parts/price-chart', null, [ 'history' => $history ] ); ?>
		</div>
		<?php
	endif;
	$history_html = ob_get_clean();

	ob_start();
	?>
	<div class="prose" id="om">
		<h2>Om produkten</h2>
		<?php
		if ( $text ) {
			the_content();
			echo '<p class="ai-note">Texten är skriven med AI utifrån butikens produktdata och faktakontrollerad automatiskt.</p>';
			// Kort tekst (butikkens data var tynde): suppler med generel købsrådgivning for kategorien og link til købsguiden.
			if ( str_word_count( wp_strip_all_tags( get_the_content() ) ) < 70 ) {
				$tip_terms = get_the_terms( $id, 'product_cat' );
				$tip_term  = $tip_terms && ! is_wp_error( $tip_terms ) ? $tip_terms[0] : null;
				foreach ( (array) $tip_terms as $tt ) { // dybeste kategori
					if ( $tt instanceof WP_Term && $tt->parent ) { $tip_term = $tt; }
				}
				// Kun et link til købsguiden – kategoriens FAQ blev gentaget på hundredvis af produktsider (duplicate content, 22. nov. 2026).
				$guides = $tip_term instanceof WP_Term && function_exists( 'playform_guides_for_term' ) ? playform_guides_for_term( $tip_term, 1 ) : [];
				if ( $guides && $guides[0] instanceof WP_Post ) {
					echo '<p class="pf-tips"><a href="' . esc_url( get_permalink( $guides[0] ) ) . '">Läs köpguiden: ' . esc_html( get_the_title( $guides[0] ) ) . ' &rarr;</a></p>';
				}
			}
		} else {
			// Butikkens egen tekst vises ikke (duplicate content) – kun vores egne tekster.
			echo '<p class="muted">Vår beskrivning av produkten är på väg. Se specifikationerna nedan för butikens uppgifter.</p>';
		}
		$pros = array_filter( (array) get_post_meta( $id, '_pf_pros', true ) );
		$cons = array_filter( (array) get_post_meta( $id, '_pf_cons', true ) );
		if ( $pros || $cons ) :
			?>
			<div class="pc">
				<?php if ( $pros ) : ?>
					<div class="pc__box"><h3>Fördelar</h3><ul><?php foreach ( $pros as $x ) : ?><li><span class="pc__plus" aria-hidden="true">+</span><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul></div>
				<?php endif; ?>
				<?php if ( $cons ) : ?>
					<div class="pc__box"><h3>Nackdelar</h3><ul><?php foreach ( $cons as $x ) : ?><li><span class="pc__minus" aria-hidden="true">–</span><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul></div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
	$about_html = ob_get_clean();

	ob_start();
	?>
	<div>
		<h2>Specifikationer</h2>
		<dl class="specs">
			<?php
			$rows = array_filter(
				[
					'Märke'          => $d['brand'],
					'Maxhastighet'   => ! empty( $attrs['max_speed'] ) ? rtrim( rtrim( number_format( (float) $attrs['max_speed'], 1, ',', '' ), '0' ), ',' ) . ' km/t' : '',
					'Max användarvikt' => ! empty( $attrs['max_weight'] ) ? (int) $attrs['max_weight'] . ' kg' : '',
					'Vikt'           => ! empty( $attrs['weight_kg'] ) ? rtrim( rtrim( number_format( (float) $attrs['weight_kg'], 1, ',', '' ), '0' ), ',' ) . ' kg' : '',
					'Hopfällbar'     => ! empty( $attrs['foldable'] ) ? 'Ja' : '',
					'Incline'        => array_key_exists( 'incline', $attrs ) ? ( $attrs['incline'] ? 'Ja' : 'Nej' ) : '',
					'Kategori'       => $cat_term ? wp_specialchars_decode( $cat_term->name ) : '',
					'Butiker'        => $shops_n > 1 ? $shops_n . ' butiker' : ( $best ? $best['shop'] : '' ),
					'EAN'            => $ean,
				]
			);
			foreach ( $rows as $k => $v ) {
				echo '<div><dt>' . esc_html( $k ) . '</dt><dd>' . esc_html( $v ) . '</dd></div>';
			}
			?>
		</dl>
		<p class="specs__note">Uppgifterna kommer från butikernas produktdata och kan variera.</p>
	</div>
	<?php
	$specs_html = ob_get_clean();

	// Desktop: venstre kolonne = sammenlign priser + om produktet; højre kolonne = specifikationer + prishistorik.
	$left  = $compare_html . $about_html;
	$right = $specs_html . $history_html;
	echo '<section class="wrap section"' . ( $compare_html ? ' id="priser"' : '' ) . '><div class="two"><div class="two__col">' . $left . '</div><div class="two__col">' . $right . '</div></div></section>'; // phpcs:ignore
	?>

	<?php
	if ( $cat_term ) {
		$price   = max( 1, $d['price'] );
		$related = get_transient( 'pf_related_' . $id );
		$related = is_array( $related ) ? $related : get_posts(
			[
				'post_type'      => 'product',
				'posts_per_page' => 4,
				'post__not_in'   => [ $id ],
				'fields'         => 'ids',
				'orderby'        => 'RAND(' . (int) $id . ')', // samme udvalg hver gang for samme produkt (stabile interne links)
				'tax_query'      => [ [ 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $cat_term->term_id ] ],
				'meta_query'     => [
					[ 'key' => '_pf_in_stock', 'value' => 1, 'type' => 'NUMERIC' ],
					[ 'key' => '_price', 'value' => [ $price * 0.6, $price * 1.6 ], 'compare' => 'BETWEEN', 'type' => 'NUMERIC' ],
				],
			]
		);
		set_transient( 'pf_related_' . $id, $related, 12 * HOUR_IN_SECONDS ); // RAND()-forespørgslen køres højst to gange i døgnet
		if ( $related ) {
			echo '<section class="wrap section section--end"><div class="section__head"><h2>Liknande ' . esc_html( mb_strtolower( playform_cat_label( $cat_term ) ) ) . '</h2><span class="section__line"></span><a class="section__more" href="' . esc_url( get_term_link( $cat_term ) ) . '">Visa alla</a></div><div class="grid grid--4">';
			foreach ( $related as $rid ) {
				$rp = wc_get_product( $rid );
				if ( $rp ) {
					playform_product_card( $rp );
				}
			}
			echo '</div></section>';
		}
		echo '<section class="wrap section">';
		playform_related_block( $cat_term, 'Fortsätt titta' );
		echo '</section>';
	}

	playform_product_schema( $product, $offers, $d );
endwhile;

get_footer();
