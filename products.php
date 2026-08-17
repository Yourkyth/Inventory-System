<?php
require "config/database.php"; $pageTitle="Products";
if(isset($_POST["save"])){
    $id=(int)($_POST["id"]??0); $name=trim($_POST["product_name"]); $sku=trim($_POST["sku"]); $cat=(int)$_POST["category_id"]; $sup=(int)$_POST["supplier_id"]; $buy=(float)$_POST["purchase_price"]; $sell=(float)$_POST["selling_price"]; $qty=(int)$_POST["quantity"]; $low=(int)$_POST["low_stock"];
    if($id){$s=$pdo->prepare("UPDATE products SET product_name=?,sku=?,category_id=?,supplier_id=?,purchase_price=?,selling_price=?,quantity=?,low_stock=? WHERE id=?");$s->execute([$name,$sku,$cat,$sup,$buy,$sell,$qty,$low,$id]);}
    else{$s=$pdo->prepare("INSERT INTO products(product_name,sku,category_id,supplier_id,purchase_price,selling_price,quantity,low_stock) VALUES(?,?,?,?,?,?,?,?)");$s->execute([$name,$sku,$cat,$sup,$buy,$sell,$qty,$low]);}
    header("Location: products.php");exit;
}
if(isset($_GET["delete"])){ $s=$pdo->prepare("DELETE FROM products WHERE id=?");$s->execute([(int)$_GET["delete"]]);header("Location: products.php");exit; }
$edit=null;if(isset($_GET["edit"])){$s=$pdo->prepare("SELECT * FROM products WHERE id=?");$s->execute([(int)$_GET["edit"]]);$edit=$s->fetch();}
$cats=$pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();$sups=$pdo->query("SELECT * FROM suppliers ORDER BY name")->fetchAll();
$products=$pdo->query("SELECT p.*,c.name category,s.name supplier FROM products p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN suppliers s ON s.id=p.supplier_id ORDER BY p.id DESC")->fetchAll();
require "includes/header.php";
?>
<div class="card form-card"><h2><?= $edit?"Edit Product":"Add Product" ?></h2><form method="post" class="form-grid"><input type="hidden" name="id" value="<?= $edit["id"]??0 ?>">
<label>Product Name<input name="product_name" value="<?= htmlspecialchars($edit["product_name"]??"") ?>" required></label>
<label>SKU<input name="sku" value="<?= htmlspecialchars($edit["sku"]??"") ?>" required></label>
<label>Category<select name="category_id" required><?php foreach($cats as $c): ?><option value="<?= $c["id"] ?>" <?= (($edit["category_id"]??0)==$c["id"])?"selected":"" ?>><?= htmlspecialchars($c["name"]) ?></option><?php endforeach; ?></select></label>
<label>Supplier<select name="supplier_id"><option value="0">None</option><?php foreach($sups as $s): ?><option value="<?= $s["id"] ?>" <?= (($edit["supplier_id"]??0)==$s["id"])?"selected":"" ?>><?= htmlspecialchars($s["name"]) ?></option><?php endforeach; ?></select></label>
<label>Purchase Price<input type="number" step="0.01" name="purchase_price" value="<?= $edit["purchase_price"]??0 ?>" required></label>
<label>Selling Price<input type="number" step="0.01" name="selling_price" value="<?= $edit["selling_price"]??0 ?>" required></label>
<label>Quantity<input type="number" name="quantity" min="0" value="<?= $edit["quantity"]??0 ?>" required></label>
<label>Low Stock Level<input type="number" name="low_stock" min="0" value="<?= $edit["low_stock"]??10 ?>" required></label>
<div><button class="btn primary" name="save">Save Product</button><?php if($edit): ?> <a class="btn" href="products.php">Cancel</a><?php endif; ?></div></form></div>
<section class="card"><h2>Product List</h2><input class="search" placeholder="Search..." onkeyup="filterTable(this,'productsTable')"><div class="table-scroll"><table id="productsTable"><tr><th>Name</th><th>SKU</th><th>Category</th><th>Supplier</th><th>Buy</th><th>Sell</th><th>Stock</th><th>Status</th><th>Actions</th></tr>
<?php foreach($products as $p): ?><tr><td><?= htmlspecialchars($p["product_name"]) ?></td><td><?= htmlspecialchars($p["sku"]) ?></td><td><?= htmlspecialchars($p["category"]??"-") ?></td><td><?= htmlspecialchars($p["supplier"]??"-") ?></td><td>₱<?= number_format($p["purchase_price"],2) ?></td><td>₱<?= number_format($p["selling_price"],2) ?></td><td><?= $p["quantity"] ?></td><td><span class="badge <?= $p["quantity"]==0?"danger":($p["quantity"]<=$p["low_stock"]?"warning":"success") ?>"><?= $p["quantity"]==0?"Out":($p["quantity"]<=$p["low_stock"]?"Low":"In Stock") ?></span></td><td><a class="link" href="?edit=<?= $p["id"] ?>">Edit</a> <a class="link danger-text" data-confirm href="?delete=<?= $p["id"] ?>">Delete</a></td></tr><?php endforeach; ?></table></div></section>
<?php require "includes/footer.php"; ?>