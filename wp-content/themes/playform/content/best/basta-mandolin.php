<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-mandolin',
	'date'     => '2026-11-30 09:10:00',
	'keyword'  => 'mandolin',
	'title'    => 'Mandolin: våra 5 val för jämna skivor',
	'excerpt'  => 'Gratäng, sallad, chips eller julienne? Här är vår bedömning av bästa mandolin bland modellerna hos butikerna vi samarbetar med – och hur du skär säkert.',
	'more_cat' => 'mandolin',
	'intro'    => <<<'HTML'
<p>Med en mandolin skivar du potatis till gratäng, gurka till tzatziki eller rädisor till sallad på några sekunder, och alla skivor blir lika tjocka. Det är svårt att matcha med en kniv, särskilt när det ska gå fort och du ska skära mycket. Samtidigt är mandolinen ett av de vassaste redskapen i köket, så det lönar sig att välja en modell som är stabil och har ett bra fingerskydd.</p>
<p>Vi har valt ut fem mandoliner bland butikerna vi samarbetar med: från en enkel och prisvärd modell till en med behållare och flera insatser. Längre ned går vi igenom blad, tjocklekar och säkerhet, så att du hittar en mandolin som passar det du faktiskt lagar.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0840097708089',
			'price'   => 524,
			'name'    => 'Oxo Good Grips Precision mandolin',
			'role'    => 'Bäst totalt',
			'reviews' => [],
			'verdict' => 'Kompakt mandolin med fem tjocklekar, mathållare och halkfri bas.',
			'why'     => <<<'HTML'
