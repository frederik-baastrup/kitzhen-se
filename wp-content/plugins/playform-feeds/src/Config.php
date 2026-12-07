<?php
namespace Playform\Feeds;

/**
 * Al opsætning for nichen ét sted: sitets navn, shops, kategoritræ, sorteringsregler og filtre.
 * Kitzhen.se (køkkenudstyr, Sverige). En ny niche er en ny udgave af denne fil; resten af koden er den samme som Kitzhen.dk.
 */
final class Config {

	/** Sitets navn og kontaktoplysninger. Bruges af temaet (playform_site()) og importens tekster. */
	public static function site(): array {
		return [
			'name'     => 'Kitzhen',
			'domain'   => 'kitzhen.se',
			'email'    => 'kontakt@kitzhen.se',
			'niche'    => 'köksutrustning', // "Hitta köksutrustning från …"
			'tagline'  => 'Köksutrustning från butikerna vi samarbetar med, samlat på ett ställe',
			'company'  => 'Mondae',
			'cvr'      => '37208329',
			'address'  => 'Rønnevej 19 B, kl., 5270 Odense N, Danmark',
			'owner'    => 'Frederik Baastrup',
			'accent'   => '#24FF00', // fra logoet (samme brand som kitzhen.dk)
			'locale'   => 'sv_SE',
			'lang'     => 'sv-SE',
			'currency' => 'SEK',
			'country'  => 'se', // Partner-ads-land: feeds og klik-links under partner-ads.com/se/
			'uid_prefix' => 'kitzhen-se', // uid2 i Partner-ads: skelner salg fra kitzhen.dk (samme navn, samme partner-id)
		];
	}

	/**
	 * Partner-ads Sverige (partner-ads.com/se/). Kan overstyres med option 'playform_shops'.
	 * Alle programmer er godkendt (28. nov. 2026). De svenske feeds har svenske tag-navne – FeedReader oversætter dem.
	 */
	public static function shops(): array {
		$base     = 'https://www.partner-ads.com/se/feed_udlaes.php?partnerid=14854';
		$defaults = [
			// Den svenske KitchenOne (ca. 28.500 varer: køkken, borddækning, grill, men også interiør, hvidevarer og friluftsliv).
			'bagarenochkocken' => [ 'name' => 'Bagarenochkocken.se', 'url' => "$base&bannerid=85782&feedid=156" ],
			// Barlife Sverige (ca. 8.700): barudstyr, glas og køkken, men også delikatesser, sirup, fest og spiritus.
			'barlife'          => [ 'name' => 'Bar-life.se', 'url' => "$base&bannerid=58794&feedid=33" ],
			'kitchentech'      => [ 'name' => 'Kitchentech.se', 'url' => "$base&bannerid=93092&feedid=211" ],
			'cibumic'          => [ 'name' => 'Cibumic.se', 'url' => "$base&bannerid=82237&feedid=120" ],
			// Fornello: kun bagemaskinerne (Fornello Supremo) – mel, surdej, reservedele og opskriftsbøger kommer ikke med.
			'fornello'         => [
				'name'         => 'Fornello SE',
				'url'          => "$base&bannerid=118747&feedid=437",
				'category_map' => [ 'bakmaskiner och tillbehör' => '?:bakmaskin|skärmaskin' ],
			],
			// Sabeln: champagnesabler (borddækning) + tilbehør, som vores regler kan placere (glas, vinkøler).
			'sabeln'           => [
				'name'         => 'Sabeln.se',
				'url'          => "$base&bannerid=118590&feedid=430",
				'category_map' => [ 'champagnesablar' => 'dukning-servering', 'tillbehör' => '?' ],
			],
		];
		// KitchenTime SE via Adtraction (7. dec. 2026): kun ekstra pris på varer, vi allerede har (EAN). Feed-adressen
		// indeholder en nøgle og står derfor ikke i koden, men under Værktøjer → Playform-feeds (option).
		$kt = (string) get_option( 'playform_feed_kitchentime', '' );
		if ( '' !== $kt ) {
			$defaults['kitchentime'] = [ 'name' => 'KitchenTime', 'url' => $kt, 'only_existing' => true ];
		}
		$custom = get_option( 'playform_shops' );
		return is_array( $custom ) && $custom ? $custom : $defaults;
	}

	/** Kun varer, der passer i en kategori, kommer med (som Outdoorland). */
	public static function skip_uncategorized(): bool {
		return true;
	}

	/** Nye, udsolgte varer oprettes ikke. Kendte varer bliver liggende som "ikke på lager" (op til 30 dage). */
	public static function create_out_of_stock(): bool {
		return false;
	}

