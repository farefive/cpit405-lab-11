<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Model of the price_cache table: the last known price of each stock. */

require_once __DIR__ . "/Database.php";

class PriceModel
{
    public static function cached(string $ticker, string $market): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT price, is_delayed, TIMESTAMPDIFF(SECOND, fetched_at, NOW()) AS age
             FROM price_cache WHERE ticker = :ticker AND market = :market"
        );
        $stmt->execute(array("ticker" => $ticker, "market" => $market));
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    public static function save(string $ticker, string $market, float $price, bool $delayed): void
    {
        $stmt = Database::connection()->prepare(
            "INSERT INTO price_cache (ticker, market, price, is_delayed, fetched_at)
             VALUES (:ticker, :market, :price, :delayed, NOW())
             ON DUPLICATE KEY UPDATE price = VALUES(price), is_delayed = VALUES(is_delayed), fetched_at = NOW()"
        );
        $stmt->execute(array("ticker" => $ticker, "market" => $market, "price" => $price, "delayed" => (int) $delayed));
    }
}
