<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'config.php';
require_once 'RealEstateDatabase.php';
$db = new RealEstateDatabase();

$propertyId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$property   = $db->getPropertyById($propertyId);
?>

<!DOCTYPE html>

<html>
<head><title>Property Details</title></head>
<body>

<h2>Property Details</h2>

<?php if (!$property): ?>

 
<p>Property not found.</p>


<?php else: ?>

<div class="card">
    <h3><?= htmlspecialchars($property['title']) ?></h3>
    <img src="Brooklyn.png" alt="Real Estate Agency Portal">
    <p><strong>Type:</strong> <?= htmlspecialchars($property['property_type']) ?></p>
    <p><strong>Address:</strong> <?= htmlspecialchars($property['address']) ?></p>
    <p><strong>City:</strong> <?= htmlspecialchars($property['city_']) ?></p>
    <p><strong>Price:</strong> $<?= htmlspecialchars($property['price']) ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars($property['status']) ?></p>
    <p><strong>Agent:</strong> <?= htmlspecialchars($property['agent_name']) ?></p>
</div>

<?php if (isset($_SESSION['user_type']) && in_array($_SESSION['user_type'], ['buyer', 'renter'])): ?>
    <a href="submit_inquiry.php?propertyId=<?= (int)$property['property_id'] ?>">Submit Inquiry</a>
<?php endif; ?>


<?php endif; ?>

<p><a href="properties.php">Back to Listings</a></p>

</body>
</html>