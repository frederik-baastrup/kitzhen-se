<?php
/**
 * Sæsonkampagner: Black Friday (hele november), januarudsalg, sommerudsalg og efterårstilbud.
 *
 * Kører helt automatisk ud fra datoen (ejerens ønske 4. nov. 2026 – ingen opsætning i WordPress):
 * - en sort bar under menuen i kampagnens periode, med tekst der skifter undervejs (fx nedtælling til Black Friday)
 * - en fast side pr. kampagne (/black-friday/ osv.), der samme adresse år efter år samler links og placeringer.
 *   Siden viser butikkernes aktuelle tilbud med de samme regler som /tilbud/ (højst 14 dage gamle, kontrolleret
 *   førpris). Uden for perioden står den stadig, med en note om, hvornår kampagnen kommer igen.
 *
 * Vi lover aldrig mere, end tilbuddene holder: ingen "vilde rabatter", kun "butikkernes tilbud".
 */

defined( 'ABSPATH' ) || exit;

/** Black Friday: fredagen efter fjerde torsdag i november. */
function playform_black_friday( int $year ): DateTimeImmutable {
	$tz    = wp_timezone();
	$first = new DateTimeImmutable( "$year-11-01", $tz );
	$dow   = (int) $first->format( 'N' ); // 1 = mandag … 7 = søndag
	$thu   = $first->modify( '+' . ( ( 4 - $dow + 7 ) % 7 ) . ' days' ); // første torsdag
	return $thu->modify( '+22 days' ); // fjerde torsdag + 1 dag
}

/**
 * Kampagnerne. 'period' giver [ start, slut ] (inkl.) for et år. Rækkefølgen er uden betydning; perioderne overlapper ikke.
 *
 * @return array<string,array{name:string,title:string,intro:string,period:callable}>
 */
function playform_campaign_defs(): array {
	$niche   = playform_site( 'niche' );
	// Vi viser kun tilbud fra de butikker, vi samarbejder med – ikke hele markedet. Det skal teksten sige.
	$from    = 'från butikerna vi samarbetar med';
	return [
		'black-friday'  => [
			'name'   => 'Black Friday',
			'title'  => "Black Friday – erbjudanden på $niche",
			'intro'  => "Här hittar du Black Friday-erbjudanden på $niche. Hela november samlar vi butikernas egna kampanjpriser $from, så att du enkelt kan jämföra dem. Klicka vidare och köp direkt hos butiken.",
			'period' => static function ( int $y ): array {
				$tz  = wp_timezone();
				$cm  = playform_black_friday( $y )->modify( '+3 days' ); // Cyber Monday
				$end = new DateTimeImmutable( "$y-11-30", $tz );
				return [ new DateTimeImmutable( "$y-11-01", $tz ), $cm > $end ? $cm : $end ];
			},
		],
		// Mellandagsrea går over årsskiftet: perioden for år $y er 26 dec. året før – 10 jan. $y.
		'mellandagsrea' => [
			'name'   => 'Mellandagsrea',
			'title'  => "Mellandagsrea – erbjudanden på $niche",
			'intro'  => "Mellandagsrean är här. Vi samlar butikernas egna reapriser på $niche $from, så att du snabbt ser vad som är nedsatt. Klicka vidare och handla direkt hos butiken.",
			'period' => static fn( int $y ): array => [ new DateTimeImmutable( ( $y - 1 ) . '-12-26', wp_timezone() ), new DateTimeImmutable( "$y-01-10", wp_timezone() ) ],
		],
		'sommarrea'     => [
			'name'   => 'Sommarrea',
			'title'  => "Sommarrea – erbjudanden på $niche",
			'intro'  => "Sommarrean pågår. Här ser du butikernas egna erbjudanden på $niche $from, samlade så att du kan jämföra i lugn och ro. Klicka vidare och köp direkt hos butiken.",
			'period' => static fn( int $y ): array => [ new DateTimeImmutable( "$y-06-20", wp_timezone() ), new DateTimeImmutable( "$y-08-10", wp_timezone() ) ],
		],
		'hostrea'       => [
			'name'   => 'Höstrea',
			'title'  => "Höstrea – erbjudanden på $niche",
			'intro'  => "Höstrea på $niche: vi samlar butikernas egna kampanjpriser $from, så att du enkelt kan jämföra. Klicka vidare och handla direkt hos butiken.",
			'period' => static fn( int $y ): array => [ new DateTimeImmutable( "$y-09-15", wp_timezone() ), new DateTimeImmutable( "$y-10-31", wp_timezone() ) ],
		],
	];
}