<p>Oxo Precision är en kompakt mandolin där du ställer in tjockleken med ett reglage på sidan. Det finns fem olika inställningar, från tunna skivor till sallad till jämna stavar för julienne.</p>
<p>Mandolinen levereras med en mathållare som håller fingrarna borta från bladet och låter dig använda hela råvaran. Basen är halkfri och handtaget ergonomiskt, och reglaget kan ställas i låst läge när den inte används. Ett tryggt allroundval.</p>
HTML,
			'good'    => [ 'Dig som vill ha kontroll över tjockleken', 'Små och medelstora mängder' ],
			'less'    => [ 'Dig som ska skiva stora mängder åt gången' ],
		],
		[
			'ean'     => '5028420001860',
			'price'   => 230,
			'name'    => 'Joseph Joseph Multi-Grip mandolin',
			'role'    => 'Bäst budget',
			'reviews' => [],
			'verdict' => 'Tre olika skivor i rostfritt stål och ett grepp som fungerar för små och stora råvaror.',
			'why'     => <<<'HTML'
<p>Multi-Grip har tre olika skivor och en halkfri spets. Det som skiljer den från många andra är precisionsgreppet: nypgreppet passar små saker som rädisor eller vitlöksklyftor, mittengreppet ger fina rundlar av morötter och gurka, och det platta greppet ger längre skivor av zucchini eller aubergine.</p>
<p>Fingrarna hålls på avstånd från bladet i rostfritt stål, och handtaget är greppvänligt. En billig men genomtänkt mandolin för dig som vill komma igång.</p>
HTML,
			'good'    => [ 'Dig som vill ha en enkel mandolin till låg kostnad', 'Olika typer av grönsaker' ],
			'less'    => [ 'Dig som skär mycket stora mängder' ],
		],
		[
			'ean'     => '4976654641110',
			'price'   => 589,
			'name'    => 'Benriner mandolin 64 mm',
			'role'    => 'Bäst för tunna skivor',
			'reviews' => [],
			'verdict' => 'Steglös inställning mellan 0,5 och 10 mm, handslipat blad och tre utbytbara blad för julienne.',
			'why'     => <<<'HTML'
<p>Benriner är en klassiker bland mandoliner. Den har steglös inställning på det raka bladet, från 0,5 till 10 mm, så att du själv bestämmer exakt hur tunna skivorna ska bli. Bladet är handslipat.</p>
<p>Tre utbytbara blad gör att du även kan strimla grönsaker i tre grovlekar. Undertill finns ett glidskydd, och en klack gör att du kan lägga mandolinen mot en skål så att skivorna landar direkt i den. Fingerskydd medföljer och ska användas.</p>
HTML,
			'good'    => [ 'Mycket tunna, jämna skivor', 'Julienne och strimlor i flera grovlekar' ],
			'less'    => [ 'Dig som vill ha fasta tjockleksinställningar' ],
		],
		[
			'ean'     => '4960664452965',
			'price'   => 294,
			'name'    => 'Kyocera mandolin med keramiskt blad',
			'role'    => 'Bäst enkel',
			'reviews' => [],
			'verdict' => 'Ingen montering, tjocklek från 0,5 till 3 mm och ett keramiskt blad.',
			'why'     => <<<'HTML'
<p>Kyoceras mandolin kräver ingen montering. Du ställer in önskad tjocklek mellan 0,5 och 3 mm, och bladet är av keramik, ett material som är känt för att hålla skärpan. Mandolinen kan ställas i fyra lägen för bättre användarvänlighet.</p>
<p>Den passar bra för dig som vill skiva potatis, rödbetor eller jordärtskockor tunt, exempelvis till egna grönsakschips i ugnen.</p>
HTML,
			'good'    => [ 'Dig som vill börja enkelt', 'Chips och tunna skivor' ],
			'less'    => [ 'Dig som vill ha julienne och strimlor' ],
		],
		[
			'ean'     => '4000530632241',
			'price'   => 899,
			'name'    => 'WMF mandolinjärn med behållare och 3 insatser',
			'role'    => 'Bäst för stora mängder',
			'reviews' => [],
			'verdict' => 'Rostfritt stål, 37 cm lång, med behållare och tre insatser.',
			'why'     => <<<'HTML'
<p>WMF:s mandolinjärn är byggt för effektivt arbete. Det är 37 cm långt och 12,5 cm brett, vilket ger gott om skärsträcka, och i paketet ingår en behållare och tre insatser.</p>
<p>Behållaren samlar upp det du skär, så att köksbänken hålls ren. Det är ett bra val om du ofta lagar gratäng eller andra rätter där du skivar mycket potatis.</p>
HTML,
			'good'    => [ 'Gratänger och stora mängder', 'Dig som vill ha behållare och flera insatser' ],
			'less'    => [ 'Små kök med lite förvaringsutrymme' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du rätt mandolin</h2>
<h3>Typ av mandolin</h3>
<p>Det finns två huvudtyper. <strong>Handhållna mandoliner</strong> är kompakta och lätta att förvara, och du håller dem över en skål eller skärbräda. <strong>Mandoliner på fot</strong> står stadigt och passar för större mängder. Skär du mest till sallad och snabba rätter räcker en handhållen. Lagar du ofta gratäng eller storkok är en större modell med behållare smidigare.</p>
<h3>Justerbar tjocklek</h3>
<p>En bra mandolin låter dig ändra tjockleken. Ett steglöst reglage ger mest kontroll, medan fasta lägen är enklare att komma ihåg. Tunna skivor passar sallad och chips, medan lite tjockare skivor håller formen i en gratäng.</p>
<h3>Blad och insatser</h3>
<p>Raka blad ger plana skivor, medan V-formade blad skär mjukare genom saftiga grönsaker som tomat. Extra insatser gör att du även kan strimla eller göra julienne. Rostfritt stål är det vanligaste materialet, och keramiska blad används av vissa tillverkare.</p>
<h3>Säkerhet</h3>
<p>Bladen är mycket vassa. Välj en mandolin med fingerskydd eller mathållare och använd den varje gång, även när du har bråttom. En halkfri bas eller sugkoppar håller mandolinen på plats. Skär inte ända ned till slutet av råvaran utan spara de sista centimetrarna.</p>
<h3>Rengöring och förvaring</h3>
<p>Skölj mandolinen direkt efter användning, innan matrester torkar fast. Många modeller kan diskas i maskin, men bladen håller längre skärpan med handdisk. Förvara den med bladet skyddat eller i låst läge.</p>
<p>Se alla <a href="/knivar-redskap/mandolin/">mandoliner</a> med aktuella priser.</p>
HTML,
	'faq'      => [
		[ 'Vad används en mandolin till i köket?', 'En mandolin används för att skiva, strimla och göra julienne av grönsaker, frukt och rotfrukter, till exempel potatis till gratäng, gurka eller fänkål.' ],
		[ 'Är det farligt att använda en mandolin?', 'Det kan vara det, eftersom bladen är mycket vassa, men med fingerskydd, halkfri bas och lugna rörelser blir det betydligt säkrare.' ],
		[ 'Hur tunna skivor kan man göra med en mandolin?', 'Det beror på modellen. Många går ned till ungefär en halv millimeter, och vissa kan ställas in upp till flera millimeter.' ],
		[ 'Behöver man ett fingerskydd?', 'Ja, du bör alltid använda fingerskydd eller mathållare, eftersom det håller fingrarna borta från bladet.' ],
		[ 'Kan man skiva tomat med en mandolin?', 'Ja, men tomaten bör vara fast och bladet vasst. Ett V-format blad skär ofta mjukare genom saftiga råvaror.' ],
		[ 'Hur rengör man en mandolin?', 'Skölj den direkt efter användning och diska med en borste så att du inte kommer åt bladet med fingrarna. Många modeller tål även diskmaskin, men kontrollera alltid detta först.' ],
		[ 'Vad är skillnaden mellan mandolin och rivjärn?', 'Mandolinen ger hela, jämna skivor eller strimlor, medan ett rivjärn skapar små flagor eller strimlor.' ],
		[ 'Hur länge håller bladen på en mandolin?', 'Det beror på material och användning. Hantera bladet varsamt, undvik hårda föremål och handdiska för att behålla skärpan längre.' ],
		[ 'Vilken mandolin passar en liten budget?', 'Välj en handhållen modell med fingerskydd och reglerbar tjocklek, då får du de viktigaste funktionerna utan att betala för extra insatser.' ],
	],
];
