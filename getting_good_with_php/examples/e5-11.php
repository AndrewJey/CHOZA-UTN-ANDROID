<?php

echo preg_match('/^\d{4}-\d{2}-\d{2}$/', "2012-05-12"); # return 1
echo preg_match('/^\d{4}-\d{2}-\d{2}$/', "May 12, 2012"); #return 0
