<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (28 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-gasolgrill',
	'date'     => '2026-11-28 09:00:00',
	'keyword'  => 'gasolgrill',
	'title'    => 'Gasolgrill: våra 4 val',
	'excerpt'  => 'Hur många brännare behöver du? Här är vår bedömning av bästa gasolgrill hos butikerna vi samarbetar med.',
	'more_cat' => 'gasolgrill',
	'intro'    => <<<'HTML'
<p>En gasolgrill är snabb att tända och enkel att styra. Antalet brännare, grillytan och materialet i gallren avgör hur flexibel den är – från snabb grillning av korv till långsam tillagning med indirekt värme.</p>
<p>Här är våra fyra val bland gasolgrillarna hos butikerna vi samarbetar med.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0077924893933',
			'price'   => 7100,
			'name'    => 'Weber Spirit E-325',
			'role'    => 'Bäst totalt',
			'reviews' => [],
			'verdict' => 'Tre brännare och en kraftfull Sear Zone, nedfällbara sidobord och förvaringsskåp.',
			'why'     => <<<'HTML'
<p>Weber Spirit E-325 har tre brännare och en Sear Zone för snabb bryning, men klarar också varsam grillning på lägre temperatur. Det gör den flexibel för allt från grönsaker och fisk till kött.</p>
<p>Sidoborden kan fällas ned när grillen inte används, och det finns ett skåp för förvaring. Ett tryggt val för den som grillar ofta.</p>
HTML,
			'good'    => [ 'Familjer som grillar ofta', 'Bryning och indirekt värme' ],
			'less'    => [ 'Mycket små balkonger' ],
		],
		[
			'ean'     => '0629162158178',
			'price'   => 7990,
			'name'    => 'Napoleon Freestyle 425D',
			'role'    => 'Bäst grillyta',
			'reviews' => [],
			'verdict' => 'Fyra bottenbrännare i rostfritt stål och porslinsemaljerade gjutjärnsgaller.',
			'why'     => <<<'HTML'
<p>Napoleon Freestyle 425 har fyra bottenbrännare i rostfritt stål som ger jämn värme över hela grillytan. Det gör det enkelt att arbeta med både direkt och indirekt grillning.</p>
<p>Gallren i porslinsemaljerat gjutjärn lagrar värmen effektivt. Ett bra val för dig som ofta har gäster.</p>
HTML,
			'good'    => [ 'Större sällskap', 'Indirekt grillning' ],
			'less'    => [ 'Liten uteplats' ],
		],
		[
			'ean'     => '6410416236377',
			'price'   => 4995,
			'name'    => 'Mustang Greenville 4',
			'role'    => 'Bäst för pengarna',
			'reviews' => [],
			'verdict' => 'Fyra gjutjärnsbrännare, 14 kW och en grillyta på 77 × 41 cm med halva ytan som stekyta.',
			'why'     => <<<'HTML'
<p>Mustang Greenville 4 har fyra gjutjärnsbrännare med piezotändning och en total effekt på 14 kW. Grillytan är 77 × 41 centimeter, där hälften är grillgaller och hälften plan stekyta i mattemaljerat gjutjärn.</p>
<p>Ett varmhållningsgaller och sidobord med trädetaljer gör den komplett. Mycket grill för pengarna.</p>
HTML,
			'good'    => [ 'Liten budget', 'Grill och stekhäll i ett' ],
			'less'    => [ 'Dig som vill ha ett välkänt premiummärke' ],
		],
		[
			'ean'     => '0077924895678',
			'price'   => 6999,
			'name'    => 'Weber Q 2800N+ med premiumvagn',
			'role'    => 'Bäst kompakt',
			'reviews' => [],
			'verdict' => 'Plusbrännare för större temperaturintervall och 37 % mer utrymme under locket än tidigare modeller.',
			'why'     => <<<'HTML'
<p>Weber Q 2800N+ klarar både låga temperaturer för revbensspjäll och hög värme för biffar. Plusbrännaren utökar temperaturintervallet, och brännaren och värmedeflektorn fördelar värmen jämnt.</p>
<p>Jämfört med tidigare modeller har den 14 % större grillyta och 37 % mer utrymme under det höga locket. Premiumvagnen gör den till en fullvärdig grill på liten yta.</p>
HTML,
			'good'    => [ 'Balkonger och mindre uteplatser', 'Par och små familjer' ],
			'less'    => [ 'Stora sällskap' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du gasolgrill</h2>
<h3>Antal brännare</h3>
<p>Två–tre brännare räcker för de flesta. Fler brännare gör det lättare att grilla med direkt värme på ena sidan och indirekt på den andra.</p>
<h3>Grillyta och galler</h3>
<p>Gjutjärnsgaller håller värmen och ger tydliga grillränder. Rostfria galler är lättare att sköta.</p>
<h3>Säkerhet</h3>
<p>Använd en regulator som passar flaskan, kontrollera slangen varje säsong och grilla aldrig under tak eller på inglasad balkong. Kolla vad som gäller i din bostadsrättsförening.</p>
<p>Se alla <a href="/grill/gasolgrill/">gasolgrillar</a>, <a href="/grill/kolgrill/">kolgrillar</a> och <a href="/grill/grilltillbehor/">grilltillbehör</a>.</p>
HTML,
	'faq'      => [
		[ 'Hur många brännare behöver en gasolgrill?', 'För en mindre familj räcker två–tre brännare. Ska du grilla för många eller använda indirekt värme är fyra brännare praktiskt.' ],
		[ 'Får man grilla med gasol på balkongen?', 'Det beror på bostadsrättsföreningens eller hyresvärdens regler. Grilla aldrig på inglasad balkong eller under tak.' ],
		[ 'Hur rengör man gasolgrillen?', 'Bränn av gallret på hög värme efter grillningen och borsta det. Töm fettbrickan regelbundet.' ],
	],
];
