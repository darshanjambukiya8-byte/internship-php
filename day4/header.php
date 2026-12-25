<?php
session_start();

if (!empty($_POST["name"])) {
    $_SESSION["name"] = trim($_POST["name"]);
}

$theme = $_COOKIE["theme"] ?? "light";
if (isset($_GET["theme"])) {
    $theme = $_GET["theme"] === "dark" ? "dark" : "light";
    setcookie("theme", $theme, time() + 86400 * 30, "/");
}
?>
<!DOCTYPE html>
<html>
<body style="<?= $theme === "dark" ? "background:#222;color:#fff" : "background:#fff;color:#000" ?>">
<h1>My PHP Site</h1>
<?php include "nav.php"; ?>