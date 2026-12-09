<?php

class ProblemModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, title, difficulty, score FROM problems');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, title, difficulty, score FROM problems WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(string $title, string $difficulty, int $score): bool
    {
        $stmt = $this->db->prepare('INSERT INTO problems (title, difficulty, score) VALUES (:title, :difficulty, :score)');
        return $stmt->execute([
            ':title' => $title,
            ':difficulty' => $difficulty,
            ':score' => $score,
        ]);
    }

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

    public function delete(int $id): bool
    {
        $stmtSub = $this->db->prepare('DELETE FROM submissions WHERE problem_id = :id');
        $stmtSub->execute([':id' => $id]);

        $stmtTc = $this->db->prepare('DELETE FROM testcases WHERE problem_id = :id');
        $stmtTc->execute([':id' => $id]);

        $stmt = $this->db->prepare('DELETE FROM problems WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
