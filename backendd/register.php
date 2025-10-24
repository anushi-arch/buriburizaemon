<?php
session_start();
include('includes/connect.php');

// Show errors during development (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // 1. Collect & validate form input 
  $username = trim($_POST['username'] ?? '');
  $email    = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $password2 = $_POST['password2'] ?? '';

  if ($username === '') {
    $errors[] = "Username is required.";
  }
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "A valid email is required.";
  }
  if (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters.";
  }

  // If no validation errors, proceed
  if (empty($errors)) {
    // 2. Check if username OR email already exists
    $sql = "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
      $errors[] = "Username or email already taken.";
    } else {
      // 3. Insert new user with hashed password
      $hashed = password_hash($password, PASSWORD_DEFAULT);
      $insertSql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
      $insertStmt = mysqli_prepare($conn, $insertSql);
      mysqli_stmt_bind_param($insertStmt, "sss", $username, $email, $hashed);

      if (mysqli_stmt_execute($insertStmt)) {
        // Registration success — you may redirect to login page
        $_SESSION['success_msg'] = "Registration successful. Please login.";
        header("Location: login.php");
        exit;
      } else {
        $errors[] = "Database error: " . mysqli_error($conn);
      }
      mysqli_stmt_close($insertStmt);
    }
    mysqli_stmt_close($stmt);
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Register - NASA Project</title>
  <style>
    body {
      background: #000;
      color: #00FFFF;
      font-family: Arial, sans-serif;
      text-align: center;
    }

    form {
      margin: 50px auto;
      width: 320px;
      background: #111;
      padding: 20px;
      border-radius: 8px;
    }

    input {
      width: 100%;
      padding: 8px;
      margin: 8px 0;
    }

    button {
      padding: 10px 20px;
      cursor: pointer;
    }

    .error {
      color: #ff6b6b;
    }

    .success {
      color: #7fff7f;
    }
  </style>
</head>

<body>
  <h2>Register</h2>

  <?php if (!empty($errors)): ?>
    <div class="error">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?php echo htmlspecialchars($e); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post">
    <input name="username" placeholder="Username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
    <input name="email" type="email" placeholder="Email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit">Register</button>
  </form>

  <p><a href="login.php" style="color:#00FFFF">Already have an account? Login</a></p>
</body>

</html>