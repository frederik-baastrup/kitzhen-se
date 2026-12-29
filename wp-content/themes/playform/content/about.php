<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-oss',
	'excerpt' => 'Kitzhen samlar köksutrustning från butikerna vi samarbetar med och hjälper dig att välja. Läs om vem som driver sajten och hur vi arbetar.',
	'labels'  => [ 'more' => 'Se profil och artiklar', 'owner' => 'Ägare', 'editor' => 'Ansvarig redaktör', 'shops' => 'Butiker vi samarbetar med', 'shops_url' => '/vara-butiker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Det finns hundratals stekpannor att välja mellan, men du behöver bara en. Kitzhen hjälper dig att hitta den utan att ha tjugo flikar öppna.</p>

<h2>Så använder du Kitzhen</h2>
<p>Här kan du bläddra bland kastruller, knivar, köksmaskiner, kaffebryggare, grillar och porslin från <a href="/vara-butiker/">butikerna vi samarbetar med</a>. Priser och lagerstatus kommer från butikerna själva. När du har bestämt dig klickar du vidare och handlar direkt i butiken.</p>
<p>Vill du ha hjälp på vägen finns våra <a href="/kopguide/">köpguider</a>. Varje guide tar upp vad som skiljer modellerna åt och slutar med ett fåtal förslag.</p>

<h2>Vem ligger bakom?</h2>
{WHO}
<p>Kitzhen drivs av Frederik Jensen, som är grundare och redaktör. Sajten ägs av hans danska företag Mondae och har en dansk systersajt med samma namn. Vi är inte en del av någon butik eller tillverkare.</p>

<h2>Det här ska du känna till</h2>
<ul>
<li>Vi har inte provat produkterna själva. Förslagen bygger på produktdata, pris och omdömen från andra när sådana finns. <a href="/sa-valjer-vi-produkter/">Så väljer vi produkter</a>.</li>
<li>Vi tar hjälp av AI när vi skriver guider och produkttexter. Frederik Jensen ansvarar för innehållet och rättar fel.</li>
<li>Vi får provision om du handlar via en länk här. Priset för dig blir detsamma. <a href="/sa-tjanar-vi-pengar/">Så tjänar vi pengar</a>.</li>
</ul>

<h2>Hör av dig</h2>
<p>Har du hittat ett fel eller saknar du något? Mejla {MAIL}. Frågor om en beställning, leverans eller retur besvaras av butiken där du har handlat.</p>
{FACTS}
HTML,
];
