<?php

/**
 * Model untuk mengelola operasi CRUD pada tabel testcases.
 */
class TestcaseModel
{
    public function __construct(private PDO $db) {}

    /** Mengambil seluruh testcase beserta judul problem melalui JOIN. */
    public function getAll(): array
    {
        $query = 'SELECT t.id, t.problem_id, t.input, t.expected_output,
                         p.title AS problem_title
                  FROM testcases t
                  JOIN problems p ON t.problem_id = p.id';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Mengambil satu data testcase berdasarkan ID, atau null jika tidak ditemukan. */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, problem_id, input, expected_output FROM testcases WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    /** Menambahkan testcase baru untuk sebuah problem. */
    public function create(int $problemId, string $input, string $expectedOutput): bool
    {
        $stmt = $this->db->prepare('INSERT INTO testcases (problem_id, input, expected_output) VALUES (:problem_id, :input, :expected_output)');
        return $stmt->execute([
            ':problem_id' => $problemId,
            ':input' => $input,
            ':expected_output' => $expectedOutput,
        ]);
    }

    /** Memperbarui data testcase berdasarkan ID. */
    public function update(int $id, int $problemId, string $input, string $expectedOutput): bool
    {
        $stmt = $this->db->prepare('UPDATE testcases SET problem_id = :problem_id, input = :input, expected_output = :expected_output WHERE id = :id');
        return $stmt->execute([
            ':id' => $id,
            ':problem_id' => $problemId,
            ':input' => $input,
            ':expected_output' => $expectedOutput,
        ]);
    }

    /** Menghapus data testcase berdasarkan ID. */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM testcases WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
