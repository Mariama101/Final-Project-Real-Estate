<?php
ob_start();
require_once 'config.php';
require_once 'RealEstateDatabase.php';

// Only agents can access this page
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'agent') {
    header('Location: login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new RealEstateDatabase();

    $title        = trim($_POST['title'] ?? '');
    $propertyType = trim($_POST['propertyType'] ?? '');
    $address      = trim($_POST['address'] ?? '');
    $city         = trim($_POST['city'] ?? '');
    $price        = (float)($_POST['price'] ?? 0);
    $status       = $_POST['status'] ?? 'available';
    $agentId      = (int)$_SESSION['user_id'];

    if ($title && $propertyType && $address && $city && $price > 0) {
        try {
            $db->addProperty($title, $propertyType, $address, $city, $price, $status, $agentId);
            $message = 'Property added successfully.';
        } catch (Throwable $e) {
            $message = 'Error: ' . $e->getMessage();
        }
    } else {
        $message = 'Please complete all required fields.';
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Property</title></head>
<img src="Addproperty.png" alt="Real Estate Agency Portal">

<body>

<h2>Add Property</h2>
<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Title</label><br>
    <input type="text" name="title" required><br><br>

    <label>Property Type</label><br>
    <input type="text" name="propertyType" placeholder="Apartment, House, Condo..." required><br><br>

    <label>Address</label><br>
    <input type="text" name="address" required><br><br>

    <label>City</label><br>
    <input type="text" name="city" required><br><br>

    <label>Price</label><br>
    <input type="number" step="0.01" name="price" required><br><br>

    <label>Status</label><br>
    <select name="status">
        <option value="available">Available</option>
        <option value="sold">Sold</option>
        <option value="rented">Rented</option>
    </select><br><br>

    <button type="submit">Add Property</button>
</form>

<p><a href="dashboard.php">Back to Dashboard</a></p>

</body>
</html>
