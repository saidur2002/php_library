<?php
session_start();
require_once "db.php";

// Simple in-page logout handler (no extra file needed)
if (($_POST["action"] ?? "") === "logout") {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

if (empty($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>
<body>
  <header class="topbar">
    <h1>Dashboard</h1>
    <nav>
      <a href="view_book.php">Books</a>
      <a href="add_book.php">Add Book</a>
      <a href="issue_book.php">Issue Book</a>
      <a href="return_book.php">Return Book</a>
      <form action="dashboard.php" method="post" class="inline">
        <input type="hidden" name="action" value="logout" />
        <button type="submit" class="linklike">Logout</button>
      </form>
    </nav>
  </header>

  <main class="container">
    <div class="card">
      <h2>Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?> 👋</h2>
      <p>Use the navigation above to manage your library.</p>
    </div>
  </main>
</body>
</html>
