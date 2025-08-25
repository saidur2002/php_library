<?php
session_start();
require_once "db.php";
if (empty($_SESSION["user_id"])) { header("Location: login.php"); exit; }

$msg = "";

// List currently issued (not returned) books with joins for nice labels
$sql = "SELECT ib.id AS issue_id, u.name AS user_name, b.title AS book_title, ib.issue_date
        FROM issued_books ib
        JOIN users u ON u.id = ib.user_id
        JOIN books b ON b.id = ib.book_id
        WHERE ib.status='Issued'";
$issued = $conn->query($sql);

// Handle return
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $issue_id = intval($_POST["issue_id"] ?? 0);
    if ($issue_id) {
        $stmt = $conn->prepare("UPDATE issued_books SET status='Returned', return_date=CURDATE() WHERE id=? AND status='Issued'");
        $stmt->bind_param("i", $issue_id);
        $ok = $stmt->execute();
        $msg = $ok && $stmt->affected_rows ? "✅ Book marked as returned." : "❌ Invalid selection or already returned.";
        $stmt->close();
        // refresh list
        $issued = $conn->query($sql);
    } else {
        $msg = "Please select an issued record.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Return Book</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>
<body>
  <div class="card form-card">
    <h2>Return Book</h2>
    <?php if (!empty($msg)): ?><p class="message"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

    <form method="post" action="return_book.php" class="form">
      <label>Issued Record</label>
      <select name="issue_id" required>
        <option value="">-- Select Issued Book --</option>
        <?php if ($issued && $issued->num_rows): while ($row = $issued->fetch_assoc()): ?>
          <option value="<?= $row['issue_id'] ?>">
            #<?= $row['issue_id'] ?> — <?= htmlspecialchars($row['book_title']) ?> → <?= htmlspecialchars($row['user_name']) ?> (<?= $row['issue_date'] ?>)
          </option>
        <?php endwhile; endif; ?>
      </select>
      <button type="submit" class="btn">Mark as Returned</button>
    </form>

    <p class="muted"><a href="dashboard.php">← Back to Dashboard</a></p>
  </div>
</body>
</html>
