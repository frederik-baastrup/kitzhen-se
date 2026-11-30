<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-elgrill',
	'date'     => '2026-11-30 09:30:00',
	'keyword'  => 'elgrill',
	'title'    => 'Elgrill: våra 5 val',
	'excerpt'  => 'Elgrill eller bordsgrill för balkong, uteplats och kök? Här är vår bedömning av bästa elgrill hos butikerna vi samarbetar med.',
	'more_cat' => 'bordsgrill',
	'intro'    => <<<'HTML'
<p>Bor du i lägenhet med balkong, har en liten uteplats eller vill kunna grilla året runt är en elgrill ofta det enklaste alternativet. Du slipper kol och gasolflaska, och du är igång på några minuter: det räcker med ett vägguttag.</p>
<p>Elgrillar och bordsgrillar finns i flera varianter. Några är små och ställs på köksbänken, andra är större utegrillar med ställning. Här har vi valt fem modeller från butikerna vi samarbetar med, med olika storlek, funktioner och pris, så att du kan hitta bästa elgrill för ditt behov.</p>
<p>Vilken modell som passar bäst beror på hur många du lagar mat åt, var grillen ska stå och om du vill ha mer än bara grillränder, till exempel rökning eller airfrying. Läs köpguiden nedan innan du bestämmer dig.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4011833301055',
			'price'   => 1427,
			'name'    => 'Steba VG200 bordsgrill',
			'role'    => 'Bäst samlet',
			'reviews' => [],
			'verdict' => 'Bordsgrill med 40 x 29 cm grillyta, två zoner, glaslock och avtagbar plåt.',
			'why'     => <<<'HTML'
