<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add New Book</title>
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
        <a href="#" class="active">▤ Book Management</a>
        <a href="#">☺ Member Management</a>
        <a href="#">⇄ Borrow &amp; Return</a>
        <a href="#">⛨ Account &amp; Security</a>
    </aside>

    <!-- Nội dung bên phải -->
    <main class="content">
        <header class="topbar">
            <h1>Add New Book</h1>
            <span>Librarian · Active Session</span>
        </header>

        <div class="card">
            <h2>New Book Details</h2>
            <p class="note">Enter catalog details. Add individually tracked copies after saving.</p>

            <?php if ($message != "") { ?>
                <p class="message"><?php echo $message; ?></p>
            <?php } ?>

            <form method="POST" action="index.php?action=book-create">
                <input type="hidden" name="is_active" value="1">

                <div class="grid">
                    <label class="full">Book Title *
                        <input type="text" name="title" maxlength="200" placeholder="Type the book title" required>
                    </label>

                    <label>ISBN (optional)
                        <input type="text" name="isbn" maxlength="20" placeholder="9781449373320">
                    </label>
                    <label>Author *
                        <input type="text" name="author" maxlength="100" placeholder="e.g., Martin Kleppmann" required>
                    </label>

                    <label>Category *
                        <select name="category_id" required>
                            <option value="">Select category</option>
                            <?php foreach ($categories as $row) { ?>
                                <option value="<?php echo $row['category_id']; ?>">
                                    <?php echo htmlspecialchars($row['category_name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </label>
                    <label>Publisher
                        <input type="text" name="publisher" maxlength="100" placeholder="e.g., O'Reilly Media">
                    </label>

                    <label>Publication Year
                        <input type="number" name="publish_year" placeholder="2024">
                    </label>
                    <label>Description
                        <input type="text" name="description" placeholder="Enter a short description">
                    </label>
                </div>

                <div class="actions">
                    <a class="btn" href="index.php?action=book-create">Cancel</a>
                    <button class="btn btn-save" type="submit">Save New Book</button>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>