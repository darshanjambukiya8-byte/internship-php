<?php
$errors = [];
$name = $email = $phone = "";
$success = false;

// POST: registration
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if ($name === "") $errors[] = "Name is required";

    if ($email === "") $errors[] = "Email is required";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email";

    if ($phone === "") $errors[] = "Phone is required";
    elseif (!preg_match("/^[6-9][0-9]{9}$/", $phone)) $errors[] = "Phone must be a valid 10 digit number";

    $success = empty($errors);
}

// GET: search
$search = trim($_GET["search"] ?? "");

function e($v) {
    return htmlspecialchars($v, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Search (GET)</h2>
<form method="get">
    <input type="text" name="search" value="<?= e($search) ?>">
    <button>Search</button>
</form>
<?php if ($search !== ""): ?>
    <p>You searched: <?= e($search) ?></p>
<?php endif; ?>

<h2>Registration (POST)</h2>
<?php foreach ($errors as $error): ?>
    <p style="color:red"><?= e($error) ?></p>
<?php endforeach; ?>

<?php if ($success): ?>
    <p style="color:green">Registered: <?= e($name) ?>, <?= e($email) ?>, <?= e($phone) ?></p>
<?php endif; ?>

<form method="post">
    Name: <input type="text" name="name" value="<?= e($name) ?>"><br><br>
    Email: <input type="text" name="email" value="<?= e($email) ?>"><br><br>
    Phone: <input type="text" name="phone" value="<?= e($phone) ?>"><br><br>
    <button>Register</button>
</form>
</body>
</html>
