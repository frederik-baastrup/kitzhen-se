<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-kastrull',
	'date'     => '2026-11-30 09:00:00',
	'keyword'  => 'kastrull',
	'title'    => 'Kastrull: våra 5 val',
	'excerpt'  => 'Vilken kastrull ska du välja till sås, gröt och pasta? Här är vår bedömning av bästa kastrull hos butikerna vi samarbetar med.',
	'more_cat' => 'kastrull',
	'intro'    => <<<'HTML'
<p>Kastrullen är den gryta du plockar fram nästan varje dag: till havregrynsgröten på morgonen, potatisen till middag och såsen som inte får bränna fast. Därför lönar det sig att välja en som känns bra i handen, värms jämnt och passar din häll.</p>
<p>Utbudet är stort, från enkla rostfria modeller till kastruller med keramisk beläggning och tjock, flerskiktad botten. I den här guiden har vi valt ut fem kastruller i olika prisklasser bland butikerna vi samarbetar med, och förklarar hur du tänker när du väljer mellan dem.</p>
<p>Letar du efter bästa kastrull handlar det sällan om en enda vinnare. Det handlar om vad du lagar mest, hur stort hushåll du har och om du vill kunna sätta in kastrullen i ugnen. Börja gärna med köpguiden längre ner och gå sedan tillbaka till valen här.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5712087102854',
			'price'   => 499,
			'name'    => 'Hâws Santo Hybrid kastrull 1,5 liter med lock',
			'role'    => 'Bäst samlet',
			'reviews' => [],
			'verdict' => 'Rostfritt stål i tre skikt, hybridbeläggning, glaslock och ugnstålig upp till 260 °C utan lock.',
			'why'     => <<<'HTML'
