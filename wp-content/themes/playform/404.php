<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="wrap page-wrap">
	<h1>Sidan finns inte</h1>
	<p class="muted">Produkten eller sidan kan ha tagits bort. Prova att söka eller gå till någon av kategorierna.</p>
	<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Till startsidan</a></p>
</section>
<?php
get_footer();
