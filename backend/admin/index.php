<?php
// Dashboard - total counts dikhao
require 'header.php';

// Har table ka total count nikalo
$counts = [];
foreach (['products', 'orders', 'users', 'messages'] as $table) {
    $counts[$table] = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
}
$pending = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
?>
<h2 class="mb-4">Dashboard</h2>
<p>Welcome, <?php echo e($_SESSION['admin_name']); ?>!</p>
<div class="row g-3">
  <div class="col-6 col-md-3"><div class="card text-center p-3"><h3><?php echo $counts['products']; ?></h3><p class="mb-0">Products</p></div></div>
  <div class="col-6 col-md-3"><div class="card text-center p-3"><h3><?php echo $counts['orders']; ?></h3><p class="mb-0">Orders (<?php echo $pending; ?> pending)</p></div></div>
  <div class="col-6 col-md-3"><div class="card text-center p-3"><h3><?php echo $counts['users']; ?></h3><p class="mb-0">Users</p></div></div>
  <div class="col-6 col-md-3"><div class="card text-center p-3"><h3><?php echo $counts['messages']; ?></h3><p class="mb-0">Messages</p></div></div>
</div>
<?php require 'footer.php'; ?>
