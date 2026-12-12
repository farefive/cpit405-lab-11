<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Answers the Ajax request of the ticker box with JSON. */

require_once __DIR__ . "/../models/StockModel.php";

header("Content-Type: application/json; charset=utf-8");

$q = $_GET["q"] ?? "";
$q = is_string($q) ? trim($q) : "";

try {
    $found = ($q === "" || strlen($q) > 40) ? array() : StockModel::search($q);
    echo json_encode(array("suggestions" => $found));
} catch (PDOException $ex) {
    error_log("suggestions.php: " . $ex->getMessage());
    http_response_code(500);
    echo json_encode(array("error" => "Something went wrong on the server."));
}
