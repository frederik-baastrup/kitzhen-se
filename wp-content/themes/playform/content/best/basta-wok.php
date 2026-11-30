<?php
/**
 * Köpguide för kitzhen.se, skriven på svenska från bunden (30 nov. 2026). Fakta om produkterna kommer bara från
 * butikernas produktdata. Ingen påstådd egen provning – alla val är "vår bedömning".
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'basta-wok',
	'date'     => '2026-11-30 09:00:00',
	'keyword'  => 'wok',
	'title'    => 'Wok: våra 5 val',
	'excerpt'  => 'Vilken wokpanna ska du välja? Här är vår bedömning av bästa wok hos butikerna vi samarbetar med, från kolstål till non-stick.',
	'more_cat' => 'wok',
	'intro'    => <<<'HTML'
<p>Wok handlar om hög värme, snabba rörelser och en panna som tål det. Rätt wokpanna gör att grönsakerna blir knapriga, köttet får färg och rätten får den rökiga smak som är själva poängen med asiatisk matlagning.</p>
<p>Skillnaderna mellan modellerna ligger främst i material, storlek och om pannan fungerar på induktion. Här är fem wokpannor hos butikerna vi samarbetar med, valda för att täcka kolstål, non-stick och olika prisnivåer. Du hittar vår bedömning av bästa wok för vardagsmaten längre ner.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7340039275608',
			'price'   => 549,
			'name'    => 'Satake Wokpanna i kolstål 32 cm',
			'role'    => 'Bäst samlet',
			'reviews' => [],
			'verdict' => 'Kolstål i 2,5 mm, 32 cm i diameter och förinbränd från fabrik.',
			'why'     => <<<'HTML'
<p>Satakes wokpanna är tillverkad av 2,5 mm tjockt kolstål, det traditionella materialet för wok, med en diameter på 32 cm. Pannan kommer förinbränd från fabrik och kan användas direkt.</p>
<p>Kolstål värms snabbt och tål mycket hög hetta, vilket passar stir-fry, ångkokning och fritering. Ett tydligt val för dig som vill ha en riktig wok.</p>
HTML,
			'good'    => [ 'Dig som vill ha traditionell wok', 'Stir-fry på hög värme' ],
			'less'    => [ 'Dig som vill slippa underhåll av kolstål' ],
		],
		[
			'ean'     => '7350101119457',
			'price'   => 659,
			'name'    => 'Mareld Wok 36 cm, förinbränd kolstål',
			'role'    => 'Bäst för induktion och stora portioner',
			'reviews' => [],
			'verdict' => '36 cm i 3 mm kolstål med 20 cm botten som fungerar på alla spisar, även induktion.',
			'why'     => <<<'HTML'
<p>Mareld Wok är tillverkad av 3 mm tjockt kolstål och har en lutande form som gör det lätt att vända ingredienserna. Bottendiametern på 20 cm ger bra kontakt med värmekällan.</p>
<p>Till skillnad från många traditionella wokpannor fungerar den även väl på induktionshällar. Den förinbrända ytan ger en naturlig non-stick-effekt som förbättras med tiden.</p>
HTML,
			'good'    => [ 'Induktionshäll', 'Större hushåll' ],
			'less'    => [ 'Dig som vill ha en mindre och lättare panna' ],
		],
		[
			'ean'     => '5028250144348',
			'price'   => 301,
			'name'    => 'Kitchencraft Wokpanna 30 cm, svart',
			'role'    => 'Bäst budget',
			'reviews' => [],
			'verdict' => '30 cm i kolstål med non-stick-beläggning, anpassad för induktion.',
			'why'     => <<<'HTML'
<p>Kitchencrafts svarta wok har en kraftig konstruktion i kolstål som håller värmen väl. Den är induktionsanpassad och fungerar på alla typer av spisar.</p>
<p>Non-stick-beläggningen gör att maten släpper lätt och att pannan blir enkel att rengöra. Ett prisvärt val för dig som vill börja woka utan stor investering.</p>
HTML,
			'good'    => [ 'Liten budget', 'Induktion' ],
			'less'    => [ 'Dig som vill ha ett extra tåligt kolstål' ],
		],
		[
			'ean'     => '5028250519009',
			'price'   => 563,
			'name'    => 'Masterclass Professionell Wok 30 cm, non-stick',
			'role'    => 'Bäst för enkel skötsel',
			'reviews' => [],
			'verdict' => '30 cm med non-stick, för alla värmekällor inklusive induktion, maskindiskbar och 15 års garanti.',
			'why'     => <<<'HTML'
<p>Masterclass-woken har non-stick-beläggning och ett nitat handtag i rostfritt stål. Diametern är 30 cm och den fungerar på alla värmekällor, inklusive induktionshäll.</p>
<p>Pannan kan maskindiskas och har 15 års garanti. Det gör den till ett bekymmersfritt val i vardagen.</p>
HTML,
			'good'    => [ 'Snabb och enkel rengöring', 'Dig som är ny på wok' ],
			'less'    => [ 'Dig som vill ha den rökiga woksmaken från kolstål' ],
		],
		[
			'ean'     => '3168430376823',
			'price'   => 669,
			'name'    => 'Tefal Experience Wokpanna 28 cm',
			'role'    => 'Bäst med temperaturindikator',
			'reviews' => [],
			'verdict' => '28 cm i återvunnet aluminium med 7-lagers non-stick och Thermo-Signal-indikator.',
			'why'     => <<<'HTML'
<p>Tefal Experience har en 7-lagers non-stick-beläggning förstärkt med mineraler och koppar. Thermo-Signal-indikatorn visar när pannan nått rätt temperatur för stekning på hög värme.</p>
<p>Pannan är tillverkad av återvunnet aluminium och Thermo-Fusion Plus-botten ger snabb och jämn uppvärmning på alla typer av hällar, inklusive induktion.</p>
HTML,
			'good'    => [ 'Dig som vill se när pannan är het', 'Wokrätter, grönsaker, kött och nudlar' ],
			'less'    => [ 'Dig som vill ha traditionellt kolstål' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Så väljer du wok</h2>
<h3>Material</h3>
<p>Kolstål är det klassiska materialet. Det värms snabbt, tål mycket hög hetta och blir med tiden alltmer nonstick när du använder och oljar in det. Non-stick-pannor är enklare att sköta men tål inte lika hög värme och bör inte användas med vassa redskap. Gjutjärn är tungt men håller värmen länge.</p>
<h3>Storlek</h3>
<p>En wok på 28–32 cm räcker för två till tre personer. Vill du laga mat till fler är 36 cm bättre. En stor panna ger plats att röra utan att ingredienserna hamnar utanför kanten.</p>
<h3>Platt eller rund botten</h3>
<p>Rundbottnade woks passar gasspis med wokring. På elektriska plattor och induktion fungerar en wok med platt eller liten platt botten bäst, eftersom kontaktytan mot hällen avgör hur effektivt värmen överförs.</p>
<h3>Induktion</h3>
<p>Kontrollera alltid att pannan är märkt för induktion om du har en sådan häll. Kolstål och järn fungerar normalt, aluminium kräver en magnetisk botten.</p>
<h3>Skötsel av kolstål</h3>
<p>En ny kolstålswok bränns in eller oljas för att få en skyddande yta. Diska med hett vatten och borste, torka direkt och olja in lätt efter användning så att den inte rostar.</p>
<p>Se alla <a href="/grytor-stekpannor/wok/">wokpannor</a> med aktuella priser.</p>
HTML,
	'faq'      => [
		[ 'Vilken är den bästa wokpannan?', 'Det beror på hur du lagar mat, men vår bedömning är att Satakes kolstålswok är det bästa allroundvalet för den som vill ha en traditionell wok.' ],
		[ 'Är kolstål eller non-stick bäst för wok?', 'Kolstål ger högre hetta och mer smak, medan non-stick är enklare att sköta. Väljer du kolstål får du en panna som blir bättre med tiden.' ],
		[ 'Kan man använda wok på induktion?', 'Ja, om pannan har en magnetisk botten. Kolstålswokar och modeller märkta för induktion fungerar.' ],
		[ 'Vilken storlek wok ska jag välja?', '28–32 cm räcker för två till tre personer. Välj 36 cm om du ofta lagar mat till fler.' ],
		[ 'Hur bränner man in en wok?', 'Värm pannan tills den blir blå eller grå, pensla med lite neutral olja och låt den kallna. Upprepa gärna ett par gånger.' ],
		[ 'Varför ska man olja in en kolstålswok?', 'Oljan skyddar mot rost och bygger upp en släppande yta. Torka pannan direkt efter disk och olja in lätt.' ],
		[ 'Går det att diska wok i diskmaskin?', 'Det beror på modellen. Kolstålswokar ska diskas för hand, medan vissa non-stick-modeller, som Masterclass, tål maskindisk.' ],
		[ 'Behöver en wok ha lock?', 'Nej, men ett lock är praktiskt för ångkokning och för att hålla värmen. Woklock säljs ofta separat.' ],
		[ 'Vad ska man laga i en wok?', 'Woken passar för stir-fry, nudlar, ris, grönsaker och snabbstekt kött. Den stora ytan gör att ingredienserna kan röras om utan att trängas.' ],
	],
];
