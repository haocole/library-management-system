<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in to The Library</title>
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --bg-page: #eef4ef;
            --bg-surface: #ffffff;
            --text-main: #18221d;
            --text-muted: #5d6962;
            --border-color: #dce3dd;
            --accent: #083326;
            --accent-hover: #0e4a38;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--bg-page);
            color: var(--text-main);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
        }

        .topbar {
            height: 58px;
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            color: var(--text-main);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 16px;
            font-weight: 700;
        }

        .brand svg {
            width: 18px;
            height: 18px;
            stroke: var(--accent);
            fill: none;
            stroke-width: 1.8;
        }

        .btn-browse {
            display: inline-flex;
            align-items: center;
            height: 32px;
            padding: 0 13px;
            border-radius: 5px;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-browse:hover { background: var(--accent-hover); }

        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 16px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 34px 32px 32px;
            box-shadow: 0 6px 24px rgba(15, 35, 25, 0.04);
        }

        .login-card h1 {
            margin: 0 0 6px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 22px;
            font-weight: 700;
        }

        .subtitle {
            margin: 0 0 22px;
            font-size: 12.5px;
            line-height: 1.5;
            color: var(--text-muted);
        }

        .error-msg {
            margin: 0 0 12px;
            color: #9b1c1c;
            font-size: 12px;
            font-weight: 600;
        }

        .field { margin-bottom: 15px; }

        .field label {
            display: block;
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .field input {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #cfd7d0;
            border-radius: 5px;
            font-size: 13.5px;
            outline: none;
        }

        .field input::placeholder { color: #9ba59f; }

        .field input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(8, 51, 38, 0.1);
        }

        .btn-submit {
            width: 100%;
            height: 40px;
            margin-top: 6px;
            border: none;
            border-radius: 5px;
            background: var(--accent);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-submit:hover { background: var(--accent-hover); }

        .footer {
            background: var(--bg-surface);
            border-top: 1px solid var(--border-color);
            padding: 12px 28px;
            font-size: 11px;
            color: #7c8780;
        }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php?action=login">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 6.5c-2.2-1.6-5.2-2-8-1.5v13c2.8-.5 5.8-.1 8 1.5m0-13c2.2-1.6 5.2-2 8-1.5v13c-2.8-.5-5.8-.1-8 1.5m0-13v13"/>
            </svg>
            <span>The Library</span>
        </a>
        <a class="btn-browse" href="index.php?action=books">Browse Books</a>
    </header>

    <main class="main">
        <section class="login-card">
            <h1>Sign in to The Library</h1>
            <p class="subtitle">Use your library account to access the services available to your role.</p>

            <form method="POST" action="index.php?action=login">
                <div class="field">
                    <label for="username">Email address</label>
                    <input type="email" id="username" name="username"
                           value="<?= htmlspecialchars($username ?? '') ?>"
                           placeholder="name@example.com" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="••••••••" required>
                </div>

                <?php if (!empty($error)): ?>
                    <p class="error-msg" role="alert"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <button type="submit" class="btn-submit">Sign In</button>
            </form>
        </section>
    </main>

    <footer class="footer">
        &copy; 2026 The Library &middot; Public &amp; Academic Circulation System
    </footer>
</body>
</html>