<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Gets the holdings and their prices from the models and prepares them for the views. */

require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/../models/MarketModel.php";
require_once __DIR__ . "/../models/StockModel.php";
require_once __DIR__ . "/../models/HoldingModel.php";
require_once __DIR__ . "/../models/PriceModel.php";
require_once __DIR__ . "/../models/PriceClient.php";

// Gives a holding its price: a recently saved one, a new one, or the old saved
// one when the price service fails. Returns a warning message or null.
function load_price(Holding $holding, array $market): ?string
{
    $saved = PriceModel::cached($holding->getTicker(), $holding->getMarket());
    if ($saved !== null && $saved["age"] < $market["cache_seconds"]) {
        $holding->setPrice((float) $saved["price"], (bool) $saved["is_delayed"]);
        return null;
    }
    try {
        $quote = PriceClient::quote($holding->getTicker(), $holding->getMarket());
        PriceModel::save($holding->getTicker(), $holding->getMarket(), $quote["price"], $quote["delayed"]);
        $holding->setPrice($quote["price"], $quote["delayed"]);
        return null;
    } catch (Exception $ex) {
        if ($saved !== null) {
            $holding->setPrice((float) $saved["price"], (bool) $saved["is_delayed"]);
        }
        return $ex->getMessage();
    }
}

// Totals per currency. $display converts everything to one currency ("" keeps each market's own).
function summarise(array $holdings, string $display, array $rates): array
{
    $totals = array();
    foreach ($holdings as $holding) {
        $currency = $display ?: $holding->getCurrency();
        $rate = $display ? $rates[$display] / $holding->getPerUsd() : 1;
        if (!isset($totals[$currency])) {
            $totals[$currency] = array("cost" => 0, "pricedCost" => 0, "value" => 0, "count" => 0, "rows" => array());
        }
        $totals[$currency]["cost"] += $holding->cost() * $rate;
        $totals[$currency]["count"]++;
        if ($holding->getPrice() !== null) {
            $totals[$currency]["pricedCost"] += $holding->cost() * $rate;
            $totals[$currency]["value"] += $holding->value() * $rate;
            $totals[$currency]["rows"][] = array(
                "ticker" => $holding->getTicker(),
                "value" => $holding->value() * $rate,
                "pnl" => $holding->pnl() * $rate,
                "percent" => $holding->percent(),
            );
        }
    }
    return $totals;
}

function sort_value(Holding $holding, string $key)
{
    switch ($key) {
        case "market":   return $holding->getMarket();
        case "quantity": return $holding->getQuantity();
        case "average":  return $holding->getAveragePrice();
        case "cost":     return $holding->cost();
        case "price":    return $holding->getPrice() ?? -INF;
        case "pnl":      return $holding->pnl() ?? -INF;
        default:         return $holding->getTicker();
    }
}

// Everything the dashboard needs, following the choices in the address
function dashboard_data(array $params): array
{
    $markets = MarketModel::all();
    $rates = array_column($markets, "per_usd", "currency");
    $all = HoldingModel::all();
    $selected = $params["portfolio"] ?? "";

    $inPortfolio = array_values(array_filter($all, function ($h) use ($selected) {
        return $selected === "" || $h->getMarket() === $selected;
    }));

    $warnings = array();
    foreach ($inPortfolio as $holding) {
        $warning = load_price($holding, $markets[$holding->getMarket()]);
        if ($warning !== null) {
            $warnings[$warning] = true;
        }
    }

    $q = $params["q"] ?? "";
    $visible = array_values(array_filter($inPortfolio, function ($h) use ($q) {
        return $q === "" || stripos($h->getTicker(), $q) !== false;
    }));

    $key = $params["sort"] ?? "ticker";
    $direction = ($params["dir"] ?? "asc") === "desc" ? -1 : 1;
    usort($visible, function ($a, $b) use ($key, $direction) {
        return (sort_value($a, $key) <=> sort_value($b, $key)) * $direction;
    });

    return array(
        "markets" => $markets,
        "all" => $all,
        "inPortfolio" => $inPortfolio,
        "visible" => $visible,
        "warnings" => array_keys($warnings),
        "totals" => summarise($inPortfolio, $params["currency"] ?? "", $rates),
    );
}
