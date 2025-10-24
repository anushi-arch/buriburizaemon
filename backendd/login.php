<?php
// login.php
session_start();
include('includes/connect.php');

// Show errors during development
ini_set('display_errors', 1);
error_reporting(E_ALL);

$errors = [];
$success = "";

// If redirected from registration
if (isset($_SESSION['success_msg'])) {
    $success = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = "Please enter both email and password.";
    } else {
        // Check user in database
        $sql = "SELECT id, username, password FROM users WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Verify password
            if (password_verify($password, $row['password'])) {
                // Successful login
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];

                header("Location: dashboard.php");
                exit;
            } else {
                $errors[] = "Invalid password.";
            }
        } else {
            $errors[] = "No account found with that email.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - NASA Project</title>
  <style>
    body { background:#000; color:#00FFFF; font-family: Arial, sans-serif; text-align:center; }
    form { margin:50px auto; width:320px; background:#111; padding:20px; border-radius:8px; }
    input { width:100%; padding:8px; margin:8px 0; }
    button { padding:10px 20px; cursor:pointer; }
    .error { color:#ff6b6b; }
    .success { color:#7fff7f; }
  </style>
</head>
<body>
  <h2>Login</h2>

  <?php if ($success): ?>
    <div class="success"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="error">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?php echo htmlspecialchars($e); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" autocomplete="off">
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>

  <p><a href="register.php" style="color:#00FFFF;">Create new account</a></p>
  <p><a href="forgot_password.php" style="color:#00FFFF;">Forgot Password?</a></p>
</body>
</html>
