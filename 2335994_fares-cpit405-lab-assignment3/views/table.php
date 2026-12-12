<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * The holdings table with its edit and delete forms. Included by dashboard.php. */

$columns = array(
    "ticker" => "Ticker", "market" => "Market", "quantity" => "Shares", "average" => "Avg buy price",
    "cost" => "Cost", "price" => "Price", "pnl" => "P&L",
);
$sort = $params["sort"] ?? "ticker";
$dir = $params["dir"] ?? "asc";
?>
<div class="table-wrap">
<table>
    <caption class="visually-hidden">Your holdings</caption>
    <thead>
    <tr>
        <?php foreach ($columns as $key => $label) {
            $next = ($sort === $key && $dir === "asc") ? "desc" : "asc"; ?>
            <th scope="col" class="<?php if ($key === "market" || $key === "cost" || $key === "average") echo "hide-small"; ?>">
                <a href="<?php echo e(dashboard_url(array_merge($params, array("sort" => $key, "dir" => $next)))); ?>">
                    <?php echo e($label); ?><?php if ($sort === $key) echo $dir === "asc" ? " ▲" : " ▼"; ?>
                </a>
            </th>
        <?php } ?>
        <th scope="col"><span class="visually-hidden">Actions</span></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($data["visible"] as $h) {
        $id = $h->getId(); ?>
        <?php if ($id === $editId) { ?>
            <tr class="editing">
                <th scope="row"><?php echo e($h->getTicker()); ?></th>
                <td colspan="7">
                    <form action="../controllers/holdings.php" method="post" class="edit-fields">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="back" value="<?php echo e($back); ?>">
                        <label>Shares
                            <input type="number" name="quantity" step="any" min="0.000001" required value="<?php echo shares($h->getQuantity()); ?>">
                        </label>
                        <label>Avg buy price
                            <input type="number" name="price" step="any" min="0.0001" required value="<?php echo shares($h->getAveragePrice()); ?>">
                        </label>
                        <button type="submit">Save</button>
                        <a class="cancel" href="<?php echo e(dashboard_url($params)); ?>">Cancel</a>
                    </form>
                    <?php foreach ($errors as $error) { ?>
                        <p class="error"><?php echo e($error); ?></p>
                    <?php } ?>
                </td>
            </tr>
        <?php } else { ?>
            <tr data-ticker="<?php echo e($h->getTicker()); ?>" data-edit="<?php echo e(dashboard_url($params + array("edit" => $id))); ?>">
                <th scope="row"><a href="holding.php?id=<?php echo $id; ?>"><?php echo e($h->getTicker()); ?></a></th>
                <td class="hide-small"><?php echo e($h->getMarket()); ?></td>
                <td><?php echo shares($h->getQuantity()); ?></td>
                <td class="hide-small"><?php echo money($h->getAveragePrice(), $h->getCurrency()); ?></td>
                <td class="hide-small"><?php echo money($h->cost(), $h->getCurrency()); ?></td>
                <td>
                    <?php if ($h->getPrice() === null) { ?>
                        <span class="muted">n/a</span>
                    <?php } else { ?>
                        <?php echo money($h->getPrice(), $h->getCurrency()); ?>
                        <?php if ($h->isDelayed()) { ?><span class="note muted">(delayed)</span><?php } ?>
                    <?php } ?>
                </td>
                <td>
                    <?php if ($h->pnl() === null) { ?>
                        <span class="muted">n/a</span>
                    <?php } else { ?>
                        <span class="<?php echo $h->pnl() >= 0 ? "gain" : "loss"; ?>"><?php echo signed($h->pnl()); ?></span>
                    <?php } ?>
                </td>
                <td class="actions">
                    <?php $confirming = $id === $deleteId; ?>
                        <form action="../controllers/holdings.php" method="post" class="inline delete-form" <?php if (!$confirming) echo "hidden"; ?>>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <input type="hidden" name="back" value="<?php echo e($back); ?>">
                            <span class="confirm-text">Delete <?php echo e($h->getTicker()); ?>?</span>
                            <button type="submit" class="danger">Yes, delete</button>
                            <a class="cancel" href="<?php echo e(dashboard_url($params)); ?>">Cancel</a>
                        </form>
                        <span class="row-links" <?php if ($confirming) echo "hidden"; ?>>
                            <a class="button" href="<?php echo e(dashboard_url($params + array("edit" => $id))); ?>">Edit</a>
                            <a class="button delete-link" href="<?php echo e(dashboard_url($params + array("delete" => $id))); ?>">Delete</a>
                        </span>
                </td>
            </tr>
        <?php } ?>
    <?php } ?>
    </tbody>
</table>
</div>
