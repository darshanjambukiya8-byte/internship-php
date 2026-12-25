<?php include "header.php"; ?>
<h2>About</h2>
<p>Your name from session: <?= htmlspecialchars($_SESSION["name"] ?? "Guest") ?></p>
<?php include "footer.php"; ?>