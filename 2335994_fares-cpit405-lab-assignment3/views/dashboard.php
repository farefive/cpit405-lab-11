<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * The holdings table with summary cards and charts. */

session_start();
require_once __DIR__ . "/../controllers/portfolio.php";

$params = dashboard_params($_GET);
$editId = (int) ($_GET["edit"] ?? 0);
$deleteId = (int) ($_GET["delete"] ?? 0);
$message = $_SESSION["message"] ?? "";
$errors = $_SESSION["errors"] ?? array();
unset($_SESSION["message"], $_SESSION["errors"]); // shown once

try {
    $data = dashboard_data($params);
} catch (PDOException $ex) {
    error_log("dashboard.php: " . $ex->getMessage());
    $data = null;
}

$title = "Your holdings";
require __DIR__ . "/header.php";
$back = http_build_query($params);
?>
<section class="card">
    <h1>Your holdings</h1>

    <p id="message" class="notice" role="status"><?php echo e($message); ?></p>

    <?php if ($data === null) { ?>
        <p class="error" role="alert">Could not load holdings. Is MariaDB running and the SQL file imported?</p>
    <?php } elseif (!$data["all"]) { ?>
        <p>No holdings yet. <a href="add.php">Add your first purchase</a>.</p>
    <?php } else { ?>
        <form action="../controllers/filter.php" method="get" class="toolbar">
            <label>Portfolio
                <select name="portfolio">
                    <option value="">Main portfolio (all holdings)</option>
                    <?php foreach ($data["markets"] as $code => $market) { ?>
                        <option value="<?php echo e($code); ?>" <?php if (($params["portfolio"] ?? "") === $code) echo "selected"; ?>>
                            <?php echo e($market["name"]); ?>
                        </option>
                    <?php } ?>
                </select>
            </label>
            <label>Show amounts in
                <select name="currency">
                    <option value="">Each market's own currency</option>
                    <?php foreach ($data["markets"] as $market) { ?>
                        <option value="<?php echo e($market["currency"]); ?>" <?php if (($params["currency"] ?? "") === $market["currency"]) echo "selected"; ?>>
                            <?php echo e($market["currency"]); ?>
                        </option>
                    <?php } ?>
                </select>
            </label>
            <label>Search by ticker
                <input type="search" name="q" maxlength="10" placeholder="AAPL or 2222" value="<?php echo e($params["q"] ?? ""); ?>">
            </label>
            <button type="submit" class="secondary">Apply</button>
        </form>
        <p class="hint">Showing <span id="visible-count"><?php echo count($data["visible"]); ?></span> of <span id="total-count"><?php echo count($data["inPortfolio"]); ?></span></p>

        <?php if ($data["warnings"]) { ?>
            <p class="warning" role="alert"><?php echo e(implode(" ", $data["warnings"])); ?> Saved prices are shown where available.</p>
        <?php } ?>

        <?php require __DIR__ . "/summary.php"; ?>

        <?php if (!$data["visible"]) { ?>
            <p>No holdings to show. <a href="dashboard.php">Clear the filters</a>.</p>
        <?php } else { require __DIR__ . "/table.php"; } ?>

        <?php require __DIR__ . "/charts.php"; ?>
        <p class="hint">Tip: double-click a row to edit it. Escape cancels.</p>
    <?php } ?>
</section>
<?php require __DIR__ . "/footer.php"; ?>
