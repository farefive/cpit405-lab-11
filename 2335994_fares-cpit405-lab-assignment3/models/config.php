<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Settings. The defaults are the ones of a fresh XAMPP installation.
 * models/local.php (optional, see local.example.php) replaces any of them,
 * so API keys are never written in the submitted code. */

$settings = array(
    "db_host" => "127.0.0.1",
    "db_port" => "3306",
    "db_name" => "stox_lab10",
    "db_user" => "root",
    "db_pass" => "",
    "finnhub_key" => "",
    "finnhub_url" => "https://finnhub.io/api/v1/quote",
    "sahmk_key" => "",
    "sahmk_url" => "https://api.sahmk.sa/api/v1/quote",
);

if (file_exists(__DIR__ . "/local.php")) {
    $local = require __DIR__ . "/local.php";
    if (($local["db_name"] ?? "") === "stox") {
        unset($local["db_name"]); // this assignment has its own database
    }
    $settings = array_merge($settings, $local);
}

return $settings;
