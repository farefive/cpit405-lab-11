<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Model of the stocks table (the list used for search suggestions). */

require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/MarketModel.php";

class StockModel
{
    // Up to 8 stocks whose symbol or name matches, best matches first
    public static function search(string $query): array
    {
        $text = addcslashes($query, "%_\\"); // % and _ are wildcards in LIKE
        $sql = "SELECT symbol, name, market FROM stocks
                WHERE market = :market AND (symbol LIKE :starts1 OR name LIKE :contains)
                ORDER BY symbol = :exact DESC, symbol LIKE :starts2 DESC, name LIKE :starts3 DESC, symbol
                LIMIT 8";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(array(
            "market" => MarketModel::codeFor($query),
            "starts1" => "$text%",
            "starts2" => "$text%",
            "starts3" => "$text%",
            "contains" => "%$text%",
            "exact" => $query,
        ));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Company name of a ticker, or an empty string when it is not in the list
    public static function nameOf(string $symbol, string $market): string
    {
        $stmt = Database::connection()->prepare(
            "SELECT name FROM stocks WHERE symbol = :symbol AND market = :market"
        );
        $stmt->execute(array("symbol" => $symbol, "market" => $market));
        return (string) $stmt->fetchColumn();
    }
}
