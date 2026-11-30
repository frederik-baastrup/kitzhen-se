<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-pizzaspade',
	'date'     => '2026-11-30 09:00:00',
	'keyword'  => 'pizzaspade',
	'title'    => 'Pizzaspade: våra 5 val',
	'excerpt'  => 'Aluminium, rostfritt eller perforerad? Här är vår bedömning av bästa pizzaspade hos butikerna vi samarbetar med.',
	'more_cat' => 'pizzaspade',
	'intro'    => <<<'HTML'
<p>Pizzaspaden är verktyget som tar pizzan in i den heta ugnen och ut igen utan att den tappar formen. Med fel spade fastnar degen, kanten viker sig eller pizzan landar snett – och det är lätt att bränna fingrarna när du arbetar nära värmen.</p>
<p>Här är våra fem val bland pizzaspadar hos butikerna vi samarbetar med. Vi har valt spadar i aluminium och rostfritt stål, en perforerad modell som du vänder pizzan med och en större modell för dig som lagar mycket pizza.</p>
<p>Det finns inte en spade som är bäst för alla. Många använder en spade för att skjuta in pizzan och en perforerad för att ta ut och vända den, så ofta är två spadar det bästa sättet att få goda resultat.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5060568342788',
			'price'   => 549,
			'name'    => 'Ooni pizzaspade i aluminium 30,5 cm',
			'role'    => 'Bäst totalt',
			'reviews' => [],
			'verdict' => 'Aluminiumspade med skarp kant, plats för pizzor upp till 30,5 cm.',
			'why'     => <<<'HTML'
