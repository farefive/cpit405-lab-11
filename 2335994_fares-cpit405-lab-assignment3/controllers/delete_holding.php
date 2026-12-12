<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Ajax handler (POST): deletes a holding and answers with JSON, including the new totals.
 * holdings.php still handles the same form when JavaScript is off. */

require_once __DIR__ . "/portfolio.php";

function send_json(array $data, int $status = 200): void
{
    http_response_code($status);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($data);
    exit;
}

// The numbers of one currency, formatted the same way as the views print them
function total_fields(string $currency, array $total): array
{
    $fields = array("cost" => money($total["cost"], $currency), "rows" => array());
    if (!$total["rows"]) {
        return $fields;
    }
    $pnl = $total["value"] - $total["pricedCost"];
    $fields["value"] = money($total["value"], $currency);
    $fields["pnl"] = signed($pnl) . " (" . signed($pnl / $total["pricedCost"] * 100, "%") . ")";
    $fields["gain"] = $pnl >= 0;

    $largest = max(array_map(function ($r) { return abs($r["percent"]); }, $total["rows"])) ?: 1;
    foreach ($total["rows"] as $row) {
        $share = $row["value"] / $total["value"] * 100;
        $fields["rows"][] = array(
            "ticker" => $row["ticker"],
            "share" => round($share, 2),
            "allocation" => number_format($share, 1) . "% · " . money($row["value"], $currency),
            "width" => round(abs($row["percent"]) / $largest * 100, 2),
        );
    }
    return $fields;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    send_json(array("deleted" => false, "message" => "Use POST."), 405);
}

$id = $_POST["id"] ?? "";
$back = $_POST["back"] ?? "";
parse_str(is_string($back) ? $back : "", $choices);
$params = dashboard_params($choices);

try {
    $result = HoldingModel::remove((int) $id);
    if (!$result["deleted"]) {
        send_json($result, 404);
    }
    $data = dashboard_data($params);
} catch (PDOException $ex) {
    error_log("delete_holding.php: " . $ex->getMessage());
    send_json(array("deleted" => false, "message" => "The database could not save the change."), 500);
}

$totals = array();
foreach ($data["totals"] as $currency => $total) {
    $totals[$currency] = total_fields($currency, $total);
}

send_json($result + array(
    "holdings" => count($data["all"]),
    "inPortfolio" => count($data["inPortfolio"]),
    "visible" => count($data["visible"]),
    "totals" => (object) $totals,
));
