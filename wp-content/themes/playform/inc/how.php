<?php
/**
 * Siden "Sådan fungerer {navn}" (/sa-fungerar-det/): hvor produkterne kommer fra (butikkernes egne feeds via
 * Partner-ads), hvordan vi tjener penge, og hvad loven siger om at vise mærkevarer. Ejerens ønske 5. nov. 2026:
 * en side, han kan sende til butikker og leverandører, der spørger, om vi må vise produkterne.
 * Teksten ligger her i koden (ikke i databasen). Den er bevidst formuleret forskelligt på hvert site (samme fakta),
 * så søgemaskiner ikke ser dublet-indhold på tværs af domænerne. Ret fakta på alle sites, men kopiér ikke teksten.
 */

defined( 'ABSPATH' ) || exit;

const PLAYFORM_HOW_SLUG = 'sa-fungerar-det';

function playform_how_url( string $anchor = '' ): string {
	return home_url( '/' . PLAYFORM_HOW_SLUG . '/' ) . ( $anchor !== '' ? '#' . $anchor : '' );
}

function playform_how_title(): string {
	return 'Så fungerar ' . playform_site( 'name' );
}

/** Opretter siden, hvis den mangler (kaldes efter hver udrulning). Indholdet skrives af skabelonen. */
function playform_ensure_how_page(): void {
	$page = get_page_by_path( PLAYFORM_HOW_SLUG );
	if ( ! $page ) {
		wp_insert_post(
			[
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => PLAYFORM_HOW_SLUG,
				'post_title'   => playform_how_title(),
				'post_excerpt' => 'Var produkterna kommer ifrån, hur vi tjänar pengar och varför vi får visa dem.',
				'post_content' => '',
			]
		);
	} elseif ( $page->post_title !== playform_how_title() ) {
		wp_update_post( [ 'ID' => $page->ID, 'post_title' => playform_how_title() ] );
	}
}

