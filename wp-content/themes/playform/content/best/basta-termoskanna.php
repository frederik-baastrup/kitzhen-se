<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-termoskanna',
	'date'     => '2026-11-30 09:40:00',
	'keyword'  => 'termoskanna',
	'title'    => 'Termoskanna: våra 5 val',
	'excerpt'  => 'Glasinsats eller rostfritt stål, 0,5 eller 1 liter? Här är vår bedömning av bästa termoskanna hos butikerna vi samarbetar med.',
	'more_cat' => 'termoskanna',
	'intro'    => <<<'HTML'
<p>En bra termoskanna håller kaffet varmt genom hela förmiddagsmötet, brunchen eller utflykten, utan att du behöver värma om. Det låter enkelt, men kannorna skiljer sig ändå mycket åt. Isoleringen, locket, hällfunktionen och tåligheten avgör hur nöjd du blir över tid.</p>
<p>Vi har valt fem termoskannor från butikerna vi samarbetar med: en prisvärd allroundkanna, en med mätbar värmehållning, en designklassiker, en kanna för dig med kaffebryggare och en premiumklassiker. Alla fungerar lika bra till te som till kaffe.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7350101119938',
			'price'   => 699,
			'name'    => 'Mareld termoskanna 1 liter, borstat stål',
			'role'    => 'Bäst värmehållning',
			'reviews' => [],
			'verdict' => 'Rostfritt stål med glasinsats, tryckknapp i locket och uppmätt värmehållning på över 80 °C efter 7 timmar.',
			'why'     => <<<'HTML'
