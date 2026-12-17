<?php

$person = array("name" => "Mycroft");

if ($person["name"] === "Watson") {
    echo "Hello, Watson!";
} elseif ($person["name"] === "Mycroft") {
    echo "'sup, Mycroft?"; 
} else {
    echo "Hi, I'm Andrew! What's your name?";
}
