<?php
$person = array(
    "name" => "Sherlock Holmes",
    "job"  => "Private Detective",
    "birthdate" => "January 6, 1854",
);

echo "<ul>";

foreach($person as $key => $value) {
    echo "<li>His $key is $value.</li>";
}

echo "</ul>";