<p>Hâws Santo är byggd i tre skikt rostfritt stål, vilket sprider värmen snabbt och jämnt genom hela kastrullen. Ytan har en hybridbeläggning som gör att den klarar daglig användning, och modellen är markerad som PFAS-fri.</p>
<p>Kastrullen tål upp till 260 °C i ugnen när glaslocket tas av och går att diska i maskin. Med 1,5 liter räcker den till sås, soppa för två och potatis till en mindre middag, och den är en av få i den här prisklassen med så bred funktionalitet.</p>
HTML,
			'good'    => [ 'Dig som vill ha en allroundkastrull som går från spis till ugn', 'Hushåll som föredrar PFAS-fri beläggning' ],
			'less'    => [ 'Dig som lagar stora mängder pasta eller soppa åt många' ],
		],
		[
			'ean'     => '7392753583927',
			'price'   => 349,
			'name'    => 'Dorre kastrull Kosmo med glaslock 1,5 liter',
			'role'    => 'Bäst budget',
			'reviews' => [],
			'verdict' => 'Rostfritt stål med glaslock, passar alla värmekällor inklusive induktion och tål maskindisk.',
			'why'     => <<<'HTML'
<p>Dorres Kosmo är en stilren kastrull i rostfritt stål med ett glaslock som låter dig se maten utan att lyfta på locket. Den passar alla värmekällor, även induktion, och går att diska i maskin.</p>
<p>Serien finns i flera storlekar, så du kan bygga ut samlingen efter behov. Det gör den till ett bra första val när du ska utrusta ett kök, eller en extra kastrull till vardagen.</p>
HTML,
			'good'    => [ 'Förstagångsköpare och studentkök', 'Dig som vill kunna komplettera med fler storlekar i samma serie' ],
			'less'    => [ 'Dig som vill ha keramisk beläggning mot fastbränning' ],
		],
		[
			'ean'     => '0885837017915',
			'price'   => 588,
			'name'    => 'Greenpan Venice Pro kastrull med lock 1,5 liter',
			'role'    => 'Bäst för lätt rengöring',
			'reviews' => [],
			'verdict' => 'Tre lager rostfritt stål, keramisk non-stick-beläggning, ugnssäker upp till 220 °C och maskindiskbar.',
			'why'     => <<<'HTML'
<p>Venice Pro från Greenpan kombinerar tre lager rostfritt stål med en keramisk non-stick-beläggning. Det gör att gröt, mjölkbaserade såser och ägg släpper lättare från botten, vilket minskar både skurande och frustration.</p>
<p>Stålet är behandlat med Evershine-teknik som ska motverka missfärgningar, och både kastrull och lock tål ugn upp till 220 °C samt maskindisk. En bra kastrull för dig som ogillar att skrubba.</p>
HTML,
			'good'    => [ 'Gröt, vaniljsås och annat som gärna bränner fast', 'Dig som vill kunna ställa in den i ugnen' ],
			'less'    => [ 'Dig som vill använda hårda metallredskap hela tiden' ],
		],
		[
			'ean'     => '4009839530487',
			'price'   => 1127,
			'name'    => 'Zwilling Pro kastrull 3 liter',
			'role'    => 'Bäst för större hushåll',
			'reviews' => [],
			'verdict' => '3 liter i 18/10 rostfritt stål med bred hällkant, måttskala inuti och fungerar på induktion.',
			'why'     => <<<'HTML'
<p>Zwilling Pro är en större kastrull i 18/10 rostfritt stål. Den breda hällkanten gör att du kan hälla över sås och sky utan att spilla, och måttskalan på insidan sparar ett mått när du kokar upp vätska.</p>
<p>Handtaget är ergonomiskt och ska förbli svalt under användning. Kastrullen fungerar på alla typer av spisar, inklusive induktion, och går att diska i maskin. Tre liter ger gott om plats för pasta, potatis och soppa till hela familjen.</p>
HTML,
			'good'    => [ 'Familjer som lagar mycket i samma kastrull', 'Dig som vill ha ett klassiskt, hållbart rostfritt kärl' ],
			'less'    => [ 'Dig som vill ha keramisk yta' ],
		],
		[
			'ean'     => '0083421652362',
			'price'   => 1349,
			'name'    => 'Scanpan CTX kastrull med lock 1,8 liter',
			'role'    => 'Premiumval',
			'reviews' => [],
			'verdict' => 'Danskdesignad CTX-serie med keramisk titanbeläggning, ugnsklar upp till 260 °C och metallredskap fungerar.',
			'why'     => <<<'HTML'
<p>Scanpan har tillverkat grytor, kastruller och stekpannor sedan 1956, med huvudkontor utanför Århus. CTX-serien kombinerar en keramisk titanbeläggning med rostfritt stål och ger effektiv, jämn värmespridning.</p>
<p>Här kan du använda köksverktyg av metall, kastrullen fungerar på alla hällar inklusive induktion och tål ugn upp till 260 °C. Det är ett steg upp i pris, men också ett val för dig som vill ha en kastrull som ska hålla i många år.</p>
HTML,
			'good'    => [ 'Dig som lagar mycket och vill ha en proffsinspirerad kastrull', 'Den som vill kunna använda metallredskap' ],
			'less'    => [ 'Dig som söker den lägsta möjliga prislappen' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du kastrull</h2>
<h3>Storlek och volym</h3>
<p>En kastrull på 1,5–2 liter räcker för de flesta vardagsrätter för en till tre personer: sås, gröt, kokt ägg och en portion potatis. Lagar du pasta, soppa eller potatis åt en hel familj är 3 liter eller mer bekvämare. Tänk också på att en för stor kastrull med lite innehåll kan göra att såser reduceras för snabbt och bränner fast.</p>
<p>Många köper med fördel flera storlekar. En liten kastrull för sås och mjölk, en mellanstor för vardagen och en stor för pasta täcker nästan alla behov.</p>
<h3>Material och värmespridning</h3>
<p>Rostfritt stål är tåligt, tål metallredskap och blir inte missfärgat av syra. Rent stål leder dock värme dåligt, så bra kastruller har en flerskiktad botten med aluminium eller koppar i mitten. Kastruller med tre skikt, så kallad triply, värms jämnare och minskar risken för heta punkter där maten bränner fast.</p>
<p>Aluminium är lätt och leder värme bra men kräver ofta beläggning. Emaljerat stål och gjutjärn håller värmen länge men är tyngre. Ska kastrullen användas dagligen är en tjock botten viktigare än något annat.</p>
<h3>Beläggning</h3>
<p>Keramisk non-stick gör det lättare att steka och koka utan att maten fastnar och är lätt att rengöra, men beläggningar slits med tiden och mår bäst av skonsam hantering. Utan beläggning, som i klassiskt rostfritt, fungerar kastrullen året runt med alla redskap, men du får vara noggrannare med värmen. Vill du undvika PFAS ska du leta efter modeller som uttryckligen är märkta som PFAS-fria.</p>
<h3>Passar kastrullen din häll?</h3>
<p>Har du induktion måste botten vara magnetisk. Alla kastruller i guiden ovan nämner induktion eller fungerar på alla typer av spisar, men kontrollera alltid produktbeskrivningen. En platt, jämn botten ger bäst kontakt med hällen, oavsett typ.</p>
<h3>Lock, handtag och ugn</h3>
<p>Ett glaslock gör att du kan följa tillagningen utan att släppa ut ånga, men tål ofta lägre temperatur än kastrullen själv. Handtag i rostfritt stål tål ugn, medan handtag i plast eller trä har lägre gränser. Kolla därför alltid maxtemperaturen om du vill gratinera eller hålla maten varm i ugnen. En hällkant eller ett pip gör det lättare att hälla utan att spilla.</p>
<h3>Skötsel</h3>
<p>Även om många kastruller tål maskindisk håller de ofta längre vid handdisk, särskilt de med beläggning. Undvik att överhetta en tom kastrull, och låt den svalna innan du sköljer med kallt vatten.</p>
<p>Se alla <a href="/grytor-stekpannor/kastrull/">kastruller</a> hos butikerna vi samarbetar med.</p>
HTML,
	'faq'      => [
		[ 'Vilken kastrull är bäst för induktion?', 'En kastrull med magnetisk botten, som rostfritt stål med stålkärna, fungerar bäst på induktion. Kontrollera att produkten uttryckligen anger induktion, och välj en jämn, platt botten för bästa kontakt.' ],
		[ 'Vilken storlek på kastrull behöver jag?', 'För en till två personer räcker 1,5–2 liter till de flesta rätter. Är ni fyra eller fler, eller lagar du pasta och soppa i större mängder, är 3 liter eller mer ett bättre val.' ],
		[ 'Är rostfritt stål eller non-stick bäst för kastrull?', 'Rostfritt stål är tåligt och tål metallredskap, medan non-stick är lättare att rengöra och bra för gröt och såser. Många har båda typerna: en non-stick för mjölkbaserat och en rostfri för resten.' ],
		[ 'Hur många kastruller behöver man i ett kök?', 'Två till tre kastruller i olika storlekar täcker de flesta behov. En liten för sås, en mellanstor för vardagen och en större för pasta eller soppa är en bra start.' ],
		[ 'Kan man sätta en kastrull i ugnen?', 'Ja, om både kastrull och handtag är ugnssäkra. Locket, särskilt i glas, tål ofta lägre temperatur, så kontrollera maxtemperaturen i produktbeskrivningen innan du använder ugnen.' ],
		[ 'Vad betyder triply eller tre skikt i en kastrull?', 'Det betyder att botten, och ibland hela kastrullen, består av tre lager metall, oftast stål med aluminium i mitten. Det ger snabbare och jämnare värmespridning än enkelt stål.' ],
		[ 'Hur undviker jag att sås och gröt bränner fast?', 'Använd en kastrull med tjock botten, håll värmen måttlig och rör ofta. En keramisk non-stick-beläggning hjälper också, särskilt vid mjölkbaserade rätter.' ],
		[ 'Tål kastruller maskindisk?', 'Många gör det, men handdisk är skonsammare och förlänger oftast livslängden, särskilt för kastruller med beläggning. Följ alltid tillverkarens anvisning.' ],
		[ 'Hur länge håller en bra kastrull?', 'En väl vald kastrull i rostfritt stål kan hålla i många år med normal skötsel. Beläggningar slits snabbare än själva metallen, så skonsam rengöring och undvikande av överhettning förlänger livslängden.' ],
		[ 'Vad är skillnaden mellan kastrull och gryta?', 'En kastrull är oftast högre och smalare med ett långt handtag, och används till sås, gröt och kokning på spisen. En gryta är bredare, har två öronhandtag och lämpar sig bättre för långkok och ugn.' ],
	],
];