function playform_campaign_today(): DateTimeImmutable {
	return new DateTimeImmutable( current_time( 'Y-m-d' ), wp_timezone() );
}

/** Kampagnens periode, der er i gang eller kommer næst efter $day: [ start, slut ]. */
function playform_campaign_next_period( string $slug, ?DateTimeImmutable $day = null ): array {
	$day = $day ?: playform_campaign_today();
	$def = playform_campaign_defs()[ $slug ];
	$y   = (int) $day->format( 'Y' );
	[ $s, $e ] = ( $def['period'] )( $y );
	return $e < $day ? ( $def['period'] )( $y + 1 ) : [ $s, $e ];
}

/** Er kampagnen i gang på dagen? */
function playform_campaign_running( string $slug, ?DateTimeImmutable $day = null ): bool {
	$day = $day ?: playform_campaign_today();
	[ $s, $e ] = playform_campaign_next_period( $slug, $day );
	return $s <= $day && $day <= $e;
}

/** Den kampagne, der kører i dag (slug), eller ''. */
function playform_active_campaign( ?DateTimeImmutable $day = null ): string {
	foreach ( array_keys( playform_campaign_defs() ) as $slug ) {
		if ( playform_campaign_running( $slug, $day ) ) {
			return $slug;
		}
	}
	return '';
}

/** Kampagnen for den aktuelle side (/black-friday/ osv.), eller ''. */
function playform_current_campaign(): string {
	$slug = (string) get_query_var( 'pf_kampagne' );
	return isset( playform_campaign_defs()[ $slug ] ) ? $slug : '';
}

function playform_campaign_url( string $slug ): string {
	return home_url( user_trailingslashit( $slug ) );
}

/**
 * Barens tekst for dagen: [ fed tekst, resten ]. Black Friday skifter undervejs i november.
 * "Resten" kan være en liste af beskeder, der skiftes mellem i båndet.
 * Kun det, vi kan stå inde for: tilbuddene er butikkernes egne, højst 14 dage gamle, samlet fra flere webshops.
 */
function playform_campaign_bar_text( string $slug, ?DateTimeImmutable $day = null ): array {
	$day   = $day ?: playform_campaign_today();
	$niche = playform_site( 'niche' );
	$pitch = [ "Spara på $niche – erbjudanden från butikerna vi samarbetar med", 'Bara färska erbjudanden – aldrig äldre än 14 dagar' ];
	if ( $slug === 'black-friday' ) {
		$bf   = playform_black_friday( (int) $day->format( 'Y' ) );
		$days = (int) $day->diff( $bf )->format( '%r%a' );
		if ( $days > 7 ) {
			return [ 'Stora besparingar under Black Month', 'Se butikernas erbjudanden här!' ]; // svensk udgave af ejerens tekst
		}
		if ( $days > 1 ) {
			return [ "Black Friday om $days dagar", [ 'Många erbjudanden har redan startat – var ute i god tid', $pitch[1] ] ];
		}
		if ( $days === 1 ) {
			return [ 'Black Friday i morgon', [ 'Många erbjudanden har redan startat – var ute i god tid', $pitch[1] ] ];
		}
		if ( $days === 0 ) {
			return [ 'Black Friday', [ 'Erbjudandena är igång – här finns de samlade', $pitch[1] ] ];
		}
		if ( $days >= -2 ) {
			return [ 'Black Weekend', [ 'Erbjudandena fortsätter hela helgen', $pitch[0] ] ];
		}
		if ( $days === -3 ) {
			return [ 'Cyber Monday', [ 'Sista chansen för många av erbjudandena', $pitch[0] ] ];
		}
		return [ 'Black Month', [ 'Sista dagarna med Black Month-erbjudanden', $pitch[1] ] ];
	}
	$def = playform_campaign_defs()[ $slug ];
	return [ $def['name'], $pitch ];
}

