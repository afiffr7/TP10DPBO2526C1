<?php

/**
 * Model untuk mengelola operasi CRUD pada tabel submissions.
 */
class SubmissionModel
{
    public function __construct(private PDO $db) {}

    /** Mengambil seluruh submission beserta username dan detail problem melalui JOIN. */
    public function getAll(): array
    {
        $query = 'SELECT s.id, s.user_id, s.problem_id, s.status,
                         u.username, p.title AS problem_title, p.score AS problem_score
                  FROM submissions s
                  JOIN users u ON s.user_id = u.id
                  JOIN problems p ON s.problem_id = p.id';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Mengambil satu data submission berdasarkan ID, atau null jika tidak ditemukan. */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, user_id, problem_id, status FROM submissions WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    /** Menambahkan submission baru yang menghubungkan user dan problem. */
    public function create(int $userId, int $problemId, string $status): bool
    {
        $stmt = $this->db->prepare('INSERT INTO submissions (user_id, problem_id, status) VALUES (:user_id, :problem_id, :status)');
        return $stmt->execute([
            ':user_id' => $userId,
            ':problem_id' => $problemId,
            ':status' => $status,
        ]);
    }

    /** Memperbarui data submission berdasarkan ID. */
    public function update(int $id, int $userId, int $problemId, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE submissions SET user_id = :user_id, problem_id = :problem_id, status = :status WHERE id = :id');
        return $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId,
            ':problem_id' => $problemId,
            ':status' => $status,
        ]);
    }

    /** Menghapus data submission berdasarkan ID. */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM submissions WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
