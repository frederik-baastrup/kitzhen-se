<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-kottkvarn',
	'date'     => '2026-11-30 09:20:00',
	'keyword'  => 'köttkvarn',
	'title'    => 'Köttkvarn: våra 5 val för färs och korv',
	'excerpt'  => 'Elektrisk eller manuell? Här är vår bedömning av bästa köttkvarn bland modellerna hos butikerna vi samarbetar med – för egen färs, korv och mer.',
	'more_cat' => 'kottkvarn',
	'intro'    => <<<'HTML'
<p>Med en egen köttkvarn bestämmer du själv vilken råvara som hamnar i färsen, hur grov den ska vara och hur den kryddas. Det gör att du kan göra köttbullar, hamburgare och korv precis som du vill ha dem, och malningen sker precis innan du lagar maten.</p>
<p>Köttkvarnar finns som kraftfulla elektriska modeller, som tillsats till en köksmaskin och som klassiska handvevade kvarnar i gjutjärn. Vi har valt ut fem av dem hos butikerna vi samarbetar med, med olika prisnivåer och användningsområden. Längre ned går vi igenom effekt, hålskivor, material och hur du håller kvarnen ren och säker.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4242002770550',
			'price'   => 1596,
			'name'    => 'Bosch köttkvarn MFW66020',
			'role'    => 'Bäst totalt',
			'reviews' => [],
			'verdict' => '600 W, tre hålskivor (3,0, 4,8 och 8,0 mm), korvhorn, backfunktion och integrerad förvaring.',
			'why'     => <<<'HTML'
