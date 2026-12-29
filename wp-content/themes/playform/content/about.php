<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-oss',
	'excerpt' => 'Kitzhen samlar köksutrustning från butikerna vi samarbetar med och hjälper dig att välja. Läs om vem som driver sajten och hur vi arbetar.',
	'labels'  => [ 'more' => 'Se profil och artiklar', 'owner' => 'Ägare', 'editor' => 'Ansvarig redaktör', 'shops' => 'Butiker vi samarbetar med', 'shops_url' => '/vara-butiker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Kitzhen är en plats för dig som tycker om att laga mat. Vi samlar köksutrustning från flera butiker och hjälper dig att hitta det som passar ditt kök.</p>

<h2>Vad är Kitzhen?</h2>
<p>På Kitzhen kan du upptäcka kastruller, stekpannor, knivar, köksmaskiner, kaffebryggare, grillar och porslin på ett och samma ställe. Allt kommer från <a href="/vara-butiker/">butikerna vi samarbetar med</a>, och priserna uppdateras varje dag.</p>
<p>Du kan söka efter något särskilt, filtrera på pris och märke eller bara titta runt och få idéer till nästa middag.</p>

<h2>Guider som gör valet enklare</h2>
<p>I våra <a href="/kopguide/">köpguider</a> förklarar vi skillnader i material, storlek och funktioner på vanlig svenska. Varje guide avslutas med några få förslag för olika behov, så att du snabbt kommer vidare.</p>

<h2>Vem ligger bakom?</h2>
{WHO}
<p>Kitzhen grundades av Frederik Jensen, som också är redaktör. Sajten drivs av hans danska företag Mondae och finns även i en dansk version. Tanken är att det ska vara lika trevligt att välja köksutrustning som att använda den.</p>

<h2>Så fungerar det</h2>
<p>När du har hittat rätt klickar du vidare och handlar direkt i butiken. Kitzhen är gratis att använda, och vi får provision från butiken om du köper något. Läs mer om <a href="/sa-valjer-vi-produkter/">hur vi väljer produkter</a> och <a href="/sa-tjanar-vi-pengar/">hur vi tjänar pengar</a>.</p>

<h2>Kontakt</h2>
<p>Har du en fråga eller ett förslag på en guide? Mejla oss på {MAIL}.</p>
{FACTS}
HTML,
];
