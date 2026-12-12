<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Model of the markets table. */

require_once __DIR__ . "/Database.php";

class MarketModel
{
    // All markets, keyed by their code ("US", "Tadawul")
    public static function all(): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT code, name, currency, per_usd, cache_seconds FROM markets ORDER BY code DESC"
        );
        $stmt->execute();
        $markets = array();
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $markets[$row["code"]] = $row;
        }
        return $markets;
    }

    // A ticker made only of digits is a Tadawul stock, anything else is a US stock
    public static function codeFor(string $ticker): string
    {
        return preg_match('/^[0-9]+$/', $ticker) ? "Tadawul" : "US";
    }
}
