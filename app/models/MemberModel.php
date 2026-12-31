<?php
class MemberModel
{
    public function __construct(private PDO $db)
    {
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        return $stmt->fetchColumn() > 0;
    }

    public function create(string $fullName, string $email, string $phone, string $address, string $password): int
    {
        $sql = "INSERT INTO users (role, full_name, email, phone, address, password) VALUES ('MEMBER', :full_name, :email, :phone, :address, :password)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':full_name' => $fullName,
            ':email' => $email,
            ':phone' => $phone,
            ':address' => $address,
            ':password' => password_hash($password, PASSWORD_DEFAULT)
        ]);
        return (int) $this->db->lastInsertId();
    }
}