	/**
	 * Kitzhen.se's kategorier. 'match' testes først mod produktnavnet, derefter mod butikkens kategori
	 * (Bagarenochkocken: "Matlagning > Kokkärl & Stekpannor > Stekpannor"). Første match vinder.
	 * 'not' gælder også navnet, når butikkens kategori gav match.
	 * Slugs må aldrig starte med "basta-" – det er forbeholdt guides på roden (se permalinks.php).
	 */
	public static function categories(): array {
		return [
			'pizza-bakning'         => [ 'name' => 'Pizza & bakning', 'match' => 'pizza(?!tallrik)|bakstål|baksten|brödmaskin|bakmaskin|pastamaskin|pasta ?maker|bakform|springform|kakform|tårtform|pajform|brödform|sockerkaksform|muffinsform|muffinsplåt|bakplåt|degskrapa|kavel|kavlar|utstickare|spritspåse|spritsar|jäskorg|jäsbunke|bakbunke|bakskål|sikt\b|mjölsikt|bakning', 'not' => 'pizzatallrik|tårtfat|tårtspade' ],
			// Espressokoppar och cocktailglas är servering; en "cocktail blender" är en blender.
			'kaffe-dryck'           => [ 'name' => 'Kaffe & dryck', 'match' => 'espresso(?!kopp|glas)|kaffemaskin|kaffebryggare|kaffekvarn|kapselmaskin|mokabryggare|mokakanna|\bmoka\b|presskanna|presso ?bryggare|french ?press|pour ?over|kaffefilterhållare|dripper|mjölkskummare|mjölkkanna|vattenkokare|tekanna|tebryggare|kolsyremaskin|sodastream|kolsyrebar|isbitsmaskin|ice ?maker|vinkyl|vinkylskåp|dryckeskyl|barkyl|ölkyl|cocktail(?!glas| ?blender)|shaker|barverktyg|jigger|barsil|baristautrustning|baristaredskap|tamper|kaffe(?!kopp|mugg|burk|bönor)' ],
			'ugnar-apparater'       => [ 'name' => 'Ugnar & apparater', 'match' => 'mikrovågsugn|mikrovågs|\bmikro\b|miniugn|bänkugn|airfryer|air ?fryer|fritös|frityr|brödrost|toaster|smörgåsgrill|paninigrill|panini|kontaktgrill|våffeljärn|riskokare|rice ?cooker|slow ?cooker|långkok|multicooker|multikokare|tryckkokare|pressure ?cooker|sous ?vide|torkugn|dehydrator|vakuumförpackare|vakuummaskin|glassmaskin|ice ?cream maker|gasspis|elspis|\bspis\b|induktionshäll|induktionsplatta|induktionsspis|kokplatta|gashäll|inbyggnadsugn|\bugn\b|värmeplatta|popcornmaskin|äggkokare' ],
			'koksmaskiner'          => [ 'name' => 'Köksmaskiner', 'match' => 'stavmixer|mixer|blender|smoothie|köksassistent|hushållsassistent|köksmaskin|matberedare|food ?processor|minihackare|hackare|chopper|köttkvarn|slow ?juicer|juicer|juicepress|råsaftcentrifug|citruspress|spiralizer|spiralskärare|påläggsmaskin|skärmaskin|elvisp|handmixer|stand ?mixer' ],
			'grytor-stekpannor'     => [ 'name' => 'Grytor & stekpannor', 'match' => 'gryta|grytor|grytset|kastrull|sauteuse|sauté|stekpanna|stekpannor|traktörpanna|(?<![a-zåäö-])panna\b|pannor\b|\bwok|grillpanna|blinipanna|plättlagg|plättpanna|crêpepanna|crepepanna|pannkakspanna|munkpanna|ebelskiver|gjutjärn|dutch ?oven|långpanna|ugnsform|ugnsfast form|lasagneform|gratängform|lock till kokkärl|kokkärl', 'not' => 'grytlapp|grytvante|grytunderlägg|grytskrapa|panna cotta|pannlampa|kaffepanna' ],
			'grill'                 => [ 'name' => 'Grill & utekök', 'match' => 'gasolgrill|gasgrill|kolgrill|klotgrill|kamado|big green egg|grill(?!panna|tång|borste|kol|kniv|ade)|rökugn|smoker|röklåda|bordsgrill|raclette|paella|plancha|stekhäll|utekök|konro|yakitori|hibachi|asado|eldfat|eldkorg', 'not' => 'smörgåsgrill|paninigrill|kontaktgrill|grillpanna' ],
			'knivar-redskap'        => [ 'name' => 'Knivar & köksredskap', 'match' => 'kniv|knivar|santoku|gyuto|nakiri|petty|bunka|deba|usuba|yanagiba|funayuki|knivslip|slipsten|brynsten|skärpstål|bryne|knivblock|knivmagnet|skärbräd|rivjärn|parmesan|microplane|grönsakshackare|mandolin|skalare|potatisskalare|vitlökspress|kökssax|fågelsax|örtsax|\bsax\b|ballongvisp|\bvisp\b|slev\b|slevar|stekspade|\btång\b|grilltång|durkslag|\bsil\b|silar|köksvåg|hushållsvåg|stektermometer|kötttermometer|termometer|äggklocka|måttsats|mått\b|mätkanna|köksredskap|pepparkvarn|saltkvarn|kryddkvarn|mortel|pastaslev|potatispress|citronpress|skumslev|hålslev|degskrapa|pensel|slickepott' ],
			'dukning-servering'     => [ 'name' => 'Dukning & servering', 'match' => 'champagnesabel|sabrage|brödlåda|brödkorg|brödburk|vinglas|rödvinsglas|vitvinsglas|champagneglas|champagneskål|ölglas|dricksglas|vattenglas|tumbler|glas\b|glasen|cocktailglas|martiniglas|drinkglas|whiskyglas|espressokopp|karaff|dekanter|decanter|tallrik|assiett|\bskål\b|skålar|\bkopp\b|koppar|\bmugg|muggar|bestick|servis|serveringsfat|serveringsskål|serveringsbricka|serveringsbräda|\bfat\b|tårtfat|\bkanna\b|termoskanna|termos ?kanna|ostkniv|ostbricka|ostbräda|ostset|vinkylare|champagnehink|ishink|korkskruv|vinöppnare|dryckesdispenser|äggkopp' ],
		];
	}

