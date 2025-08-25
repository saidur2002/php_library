<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Library Management System</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>
<body>
  <header class="topbar">
    <h1>📚 Library Management System</h1>
    <nav>
      <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="dashboard.php">Dashboard</a>
        <form action="dashboard.php" method="post" class="inline">
          <input type="hidden" name="action" value="logout" />
          <button type="submit" class="linklike">Logout</button>
        </form>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="signup.php">Sign Up</a>
      <?php endif; ?>
      <a href="view_book.php">Books</a>
    </nav>
  </header>

  <main class="hero">
    <h2>Welcome<?= !empty($_SESSION['user_name']) ? ", " . htmlspecialchars($_SESSION['user_name']) : "" ?>!</h2>
    <p>Manage books, issue & return records with a clean, simple interface.</p>
    <div class="cta">
      <?php if (empty($_SESSION['user_id'])): ?>
        <a class="btn" href="login.php">Get Started</a>
        <a class="btn-outline" href="signup.php">Create an account</a>
      <?php else: ?>
        <a class="btn" href="dashboard.php">Go to Dashboard</a>
      <?php endif; ?>
    </div>
  </main>

  <footer class="footer">© <?= date('Y'); ?> Library</footer>
</body>
</html>
