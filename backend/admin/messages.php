<?php
// Messages - contact / feedback list aur delete
require 'header.php';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([(int) $_GET['delete']]);
    echo '<div class="alert alert-success">Message delete ho gaya.</div>';
}

$messages = $pdo->query("SELECT * FROM messages ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2 class="mb-4">Messages (<?php echo count($messages); ?>)</h2>
<div class="table-responsive">
<table class="table table-striped align-middle">
  <tr><th>ID</th><th>Naam</th><th>Email</th><th>Type</th><th>Message</th><th>Date</th><th>Action</th></tr>
  <?php foreach ($messages as $m): ?>
  <tr>
    <td><?php echo $m['id']; ?></td>
    <td><?php echo e($m['name']); ?></td>
    <td><?php echo e($m['email']); ?></td>
    <td><?php echo e($m['type']); ?></td>
    <td><?php echo e($m['message']); ?></td>
    <td><?php echo e($m['created_at']); ?></td>
    <td><a class="btn btn-sm btn-outline-danger" href="messages.php?delete=<?php echo $m['id']; ?>"
           onclick="return confirm('Pakka delete karna hai?')">Delete</a></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php if (!$messages): ?><p>Abhi koi message nahi aaya.</p><?php endif; ?>
<?php require 'footer.php'; ?>
