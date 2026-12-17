<?php

$friends = array("Watson", "Mycroft", "Sherlock", "Lestrade");

foreach($friends as $friend) {
    if ($friend == "Mycroft") {
        break;
    }
    echo "$friend, ";
}
