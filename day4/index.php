<?php include "header.php"; ?>
<h2>Home</h2>
<form method="post">
    Your name: <input type="text" name="name" required>
    <button>Save</button>
</form>
<p>Hello, <?= htmlspecialchars($_SESSION["name"] ?? "Guest") ?></p>
<?php include "footer.php"; ?>