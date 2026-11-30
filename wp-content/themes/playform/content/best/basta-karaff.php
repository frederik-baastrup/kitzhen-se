<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-karaff',
	'date'     => '2026-11-30 09:00:00',
	'keyword'  => 'karaff',
	'title'    => 'Karaff: våra 5 val för vin och vatten',
	'excerpt'  => 'Dekantering av rödvin, kallt vatten i kylen eller en vacker karaff på bordet? Här är vår bedömning av bästa karaff bland modellerna hos butikerna vi samarbetar med.',
	'more_cat' => 'karaff',
	'intro'    => <<<'HTML'
<p>En karaff gör mer än att se snygg ut på middagsbordet. Hälls ett fylligt rödvin över i en karaff får det luft, och bubblor eller bottensats lämnas kvar. En glaskaraff med kallt vatten och citronskivor är dessutom ett enkelt sätt att få hela familjen att dricka mer vatten än när det står en plastflaska på bordet.</p>
<p>Karaffer finns i oändligt många former, och det är lätt att välja på utseendet och sedan upptäcka att öppningen är för trång för att diska eller att volymen inte räcker till en hel flaska. Därför har vi valt ut fem karaffer med olika syften och prisnivåer bland butikerna vi samarbetar med. Längre ned går vi igenom storlek, form, material och skötsel, så att du kan välja rätt även om din favorit inte finns med här.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5709554155901',
			'price'   => 194,
			'name'    => 'Aida Connoisseur karaff 1,25 liter',
			'role'    => 'Bäst budget',
			'reviews' => [],
			'verdict' => 'Rymlig karaff i blyfri kristall på 1,25 liter som tål diskmaskin.',
			'why'     => <<<'HTML'
