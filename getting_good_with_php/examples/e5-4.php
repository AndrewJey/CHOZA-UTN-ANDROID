<?php

echo filter_var("john★doe@gmail.com", FILTER_SANITIZE_EMAIL); # johndoe@gmail.com
