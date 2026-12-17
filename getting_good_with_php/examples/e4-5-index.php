<?php 

if ( isset($_COOKIE["category"]) && isset($_COOKIE["time"]) ) {
    if (new_item($_COOKIE["category"], $_COOKIE["time"]) ) {
        $new_items = true;
    }
}

function new_item ($category, $time) {
    if (latest_product_time($category) > $time) {
        return true;
    }
}

function latest_product_time($cat) {
    return time() - 60;
}

?>
<a href="pens.php"> Pens </a>

<?php if (isset($new_items)) {
    echo "<p> Hey! Since you were last here, we got some new {$_COOKIE["category"]}.</p>"; 
    echo "<p> <a href='pens.php'> Check out the {$_COOKIE["category"]}</a></p>";
} ?>

