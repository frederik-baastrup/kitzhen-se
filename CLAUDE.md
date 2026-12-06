# Kitzhen.se – projektnoter til Claude

Kitzhen.se er den svenske udgave af Kitzhen: en affiliate-side, der ligner en webshop. Den samler köksutrustning fra de svenske butikker, vi samarbejder med, via Partner-ads Sveriges produktfeeds. Man køber ikke på siden: "Till butiken" sender brugeren videre til butikken via et affiliate-link.

Ejer: Frederik Baastrup (Mondae). **Al tekst på siden er på svensk.** Kode-kommentarer, admin-sider, CLI og mails til ejeren er på dansk.

**Samme kodebase som kitzhen.dk** (og Fitbase, Pizzalicious, Outdoorland, Koffee, Myappeal). Kitzhen.se startede som en ren kopi af kitzhen.dk 28. nov. 2026 (uden git-historik). Kodenavnene er bevidst de samme: mappenavne `playform`/`playform-feeds`, namespace `Playform\Feeds`, funktioner `playform_*`, metafelter `_pf_*`, shortcodes `[playform_produkter]` og `[fitbase_…]`. Omdøb dem ikke – så kan rettelser flyttes mellem sitesne.

Alt, der er særligt for nichen, ligger i `wp-content/plugins/playform-feeds/src/Config.php`. Temaet læser navn, domæne m.m. via `playform_site()`. Skriv aldrig "Kitzhen" eller "kitzhen.se" direkte i en skabelon.

## Det særlige for Sverige

- **Svenske feeds har svenske tag-navne** (`distributor`, `kategorinamn`, `produktnamn`, `beskrivning`, `nyttpris`, `ordinariepris`, `fraktomkostnader`, `leveranstid`, `produkturl`, `bildurl`). `FeedReader::TAG_ALIASES` oversætter dem til de danske navne, som resten af koden bruger. Danske feeds er uændrede, så rettelsen kan kopieres til søstersitesne uden at bryde dem. `Normalizer` forstår også svensk lager/levering ("I lager", "slutsåld", "1-4 dagar" → "1–4 vardagar").
- **Klik-links** kommer fra feedsne som `partner-ads.com/se/klikbanner.php` og går gennem `/go/` (`inc/go.php` accepterer alle partner-ads.com-adresser). `playform_aff_url()` sætter uid/uid2; uid2 starter med `Config::site()['uid_prefix']` = `kitzhen-se`, så salg kan skelnes fra kitzhen.dk (samme navn og partner-id). Gamle `/dk|se|no/c/p/…`-links omskrives i `inc/helpers.php`.
- **Valuta SEK**: `playform_kr()` skriver "1 299 kr" (hårdt mellemrum som tusindtalsskille, `playform_num()`), schema.org bruger `SEK`. `playform_launch()` sætter WooCommerce-valuta SEK, `sv_SE`, `Europe/Stockholm` ved hver udrulning.
- **Datoer**: svenske måneds- og dagnavne (`wp_date`-filter i `inc/helpers.php`), format `j F Y`.
- **URL'er (svenske)**: kategorier `/kaffe-dryck/`, `/ugnar-apparater/`, `/koksmaskiner/`, `/grytor-stekpannor/`, `/knivar-redskap/`, `/grill/`, `/pizza-bakning/`, `/dukning-servering/` med underkategorier (fx `/grytor-stekpannor/stekpanna/`). Tilbud: `/erbjudanden/` og `/<kategori>/erbjudanden/`. Guides på roden: `/basta-<sökord>/`. Oversigt `/kopguide/` (emnet `kopguider`), blog `/guider/`, emner `/guider/amne/<emne>/`, forfatter `/guider/skribent/<navn>/`. Sider: `/startsida/`, `/vara-butiker/`, `/sa-tjanar-vi-pengar/`, `/sa-fungerar-det/`, `/sa-valjer-vi-produkter/`, `/integritetspolicy/`, `/cookies/`. Kategori-slugs må ikke starte med `basta-`. Query-parametrene i filtrene (`tilbud`, `pris`, `maerke`, `kat`, `sortering`) er bevidst de samme som på de danske sites (interne, noindex).
- **Kampagner** (`inc/campaigns.php`): Black Friday (hele november), Mellandagsrea (26. dec.–10. jan., perioden for år Y er 26/12 Y-1 til 10/1 Y), Sommarrea (20. jun.–10. aug.), Höstrea (15. sep.–31. okt.). SEO-tekster i `content/campaign-seo.php`.
- **Juridisk** (`inc/legal.php`, version 1): integritetspolicy (GDPR; klage til IMY, dansk Datatilsynet som tilsyn) og cookiepolicy (lagen om elektronisk kommunikation/PTS). `inc/how.php` ("Så fungerar Kitzhen") nævner marknadsföringslagen og prisinformationslagens 30-dagesregel.
- **AI-produkttekster** (`AiWriter`) skrives på svensk (prompten er svensk); faktatjekket afviser også "testvinnare", "bäst i test", "marknadens bästa", "perfekt".

