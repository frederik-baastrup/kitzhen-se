<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-sous-vide',
	'date'     => '2026-11-30 09:00:00',
	'keyword'  => 'sous vide',
	'title'    => 'Sous vide: våra 5 val',
	'excerpt'  => 'Stav, wifi eller app? Här är vår bedömning av bästa sous vide hos butikerna vi samarbetar med – fem cirkulatorer i olika prisklasser.',
	'more_cat' => 'sous-vide',
	'intro'    => <<<'HTML'
<p>Sous vide betyder att maten tillagas i ett vattenbad med exakt, jämn temperatur. Köttet blir lika saftigt genom hela biten, fisken håller ihop och äggulan får den konsistens du själv väljer. Det som gör metoden så bekväm är att du inte behöver stå och passa: ställ in temperatur och tid, så sköter cirkulatorn resten.</p>
<p>Här är våra fem val bland sous vide-stavar hos butikerna vi samarbetar med. Vi har valt modeller med olika styrning – från en enkel stav med knappar till modeller du styr från mobilen – så att du hittar en som passar både din budget och ditt sätt att laga mat.</p>
<p>Alla fem är cirkulatorer som du sätter fast på kanten av en gryta eller en behållare. Du behöver alltså även en tillräckligt hög gryta, vakuumpåsar eller zip-påsar och gärna en stektermometer för att kontrollera resultatet.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4011833303752',
			'price'   => 1199,
			'name'    => 'Steba SV60 sous vide-stav',
			'role'    => 'Bäst totalt',
			'reviews' => [],
			'verdict' => 'Vattentät stav med 0,1 graders precision, fyra program och belyst display.',
			'why'     => <<<'HTML'
