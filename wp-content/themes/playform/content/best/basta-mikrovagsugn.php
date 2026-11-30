<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-mikrovagsugn',
	'date'     => '2026-11-30 09:20:00',
	'keyword'  => 'mikrovågsugn',
	'title'    => 'Mikrovågsugn: våra 5 val',
	'excerpt'  => 'Enkel mikro eller kombiugn med varmluft? Här är vår bedömning av bästa mikrovågsugn hos butikerna vi samarbetar med, alla fristående.',
	'more_cat' => 'mikrovagsugn',
	'intro'    => <<<'HTML'
<p>De flesta har en mikrovågsugn hemma, men få funderar på vad som faktiskt skiljer dem åt. Samma grundfunktion – värma, tina och laga enkel mat – finns i alla modeller. Skillnaden ligger i volym, effekt, om det finns grill eller varmluft, hur ugnen styrs och hur den ser ut.</p>
<p>Vi har gått igenom de fristående mikrovågsugnarna hos butikerna vi samarbetar med och valt fem: en enkel och billig modell, en välutrustad med automatprogram, en med airfryer-funktion, en designmodell från Smeg och en kombiugn som även klarar varmluft och grill. Alla är fristående, alltså modeller som ställs på bänken. Vill du bygga in en mikro i köksskåpet är det en annan sorts produkt, och vi går igenom skillnaden längre ner.</p>
<p>Alla val är vår bedömning utifrån butikernas produktdata och generell köpvägledning. Vi har inte provat mikrovågsugnarna själva.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4038437033601',
			'price'   => 2390,
			'name'    => 'Caso MCG25 Chef Black mikrovågsugn 25 liter',
			'role'    => 'Bäst totalt',
			'reviews' => [],
			'verdict' => '25 liter, 10 effektnivåer och 9 automatiska program med pizza-, upptinings-, pasta- och popcornfunktion, styrt via digital display.',
			'why'     => <<<'HTML'
