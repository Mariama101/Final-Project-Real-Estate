<?php
require_once 'config.php';
require_once 'RealEstateDatabase.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db       = new RealEstateDatabase();
    $userName = trim($_POST['user_name'] ?? '');
    $password = $_POST['password'] ?? '';

$user = $db->getUserByUsername($userName);

if ($user && password_verify($password, $user['password_hash'])) {
    
 $_SESSION['user']      = $user;
  $_SESSION['user_id']   = $user['user_id'];
 $_SESSION['user_name'] = $user['user_name'];
 $_SESSION['user_type'] = $user['user_type'];
 
if ($user['user_type'] === 'agent') {
header('Location: dashboard.php');
        } 
elseif ($user['user_type'] === 'buyer') {
header('Location: properties.php');
        } 
elseif ($user['user_type'] === 'renter') {
 header('Location: properties.php');
        } 
else {
    header('Location: index.php');
        }

 exit;
    } else
     {
 $message = 'Invalid username or password.';
    }
}
?>

 
<h2 style="color:Deeppink;">Welcome back!</h2>
<h2 style="color:Deeppink;">Login</h2>
<img src="login.png" alt="Real Estate Agency Portal">
<?php if ($message): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Username</label>
    <input type="text" name="user_name" required>


<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Login</button>


</form>

<p>Don't have an account? <a href="register.php">Register here</a></p>
