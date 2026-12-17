<?php if( isset($_GET["name"]) ): ?>

<p>Hello, <?php echo $_GET["name"] ?>!</p>

<?php else: ?>

<form action="./" method="GET">
<p> Please write your name below:</p>
<p> <input type="text" name="name" /></p>
<p> <button type="submit"> Submit </button></p>
</form>

<?php endif; ?>
