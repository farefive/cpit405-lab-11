<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Summary cards, one per currency. Included by dashboard.php. */
?>
<h2>Summary</h2>
<div class="summary-cards">
    <?php foreach ($data["totals"] as $currency => $total) {
        $pnl = $total["value"] - $total["pricedCost"]; ?>
        <article class="summary-card" data-currency="<?php echo e($currency); ?>">
            <h3><?php echo e($currency); ?></h3>
            <dl>
                <dt>Total cost</dt>
                <dd data-field="cost"><?php echo money($total["cost"], $currency); ?></dd>
                <?php if ($total["rows"]) { ?>
                    <dt>Market value<?php if (count($total["rows"]) < $total["count"]) echo " (priced only)"; ?></dt>
                    <dd data-field="value"><?php echo money($total["value"], $currency); ?></dd>
                    <dt>Profit/loss</dt>
                    <dd data-field="pnl" class="<?php echo $pnl >= 0 ? "gain" : "loss"; ?>">
                        <?php echo signed($pnl); ?> (<?php echo signed($pnl / $total["pricedCost"] * 100, "%"); ?>)
                    </dd>
                <?php } else { ?>
                    <dt>Market value</dt>
                    <dd class="muted">No prices yet</dd>
                <?php } ?>
            </dl>
        </article>
    <?php } ?>
</div>
