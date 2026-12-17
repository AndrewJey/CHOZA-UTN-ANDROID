<?php

$greeting = make_greeting("Watson");

function make_greeting ($name) {
  return "Hello, $name";
}

echo $greeting;
