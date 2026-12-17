<?php

echo filter_var("<em> Holmes & Watson </em>", FILTER_SANITIZE_SPECIAL_CHARS); # &#60;em&#62; Holmes &#38; Watson &#60;/em&#62;
