<?php

$friends = array("Watson", "Mycroft", "Sherlock", "Lestrade");

array_splice($friends, 0, 3, "Mrs. Hudson");

print_r($friends);
