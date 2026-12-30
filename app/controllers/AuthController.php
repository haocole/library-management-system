<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    private UserModel $users;

    public function __construct(PDO $db)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $this->users = new UserModel($db);
    }

    public function showLoginForm(?string $error = null, string $username = ''): void
    {
        require __DIR__ . '/../../Views/auth/login.php';
    }

    public function login(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->users->findByEmail($username);

        if (!$user || !password_verify($password, $user['password']) || $user['status'] !== 'ACTIVE') {
            $this->showLoginForm("We couldn't sign you in with those details.", $username);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        header('Location: index.php?action=dashboard');
        exit;
    }

    public function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function showDashboard(): void
    {
        $name = htmlspecialchars($_SESSION['username']);

        echo '<meta charset="UTF-8">';
        switch ($_SESSION['role']) {
            case 'ADMIN':
                echo "Trang quản trị - Xin chào $name";
                break;
            case 'STAFF':
                echo "Trang nhân viên - Xin chào $name";
                break;
            default:
                echo "Trang thành viên - Xin chào $name";
        }
    }
}