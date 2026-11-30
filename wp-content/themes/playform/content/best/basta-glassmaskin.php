<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-glassmaskin',
	'date'     => '2026-11-30 09:00:00',
	'keyword'  => 'glassmaskin',
	'title'    => 'Glassmaskin: våra 5 val',
	'excerpt'  => 'Frysskål eller kompressor? Här är vår bedömning av bästa glassmaskin hos butikerna vi samarbetar med, från enkel frysskål till maskin med egen kylning.',
	'more_cat' => 'glassmaskin',
	'intro'    => <<<'HTML'
<p>Hemmagjord glass är något helt annat än det som ligger i frysdisken. Du bestämmer själv sötman, fettet och smaken, och du kan göra sorbet, frozen yoghurt eller mjukglass av precis det du har hemma. Den stora frågan när du ska välja glassmaskin är hur maskinen får kylan: antingen fryser du en skål i förväg, eller så har maskinen en egen kompressor som kyler under tiden.</p>
<p>Det valet styr nästan allt annat – pris, tid, spontanitet och hur stor serie du kan göra efter varandra. Vi har gått igenom glassmaskinerna hos butikerna vi samarbetar med och valt fem som täcker de vanligaste behoven: den billiga instegsmaskinen, den kompakta för små portioner, kompressormaskinerna för dig som vill göra glass när suget kommer, och en modell med många inställningar för dig som gillar att experimentera.</p>
<p>Alla val är vår bedömning utifrån butikernas produktdata och generell köpvägledning. Vi har inte provat maskinerna själva.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7044876099983',
			'price'   => 2790,
			'name'    => 'Wilfa ICMS-C15 glassmaskin',
			'role'    => 'Bäst totalt',
			'reviews' => [],
			'verdict' => 'Helautomatisk kompressor som fryser själv, så att glassen är klar på ungefär en timme utan att du fryser något i förväg.',
			'why'     => <<<'HTML'
