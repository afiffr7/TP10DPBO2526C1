<?php

/**
 * ViewModel untuk menjembatani SubmissionModel beserta relasinya dengan View submission.
 */
class SubmissionViewModel
{
    public function __construct(
        private SubmissionModel $submissionModel,
        private UserModel $userModel,
        private ProblemModel $problemModel
    ) {}

    /** Mengambil data submissions ter-join dan merender daftar ke template HTML. */
    public function renderList(string $viewPath): string
    {
        $submissions = $this->submissionModel->getAll();
        $rowsHtml = '';

        foreach ($submissions as $item) {
            $id = (int) $item['id'];
            $username = $this->escape((string) $item['username']);
            $problemTitle = $this->escape((string) $item['problem_title']);
            $status = $this->escape((string) $item['status']);

            $rowsHtml .= "<tr>
                <td>{$username}</td>
                <td>{$problemTitle}</td>
                <td>{$status}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=submission&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=submission&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus submission ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Submissions';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{submission_rows}}' => $rowsHtml ?: '<tr><td colspan="4">Data kosong</td></tr>',
        ]);
    }

    /** Menyiapkan form tambah/edit submission dengan opsi dropdown user, problem, dan status. */
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $submission = $id !== null ? $this->submissionModel->getById($id) : null;
        $isEdit = $submission !== null;

        $selectedUserId = $isEdit ? (int) $submission['user_id'] : null;
        $selectedProblemId = $isEdit ? (int) $submission['problem_id'] : null;
        $selectedStatus = $isEdit ? (string) $submission['status'] : '';

        // Bangun opsi dropdown user dan tandai yang sedang terpilih saat mode edit
        $userOptions = '';
        foreach ($this->userModel->getAll() as $user) {
            $userId = (int) $user['id'];
            $selected = $userId === $selectedUserId ? ' selected' : '';
            $label = $this->escape((string) $user['username']);
            $userOptions .= "<option value=\"{$userId}\"{$selected}>{$label}</option>";
        }

        // Bangun opsi dropdown problem beserta info difficulty dan score
        $problemOptions = '';
        foreach ($this->problemModel->getAll() as $problem) {
            $problemId = (int) $problem['id'];
            $selected = $problemId === $selectedProblemId ? ' selected' : '';
            $label = $this->escape((string) $problem['title']) . ' (' . $this->escape((string) $problem['difficulty']) . ' - ' . (int) $problem['score'] . ' pts)';
            $problemOptions .= "<option value=\"{$problemId}\"{$selected}>{$label}</option>";
        }

        $statuses = ['Accepted', 'Wrong Answer', 'Time Limit Exceeded', 'Runtime Error', 'Compilation Error'];
        // Pertahankan status lama jika tidak termasuk dalam daftar status standar
        if ($selectedStatus !== '' && !in_array($selectedStatus, $statuses, true)) {
            $statuses[] = $selectedStatus;
        }

        $statusOptions = '';
        foreach ($statuses as $status) {
            $selected = $status === $selectedStatus ? ' selected' : '';
            $label = $this->escape($status);
            $statusOptions .= "<option value=\"{$label}\"{$selected}>{$label}</option>";
        }

        $formTitle = $isEdit ? 'Edit Submission' : 'Tambah Submission';
        $formAction = $isEdit
            ? 'index.php?entity=submission&action=update&id=' . (int) $submission['id']
            : 'index.php?entity=submission&action=save';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{user_options}}' => $userOptions,
            '{{problem_options}}' => $problemOptions,
            '{{status_options}}' => $statusOptions,
        ]);
    }

    /** Meneruskan perintah tambah submission ke Model. */
    public function addSubmission(int $userId, int $problemId, string $status): bool
    {
        return $this->submissionModel->create($userId, $problemId, $status);
    }

    /** Meneruskan perintah ubah submission ke Model. */
    public function updateSubmission(int $id, int $userId, int $problemId, string $status): bool
    {
        return $this->submissionModel->update($id, $userId, $problemId, $status);
    }

    /** Meneruskan perintah hapus submission ke Model. */
    public function deleteSubmission(int $id): bool
    {
        return $this->submissionModel->delete($id);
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
