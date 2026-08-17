<?php
require "config/database.php";$pageTitle="Reports";
$sales=$pdo->query("SELECT COALESCE(SUM(quantity*unit_price),0) FROM transactions WHERE type='Stock Out'")->fetchColumn();
$purchases=$pdo->query("SELECT COALESCE(SUM(quantity*unit_price),0) FROM transactions WHERE type='Stock In'")->fetchColumn();
$profit=$sales-$purchases;
$top=$pdo->query("SELECT p.product_name,SUM(t.quantity) qty FROM transactions t JOIN products p ON p.id=t.product_id WHERE t.type='Stock Out' GROUP BY t.product_id ORDER BY qty DESC LIMIT 10")->fetchAll();
require "includes/header.php";?>
<div class="stats"><div class="stat"><span>💰</span><div><small>Total Sales</small><strong>₱<?=number_format($sales,2)?></strong></div></div><div class="stat"><span>🛒</span><div><small>Total Purchases</small><strong>₱<?=number_format($purchases,2)?></strong></div></div><div class="stat"><span>📈</span><div><small>Difference</small><strong>₱<?=number_format($profit,2)?></strong></div></div></div>
<section class="card"><h2>Best-Selling Products</h2><table><tr><th>Product</th><th>Units Sold</th></tr><?php foreach($top as $r):?><tr><td><?=htmlspecialchars($r["product_name"])?></td><td><?=$r["qty"]?></td></tr><?php endforeach;?></table></section>
<?php require "includes/footer.php";?>