<p>Mareld har utsida i rostfritt stål och en glasinsats som bevarar temperaturen. Kannan rymmer 1 liter och passar lika bra till morgonkaffe som till te eller kall dryck vid middagsbordet.</p>
<p>Värmehållningen är mätbar: vid en starttemperatur på 100 °C håller drycken upp till 86 °C efter 4 timmar och strax över 80 °C efter 7 timmar. Skruvlocket har en integrerad tryckknapp som gör det enkelt att hälla upp utan att skruva av locket varje gång.</p>
HTML,
			'good'    => [ 'Långa dagar och många koppar', 'Servering under hela måltiden' ],
			'less'    => [ 'Dig som vill ha en lätt plastkanna' ],
		],
		[
			'ean'     => '4168430011525',
			'price'   => 269,
			'name'    => 'Tefal Motiva termoskanna 1 liter',
			'role'    => 'Bäst budget',
			'reviews' => [],
			'verdict' => 'Plastkanna med dubbelväggig glasinsats, enhandsöppning och 12 timmar varmt eller 24 timmar kallt.',
			'why'     => <<<'HTML'
<p>Tefal Motiva rymmer en liter och har en slitstark utsida av plast och en isolerande innerbehållare av dubbelväggigt glas. Tillverkaren anger att drycken håller sig varm i upp till 12 timmar eller kall i hela 24 timmar.</p>
<p>Locket öppnas enkelt med en hand, och det går att skruva av för påfyllning och rengöring. Kannan tillverkas i Tyskland och kommer i flera färger. Det är en bra, billig allroundkanna för vardagen.</p>
HTML,
			'good'    => [ 'Familjen och vardagsbruk', 'Utflykten och kontoret' ],
			'less'    => [ 'Dig som vill ha en designkanna av stål' ],
		],
		[
			'ean'     => '5709846001282',
			'price'   => 479,
			'name'    => 'Stelton EM77 termoskanna 0,5 liter, vit',
			'role'    => 'Bäst designklassiker',
			'reviews' => [],
			'verdict' => 'Steltons klassiska termoskanna designad redan 1977, här i vit ABS och 0,5 liter.',
			'why'     => <<<'HTML'
<p>Stelton EM77 är en av de mest välkända termoskannorna och formgavs redan 1977. Den har blivit en riktig klassiker som du känner igen på formen. Den här varianten är i vitt, på 0,5 liter.</p>
<p>Med den lilla storleken passar den frukostbordet för två eller en egen kanna på kontoret. Vill du ha mer volym finns serien även i större storlekar och flera färger.</p>
HTML,
			'good'    => [ 'Frukostbordet för två', 'Dig som vill ha en klassiker' ],
			'less'    => [ 'Stora sällskap' ],
		],
		[
			'ean'     => '7044876322265',
			'price'   => 819,
			'name'    => 'Wilfa Performance Thermo termoskanna 1,25 liter',
			'role'    => 'Bäst till kaffebryggare',
			'reviews' => [],
			'verdict' => 'Rostfri termokanna med dubbla väggar och två lock, varmt kaffe i upp till 3,5 timmar.',
			'why'     => <<<'HTML'
<p>Wilfa Performance Thermo är en termokanna i rostfritt stål med dubbla väggar, så att utsidan inte blir för varm att hantera. Den är utformad som följeslagare till Wilfas kaffebryggare Performance Thermo och håller kaffet varmt i upp till 3,5 timmar efter bryggning.</p>
<p>Kannan rymmer 1,25 liter, vilket räcker till 10 koppar. Den levereras med två lock: ett för bryggning som minimerar värmeförlusten och ett för servering. En bra kombination med rätt bryggare, men den fungerar också som en vanlig termoskanna.</p>
HTML,
			'good'    => [ 'Dig med en kompatibel kaffebryggare', 'Servering till tio koppar' ],
			'less'    => [ 'Dig som vill ha lång värmehållning över en hel dag' ],
		],
		[
			'ean'     => '4002458534027',
			'price'   => 2310,
			'name'    => 'Alfi Juwel termoskanna 1 liter, matt svart',
			'role'    => 'Premiumklassikern',
			'reviews' => [],
			'verdict' => 'Polerat stål, AlfiDur-insats i vakuumglas och droppfritt hällsystem, tillverkad i Tyskland.',
			'why'     => <<<'HTML'
<p>Alfi Juwel har varit en ikon bland termoskannor sedan 1918. Den är tillverkad i polerat stål med en dubbelväggig AlfiDur-insats i härdat vakuumglas, som håller drycker varma i upp till 12 timmar och kalla i hela 24 timmar.</p>
<p>Det unika hällsystemet ger droppfri servering, och du kan hantera kannan med en hand. Det förkromade metallhandtaget ger ett bekvämt grepp. Priset är högt, men för den som vill ha en kanna för livet är det ett klassiskt val.</p>
HTML,
			'good'    => [ 'Dig som vill ha en kanna för många år', 'Servering vid festliga tillfällen' ],
			'less'    => [ 'Den som söker lägsta pris' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du termoskanna</h2>
<h3>Glasinsats eller vakuum i stål</h3>
<p>Många klassiska termoskannor har en glasinsats som isolerar med dubbla väggar. Den ger god värmehållning men kan gå sönder om kannan tappas. Kannor med hela behållaren i rostfritt stål är tåligare och passar utflykter, medan glasinsatsen ofta ger ett renare smakintryck. Fråga dig hur du ska använda kannan innan du väljer.</p>
<h3>Volym</h3>
<p>En halv liter räcker till två koppar. En liter ger fyra till sex koppar, och större kannor på över en liter passar sällskap och kontor. Tänk på att en delvis fylld kanna tappar värme snabbare än en full.</p>
<h3>Lock och hällning</h3>
<p>Ett lock med tryckknapp eller pumpfunktion gör att du kan hälla upp utan att skruva av locket. Droppfri pip är en bonus vid bordet. Se också till att locket går att öppna och rengöra enkelt.</p>
<h3>Värmehållning</h3>
<p>Det är lätt att tro att alla kannor håller värmen lika länge. I praktiken varierar det, och värmehållningen beror på isolering, hur full kannan är och hur varmt du fyller på. Förvärm gärna kannan med hett vatten innan du fyller den med kaffe.</p>
<p>Se alla <a href="/dukning-servering/termoskanna/">termoskannor</a> med aktuella priser.</p>
HTML,
	'faq'      => [
		[ 'Vilken termoskanna håller värmen längst?', 'Det är kannor med bra isolering, ofta dubbelväggigt vakuumglas eller stål, som håller värmen längst. Titta efter uppgifter om hur många timmar tillverkaren utlovar, och att kannan är full.' ],
		[ 'Hur länge håller kaffet sig varmt i en termoskanna?', 'Det varierar mellan modeller. En bra termoskanna håller kaffet varmt i flera timmar, och de bästa modellerna ännu längre. Förvärmning av kannan hjälper.' ],
		[ 'Ska man förvärma en termoskanna?', 'Ja, det gör skillnad. Fyll kannan med hett vatten i några minuter, häll ut det och fyll sedan med kaffe.' ],
		[ 'Kan man ha kallt i en termoskanna?', 'Ja, en bra termoskanna isolerar åt båda hållen och håller drycker kalla lika väl som varma. Några modeller anger särskilt hur länge de håller kallt.' ],
		[ 'Hur rengör man en termoskanna?', 'Skölj och diska för hand med mild diskmedelslösning, och använd en flaskborste vid behov. Många kannor tål inte diskmaskin, så läs tillverkarens anvisningar.' ],
		[ 'Går glasinsatsen att byta?', 'På många klassiska kannor går insatsen att byta om den går sönder, men det varierar. Kontrollera om reservdelar finns innan du köper.' ],
		[ 'Vilken storlek ska jag välja?', 'En halv liter räcker till två koppar, en liter till fyra till sex. Välj större om ni är fler eller om kannan ska stå framme under en hel måltid.' ],
		[ 'Är termoskanna bättre än kaffebryggare med värmeplatta?', 'Ur smaksynpunkt, ja. En värmeplatta bränner kaffet med tiden, medan en termoskanna håller temperaturen utan att kaffet kokas om.' ],
		[ 'Passar termoskanna även till te?', 'Ja, den fungerar lika bra till te. Rengör den noga mellan kaffe och te så att smaker inte följer med.' ],
	],
];