<p>Wilfas glassmaskin har en inbyggd kompressor, vilket betyder att den kyler råvarorna under omrörningen. Det finns ingen skål att förfrysa – du fyller på glassmeten, trycker på start och har färdig glass efter cirka en timme.</p>
<p>Det gör den till en maskin man faktiskt använder, eftersom du slipper planera dagen innan. Utsidan är i rostfritt stål, vilket ger en tålig och stilren apparat som får stå framme på bänken.</p>
HTML,
			'good'    => [ 'Dig som vill göra glass spontant', 'Dig som vill slippa förfrysta skålar' ],
			'less'    => [ 'Dig som bara gör glass någon gång per år' ],
		],
		[
			'ean'     => '7391091858148',
			'price'   => 549,
			'name'    => 'Champion Glassmaskin 1,5 liter',
			'role'    => 'Bäst budget',
			'reviews' => [],
			'verdict' => 'Enkel maskin med löstagbar frysskål på 1,5 liter – glassen blir klar på cirka 15–30 minuter när skålen är ordentligt nedfryst.',
			'why'     => <<<'HTML'
<p>Champions glassmaskin är en klassisk modell med frysskål. Skålen ska ligga i frysen i minst åtta timmar innan du börjar, och när den är kall tar själva glasstillverkningen ungefär 15–30 minuter.</p>
<p>Med 1,5 liter finns det plats för glass till både familj och gäster. Du kan göra sorbet, frozen yoghurt eller vanlig glass med den smak du själv väljer. Ett bra sätt att prova hobbyn utan att satsa mycket.</p>
HTML,
			'good'    => [ 'Första glassmaskinen', 'Familjer som vill ha större portioner billigt' ],
			'less'    => [ 'Dig som vill göra flera satser efter varandra' ],
		],
		[
			'ean'     => '3030050194173',
			'price'   => 766,
			'name'    => 'Cuisinart Solo Scoops glassmaskin',
			'role'    => 'Bäst för små portioner',
			'reviews' => [],
			'verdict' => 'Kompakt maskin med frysskål för personliga portioner, som inte tar mycket plats och minskar matsvinnet.',
			'why'     => <<<'HTML'
<p>Cuisinart Solo Scoops är gjord för den som inte vill ha en stor apparat på bänken. Den kompakta frysskålen placeras i frysen över natten, och sedan är maskinen redo när kvällsfilmen närmar sig.</p>
<p>Eftersom du gör mindre mängder behöver du inte blanda mer än vad som går åt, vilket minskar risken att det blir rester som fastnar i frysen.</p>
HTML,
			'good'    => [ 'Små hushåll', 'Dig med begränsat bänkutrymme' ],
			'less'    => [ 'Barnkalas och större sällskap' ],
		],
		[
			'ean'     => '4011833302809',
			'price'   => 2467,
			'name'    => 'Steba IC150 Glassmaskin 1,5 liter',
			'role'    => 'Bäst för stora satser',
			'reviews' => [],
			'verdict' => 'Självkylande kompressor, 1,5 liter och plats för cirka 20 glasskulor – med lock för att tillsätta ingredienser under processen.',
			'why'     => <<<'HTML'
<p>Steba IC150 har en helautomatisk, självkylande kompressor och kan nå ner till -35 grader. Det ger glass med jämn textur, och maskinen skyddar motorn för lång livslängd.</p>
<p>Formen på 1,5 liter räcker till ungefär 20 kulor åt gången och är lätt att lyfta ut vid rengöring. Locket gör att du kan lägga i nötter, bitar av choklad eller bär medan glassen vispas.</p>
HTML,
			'good'    => [ 'Större familjer och middagsbjudningar', 'Dig som vill ha kompressor utan toppris' ],
			'less'    => [ 'Dig med litet kök och lite bänkyta' ],
		],
		[
			'ean'     => '9312432030076',
			'price'   => 4990,
			'name'    => 'Sage Glassmaskin The Smart Scoop',
			'role'    => 'Bäst för den som vill experimentera',
			'reviews' => [],
			'verdict' => '12 inställningar, LCD-skärm och en funktion som känner av glassens konsistens – för frozen yoghurt, sorbet, gelato och vanlig glass.',
			'why'     => <<<'HTML'
<p>Sage The Smart Scoop har hela tolv inställningar och styrs via en LCD-skärm där du väljer program, temperatur och tid. Maskinen känner av vilken konsistens glassen har och anpassar sig, så att sorbet och gräddglass kan göras på olika sätt.</p>
<p>En pre-cool-funktion kyler ner maskinen till -30 grader innan du börjar bearbeta glassen. Vill du styra allt själv går det också. En maskin för den som tycker att glasstillverkning är ett intresse och inte bara en dessert.</p>
HTML,
			'good'    => [ 'Glassentusiaster', 'Dig som vill finjustera konsistensen' ],
			'less'    => [ 'Dig som bara vill ha enkel glass utan fler val' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du glassmaskin</h2>
<h3>Frysskål eller kompressor</h3>
<p>Det här är den viktigaste skillnaden. En maskin med frysskål är billig och enkel: skålen ligger i frysen i minst åtta timmar, ibland ett helt dygn, och när den är kall rör maskinen om glassmeten tills den stelnar. Nackdelen är att skålen tinar under tiden, så en andra sats kräver att du fryser om skålen. En kompressormaskin kyler själv och kan göra glass på en timme utan förberedelse, vilket är mycket smidigare men också dyrare och större.</p>
<h3>Volym</h3>
<p>1,5 liter är en vanlig storlek och räcker till en familj. Mindre skålar på några deciliter passar den som vill göra enstaka portioner. Tänk på att glassen ökar i volym när luft vispas in, så fyll aldrig skålen till kanten.</p>
<h3>Vad vill du göra?</h3>
<p>De flesta maskiner klarar glass, sorbet och frozen yoghurt. Vill du ha mjukglass som i en kiosk finns särskilda mjukglasmaskiner. Har du en köksmaskin hemma kan det finnas ett glasstillbehör till den, men tänk på att det oftast också kräver en förfrusen skål.</p>
<h3>Rengöring och förvaring</h3>
<p>Löstagbara delar som tål diskning gör vardagen enklare. Frysskålar tar plats i frysen, så mät utrymmet innan du köper. Kompressormaskiner är tyngre och behöver en fast plats på bänken eller i skåpet.</p>
<h3>Tips för bättre glass</h3>
<p>Kyl glassmeten i kylen innan du häller i den – ju kallare den är, desto snabbare och krämigare blir resultatet. Lite fett från grädde eller äggula ger mjukare glass, medan sorbet ofta behöver lite socker för att inte bli stenhård i frysen.</p>
<p>Se alla <a href="/ugnar-apparater/glassmaskin/">glassmaskiner</a> med aktuella priser.</p>
HTML,
	'faq'      => [
		[ 'Vad är bäst, glassmaskin med frysskål eller kompressor?', 'En maskin med kompressor är smidigast eftersom du inte behöver förfrysa något, men en frysskål räcker gott om du gör glass ibland och vill hålla nere kostnaden.' ],
		[ 'Hur lång tid tar det att göra glass i en glassmaskin?', 'Själva omrörningen tar vanligtvis 15–60 minuter beroende på modell, men maskiner med frysskål kräver dessutom att skålen legat i frysen i minst åtta timmar.' ],
		[ 'Hur länge ska frysskålen ligga i frysen?', 'Minst åtta timmar, och helst över natten; vissa tillverkare rekommenderar upp till ett dygn, så följ alltid instruktionerna för just din maskin.' ],
		[ 'Kan man göra sorbet i en glassmaskin?', 'Ja, de flesta glassmaskiner klarar sorbet av frukt och bär, och många klarar även frozen yoghurt.' ],
		[ 'Hur stor glassmaskin behöver jag?', 'För en familj räcker oftast en maskin på cirka 1,5 liter, medan en mindre modell passar om du bara vill göra en eller två portioner åt gången.' ],
		[ 'Kan man göra flera satser glass efter varandra?', 'Med en kompressormaskin ja, eftersom den kyler hela tiden, medan en frysskål måste frysas om mellan varje sats.' ],
		[ 'Hur rengör man en glassmaskin?', 'Lyft ur skålen och de löstagbara delarna och diska dem för hand eller i diskmaskin om tillverkaren tillåter det, och torka av motordelen med en fuktig trasa.' ],
		[ 'Varför blir hemmagjord glass hård i frysen?', 'Glass med lite fett eller socker fryser till en hård massa, så tillsätt grädde eller lite extra socker, och låt glassen stå en stund i rumstemperatur innan servering.' ],
		[ 'Behöver man en glassmaskin för att göra glass?', 'Nej, du kan göra glass utan maskin, men en glassmaskin vispar in luft under frysningen och ger en mjukare och krämigare textur med mindre jobb.' ],
		[ 'Hur länge håller hemmagjord glass?', 'Hemmagjord glass är som godast de första dagarna, och förvarad i en tät behållare i frysen håller den sig ofta några veckor.' ],
	],
];
