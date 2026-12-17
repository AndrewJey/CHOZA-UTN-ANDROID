<?php

$url1 = filter_var("http://google.com", FILTER_VALIDATE_URL);
$url2 = filter_var("some_other_thing", FILTER_VALIDATE_URL);

echo "<pre>";
var_dump($url1);
var_dump($url2);
echo "</pre>";