<p>Ooni Pizzaspade i aluminium har plats för pizzor på upp till 30,5 cm i diameter och passar alla ugnar från Ooni. Spaden har en skarp ytterkant som gör det lätt att kila in den under den heta pizzan när den ska ut ur ugnen.</p>
<p>Ett tips från tillverkaren är att strö lite mjöl över spaden innan du skopar upp pizzan, så glider den lättare av in i ugnen. Det är en enkel och pålitlig spade som fungerar för de flesta hemmabagare.</p>
HTML,
			'good'    => [ 'Hemmabruk', 'Ooni-ugnar' ],
			'less'    => [ 'Dig som vill vända pizzan i ugnen' ],
		],
		[
			'ean'     => '5060568341132',
			'price'   => 599,
			'name'    => 'Ooni perforerad pizzaspade 30,5 cm',
			'role'    => 'Bäst perforerad',
			'reviews' => [],
			'verdict' => 'Perforerad spade med långt handtag i glasförstärkt nylon.',
			'why'     => <<<'HTML'
<p>Ooni Perforerad pizzaspade är gjord för att ta ut pizzan ur ugnen lika lätt som du stoppar in den. Hålen släpper igenom överflödigt mjöl, och den skarpa kanten gör att du enkelt kommer in under den färdiga pizzan.</p>
<p>Handtaget är långt och tillverkat i glasförstärkt nylon, vilket håller dig på avstånd från värmen. Spaden har plats för pizzor på upp till 30,5 cm och passar alla Oonis ugnar. Ett bra komplement till en vanlig spade.</p>
HTML,
			'good'    => [ 'Att vända och ta ut pizzan', 'Dig som vill hålla avstånd från värmen' ],
			'less'    => [ 'Dig som vill ha bara en spade' ],
		],
		[
			'ean'     => '7350101312223',
			'price'   => 489,
			'name'    => 'Kockums Jernverk pizzaspade i rostfritt stål',
			'role'    => 'Bäst i rostfritt stål',
			'reviews' => [],
			'verdict' => 'Svenskt tillverkad spade i rostfritt stål som tål maskindisk.',
			'why'     => <<<'HTML'
<p>Kockums Jernverk Pizzaspade är tillverkad i rostfritt stål och gör det lätt att placera pizzan på pizzastålet och lyfta av den när den är färdiggräddad. Den tål maskindisk, vilket gör rengöringen enkel.</p>
<p>Spaden är tillverkad i Anderstorp, och märket har en historia som går tillbaka till slutet av 1800-talet. Den finns även i varianter med handtagsskydd i neopren eller Tärnsjöläder. Ett bra val för dig som vill ha en robust spade med snygg design.</p>
HTML,
			'good'    => [ 'Pizzastål och sten', 'Dig som vill ha maskindisk' ],
			'less'    => [ 'Dig som vill ha extra långt handtag' ],
		],
		[
			'ean'     => '7350100570075',
			'price'   => 285,
			'name'    => 'Gourmetstål pizzaspade i aluminium',
			'role'    => 'Mest för pengarna',
			'reviews' => [],
			'verdict' => 'Kraftig aluminiumspade med träskaft och upphängningskrok.',
			'why'     => <<<'HTML'
<p>Gourmetstål Pizzaspade är tillverkad i kraftigt aluminium och har ett behagligt skaft i trä. Skaftet är dekorerat med Gourmetståls logga och utrustat med en krok så att du kan hänga upp spaden i köket.</p>
<p>Spaden lyfter pizzan ur ugnen eller från grillen på samma sätt som i Neapel. Det är ett enkelt och prisvärt val för dig som vill ha en vanlig spade utan extra funktioner.</p>
HTML,
			'good'    => [ 'Hemmabruk', 'Dig som vill ha ett billigt val' ],
			'less'    => [ 'Dig som lagar mycket pizza' ],
		],
		[
			'ean'     => '5056591603996',
			'price'   => 1195,
			'name'    => 'Gozney Pro pizzaspade medium',
			'role'    => 'Till den kräsne',
			'reviews' => [],
			'verdict' => 'Spade i premiumaluminium med slät yta och långt handtag.',
			'why'     => <<<'HTML'
<p>Gozney Pro Pizzaspade är en slitstark spade som gör det enkelt att lyfta, vrida och placera pizzor i ugnen. Den är tillverkad av premiumaluminium och har en slät yta som förhindrar att degen fastnar.</p>
<p>Den är lätt och ergonomisk, och det långa handtaget gör att du kan arbeta nära värmen utan att kompromissa med komforten. Spaden finns i storlekarna medium och large. Det passar dig som bakar ofta och vill ha ett professionellt verktyg.</p>
HTML,
			'good'    => [ 'Dig som bakar ofta', 'Stora ugnar' ],
			'less'    => [ 'Dig som vill ha lägre kostnad' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du pizzaspade</h2>
<h3>Material</h3>
<p>Aluminium är lätt och har ofta en skarp kant som kilar in under pizzan. Rostfritt stål är robust och tål maskindisk. Trä är vackert för servering men passar mindre bra i en het ugn. Välj efter hur du tänker använda spaden.</p>
<h3>Storlek</h3>
<p>Bladet bör vara något större än pizzan men inte så stort att det slår i ugnens sidor. En spade för 30 cm pizzor är lagom för de flesta hemmaugnar.</p>
<h3>Handtagets längd</h3>
<p>Ett långt handtag håller händerna borta från värmen och gör att du når bakom i ugnen. Kort handtag fungerar bäst vid servering eller i bänkugnar.</p>
<h3>Perforerad eller slät</h3>
<p>Perforerade spadar släpper igenom mjöl och används ofta för att vända och ta ut pizzan. Släta spadar passar bäst för att skjuta in rå pizza. Många använder båda.</p>
<h3>Kanten</h3>
<p>En tunn och skarp kant gör att spaden lätt går in under pizzan utan att förstöra botten. Kontrollera att kanten är jämn och slät.</p>
<h3>Skötsel</h3>
<p>Torka av spaden efter användning. Rostfritt tål ofta maskindisk, medan trä- och vissa aluminiumspadar bör diskas för hand.</p>
<p>Se alla <a href="/pizza-bakning/pizzaspade/">pizzaspadar</a> och <a href="/pizza-bakning/pizzaugn/">pizzaugnar</a>.</p>
HTML,
	'faq'      => [
		[ 'Vilken pizzaspade är bäst?', 'Det beror på hur du bakar. För de flesta är en aluminiumspade med skarp kant ett bra val, och en perforerad spade är ett bra komplement för att vända pizzan.' ],
		[ 'Behöver jag en perforerad pizzaspade?', 'Det är inget måste, men en perforerad spade gör det lättare att vända och ta ut pizzan, eftersom överflödigt mjöl faller igenom hålen.' ],
		[ 'Vilket material är bäst till pizzaspade?', 'Aluminium är lätt och bra för ugnen, rostfritt stål är robust och lätt att rengöra, och trä är bra för servering men mindre lämpligt i en het ugn.' ],
		[ 'Hur stor ska pizzaspaden vara?', 'Bladet ska vara något större än pizzan men få plats i ugnens öppning. För 30 cm pizzor räcker en spade för 30,5 cm.' ],
		[ 'Kan man använda pizzaspaden för servering?', 'Ja, många spadar fungerar för servering, särskilt träspadar. Metallspadar kan repa underlag, så använd en bräda.' ],
		[ 'Hur får jag pizzan att glida av spaden?', 'Strö lite mjöl eller semolina på spaden innan du lägger på pizzan, och skaka den lätt för att kontrollera att den rör sig fritt.' ],
		[ 'Hur rengör jag en pizzaspade?', 'Torka av spaden med en fuktig trasa eller diska den. Rostfria spadar tål ofta maskindisk, medan trä bör diskas för hand.' ],
		[ 'Behöver jag en längre spade till en stor ugn?', 'Ja, i djupa ugnar eller vid eldning är ett långt handtag en fördel, eftersom du håller händerna borta från värmen.' ],
		[ 'Kan jag använda en pizzaspade i grillen?', 'Ja, en pizzaspade fungerar även för att placera och lyfta pizza på grillen, förutsatt att den tål värmen.' ],
	],
];
