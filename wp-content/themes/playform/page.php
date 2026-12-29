<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article class="wrap page-wrap prose">
		<?php playform_breadcrumbs( [ [ 'Startsida', home_url( '/' ) ], [ get_the_title(), '' ] ] ); ?>
		<h1 style="margin-top:16px"><?php the_title(); ?></h1>
		<?php echo preg_replace( '#<p>\s*\[Listan över butiker[^<]*</p>#u', '', apply_filters( 'the_content', get_the_content() ) ); // phpcs:ignore ?>
		<?php if ( get_post_field( 'post_name' ) === 'vara-butiker' ) : ?>
			<ul>
				<?php foreach ( playform_shop_names() as $name ) : ?>
					<li><?php echo esc_html( $name ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p>Läs också <a href="<?php echo esc_url( playform_how_url() ); ?>"><?php echo esc_html( playform_how_title() ); ?></a>: var produkterna kommer ifrån och varför vi får visa dem.</p>
		<?php endif; ?>
		<?php if ( get_post_field( 'post_name' ) === playform_about_slug() ) : ?>
			<div class="how about"><?php echo playform_about_html(); // phpcs:ignore ?></div>
		<?php endif; ?>
		<?php if ( get_post_field( 'post_name' ) === PLAYFORM_METHOD_SLUG ) : ?>
			<div class="how"><?php echo playform_method_html(); // phpcs:ignore ?></div>
		<?php endif; ?>
		<?php if ( get_post_field( 'post_name' ) === PLAYFORM_HOW_SLUG ) : ?>
			<div class="how"><?php echo playform_how_html(); // phpcs:ignore ?></div>
			<p class="how__more">Hur vi väljer produkter till köpguiderna kan du läsa under <a href="<?php echo esc_url( playform_method_url() ); ?>">Så väljer vi produkter</a>.</p>
		<?php endif; ?>
	</article>
	<?php
endwhile;
get_footer();
