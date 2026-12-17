<?php

$str = "this is the content that will be written to the file.";
file_put_contents("new_file.txt", $str);

echo file_get_contents("new_file.txt");