<p>Steba SV60 är en stav som är IPX7-klassad, vilket innebär att även elektroniken är vattentät. Den cirkulerar 8 liter vatten i minuten och håller temperaturen med en precision på 0,1 °C. Temperaturen kan ställas mellan 25 och 90 °C, så att du kommer åt allt från ägg och fisk till långkokt kött.</p>
<p>Fyra automatiska program gör den lätt att komma igång med, och den belysta LCD-displayen visar aktuell temperatur och en timer på upp till 99 timmar. En LED-lampa lyser blått när vattnet värms, grönt under tillagning och rött när maten är klar – praktiskt när du inte står vid spisen hela tiden.</p>
HTML,
			'good'    => [ 'Dig som vill ha en komplett stav utan krångel', 'Ägg, fisk och långkokt kött' ],
			'less'    => [ 'Dig som vill styra tillagningen från mobilen' ],
		],
		[
			'ean'     => '7350101117453',
			'price'   => 1099,
			'name'    => 'Nod sous vide',
			'role'    => 'Mest för pengarna',
			'reviews' => [],
			'verdict' => 'Slimmad och tystgående stav på 1 200 watt som värmer 8–10 liter vatten.',
			'why'     => <<<'HTML'
<p>Nod Sous Vide är en slimmad och tystgående modell som fäster på alla typer av kastruller. Med en effekt på 1 200 watt värmer den snabbt och jämnt upp 8–10 liter vatten till den temperatur du ställt in.</p>
<p>Tiden går att ställa från 0 till 99 timmar, så att du kan anpassa tillagningen efter råvaran – från en snabb fisk till en lång bit kött. Det är ett enkelt och prisvärt sätt att prova sous vide utan att satsa på de dyraste modellerna.</p>
HTML,
			'good'    => [ 'Dig som vill prova sous vide', 'Små och medelstora kastruller' ],
			'less'    => [ 'Dig som vill ha app eller wifi' ],
		],
		[
			'ean'     => '4011833303097',
			'price'   => 1645,
			'name'    => 'Steba SV80 sous vide med wifi',
			'role'    => 'Bäst med wifi',
			'reviews' => [],
			'verdict' => 'Cirkulator med wifi-funktion och digital LED-display.',
			'why'     => <<<'HTML'
<p>Steba SV80 är en cirkulator i högre kvalitet med wifi-funktion, så att du kan styra den via mobilen. Observera att wifi-funktionen fungerar på 2,4 GHz-nätet. Temperaturen ställer du in på den digitala LED-displayen och du kan även använda timern.</p>
<p>Fördelen med wifi är att du kan följa och justera tillagningen utan att stå i köket. Det passar dig som sätter in ett långkok på morgonen och vill ha koll under dagen.</p>
HTML,
			'good'    => [ 'Långkok du vill följa på avstånd', 'Dig som gillar att styra med mobilen' ],
			'less'    => [ 'Dig som föredrar en enkel modell utan uppkoppling' ],
		],
		[
			'ean'     => '0851607006441',
			'price'   => 1690,
			'name'    => 'Anova Precision Cooker Nano',
			'role'    => 'Bäst kompakt med app',
			'reviews' => [],
			'verdict' => 'Kompakt stav med Bluetooth, app och precision på 0,1 °C.',
			'why'     => <<<'HTML'
<p>Anova Precision Cooker Nano har en kompakt design som lätt får plats i köksskåpet. Den kan användas i en gryta eller behållare på upp till 20 liter och håller en temperaturprecision på ±0,1 °C genom att cirkulera vattnet.</p>
<p>Via Bluetooth kopplar du den till Anova-appen på Android eller iOS, där du hittar recept, justerar temperaturen och följer tillagningen. Det är ett bra val om du vill ha hjälp med recept och tider direkt i mobilen.</p>
HTML,
			'good'    => [ 'Små kök med ont om förvaring', 'Dig som vill ha recept i appen' ],
			'less'    => [ 'Dig som vill ha så låg kostnad som möjligt' ],
		],
		[
			'ean'     => '0850043914068',
			'price'   => 2499,
			'name'    => 'Anova Precision Cooker 3.0',
			'role'    => 'Till den kräsne',
			'reviews' => [],
			'verdict' => 'Anovas större stav för dig som vill ha en etablerad sous vide-modell.',
			'why'     => <<<'HTML'
<p>Anova Precision Cooker 3.0 är en sous vide-stav från ett märke som är känt för just den här typen av produkter. Den är gjord för dig som vill styra tillagningen med precision, oavsett om det gäller en saftig stek eller jämnt tillagad fisk.</p>
<p>Det är ett lämpligt val när du lagar mat till gäster och vill att resultatet ska upprepas varje gång. Eftersom den kostar mer än de enklare stavarna passar den främst dig som redan vet att du kommer att använda sous vide ofta.</p>
HTML,
			'good'    => [ 'Dig som lagar sous vide ofta', 'Mat till gäster' ],
			'less'    => [ 'Dig som bara vill prova metoden' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du sous vide</h2>
<h3>Stav eller bad med kar?</h3>
<p>De flesta hemmakockar väljer en stav, eftersom den kan sättas på kanten av en gryta du redan har. Ett färdigt bad med kar tar mer plats men kan vara bekvämt om du ofta lagar stora mängder. Börja med en stav om du är osäker.</p>
<h3>Effekt och vattenmängd</h3>
<p>En stark effekt värmer vattnet snabbare, men det viktiga för resultatet är att temperaturen hålls stabil. Kontrollera hur många liter staven klarar att värma, så att den räcker till din gryta. Gryten bör vara tillräckligt hög – flera modeller har ett krav på minsta vattendjup.</p>
<h3>Precision och temperaturområde</h3>
<p>Sous vide handlar om grader. En precision på 0,1 °C ger en jämn tillagning, och ett brett område gör att du kan laga allt från ägg vid låg temperatur till kött vid högre. Titta på lägsta och högsta temperatur innan du köper.</p>
<h3>Styrning: knappar, app eller wifi</h3>
<p>Knappar och display räcker gott för vardagsbruk. App och wifi är bra om du vill följa tillagningen på avstånd eller få recept direkt i mobilen. Tänk på att wifi ofta bara fungerar på 2,4 GHz-nätet.</p>
<h3>Vattentäthet och rengöring</h3>
<p>En IPX7-klassning betyder att staven tål att hamna i vattnet. Kontrollera att den går att rengöra enkelt och att den är lätt att ställa undan när du är klar.</p>
<h3>Det här behöver du utöver staven</h3>
<p>Du behöver vakuumpåsar eller zip-påsar, en hög gryta eller behållare och gärna en stektermometer för att kontrollera innertemperaturen. Efter sous vide-badet brukar köttet få en snabb yta i het stekpanna.</p>
<p>Se alla <a href="/ugnar-apparater/sous-vide/">sous vide-stavar</a> och <a href="/ugnar-apparater/vakuumforpackare/">vakuumförpackare</a>.</p>
HTML,
	'faq'      => [
		[ 'Vad är sous vide?', 'Sous vide är en tillagningsmetod där maten förpackas i en tät påse och lagas i vatten med exakt, jämn temperatur. Resultatet blir jämnt tillagat och saftigt hela vägen igenom.' ],
		[ 'Vilken sous vide är bäst för nybörjare?', 'En enkel stav med tydlig display och några färdiga program är bäst för nybörjare. Steba SV60 och Nod är två bra exempel i vår lista.' ],
		[ 'Behöver jag en vakuumförpackare till sous vide?', 'Nej, det går att använda zip-påsar och trycka ut luften i vattnet. En vakuumförpackare ger dock tätare påsar och är bra om du lagar ofta.' ],
		[ 'Hur stor gryta behöver jag?', 'Gryta eller behållare ska vara tillräckligt hög och rymma den vattenmängd staven är gjord för. Flera modeller har ett krav på minsta vattendjup, så kontrollera det innan du köper.' ],
		[ 'Kan man använda en sous vide-stav i vilken gryta som helst?', 'De flesta stavar kan fästas på kanten av en vanlig gryta, men den måste vara tillräckligt hög och tåla värmen. Läs produktens krav på djup och vattennivå.' ],
		[ 'Hur länge kan maten ligga i sous vide?', 'Det beror på råvaran. Fisk och ägg är klara på några minuter till någon timme, medan tuffare köttstycken kan ligga i många timmar. Följ ett recept för just din råvara.' ],
		[ 'Är sous vide säkert?', 'Ja, om du följer rekommenderade temperaturer och tider för råvaran och kyler eller äter maten direkt efter tillagningen. Osäker på en råvara bör du slå upp rekommendationen först.' ],
		[ 'Behöver jag wifi eller app?', 'Nej, det är ingen nödvändighet. App och wifi är praktiskt för långkok och recept, men en vanlig stav med display fungerar utmärkt.' ],
		[ 'Hur får man yta på kött efter sous vide?', 'Torka köttet torrt och stek det hastigt i en mycket het stekpanna eller på grillen. Då får du en bra yta utan att köttet blir överstekt.' ],
	],
];
