<?php
$friend = "Mycroft";

if ($friend === "Watson"): ?>
    <p>Hello, Watson.</p>
<?php elseif ($friend === "Mycroft"): ?>
    <p>'sup, Mycroft?</p>
<?php else: ?>
    <p>Hi!</p>
<?php endif; ?>


