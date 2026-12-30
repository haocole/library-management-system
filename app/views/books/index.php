<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">

    <!-- Menu bên trái -->
    <aside class="sidebar">
        <div class="logo">
            <span class="logo-icon">▤</span>
            <div><strong>The Library</strong><small>Staff Workspace</small></div>
        </div>
        <a href="#">▦ Dashboard</a>
        <a href="index.php?action=book-list" class="active">▤ Book Management</a>
        <a href="#">☺ Member Management</a>
        <a href="#">⇄ Borrow &amp; Return</a>
        <a href="#">⛨ Account &amp; Security</a>
    </aside>

    <!-- Nội dung bên phải -->
    <main class="content">
        <header class="topbar">
            <h1>Book List</h1>
            <a class="btn btn-save" href="index.php?action=book-create">Add New Book</a>
        </header>

        <div class="card">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>ISBN</th>
                </tr>
                <?php foreach ($books as $book) { ?>
                <tr>
                    <td><?php echo $book["book_id"]; ?></td>
                    <td><?php echo htmlspecialchars($book["title"]); ?></td>
                    <td><?php echo htmlspecialchars($book["author"]); ?></td>
                    <td><?php echo htmlspecialchars($book["category_name"]); ?></td>
                    <td><?php echo $book["publish_year"]; ?></td>
                    <td><?php echo htmlspecialchars($book["isbn"] ?? ""); ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </main>
</div>
</body>
</html>