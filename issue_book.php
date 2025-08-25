<?php
session_start();
require_once "db.php";
if (empty($_SESSION["user_id"])) { header("Location: login.php"); exit; }

$msg = "";

// Fetch users & books for dropdowns
$users = $conn->query("SELECT id, name, email FROM users ORDER BY name");
$books = $conn->query("SELECT id, title, author FROM books ORDER BY title");

// Handle issue
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = intval($_POST["user_id"] ?? 0);
    $book_id = intval($_POST["book_id"] ?? 0);

    if ($user_id && $book_id) {
        // Ensure book not already issued & not returned
        $chk = $conn->prepare("SELECT id FROM issued_books WHERE book_id=? AND status='Issued' LIMIT 1");
        $chk->bind_param("i", $book_id);
        $chk->execute();
        $chk->store_result();

        if ($chk->num_rows > 0) {
            $msg = "❌ This book is already issued.";
        } else {
            $stmt = $conn->prepare("INSERT INTO issued_books(user_id,book_id) VALUES(?,?)");
            $stmt->bind_param("ii", $user_id, $book_id);
            $ok = $stmt->execute();
            $msg = $ok ? "✅ Book issued successfully." : ("❌ Error: " . $stmt->error);
            $stmt->close();
        }
        $chk->close();
    } else {
        $msg = "Please select both user and book.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Issue Book</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>
<body>
  <div class="card form-card">
    <h2>Issue Book</h2>
    <?php if (!empty($msg)): ?><p class="message"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

    <form method="post" action="issue_book.php" class="form">
      <label>User</label>
      <select name="user_id" required>
        <option value="">-- Select User --</option>
        <?php while ($u = $users->fetch_assoc()): ?>
          <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['email']) ?>)</option>
        <?php endwhile; ?>
      </select>

      <label>Book</label>
      <select name="book_id" required>
        <option value="">-- Select Book --</option>
        <?php while ($b = $books->fetch_assoc()): ?>
          <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title']) ?> — <?= htmlspecialchars($b['author']) ?></option>
        <?php endwhile; ?>
      </select>

      <button type="submit" class="btn">Issue</button>
    </form>

    <p class="muted"><a href="dashboard.php">← Back to Dashboard</a></p>
  </div>
</body>
</html>

