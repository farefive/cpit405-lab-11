<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Model of the holdings table: read, add, update and delete. */

require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/Holding.php";

class HoldingModel
{
    private const SELECT = "SELECT h.id, h.ticker, h.market, h.quantity, h.average_buy_price,
                                   m.currency, m.per_usd
                            FROM holdings h JOIN markets m ON m.code = h.market";

    /** @return Holding[] */
    public static function all(): array
    {
        $stmt = Database::connection()->prepare(self::SELECT . " ORDER BY h.ticker");
        $stmt->execute();
        $holdings = array();
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $holdings[] = new Holding($row);
        }
        return $holdings;
    }

    public static function find(int $id): ?Holding
    {
        $stmt = Database::connection()->prepare(self::SELECT . " WHERE h.id = :id");
        $stmt->execute(array("id" => $id));
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : new Holding($row);
    }

    // Buying a stock that is already owned adds the shares and recalculates the
    // weighted average. The average MUST be set before the quantity changes.
    public static function add(string $ticker, string $market, string $quantity, string $price): void
    {
        $sql = "INSERT INTO holdings (ticker, market, quantity, average_buy_price)
                VALUES (:ticker, :market, :quantity, :price)
                ON DUPLICATE KEY UPDATE
                    average_buy_price = (quantity * average_buy_price
                                         + VALUES(quantity) * VALUES(average_buy_price))
                                        / (quantity + VALUES(quantity)),
                    quantity = quantity + VALUES(quantity)";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(array("ticker" => $ticker, "market" => $market, "quantity" => $quantity, "price" => $price));
    }

    public static function update(int $id, string $quantity, string $price): void
    {
        $stmt = Database::connection()->prepare(
            "UPDATE holdings SET quantity = :quantity, average_buy_price = :price WHERE id = :id"
        );
        $stmt->execute(array("quantity" => $quantity, "price" => $price, "id" => $id));
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::connection()->prepare("DELETE FROM holdings WHERE id = :id");
        $stmt->execute(array("id" => $id));
        return $stmt->rowCount() == 1;
    }

    // For the Ajax request: deletes and reports what happened as an array
    public static function remove(int $id): array
    {
        $holding = self::find($id);
        if ($holding === null || !self::delete($id)) {
            return array("deleted" => false, "message" => "That holding does not exist.");
        }
        return array("deleted" => true, "message" => $holding->getTicker() . " deleted.");
    }
}
