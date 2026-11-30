<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-kapselmaskin',
	'date'     => '2026-11-30 09:00:00',
	'keyword'  => 'kapselmaskin',
	'title'    => 'Kapselmaskin: våra 5 val',
	'excerpt'  => 'Nespresso Vertuo, Original eller en maskin som tar flera kapselsystem? Här är vår bedömning av bästa kapselmaskin hos butikerna vi samarbetar med.',
	'more_cat' => 'kapselmaskin',
	'intro'    => <<<'HTML'
<p>En kapselmaskin ger dig en färdig kopp kaffe på under en minut: sätt i kapseln, tryck på knappen och ställ koppen under. Det gör den till ett populärt val för både kontoret, sommarstugan och morgonrusningen hemma. Men kapselmaskiner är inte likadana. Systemet bestämmer vilka kapslar du kan köpa, och det avgör i sin tur smaker, koppstorlekar och vad varje kopp kostar över tid.</p>
<p>Därför börjar vi med systemet och går sedan över till modellerna. Här är våra fem val bland kapselmaskinerna hos butikerna vi samarbetar med – från en kompakt espressomaskin för litet utrymme till en maskin som låter dig skumma mjölk som på kafé.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8004399015838',
			'price'   => 1233,
			'name'    => 'Nespresso Vertuo Next',
			'role'    => 'Bäst totalt',
			'reviews' => [],
			'verdict' => 'Streckkodsläsare som anpassar bryggningen efter kapseln och sex koppstorlekar med ett knapptryck.',
			'why'     => <<<'HTML'
