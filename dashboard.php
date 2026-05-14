<?php
require_once 'config.php';
require_once 'RealEstateDatabase.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>

<html>
<head><title>Dashboard</title></head>
<body>

<h2>Dashboard</h2>

<div class="card">
    <p><strong>Welcome:</strong> <?= htmlspecialchars($user['user_name']) ?></p>
    <p><strong>Role:</strong> <?= htmlspecialchars($user['user_type']) ?></p>
</div>

<?php if ($user['user_type'] === 'agent'): ?>

<div class="card">
    <h3>Agent Actions</h3>
    <a href="add_property.php">Add Property</a>
</div>

<?php endif; ?>

<?php if (in_array($user['user_type'], ['buyer', 'renter'])): ?>


<div class="card">
    <h3>Buyer/Renter Actions</h3>
    <a href="properties.php">Browse Properties</a>
</div>

<?php endif; ?>

<div class="card">
    <h3>Common Actions</h3>
    <a href="properties.php">Browse Properties</a> |
    <a href="logout.php">Logout</a>
</div>

</body>
</html>