<?php
require "config/database.php";
$pageTitle="Dashboard";
$totalProducts=$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalStock=$pdo->query("SELECT COALESCE(SUM(quantity),0) FROM products")->fetchColumn();
$lowStock=$pdo->query("SELECT COUNT(*) FROM products WHERE quantity<=low_stock")->fetchColumn();
$value=$pdo->query("SELECT COALESCE(SUM(quantity*selling_price),0) FROM products")->fetchColumn();
$low=$pdo->query("SELECT * FROM products WHERE quantity<=low_stock ORDER BY quantity ASC LIMIT 8")->fetchAll();
$recent=$pdo->query("SELECT t.*,p.product_name FROM transactions t JOIN products p ON p.id=t.product_id ORDER BY t.id DESC LIMIT 8")->fetchAll();
require "includes/header.php";
?>
<div class="stats">
<div class="stat"><span>📦</span><div><small>Total Products</small><strong><?= $totalProducts ?></strong></div></div>
<div class="stat"><span>📊</span><div><small>Total Stock</small><strong><?= $totalStock ?></strong></div></div>
<div class="stat"><span>⚠️</span><div><small>Low Stock</small><strong><?= $lowStock ?></strong></div></div>
<div class="stat"><span>₱</span><div><small>Inventory Value</small><strong>₱<?= number_format($value,2) ?></strong></div></div>
</div>
<div class="grid2">
<section class="card"><h2>Low Stock</h2><div class="table-scroll"><table><tr><th>Product</th><th>Stock</th><th>Status</th></tr>
<?php foreach($low as $p): ?><tr><td><?= htmlspecialchars($p["product_name"]) ?></td><td><?= $p["quantity"] ?></td><td><span class="badge warning">Low</span></td></tr><?php endforeach; ?>
<?php if(!$low): ?><tr><td colspan="3" class="muted">No low-stock products.</td></tr><?php endif; ?></table></div></section>
<section class="card"><h2>Recent Transactions</h2><div class="table-scroll"><table><tr><th>Product</th><th>Type</th><th>Qty</th><th>Date</th></tr>
<?php foreach($recent as $t): ?><tr><td><?= htmlspecialchars($t["product_name"]) ?></td><td><span class="badge <?= $t["type"]==="Stock In"?"success":"danger" ?>"><?= htmlspecialchars($t["type"]) ?></span></td><td><?= $t["quantity"] ?></td><td><?= htmlspecialchars($t["created_at"]) ?></td></tr><?php endforeach; ?></table></div></section>
</div>
<?php require "includes/footer.php"; ?>