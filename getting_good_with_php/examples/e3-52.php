<?php

$file = fopen("./quote.txt", "r");
echo fread($file, 29);
