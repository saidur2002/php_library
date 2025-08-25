<?php
session_start();
require_once "db.php";
$books = $conn->query("SELECT id, title, author, isbn, year, created_at FROM books ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>All Books</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>
<body>
  <div class="card">
    <h2>📚 Books</h2>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>#</th><th>Title</th><th>Author</th><th>ISBN</th><th>Year</th><th>Added</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($books && $books->num_rows): $i=1; while($b = $books->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($b["title"]) ?></td>
            <td><?= htmlspecialchars($b["author"]) ?></td>
            <td><?= htmlspecialchars($b["isbn"]) ?></td>
            <td><?= htmlspecialchars($b["year"]) ?></td>
            <td><?= htmlspecialchars($b["created_at"]) ?></td>
          </tr>
        <?php endwhile; else: ?>
          <tr><td colspan="6" class="muted">No books yet.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
    <p class="muted">
      <?php if (!empty($_SESSION["user_id"])): ?><a href="add_book.php">Add a Book</a> · <?php endif; ?>
      <a href="<?= !empty($_SESSION["user_id"]) ? 'dashboard.php' : 'index.php' ?>">Back</a>
    </p>
  </div>
</body>
</html>
