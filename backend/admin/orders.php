<?php
// Orders - list, detail, status change
require 'header.php';

$message = '';

// --- Status change ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    $allowed = ['pending', 'confirmed', 'delivered', 'cancelled'];
    if (in_array($status, $allowed)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        $message = 'Order status badal gaya: ' . $status;
    }
}

// --- Ek order ki detail ---
$detail = null;
$items = [];
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([(int) $_GET['id']]);
    $detail = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($detail) {
        $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$detail['id']]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2 class="mb-4">Orders (<?php echo count($orders); ?>)</h2>
<?php if ($message): ?><div class="alert alert-success"><?php echo e($message); ?></div><?php endif; ?>

<?php if ($detail): ?>
<!-- Order detail -->
<div class="card p-3 mb-4">
  <h5>Order #<?php echo $detail['id']; ?> - <?php echo e($detail['status']); ?></h5>
  <p class="mb-1"><b>Customer:</b> <?php echo e($detail['customer_name']); ?> | <?php echo e($detail['phone']); ?></p>
  <p class="mb-1"><b>Address:</b> <?php echo e($detail['address']); ?></p>
  <p class="mb-2"><b>Total:</b> Rs. <?php echo number_format($detail['total']); ?> | <?php echo e($detail['created_at']); ?></p>
  <ul>
    <?php foreach ($items as $item): ?>
      <li><?php echo e($item['product_name']); ?> x <?php echo $item['quantity']; ?> = Rs. <?php echo number_format($item['price'] * $item['quantity']); ?></li>
    <?php endforeach; ?>
  </ul>
  <a href="orders.php" class="btn btn-outline-secondary btn-sm">Wapis Orders par</a>
</div>
<?php endif; ?>

<!-- Orders list -->
<div class="table-responsive">
<table class="table table-striped align-middle">
  <tr><th>ID</th><th>Customer</th><th>Phone</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th></tr>
  <?php foreach ($orders as $o): ?>
  <tr>
    <td><?php echo $o['id']; ?></td>
    <td><?php echo e($o['customer_name']); ?></td>
    <td><?php echo e($o['phone']); ?></td>
    <td>Rs. <?php echo number_format($o['total']); ?></td>
    <td><?php echo e($o['status']); ?></td>
    <td><?php echo e($o['created_at']); ?></td>
    <td>
      <a class="btn btn-sm btn-outline-primary" href="orders.php?id=<?php echo $o['id']; ?>">Detail</a>
      <form method="post" class="d-inline">
        <input type="hidden" name="id" value="<?php echo $o['id']; ?>">
        <select name="status" class="form-select form-select-sm d-inline w-auto">
          <?php foreach (['pending', 'confirmed', 'delivered', 'cancelled'] as $s): ?>
            <option value="<?php echo $s; ?>" <?php echo $o['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-sm btn-dark" type="submit">Set</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php if (!$orders): ?><p>Abhi koi order nahi aaya.</p><?php endif; ?>
<?php require 'footer.php'; ?>
