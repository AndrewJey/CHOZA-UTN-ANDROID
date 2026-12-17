<?php

$friends = array("Watson", "Mycroft", "Sherlock", "Lestrade");

echo "<ul>";

for ($i = 0; $i < 4; $i++) {
    echo "<li> $friends[$i] </li>";
}

echo "</ul>";

