<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'config.php';

require_once 'RealEstateDatabase.php';



$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new RealEstateDatabase();

    $userName    = trim($_POST['user_name'] ?? '');
    $contactInfo = trim($_POST['contact_info'] ?? '');
    $password    = $_POST['password'] ?? '';
    $userType    = $_POST['user_type'] ?? '';

    if ($userName && $contactInfo && $password && $userType) {
        // Hash the password securely
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $db->addUser($userName, $contactInfo, $passwordHash, $userType);
            $message = 'Registration successful. You may now log in.';
        } catch (Throwable $e) {
            $message = 'Error: ' . $e->getMessage();
        }
    } else {
        $message = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
<img src="register.png" alt="Real Estate Agency Portal">
<h2>Register</h2>
<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Username</label><br>
    <input type="text" name="user_name" required><br><br>

    <label>Contact Info</label><br>
    <input type="text" name="contact_info" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <label>User Type</label><br>
    <select name="user_type" required>
        <option value="">Select role</option>
        <option value="agent">Agent</option>
        <option value="buyer">Buyer</option>
        <option value="renter">Renter</option>
    </select><br><br>

    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login here</a></p>

</body>
</html>
