<?php
session_start();
require_once "db.php";
if (empty($_SESSION["user_id"])) { header("Location: login.php"); exit; }

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title  = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $year   = intval($_POST["year"] ?? 0);
    $isbn   = trim($_POST["isbn"] ?? "");

    if ($title && $author && $year) {
        $stmt = $conn->prepare("INSERT INTO books(title,author,isbn,year) VALUES (?,?,?,?)");
        $stmt->bind_param("sssi", $title, $author, $isbn, $year);
        $ok = $stmt->execute();
        $msg = $ok ? "✅ Book added." : ("❌ Error: " . $stmt->error);
        $stmt->close();
    } else {
        $msg = "Please fill all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Book</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>
<body>
  <div class="card form-card">
    <h2>Add a New Book</h2>
    <?php if (!empty($msg)): ?><p class="message"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

    <form method="post" action="add_book.php" class="form">
      <label>Title *</label>
      <input type="text" name="title" required />
      <label>Author *</label>
      <input type="text" name="author" required />
      <label>ISBN (optional)</label>
      <input type="text" name="isbn" />
      <label>Year *</label>
      <input type="number" name="year" min="1500" max="2100" required />
      <button type="submit" class="btn">Add Book</button>
    </form>

    <p class="muted"><a href="dashboard.php">← Back to Dashboard</a></p>
  </div>
</body>
</html>
