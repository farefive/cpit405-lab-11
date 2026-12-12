<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Handles the dark / light button: the choice is kept in a cookie for a year. */

require_once __DIR__ . "/helpers.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $theme = ($_POST["theme"] ?? "") === "light" ? "light" : "dark";
    setcookie("theme", $theme, time() + 86400 * 365, "/");
}

// Go back to the page the button was pressed on (only pages of this site)
$page = $_POST["page"] ?? "";
if (!is_string($page) || !preg_match('/^(dashboard|add|holding|about)\.php(\?[A-Za-z0-9=&._%\-]*)?$/', $page)) {
    $page = "dashboard.php";
}
redirect("../views/$page");
