<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * One holding and the calculations on it. */

class Holding
{
    private array $row;
    private ?float $price = null;
    private bool $delayed = false;

    public function __construct(array $row)
    {
        $this->row = $row;
    }

    public function getId(): int { return (int) $this->row["id"]; }
    public function getTicker(): string { return $this->row["ticker"]; }
    public function getMarket(): string { return $this->row["market"]; }
    public function getCurrency(): string { return $this->row["currency"]; }
    public function getPerUsd(): float { return (float) $this->row["per_usd"]; }
    public function getQuantity(): float { return (float) $this->row["quantity"]; }
    public function getAveragePrice(): float { return (float) $this->row["average_buy_price"]; }
    public function getPrice(): ?float { return $this->price; }
    public function isDelayed(): bool { return $this->delayed; }

    public function setPrice(?float $price, bool $delayed): void
    {
        $this->price = $price;
        $this->delayed = $delayed;
    }

    public function cost(): float
    {
        return $this->getQuantity() * $this->getAveragePrice();
    }

    public function value(): ?float
    {
        return $this->price === null ? null : $this->getQuantity() * $this->price;
    }

    // Profit or loss
    public function pnl(): ?float
    {
        return $this->price === null ? null : $this->value() - $this->cost();
    }

    public function percent(): ?float
    {
        return $this->price === null ? null : $this->pnl() / $this->cost() * 100;
    }
}