<p>Caso MCG25 Chef Black har en stor volym på 25 liter, vilket ger plats för större tallrikar och formar. Du kan välja mellan tio effektnivåer och nio automatiska program, bland annat för pizza, upptining, pasta och popcorn.</p>
<p>Displayen är digital och gör det enkelt att välja program och ställa in timern. Den roterande glastallriken går att diska i maskin, och den svarta designen med skinande yta i mörkt rostfritt stål ser modern ut.</p>
HTML,
			'good'    => [ 'Familjer som använder mikron dagligen', 'Dig som vill ha automatprogram' ],
			'less'    => [ 'Dig som bara värmer en kopp ibland' ],
		],
		[
			'ean'     => '4038437033076',
			'price'   => 1275,
			'name'    => 'Caso M20 Ecostyle mikrovågsugn 20 liter',
			'role'    => 'Bäst budget',
			'reviews' => [],
			'verdict' => '20 liter och 700 W med manuell styrning, sex nivåer, invändig belysning, upptining och timer på 30 minuter.',
			'why'     => <<<'HTML'
<p>Caso M20 Ecostyle är en enkel mikrovågsugn utan krusiduller. Kapaciteten är 20 liter och effekten 700 watt, och styrningen är manuell med reglage som är lätta att förstå.</p>
<p>Du väljer mellan sex nivåer, och det finns invändig belysning och en upptiningsfunktion. Timern kan ställas på upp till 30 minuter. Ett bra val till studentrum, sommarstuga eller som extra mikro.</p>
HTML,
			'good'    => [ 'Studentrum och mindre kök', 'Dig som vill ha enkla reglage' ],
			'less'    => [ 'Dig som vill ha grill eller automatprogram' ],
		],
		[
			'ean'     => '4008146044953',
			'price'   => 2317,
			'name'    => 'Severin Mikrovågsugn med airfryer-funktion 25 liter',
			'role'    => 'Bäst med airfryer',
			'reviews' => [],
			'verdict' => '25 liter, 900 W mikrovågor och airfryer-funktion på 2150 W med medföljande varmluftsplatta.',
			'why'     => <<<'HTML'
<p>Severins mikro kombinerar vanliga mikrovågor på 900 watt med en airfryer-funktion på 2150 watt. Med den medföljande varmluftsplattan kan du fritera i mikron och få krispigt resultat.</p>
<p>Volymen är 25 liter, designen är klassisk i rostfritt, och en tydlig LED-display visar inställningarna. Du får två apparater i en, vilket sparar bänkyta.</p>
HTML,
			'good'    => [ 'Dig som vill ha mikro och airfryer i en maskin', 'Kök med lite plats' ],
			'less'    => [ 'Dig som bara vill värma mat' ],
		],
		[
			'ean'     => '8017709237431',
			'price'   => 3695,
			'name'    => 'Smeg MOE25X Mikrovågsugn 25 liter',
			'role'    => 'Bäst designval',
			'reviews' => [],
			'verdict' => 'Kompakt fristående mikro på 25 liter med 10 automatprogram, grill på 1200 W och pizzafunktion med anti-fingerprint-stål.',
			'why'     => <<<'HTML'
<p>Smeg MOE25X är en kompakt, fristående mikrovågsugn på 25 liter som passar hem med begränsat utrymme. Den har tio automatprogram och är utrustad med upptinings-, grill- och pizzafunktion.</p>
<p>Grillen har en effekt på 1200 watt. Med pizzafunktionen och en pizzasten kan du grädda pizza på bara tre till fem minuter. Ytan i anti-fingerprint-stål tål fingeravtryck bättre än vanligt rostfritt.</p>
HTML,
			'good'    => [ 'Kök där stil och funktion ska gå hand i hand', 'Dig som vill ha grill' ],
			'less'    => [ 'Dig som söker lägsta pris' ],
		],
		[
			'ean'     => '8017709312589',
			'price'   => 6495,
			'name'    => 'Smeg MOE34CXI2 mikrovågsugn med varmluft 34 liter',
			'role'    => 'Bäst som kombiugn',
			'reviews' => [],
			'verdict' => 'Fristående kombiugn på 34 liter som kombinerar mikrovågor, äkta varmluft och grill med inverterteknik.',
			'why'     => <<<'HTML'
<p>Smeg MOE34CXI2 är mer än en mikro. Den förenar mikrovågor, äkta varmluft och en kraftfull grillfunktion i samma fristående enhet, och med inverterteknik blir tillagningen varsam och exakt.</p>
<p>Insidan på 34 liter ger gott om utrymme. Du kan baka frukostbullar, gratinera lasagne eller värma gårdagens middag i samma apparat – ett val för dig som vill slippa en separat ugn.</p>
HTML,
			'good'    => [ 'Dig som vill ha mikro och ugn i en', 'Små kök utan plats för två apparater' ],
			'less'    => [ 'Dig som bara värmer rester' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du mikrovågsugn</h2>
<h3>Fristående eller inbyggd</h3>
<p>En fristående mikrovågsugn ställer du på bänken eller en hylla, och den är färdig att använda direkt. En inbyggnadsmikro monteras i ett skåp eller en högskåpsmodul och kräver rätt mått på nischen och ofta en ram. Fristående är billigast och enklast, inbyggd ger en renare köksyta.</p>
<h3>Volym</h3>
<p>20 liter räcker för att värma middagsrester och göra popcorn. 25 liter eller mer ger plats för större tallrikar, glasformar och två rätter samtidigt. Mät innerdiametern om du har en särskild tallrik eller form du vill kunna använda.</p>
<h3>Effekt</h3>
<p>700–900 watt är vanligt för mikrovågsfunktionen. Högre effekt värmer snabbare, men det viktiga är att du kan välja lägre nivåer när du ska tina eller smälta utan att bränna.</p>
<h3>Grill, varmluft och airfryer</h3>
<p>Många modeller har en grillfunktion som ger krispig yta på gratänger och grönsaker. Kombiugnar med varmluft låter dig baka och steka, och vissa har en airfryer-funktion. Dessa tillägg kostar mer men kan göra att du klarar dig utan en extra apparat.</p>
<h3>Styrning och tallrik</h3>
<p>Reglage med vred är enkla och robusta. Digital display och automatprogram är bekväma om du vill trycka på en knapp för popcorn eller upptining. Vissa modeller har keramisk botten istället för en roterande tallrik, vilket ger plats för fyrkantiga formar och är lättare att torka av.</p>
<h3>Säkerhet</h3>
<p>Använd bara kärl som är avsedda för mikrovågsugn och lägg aldrig metall i, om inte tillverkaren uttryckligen tillåter det för en särskild funktion som grill. Läs alltid bruksanvisningen.</p>
<p>Se alla <a href="/ugnar-apparater/mikrovagsugn/">mikrovågsugnar</a> med aktuella priser.</p>
HTML,
	'faq'      => [
		[ 'Vilken storlek mikrovågsugn ska jag välja?', 'För de flesta räcker 20–25 liter, medan 25 liter eller mer ger plats för större tallrikar och formar.' ],
		[ 'Hur många watt ska en mikrovågsugn ha?', 'Cirka 700–900 watt räcker för vanlig användning, och det viktigaste är att du kan välja lägre effekt för upptining.' ],
		[ 'Vad är skillnaden mellan mikrovågsugn och kombiugn?', 'En kombiugn kan förutom mikrovågor även laga med varmluft och grill, så den kan ersätta en vanlig ugn för mindre mängder mat.' ],
		[ 'Kan man grilla i en mikrovågsugn?', 'Ja, om modellen har en grillfunktion, som ger en krispig yta på exempelvis gratänger och smörgåsar.' ],
		[ 'Vad är skillnaden mellan fristående och inbyggd mikro?', 'En fristående mikro ställs på bänken, medan en inbyggnadsmodell monteras i ett skåp och kräver rätt nischmått.' ],
		[ 'Kan man tina kött i mikrovågsugn?', 'Ja, med upptiningsfunktionen, men laga eller använd maten direkt efter upptiningen så att den inte hinner bli varm på ytan.' ],
		[ 'Varför har vissa mikrovågsugnar ingen roterande tallrik?', 'Modeller med keramisk botten sprider värmen utan tallrik, vilket ger plats för fyrkantiga formar och gör ugnen lättare att torka av.' ],
		[ 'Vilka kärl får man använda i en mikrovågsugn?', 'Använd glas, keramik och plast som är avsedda för mikrovågsugn, och lägg inte metall i om inte tillverkaren tillåter det.' ],
		[ 'Hur rengör man en mikrovågsugn?', 'Torka insidan med en fuktig trasa och lite diskmedel, eller värm en skål med vatten och citron så att smutsen lossnar.' ],
		[ 'Är en mikrovågsugn med airfryer värd pengarna?', 'Ja, om du vill ha båda funktionerna och saknar plats för två apparater, men om du redan har en airfryer räcker en vanlig mikro.' ],
	],
];
