<?php
require_once __DIR__ . '/UserRepositoryInterface.php';
require_once __DIR__ . '/../Entity/User.php';

/**
 * Implementación concreta del repositorio usando PDO.
 */
class UserRepository implements UserRepositoryInterface
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function create(User $user): bool
    {
        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ":name" => $user->name,
            ":email" => $user->email,
            ":password" => password_hash($user->password, PASSWORD_BCRYPT)
        ]);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, name, email, created_at FROM users WHERE id = :id");
        $stmt->execute([":id" => $id]);

        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findAll(): array
    {
        $stmt = $this->conn->query("SELECT id, name, email, created_at FROM users");
        return $stmt->fetchAll();
    }

    public function update(User $user): bool
    {
        $sql = "UPDATE users SET name = :name, email = :email WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ":name" => $user->name,
            ":email" => $user->email,
            ":id" => $user->id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([":id" => $id]);
    }
}
