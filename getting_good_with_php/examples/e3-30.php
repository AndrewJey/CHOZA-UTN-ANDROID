<?php

$friends = array("Watson", "Mycroft", "Sherlock");
$F = array_map("strtoupper", $friends);
echo "<pre>";
print_r($F);
echo "</pre>";
