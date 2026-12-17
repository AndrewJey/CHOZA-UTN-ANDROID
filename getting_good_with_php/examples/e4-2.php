<?php

$friend = "Watson";

function greet () {
  global $friend;
  echo "Hello $friend!";
}

greet();
