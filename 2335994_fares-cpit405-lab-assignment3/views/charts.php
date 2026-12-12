<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Allocation and profit/loss charts drawn with HTML and CSS. Included by dashboard.php. */

foreach ($data["totals"] as $currency => $total) {
    if (!$total["rows"]) {
        continue;
    }
    $rows = $total["rows"];
    usort($rows, function ($a, $b) { return $b["value"] <=> $a["value"]; });
    $largest = max(array_map(function ($r) { return abs($r["percent"]); }, $rows)) ?: 1;
    ?>
    <div class="charts" data-currency="<?php echo e($currency); ?>">
    <h2>Allocation (<?php echo e($currency); ?>)</h2>
    <ul class="bars">
        <?php foreach ($rows as $row) {
            $share = $row["value"] / $total["value"] * 100; ?>
            <li data-ticker="<?php echo e($row["ticker"]); ?>">
                <strong><?php echo e($row["ticker"]); ?></strong>
                <span class="track" aria-hidden="true"><span class="bar" style="width: <?php echo round($share, 2); ?>%"></span></span>
                <span><?php echo number_format($share, 1); ?>% &middot; <?php echo money($row["value"], $currency); ?></span>
            </li>
        <?php } ?>
    </ul>

    <?php usort($rows, function ($a, $b) { return $b["percent"] <=> $a["percent"]; }); ?>
    <h2>Profit/loss by holding (<?php echo e($currency); ?>)</h2>
    <ul class="bars">
        <?php foreach ($rows as $row) { ?>
            <li data-ticker="<?php echo e($row["ticker"]); ?>">
                <strong><?php echo e($row["ticker"]); ?></strong>
                <span class="track" aria-hidden="true"><span class="bar <?php echo $row["percent"] >= 0 ? "" : "loss-bar"; ?>" style="width: <?php echo round(abs($row["percent"]) / $largest * 100, 2); ?>%"></span></span>
                <span class="<?php echo $row["percent"] >= 0 ? "gain" : "loss"; ?>"><?php echo signed($row["percent"], "%"); ?> (<?php echo e($currency); ?> <?php echo signed($row["pnl"]); ?>)</span>
            </li>
        <?php } ?>
    </ul>
    </div>
<?php } ?>
