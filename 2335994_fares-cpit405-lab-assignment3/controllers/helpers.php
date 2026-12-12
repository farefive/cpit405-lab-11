<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Small functions shared by the controllers and the views. */

// Escape text before printing it in HTML
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}

function money(float $amount, string $currency): string
{
    return $currency . " " . number_format($amount, 2);
}

// A number with an explicit + or - sign, so colour is never the only hint
function signed(float $number, string $suffix = ""): string
{
    $sign = round($number, 2) > 0 ? "+" : "";
    return $sign . number_format($number, 2) . $suffix;
}

function shares(float $quantity): string
{
    return rtrim(rtrim(number_format($quantity, 6, ".", ""), "0"), ".");
}

// Keeps only the dashboard choices that are known and valid
function dashboard_params(array $input): array
{
    $allowed = array(
        "portfolio" => array("US", "Tadawul"),
        "currency" => array("USD", "SAR"),
        "sort" => array("ticker", "market", "quantity", "average", "cost", "price", "pnl"),
        "dir" => array("asc", "desc"),
    );
    $params = array();
    foreach ($allowed as $name => $values) {
        if (isset($input[$name]) && in_array($input[$name], $values, true)) {
            $params[$name] = $input[$name];
        }
    }
    $q = $input["q"] ?? "";
    if (is_string($q) && preg_match('/^[A-Za-z0-9.\-]{1,10}$/', trim($q))) {
        $params["q"] = trim($q);
    }
    return $params;
}

function dashboard_url(array $params): string
{
    return "../views/dashboard.php" . ($params ? "?" . http_build_query($params) : "");
}

function redirect(string $url): void
{
    header("Location: $url");
    exit;
}
