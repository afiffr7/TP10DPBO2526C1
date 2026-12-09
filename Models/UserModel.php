<?php

/**
 * Model untuk mengelola operasi CRUD pada tabel users.
 */
class UserModel
{
    public function __construct(private PDO $db) {}

    /** Mengambil seluruh data user. */
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, username, rating, problem_score FROM users');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Mengambil satu data user berdasarkan ID, atau null jika tidak ditemukan. */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, username, rating, problem_score FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    /** Menambahkan user baru menggunakan prepared statement. */
    public function create(string $username, int $rating, int $problemScore): bool
    {
        $stmt = $this->db->prepare('INSERT INTO users (username, rating, problem_score) VALUES (:username, :rating, :problem_score)');
        return $stmt->execute([
            ':username' => $username,
            ':rating' => $rating,
            ':problem_score' => $problemScore,
        ]);
    }

    /** Memperbarui data user berdasarkan ID. */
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

    /** Menghapus user beserta data submissions miliknya agar tidak melanggar constraint FK. */
    public function delete(int $id): bool
    {
        // Hapus child rows di tabel submissions terlebih dahulu karena schema tanpa ON DELETE CASCADE
        $stmtSub = $this->db->prepare('DELETE FROM submissions WHERE user_id = :id');
        $stmtSub->execute([':id' => $id]);

        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
