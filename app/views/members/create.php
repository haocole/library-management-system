<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Member</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">

    <aside class="sidebar">
        <div class="logo">
            <div><strong>The Library</strong><small>Staff Workspace</small></div>
        </div>
        <a href="#">Dashboard</a>
        <a href="index.php?action=book-create">Book Management</a>
        <a href="index.php?action=member-create" class="active">Member Management</a>
    </aside>

    <main class="content">
        <header class="topbar">
            <h1>Register Member</h1>
        </header>

        <div class="card">
            <h2>New Member Details</h2>

            <?php if ($message != "") { ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php } ?>

            <form method="POST" action="index.php?action=member-create">
                <div class="grid">
                    <label>Full Name *
                        <input type="text" name="full_name" maxlength="100" required
                               value="<?php echo htmlspecialchars($old['full_name']); ?>">
                    </label>

                    <label>Email *
                        <input type="email" name="email" maxlength="100" required
                               value="<?php echo htmlspecialchars($old['email']); ?>">
                    </label>

                    <label>Phone
                        <input type="text" name="phone" maxlength="20"
                               value="<?php echo htmlspecialchars($old['phone']); ?>">
                    </label>

                    <label>Address
                        <input type="text" name="address" maxlength="255"
                               value="<?php echo htmlspecialchars($old['address']); ?>">
                    </label>

                    <label>Password *
                        <input type="password" name="password" minlength="6" required>
                    </label>
                </div>

                <div class="actions">
                    <a class="btn" href="index.php?action=member-create">Cancel</a>
                    <button class="btn btn-save" type="submit">Register Member</button>
                </div>
            </form>
        </div>
    </main>

</div>
</body>
</html>