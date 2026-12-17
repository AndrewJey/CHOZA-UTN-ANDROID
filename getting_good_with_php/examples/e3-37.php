<?php

$friends = array("Watson", "Mycroft", "Sherlock", "Lestrade");

echo "<pre>";
print_r(array_splice($friends, -1, 1, array("Gregory", "Irene")));
print_r($friends);
print_r(array_splice($friends, 0, 3, "Mrs. Hudson"));
print_r($friends);
echo "</pre>";