/** Den sorte bar under menuen. Vises kun, mens en kampagne kører (og ikke på selve kampagnesiden). */
function playform_campaign_bar(): void {
	$slug = playform_active_campaign();
	if ( $slug === '' ) {
		playform_deals_bar();
		return;
	}
	if ( playform_current_campaign() === $slug ) {
		return;
	}
	[ $lead, $rest ] = playform_campaign_bar_text( $slug );
	$rest  = array_values( (array) $rest );
	$url   = playform_campaign_url( $slug );
	// Teksten løber fra venstre mod højre i et bånd med fade i begge sider. To ens grupper, så løkken er sømløs.
	$group = '';
	for ( $k = 0; $k < 6; $k++ ) {
		$group .= '<span class="campaign-bar__item"><b>' . esc_html( $lead ) . '</b><i aria-hidden="true"></i>' . esc_html( $rest[ $k % count( $rest ) ] ) . '<i aria-hidden="true"></i></span>';
	}
	$rest = $rest[0];
	printf(
		'<div class="campaign-bar"><div class="wrap campaign-bar__in"><a class="campaign-bar__track" href="%1$s" tabindex="-1" aria-hidden="true"><span class="campaign-bar__run"><span class="campaign-bar__group">%2$s</span><span class="campaign-bar__group">%2$s</span></span></a><span class="sr-only">%3$s: %4$s.</span><a class="campaign-bar__btn" href="%1$s">Se erbjudandena %5$s</a></div></div>',
		esc_url( $url ),
		$group, // phpcs:ignore -- escaped ovenfor
		esc_html( $lead ),
		esc_html( $rest ),
		playform_icon( 'chevron', 14, 1.8 ) // phpcs:ignore
	);
}

/** Overskrift, intro og evt. note til kampagnesiden. */
function playform_campaign_page_text( string $slug ): array {
	$def   = playform_campaign_defs()[ $slug ];
	$today = playform_campaign_today();
	[ $s, $e ] = playform_campaign_next_period( $slug, $today );
	$note = '';
	if ( ! playform_campaign_running( $slug, $today ) ) {
		$when = $slug === 'black-friday'
			? 'Black Friday infaller ' . wp_date( 'j F Y', playform_black_friday( (int) $s->format( 'Y' ) )->getTimestamp() )
			: $def['name'] . ' börjar ' . wp_date( 'j F Y', $s->getTimestamp() );
		$note = $def['name'] . ' pågår inte just nu. ' . $when . '. Fram till dess kan du se butikernas aktuella erbjudanden här.';
	}
	return [ 'title' => $def['title'], 'intro' => $def['intro'], 'note' => $note ];
}

/**
 * Lang SEO-tekst nederst på kampagnesiden (content/campaign-seo.php, ét HTML-felt pr. kampagne).
 * {cat:slug} og {cat:slug|tekst} bliver til links til kategorien (eller bare tekst, hvis kategorien ikke findes).
 */
function playform_campaign_seo( string $slug ): string {
	$file = get_template_directory() . '/content/campaign-seo.php';
	$all  = is_readable( $file ) ? require $file : [];
	$html = (string) ( $all[ $slug ] ?? '' );
	return (string) preg_replace_callback(
		'/\{cat:([a-z0-9-]+)(?:\|([^}]+))?\}/',
		static function ( $m ) {
			$term  = get_term_by( 'slug', $m[1], 'product_cat' );
			$label = $m[2] ?? ( $term ? mb_strtolower( $term->name ) : $m[1] );
			$link  = $term ? get_term_link( $term ) : '';
			return $link && ! is_wp_error( $link ) ? '<a href="' . esc_url( $link ) . '">' . esc_html( $label ) . '</a>' : esc_html( $label );
		},
		$html
	);
}

// Faste adresser: /black-friday/ og /black-friday/page/2/ viser tilbudslisten med kampagnens tekst.
add_filter(
	'rewrite_rules_array',
	static function ( array $rules ): array {
		$new = [];
		foreach ( array_keys( playform_campaign_defs() ) as $slug ) {
			$q = 'index.php?post_type=product&pf_tilbud=1&pf_kampagne=' . $slug;
			$new[ '^' . $slug . '/page/?([0-9]{1,})/?$' ] = $q . '&paged=$matches[1]';
			$new[ '^' . $slug . '/?$' ]                    = $q;
		}
		return $new + $rules;
	}
);
add_filter( 'query_vars', static fn( array $vars ): array => array_merge( $vars, [ 'pf_kampagne' ] ) );

// Kampagnesiderne i WordPress' sitemap, så Google kender dem hele året.
add_action(
	'init',
	static function () {
		if ( ! function_exists( 'wp_register_sitemap_provider' ) || ! class_exists( 'WP_Sitemaps_Provider' ) ) {
			return;
		}
		$provider = new class() extends WP_Sitemaps_Provider {
			public function __construct() {
				$this->name        = 'kampagner';
				$this->object_type = 'kampagner';
			}
			public function get_url_list( $page_num, $object_subtype = '' ) {
				return $page_num > 1 ? [] : array_map( static fn( $s ) => [ 'loc' => playform_campaign_url( $s ) ], array_keys( playform_campaign_defs() ) );
			}
			public function get_max_num_pages( $object_subtype = '' ) {
				return 1;
			}
		};
		wp_register_sitemap_provider( 'kampagner', $provider );
	}
);

