<?php
// Test af kategorireglerne (kitzhen.se, svenske navne) uden WordPress: php dev/test-classifier.php
function get_option($k){return false;}
$src=__DIR__."/../wp-content/plugins/playform-feeds/src/";
require $src.'Config.php'; require $src.'Classifier.php';
use Playform\Feeds\{Classifier,Config};
$cases=[
['Weber Spirit E-325 Gasolgrill','grill'],['Ooni Koda 12 pizzaugn','pizza-bakning'],['Staub Rund Gryta 26 cm 5,2 liter','grytor-stekpannor'],
['Scanpan Stekpanna 28 cm','grytor-stekpannor'],['Global G-2 Kockkniv 20 cm','knivar-redskap'],['Kenwood KMX750 köksmaskin','koksmaskiner'],
['Sage The Bambino espressomaskin','kaffe-dryck'],['Wilfa CM11W kaffebryggare','kaffe-dryck'],['Riedel rödvinsglas 2-pack','dukning-servering'],
['Ninja Foodi Dual Zone airfryer','ugnar-apparater'],['Caso mikrovågsugn 25 l','ugnar-apparater'],['Bosch tvättmaskin 8 kg','exclude'],
['Smeg kylskåp 150 cm','exclude'],['Caso vinkyl 40 flaskor','kaffe-dryck'],['Gringo espressobönor 500 g','exclude'],['Bamix stavmixer','koksmaskiner'],
['Le Creuset grillpanna gjutjärn','grytor-stekpannor'],['Bodum presskanna 1 liter','kaffe-dryck'],['Iittala vas 18 cm','exclude'],
['Andersen pendellampa','exclude'],['Moccamaster Lock till Filterhållare','exclude'],['Laguiole champagnesabel','dukning-servering'],
['Skeppshult Stekpanna Gjutjärn 26 cm','grytor-stekpannor'],['Wüsthof Classic brödkniv 20 cm','knivar-redskap'],['Monin Cinnamon Roll Sirap','exclude'],
];
$bad=0;foreach($cases as [$n,$want]){ $got=Classifier::classify(['name'=>$n,'brand'=>'','shop_category'=>'','price'=>500,'shop'=>'x']); if($got!==$want){$bad++; echo "FAIL: $n -> $got (ville have $want)\n";}}
echo count($cases)-$bad."/".count($cases)." ok\n";
