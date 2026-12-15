<?php
namespace Playform\Feeds;

/**
 * Læser et Partner-ads-feed som en strøm, så store filer ikke fylder hukommelsen.
 * XMLReader respekterer filens encoding-erklæring (iso-8859-1), så æøå kommer korrekt ud som UTF-8.
 */
final class FeedReader {

	/** Henter feedet til en lokal fil og returnerer stien. */
	public static function download( string $url, string $shop_key ): string {
		$dir = self::cache_dir();
		$tmp = download_url( $url, 300 );
		if ( is_wp_error( $tmp ) ) {
			throw new \RuntimeException( "Kunne ikke hente feed for $shop_key: " . $tmp->get_error_message() );
		}
		$dest = "$dir/$shop_key.xml";
		if ( ! @rename( $tmp, $dest ) ) {
			copy( $tmp, $dest );
			@unlink( $tmp );
		}
		return $dest;
	}

	public static function cache_dir(): string {
		$uploads = wp_upload_dir();
		$dir     = trailingslashit( $uploads['basedir'] ) . 'playform-feeds';
		wp_mkdir_p( $dir );
		return $dir;
	}

	/**
	 * Partner-ads' feeds bruger landets sprog i tag-navnene. Alt oversættes til de danske navne, som resten af
	 * koden bruger (Normalizer, Importer). Danske feeds er uændrede, så rettelsen kan flyttes til søstersitesne.
	 * Svensk (partner-ads.com/se, nov. 2026): distributor, kategorinamn, produktnamn, beskrivning, nyttpris,
	 * ordinariepris, fraktomkostnader, leveranstid, produkturl, bildurl.
	 */
	public const TAG_ALIASES = [
		'distributor'       => 'forhandler',
		'kategorinamn'      => 'kategorinavn',
		'produktnamn'       => 'produktnavn',
		'beskrivning'       => 'beskrivelse',
		'nyttpris'          => 'nypris',
		'ordinariepris'     => 'glpris',
		'fraktomkostnader'  => 'fragtomk',
		'leveranstid'       => 'leveringstid',
		'produkturl'        => 'vareurl',
		'bildurl'           => 'billedurl',
		// Adtraction (KitchenTime SE, 7. dec. 2026)
		'sku' => 'produktid', 'name' => 'produktnavn', 'description' => 'beskrivelse', 'category' => 'kategorinavn',
		'price' => 'nypris', 'originalprice' => 'glpris', 'shipping' => 'fragtomk', 'instock' => 'lagerantal',
		'trackingurl' => 'vareurl', 'imageurl' => 'billedurl', 'deliverytime' => 'leveringstid',
	];

	/** Oversætter ét tag-navn til det kanoniske (danske) navn. */
	public static function canonical_tag( string $tag ): string {
		return self::TAG_ALIASES[ strtolower( $tag ) ] ?? $tag;
	}

	/**
	 * @return \Generator<array<string,string>> ét array pr. <produkt>
	 */
	public static function read( string $file ): \Generator {
		$reader = new \XMLReader();
		if ( ! $reader->open( $file, null, LIBXML_NONET | LIBXML_COMPACT ) ) {
			throw new \RuntimeException( "Kan ikke åbne $file" );
		}
		while ( $reader->read() ) {
			if ( $reader->nodeType !== \XMLReader::ELEMENT || ! in_array( $reader->name, [ 'produkt', 'product', 'item' ], true ) ) {
				continue;
			}
			$google = $reader->name === 'item';
			$node   = simplexml_load_string( $reader->readOuterXml(), 'SimpleXMLElement', LIBXML_NOCDATA );
			if ( ! $node ) {
				continue;
			}
			if ( $google ) {
				yield self::google_row( $node );
				continue;
			}
			$row = [];
			foreach ( $node->children() as $child ) {
				$key = self::canonical_tag( $child->getName() );
				// Et dansk tag vinder over et oversat, hvis begge findes i samme række.
				if ( isset( $row[ $key ] ) && $key !== $child->getName() ) {
					continue;
				}
				$row[ $key ] = trim( html_entity_decode( (string) $child, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
			}
			yield $row;
		}
		$reader->close();
	}

	/**
	 * Google Shopping-format (<item> med g:-felter), som KitchenTimes Adtraction-feed bruger (15. dec. 2026).
	 * Priser står som "186 DKK"; ved g:sale_price er g:price førprisen.
	 */
	private static function google_row( \SimpleXMLElement $node ): array {
		$f = [];
		foreach ( [ $node->children(), $node->children( 'http://base.google.com/ns/1.0' ) ] as $set ) {
			foreach ( $set as $child ) {
				$f[ strtolower( $child->getName() ) ] = trim( html_entity_decode( (string) $child, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
			}
		}
		$num  = static fn( string $v ): string => preg_replace( '/[^\d.,]/', '', $v );
		$sale = $num( $f['sale_price'] ?? '' );
		$reg  = $num( $f['price'] ?? '' );
		return [
			'produktid'    => $f['id'] ?? '',
			'produktnavn'  => $f['title'] ?? '',
			'beskrivelse'  => $f['description'] ?? '',
			'kategorinavn' => preg_replace( '/\s*>\s*/', ' > ', $f['product_type'] ?? '' ),
			'vareurl'      => $f['link'] ?? '',
			'billedurl'    => $f['image_link'] ?? '',
			'lagerantal'   => $f['availability'] ?? '',
			'nypris'       => $sale !== '' ? $sale : $reg,
			'glpris'       => $sale !== '' ? $reg : '',
			'ean'          => $f['gtin'] ?? '',
			'brand'        => $f['brand'] ?? '',
			'color'        => $f['color'] ?? '',
		];
	}
}