	/**
	 * Underkategorier = egne landingssider, fx /grill/gasolgrill/. Navnene følger de svenske søgeord
	 * (/basta-stekpanna/ linker til /grytor-stekpannor/stekpanna/). 'match' testes mod produktnavnet, 'not' udelukker
	 * ud fra navnet. Et produkt kan ligge i flere. Slugs skal være unikke i hele træet og må ikke starte med "basta-".
	 * Hver side skal matche søgeintentionen for sit navn: 'not' holder andre typer, tilbehør, reservedele og sæt ude.
	 */
	public static function subcategories(): array {
		$pan_not   = 'grill|blini|plätt|ebelskiver|munk|\bwok|paella|långpanna|traktör|saut[eé]|pannkak|cr[eê]pe|serverings|mini|spatel|skydd|hållare|\bset\b|panneset|stekpanneset|\d-pack|\d+ ?delar|gryta|kastrull|lock till|glaslock|' . self::acc( 'panna|stekpanna' );
		$pot_not   = 'grytset|kastrullset|\bset\b|\d+ ?delar|stekpanna|lock till|grytlock|grytunderlägg|grytlapp|grytvante|fondue|' . self::acc( 'gryta|kastrull|dutch' );
		$knife_not = 'knivblock|knivmagnet|knivväska|knivfodral|knivskydd|bladskydd|saya|slipsten|knivslip|skärpstål|reservblad|blad till|knivset|\bset\b|\d+ ?delar|\+';
		$af_acc    = 'tillbehör|silikon|form till|insats|matta|korg till|\bgaller\b|ställ|bakplåtspapper|\block\b|spett';
		$grill_acc = 'rengöring|termometer|underrede|värmehylla|grillgaller|stekplatta|droppskål|rökspån|träspån|rökbox|adapter|rotisserie|överdrag|skydd|borste|lampa|väska|hållare|\bset\b';
		$glass_not = 'hållare|markör|borste|rengöring|ställ|karaff|' . self::acc( 'glas' );

		return [
			'pizza-bakning' => [
				'pizzaugn'     => [ 'name' => 'Pizzaugn', 'match' => 'pizzaugn|pizza ?ugn|pizza oven', 'not' => 'termometer|borste|spade|skydd|överdrag|\bsten\b till|' . self::acc( 'pizza ?ugn' ) ],
				'pizzasten'    => [ 'name' => 'Pizzasten och bakstål', 'match' => 'pizzasten|pizza ?sten|baksten|bakstål|pizzastål', 'not' => 'grill(?!.*till)|' . self::acc( 'pizzasten|baksten' ) ],
				'pizzaspade'   => [ 'name' => 'Pizzaspade', 'match' => 'pizzaspade|pizza ?spade|pizzaskyffel|pizza ?peel', 'not' => 'pizzasten|' . self::acc( 'pizzaspade' ) ],
				'brodmaskin'   => [ 'name' => 'Bakmaskin', 'match' => 'brödmaskin|bakmaskin', 'not' => 'måttbägare|måttskopa|receptbok|' . self::acc( 'bakmaskin|brödmaskin' ) ],
				'pastamaskin'  => [ 'name' => 'Pastamaskin', 'match' => 'pastamaskin|pasta ?maker', 'not' => 'tillbehör till|' . self::acc( 'pastamaskin' ) ],
				'bakformar'    => [ 'name' => 'Bakformar', 'match' => 'bakform|springform|kakform|tårtform|pajform|brödform|sockerkaksform|muffinsform|muffinsplåt|kugelhopf', 'not' => 'papper|silikonform|utstickare' ],
				'springform'   => [ 'name' => 'Springform', 'match' => 'springform', 'not' => self::acc( 'springform' ) ],
				'kavel'        => [ 'name' => 'Kavel', 'match' => 'kavel|brödkavel', 'not' => self::acc( 'kavel' ) ],
				'jaskorg'      => [ 'name' => 'Jäskorg', 'match' => 'jäskorg|banneton', 'not' => self::acc( 'jäskorg' ) ],
				'bakplat'      => [ 'name' => 'Bakplåt', 'match' => 'bakplåt', 'not' => 'papper|\btill\b|muffins' ],
			],
			'kaffe-dryck' => [
				'espressomaskin'  => [ 'name' => 'Espressomaskin', 'match' => 'espressomaskin|espresso ?maskin|espresso machine|helautomat', 'not' => 'tamper|\bkanna\b|\bkopp|rengöring|avkalk|filterkorg|portafilter|' . self::acc( 'espresso|kaffemaskin' ) ],
				'kaffebryggare'   => [ 'name' => 'Kaffebryggare', 'match' => 'kaffebryggare|filterkaffebryggare|moccamaster', 'not' => 'glaskanna|termoskanna till|filter till|' . self::acc( 'kaffebryggare|moccamaster' ) ],
				'kapselmaskin'    => [ 'name' => 'Kapselmaskin', 'match' => 'kapselmaskin|nespresso|dolce gusto', 'not' => 'kapslar|' . self::acc( 'kapselmaskin' ) ],
				'kaffekvarn'      => [ 'name' => 'Kaffekvarn', 'match' => 'kaffekvarn|kaffe ?kvarn|grinder', 'not' => 'espressomaskin|kaffemaskin|rengöring|' . self::acc( 'kaffekvarn|grinder' ) ],
				'mokabryggare'    => [ 'name' => 'Mokabryggare', 'match' => 'mokabryggare|mokakanna|moka ?express|\bmoka\b|espressobryggare|espressokanna', 'not' => 'packning|' . self::acc( 'moka|espressokanna' ) ],
				'presskanna'      => [ 'name' => 'Presskanna', 'match' => 'presskanna|press ?kanna|french ?press|pressobryggare', 'not' => 'reservglas|' . self::acc( 'presskanna|french ?press' ) ],
				'mjolkskummare'   => [ 'name' => 'Mjölkskummare', 'match' => 'mjölkskummare|mjölkskum', 'not' => self::acc( 'mjölkskummare' ) ],
				'vattenkokare'    => [ 'name' => 'Vattenkokare', 'match' => 'vattenkokare|vatten ?kokare|elkanna', 'not' => 'brödrost|\+|kalkfilter|' . self::acc( 'vattenkokare' ) ],
				'kolsyremaskin'   => [ 'name' => 'Kolsyremaskin', 'match' => 'kolsyremaskin|sodastream|kolsyrebar|soda ?maker|kolsyrare', 'not' => 'flaska|flaskor|cylinder|patron|' . self::acc( 'kolsyremaskin' ) ],
				'vinkyl'          => [ 'name' => 'Vinkyl', 'match' => 'vinkyl(?!are)|vinkylskåp|vinskåp|dryckeskyl|barkylskåp|minikyl', 'not' => 'vinkylare|\bhink\b' ],
				'cocktailshaker'  => [ 'name' => 'Cocktailshaker', 'match' => 'shaker', 'not' => 'salt|peppar|\bset\b|' . self::acc( 'shaker' ) ],
			],
			'ugnar-apparater' => [
				'airfryer'           => [ 'name' => 'Airfryer', 'match' => 'airfryer|air ?fryer|varmluftsfritös', 'not' => $af_acc . '|' . self::acc( 'air ?fryer' ) ],
				'airfryer-tillbehor' => [ 'name' => 'Tillbehör till airfryer', 'match' => '(?=.*air ?fryer)(?:' . $af_acc . '|' . self::acc( 'air ?fryer' ) . ')', 'not' => 'mikrovåg|köksmaskin' ],
				'mikrovagsugn'       => [ 'name' => 'Mikrovågsugn', 'match' => 'mikrovågsugn|mikrovågs ?ugn|\bmikro\b', 'not' => 'mikrovågssäker|rengöring|lock till|' . self::acc( 'mikro' ) ],
				'brodrost'           => [ 'name' => 'Brödrost', 'match' => 'brödrost|toaster', 'not' => 'smörgås|vattenkokare|\+|' . self::acc( 'brödrost|toaster' ) ],
				'smorgasgrill'       => [ 'name' => 'Smörgåsgrill', 'match' => 'smörgåsgrill|paninigrill|panini|kontaktgrill|toastjärn', 'not' => 'plattor|' . self::acc( 'panini|smörgåsgrill' ) ],
				'vaffeljarn'         => [ 'name' => 'Våffeljärn', 'match' => 'våffeljärn|våffel ?maker', 'not' => 'plattor|' . self::acc( 'våffeljärn' ) ],
				'riskokare'          => [ 'name' => 'Riskokare', 'match' => 'riskokare|rice ?cooker', 'not' => 'insats|' . self::acc( 'riskokare' ) ],
				'slow-cooker'        => [ 'name' => 'Slow cooker', 'match' => 'slow ?cooker|långkok' ],
				'multicooker'        => [ 'name' => 'Multicooker', 'match' => 'multicooker|multi ?cooker|multikokare', 'not' => 'gryta|' . self::acc( 'multicooker' ) ],
				'tryckkokare'        => [ 'name' => 'Tryckkokare', 'match' => 'tryckkokare|pressure ?cooker', 'not' => 'packning|ventil|' . self::acc( 'tryckkokare' ) ],
				'sous-vide'          => [ 'name' => 'Sous vide', 'match' => 'sous ?vide', 'not' => 'påsar|kar\b|isoler|termometer|behållare|vattenbad|tillbehör' ],
				'vakuumforpackare'   => [ 'name' => 'Vakuumförpackare', 'match' => 'vakuumförpackare|vakuummaskin|kammarvakuum', 'not' => 'påsar|rullar|' . self::acc( 'vakuumförpackare' ) ],
				'torkugn'            => [ 'name' => 'Torkugn', 'match' => 'torkugn|dehydrator|fruktork', 'not' => 'hyllor|extra|' . self::acc( 'torkugn|dehydrator' ) ],
				'glassmaskin'        => [ 'name' => 'Glassmaskin', 'match' => 'glassmaskin|ice ?cream maker|softglass', 'not' => 'köksmaskin|köksassistent|tillbehör|skål till|' . self::acc( 'glassmaskin' ) ],
				'induktionshall'     => [ 'name' => 'Induktionshäll', 'match' => 'induktionshäll|induktionsplatta|induktions ?kokplatta|induktion kokplatta', 'not' => 'spis\b|ugn|adapter|' . self::acc( 'häll|induktion' ) ],
				'spis'               => [ 'name' => 'Spis', 'match' => 'gasspis|elspis|induktionsspis|\bspis\b|vedspis', 'not' => self::acc( 'spis' ) ],
				'inbyggnadsugn'      => [ 'name' => 'Inbyggnadsugn', 'match' => 'inbyggnadsugn|\bugn\b(?!.*(mikro|pizza))', 'not' => 'spis|mikro|pizza|' . self::acc( 'ugn' ) ],
				'aggkokare'          => [ 'name' => 'Äggkokare', 'match' => 'äggkokare|egg ?cooker', 'not' => self::acc( 'äggkokare' ) ],
			],
			'koksmaskiner' => [
				'koksassistent'     => [ 'name' => 'Köksassistent', 'match' => 'köksassistent|hushållsassistent|köksmaskin|stand ?mixer|kitchenaid (artisan|ksm|5ksm)|kenwood (chef|titanium)|ankarsrum', 'not' => 'degkrok|tillbehör|skål till|visp till|' . self::acc( 'köksassistent|köksmaskin|ksm' ) ],
				'tillbehor-koksassistent' => [ 'name' => 'Tillbehör till köksassistent', 'match' => 'degkrok|tillbehörspaket|' . self::acc( 'köksassistent|köksmaskin|stand ?mixer|ksm|kitchenaid|assistent|ankarsrum' ), 'not' => 'handmixer|elvisp' ],
				'stavmixer'         => [ 'name' => 'Stavmixer', 'match' => 'stavmixer|hand ?blender|bamix', 'not' => 'köksmaskin|tillbehör till|mixerbägare|' . self::acc( 'stavmixer' ) ],
				'blender'           => [ 'name' => 'Blender', 'match' => 'blender|mixer(?!bägare)|smoothie', 'not' => 'stav|hand ?blender|handmixer|bamix|kanna till|behållare|minihackare|assistent|' . self::acc( 'blender|mixer' ) ],
				'matberedare'       => [ 'name' => 'Matberedare', 'match' => 'matberedare|food ?processor', 'not' => 'tillbehör|' . self::acc( 'matberedare' ) ],
				'minihackare'       => [ 'name' => 'Minihackare', 'match' => 'minihackare|mini ?chopper|chopper|lökhackare', 'not' => 'stavmixer|' . self::acc( 'blender|minihackare' ) ],
				'slow-juicer'       => [ 'name' => 'Slow juicer', 'match' => 'slow ?juicer|slowjuicer|kallpress', 'not' => self::acc( 'juicer' ) ],
				'juicepress'        => [ 'name' => 'Juicepress', 'match' => 'juicer|juicepress|råsaftcentrifug|citruspress', 'not' => 'slow|kallpress|' . self::acc( 'juicer' ) ],
				'handmixer'         => [ 'name' => 'Elvisp', 'match' => 'elvisp|handmixer|hand ?mixer', 'not' => self::acc( 'elvisp|handmixer' ) ],
				'kottkvarn'         => [ 'name' => 'Köttkvarn', 'match' => 'köttkvarn', 'not' => self::acc( 'köttkvarn' ) ],
				'palaggsmaskin'     => [ 'name' => 'Påläggsmaskin', 'match' => 'påläggsmaskin|skärmaskin', 'not' => 'blad|' . self::acc( 'skärmaskin|påläggsmaskin' ) ],
			],
			'grytor-stekpannor' => [
				'stekpanna'          => [ 'name' => 'Stekpanna', 'match' => 'stekpanna|stek ?panna|frying ?pan|skillet|(?<![a-zåäö-])panna\b|gjutjärnspanna|kolstålspanna|järnpanna', 'not' => $pan_not ],
				'gjutjarnspanna'     => [ 'name' => 'Gjutjärnspanna', 'match' => 'gjutjärnsstekpanna|gjutjärnspanna|(stekpanna|(?<![a-zåäö-])panna\b|skillet)[^,|]*gjutjärn|gjutjärn[^,|]*(stekpanna|panna\b)|cast iron (pan|skillet)', 'not' => $pan_not ],
				'kolstalspanna'      => [ 'name' => 'Kolstålspanna', 'match' => 'kolstålspanna|kolstålsstekpanna|(stekpanna|(?<![a-zåäö-])panna\b)[^,|]*(kolstål|carbon)|(kolstål|carbon ?stål)[^,|]*(stekpanna|panna\b)|mineral b|carbone plus', 'not' => $pan_not ],
				'stekpanneset'       => [ 'name' => 'Stekpanneset', 'match' => 'stekpanneset|stekpanna ?set|stekpannor[^,]*\d-pack|stekpanna[^,]*\d-pack', 'not' => 'gryta|kastrull|\bwok|långpanna' ],
				'gryta'              => [ 'name' => 'Gryta', 'match' => 'gryta|kastrull|dutch ?oven|cocotte', 'not' => $pot_not ],
				'gjutjarnsgryta'     => [ 'name' => 'Gjutjärnsgryta', 'match' => 'gjutjärnsgryta|gjutjärns ?gryta|(gryta|cocotte|dutch ?oven)[^,]*gjutjärn|gjutjärn[^,]*gryta|dutch ?oven|staub[^,]*(cocotte|gryta)|le creuset[^,]*(signature|gryta)', 'not' => $pot_not ],
				'kastrull'           => [ 'name' => 'Kastrull', 'match' => 'kastrull', 'not' => $pot_not ],
				'grytset'            => [ 'name' => 'Grytset', 'match' => 'grytset|gryt ?set|kastrullset|kastrull ?set|kokkärlsset|gryt- och stekpanneset|grytor (och|&) (stek)?pannor', 'not' => '^(?![^,]*(gryt|kastrull))[^,]*stekpanneset|lock' ],
				'wok'                => [ 'name' => 'Wok', 'match' => '\bwok', 'not' => 'woklock|wokring|brännare|wokspade|wokslev|\bset\b|' . self::acc( 'wok' ) ],
				'traktorpanna'       => [ 'name' => 'Traktörpanna', 'match' => 'traktörpanna|traktör ?panna|sauteuse|sautépanna|sauterpanna|braiser', 'not' => 'lock till|' . self::acc( 'panna' ) ],
				'grillpanna'         => [ 'name' => 'Grillpanna', 'match' => 'grillpanna', 'not' => self::acc( 'grillpanna' ) ],
				'pannkakspanna'      => [ 'name' => 'Pannkakspanna', 'match' => 'pannkakspanna|pannkaks ?panna|crêpepanna|crepepanna|crêpes ?panna|pancake ?pan|plättlagg|plättpanna', 'not' => 'spatel|' . self::acc( 'pannkak|crêpe|crepe' ) ],
				'langpanna'          => [ 'name' => 'Långpanna', 'match' => 'långpanna|ugnsform|ugnsfast form|roasting ?pan|gratängform|lasagneform', 'not' => self::acc( 'långpanna|ugnsform' ) ],
				'grytlock'           => [ 'name' => 'Lock till kokkärl', 'match' => 'grytlock|glaslock|universallock|^[^,|]*\block\b[^,|]*\d+ ?cm', 'not' => '(med|m/|utan|och|\+|inkl\.?) ?(\d+ )?(glas|gjutjärns)?lock|grytset|termos|flaska|burk|låda|mugg|skål|karaff|matlåda|förvaring' ],
			],
			'grill' => [
				'gasolgrill'   => [ 'name' => 'Gasolgrill', 'match' => 'gasolgrill|gasol ?grill|gasgrill', 'not' => $grill_acc . '|' . self::acc( 'gas(ol)? ?grill' ) ],
				'kolgrill'     => [ 'name' => 'Kolgrill', 'match' => 'kolgrill|kol ?grill|klotgrill', 'not' => 'kamado|' . $grill_acc . '|' . self::acc( 'kol ?grill|klotgrill' ) ],
				'kamadogrill'  => [ 'name' => 'Kamadogrill', 'match' => 'kamado|big green egg (mini|minimax|small|medium|large|xl|2xl)?$|big green egg[^,]*(large|medium|small|xl)\b', 'not' => 'tillbehörspaket|' . $grill_acc . '|' . self::acc( 'kamado|grill|egg' ) ],
				'rokugn'       => [ 'name' => 'Rökugn', 'match' => 'rökugn|smoker|rökskåp|pelletsgrill', 'not' => 'pellets\b(?!grill)|' . $grill_acc . '|' . self::acc( 'rökugn|smoker' ) ],
				'bordsgrill'   => [ 'name' => 'Bordsgrill', 'match' => 'bordsgrill|bords ?grill|konro|yakitori|hibachi|elgrill', 'not' => 'galler|stativ|spett|värmeunderlägg|grilltop|stekplatta|' . $grill_acc . '|' . self::acc( 'grill' ) ],
				'raclette'     => [ 'name' => 'Raclette', 'match' => 'raclette', 'not' => self::acc( 'raclette' ) ],
				'stekhall'     => [ 'name' => 'Stekhäll', 'match' => 'stekhäll|plancha|muurikka', 'not' => 'lock till|' . self::acc( 'stekhäll|plancha' ) ],
				'paellapanna'  => [ 'name' => 'Paellapanna', 'match' => 'paellapanna|paella ?pan|paella', 'not' => 'brännare|stativ|' . self::acc( 'paella' ) ],
				'grilltillbehor' => [ 'name' => 'Grilltillbehör', 'match' => 'grilltång|grillspade|grillgaller|grillborste|grilltermometer|grillhandske|grillkorg|grillspett|rotisserie|tändskorsten|grillbelysning', 'not' => 'överdrag' ],
			],
			'knivar-redskap' => [
				'kockkniv'        => [ 'name' => 'Kockkniv', 'match' => 'kockkniv|kockknivar|chef.?s ?knife|chef knife|gyuto|kokkniv', 'not' => 'barn|' . $knife_not ],
				'japansk-kniv'    => [ 'name' => 'Japansk kniv', 'match' => 'santoku|gyuto|nakiri|petty|bunka|sujihiki|kiritsuke|\bdeba\b|atsudeba|yanagiba|usuba|funayuki|kobouchou|honesuki|japansk[^|,]*kniv|kniv[^|,]*japansk|^(global|kai|shun|miyabi|tojiro|yaxell|satake|masahiro|kasumi|suncraft|kurouchi|aogami|surodu|elite japansk)\b[^|,]*kniv', 'not' => 'knivblock|knivmagnet|knivväska|slipsten|knivslip|skärpstål|ostkniv|smörkniv|\+|\bset\b|knivset' ],
				'santokukniv'     => [ 'name' => 'Santokukniv', 'match' => 'santoku', 'not' => $knife_not ],
				'knivset'         => [ 'name' => 'Knivset', 'match' => 'knivset|kniv ?set|knivar i block|knivblock med (\d+ )?kni', 'not' => 'stek|barn|bestick|ost' ],
				'brodkniv'        => [ 'name' => 'Brödkniv', 'match' => 'brödkniv|bread ?knife', 'not' => $knife_not ],
				'skalkniv'        => [ 'name' => 'Skalkniv', 'match' => 'skalkniv|grönsakskniv|örtkniv|paring ?knife|tourneringskniv', 'not' => $knife_not ],
				'filekniv'        => [ 'name' => 'Filékniv', 'match' => 'filékniv|filekniv|filéer|urbeningskniv|urbenings ?kniv', 'not' => $knife_not ],
				'universalkniv'   => [ 'name' => 'Allkniv', 'match' => 'allkniv|universalkniv|utility ?kniv', 'not' => $knife_not ],
				'knivblock'       => [ 'name' => 'Knivblock', 'match' => 'knivblock|knivställ|knivhållare', 'not' => 'knivmagnet|magnet|med \d+ kni|' . self::acc( 'knivblock' ) ],
				'knivmagnet'      => [ 'name' => 'Knivmagnet', 'match' => 'knivmagnet|magnetlist|magnetisk knivhållare', 'not' => 'knivblock' ],
				'knivslip'        => [ 'name' => 'Knivslip och slipsten', 'match' => 'knivslip|slipsten|brynsten|vattenslipsten|skärpstål|whetstone', 'not' => 'kockkniv|knivset|santoku|yxslip|' . self::acc( 'knivslip|slipsten' ) ],
				'skarbrada'       => [ 'name' => 'Skärbräda', 'match' => 'skärbräda|skärbrädor|skärbräde', 'not' => 'olja|ställ|hållare|' . self::acc( 'skärbräd' ) ],
				'rivjarn'         => [ 'name' => 'Rivjärn', 'match' => 'rivjärn|parmesanriv|microplane|zester', 'not' => 'mandolin|' . self::acc( 'rivjärn' ) ],
				'mandolin'        => [ 'name' => 'Mandolin', 'match' => 'mandolin', 'not' => 'handske|' . self::acc( 'mandolin' ) ],
				'pepparkvarn'     => [ 'name' => 'Pepparkvarn', 'match' => 'pepparkvarn|peppar ?kvarn|salt- och pepparkvarn|salt ?& ?pepparkvarn|peppar ?& ?saltkvarn|peppermill|pepper ?mill', 'not' => 'bricka|ställ|refill|påfyllning|' . self::acc( 'kvarn' ) ],
				'koksvag'         => [ 'name' => 'Köksvåg', 'match' => 'köksvåg|hushållsvåg|digital ?våg|\bvåg\b', 'not' => 'kaffe|person|bagage|\+|pour over|' . self::acc( 'våg' ) ],
				'stektermometer'  => [ 'name' => 'Stektermometer', 'match' => 'stektermometer|kötttermometer|grilltermometer|digital ?termometer|termometer', 'not' => 'utomhus|rum|frys|kyl|vin|socker|ugnstermometer|' . self::acc( 'termometer' ) ],
				'kokssax'         => [ 'name' => 'Kökssax', 'match' => 'kökssax|fågelsax|örtsax|\bsax\b', 'not' => 'pizza|nagel|hummer|' . self::acc( 'sax' ) ],
				'visp'            => [ 'name' => 'Visp', 'match' => 'ballongvisp|\bvisp\b|sockervisp', 'not' => 'elvisp|handmixer|stavmixer|' . self::acc( 'köksassistent|köksmaskin|stavmixer' ) ],
				'durkslag'        => [ 'name' => 'Durkslag', 'match' => 'durkslag', 'not' => self::acc( 'durkslag' ) ],
				'mortel'          => [ 'name' => 'Mortel', 'match' => 'mortel', 'not' => self::acc( 'mortel' ) ],
			],
			'dukning-servering' => [
				'vinglas'         => [ 'name' => 'Vinglas', 'match' => 'vinglas|rödvinsglas|vitvinsglas|bordeauxglas|bourgogneglas|dessertvinsglas|portvinsglas', 'not' => $glass_not ],
				'champagneglas'   => [ 'name' => 'Champagneglas', 'match' => 'champagneglas|champagneskål|champagne ?flute|proseccoglas|mousserande', 'not' => 'patron|' . $glass_not ],
				'olglas'          => [ 'name' => 'Ölglas', 'match' => 'ölglas|ölsejdel|ölkrus|pintglas|nonicglas', 'not' => $glass_not ],
				'dricksglas'      => [ 'name' => 'Dricksglas', 'match' => 'dricksglas|vattenglas|tumbler|highball|lowball', 'not' => $glass_not ],
				'cocktailglas'    => [ 'name' => 'Cocktailglas', 'match' => 'cocktailglas|martiniglas|coupeglas|margaritaglas|drinkglas', 'not' => $glass_not ],
				'karaff'          => [ 'name' => 'Karaff', 'match' => 'karaff|dekanter|decanter|vinkaraff|vattenkaraff', 'not' => 'termos|kaffe|filter|mjölk|' . self::acc( 'karaff' ) ],
				'tallrikar'       => [ 'name' => 'Tallrikar', 'match' => 'tallrik|assiett', 'not' => 'ställ|hållare|' . self::acc( 'tallrik' ) ],
				'skalar'          => [ 'name' => 'Skålar', 'match' => '\bskål\b|skålar|serveringsskål|salladsskål', 'not' => 'champagneskål|mixerskål|bakskål|' . self::acc( 'skål' ) ],
				'muggar-koppar'   => [ 'name' => 'Muggar och koppar', 'match' => '\bmugg|muggar|\bkopp\b|koppar|kaffekopp|tekopp|espressokopp', 'not' => 'termosmugg|resemugg|äggkopp|måttkopp|' . self::acc( 'kopp|mugg' ) ],
				'bestick'         => [ 'name' => 'Bestick', 'match' => 'bestick|besticks|gafflar|matsked|tesked', 'not' => 'låda|ställ|hållare|korg|serveringsbestick' ],
				'serveringsfat'   => [ 'name' => 'Serveringsfat', 'match' => 'serveringsfat|serveringsbricka|serveringsbräda|\bfat\b|tårtfat|uppläggningsfat', 'not' => self::acc( 'fat' ) ],
				'termoskanna'     => [ 'name' => 'Termoskanna', 'match' => 'termoskanna|termos ?kanna|pumptermos', 'not' => 'kaffebryggare|' . self::acc( 'termoskanna' ) ],
				'brodlada'        => [ 'name' => 'Brödlåda', 'match' => 'brödlåda|brödburk|brödbox', 'not' => 'påse|' . self::acc( 'brödlåda' ) ],
				'champagnesabel'  => [ 'name' => 'Champagnesabel', 'match' => 'champagnesabel|sabrage|sciabola|mathusalem|maserin' ],
				'vinkylare'       => [ 'name' => 'Vinkylare och ishink', 'match' => 'vinkylare|champagnehink|champagnekylare|ishink|vinhink', 'not' => self::acc( 'vinkylare' ) ],
			],
		];
	}

