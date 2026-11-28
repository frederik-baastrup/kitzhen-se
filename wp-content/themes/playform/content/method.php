<?php
/**
 * Siden "Så väljer vi produkter" (metode for købsguides). Skrevet på svensk til kitzhen.se fra bunden –
 * de andre sites har deres egen formulering (ingen duplicate content på tværs af domæner).
 */

defined( 'ABSPATH' ) || exit;

return [
	'title'   => 'Så väljer vi produkter',
	'excerpt' => 'Vilka krav en produkt måste uppfylla för att komma med i våra köpguider, vad vi lägger vikt vid och vad vi inte kan bedöma.',
	'html'    => <<<'HTML'
<p class="lead">Våra köpguider pekar ut de modeller vi tycker är mest intressanta att titta närmare på. Vi har inte haft dem i vårt eget kök, och därför berättar vi här exakt hur valen görs – så kan du själv avgöra hur mycket du vill luta dig mot dem.</p>

<h2>Grundkrav</h2>
<ul>
<li>Produkten måste säljas av någon av <a href="/vara-butiker/">butikerna vi samarbetar med</a>. Vi jämför alltså bara det som de har i sortimentet – inte hela marknaden.</li>
<li>Den måste ha funnits i lager och haft en bild när guiden skrevs. Därefter uppdateras pris och lagerstatus automatiskt varje dag.</li>
<li>Den måste passa precis det som guiden handlar om. En grillpanna hör inte hemma i en guide om gasolgrillar.</li>
<li>Vi tar med högst fem modeller per guide, så att det blir lätt att välja.</li>
</ul>

<h2>Det här väger tyngst</h2>
<p><strong>Egenskaperna som spelar roll för just den produkttypen.</strong> För varje sorts utrustning tittar vi på det fåtal egenskaper som avgör om den gör jobbet: kapacitet och effekt för köksmaskiner, material och botten för kastruller och stekpannor, ståltyp för knivar, brännare och grillyta för grillar.</p>
<p><strong>Vad du får för pengarna.</strong> Ger en billigare modell nästan samma sak blir den oftast vårt val i sin prisklass.</p>
<p><strong>Varumärke och garanti.</strong> Tillverkare med gott rykte inom just den kategorin och en längre garanti väger över när allt annat är lika.</p>
<p><strong>Vem den passar.</strong> Många modeller är inte bättre än andra, bara bättre på något särskilt – ett litet kök, en stor familj, en snål budget. Vid varje val skriver vi därför vad den är bra och mindre bra på.</p>

<h2>Recensioner</h2>
<p>Hittar vi en oberoende recension av exakt samma modell från ett annat medium länkar vi till den, och då väger den tungt. Hittar vi ingen står det "Vår bedömning" vid produkten, så att du ser att valet bygger på produktdata och inte på egen provning.</p>

<h2>Så använder vi AI</h2>
<p>Vi använder AI (artificiell intelligens) till grovjobbet: att gå igenom butikernas produktdata, leta efter recensioner av exakt samma modell och skriva utkast till guider och produkttexter. AI:n får bara använda uppgifter från butikerna och från recensionerna – den får aldrig hitta på mått, effekt eller material. Texterna kontrolleras automatiskt mot produktdatan innan de publiceras.</p>

<h2>Det här spelar ingen roll</h2>
<p>Provisionen, vilken butik som säljer produkten och betalning för placering påverkar inte valen. Ingen kan köpa sig in i en guide. Läs gärna <a href="/sa-tjanar-vi-pengar/">hur vi tjänar pengar</a>.</p>

<h2>Det kan vår bedömning inte säga</h2>
<p>Specifikationer säger ingenting om hållbarhet, finish eller hur en maskin låter efter ett år. Läs därför gärna recensioner och kundomdömen hos butiken innan du köper, och kontrollera alltid slutpris och leveranstid hos butiken.</p>

<p>Ser du ett fel i en guide eller saknar du en produkt som borde vara med? Skriv till oss – vi går igenom guiderna löpande.</p>
HTML,
];
