<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (28 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-blender',
	'date'     => '2026-11-28 09:00:00',
	'keyword'  => 'blender',
	'title'    => 'Blender: våra 5 val',
	'excerpt'  => 'Smoothies, soppor eller krossad is? Här är vår bedömning av bästa blender hos butikerna vi samarbetar med.',
	'more_cat' => 'blender',
	'intro'    => <<<'HTML'
<p>En blender gör smoothies, soppor, såser och krossad is på några sekunder. Skillnaden mellan modellerna sitter i motorn, knivarna och kannan – och i om blendern kan värma maten själv.</p>
<p>Här är våra fem val bland blendrarna hos butikerna vi samarbetar med.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7044876039941',
			'price'   => 1499,
			'name'    => 'Wilfa Xplode Boost 1,8 liter',
			'role'    => 'Bäst totalt',
			'reviews' => [],
			'verdict' => '1200 W, glaskanna på 1,8 liter, avtagbara knivar och 18 hastighetsinställningar.',
			'why'     => <<<'HTML'
<p>Wilfa Xplode Boost har en motor på 1200 W och en rymlig glaskanna på 1,8 liter. Knivarna kan tas av, vilket gör rengöringen snabbare.</p>
<p>Med 18 hastighetsinställningar kan du styra allt från grova salsor till släta smoothies och drinkar med is.</p>
HTML,
			'good'    => [ 'Stora satser', 'Dig som vill ha glaskanna' ],
			'less'    => [ 'Små kök' ],
		],
		[
			'ean'     => '5712162000266',
			'price'   => 1499,
			'name'    => 'RAW X1500',
			'role'    => 'Bäst kraft',
			'reviews' => [],
			'verdict' => '32 000 varv per minut och sex härdade knivar – friktionen kan värma soppor.',
			'why'     => <<<'HTML'
<p>RAW X1500 är en powerblender som går upp till 32 000 varv per minut (2 hk). Sex knivar i härdat rostfritt stål roterar så snabbt att friktionen kan användas för att värma soppor och såser.</p>
<p>Hastigheten ställs steglöst, och iskrossfunktionen gör det enkelt att mixa fryst frukt.</p>
HTML,
			'good'    => [ 'Fryst frukt och is', 'Varma soppor' ],
			'less'    => [ 'Dig som vill ha en tyst blender' ],
		],
		[
			'ean'     => '0622356233804',
			'price'   => 1529,
			'name'    => 'Ninja Foodi Blender HB150',
			'role'    => 'Bäst med värme',
			'reviews' => [],
			'verdict' => 'Blender och soppkokare i ett – 1000 W och inbyggt värmeelement.',
			'why'     => <<<'HTML'
<p>Ninja HB150 kombinerar en blender på 1000 W med en soppkokare. Det inbyggda värmeelementet gör att du kan mixa och värma direkt i kannan.</p>
<p>Den hanterar allt från mjuk frukt till nötter och is. Ett bra val om du gör mycket soppa.</p>
HTML,
			'good'    => [ 'Soppor och såser', 'Dig som vill spara steg' ],
			'less'    => [ 'Dig som bara gör smoothies' ],
		],
		[
			'ean'     => '4009839427015',
			'price'   => 1887,
			'name'    => 'Zwilling Enfinigy blender 1,4 liter',
			'role'    => 'Bäst program',
			'reviews' => [],
			'verdict' => '1200 W, knivblad från Solingen, fem automatiska program och 12 hastigheter.',
			'why'     => <<<'HTML'
<p>Zwillings Enfinigy-blender har ett knivblad i rostfritt stål tillverkat i Solingen och en motor på 1200 W. Den klarar frusen frukt, nötter och isbitar.</p>
<p>Fem automatiska program – bland annat smoothie, is och rengöring – och 12 hastigheter gör den enkel att använda. Kannan på 1,4 liter är BPA-fri och tål både värme och kyla.</p>
HTML,
			'good'    => [ 'Dig som vill använda program', 'Design' ],
			'less'    => [ 'Stora satser' ],
		],
		[
			'ean'     => '8006447005624',
			'price'   => 1699,
			'name'    => 'Nutribullet Power Core 2 liter',
			'role'    => 'Bäst för familjen',
			'reviews' => [],
			'verdict' => '1400 W, upp till 20 000 varv per minut, tre hastigheter och puls.',
			'why'     => <<<'HTML'
<p>Nutribullet Power Core har en motor på 1400 W som går upp till 20 000 varv per minut, och kannan rymmer 2 liter.</p>
<p>Tre hastigheter och en pulsfunktion ger kontroll beroende på ingredienserna. Kannans storlek gör den bra för hela familjens frukost.</p>
HTML,
			'good'    => [ 'Familjer', 'Smoothies varje dag' ],
			'less'    => [ 'Dig som vill ha värmefunktion' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du blender</h2>
<h3>Effekt och knivar</h3>
<p>Mer effekt gör det lättare att mixa is, fryst frukt och nötter. Knivarnas form och kannans utformning avgör hur väl allt dras ned mot knivarna.</p>
<h3>Kanna</h3>
<p>Glas repas inte och tål värme, plast (Tritan) är lättare och tål stötar. Avtagbara knivar gör rengöringen enklare.</p>
<h3>Blender eller stavmixer?</h3>
<p>En blender ger slätast resultat. En <a href="/koksmaskiner/stavmixer/">stavmixer</a> är smidigare för soppa direkt i kastrullen.</p>
<p>Se alla <a href="/koksmaskiner/blender/">blenders</a> med aktuella priser.</p>
HTML,
	'faq'      => [
		[ 'Hur många watt behöver en blender?', 'För smoothies räcker ofta 600–1000 W. Ska du krossa is och mixa nötter regelbundet är 1200 W eller mer en fördel.' ],
		[ 'Kan man mixa varm soppa i en blender?', 'Ja, om kannan tål värme. Fyll inte för mycket och börja på låg hastighet.' ],
		[ 'Vad är skillnaden mellan blender och mixer?', 'I Sverige används orden ofta om samma sak. Med mixer menar många en stavmixer, medan blender oftast syftar på en bordsmodell med kanna.' ],
	],
];