	/**
	 * Regex-del til 'not': navnet beskriver tilbehør TIL produkttypen ("Lock till stekpanna", "Termometer för pizzaugn"),
	 * dvs. typens navneord står efter "till"/"för".
	 */
	private static function acc( string $nouns ): string {
		return '(?:\btill\b|\bför\b|\bt/)[^|]*(?:' . $nouns . ')';
	}

	/** Varer under denne pris (SEK) kommer ikke med, medmindre de er på tilbud (som de danske sites, spar CPU og database). */
	public static function min_price(): float {
		return 100;
	}

	/** Produkter, der aldrig skal med (navn eller butikkens kategori). */
	public static function exclude(): array {
		return [
			'presentkort|gåvokort',
			'begagnad|uthyrning|\bhyra\b',
			'reservdel|spare ?part|ersättningsdel|kaffereservdelar',
			'kokbok|receptbok|\bbok\b|böcker',
			// Vitvaror, der ikke hører til madlavning
			'tvättmaskin|torktumlare|diskmaskin|\bfrys|frysbox|kyl/frys|kyl- och frys|\bkylskåp|kylfrys|dammsugare|avfuktare|luftrenare|luftkonditionering|värmepump|fläkt|\btv\b|övrigt vitvaror|värmelåda',
			// Köksinredning
			'köksfläkt|fläktkåpa|kolfilter|bänkskiva|köksblandare|diskho|vattenkran|diskställ|diskbänk',
			// Livsmedel och förbrukning (vi samlar utrustning, inte mat)
			'kaffebönor|hela bönor|malet kaffe|espressobönor|kapslar|kaffepads|\bte\b \d|^(?!.*kvarn).*choklad|godis|kryddor|kryddmix|olivolja|vinäger|sirap|sirup|marmelad|kolsyrecylinder|co2-?patron|patroner|rengöringstablett|avkalk|filterpåsar|kaffefilter \d|surdegskultur|molenmeel|\bmjöl\b|skafferiet|delikatess|kolonialvaror|^drycker|slush|tonic|lemonad|red bull|alkoholfri',
			// Textil
			'förkläde|grytlapp|grytvante|kökshandduk|handduk|disktrasa|\bduk\b|dukar|bordsduk|servett|bordstablett|bordsunderlägg|löpare|\bt-shirt',
			// Förbrukning till maskinerna
			'vakuumpåsar|vakuumrullar|påsar|papper|bakplåtspapper|muffinsformar i papper|sugrör|extrakt|filter till|rökspån|träspån|rökchips|grillkol|briketter|träpellets|tändblock|tändvätska|överdrag|skyddshuva|cover\b|silikonform',
			// Fest, inredning, förvaring
			'festartiklar|ballong|konfetti|hawaii|maskerad|barspel|dryckesspel|julgran|juldekoration|julkula|ljusstake|ljuslykta|lykta|värmeljus|\bljus\b|\bvas\b|vaser|kruka|krukor|lampa|lampor|pendel|\bmatta\b|mattor|\bpläd\b|\bfilt\b|kudde|förvaringslåda|förvaringsbox|förvaringskorg|matförvaring|matlåda|matlådor|\bhylla\b|hyllor|klocka|klockor|pedalhink|fågelmatare|regnmätare|prydnad|träfigur|tavla|poster|\bbord\b|stol|pall\b|möbler|inredning|städning|rengöring|handsprit|tvål|hand soap|barnprodukter|batterier|askkopp|barskylt|skylt',
			// Friluftsliv, trädgård (Outdoorlands nisch) og termosflaskor/-muggar
			'friluftsliv|trädgård & utemiljö|stormkök|termosflaska|termosmugg|vattenflaska|resemugg|kylbox|kylväska|spork',
			// Reservedele og tilbehør til Moccamaster (låg, glaskander, spredearme)
			'moccamaster (lock|extra|spridararm|glaskanna|termoskanna|filterlock)|lock till (filterhållare|termoskanna|vattenbehållare)|omrörarlock',
			// Professionelt storkøkken og barinventar (Barlife) og forbrug til baren
			'kyldisk|displayfrys|värmeskåp|scandomestic|hällpip|klämflask|flaskhållare|droppkork|glashängare|barmatt|kylunderlägg|wine saver|engångs|plastglas|polykarbonat|fruktdispenser',
			// Livsmedel i gram (Barlife "Övrigt": chutney, kronärtskockor …)
			'\b\d+([,.]\d+)? ?g\b',
			// Spritdrycker och vin
			'whisky(?!glas)|likör|\bgin\b(?!glas)|\brom\b|vodka|rödvin(?!sglas)|vitvin(?!sglas)|alkoholfritt vin|champagne(?!glas|kylare|hink|sabel|skål)|oliver|såser|\bsoja\b|tapas',
		];
	}

