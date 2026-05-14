<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'config.php';
require_once 'RealEstateDatabase.php';
$db = new RealEstateDatabase();
$properties = $db->getAllProperties();
?>
<!DOCTYPE html>
<html>
<head><title>Property Listings</title></head>
<img src="Brooklyn.png" alt="Real Estate Agency Portal">
<body>
<h2>Property Listings</h2>
<?php if (!$properties): ?>
<p>No properties found.</p>
<?php endif; ?>
<?php foreach ($properties as $property): ?>
<div>
<h3><?= htmlspecialchars($property['title']) ?></h3>
<p>Type: <?= htmlspecialchars($property['property_type']) ?></p>
<p>Address: <?= htmlspecialchars($property['address']) ?></p>
<p>City: <?= htmlspecialchars($property['city_']) ?></p>
<p>Price: $<?= htmlspecialchars($property['price']) ?></p>
<p>Status: <?= htmlspecialchars($property['status']) ?></p>
<p>Agent: <?= htmlspecialchars($property['agent_name']) ?></p>
<a href="property_details.php?id=<?= (int)$property['property_id'] ?>">View Details</a>
<hr>
</div>
<?php endforeach; ?>
<a href="index.php">Back to Home</a>
</body>
</html>
