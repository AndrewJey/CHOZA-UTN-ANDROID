<?php

$friends = array("Watson", "Mycroft", "Sherlock", "Lestrade");

echo "<pre>";
print_r(array_slice($friends, 1,1)); # "Mycroft"
print_r(array_slice($friends, -1, 2)); # "Lestrade"
print_r(array_slice($friends, 0, 3)); # "Watson", "Mycroft", "Sherlock"
echo "</pre>";
