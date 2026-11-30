<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-elvisp',
	'date'     => '2026-11-30 09:00:00',
	'keyword'  => 'elvisp',
	'title'    => 'Elvisp: våra 5 val',
	'excerpt'  => 'Grädde, äggvita, kaksmet och deg. Här är vår bedömning av bästa elvisp hos butikerna vi samarbetar med.',
	'more_cat' => 'handmixer',
	'intro'    => <<<'HTML'
<p>En elvisp gör bakningen lättare. Grädden blir fluffig på någon minut, äggvitorna står i hårda toppar och kaksmeten blir slät utan att du tappar orken i armen. Den tar lite plats, är snabb att plocka fram och kostar betydligt mindre än en köksassistent.</p>
<p>Det som skiljer modellerna åt är effekt, antal hastigheter, vikt och vilka vispar som följer med. Här är våra fem val bland elvisparna hos butikerna vi samarbetar med, från en enkel budgetmodell till en maskin som också kan hacka och mixa.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7044876027122',
			'price'   => 629,
			'name'    => 'Wilfa Mix HM1B-500',
			'role'    => 'Bäst totalt',
			'reviews' => [],
			'verdict' => '500 W, fem hastigheter, boost-knapp och förvaring av vispar på själva enheten.',
			'why'     => <<<'HTML'