<p>Aida Connoisseur rymmer 1,25 liter, vilket räcker till en hel flaska vin med marginal, eller till en rejäl mängd vatten när du dukar för flera. Karaffen är tillverkad av blyfri kristall och har en klassisk, tidlös form som fungerar till både vardag och fest.</p>
<p>Den tål diskmaskin, vilket är ett stort plus för en karaff som ska användas ofta. Ett prisvärt val om du vill komma igång med dekantering eller bara vill ha en snygg vattenkaraff utan att lägga mycket pengar.</p>
HTML,
			'good'    => [ 'Dig som vill ha en rymlig karaff till låg kostnad', 'Både vin och vatten i samma karaff' ],
			'less'    => [ 'Dig som vill ha en karaff med särskilt bred botten för kraftig luftning' ],
		],
		[
			'ean'     => '5709846030237',
			'price'   => 338,
			'name'    => 'Stelton Cool-it vattenkaraff 1,5 liter',
			'role'    => 'Bäst för vatten i kylen',
			'reviews' => [],
			'verdict' => 'Borosilikatglas på 1,5 liter med silikonkula som öppnas och stängs med ett vipp.',
			'why'     => <<<'HTML'
<p>Cool-it är gjord för kylskåpet. Karaffen på 1,5 liter är tillverkad i borosilikatglas och har en kork i silikon. Du vippar ner silikonkulan i toppen när du ska hälla och vippar tillbaka den för att stänga, vilket gör att du kan hälla med en hand.</p>
<p>Det är en praktisk karaff för vatten, saft och hemmagjord dryck med frukt. Den kan diskas i maskin, så den är lätt att hålla ren.</p>
HTML,
			'good'    => [ 'Dig som vill ha kallt vatten i kylen', 'Hushåll där någon ofta häller med bara en hand ledig' ],
			'less'    => [ 'Dig som vill dekantera rödvin' ],
		],
		[
			'ean'     => '4000530471000',
			'price'   => 499,
			'name'    => 'WMF dekanteringskaraff 1,5 liter',
			'role'    => 'Bäst totalt för vin',
			'reviews' => [],
			'verdict' => 'Slank hals och extra bred botten som ger vinet stor kontakt med luften.',
			'why'     => <<<'HTML'
<p>WMF:s dekanteringskaraff är byggd för just luftning. Halsen är slank, medan botten är extra bred, så att vinet får så stor yta som möjligt mot syret när du fyller på. Volymen på 1,5 liter ger plats för en hel flaska och lite till.</p>
<p>Formen är enkel att hälla ur och den passar bra till rödvin som behöver öppna sig innan det serveras. Ett tryggt val för dig som vill ha en riktig dekanteringskaraff utan att köpa en designikon.</p>
HTML,
			'good'    => [ 'Rödvin som behöver luft', 'Dig som vill ha en klassisk dekanteringskaraff' ],
			'less'    => [ 'Dig som mest vill ha en karaff för vatten' ],
		],
		[
			'ean'     => '9006206513215',
			'price'   => 479,
			'name'    => 'Riedel Merlot karaff 97 cl',
			'role'    => 'Bäst för vinälskaren',
			'reviews' => [],
			'verdict' => 'Vinkaraff från glastillverkaren Riedel, 97 cl och 24 cm hög.',
			'why'     => <<<'HTML'
<p>Riedel har tillverkat glas för vin i över 250 år och är ett av de mest välkända namnen bland vinglas och karaffer. Merlot-karaffen rymmer 97 cl och är 24 cm hög, så den tar en hel flaska vin och står stadigt på bordet.</p>
<p>Passar dig som redan har Riedel-glas hemma eller vill ha ett namn du känner igen på bordet. Volymen gör den lämplig både för luftning och för att servera.</p>
HTML,
			'good'    => [ 'Vinintresserade', 'Dig som vill ha ett välkänt namn' ],
			'less'    => [ 'Dig som vill ha ett lock och kyla i kylskåpet' ],
		],
		[
			'ean'     => '0026102256138',
			'price'   => 1099,
			'name'    => 'Chef & Sommelier Open Up dekanteringskaraff 1,4 liter',
			'role'    => 'Bäst för fylliga viner',
			'reviews' => [],
			'verdict' => 'Kristallkaraff på 1,4 liter med exceptionellt bred botten för snabb luftning.',
			'why'     => <<<'HTML'
<p>Open Up är en dekanteringskaraff i kristall med en mycket bred botten. Den breda formen ökar den yta där vinet möter syret, vilket gör att fylliga viner med strama tanniner mjukas upp snabbare. Karaffen rymmer 1,4 liter.</p>
<p>Kristallen är genomskinlig, så du kan se vinets färg och konsistens när du häller. Det är ett val för dig som dekanterar ofta och vill ha ett redskap som gör jobbet.</p>
HTML,
			'good'    => [ 'Fylliga rödviner', 'Dig som dekanterar regelbundet' ],
			'less'    => [ 'Vardagsbruk där en enklare karaff räcker' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du rätt karaff</h2>
<h3>Vad ska karaffen användas till?</h3>
<p>Det första du ska bestämma är syftet. En <strong>dekanteringskaraff</strong> har ofta en bred botten och en slank hals, för att vinet ska få så stor yta mot luften som möjligt. En <strong>vattenkaraff</strong> är mer rak, ofta med lock eller propp, och görs för att stå i kylen. Är du osäker kan du välja en mellanform som fungerar till både och, men vill du dekantera kraftiga rödviner lönar det sig att välja en karaff som är gjord för det.</p>
<h3>Storlek</h3>
<p>En normal vinflaska rymmer 75 cl. Välj därför en karaff på minst en liter, så att hela flaskan får plats utan att det blir fullt till brädden och luften inte har någon yta att verka på. Till vatten och saft passar 1–1,5 liter bra för en vanlig middag. Tänk också på kylskåpet: en hög, smal karaff får plats i dörren, medan en bred karaff kräver en hylla.</p>
<h3>Material</h3>
<p>Kristall och glas är tåliga mot lukt och smaker och gör att du ser dryckens färg. Kristall är ofta tunnare och finare men kräver mer försiktighet vid diskning. Borosilikatglas klarar större temperaturskillnader och är därför bra för karaffer som går från kylskåp till bord. Läs i produktbeskrivningen om karaffen tål diskmaskin, det avgör hur ofta du kommer att orka använda den.</p>
<h3>Form och hälltut</h3>
<p>En bra karaff ska gå att hälla ur utan att droppa. Titta efter en tydlig hälltut eller kant. Bred botten ger mer luftning, men är svårare att få ren på insidan. Ska du dekantera ofta kan en karaffborste eller diskkulor underlätta, och karaffen ska torka upp och ned så att inga fläckar bildas.</p>
<h3>Vård och rengöring</h3>
<p>Diska karaffen direkt efter användning, särskilt efter rödvin, så att färg och sediment inte hinner torka fast. Använd inte starka rengöringsmedel som lämnar smak, och låt karaffen torka ordentligt innan den ställs undan. Små mängder ris eller diskkulor och varmt vatten får bort mycket av det som sitter fast.</p>
<p>Se alla <a href="/dukning-servering/karaff/">karaffer</a> med aktuella priser.</p>
HTML,
	'faq'      => [
		[ 'Vad är skillnaden mellan en karaff och en dekanteringskaraff?', 'En dekanteringskaraff har en bred botten och är gjord för att ge vinet så mycket luft som möjligt, medan en vanlig karaff främst används för servering av vin, vatten eller saft.' ],
		[ 'Hur stor karaff behöver jag till en flaska vin?', 'Välj en karaff på minst en liter, eftersom en vinflaska rymmer 75 cl och vinet behöver plats för att få luft.' ],
		[ 'Hur länge ska vin stå i karaff?', 'Yngre och kraftiga rödviner mår ofta bra av en till två timmar, medan äldre viner är känsligare och behöver kortare tid, ofta bara tillräckligt för att separera bottensatsen.' ],
		[ 'Kan man ha vatten i en vinkaraff?', 'Ja, en rengjord karaff fungerar bra för vatten, men tänk på att det blir svårare att få bort vinlukt om karaffen har stått länge med vin.' ],
		[ 'Kan man diska en karaff i diskmaskin?', 'Det beror på modellen. Många karaffer i glas och kristall tål diskmaskin, men kontrollera alltid produktinformationen innan du lägger in den.' ],
		[ 'Hur rengör man en karaff med smal hals?', 'Fyll den med varmt vatten och en liten mängd diskmedel eller diskkulor, skaka försiktigt och skölj noga, eller använd en karaffborste.' ],
		[ 'Behöver vitt vin dekanteras?', 'Oftast inte, men vissa fylliga vita viner kan bli bättre av luft, och karaffen kan även användas för att hålla vinet kallt vid bordet.' ],
		[ 'Vilket material är bäst för en karaff?', 'Kristall och glas är de vanligaste. Kristall ger ett tunnare och finare uttryck, medan borosilikatglas är tåligare mot temperaturskiftningar.' ],
		[ 'Hur förvarar man en karaff?', 'Låt den torka med öppningen nedåt på ett ställ eller en ren handduk, och förvara den stående med öppningen uppåt så att den inte tar skada.' ],
	],
];
