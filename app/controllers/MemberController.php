<?php
require_once __DIR__ . '/../models/MemberModel.php';

class MemberController
{
    private MemberModel $members;

    public function __construct(PDO $db)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $this->members = new MemberModel($db);
    }

    public function create(): void
    {
        // $this->requireStaff();   // TODO: bật dòng này khi Login (LMS-8) đã vào develop

        $message = isset($_GET['success']) ? 'Đăng ký hội viên thành công' : '';
        $old = ['full_name' => '', 'email' => '', 'phone' => '', 'address' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old['full_name'] = trim($_POST['full_name'] ?? '');
            $old['email']     = trim($_POST['email'] ?? '');
            $old['phone']     = trim($_POST['phone'] ?? '');
            $old['address']   = trim($_POST['address'] ?? '');
            $password         = $_POST['password'] ?? '';

            if ($old['full_name'] === '' || $old['email'] === '' || $password === '') {
                $message = 'Vui lòng nhập họ tên, email và mật khẩu';
            } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
                $message = 'Email không hợp lệ';
            } elseif (strlen($password) < 6) {
                $message = 'Mật khẩu phải có ít nhất 6 ký tự';
            } elseif ($this->members->emailExists($old['email'])) {
                $message = 'Email này đã được đăng ký';
            } else {
                $this->members->create($old['full_name'], $old['email'], $old['phone'], $old['address'], $password);
                header('Location: index.php?action=member-create&success=1');
                exit;
            }
        }

        require __DIR__ . '/../views/members/create.php';
    }

    private function requireStaff(): void
    {
        $role = $_SESSION['role'] ?? '';
        if (!in_array($role, ['STAFF', 'ADMIN'], true)) {
            header('Location: index.php?action=login');
            exit;
        }
    }
}