/**
 * Tilbudsbaren (ejerens ønske 14. dec. 2026): kører hele året, når ingen kampagne kører – samme bånd som kampagnebaren,
 * men i en lys udgave af accentfarven med sort tekst. Ingen antal eller procenter i teksten (ejerens valg), og kun når
 * der faktisk er butikstilbud (mindst 10), så baren aldrig lover mere, end tilbuddene holder.
 */
function playform_deals_count(): int {
	$n = get_transient( 'pf_deals_count' );
	if ( $n === false ) {
		global $wpdb;
		$n = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_pf_shop_sale' AND p.post_status = 'publish'" );
		set_transient( 'pf_deals_count', $n, 6 * HOUR_IN_SECONDS );
	}
	return (int) $n;
}

/** [ fed tekst, beskeder ] for tilbudsbaren efter årstiden. */
function playform_deals_bar_text( ?DateTimeImmutable $day = null ): array {
	$day   = $day ?: playform_campaign_today();
	$m     = (int) $day->format( 'n' );
	$d     = (int) $day->format( 'j' );
	$niche = playform_site( 'niche' );
	if ( str_starts_with( (string) playform_site( 'locale' ), 'sv' ) ) {
		$lead = $m === 12 && $d <= 24 ? '🎄 Julens erbjudanden 🎄' : ( $m >= 3 && $m <= 5 ? 'Vårens erbjudanden' : ( $m >= 6 && $m <= 8 ? 'Sommarens erbjudanden' : 'Bra erbjudanden just nu' ) );
		return [ $lead, [ "Se alla erbjudanden på $niche – samlade på ett ställe", 'Fynda hos butikerna vi samarbetar med', 'Bara färska erbjudanden – aldrig äldre än 14 dagar' ] ];
	}
	$lead = $m === 12 && $d <= 24 ? '🎄 Julens tilbud 🎄' : ( $m >= 3 && $m <= 5 ? 'Forårets tilbud' : ( $m >= 6 && $m <= 8 ? 'Sommerens tilbud' : 'Gode tilbud lige nu' ) );
	$rest = $m === 12 && $d <= 24
		? [ "Se de mange tilbud på $niche – og find julegaven til en god pris", 'Gode tilbud fra de butikker, vi samarbejder med', 'Kun friske tilbud – aldrig ældre end 14 dage' ]
		: [ "Se de mange tilbud på $niche – samlet ét sted", 'Gode tilbud fra de butikker, vi samarbejder med', 'Kun friske tilbud – aldrig ældre end 14 dage' ];
	return [ $lead, $rest ];
}

function playform_deals_bar(): void {
	if ( ( function_exists( 'playform_is_tilbud_page' ) && playform_is_tilbud_page() ) || playform_deals_count() < 10 ) {
		return;
	}
	[ $lead, $rest ] = playform_deals_bar_text();
	$url   = playform_tilbud_url();
	$sv    = str_starts_with( (string) playform_site( 'locale' ), 'sv' );
	$group = '';
	for ( $k = 0; $k < 6; $k++ ) {
		$group .= '<span class="campaign-bar__item"><b>' . esc_html( $lead ) . '</b><i aria-hidden="true"></i>' . esc_html( $rest[ $k % count( $rest ) ] ) . '<i aria-hidden="true"></i></span>';
	}
	printf(
		'<div class="campaign-bar campaign-bar--deals"><div class="wrap campaign-bar__in"><a class="campaign-bar__track" href="%1$s" tabindex="-1" aria-hidden="true"><span class="campaign-bar__run"><span class="campaign-bar__group">%2$s</span><span class="campaign-bar__group">%2$s</span></span></a><span class="sr-only">%3$s: %4$s.</span><a class="campaign-bar__btn" href="%1$s">%6$s %5$s</a></div></div>',
		esc_url( $url ),
		$group, // phpcs:ignore -- escaped ovenfor
		esc_html( $lead ),
		esc_html( $rest[0] ),
		playform_icon( 'chevron', 14, 1.8 ), // phpcs:ignore
		$sv ? 'Se erbjudandena' : 'Se tilbuddene'
	);
}
