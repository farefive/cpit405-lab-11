<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Top of every page. The page sets $title before including it. */
$theme = ($_COOKIE["theme"] ?? "") === "light" ? "light" : "dark";
$here = basename($_SERVER["SCRIPT_NAME"]);
if (!empty($_SERVER["QUERY_STRING"])) {
    $here .= "?" . $_SERVER["QUERY_STRING"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> - stoX</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js" defer></script>
</head>
<body class="<?php echo $theme; ?>">
<div class="app">
    <a class="skip-link" href="#main">Skip to main content</a>
    <header class="site-header">
        <a href="dashboard.php" class="brand">
            <img src="../css/logo.png" alt="stoX logo" width="36" height="36">
            <span>stoX</span>
        </a>
        <nav aria-label="Main">
            <a href="dashboard.php">Dashboard</a>
            <a href="add.php">Add purchase</a>
            <a href="about.php">About</a>
            <form action="../controllers/theme.php" method="post" class="inline">
                <input type="hidden" name="page" value="<?php echo e($here); ?>">
                <input type="hidden" name="theme" value="<?php echo $theme === "light" ? "dark" : "light"; ?>">
                <button type="submit" class="secondary"><?php echo $theme === "light" ? "Dark mode" : "Light mode"; ?></button>
            </form>
        </nav>
    </header>
    <main id="main" class="container">
