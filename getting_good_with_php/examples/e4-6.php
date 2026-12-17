<?php
session_start();

if (isset($_GET["name"])) {
    $_SESSION["name"] = $_GET["name"]; ?>
    <p>Thanks! <a href='e4-6.php'>Go here for your message</a>.</p>
<?php 
} else if (isset($_SESSION["name"])) {
    echo "Hi {$_SESSION["name"]}!";
} else { ?>

    <form action="e4-6.php" method="GET">
        <p>Name: <input type="text" name="name" /></p>
        <input type="submit" value="submit"/>
    </form>

<?php } ?>

