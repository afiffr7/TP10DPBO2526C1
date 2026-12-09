<?php

/**
 * ViewModel untuk menjembatani ProblemModel dengan template View problem.
 */
class ProblemViewModel
{
    public function __construct(private ProblemModel $model) {}

    /** Mengambil data problems dan merender daftar ke dalam template HTML. */
    public function renderList(string $viewPath): string
    {
        $problems = $this->model->getAll();
        $rowsHtml = '';

        // Bangun baris tabel dengan data yang sudah di-escape
        foreach ($problems as $item) {
            $id = (int) $item['id'];
            $title = $this->escape((string) $item['title']);
            $difficulty = $this->escape((string) $item['difficulty']);
            $score = (int) $item['score'];

            $rowsHtml .= "<tr>
                <td>{$title}</td>
                <td>{$difficulty}</td>
                <td>{$score}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=problem&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=problem&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus problem ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Problems';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{problem_rows}}' => $rowsHtml ?: '<tr><td colspan="4">Data kosong</td></tr>',
        ]);
    }

    /** Menyiapkan state form tambah/edit problem beserta opsi difficulty. */
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $problem = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $problem !== null;

        $selectedDifficulty = $isEdit ? (string) $problem['difficulty'] : '';
        $difficulties = ['Easy', 'Medium', 'Hard'];
        // Pertahankan nilai difficulty lama jika ada nilai di luar daftar standar
        if ($selectedDifficulty !== '' && !in_array($selectedDifficulty, $difficulties, true)) {
            $difficulties[] = $selectedDifficulty;
        }

        $difficultyOptions = '';
        foreach ($difficulties as $diff) {
            $selected = $diff === $selectedDifficulty ? ' selected' : '';
            $label = $this->escape($diff);
            $difficultyOptions .= "<option value=\"{$label}\"{$selected}>{$label}</option>";
        }

        $formTitle = $isEdit ? 'Edit Problem' : 'Tambah Problem';
        $formAction = $isEdit
            ? 'index.php?entity=problem&action=update&id=' . (int) $problem['id']
            : 'index.php?entity=problem&action=save';
        $title = $isEdit ? $this->escape((string) $problem['title']) : '';
        $score = $isEdit ? $this->escape((string) $problem['score']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{title}}' => $title,
            '{{difficulty_options}}' => $difficultyOptions,
            '{{score}}' => $score,
        ]);
    }

    /** Meneruskan perintah tambah problem ke Model. */
    public function addProblem(string $title, string $difficulty, int $score): bool
    {
        return $this->model->create($title, $difficulty, $score);
    }

    /** Meneruskan perintah ubah problem ke Model. */
    public function updateProblem(int $id, string $title, string $difficulty, int $score): bool
    {
        return $this->model->update($id, $title, $difficulty, $score);
    }

    /** Meneruskan perintah hapus problem ke Model. */
    public function deleteProblem(int $id): bool
    {
        return $this->model->delete($id);
    }

    /** Mengisi placeholder view lalu menyisipkannya ke dalam layout utama. */
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        $layoutPath = dirname($viewPath) . '/layout.html';

        return str_replace(
            ['{{page_title}}', '{{content}}'],
            [$this->escape($pageTitle), $content],
            (string) file_get_contents($layoutPath)
        );
    }

    /** Mengamankan karakter khusus HTML untuk mencegah serangan XSS. */
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
