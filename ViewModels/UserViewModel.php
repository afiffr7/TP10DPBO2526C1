<?php

/**
 * ViewModel untuk menjembatani UserModel dengan template View user.
 */
class UserViewModel
{
    public function __construct(private UserModel $model) {}

    /** Mengambil data users dan merender daftar ke dalam template HTML. */
    public function renderList(string $viewPath): string
    {
        $users = $this->model->getAll();
        $rowsHtml = '';

        // Escape nilai sebelum disisipkan ke baris tabel untuk mencegah XSS
        foreach ($users as $item) {
            $id = (int) $item['id'];
            $username = $this->escape((string) $item['username']);
            $rating = (int) $item['rating'];
            $problemScore = (int) $item['problem_score'];

            $rowsHtml .= "<tr>
                <td>{$username}</td>
                <td>{$rating}</td>
                <td>{$problemScore}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=user&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=user&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus user ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Users';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{user_rows}}' => $rowsHtml ?: '<tr><td colspan="4">Data kosong</td></tr>',
        ]);
    }

    /** Menyiapkan state form tambah/edit user berdasarkan ada tidaknya ID. */
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $user = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $user !== null;

        $formTitle = $isEdit ? 'Edit User' : 'Tambah User';
        $formAction = $isEdit
            ? 'index.php?entity=user&action=update&id=' . (int) $user['id']
            : 'index.php?entity=user&action=save';
        $username = $isEdit ? $this->escape((string) $user['username']) : '';
        $rating = $isEdit ? $this->escape((string) $user['rating']) : '0';
        $problemScore = $isEdit ? $this->escape((string) $user['problem_score']) : '0';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{username}}' => $username,
            '{{rating}}' => $rating,
            '{{problem_score}}' => $problemScore,
        ]);
    }

    /** Meneruskan perintah tambah user ke Model. */
    public function addUser(string $username, int $rating, int $problemScore): bool
    {
        return $this->model->create($username, $rating, $problemScore);
    }

    /** Meneruskan perintah ubah user ke Model. */
    public function updateUser(int $id, string $username, int $rating, int $problemScore): bool
    {
        return $this->model->update($id, $username, $rating, $problemScore);
    }

    /** Meneruskan perintah hapus user ke Model. */
    public function deleteUser(int $id): bool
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