## Shops (Partner-ads Sverige, partnerid 14854, alle godkendt)

Base: `https://www.partner-ads.com/se/feed_udlaes.php?partnerid=14854`.
- Bagarenochkocken.se (svensk KitchenOne, ca. 28.500 varer): bannerid 85782, feedid 156.
- Bar-life.se (ca. 8.700, meget delikatesser/sirup/fest/spiritus, som udelukkes): 58794 / 33.
- Kitchentech.se (ca. 540): 93092 / 211.
- Cibumic.se (30, japanske knive og slibesten): 82237 / 120.
- Fornello SE (17): kun bagemaskinen Fornello Supremo (+ skæremaskinen) via `category_map` `'?:bakmaskin|skärmaskin'`; mel, surdej, reservedele og opskriftsbog kommer ikke med. 118747 / 437.
- Sabeln.se (27, champagnesabler + tilbehør): `category_map` champagnesablar → dukning-servering, tillbehör → '?'. 118590 / 430.

## Config.php (svensk)

- Kategorier (rækkefølgen betyder noget): `pizza-bakning`, `kaffe-dryck`, `ugnar-apparater`, `koksmaskiner`, `grytor-stekpannor`, `grill`, `knivar-redskap`, `dukning-servering` – med svenske match-regler og ca. 110 underkategorier. 'not' på hovedkategorien gælder også navnet, når butikkens kategori gav match (Outdoorlands `Classifier`).
- Classifier, Importer, ProductSync og ImageCache er Outdoorlands udgaver (skip_uncategorized, create_out_of_stock, `'?'`/`'?:regex'` i `category_map`, `brand_map`, `cat_min`, `purge_inactive`).
- `skip_uncategorized()` = true, `create_out_of_stock()` = false, `min_price()` = 100 SEK (tilbud tæller stadig med).
- Udsolgt hos alle i over 30 dage → tilbuddene markeres `exclude` (`ProductSync::daily_cleanup()`), og `playform_purge_excluded` (`inc/setup.php`, som Outdoorland) sletter produkterne permanent i portioner á 1.000 + OPTIMIZE; også efter hver reclassify. Slettede `/produkt/`-adresser svarer 410.
- Udelukket: vitvaror til tvätt/frys/kyl (ikke vinkyl), köksfläktar, inredning (lamper, vaser, ljusstakar, mattor, möbler), textil, friluftsliv/termosflaskor (Outdoorlands nicher), livsmedel (kaffebönor, sirap, kryddor, alt i gram), spritdrycker, festartiklar, professionelt storkøkken/barinventar, Moccamaster-reservedele, forbrugsvarer (påsar, papper, rökspån, grillkol).
- Prisintervaller i SEK (Under 250 kr … Över 5 000 kr).
- **Testet på feedsne 28. nov. 2026** (`php -d memory_limit=3G dev/test-feeds-se.php <feedmappe>`: på lager, med billede, i en kategori, over 100 kr eller på tilbud, unikke EAN): ca. **18.960 produkter** – dukning-servering 6.600, knivar-redskap 3.960, grytor-stekpannor 2.290, kaffe-dryck 1.955, pizza-bakning 1.150, koksmaskiner 1.150, grill 1.070, ugnar-apparater 780. Bagarenochkocken 15.500, Bar-life 3.140, Kitchentech 260, Cibumic 28, Sabeln 22, Fornello 2. `dev/test-classifier.php` tester svenske navne.

## Købsguides (`content/best/<slug>.php`)

10 guides skrevet på svensk fra bunden 28. nov. 2026 (genereret af et script; ret direkte i filerne): `basta-stekpanna`, `basta-kaffebryggare`, `basta-espressomaskin`, `basta-koksmaskin` (søgeord "köksmaskin"), `basta-kockkniv`, `basta-airfryer`, `basta-gjutjarnsgryta`, `basta-blender`, `basta-gasolgrill`, `basta-vattenkokare`. 4–5 modeller pr. guide, valgt via EAN fra de svenske feeds, på lager og med billede; alle "vår bedömning" (ingen anmeldelseslinks). `playform_best_kw()` returnerer søgeordet uændret (svensk: "bästa stekpanna"). Titel "Bästa <sökord>: …", sidetitel "Bästa <sökord> <år> → Se vår topp N". `playform_guide_test_note()` ("Har vi själva provat produkterna?") er det eneste sted, hvor "<sökord> test" må stå. Aldrig "testvinnare", "bäst i test", "ifølge/enligt butiken", "alla svenska butiker" – skriv "butikerna vi samarbetar med". Mærkenavne med stort.
- Artikelbilleder (`assets/img/articles/basta-*.jpg`, 1800×1200) er egne Pexels-fotos (fri licens), ikke brugt på kitzhen.dk. Foto-id: stekpanna 5593697, kaffebryggare 9784904, espressomaskin 6612589, koksmaskin 6996340, kockkniv 10432413, airfryer 35285814, gjutjarnsgryta 5764074, blender 17890637, gasolgrill 20042199, vattenkokare 6801194.
- `dev/guide-check/` virker også her: `php -d memory_limit=3G dev/guide-check/dump.php <repo> <feedmappe> <out.jsonl>` og `check.php`.

