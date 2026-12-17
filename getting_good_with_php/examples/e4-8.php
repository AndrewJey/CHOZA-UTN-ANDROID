<?php

$mysqli = new mysqli("localhost", "root", "root", "php_book");
$firstName = "Irene";
$lastName = "Adler";
$occupation = "Singer";

$result = $mysqli->query("INSERT INTO characters (firstName, lastName, occupation) VALUES ('$firstName', '$lastName', '$occupation')");

if ($result) :  ?>
  <p>Added a record for Irene Adler, the singer.</p>
  <a href="./e4-7.php">Now go see your new record in action.</a>
<?php endif; ?>
