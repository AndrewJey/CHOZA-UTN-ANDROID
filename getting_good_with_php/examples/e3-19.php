<?php

$arr = array("123", "456", "7890");
$phone_number = implode("-", $arr); # "123-456-7890";

echo "<pre>";
print_r($phone_number);
echo "</pre>";
