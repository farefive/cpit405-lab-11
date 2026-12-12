<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Asks the price services for the current price of a stock:
 * Finnhub for US stocks and Sahmk for Saudi stocks. */

class PriceClient
{
    // Returns array("price" => float, "delayed" => bool); throws Exception on failure
    public static function quote(string $ticker, string $market): array
    {
        $c = require __DIR__ . "/config.php";
        $saudi = $market === "Tadawul";
        $key = $saudi ? $c["sahmk_key"] : $c["finnhub_key"];
        if ($key === "") {
            throw new Exception("No API key is set for " . ($saudi ? "Saudi" : "US") . " prices.");
        }

        // The key travels in a header, so it never appears in an address or a log
        if ($saudi) {
            $url = $c["sahmk_url"] . "/" . rawurlencode($ticker) . "/";
            $header = "X-API-Key: $key";
        } else {
            $url = $c["finnhub_url"] . "?symbol=" . rawurlencode($ticker);
            $header = "X-Finnhub-Token: $key";
        }

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, 5);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array($header));
        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

        if ($body === false || $status != 200) {
            throw new Exception("The price service did not answer for $ticker.");
        }
        $data = json_decode($body, true);
        $price = (float) ($data[$saudi ? "price" : "c"] ?? 0);
        if ($price <= 0) {
            throw new Exception("No price found for $ticker.");
        }
        return array("price" => $price, "delayed" => (bool) ($data["is_delayed"] ?? false));
    }
}
