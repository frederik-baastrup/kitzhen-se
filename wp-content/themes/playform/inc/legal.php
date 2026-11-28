<?php
/**
 * Integritetspolicy og cookiepolicy på svensk (GDPR, lagen om elektronisk kommunikation/PTS).
 * Skrevet ud fra, hvad siden faktisk gør i dag. Sitets navn, domæne og firma kommer fra playform_site() ({NAME}, {DOMAIN} osv. erstattes i playform_legal_fill()).
 * Ændres teksten, så hæv PLAYFORM_LEGAL_VERSION, så siderne opdateres ved næste udrulning
 * (kun hvis redaktøren ikke selv har rettet dem – se playform_update_legal_pages()).
 */

defined( 'ABSPATH' ) || exit;

const PLAYFORM_LEGAL_VERSION = 1; // kitzhen.se startede på 1 (28. nov. 2026)

/** Indsætter sitets navn, domæne, e-mail m.m. i teksterne. */
function playform_legal_fill( string $html ): string {
	$site = playform_site();
	return strtr(
		$html,
		[
			'{NAME}'    => $site['name'],
			'{DOMAIN}'  => $site['domain'],
			'{EMAIL}'   => $site['email'],
			'{NICHE}'   => $site['niche'],
			'{COMPANY}' => $site['company'],
			'{ADDRESS}' => $site['address'],
			'{CVR}'     => $site['cvr'],
		]
	);
}

function playform_legal_privacy(): string {
	return playform_legal_fill( <<<'HTML'
<p><em>Senast uppdaterad: 28 november 2026</em></p>

<h2>Vem är personuppgiftsansvarig?</h2>
<p>{NAME} ({DOMAIN}) drivs av det danska företaget {COMPANY}, {ADDRESS}, CVR {CVR}. Du når oss alltid på <a href="mailto:{EMAIL}">{EMAIL}</a>.</p>

<h2>Vad {NAME} är</h2>
<p>{NAME} samlar {NICHE} från butikerna vi samarbetar med på ett ställe. Du kan inte köpa något direkt hos oss. När du klickar på "Till butiken" skickas du vidare till butiken, och det är butiken som hanterar ditt köp och de uppgifter som hör till det.</p>

<h2>Vilka uppgifter vi behandlar</h2>
<h3>När du besöker sidan</h3>
<p>Vår webbserver registrerar tekniska uppgifter som IP-adress, webbläsare och vilka sidor som visas. Det behövs för att kunna leverera sidan, skydda den mot missbruk och rätta fel. Uppgifterna sparas i serverns loggfiler under en begränsad tid och raderas sedan automatiskt. De används inte för att följa dig eller bygga profiler.</p>
<p>Den rättsliga grunden är vårt berättigade intresse av att driva en säker och fungerande webbplats (artikel 6.1 f i dataskyddsförordningen, GDPR).</p>

<h3>Statistik med Matomo</h3>
<p>Vi använder Matomo för att räkna besök och se vilka sidor som används, så att vi kan förbättra sidan. Matomo körs på vår egen server, så uppgifterna delas inte med någon annan. IP-adressen anonymiseras, och vi bygger inga profiler och använder inte statistiken för marknadsföring.</p>
<p>Utan ditt samtycke räknar Matomo bara besöket, utan att spara något på din enhet (inga cookies). Säger du ja till statistik sätter Matomo även cookies, så att vi ser om du har besökt sidan tidigare. Den rättsliga grunden är vårt berättigade intresse av att förbättra sidan (artikel 6.1 f) och, för cookies, ditt samtycke (artikel 6.1 a).</p>

<h3>När du prenumererar på nyhetsbrevet</h3>
<p>Prenumererar du på nyhetsbrevet sparar vi din e-postadress och tidpunkten för anmälan. Vi använder den bara för att skicka nyhetsbrevet. Du bekräftar prenumerationen via ett mejl och kan när som helst avsluta den via länken längst ned i varje utskick.</p>
<p>Den rättsliga grunden är ditt samtycke (artikel 6.1 a). Nyhetsbrevet skickas via MailerLite, som behandlar uppgifterna för vår räkning som personuppgiftsbiträde. Vi raderar din e-postadress när du avslutar prenumerationen.</p>

<h3>När du kontaktar oss</h3>
<p>Skriver du till oss använder vi dina uppgifter för att svara dig. Vi raderar korrespondensen när den inte längre behövs, och senast efter 12 månader.</p>

<h2>När du klickar vidare till en butik</h2>
<p>Länkarna till butikerna går via affiliatenätverket Partner-ads. Partner-ads registrerar klicket, så att butiken ser att du kom från {NAME} och så att vi kan få provision om du handlar. Det sker hos Partner-ads och butiken – inte på {DOMAIN} – och omfattas av deras egna integritetspolicyer. Vi får inga uppgifter om vem du är eller vad du köper, bara att ett köp har gjorts.</p>

<h2>Produktbilder</h2>
<p>Produktbilderna kommer från butikerna och sparas på vår egen server. När du tittar på en produkt skickas din IP-adress därför inte till butikerna.</p>

<h2>Vilka vi delar uppgifter med</h2>
<p>Vi säljer aldrig dina uppgifter. Vi använder följande personuppgiftsbiträden:</p>
<ul>
<li>SiteGround – drift av webbplatsen och e-post</li>
<li>MailerLite – utskick av nyhetsbrev</li>
</ul>

<h2>Dina rättigheter</h2>
<p>Du har rätt att få veta vilka uppgifter vi har om dig och att få dem rättade eller raderade. Du kan också invända mot behandlingen, begära att den begränsas och få ut dina uppgifter (dataportabilitet). Har du gett ditt samtycke kan du alltid återkalla det.</p>
<p>Kontakta oss på <a href="mailto:{EMAIL}">{EMAIL}</a> om du vill använda dina rättigheter. Är du missnöjd med hur vi behandlar dina uppgifter kan du klaga hos Integritetsskyddsmyndigheten (IMY), imy.se. Eftersom vi är ett danskt företag är det danska Datatilsynet, datatilsynet.dk, vår tillsynsmyndighet.</p>
HTML
	);
}

