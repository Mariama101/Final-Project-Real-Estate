<?php
require_once 'config.php';
require_once 'RealEstateDatabase.php';

if (!isset($_SESSION['user_type']) || !in_array($_SESSION['user_type'], ['buyer', 'renter'])) {
    header('Location: login.php');
    exit;
}
$db = new RealEstateDatabase();
$message = '';

$propertyId = isset($_GET['propertyId']) ? (int)$_GET['propertyId'] : (int)($_POST['propertyId'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId      = (int)$_SESSION['user_id'];
    $messageText = trim($_POST['message'] ?? '');

    if ($propertyId > 0 && $messageText !== '') {
        try {
            $db->addInquiry($userId, $propertyId, $messageText);
            $message = 'Inquiry submitted successfully.';
        } catch (Throwable $e) {
            $message = 'Error: ' . $e->getMessage();
        }
    } else {
        $message = 'Please enter a message.';
    }
}
?>
<!DOCTYPE html>

<html>
<head><title>Submit Inquiry</title></head>
<body>

<h2>Submit Inquiry</h2>
<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="propertyId" value="<?= (int)$propertyId ?>">


<label>Message</label><br>
<textarea name="message" rows="6" required></textarea><br><br>

<button type="submit">Send Inquiry</button>


</form>
 <p><a href="properties.php">Back to Properties</a></p>

</body>
</html>