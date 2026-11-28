<?php
/**
 * Forfatterside: hvem skriver guiderne, hvordan vi arbejder, og alle forfatterens artikler.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$a     = playform_author( (int) get_queried_object_id() );
$blog  = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/guider/' );
$posts = get_posts( [ 'post_type' => 'post', 'author' => $a['id'], 'posts_per_page' => 50 ] );
?>
<section class="wrap cat-top author-top">
	<?php playform_breadcrumbs( [ [ 'Startsida', home_url( '/' ) ], [ 'Tips & guider', $blog ], [ $a['name'], '' ] ] ); ?>
	<div class="author-hero">
		<?php echo playform_author_avatar( $a, 120 ); // phpcs:ignore ?>
		<div class="author-hero__body">
			<span class="author-box__label"><?php echo esc_html( $a['role'] ); ?></span>
			<h1><?php echo esc_html( $a['name'] ); ?></h1>
			<?php foreach ( preg_split( '/\n\s*\n/', $a['bio'] ) as $para ) : ?>
				<p><?php echo esc_html( trim( $para ) ); ?></p>
			<?php endforeach; ?>
			<?php if ( $a['links'] ) : ?>
				<div class="author-hero__links">
					<?php foreach ( $a['links'] as [ $label, $url ] ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" rel="me noopener" target="_blank"><?php echo esc_html( $label ); ?> <?php echo playform_icon( 'external', 14 ); // phpcs:ignore ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="wrap section author-method">
	<div class="section__head"><h2>Så arbetar vi</h2><span class="section__line"></span></div>
	<div class="author-method__grid">
		<div><b>Data direkt från butikerna</b><p>Priser, lagerstatus och specifikationer hämtas varje dag från produktdata hos butikerna vi samarbetar med.</p></div>
		<div><b>Inga påhittade fakta</b><p>Guiderna bygger på tillverkarnas uppgifter och allmänna köpråd. Finns en uppgift inte i datan skriver vi den inte. <a href="<?php echo esc_url( playform_method_url() ); ?>">Så väljer vi produkter</a>.</p></div>
		<div><b>Ärliga erbjudanden</b><p>Vi visar bara butikernas egna erbjudanden, i högst 14 dagar, och det framgår alltid var ett tidigare pris kommer ifrån.</p></div>
		<div><b>Annonser</b><p>Sidan innehåller affiliatelänkar och vi får provision vid köp. <a href="<?php echo esc_url( home_url( '/sa-tjanar-vi-pengar/' ) ); ?>">Så tjänar vi pengar</a>.</p></div>
	</div>
</section>

<?php if ( $posts ) : ?>
	<section class="wrap section section--end">
		<div class="section__head"><h2>Guider av <?php echo esc_html( strtok( $a['name'], ' ' ) ); ?></h2><span class="section__line"></span></div>
		<div class="guides-list">
			<?php foreach ( $posts as $m ) : ?>
				<a href="<?php echo esc_url( get_permalink( $m ) ); ?>" class="guide-row">
					<img src="<?php echo esc_url( get_the_post_thumbnail_url( $m, 'thumbnail' ) ?: playform_asset( 'cat-placeholder.svg' ) ); ?>" alt="" loading="lazy">
					<span><b><?php echo esc_html( get_the_title( $m ) ); ?></b><span><?php echo esc_html( get_the_modified_date( 'j M Y', $m ) . ( playform_post_ad_label( $m ) ? ' · ' . playform_post_ad_label( $m ) : '' ) ); ?></span></span>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
<?php
get_footer();
