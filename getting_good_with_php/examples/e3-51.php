<?php

$file = fopen("./quote.txt", "r");

$line1 = fgets($file);
$line2 = fgets($file);

echo $line1;
echo $line2;
