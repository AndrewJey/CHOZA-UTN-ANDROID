<?php

echo "<pre>";
var_dump(filter_var("123", FILTER_VALIDATE_INT));
var_dump(filter_var("123.45", FILTER_VALDATE_FLOAT));
echo "</pre>";
