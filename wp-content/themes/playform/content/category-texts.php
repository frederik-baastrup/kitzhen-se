<?php
/**
 * Introtekster, SEO-tekst og FAQ til kitzhen.se's kategorier og underkategorier (svensk, skrevet fra bunden –
 * ikke oversat fra kitzhen.dk, så der ikke er duplicate content). Kun generel købsrådgivning, ingen påstande om
 * konkrete produkter (projektregel 2). Seedes af playform_seed_category_texts(); tomme felter udfyldes ved udrulning,
 * felter med tekst røres aldrig (redaktørens rettelser vinder).
 *
 * @return array<string,array{intro?:string,seo?:string,faq?:array<int,array{0:string,1:string}>}>
 */

defined( 'ABSPATH' ) || exit;

return [
	'pizza-bakning' => [
		'intro' => 'Pizzaugnar, pizzastenar, bakstål, bakmaskiner och bakformar från butikerna vi samarbetar med.',
		'seo'   => '<h2>Pizza och bakning – utrustning för ugnen och bakbordet</h2><p>Hemgjord pizza, surdegsbröd och färsk pasta kräver inget proffskök, men rätt utrustning gör stor skillnad. Här samlar vi pizzaugnar, pizzastenar och bakstål, bakmaskiner, pastamaskiner och bakformar tillsammans med kavlar, jäskorgar och bakplåtar.</p><h3>Värme underifrån ger den krispiga botten</h3><p>En vanlig hemugn klarar sällan mer än runt 250 grader. En <a href="/pizza-bakning/pizzaugn/">pizzaugn</a> når betydligt högre och gräddar pizzan på ett par minuter. Vill du stanna i köket ger en <a href="/pizza-bakning/pizzasten/">pizzasten eller ett bakstål</a> den vanliga ugnen ett rejält lyft, eftersom de lagrar värmen och för den rakt in i degen.</p><h3>Bakformar i olika material</h3><p>Formar i metall ger jämnast färg på kakan, medan silikon släpper lätt men gräddar lite mjukare i kanten. Mät ugnen innan du köper stora plåtar och formar.</p>',
		'faq'   => [
			[ 'Vad behöver man för att baka god pizza hemma?', 'Det viktigaste är stark värme underifrån. En pizzasten eller ett bakstål i den vanliga ugnen är en bra start, och en pizzaspade gör det lätt att få in och ut pizzan.' ],
			[ 'Vilken utrustning behövs för surdegsbröd?', 'En stor bunke, en degskrapa och en jäskorg räcker långt. En gjutjärnsgryta med lock hjälper brödet att jäsa i ugnen och ger en krispig skorpa.' ],
		],
	],
	'pizzaugn' => [
		'intro' => 'Pizzaugnar för gasol, ved, pellets och el – jämför modeller och priser från våra samarbetsbutiker.',
	],
	'pizzasten' => [
		'intro' => 'Pizzastenar och bakstål som ger en krispig botten i vanlig ugn eller på grillen.',
	],
	'pizzaspade' => [
		'intro' => 'Pizzaspadar i trä, aluminium och perforerad metall för att få in och ut pizzan smidigt.',
	],
	'brodmaskin' => [
		'intro' => 'Bakmaskiner som knådar, jäser och gräddar brödet åt dig.',
	],
	'pastamaskin' => [
		'intro' => 'Pastamaskiner för att kavla ut och skära färsk pasta hemma.',
	],
	'bakformar' => [
		'intro' => 'Bakformar för kakor, bröd, pajer och muffins i stål, aluminium och keramik.',
	],
	'springform' => [
		'intro' => 'Springformar för cheesecake, tårtbottnar och mjuka kakor.',
	],
	'kavel' => [
		'intro' => 'Kavlar i trä, marmor och stål för deg, kakor och pizza.',
	],
	'jaskorg' => [
		'intro' => 'Jäskorgar som ger surdegsbrödet form och ett vackert mönster.',
	],
	'bakplat' => [
		'intro' => 'Bakplåtar för ugnen – till bullar, kakor, grönsaker och pizza.',
	],
	'kaffe-dryck' => [
		'intro' => 'Espressomaskiner, kaffebryggare, kvarnar, vattenkokare och barutrustning från butikerna vi samarbetar med.',
		'seo'   => '<h2>Kaffe och dryck – från espressomaskin till kolsyremaskin</h2><p>Här hittar du det mesta för morgonkaffet och drinken på kvällen: espressomaskiner, kaffebryggare, kaffekvarnar, mokabryggare, presskannor, mjölkskummare, vattenkokare, kolsyremaskiner och barverktyg från butikerna vi samarbetar med.</p><h3>Bryggare, espresso eller helautomat?</h3><p>En <a href="/kaffe-dryck/kaffebryggare/">kaffebryggare</a> är enklast när flera ska ha kaffe samtidigt. En <a href="/kaffe-dryck/espressomaskin/">espressomaskin</a> med portafilter ger mest kontroll men kräver lite övning, medan en helautomat maler bönorna och brygger med ett knapptryck.</p><h3>Kvarnen gör skillnaden</h3><p>Nymalet kaffe smakar mer än förmalet. En kvarn med skivor eller koner ger jämnare malning än en med slagkniv, och det märks särskilt på espresso.</p>',
		'faq'   => [
			[ 'Behöver jag en kaffekvarn till min espressomaskin?', 'Har maskinen ingen inbyggd kvarn är en bra espressokvarn nästan lika viktig som själva maskinen, eftersom espresso kräver fin och jämn malning.' ],
			[ 'Vad ska man tänka på när man köper vattenkokare?', 'Titta på volym, material och om du vill kunna välja temperatur – det är praktiskt för te och pour over-kaffe.' ],
		],
	],
	'espressomaskin' => [
		'intro' => 'Espressomaskiner med portafilter, helautomater och modeller med inbyggd kvarn.',
	],
	'kaffebryggare' => [
		'intro' => 'Kaffebryggare för filterkaffe – från enkla bryggare till modeller med termoskanna.',
	],
	'kapselmaskin' => [
		'intro' => 'Kapselmaskiner för dig som vill ha kaffe med ett knapptryck.',
	],
	'kaffekvarn' => [
		'intro' => 'Elektriska och manuella kaffekvarnar för filter, presskanna och espresso.',
	],
	'mokabryggare' => [
		'intro' => 'Mokabryggare för starkt kaffe på spisen – för gas, el och induktion.',
	],
	'presskanna' => [
		'intro' => 'Presskannor för fylligt kaffe utan filter och utan el.',
	],
	'mjolkskummare' => [
		'intro' => 'Mjölkskummare för cappuccino, latte och varm choklad.',
	],
	'vattenkokare' => [
		'intro' => 'Vattenkokare med och utan temperaturinställning, i stål, glas och plast.',
	],
	'kolsyremaskin' => [
		'intro' => 'Kolsyremaskiner för bubbelvatten hemma, utan att bära hem flaskor.',
	],
	'vinkyl' => [
		'intro' => 'Vinkylar och dryckeskylar för rätt serveringstemperatur.',
	],
	'cocktailshaker' => [
		'intro' => 'Cocktailshakers och barverktyg för drinkar hemma.',
	],
	'ugnar-apparater' => [
		'intro' => 'Airfryers, mikrovågsugnar, brödrostar, våffeljärn, sous vide och andra apparater för köket.',
		'seo'   => '<h2>Ugnar och apparater för köket</h2><p>Airfryers, mikrovågsugnar, brödrostar, smörgåsgrillar, våffeljärn, riskokare, sous vide-utrustning och induktionsplattor – småapparaterna som gör vardagsmaten enklare. Priser och lagerstatus hämtas varje dag från butikerna vi samarbetar med.</p><h3>Välj efter hur du lagar mat</h3><p>En <a href="/ugnar-apparater/airfryer/">airfryer</a> ger krispiga resultat med lite fett och går snabbt för mindre portioner. Lagar du mycket långkok är en slow cooker eller tryckkokare ett bättre köp. Titta på kapacitet och hur lätt delarna är att diska.</p><h3>Plats på bänken</h3><p>Mät bänkytan innan du köper, och fundera på var apparaten ska stå när den inte används.</p>',
		'faq'   => [
			[ 'Hur stor airfryer behöver jag?', 'För en eller två personer räcker ofta en mindre modell. För familjer är en större låda eller en modell med två lådor praktisk, så att två saker kan tillagas samtidigt.' ],
		],
	],
	'airfryer' => [
		'intro' => 'Airfryers i olika storlekar – med en eller två lådor.',
	],
	'airfryer-tillbehor' => [
		'intro' => 'Tillbehör till airfryer: galler, formar och insatser.',
	],
	'mikrovagsugn' => [
		'intro' => 'Mikrovågsugnar för uppvärmning och upptining – fristående och med grill.',
	],
	'brodrost' => [
		'intro' => 'Brödrostar för två eller fyra skivor, med och utan bullvärmare.',
	],
	'smorgasgrill' => [
		'intro' => 'Smörgåsgrillar och kontaktgrillar för varma mackor och panini.',
	],
	'vaffeljarn' => [
		'intro' => 'Våffeljärn för klassiska hjärtvåfflor och belgiska våfflor.',
	],
	'riskokare' => [
		'intro' => 'Riskokare som kokar riset perfekt utan att du behöver passa grytan.',
	],
	'slow-cooker' => [
		'intro' => 'Slow cookers för grytor och långkok som sköter sig själva.',
	],
	'multicooker' => [
		'intro' => 'Multicookers som kokar, steker, långkokar och trycker i samma apparat.',
	],
	'tryckkokare' => [
		'intro' => 'Tryckkokare som kortar tillagningstiden för grytor, bönor och buljong.',
	],
	'sous-vide' => [
		'intro' => 'Sous vide-stavar och vattenbad för exakt temperatur.',
	],
	'vakuumforpackare' => [
		'intro' => 'Vakuumförpackare för längre hållbarhet och sous vide.',
	],
	'torkugn' => [
		'intro' => 'Torkugnar för frukt, grönsaker, svamp och örter.',
	],
	'glassmaskin' => [
		'intro' => 'Glassmaskiner för glass och sorbet hemma.',
	],
	'induktionshall' => [
		'intro' => 'Induktionshällar och portabla induktionsplattor.',
	],
	'spis' => [
		'intro' => 'Spisar med gas, el och induktion.',
	],
	'inbyggnadsugn' => [
		'intro' => 'Inbyggnadsugnar för köket.',
	],
	'aggkokare' => [
		'intro' => 'Äggkokare som kokar ägg precis så löst eller hårt som du vill.',
	],
	'koksmaskiner' => [
		'intro' => 'Köksassistenter, blenders, stavmixrar, matberedare och juicepressar från butikerna vi samarbetar med.',
		'seo'   => '<h2>Köksmaskiner – hjälp med degen, soppan och smoothien</h2><p>Köksassistenter, blenders, stavmixrar, matberedare, minihackare och juicepressar från butikerna vi samarbetar med. Rätt maskin sparar tid varje vecka, fel maskin blir stående i skåpet.</p><h3>Köksassistent eller matberedare?</h3><p>En <a href="/koksmaskiner/koksassistent/">köksassistent</a> är byggd för degar, smet och vispning, och kan ofta byggas ut med tillbehör för pasta och köttfärs. En matberedare hackar, river och skivar grönsaker snabbt. Bakar du ofta är köksassistenten rätt val; lagar du mycket grönsaker passar matberedaren bättre.</p><h3>Blender och stavmixer</h3><p>En blender ger den slätaste smoothien och klarar is, medan en stavmixer är smidigast för soppor direkt i kastrullen.</p>',
		'faq'   => [
			[ 'Hur mycket effekt behöver en köksassistent?', 'Effekten säger inte allt – växellåda, skålens storlek och hur stabilt maskinen står spelar lika stor roll för tunga degar.' ],
		],
	],
	'koksassistent' => [
		'intro' => 'Köksassistenter för deg, bakning och mycket mer – med tillbehör för pasta och köttfärs.',
	],
	'tillbehor-koksassistent' => [
		'intro' => 'Tillbehör till köksassistenter: skålar, visp, degkrokar och tillsatser.',
	],
	'stavmixer' => [
		'intro' => 'Stavmixrar för soppor, såser och smoothies direkt i kastrullen.',
	],
	'blender' => [
		'intro' => 'Blenders för smoothies, soppor och krossad is.',
	],
	'matberedare' => [
		'intro' => 'Matberedare som hackar, river och skivar på några sekunder.',
	],
	'minihackare' => [
		'intro' => 'Minihackare för lök, örter och nötter.',
	],
	'slow-juicer' => [
		'intro' => 'Slow juicers som pressar juice långsamt och skonsamt.',
	],
	'juicepress' => [
		'intro' => 'Juicepressar och citruspressar för färskpressad juice.',
	],
	'handmixer' => [
		'intro' => 'Elvispar för grädde, äggvitor och smet.',
	],
	'kottkvarn' => [
		'intro' => 'Köttkvarnar för egen färs och korv.',
	],
	'palaggsmaskin' => [
		'intro' => 'Påläggsmaskiner för tunna skivor av bröd, ost och chark.',
	],
	'grytor-stekpannor' => [
		'intro' => 'Stekpannor, grytor, kastruller och wokpannor från butikerna vi samarbetar med.',
		'seo'   => '<h2>Grytor och stekpannor för alla spishällar</h2><p>Stekpannor, gjutjärnsgrytor, kastruller, wokpannor och ugnsformar från butikerna vi samarbetar med. Kokkärlen är det du använder varje dag, så här lönar det sig att välja med omsorg.</p><h3>Material avgör egenskaperna</h3><p>Gjutjärn håller värmen länge och tål hög temperatur. Kolstål är lättare och reagerar snabbare. Rostfritt stål med tjock botten är tåligt och lätt att sköta, medan non-stick gör det enkelt att steka ägg och fisk men kräver varsam behandling.</p><h3>Induktion?</h3><p>Har du induktionshäll behöver kokkärlen en magnetisk botten. Titta efter induktionssymbolen eller testa med en magnet under botten.</p>',
		'faq'   => [
			[ 'Vilken stekpanna är bäst för induktion?', 'Gjutjärn, kolstål och de flesta rostfria pannor med magnetisk botten fungerar på induktion. Kontrollera alltid att pannan är märkt för induktion.' ],
			[ 'Hur sköter man en gjutjärnspanna?', 'Diska med varmt vatten och en borste, torka direkt och smörj in med ett tunt lager olja. Undvik att låta pannan stå blöt.' ],
		],
	],
	'stekpanna' => [
		'intro' => 'Stekpannor i gjutjärn, kolstål, rostfritt och med non-stick – för alla spishällar.',
		'seo'   => '<h2>Köp stekpanna – material, storlek och spishäll</h2><p>Stekpannan är köksredskapet som används mest, och skillnaderna mellan materialen är stora. Här jämför du stekpannor från butikerna vi samarbetar med.</p><h3>Non-stick, gjutjärn, kolstål eller rostfritt</h3><p>Non-stick är förlåtande för ägg och fisk men ska inte hettas upp tom eller skrapas med metall. Gjutjärn och kolstål tål hög värme och ger fin stekyta, men behöver torkas och oljas. Rostfritt stål med tjock botten är nästan oförstörbart och kan gå in i ugnen.</p><h3>Rätt storlek</h3><p>24 cm passar för en eller två personer, 28 cm är en bra allround-storlek för familjen.</p>',
		'faq'   => [
			[ 'Vilken storlek på stekpanna ska man välja?', 'En panna på 28 cm är ett bra förstaval för de flesta hushåll. Komplettera gärna med en mindre panna för ägg och små portioner.' ],
		],
	],
	'gjutjarnspanna' => [
		'intro' => 'Gjutjärnspannor som håller värmen och klarar hög temperatur.',
	],
	'kolstalspanna' => [
		'intro' => 'Kolstålspannor som blir bättre för varje gång de används.',
	],
	'stekpanneset' => [
		'intro' => 'Stekpanneset med två eller flera pannor i olika storlekar.',
	],
	'gryta' => [
		'intro' => 'Grytor i gjutjärn, rostfritt stål och aluminium för långkok, soppor och bröd.',
	],
	'gjutjarnsgryta' => [
		'intro' => 'Gjutjärnsgrytor, emaljerade och oemaljerade, för långkok och bröd i ugnen.',
	],
	'kastrull' => [
		'intro' => 'Kastruller för såser, potatis, gröt och pasta.',
	],
	'grytset' => [
		'intro' => 'Grytset och kastrullset för ett komplett kök på en gång.',
	],
	'wok' => [
		'intro' => 'Wokpannor i kolstål, gjutjärn och med non-stick.',
	],
	'traktorpanna' => [
		'intro' => 'Traktörpannor och sauteuser med höga kanter för grytor och såser.',
	],
	'grillpanna' => [
		'intro' => 'Grillpannor med räfflad botten för grillränder inomhus.',
	],
	'pannkakspanna' => [
		'intro' => 'Pannkakspannor, crêpepannor och plättlagg.',
	],
	'langpanna' => [
		'intro' => 'Långpannor och ugnsformar för gratänger, lasagne och stek.',
	],
	'grytlock' => [
		'intro' => 'Lock till stekpannor, grytor och kastruller.',
	],
	'grill' => [
		'intro' => 'Gasolgrillar, kolgrillar, kamados, stekhällar och grilltillbehör från butikerna vi samarbetar med.',
		'seo'   => '<h2>Grill och utekök</h2><p>Gasolgrillar, kolgrillar, kamadogrillar, rökugnar, stekhällar och grilltillbehör från butikerna vi samarbetar med. Oavsett om du grillar varje helg eller några gånger per sommar finns det en grill som passar.</p><h3>Gasol, kol eller kamado?</h3><p>En <a href="/grill/gasolgrill/">gasolgrill</a> är snabb att tända och lätt att styra. En kolgrill ger klassisk grillsmak och är ofta billigare. En <a href="/grill/kamadogrill/">kamado</a> håller värmen länge och klarar både snabb grillning, långsam rökning och pizza.</p><h3>Storlek och tillbehör</h3><p>Räkna med grillytan: hur många brukar ni vara? Lock, termometer och sidobord gör stor skillnad i användning. Ett överdrag förlänger livslängden.</p>',
		'faq'   => [
			[ 'Hur många brännare behöver en gasolgrill?', 'För en mindre familj räcker ofta två till tre brännare. Fler brännare gör det lättare att grilla med direkt och indirekt värme samtidigt.' ],
		],
	],
	'gasolgrill' => [
		'intro' => 'Gasolgrillar med två till sex brännare – från kompakta modeller till stora grillstationer.',
	],
	'kolgrill' => [
		'intro' => 'Kolgrillar och klotgrillar för klassisk grillsmak.',
	],
	'kamadogrill' => [
		'intro' => 'Kamadogrillar i keramik för grillning, rökning och bakning.',
	],
	'rokugn' => [
		'intro' => 'Rökugnar och smokers för varm- och kallrökning.',
	],
	'bordsgrill' => [
		'intro' => 'Bordsgrillar, konro- och yakitorigrillar för grillning vid bordet.',
	],
	'raclette' => [
		'intro' => 'Raclettegrillar för en social middag vid bordet.',
	],
	'stekhall' => [
		'intro' => 'Stekhällar och plancha för grillen eller gasolbrännaren.',
	],
	'paellapanna' => [
		'intro' => 'Paellapannor i olika storlekar.',
	],
	'grilltillbehor' => [
		'intro' => 'Grilltänger, spett, galler, termometrar och annat för grillen.',
	],
	'knivar-redskap' => [
		'intro' => 'Kockknivar, knivset, skärbrädor, slipstenar och köksredskap från butikerna vi samarbetar med.',
		'seo'   => '<h2>Knivar och köksredskap</h2><p>Kockknivar, japanska knivar, knivset, slipstenar, skärbrädor, rivjärn, pepparkvarnar och de små redskapen som används varje dag – från butikerna vi samarbetar med.</p><h3>Börja med en bra kockkniv</h3><p>En vass <a href="/knivar-redskap/kockkniv/">kockkniv</a> gör mer för matlagningen än de flesta maskiner. Välj en längd som känns trygg i handen – många landar på 18–21 cm. Japanska knivar är ofta hårdare och tunnare, europeiska lite mjukare och tåligare.</p><h3>Håll eggen vass</h3><p>Ett brynstål rätar upp eggen mellan slipningarna, medan en slipsten eller knivslip tar fram en ny egg. Förvara knivarna i block eller på magnet, och använd en skärbräda i trä eller plast – aldrig glas eller sten.</p>',
		'faq'   => [
			[ 'Hur ofta ska man slipa en kockkniv?', 'Det beror på hur mycket du använder den. Med regelbunden bryning räcker det ofta att slipa några gånger per år.' ],
		],
	],
	'kockkniv' => [
		'intro' => 'Kockknivar i europeisk och japansk stil – köksarbetets viktigaste verktyg.',
		'seo'   => '<h2>Köp kockkniv – längd, stål och handtag</h2><p>Kockkniven är köksarbetets viktigaste verktyg. Här jämför du kockknivar från butikerna vi samarbetar med, både europeiska och japanska modeller.</p><h3>Längd</h3><p>En kniv på cirka 20 cm passar de flesta. Kortare blad är lättare att styra, längre blad skär större råvaror i ett drag.</p><h3>Stål och hårdhet</h3><p>Hårdare stål håller skärpan längre men kan vara skörare i eggen. Mjukare stål är tåligare och lättare att bryna. Rostfritt är enkelt att sköta, kolstål blir mycket vasst men måste torkas direkt.</p>',
		'faq'   => [
			[ 'Är japanska knivar bättre än europeiska?', 'De är olika snarare än bättre. Japanska knivar är ofta tunnare och hårdare, europeiska tjockare och mer förlåtande. Välj efter hur du skär och hur du vill sköta kniven.' ],
		],
	],
	'japansk-kniv' => [
		'intro' => 'Japanska knivar: santoku, gyuto, nakiri och fler, i rostfritt och kolstål.',
	],
	'santokukniv' => [
		'intro' => 'Santokuknivar för att skära, hacka och skiva grönsaker, kött och fisk.',
	],
	'knivset' => [
		'intro' => 'Knivset med de knivar du behöver i köket, ofta med knivblock.',
	],
	'brodkniv' => [
		'intro' => 'Brödknivar med vågtandad egg för krispig skorpa och mjukt bröd.',
	],
	'skalkniv' => [
		'intro' => 'Skalknivar och grönsaksknivar för små precisionsjobb.',
	],
	'filekniv' => [
		'intro' => 'Filéknivar och urbeningsknivar för fisk och kött.',
	],
	'universalkniv' => [
		'intro' => 'Allknivar för de små och mellanstora jobben.',
	],
	'knivblock' => [
		'intro' => 'Knivblock som skyddar eggen och håller ordning på knivarna.',
	],
	'knivmagnet' => [
		'intro' => 'Knivmagneter för väggen – knivarna nära till hands.',
	],
	'knivslip' => [
		'intro' => 'Knivslipar, slipstenar och brynstål för en vass egg.',
	],
	'skarbrada' => [
		'intro' => 'Skärbrädor i trä, bambu och plast.',
	],
	'rivjarn' => [
		'intro' => 'Rivjärn för ost, citrusskal, ingefära och grönsaker.',
	],
	'mandolin' => [
		'intro' => 'Mandoliner för tunna, jämna skivor av grönsaker.',
	],
	'pepparkvarn' => [
		'intro' => 'Pepparkvarnar och saltkvarnar, manuella och elektriska.',
	],
	'koksvag' => [
		'intro' => 'Köksvågar för bakning, matlagning och kaffe.',
	],
	'stektermometer' => [
		'intro' => 'Stektermometrar och digitala termometrar för rätt kärntemperatur.',
	],
	'kokssax' => [
		'intro' => 'Kökssaxar för örter, fågel och förpackningar.',
	],
	'visp' => [
		'intro' => 'Vispar för grädde, smet och såser.',
	],
	'durkslag' => [
		'intro' => 'Durkslag för pasta, potatis och grönsaker.',
	],
	'mortel' => [
		'intro' => 'Mortlar för kryddor, pesto och örter.',
	],
	'dukning-servering' => [
		'intro' => 'Vinglas, tallrikar, bestick, karaffer och serveringsfat från butikerna vi samarbetar med.',
		'seo'   => '<h2>Dukning och servering</h2><p>Vinglas, champagneglas, tallrikar, skålar, bestick, karaffer, serveringsfat och termoskannor från butikerna vi samarbetar med – till vardagsmiddagen och festen.</p><h3>Glas efter dryck</h3><p>Ett större <a href="/dukning-servering/vinglas/">vinglas</a> ger rött vin plats att andas, medan smalare glas håller bubblorna i mousserande vin. Kolla om glasen tål diskmaskin.</p><h3>Servis som håller</h3><p>Porslin är lätt och tåligt, stengods känns rustikt men kan vara tyngre. Köp gärna en serie som går att komplettera.</p>',
		'faq'   => [
			[ 'Tål kristallglas diskmaskin?', 'Många moderna kristallglas tål diskmaskin, men handdisk förlänger livslängden. Följ alltid tillverkarens råd.' ],
		],
	],
	'vinglas' => [
		'intro' => 'Vinglas för rött, vitt och dessertvin.',
	],
	'champagneglas' => [
		'intro' => 'Champagneglas och coupeglas för mousserande vin.',
	],
	'olglas' => [
		'intro' => 'Ölglas för lager, IPA och veteöl.',
	],
	'dricksglas' => [
		'intro' => 'Dricksglas och tumblers för vardag och fest.',
	],
	'cocktailglas' => [
		'intro' => 'Cocktailglas, martiniglas och coupeglas för drinkar.',
	],
	'karaff' => [
		'intro' => 'Karaffer för vin och vatten.',
	],
	'tallrikar' => [
		'intro' => 'Tallrikar och assietter i porslin och stengods.',
	],
	'skalar' => [
		'intro' => 'Skålar för frukost, sallad och servering.',
	],
	'muggar-koppar' => [
		'intro' => 'Muggar, kaffekoppar och tekoppar.',
	],
	'bestick' => [
		'intro' => 'Bestick och bestickset för vardag och fest.',
	],
	'serveringsfat' => [
		'intro' => 'Serveringsfat, brickor och brädor för buffé och middag.',
	],
	'termoskanna' => [
		'intro' => 'Termoskannor som håller kaffe och te varmt.',
	],
	'brodlada' => [
		'intro' => 'Brödlådor som håller brödet färskt längre.',
	],
	'champagnesabel' => [
		'intro' => 'Champagnesablar för den som vill öppna flaskan med stil.',
	],
	'vinkylare' => [
		'intro' => 'Vinkylare, champagnehinkar och ishinkar.',
	],
];
