<?php
/**
 * Cookie-samtykke: en lille boks i bunden. Vises af JavaScript, kun hvis der ikke er et gyldigt valg.
 * Uden JavaScript sættes og køres intet ikke-nødvendigt.
 */
defined( 'ABSPATH' ) || exit;
$cookie_url = home_url( '/cookies/' );
?>
<div class="cc" id="cookie-banner" data-cc data-version="<?php echo (int) PLAYFORM_CONSENT_VERSION; ?>" tabindex="-1" role="dialog" aria-labelledby="cc-title" aria-describedby="cc-text" hidden>
	<div class="cc__view" data-cc-view="main">
		<h2 class="cc__title" id="cc-title">Cookies på <?php echo esc_html( playform_site( 'name' ) ); ?></h2>
		<p class="cc__text" id="cc-text">Vi använder nödvändiga cookies för att sidan ska fungera. Cookies för statistik och marknadsföring sätter vi bara om du säger ja. Du kan alltid ändra ditt val. Läs mer i vår <a href="<?php echo esc_url( $cookie_url ); ?>">cookiepolicy</a>.</p>
		<div class="cc__btns">
			<button type="button" class="cc__btn cc__btn--solid" data-cc-act="reject">Endast nödvändiga</button>
			<button type="button" class="cc__btn cc__btn--solid" data-cc-act="accept">Godkänn alla</button>
			<button type="button" class="cc__btn cc__btn--line" data-cc-act="settings">Anpassa</button>
		</div>
	</div>
	<div class="cc__view" data-cc-view="settings" hidden>
		<h2 class="cc__title">Dina cookieval</h2>
		<ul class="cc__list">
			<li>
				<span><b>Nödvändiga</b><small>Får sidan att fungera och kommer ihåg ditt val här. Kan inte stängas av.</small></span>
				<span class="cc__sw is-locked" aria-hidden="true"></span>
			</li>
			<li>
				<label for="cc-stat"><b>Statistik</b><small><?php echo class_exists( 'WpMatomo' ) ? 'Matomo på vår egen server räknar besök så att vi ser vad som används. Ingen data delas med tredje part.' : 'Visar oss vad som används så att vi kan förbättra sidan. Används inte just nu.'; ?></small></label>
				<input type="checkbox" id="cc-stat" class="cc__sw" data-cc-cat="statistik" role="switch">
			</li>
			<li>
				<label for="cc-mark"><b>Marknadsföring</b><small>Används för annonser och målgruppsinriktning. Används inte just nu.</small></label>
				<input type="checkbox" id="cc-mark" class="cc__sw" data-cc-cat="marketing" role="switch">
			</li>
		</ul>
		<p class="cc__note">När du klickar på "Till butiken" sätter Partner-ads och butiken sina egna cookies. Det styr du via deras policyer.</p>
		<div class="cc__btns">
			<button type="button" class="cc__btn cc__btn--solid" data-cc-act="reject">Avvisa alla</button>
			<button type="button" class="cc__btn cc__btn--solid" data-cc-act="accept">Godkänn alla</button>
			<button type="button" class="cc__btn cc__btn--line" data-cc-act="save">Spara mina val</button>
		</div>
	</div>
</div>