function playform_how_html(): string {
	$name   = esc_html( playform_site( 'name' ) );
	$niche  = esc_html( playform_site( 'niche' ) );
	$email  = sanitize_email( playform_site( 'email' ) );
	$mail   = '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
	$shops  = function_exists( 'playform_shop_names' ) ? count( playform_shop_names() ) : 0;
	$shopsl = '<a href="' . esc_url( home_url( '/vara-butiker/' ) ) . '">' . ( $shops > 1 ? "$shops butiker som vi samarbetar med" : 'butikerna som vi samarbetar med' ) . '</a>';
	$money  = esc_url( home_url( '/sa-tjanar-vi-pengar/' ) );
	$co     = esc_html( playform_site( 'company' ) . ', CVR (DK) ' . playform_site( 'cvr' ) );

	return <<<HTML
<p class="lead">$name är en jämförelsetjänst för $niche – inte en butik. Vi säljer ingenting själva, har inget lager och importerar inga varor. Allt du ser här är erbjudanden från $shopsl. När du klickar på "Till butiken" handlar du direkt med butiken, och det är butikens villkor för leverans, retur och reklamation som gäller.</p>

<h2 id="feeds">Var kommer produkterna ifrån?</h2>
<p>Butikerna lämnar själva ut sina produkter i ett så kallat produktflöde: en fil med namn, pris, lagerstatus, bilder och beskrivning av de varor butiken vill marknadsföra. Flödet levereras via affiliatenätverket Partner-ads, och butiken bestämmer själv vad som finns med.</p>
<ul>
<li>Vi visar bara produkter från butiker som har ett affiliateprogram med produktflöde och som har godkänt $name som partner.</li>
<li>Vi visar bara de produkter som butiken själv har lagt i sitt flöde, till det pris och med den lagerstatus som butiken anger.</li>
<li>Flödena hämtas varje dag. Ändrar butiken ett pris eller tar bort en produkt syns det här vid nästa uppdatering.</li>
<li>Bilder och produktdata kommer från butikens flöde. Bilderna sparas på vår egen server så att sidan går snabbt och så att dina besök inte delas med andra.</li>
</ul>

<h2 id="penge">Så tjänar vi pengar</h2>
<p>Det är gratis att använda $name. När du klickar vidare till en butik och handlar får vi provision från butiken. Det kostar inte dig något extra. Därför räknas alla länkar till butikerna som reklam, och sidan är tydligt märkt med att den innehåller reklamlänkar. <a href="$money">Läs mer om hur vi tjänar pengar</a>.</p>
<p>Som erbjudanden visar vi bara butikernas egna kampanjpriser, och bara i högst 14 dagar. Har vi själva följt priset hos butiken under de 30 dagarna före erbjudandet visar vi det lägsta priset under perioden som tidigare pris. Annars visar vi butikens eget tidigare pris, tydligt märkt som butikens.</p>

<h2 id="leverandoerer">Till leverantörer, distributörer och varumärkesägare</h2>
<p>Varje produkt på $name är ett erbjudande från en namngiven butik som själv har valt att marknadsföra varan via sitt flöde. Vi köper och säljer inte varorna. Frågor om huruvida en viss butik får sälja en produkt hör därför hemma mellan leverantören och butiken.</p>
<p>Vi skriver aldrig att vi är återförsäljare, officiell partner eller auktoriserade av ett varumärke. Varumärkesnamn används bara för att tala om vilken vara det gäller.</p>

<h2 id="lovgivning">Vad säger lagen?</h2>
<p>Ibland får vi frågan om en importör eller distributör kan hindra att ett varumärke visas eller säljs i Sverige. Kort sagt: när originalvaror väl har sålts lagligt inom EU kan varumärkesägaren inte styra vem som säljer dem vidare. Här är de viktigaste reglerna.</p>
<h3>Vidareförsäljning av originalvaror (konsumtion)</h3>
<p>När en vara har satts på marknaden inom EU/EES av varumärkesinnehavaren eller med dennes samtycke är varumärkesrätten för just den varan "konsumerad". Varumärkesägaren kan då inte använda sitt varumärke för att hindra att varan säljs vidare eller marknadsförs under sitt namn (artikel 15 i EU:s varumärkesdirektiv 2015/2436, som gäller även i Sverige). Undantaget är om varan har ändrats eller försämrats.</p>
<h3>Fri rörlighet inom EU</h3>
<p>Varor som har sålts lagligt i ett EU-land får som utgångspunkt säljas i de andra (artikel 34 i fördraget om Europeiska unionens funktionssätt). Ett exklusivt distributionsavtal för Sverige binder bara avtalets parter. Det ger inte distributören rätt att stoppa andra butiker som har köpt varorna lagligt.</p>
<h3>Försäljning och annonsering på nätet</h3>
<p>EU:s konkurrensregler för leverantörsavtal (gruppundantagsförordningen för vertikala avtal, förordning 2022/720) innebär att en leverantör som utgångspunkt inte får förbjuda sina återförsäljare att sälja på nätet eller helt stänga ute dem från en hel annonskanal, till exempel jämförelsetjänster.</p>
<h3>Varumärkesnamn och bilder</h3>
<p>Det är tillåtet att använda ett varumärkesnamn för att ange vilken vara som säljs, så länge det sker enligt god affärssed och inte ger intryck av en koppling till varumärkesägaren som inte finns (artikel 14 i EU:s varumärkesdirektiv). Bilderna kommer från butikernas egna flöden.</p>
<h3>Marknadsföring och priser</h3>
<p>Vi följer marknadsföringslagens krav på att reklam ska vara tydligt märkt som reklam och prisinformationslagens regel om att ett tidigare pris vid en prissänkning ska vara det lägsta priset under de 30 dagarna före sänkningen.</p>
<p class="note">Texten är en allmän orientering och inte juridisk rådgivning.</p>

<h2 id="kontakt">Tycker du att en produkt inte borde visas?</h2>
<p>Är du butik, leverantör eller rättighetshavare och anser att en produkt, en bild eller en text inte borde visas på $name? Skriv till $mail med en länk till produkten och en kort motivering. Vi svarar snabbt och tar bort innehållet om det finns skäl till det.</p>
<p>$name drivs av $co.</p>
HTML;
}
