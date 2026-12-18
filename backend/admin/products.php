<?php
// Products - list, add, edit, delete
require 'header.php';

$message = '';

// --- Delete ---
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([(int) $_GET['delete']]);
    $message = 'Product delete ho gaya.';
}

// --- Add / Edit form submit ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = (int) ($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    $detail_page = trim($_POST['detail_page'] ?? '');

    if ($name !== '' && $price > 0) {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, price=?, image=?, detail_page=? WHERE id=?");
            $stmt->execute([$name, $category, $price, $image, $detail_page, $id]);
            $message = 'Product update ho gaya.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (name, category, price, image, detail_page) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $category, $price, $image, $detail_page]);
            $message = 'Naya product add ho gaya.';
        }
    } else {
        $message = 'Naam aur sahi price lazmi hai.';
    }
}

// --- Edit ke liye purana product lao ---
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2 class="mb-4">Products (<?php echo count($products); ?>)</h2>
<?php if ($message): ?><div class="alert alert-success"><?php echo e($message); ?></div><?php endif; ?>

<!-- Add / Edit form -->
<form method="post" class="card p-3 mb-4">
  <h5><?php echo $edit ? 'Product Edit Karo' : 'Naya Product Add Karo'; ?></h5>
  <input type="hidden" name="id" value="<?php echo e($edit['id'] ?? ''); ?>">
  <div class="row g-2">
    <div class="col-md-4"><input name="name" class="form-control" placeholder="Product naam" required value="<?php echo e($edit['name'] ?? ''); ?>"></div>
    <div class="col-md-2"><input name="category" class="form-control" placeholder="Category" value="<?php echo e($edit['category'] ?? ''); ?>"></div>
    <div class="col-md-2"><input name="price" type="number" class="form-control" placeholder="Price (Rs.)" required value="<?php echo e($edit['price'] ?? ''); ?>"></div>
    <div class="col-md-2"><input name="image" class="form-control" placeholder="Image path" value="<?php echo e($edit['image'] ?? ''); ?>"></div>
    <div class="col-md-2"><input name="detail_page" class="form-control" placeholder="Detail page" value="<?php echo e($edit['detail_page'] ?? ''); ?>"></div>
  </div>
  <div class="mt-3">
    <button class="btn btn-dark" type="submit"><?php echo $edit ? 'Update Karo' : 'Add Karo'; ?></button>
    <?php if ($edit): ?><a class="btn btn-outline-secondary" href="products.php">Cancel</a><?php endif; ?>
  </div>
</form>

<!-- Products list -->
<div class="table-responsive">
<table class="table table-striped align-middle">
  <tr><th>ID</th><th>Naam</th><th>Category</th><th>Price</th><th>Action</th></tr>
  <?php foreach ($products as $p): ?>
  <tr>
    <td><?php echo $p['id']; ?></td>
    <td><?php echo e($p['name']); ?></td>
    <td><?php echo e($p['category']); ?></td>
    <td>Rs. <?php echo number_format($p['price']); ?></td>
    <td>
      <a class="btn btn-sm btn-outline-primary" href="products.php?edit=<?php echo $p['id']; ?>">Edit</a>
      <a class="btn btn-sm btn-outline-danger" href="products.php?delete=<?php echo $p['id']; ?>"
         onclick="return confirm('Pakka delete karna hai?')">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php require 'footer.php'; ?>
