<?php
$api = "61a93bdf475e4cd0b83ffb27c0c274c0";
$string = file_get_contents("https://openexchangerates.org/api/latest.json?app_id=$api");
$json = json_decode($string, true);
$i = 0;
foreach ($json['rates'] as $key => $value) {
    $currency[$i] = $key;
    $rate[$i] = $value;
    $i = $i + 1;
}
