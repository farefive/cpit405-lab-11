<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Handles the add, update and delete forms. Database work is done by HoldingModel. */

session_start();
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/../models/MarketModel.php";
require_once __DIR__ . "/../models/HoldingModel.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("../views/dashboard.php");
}

// A form field as trimmed text (empty when it is missing or not text)
function field(string $name): string
{
    $value = $_POST[$name] ?? "";
    return is_string($value) ? trim($value) : "";
}

function positive_error(string $value, string $label): ?string
{
    if (!is_numeric($value) || $value <= 0 || $value > 1000000000) {
        return "$label must be a number greater than 0.";
    }
    return null;
}

$action = field("action");
$id = (int) field("id");
parse_str(field("back"), $back);
$back = dashboard_params($back);
$quantity = field("quantity");
$price = field("price");
// Delete needs only the id; add and update also check the numbers
$errors = $action === "delete" ? array() : array_filter(array(
    "quantity" => positive_error($quantity, "Shares"),
    "price" => positive_error($price, "Price"),
));

try {
    if ($action === "add") {
        $ticker = strtoupper(field("ticker"));
        if (!preg_match('/^[A-Z0-9.\-]{1,10}$/', $ticker)) {
            $errors["ticker"] = "Enter a ticker of 1 to 10 letters or numbers.";
        }
        if ($errors) {
            $_SESSION["errors"] = $errors;
            $_SESSION["old"] = array("ticker" => $ticker, "quantity" => $quantity, "price" => $price);
            redirect("../views/add.php");
        }
        HoldingModel::add($ticker, MarketModel::codeFor($ticker), $quantity, $price);
        $_SESSION["message"] = "Added $ticker.";
    } elseif ($action === "update") {
        if ($errors) {
            $_SESSION["errors"] = $errors;
            redirect(dashboard_url($back + array("edit" => $id)));
        }
        if (HoldingModel::find($id) === null) {
            $_SESSION["message"] = "That holding does not exist.";
        } else {
            HoldingModel::update($id, $quantity, $price);
            $_SESSION["message"] = "Holding updated.";
        }
    } elseif ($action === "delete") {
        $_SESSION["message"] = HoldingModel::delete($id) ? "Holding deleted." : "That holding does not exist.";
    }
} catch (PDOException $ex) {
    error_log("holdings.php: " . $ex->getMessage());
    $_SESSION["message"] = "The database could not save the change.";
}

redirect(dashboard_url($back));