	/** Butikskategorier, hvor kun vores egne regler må afgøre placeringen (de siger intet om produktet). */
	public static function meaningless_shop_categories(): array {
		return [ 'övrigt', 'tillbehör', 'nyheter', 'rea', 'erbjudanden', 'black friday', 'black month', 'presenter', 'alla produkter', 'kök', 'köksutrustning' ];
	}

	public static function machine_categories(): array {
		return [];
	}

	public static function accessory_pattern(): string {
		return 'reservdel|filter till|kanna till|skål till|knivblad till|tillbehör till';
	}

	public static function accessory_target(): string {
		return 'knivar-redskap';
	}

	public static function attributes(): array {
		return [];
	}

	/** Prisintervaller i filtre og mega-menu (SEK): nøgle => [ label, min, max ]. Svensk tusindtalsadskillelse = mellemrum. */
	public static function price_bands(): array {
		return [
			'0-250'     => [ 'Under 250 kr', 0, 250 ],
			'250-500'   => [ '250–500 kr', 250, 500 ],
			'500-1000'  => [ '500–1 000 kr', 500, 1000 ],
			'1000-2500' => [ '1 000–2 500 kr', 1000, 2500 ],
			'2500-5000' => [ '2 500–5 000 kr', 2500, 5000 ],
			'5000-'     => [ 'Över 5 000 kr', 5000, PHP_INT_MAX ],
		];
	}

	public static function uncategorized_slug(): string {
		return 'okategoriserad';
	}
}
