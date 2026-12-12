<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Form to record a purchase. */

session_start();
require_once __DIR__ . "/../controllers/helpers.php";

$errors = $_SESSION["errors"] ?? array();
$old = $_SESSION["old"] ?? array();
unset($_SESSION["errors"], $_SESSION["old"]);

$title = "Add a purchase";
require __DIR__ . "/header.php";
?>
<section class="card">
    <h1>Add a purchase</h1>
    <p class="hint">Buying a stock you already own adds to its shares and recalculates the average buy price.</p>
    <form action="../controllers/holdings.php" method="post" id="add-form" novalidate>
        <input type="hidden" name="action" value="add">
        <div class="field combobox">
            <label for="ticker">Ticker or company name</label>
            <input type="text" id="ticker" name="ticker" autocomplete="off" placeholder="AAPL, NVIDIA or 2222" value="<?php echo e($old["ticker"] ?? ""); ?>">
            <ul id="suggestions" class="suggestions" hidden></ul>
            <span id="market-hint" class="market-hint"></span>
            <span class="field-error" id="ticker-error"><?php echo e($errors["ticker"] ?? ""); ?></span>
        </div>
        <div class="field">
            <label for="quantity">Shares</label>
            <input type="number" id="quantity" name="quantity" step="any" placeholder="0.5 is allowed" value="<?php echo e($old["quantity"] ?? ""); ?>">
            <span class="field-error" id="quantity-error"><?php echo e($errors["quantity"] ?? ""); ?></span>
        </div>
        <div class="field">
            <label for="price">Buy price</label>
            <input type="number" id="price" name="price" step="any" placeholder="Price per share" value="<?php echo e($old["price"] ?? ""); ?>">
            <span class="field-error" id="price-error"><?php echo e($errors["price"] ?? ""); ?></span>
        </div>
        <button type="submit">Add</button>
    </form>
</section>
<?php require __DIR__ . "/footer.php"; ?>
