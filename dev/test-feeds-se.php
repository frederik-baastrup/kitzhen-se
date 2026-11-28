<?php
// php -d memory_limit=3G dev/test-feeds-se.php <feeddir> [--list=<kategori|exclude|subcat>] [--n=40]
// Tæller, hvad importen ville oprette fra de svenske feeds: på lager, med billede, i en kategori, over min_price (eller tilbud).
require __DIR__ . '/guide-check/stubs.php';
playform_load_plugin( dirname( __DIR__ ) );
require_once dirname( __DIR__ ) . '/wp-content/plugins/playform-feeds/src/Subcategories.php';
use Playform\Feeds\{Config, Classifier, FeedReader, Normalizer, Subcategories};
$dir  = $argv[1];
$opts = getopt( '', [ 'list:', 'n:' ] );
$list = $opts['list'] ?? null; $max = (int) ( $opts['n'] ?? 40 );
$cats = []; $subs = []; $shops = []; $shown = 0; $seen = [];
foreach ( Config::shops() as $key => $shop ) {
	$f = "$dir/$key.xml";
	if ( ! is_file( $f ) ) { fwrite( STDERR, "mangler $key\n" ); continue; }
	foreach ( FeedReader::read( $f ) as $row ) {
		$o = Normalizer::offer( $row, $key, $shop['name'] );
		if ( ! $o['in_stock'] || $o['image'] === '' ) { continue; }
		$sale = $o['list_price'] > $o['price'];
		$cat  = ( $o['price'] < Config::min_price() && ! $sale ) ? 'exclude' : Classifier::classify( $o );
		$k = $o['ean'] !== '' ? $o['ean'] : $key . $o['shop_product_id'];
		if ( $cat !== 'exclude' ) {
			if ( isset( $seen[ $k ] ) ) { continue; }
			$seen[ $k ] = 1;
			$cats[ $cat ] = ( $cats[ $cat ] ?? 0 ) + 1;
			$shops[ $key ] = ( $shops[ $key ] ?? 0 ) + 1;
			foreach ( Subcategories::match( $cat, $o['name'], [], $o['description'] ) as $s ) { $subs[ "$cat/$s" ] = ( $subs[ "$cat/$s" ] ?? 0 ) + 1;
				if ( $list === $s && $shown++ < $max ) { echo "  [$s] {$o['name']} | {$o['price']}\n"; } }
		}
		if ( $list !== null && $list === $cat && $shown++ < $max ) { echo "  [$cat] {$o['name']} | {$o['shop_category']} | {$o['price']}\n"; }
	}
}
arsort( $cats ); print_r( $cats ); echo 'I alt: ' . array_sum( $cats ) . "\n"; print_r( $shops );
if ( ! $list ) { ksort( $subs ); foreach ( $subs as $s => $n ) { echo str_pad( $s, 50 ) . $n . "\n"; } }