<p>Wilfa Mix har en motor på 500 watt och fem hastighetsinställningar, från försiktig blandning till snabb vispning av äggvita. När du behöver full fart finns en boost-knapp.</p>
<p>Handtaget är bekvämt och vikten låg, så du slipper trötta armar. Tillbehören kan förvaras på själva enheten, vilket gör att du alltid hittar dem.</p>
HTML,
			'good'    => [ 'Grädde, äggvita och kaksmet', 'Dig som vill ha en balanserad allroundvisp' ],
			'less'    => [ 'Dig som vill ha trådlös frihet' ],
		],
		[
			'ean'     => '8710103795582',
			'price'   => 329,
			'name'    => 'Philips HR3740',
			'role'    => 'Bäst för budgeten',
			'reviews' => [],
			'verdict' => '450 W, fem hastigheter plus turbo och dubbla ballongvispar och degkrokar.',
			'why'     => <<<'HTML'
<p>Philips HR3740 är en rak och prisvärd elvisp med en motor på 450 watt. Du får fem hastigheter och en turbofunktion.</p>
<p>Den levereras med dubbla ballongvispar och degkrokar, så du kan blanda smet, vispa grädde och knåda lättare degar. Ett bra förstaval om du bara bakar då och då.</p>
HTML,
			'good'    => [ 'Nybörjare och sporadiskt bak', 'Lågt pris' ],
			'less'    => [ 'Tung deg och långa pass' ],
		],
		[
			'ean'     => '8021098006707',
			'price'   => 899,
			'name'    => 'Braun MultiMix 3 HM3235',
			'role'    => 'Bäst för tyst körning',
			'reviews' => [],
			'verdict' => '550 W, vertikalt placerad motor, steglös hastighet och mjukstart.',
			'why'     => <<<'HTML'
<p>Braun MultiMix 3 har en vertikal motorplacering som riktar tyngden ned mot skålen, vilket avlastar armen och ger ett ergonomiskt grepp.</p>
<p>Motorn på 550 watt är konstruerad för att vara tystgående, och hastigheten ställs steglöst. En mjukstart minskar stänket i början, så att inte smeten hamnar på bänken.</p>
HTML,
			'good'    => [ 'Dig som är ljudkänslig', 'Längre vispningar' ],
			'less'    => [ 'Dig som vill ha extra tillbehör som hackare' ],
		],
		[
			'ean'     => '4242005297061',
			'price'   => 1199,
			'name'    => 'Bosch MFQ4980B',
			'role'    => 'Bäst med tillbehör',
			'reviews' => [],
			'verdict' => '850 W med vispar, degkrokar, minihackare, stavmixer och mixerbägare.',
			'why'     => <<<'HTML'
<p>Bosch MFQ4980B är mer än en elvisp. Förutom två vispar och två degkrokar ingår minihackare, stavmixer och mixerbägare. Det gör den till en liten köksmaskin i ett paket.</p>
<p>Visparna har små kulor som ger mer luft i smeten, och degkrokarna i rostfritt stål hanterar tyngre degar. Vikten är 1,8 kilo, vilket gör den lätt att hantera.</p>
HTML,
			'good'    => [ 'Dig som vill ha flera redskap i ett', 'Tyngre deg' ],
			'less'    => [ 'Dig som vill ha så lite att förvara som möjligt' ],
		],
		[
			'ean'     => '5413184907259',
			'price'   => 1499,
			'name'    => 'KitchenAid 5KHM6118',
			'role'    => 'Bäst premiumval',
			'reviews' => [],
			'verdict' => 'Sex hastigheter, tyst DC-motor, LED-indikator och 8-trådig Pro-visp.',
			'why'     => <<<'HTML'
<p>KitchenAid 5KHM6118 har en DC-motor som är tyst men kraftfull, och sex hastigheter. En LED-indikator visar vilken hastighet du använder.</p>
<p>Två Flex Edge-vispar och en 8-trådig Pro-visp medföljer, och du får en förvaringsklämma. Sladden är lås- och vridbar, så du når ingredienserna från alla håll. Ett val för dig som bakar ofta och uppskattar design.</p>
HTML,
			'good'    => [ 'Frekvent bakning', 'Design och finish' ],
			'less'    => [ 'Dig som söker ett lågt pris' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du elvisp</h2>
<h3>Effekt och hastigheter</h3>
<p>Watt är ett mått på motorns kraft. För grädde, äggvita och kaksmet räcker 400–500 W. Ska du knåda tyngre degar bör du välja en starkare motor och degkrokar. Fler hastigheter ger bättre kontroll, och en turbo- eller boostknapp är användbar när du vill ha full fart snabbt.</p>
<h3>Vispar och degkrokar</h3>
<p>Ballongvispar luftar grädde och äggvita, medan degkrokar knådar jäst- och brödsmet. Kolla att de tillbehör du behöver ingår. Vispar i rostfritt stål är lätta att hålla rena och tål diskmaskin.</p>
<h3>Vikt och grepp</h3>
<p>Du håller elvispen i handen hela tiden, så vikt och handtag spelar roll. Kolla att handtaget sitter bra i handen och att maskinen inte känns för tung för längre pass.</p>
<h3>Sladd eller sladdlös?</h3>
<p>En sladdlös elvisp ger frihet vid bänken och serveringsbordet, men batteriet begränsar tiden. För större smetmängder är en sladdmodell tryggare.</p>
<h3>Elvisp eller köksassistent?</h3>
<p>Bakar du sällan eller har lite plats räcker en elvisp långt. Bakar du bröd ofta och i stora mängder är en <a href="/koksmaskiner/koksassistent/">köksassistent</a> bekvämare. Behöver du bara mixa soppa kan en <a href="/koksmaskiner/stavmixer/">stavmixer</a> räcka.</p>
<p>Se alla <a href="/koksmaskiner/handmixer/">elvispar</a> med aktuella priser.</p>
HTML,
	'faq'      => [
		[ 'Vilken elvisp är bäst?', 'Wilfa Mix HM1B-500 är vårt val för dig som vill ha en balanserad elvisp till vardagsbak. Philips HR3740 passar om du vill ha ett lågt pris.' ],
		[ 'Hur många watt behöver en elvisp?', '400–500 W räcker för grädde, äggvita och kaksmet. Knådar du tyngre degar ofta är en elvisp med högre effekt och degkrokar ett bättre val.' ],
		[ 'Kan man knåda deg med elvisp?', 'Ja, med degkrokar och för lättare degar. Tunga brödsmet och stora mängder belastar motorn, så där är en köksassistent ett bättre val.' ],
		[ 'Kan man vispa grädde med elvisp?', 'Ja, det är ett av de vanligaste användningsområdena. Använd ballongvispar, kall grädde och en kall skål, och vispa tills toppar bildas.' ],
		[ 'Vad är skillnaden mellan elvisp och handmixer?', 'Det är samma sak. Elvisp är det vanligaste svenska ordet, medan handmixer används om samma typ av handhållen maskin.' ],
		[ 'Hur många hastigheter behövs?', 'Fem eller sex hastigheter räcker för de flesta. Låg fart används för att blanda torra ingredienser och hög fart för grädde och äggvita.' ],
		[ 'Är sladdlös elvisp bra?', 'Den är praktisk och flexibel, men batteriet begränsar hur länge du kan vispa. Den passar för mindre mängder och dig som vill flytta runt fritt.' ],
		[ 'Hur rengör jag en elvisp?', 'Ta bort vispar och degkrokar och diska dem för hand eller i diskmaskin om tillverkaren tillåter det. Torka av motordelen med en fuktig trasa, och doppa den aldrig i vatten.' ],
		[ 'Kan jag vispa äggvita med elvisp?', 'Ja, med ballongvispar och en helt ren och torr skål. Börja på låg fart och öka gradvis tills vitan blir fast.' ],
		[ 'När är det värt att köpa en dyrare elvisp?', 'När du bakar ofta och vill ha tystare gång, bättre grepp och fler tillbehör. För enstaka bak räcker en enklare modell.' ],
	],
];
