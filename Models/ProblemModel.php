<?php

/**
 * Model untuk mengelola operasi CRUD pada tabel problems.
 */
class ProblemModel
{
    public function __construct(private PDO $db) {}

    /** Mengambil seluruh data problem. */
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, title, difficulty, score FROM problems');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Mengambil satu data problem berdasarkan ID, atau null jika tidak ditemukan. */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, title, difficulty, score FROM problems WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    /** Menambahkan problem baru ke database. */
    public function create(string $title, string $difficulty, int $score): bool
    {
        $stmt = $this->db->prepare('INSERT INTO problems (title, difficulty, score) VALUES (:title, :difficulty, :score)');
        return $stmt->execute([
            ':title' => $title,
            ':difficulty' => $difficulty,
            ':score' => $score,
        ]);
    }

    /** Memperbarui data problem berdasarkan ID. */
    public function update(int $id, string $title, string $difficulty, int $score): bool
    {
        $stmt = $this->db->prepare('UPDATE problems SET title = :title, difficulty = :difficulty, score = :score WHERE id = :id');
        return $stmt->execute([
            ':id' => $id,
            ':title' => $title,
            ':difficulty' => $difficulty,
            ':score' => $score,
        ]);
    }

    /** Menghapus problem beserta submissions dan testcases terkait agar tidak melanggar FK. */
    public function delete(int $id): bool
    {
        // Hapus seluruh child rows terlebih dahulu karena schema tanpa ON DELETE CASCADE
        $stmtSub = $this->db->prepare('DELETE FROM submissions WHERE problem_id = :id');
        $stmtSub->execute([':id' => $id]);

        $stmtTc = $this->db->prepare('DELETE FROM testcases WHERE problem_id = :id');
        $stmtTc->execute([':id' => $id]);

        $stmt = $this->db->prepare('DELETE FROM problems WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
