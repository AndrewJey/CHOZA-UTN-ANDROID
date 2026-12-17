<?php if( isset($_POST["name"]) ): ?>

<p>Hello, <?php echo $_POST["name"] ?>!</p>

<?php else: ?>

<form action="./" method="POST">
<p> Please write your name below:</p>
<p> <input type="text" name="name" /></p>
<p> <button type="submit"> Submit </button></p>
</form>

<?php endif; ?>