<p>Steba VG200 har en grillyta på 40 x 29 cm och två zoner: en räfflad grillzon med hög värme och en platt teppanyaki-zon. Den massiva grillplattan är avtagbar, har ett gjutet värmesystem och non-stick-beläggning.</p>
<p>Överflödigt fett rinner ned i ett uppsamlingsfat, och ett glaslock skyddar mot vind och värme. Grillen kan ställas på sidan vid förvaring och är kompakt nog för mindre hem.</p>
HTML,
			'good'    => [ 'Dig som vill kunna både grilla och steka teppanyaki', 'Balkong, bord och mindre kök' ],
			'less'    => [ 'Dig som vill ha rökning eller luftfritering' ],
		],
		[
			'ean'     => '7044876027047',
			'price'   => 1199,
			'name'    => 'Wilfa CG-2000B bordsgrill',
			'role'    => 'Bäst för små kök',
			'reviews' => [],
			'verdict' => 'Kompakt bordsgrill på 2000 W med termostat 90–230 °C och beläggning som släpper lätt.',
			'why'     => <<<'HTML'
<p>Wilfas bordsgrill på 2000 W passar bra för två personer när du vill grilla kött, fisk, grönsaker eller varma mackor inomhus. Den justerbara termostaten (90–230 °C) gör att du kan anpassa värmen efter råvaran.</p>
<p>Plattorna grillar båda sidor av maten och har dubbel släpp lätt-beläggning som är enkel att rengöra. Plåtarna kan ställas i diskmaskin, och grillen förvaras stående, vilket sparar plats i skåpet.</p>
HTML,
			'good'    => [ 'Ett eller två hushållsmedlemmar', 'Små kök och mackor, kött och grönsaker' ],
			'less'    => [ 'Dig som lagar åt fler än två–tre personer' ],
		],
		[
			'ean'     => '13016661147606',
			'price'   => 2169,
			'name'    => 'OBH Nordica Optigrill XL bordsgrill',
			'role'    => 'Bäst för större sällskap',
			'reviews' => [],
			'verdict' => 'Automatisk avläsning av tjocklek, 9 program, 800 cm² stekyta och löstagbara non-stick-plattor.',
			'why'     => <<<'HTML'
<p>Optigrill XL läser av köttets tjocklek och justerar tid och värme efter vald tillredningsgrad, från rare till well done. Det finns nio förinställda program för bland annat hamburgare, fågel, fisk och rött kött, och du kan också justera temperaturen manuellt.</p>
<p>Stekytan på 800 cm² räcker till mat för sex till åtta personer. De löstagbara plattorna har non-stick-funktion och är lätta att göra rent.</p>
HTML,
			'good'    => [ 'Familjer och middagar med många gäster', 'Dig som vill ha automatiska program' ],
			'less'    => [ 'Dig som har lite förvaringsplats' ],
		],
		[
			'ean'     => '0622356281058',
			'price'   => 5657,
			'name'    => 'Ninja Woodfire OG850EU elgrill',
			'role'    => 'Bäst för mångsidighet',
			'reviews' => [],
			'verdict' => 'Elektrisk grill och rökare med luftfritering och rostning, plats för tio hamburgare eller två hela kycklingar.',
			'why'     => <<<'HTML'
<p>Ninja Woodfire Pro XL är en elektrisk grill och rökare som också kan luftfritera och rosta. Den rymmer upp till tio hamburgare, sex biffar eller två hela kycklingar på 3 kg, vilket gör den lämplig för större sammankomster.</p>
<p>Den inbyggda termometern och Smart Cook-systemet övervakar matens temperatur, och med den inbyggda proben väljer du önskad tillagningsgrad. Grillen värms snabbt och drivs med el.</p>
HTML,
			'good'    => [ 'Dig som vill kunna grilla, röka och luftfritera', 'Större sällskap utomhus' ],
			'less'    => [ 'Dig som bara vill ha en enkel bordsgrill' ],
		],
		[
			'ean'     => '0077924190797',
			'price'   => 7990,
			'name'    => 'Weber Lumin elgrill med ställning',
			'role'    => 'Bäst för balkong och stad',
			'reviews' => [],
			'verdict' => 'Multifunktionsgrill över 315 °C som också tinar, varmhåller, röker och ångkokar, med hopfällbart stativ.',
			'why'     => <<<'HTML'
<p>Weber Lumin är gjord för dig som bor i stan och vill grilla på balkongen. Den når över 315 °C, kan tina frysta råvaror med ångsystemet, varmhålla och röka, och är praktisk före, under och efter grillningen.</p>
<p>Lockets utformning gör det enkelt att tillaga plattare råvaror som biff och fisk, och fettuppsamlingstråget gör rengöringen lätt. Stativet fälls ihop när grillen inte används.</p>
HTML,
			'good'    => [ 'Balkong och små uteplatser', 'Dig som vill ha en elgrill med många funktioner' ],
			'less'    => [ 'Dig som söker lågt pris' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du elgrill</h2>
<h3>Elgrill, bordsgrill eller kontaktgrill?</h3>
<p>En bordsgrill är oftast kompakt och står på bordet eller köksbänken. En elgrill kan vara en större utegrill med lock och ställning. Fördelen med båda är att du slipper kol, gasol och rök, och att många är tillåtna där öppen eld inte är det, till exempel på vissa balkonger. Kontrollera alltid regler hos fastighetsägare eller bostadsrättsförening.</p>
<h3>Effekt och temperatur</h3>
<p>Högre effekt, mätt i watt, ger snabbare uppvärmning och bättre brun yta. Modeller med justerbar termostat låter dig anpassa värmen efter råvaran, medan enklare modeller ofta bara har en eller två lägen. Den som vill ha riktiga grillränder bör leta efter en grill som når över 200 °C.</p>
<h3>Storlek och grillyta</h3>
<p>Tänk efter hur många du brukar laga mat åt. En grillyta på cirka 30–40 cm räcker för två till fyra personer, medan större ytor passar sällskap. Räkna också med förvaringsplats: många bordsgrillar kan ställas på sidan.</p>
<h3>Funktioner som gör skillnad</h3>
<p>Löstagbara plattor med non-stick underlättar disken. Uppsamlingsfat tar hand om fettet. Lock skyddar mot vind och håller värmen. Vissa grillar kan dessutom röka, luftfritera eller ångkoka, vilket ger dig mer för pengarna men höjer priset.</p>
<h3>Inomhus eller utomhus?</h3>
<p>Bordsgrillar med låg rökutveckling passar bra inomhus, medan större modeller är avsedda för uteplats. Tänk på att all grillning ger lukt och fett, så ventilation är viktigt.</p>
<h3>Rengöring</h3>
<p>Torka av plattorna när de svalnat något, töm fettfatet och diska löstagbara delar efter anvisningarna. Modeller där plattorna tål diskmaskin sparar tid.</p>
<p>Se alla <a href="/grill/bordsgrill/">bordsgrillar</a> hos butikerna vi samarbetar med.</p>
HTML,
	'faq'      => [
		[ 'Vilken elgrill är bäst för balkong?', 'En kompakt elgrill eller bordsgrill med låg rökutveckling och hopfällbar ställning passar bäst på balkong. Kontrollera dessutom vad din bostadsrättsförening eller hyresvärd tillåter.' ],
		[ 'Får man grilla med elgrill på balkongen?', 'Ofta ja, eftersom elgrillar inte har öppen eld, men reglerna varierar. Fråga fastighetsägaren eller bostadsrättsföreningen innan du köper.' ],
		[ 'Vad är skillnaden mellan elgrill och bordsgrill?', 'En bordsgrill är oftast en kompakt grill som ställs på bord eller bänk, medan en elgrill kan vara en större utegrill med ställning. Båda drivs med el.' ],
		[ 'Hur många watt bör en elgrill ha?', 'Ju fler watt, desto snabbare uppvärmning. Modeller på omkring 2000 W räcker för de flesta bordsgrillar, och en justerbar termostat är viktigare än enbart hög effekt.' ],
		[ 'Smakar mat från elgrill lika gott som från kolgrill?', 'Elgrill ger inte samma rökiga smak som kol, men fina grillränder och saftig mat är fullt möjligt. Vissa modeller kan även röka för mer smak.' ],
		[ 'Kan man använda en elgrill inomhus?', 'Ja, kompakta bordsgrillar är gjorda för det. Se till att ventilationen fungerar, och följ tillverkarens anvisningar om placering och avstånd.' ],
		[ 'Hur rengör man en elgrill?', 'Dra ur sladden, låt grillen svalna något och torka av plattorna. Töm fettfatet och diska löstagbara delar, särskilt om de är maskindiskbara.' ],
		[ 'Vilken storlek på elgrill passar två personer?', 'En grillyta på cirka 30 x 25 cm eller större räcker för två personer. Är ni fler, välj en yta nära 40 x 30 cm eller en större modell.' ],
		[ 'Drar en elgrill mycket el?', 'Den har hög effekt men används kort tid per tillfälle. Förbrukningen beror på effekt och hur länge du grillar, så stäng av grillen när maten är klar.' ],
		[ 'Kan en elgrill ersätta en gasolgrill?', 'För mindre sällskap och korta grillningar, ja. Större och mer avancerade elgrillar kan också röka och luftfritera, men gasolgrillen ger oftast högre värme och mer rörlighet.' ],
	],
];
