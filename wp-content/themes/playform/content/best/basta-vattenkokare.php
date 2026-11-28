<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (28 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-vattenkokare',
	'date'     => '2026-11-28 09:00:00',
	'keyword'  => 'vattenkokare',
	'title'    => 'Vattenkokare: våra 4 val',
	'excerpt'  => 'Behöver du temperaturval? Här är vår bedömning av bästa vattenkokare hos butikerna vi samarbetar med.',
	'more_cat' => 'vattenkokare',
	'intro'    => <<<'HTML'
<p>En vattenkokare är en av de apparater som används oftast i köket. Det som skiljer modellerna åt är volym, material, design – och om du kan välja temperatur, vilket är praktiskt för te och pour over-kaffe.</p>
<p>Här är våra fyra val bland vattenkokarna hos butikerna vi samarbetar med.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7044876099617',
			'price'   => 509,
			'name'    => 'Wilfa WKD 2200 S 1,7 liter',
			'role'    => 'Bäst totalt',
			'reviews' => [],
			'verdict' => '2200 W, 1,7 liter, temperaturval 70–100 °C och varmhållning i två timmar.',
			'why'     => <<<'HTML'
<p>Wilfas vattenkokare låter dig ställa in vilken temperatur vattnet ska värmas till, mellan 70 och 100 grader. LED-ljus i mätfönstret visar temperaturen.</p>
<p>När temperaturen är nådd stänger den av sig, och den kan hålla vattnet varmt i två timmar. Med 2200 W och 1,7 liter är den både snabb och rymlig.</p>
HTML,
			'good'    => [ 'Te och pour over', 'Dig som vill ha temperaturval till ett lågt pris' ],
			'less'    => [ 'Dig som vill ha en designikon' ],
		],
		[
			'ean'     => '5712087104377',
			'price'   => 799,
			'name'    => 'Hâws vattenkokare med 7 temperaturer',
			'role'    => 'Bäst temperaturkontroll',
			'reviews' => [],
			'verdict' => 'Sju förinställda temperaturer 40–100 °C, LED-display och dolt värmeelement.',
			'why'     => <<<'HTML'
<p>Hâws vattenkokare har sju förinställda temperaturer från 40 till 100 grader och en digital LED-skärm som visar både aktuell och vald temperatur. Den styrs med touchkontroll.</p>
<p>Kannan är i matt rostfritt stål med dolt värmeelement, och en varmhållningsfunktion finns. Ett bra val för dig som dricker olika sorters te.</p>
HTML,
			'good'    => [ 'Grönt och vitt te', 'Dig som vill ha exakt temperatur' ],
			'less'    => [ 'Dig som bara kokar vatten' ],
		],
		[
			'ean'     => '5709846033863',
			'price'   => 854,
			'name'    => 'Stelton EM77 vattenkokare 1,5 liter',
			'role'    => 'Bäst design',
			'reviews' => [],
			'verdict' => 'Designklassiker i cylinderform med automatisk avstängning, avtagbart kalkfilter och torrkokningsskydd.',
			'why'     => <<<'HTML'
<p>Stelton EM77 hör till en välkänd designserie. Vattenkokaren rymmer 1,5 liter och har en stilren cylinderform som passar i de flesta kök.</p>
<p>Automatisk avstängning, avtagbart kalkfilter och torrkokningsskydd gör den praktisk i vardagen.</p>
HTML,
			'good'    => [ 'Design i fokus', 'Kök där apparaterna står framme' ],
			'less'    => [ 'Dig som vill välja temperatur' ],
		],
		[
			'ean'     => '8710103817253',
			'price'   => 384,
			'name'    => 'Philips HD9350/90 1,7 liter',
			'role'    => 'Bäst budget',
			'reviews' => [],
			'verdict' => '2200 W, 1,7 liter, 360°-bas och automatisk avstängning i tre steg.',
			'why'     => <<<'HTML'
<p>Philips HD9350/90 i borstad metall är en enkel och pålitlig vattenkokare på 1,7 liter. Med 2200 W kokar vattnet snabbt.</p>
<p>Locket öppnas med en knapp, basen tillåter att kannan placeras från alla håll, och den stänger av sig när du lyfter kannan, när vattnet kokat eller om den är tom.</p>
HTML,
			'good'    => [ 'Liten budget', 'Snabbt kokande vatten' ],
			'less'    => [ 'Te som kräver lägre temperatur' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du vattenkokare</h2>
<h3>Temperaturval</h3>
<p>Grönt och vitt te mår bäst av vatten runt 70–80 grader, och pour over-kaffe av vatten strax under kokpunkten. Dricker du mycket te är temperaturval värt pengarna.</p>
<h3>Volym och effekt</h3>
<p>1,5–1,7 liter räcker för de flesta. Högre effekt (2200 W) ger snabbare uppkok.</p>
<h3>Material</h3>
<p>Rostfritt stål är tåligt, glas visar vattnet och kalken, plast är lätt. Ett avtagbart kalkfilter är bra i områden med hårt vatten.</p>
<p>Se alla <a href="/kaffe-dryck/vattenkokare/">vattenkokare</a> med aktuella priser.</p>
HTML,
	'faq'      => [
		[ 'Vilken temperatur ska vattnet ha till te?', 'Svart te tål kokande vatten, medan grönt och vitt te blir godare med vatten runt 70–80 grader.' ],
		[ 'Hur avkalkar man en vattenkokare?', 'Koka upp vatten med lite ättika eller citronsyra, låt stå en stund och skölj ordentligt.' ],
		[ 'Drar en vattenkokare mycket ström?', 'Den har hög effekt men är igång kort tid. Koka bara upp så mycket vatten som du behöver.' ],
	],
];
