<?php

$email1 = filter_var("joe@example.com", FILTER_VALIDATE_EMAIL);
$email2 = filter_var("not_an_email", FILTER_VALIDATE_EMAIL);

echo "<pre>";
var_dump($email1);
var_dump($email2);
echo "</pre>";
