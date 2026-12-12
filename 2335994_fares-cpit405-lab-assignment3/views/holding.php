<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Details of one holding. */

require_once __DIR__ . "/../controllers/portfolio.php";

$holding = HoldingModel::find((int) ($_GET["id"] ?? 0));
$title = $holding ? $holding->getTicker() : "Holding not found";
if (!$holding) {
    http_response_code(404);
}
require __DIR__ . "/header.php";
?>
<section class="card">
    <h1><?php echo e($title); ?></h1>
    <?php if (!$holding) { ?>
        <p>There is no holding with this id. It may have been deleted.</p>
    <?php } else {
        $markets = MarketModel::all();
        $warning = load_price($holding, $markets[$holding->getMarket()]);
        $currency = $holding->getCurrency(); ?>
        <p class="hint"><?php echo e(StockModel::nameOf($holding->getTicker(), $holding->getMarket())); ?></p>
        <dl class="details">
            <dt>Market</dt><dd><?php echo e($markets[$holding->getMarket()]["name"]); ?> (<?php echo e($currency); ?>)</dd>
            <dt>Shares</dt><dd><?php echo shares($holding->getQuantity()); ?></dd>
            <dt>Average buy price</dt><dd><?php echo money($holding->getAveragePrice(), $currency); ?></dd>
            <dt>Total cost</dt><dd><?php echo money($holding->cost(), $currency); ?></dd>
            <?php if ($holding->getPrice() === null) { ?>
                <dt>Current price</dt><dd class="muted">n/a</dd>
            <?php } else { ?>
                <dt>Current price</dt><dd><?php echo money($holding->getPrice(), $currency); ?></dd>
                <dt>Market value</dt><dd><?php echo money($holding->value(), $currency); ?></dd>
                <dt>Profit/loss</dt>
                <dd class="<?php echo $holding->pnl() >= 0 ? "gain" : "loss"; ?>">
                    <?php echo signed($holding->pnl()); ?> <?php echo e($currency); ?> (<?php echo signed($holding->percent(), "%"); ?>)
                </dd>
            <?php } ?>
        </dl>
        <?php if ($warning) { ?><p class="hint">Price note: <?php echo e($warning); ?></p><?php } ?>
    <?php } ?>
    <a href="dashboard.php">Back to dashboard</a>
</section>
<?php require __DIR__ . "/footer.php"; ?>
