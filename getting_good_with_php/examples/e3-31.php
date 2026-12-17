<?php

function alternate_case($str) {
    $str = str_split($str);
    foreach($str as $k => $v) {
        $str[$k] = ($k % 2 == 0) ? strtoupper($v) : strtolower($v);
    }
    return join("", $str);
}

$friends = array("Watson", "Mycroft", "Sherlock");
$F = array_map("alternate_case", $friends);

echo "<pre>";
print_r($F);
echo "</pre>";