function playform_legal_cookies(): string {
	return playform_legal_fill( <<<'HTML'
<p><em>Senast uppdaterad: 28 november 2026</em></p>

<h2>Använder {NAME} cookies?</h2>
<p>{NAME} använder nödvändiga cookies och – bara om du säger ja – cookies för statistik. Vi använder inga cookies för marknadsföring. Du kan ändra ditt val när som helst via "Cookieinställningar" längst ned på varje sida.</p>
<p>Enligt lagen om elektronisk kommunikation (som Post- och telestyrelsen, PTS, har tillsyn över) får vi bara spara cookies som inte är nödvändiga om du har samtyckt till det. Därför frågar vi först.</p>

<h2>Nödvändiga cookies</h2>
<p>De här cookies behövs för att sidan ska fungera och kräver inget samtycke:</p>
<ul>
<li><b>pf_consent</b> kommer ihåg ditt cookieval (vilka kategorier du har sagt ja eller nej till, och när). Den sparas i upp till 12 månader, sedan frågar vi igen.</li>
<li>Inloggningscookies sätts bara om du loggar in som redaktör i administrationen.</li>
</ul>

<h2>Statistik (kräver samtycke)</h2>
<p>Vi använder Matomo, som körs på vår egen server, för besöksstatistik. Utan samtycke räknar Matomo besök utan cookies och med anonymiserad IP-adress. Säger du ja till statistik sätter Matomo de här cookies:</p>
<ul>
<li><b>_pk_id</b> känner igen din webbläsare vid nästa besök, så att vi kan se antalet unika besökare. Sparas i 12 månader.</li>
<li><b>_pk_ses</b> samlar sidvisningarna från ett besök. Sparas i 30 minuter.</li>
</ul>
<p>Uppgifterna stannar hos oss och delas inte med andra. Du kan säga nej och använda sidan precis som vanligt, och du kan alltid återkalla ditt samtycke – då raderar vi våra cookies från din webbläsare.</p>

<h2>Marknadsföring</h2>
<p>Vi använder inga cookies för marknadsföring. Om vi börjar göra det sätts de först när du har sagt ja.</p>

<h2>När du klickar vidare till en butik</h2>
<p>När du klickar på "Till butiken" skickas du via affiliatenätverket Partner-ads vidare till butiken. Partner-ads och butiken sätter sina egna cookies, så att de kan registrera att du kom från {NAME} och så att vi kan få provision om du handlar. Det sker på deras sidor, efter att du har lämnat {NAME}, och de ansvarar själva för det. Läs mer i Partner-ads och respektive butiks cookie- och integritetspolicy, och styr cookies i din webbläsare.</p>

<h2>Frågor</h2>
<p>Kontakta oss på <a href="mailto:{EMAIL}">{EMAIL}</a>. {NAME} drivs av {COMPANY}, CVR {CVR} (Danmark).</p>
HTML
	);
}

/**
 * Opdaterer privatlivs- og cookiepolitikken, når PLAYFORM_LEGAL_VERSION hæves – men kun hvis siden stadig
 * er vores egen tekst (enten med skabelonens [felter] eller uændret siden sidste version). Redaktørens
 * egne rettelser overskrives aldrig.
 */
function playform_update_legal_pages(): void {
	if ( (int) get_option( 'playform_legal_version' ) >= PLAYFORM_LEGAL_VERSION ) {
		return;
	}
	foreach ( [ 'integritetspolicy' => playform_legal_privacy(), 'cookies' => playform_legal_cookies() ] as $slug => $html ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			continue;
		}
		$ours = str_contains( $page->post_content, '[e-mail]' ) || str_contains( $page->post_content, '[dato]' )
			|| md5( $page->post_content ) === get_post_meta( $page->ID, '_pf_legal_hash', true );
		if ( $ours ) {
			wp_update_post( [ 'ID' => $page->ID, 'post_content' => $html ] );
			update_post_meta( $page->ID, '_pf_legal_hash', md5( get_post_field( 'post_content', $page->ID, 'raw' ) ) );
		}
	}
	update_option( 'playform_legal_version', PLAYFORM_LEGAL_VERSION, false );
}
