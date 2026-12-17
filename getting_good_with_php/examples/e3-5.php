<?php
$person = array(
    "name" => "Sherlock Holmes",
    "job"  => "Private Detective",
    "birthdate" => "January 6, 1854",
);

echo "<ul>";

foreach($person as $value) {
    echo "<li>$value</li>";
}

echo "</ul>";