## Tekster

Alle synlige tekster er skrevet på svensk – ikke oversat 1:1 fra kitzhen.dk (ingen duplicate content). `content/category-texts.php` har intro til alle kategorier og underkategorier og SEO-tekst + FAQ til hovedkategorierne, stekpanna og kockkniv. `content/product-texts.php` og `content/legacy-images.php` er tomme (nyt site, ingen gamle artikler). `playform_legacy_redirects()` har kun de gamle Yoast-sitemaps.

## Vigtige regler (som kitzhen.dk)

Butikkernes egne tilbud (højst 14 dage, `Sales::DAYS`), kontrolleret førpris eller "Butikens tidigare pris". AI må aldrig opfinde fakta. Affiliate-links med `rel="sponsored nofollow"` gennem `playform_aff_url()` og `/go/`. Ingen produkter uden billede. Ingen tredjepartskald fra den offentlige side. Redaktørens rettelser vinder. Guides påstår aldrig egen test. Se kitzhen.dk's CLAUDE.md for detaljer om klasserne.

## Design

Samme brand som kitzhen.dk: hvid baggrund, sort tekst, BDO Grotesk, accent `#24FF00`, samme logo og favicon. Kategoribillederne er kitzhen.dk's (omdøbt til de svenske slugs).

## Udrulning

Hvert push til `main` udrulles via GitHub Actions (FTPS) til SiteGround: standard `SITE_DIR` = `frederikb17.sg-host.com/public_html`, `SITE_URL` = `https://frederikb17.sg-host.com` (kan overstyres med repository-variabler). Kræver secrets `FTP_SERVER` (ftp.frederikb17.sg-host.com), `FTP_USERNAME` (frederik@frederikb17.sg-host.com), `FTP_PASSWORD` – mangler `FTP_SERVER`, springes udrulningen over. Når domænet skiftes til kitzhen.se i SiteGround, finder udrulningen selv mappen `kitzhen.se/public_html` og FTP-kontoen `@kitzhen.se`, og `playform_move_domain()` flytter WordPress-adressen første gang, siden kaldes på kitzhen.se. Søgemaskiner er slået fra, så længe sitet ligger på `*.sg-host.com` (`playform_launch()`).

Repo: github.com/frederik-baastrup/kitzhen-se (privat).

Cronjobs på SiteGround (Site Tools → Devs → Cron Jobs; ret mappen, når domænet skiftes):

```
30 5 * * *   cd /home/customer/www/frederikb17.sg-host.com/public_html && wp playform import --quiet
*/5 * * * *  cd /home/customer/www/frederikb17.sg-host.com/public_html && wp cron event run --due-now --quiet
```

Diagnose: `?pf_dbsize=<nøgle>` (samme nøgle som kitzhen.dk, se `inc/setup.php`) viser tabelstørrelser og oprydningsstatus.

## Kommandoer

```bash
wp playform import                  # hent og importer alle feeds
wp playform import --shop=bagarenochkocken --limit=50
wp playform stats                   # produkter pr. kategori
wp playform reclassify              # sorter alle tilbud igen efter ændringer i Config
wp playform sales                   # genberegn butikstilbud
```

## CPU og database (arvet fra kitzhen.dk 21.–27. nov. 2026)

Én fuld import i døgnet (17:30-kørslen springes over i `Cli::import`, `--force` tvinger), feeds over 50 MB højst én gang i døgnet (Bagarenochkocken er ca. 49 MB), prishistorik over 12 mdr. slettes, WooCommerce Admin/Analytics slået fra (`inc/bots.php`), én filter-cache-transient pr. kategori. Robot-403 må aldrig caches.

**Købsguides (ejerens ønske 6. dec. 2026):** 3–7 modeller pr. guide, afhængigt af hvad der giver mening for emnet. Titlen gentager ikke "bedste" (`playform_guide_subtitle()`: "Bedste X: Vores top N").
