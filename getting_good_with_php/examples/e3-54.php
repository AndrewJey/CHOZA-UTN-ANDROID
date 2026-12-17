<?php

$file = fopen("quote2.txt", "w+");
fwrite($file, "So shines a good deed in a weary world.");
echo file_get_contents("quote2.txt");
