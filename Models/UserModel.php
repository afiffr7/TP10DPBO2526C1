<?php

class UserModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, username, rating, problem_score FROM users');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, username, rating, problem_score FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(string $username, int $rating, int $problemScore): bool
    {
        $stmt = $this->db->prepare('INSERT INTO users (username, rating, problem_score) VALUES (:username, :rating, :problem_score)');
        return $stmt->execute([
            ':username' => $username,
            ':rating' => $rating,
            ':problem_score' => $problemScore,
        ]);
    }

    public function update(int $id, string $username, int $rating, int $problemScore): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET username = :username, rating = :rating, problem_score = :problem_score WHERE id = :id');
        return $stmt->execute([
            ':id' => $id,
            ':username' => $username,
            ':rating' => $rating,
            ':problem_score' => $problemScore,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmtSub = $this->db->prepare('DELETE FROM submissions WHERE user_id = :id');
        $stmtSub->execute([':id' => $id]);

        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
