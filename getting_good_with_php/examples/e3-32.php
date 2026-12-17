<?php

function greet ($name) {
    echo "Hello, $name! <br />";
}

$friends = array("Watson", "Mycroft", "Sherlock");

array_walk($friends, "greet");