<p>Vertuo Next använder Nespressos Centrifusion-teknik. Maskinen läser kapselns streckkod och justerar bryggningen därefter, så du slipper ställa in något själv. Du kan välja mellan sex koppstorlekar, från en liten espresso till en stor mugg.</p>
<p>Det gör den till en bekväm allroundmaskin för hushåll där någon vill ha en kort espresso och någon annan en stor kopp. Kom ihåg att den bara tar Vertuo-kapslar.</p>
HTML,
			'good'    => [ 'Stora koppar och korta espresso', 'Dig som vill ha minimalt med krångel' ],
			'less'    => [ 'Dig som vill använda Nespresso Original-kapslar' ],
		],
		[
			'ean'     => '9355973143324',
			'price'   => 1499,
			'name'    => 'Nespresso Essenza Mini',
			'role'    => 'Bäst för små kök',
			'reviews' => [],
			'verdict' => 'Extremt kompakt maskin med två programmerbara knappar för espresso och lungo.',
			'why'     => <<<'HTML'
<p>Essenza Mini är byggd för dig som har ont om plats. Formatet är extra litet, så maskinen får plats på en smal bänk, på hemmakontoret eller i sommarstugan.</p>
<p>Två knappar räcker för det mesta: en för espresso och en för lungo, och du kan programmera hur mycket vatten varje knapp ska ge. Maskinen värms upp snabbt, vilket passar när du vill ha kaffe utan väntetid.</p>
HTML,
			'good'    => [ 'Små bänkar och stugor', 'Enkel espresso och lungo' ],
			'less'    => [ 'Dig som vill ha mjölkskum direkt i maskinen' ],
		],
		[
			'ean'     => '7044876022950',
			'price'   => 1990,
			'name'    => 'Wilfa Volo Capsule Mini',
			'role'    => 'Bäst för flexibilitet',
			'reviews' => [],
			'verdict' => 'Tre medföljande adaptrar för Nespresso-kapslar, Dolce Gusto-kapslar och espressomalet kaffe.',
			'why'     => <<<'HTML'
<p>Volo Capsule Mini är för dig som inte vill låsa dig till ett enda kapselsystem. Tre adaptrar medföljer, och med dem kan du använda både Nespresso- och Dolce Gusto-kapslar samt espressomalet kaffe.</p>
<p>Det är ett smart val om hushållet har olika favoriter, eller om du vill kunna byta mellan kapslar och eget malet kaffe utan att köpa en andra maskin.</p>
HTML,
			'good'    => [ 'Flera kapselsystem i samma maskin', 'Dig som också vill brygga malet kaffe' ],
			'less'    => [ 'Dig som vill ha ett enda system med bredast kapselutbud' ],
		],
		[
			'ean'     => '8004399331402',
			'price'   => 2390,
			'name'    => 'Nespresso CitiZ & Milk',
			'role'    => 'Bäst med mjölkskummare',
			'reviews' => [],
			'verdict' => 'Inbyggd Aeroccino-mjölkskummare, 19 bars tryck och uppvärmning på 25 sekunder.',
			'why'     => <<<'HTML'
<p>CitiZ & Milk har en Aeroccino-mjölkskummare som sitter ihop med maskinen. Den skummar varm eller kall mjölk, så du kan göra cappuccino och latte utan extra utrustning.</p>
<p>Maskinen arbetar med 19 bars tryck och är redo efter cirka 25 sekunder. Du väljer mellan två koppstorlekar: espresso på 40 ml och lungo på 110 ml. Retrodesignen gör den dessutom snygg att ha framme.</p>
HTML,
			'good'    => [ 'Cappuccino och latte', 'Dig som uppskattar design' ],
			'less'    => [ 'Dig som vill ha stora muggar' ],
		],
		[
			'ean'     => '9355973099744',
			'price'   => 7019,
			'name'    => 'Nespresso Vertuo Creatista',
			'role'    => 'Bäst för hemmabaristan',
			'reviews' => [],
			'verdict' => 'Automatiskt ångrör, tre mjölktemperaturer och tre texturer samt nio drycker.',
			'why'     => <<<'HTML'
<p>Vertuo Creatista är den mest ambitiösa maskinen i vårt urval. Den har inställningar för bland annat espresso, dubbel espresso, gran lungo, caffè latte, cappuccino, flat white och latte macchiato.</p>
<p>Det automatiska ångröret låter dig välja mellan tre temperaturer och tre texturer när du värmer mjölken, och det finns utrymme att öva på latte art. Det är maskinen för dig som vill ha kaféupplevelsen hemma och är beredd att lägga mer på den.</p>
HTML,
			'good'    => [ 'Mjölkdrycker och latte art', 'Dig som älskar kaffe' ],
			'less'    => [ 'Dig som vill ha en enkel och billig maskin' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du kapselmaskin</h2>
<h3>Börja med kapselsystemet</h3>
<p>Det viktigaste valet är systemet, eftersom det styr vilka kapslar som passar. Nespresso Original-kapslar används i Original-maskiner som Essenza Mini och CitiZ. Vertuo-kapslar passar bara Vertuo-maskiner. Dolce Gusto är ett eget system med egna kapslar. Vissa maskiner, som Wilfa Volo Capsule Mini, har adaptrar för flera system. Titta alltid på kapselsorterna du faktiskt vill dricka innan du bestämmer dig.</p>
<h3>Räkna på kostnaden per kopp</h3>
<p>Maskinen är bara en del av kostnaden. Kapslarna är den löpande utgiften, och priset per kapsel varierar mellan system och sorter. Dela kapselförpackningens pris med antalet kapslar och multiplicera med hur många koppar ni dricker i veckan, så ser du vad maskinen kostar att äga på ett år.</p>
<h3>Mjölkskummare eller inte?</h3>
<p>Dricker du mest svart kaffe och espresso klarar du dig med en enkel maskin. Vill du ha cappuccino och latte finns det två vägar: en maskin med inbyggd mjölkskummare, eller en separat <a href="/kaffe-dryck/mjolkskummare/">mjölkskummare</a> som du kan använda till alla maskiner.</p>
<h3>Storlek, vattentank och skötsel</h3>
<p>Mät bänkplatsen och kolla att det finns utrymme för att fylla på vatten. Stor vattentank betyder färre påfyllningar. Avkalka maskinen så som tillverkaren anger i bruksanvisningen, särskilt om du bor i ett område med hårt vatten. Då håller den längre och kaffet smakar bättre.</p>
<p>Se alla <a href="/kaffe-dryck/kapselmaskin/">kapselmaskiner</a> med aktuella priser, eller jämför med en <a href="/kaffe-dryck/espressomaskin/">espressomaskin</a> om du vill brygga från bönor.</p>
HTML,
	'faq'      => [
		[ 'Vilken är den bästa kapselmaskinen?', 'Det beror på vilket system du vill ha. Vertuo Next är vårt val för dig som vill ha en enkel och mångsidig maskin, och Essenza Mini för dig med lite plats.' ],
		[ 'Vad är skillnaden mellan Nespresso Original och Vertuo?', 'Original-maskiner trycker vatten genom kapseln under högt tryck och ger espresso och lungo. Vertuo snurrar kapseln i hög hastighet och kan göra både små och stora koppar. Kapslarna är inte utbytbara mellan systemen.' ],
		[ 'Går det att använda andra kapslar i en Nespresso-maskin?', 'Ja, om kapseln är gjord för Nespresso Original. Vertuo-maskiner kräver däremot Vertuo-kapslar, och alla kapslar med olika format passar inte.' ],
		[ 'Är kapselmaskin dyrare än andra kaffemaskiner?', 'Maskinen är ofta billig, men kapslarna kostar mer per kopp än malet kaffe eller bönor. Räkna på hur många koppar du dricker för att se vad som blir billigast över tid.' ],
		[ 'Kan man göra cappuccino i en kapselmaskin?', 'Ja, med en mjölkskummare. Antingen väljer du en maskin med inbyggd skummare, som CitiZ & Milk, eller använder en fristående mjölkskummare.' ],
		[ 'Hur ofta ska man avkalka en kapselmaskin?', 'Följ tillverkarens anvisningar, men räkna med några gånger om året. Hårt vatten kräver oftare avkalkning, och många maskiner har en indikator som påminner dig.' ],
		[ 'Hur stor vattentank behöver jag?', 'En liten tank räcker för en eller två personer. Dricker ni många koppar om dagen är det praktiskt med en större tank, så att du slipper fylla på hela tiden.' ],
		[ 'Vilken kapselmaskin passar för kontor eller sommarstuga?', 'En kompakt modell med få knappar passar bäst. Essenza Mini är ett exempel, eftersom den tar lite plats och är enkel att använda.' ],
		[ 'Kan en kapselmaskin brygga vanligt malet kaffe?', 'Bara om den är gjord för det. Wilfa Volo Capsule Mini har en adapter för espressomalet kaffe, men de flesta kapselmaskiner tar enbart kapslar.' ],
		[ 'Vad ska jag tänka på med kapselavfall?', 'Kapslar skapar mer avfall än bönor eller malet kaffe. Kolla hur kapslarna kan sorteras eller lämnas in för återvinning i ditt område.' ],
	],
];
