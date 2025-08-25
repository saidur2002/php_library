<?php
session_start();
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pass  = trim($_POST["password"] ?? "");
    $role  = trim($_POST["role"] ?? "student");

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $pass) {
        // Check duplicate email
        $chk = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
        $chk->bind_param("s", $email);
        $chk->execute();
        $chk->store_result();

        if ($chk->num_rows > 0) {
            $message = "Email already registered.";
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users(name,email,password,role) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss", $name, $email, $hash, $role);
            if ($stmt->execute()) {
                $message = "Signup successful. You can now log in.";
            } else {
                $message = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $chk->close();
    } else {
        $message = "Please provide valid name, email and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Sign Up</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>
<body>
  <div class="card form-card">
    <h2>Create account</h2>
    <?php if (!empty($message)): ?><p class="message"><?= htmlspecialchars($message) ?></p><?php endif; ?>

    <form method="post" action="signup.php" class="form">
      <label>Full Name</label>
      <input type="text" name="name" required />
      <label>Email</label>
      <input type="email" name="email" required />
      <label>Password</label>
      <input type="password" name="password" required />
      <label>Role</label>
      <select name="role" required>
        <option value="student">Student</option>
        <option value="faculty">Faculty</option>
        <option value="librarian">Librarian</option>
        <option value="admin">Admin</option>
      </select>
      <button type="submit" class="btn">Sign Up</button>
    </form>

    <p class="muted">Already have an account? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