<p>Boschs köttkvarn är en elektrisk allroundkvarn i storlek 8 med tre hålskivor, 3,0, 4,8 och 8,0 mm, så att du kan variera grovleken från fin färs till grövre malning. Ett korvhorn medföljer för dig som vill göra egen korv.</p>
<p>Kvarnen har matarbord och påmatare, backfunktion om det skulle stanna i kvarnen och en säkerhetssnabbkoppling. Hålskivorna får plats i själva maskinen, och den står stadigt på gummifötter. En genomtänkt kvarn för hemmabruk.</p>
HTML,
			'good'    => [ 'Dig som mal ofta', 'Färs och egen korv' ],
			'less'    => [ 'Dig som vill ha en manuell kvarn' ],
		],
		[
			'ean'     => '7333282012199',
			'price'   => 559,
			'name'    => 'Emerio köttkvarn, svart',
			'role'    => 'Bäst budget',
			'reviews' => [],
			'verdict' => '600 W motor och kapacitet på upp till 1,5 kg per minut.',
			'why'     => <<<'HTML'
<p>Emerios köttkvarn har en motor på 600 W och kan mala upp till 1,5 kg per minut, vilket räcker gott för hamburgare, köttfärs och hemmagjord korv. Den svarta ytan med detaljer i silver och metall passar i de flesta kök.</p>
<p>Ett prisvärt val för dig som vill börja mala själv utan att lägga mycket pengar.</p>
HTML,
			'good'    => [ 'Dig som vill börja mala själv', 'Hamburgare och köttfärs' ],
			'less'    => [ 'Dig som mal stora mängder varje vecka' ],
		],
		[
			'ean'     => '7350101118160',
			'price'   => 1990,
			'name'    => 'Nod köttkvarn 2500 W',
			'role'    => 'Mest tillbehör',
			'reviews' => [],
			'verdict' => 'DC-motor, två hastigheter och backväxel, tre malskivor samt korvhorn och kebbetillsats.',
			'why'     => <<<'HTML'
<p>Nods köttkvarn har en tystgående DC-motor med två hastigheter och backväxel. Höljet är i gjutet aluminium, vilket ger stabilitet. Tre malskivor, 3, 5 och 8 mm, följer med så att du kan anpassa grovleken.</p>
<p>Utöver korvhornet ingår en kebbetillsats, så att du även kan göra kebbe hemma. Ett bra val för dig som vill ha många möjligheter i samma maskin.</p>
HTML,
			'good'    => [ 'Korv och kebbe', 'Dig som vill kunna variera malningsgraden' ],
			'less'    => [ 'Dig som vill ha en enkel och liten kvarn' ],
		],
		[
			'ean'     => '7350101119693',
			'price'   => 699,
			'name'    => 'Mareld manuell köttkvarn i gjutjärn, storlek 8',
			'role'    => 'Bäst manuell',
			'reviews' => [],
			'verdict' => 'Förtennat gjutjärn, fästs i bordsskivan och har en hålskiva på 4,5 mm.',
			'why'     => <<<'HTML'
<p>Marelds manuella kvarn i storlek 8 är tillverkad av förtennat gjutjärn och spänns fast i bordsskivan, så att du får en stabil arbetsyta när du maler. Den medföljande hålskivan på 4,5 mm ger en jämn malning som fungerar till många sorters färs.</p>
<p>Den passar lika bra till köttbullar och burgare som till korvstoppning. Du arbetar i ett lugnt tempo och styr processen själv. Ingen el behövs.</p>
HTML,
			'good'    => [ 'Dig som vill mala utan el', 'Små till medelstora mängder' ],
			'less'    => [ 'Dig som vill mala snabbt och mycket' ],
		],
		[
			'ean'     => '4242002635125',
			'price'   => 521,
			'name'    => 'Bosch MUZ5FW1 köttkvarn',
			'role'    => 'Bäst som tillsats',
			'reviews' => [],
			'verdict' => 'Köttkvarn till Bosch MUM5-köksmaskin med hålskiva på 4,5 mm.',
			'why'     => <<<'HTML'
<p>MUZ5FW1 är en köttkvarn som monteras på köksmaskinen Bosch MUM5. Den kan mala kött, grönsaker och fisk, och i paketet ingår en hålskiva med 4,5 mm hål, en kniv, en påfyllningsbricka och en påmatare.</p>
<p>Det är ett smart val om du redan har en MUM5 hemma och inte vill ha ännu en maskin på bänken. Observera att den bara passar den serien.</p>
HTML,
			'good'    => [ 'Dig som redan har en Bosch MUM5', 'Dig som vill spara plats' ],
			'less'    => [ 'Dig som saknar en kompatibel köksmaskin' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du rätt köttkvarn</h2>
<h3>Elektrisk eller manuell</h3>
<p>En <strong>elektrisk köttkvarn</strong> mal snabbt och kräver lite kraft, vilket passar när du vill mala större mängder eller göra korv. En <strong>manuell köttkvarn</strong> vevas för hand och fästs i bordet. Den är tystare, kräver ingen el och är billig, men tar längre tid. Har du redan en köksmaskin kan en köttkvarn som tillsats vara det enklaste sättet att komma igång.</p>
<h3>Effekt och kapacitet</h3>
<p>Siffran för effekt är inte det enda som räknas, eftersom flera tillverkare anger både nominell effekt och toppeffekt. Titta i stället på hur många kilo kvarnen klarar per minut och om den har en backfunktion som hjälper om det stannar. För ett hushåll räcker en medelstark kvarn gott.</p>
<h3>Hålskivor och grovlek</h3>
<p>Hålskivan avgör hur grov färsen blir. En skiva med små hål, runt 3 mm, ger fin färs. 4,5–5 mm passar vanlig köttfärs, och 8 mm ger grov färs som passar till korv eller hamburgare med tuggmotstånd. Välj en kvarn med flera skivor om du vill variera.</p>
<h3>Korvhorn och tillbehör</h3>
<p>Ett korvhorn gör att du kan fylla tarmar med din egen blandning. Vissa modeller har även tillsatser för kebbe eller andra användningar. Kontrollera vad som ingår innan du köper.</p>
<h3>Rengöring och säkerhet</h3>
<p>Plocka isär kvarnen direkt efter användning och diska delarna noga. Gjutjärn ska torkas av direkt och får inte diskas i maskin, medan delar i plast och rostfritt ofta tål diskmaskin. Håll kött och kvarndelar kalla under malningen, och använd alltid påmataren, aldrig fingrarna.</p>
<p>Se alla <a href="/koksmaskiner/kottkvarn/">köttkvarnar</a> med aktuella priser.</p>
HTML,
	'faq'      => [
		[ 'Är det värt att köpa en köttkvarn?', 'Ja, om du lagar mycket färs, hamburgare eller korv, eftersom du själv väljer råvara, fetthalt och grovlek.' ],
		[ 'Vad ska jag välja mellan elektrisk och manuell köttkvarn?', 'Välj elektrisk om du vill mala snabbt och ofta, och manuell om du mal små mängder och vill slippa el.' ],
		[ 'Vilken hålskiva ska jag använda till köttfärs?', 'En skiva på cirka 4,5–5 mm passar de flesta rätter. Till finare färs används en mindre skiva och till grov färs en större, runt 8 mm.' ],
		[ 'Kan man göra korv med en köttkvarn?', 'Ja, om kvarnen har ett korvhorn. Du fyller tarmarna med din egen blandning efter malningen.' ],
		[ 'Vilket kött passar att mala själv?', 'Bitar med en del fett, som högrev, nacke eller bog, ger saftig färs. Skär köttet i bitar som får plats i kvarnen.' ],
		[ 'Ska köttet vara kallt när man mal det?', 'Ja, kallt kött och kalla kvarndelar ger en bättre struktur, eftersom fettet inte smetar ut.' ],
		[ 'Kan man mala annat än kött?', 'Många modeller klarar även fisk, grönsaker, bröd till ströbröd eller ost, men kontrollera alltid vad tillverkaren rekommenderar.' ],
		[ 'Hur rengör man en köttkvarn?', 'Plocka isär den och diska delarna med varmt vatten och diskmedel. Torka noga, särskilt delar i gjutjärn, som inte får diskas i maskin.' ],
		[ 'Hur länge håller malet kött i kylen?', 'Färs bör användas inom ett till två dygn, eller frysas direkt för längre förvaring.' ],
	],
];
