<?php
// Users list (password kabhi nahi dikhana)
require 'header.php';
$users = $pdo->query("SELECT id, name, email, is_admin, created_at FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2 class="mb-4">Users (<?php echo count($users); ?>)</h2>
<div class="table-responsive">
<table class="table table-striped">
  <tr><th>ID</th><th>Naam</th><th>Email</th><th>Role</th><th>Joined</th></tr>
  <?php foreach ($users as $u): ?>
  <tr>
    <td><?php echo $u['id']; ?></td>
    <td><?php echo e($u['name']); ?></td>
    <td><?php echo e($u['email']); ?></td>
    <td><?php echo $u['is_admin'] ? 'Admin' : 'Customer'; ?></td>
    <td><?php echo e($u['created_at']); ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php require 'footer.php'; ?>
