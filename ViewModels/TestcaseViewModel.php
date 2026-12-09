<?php

class TestcaseViewModel
{
    public function __construct(
        private TestcaseModel $testcaseModel,
        private ProblemModel $problemModel
    ) {}

    public function renderList(string $viewPath): string
    {
        $testcases = $this->testcaseModel->getAll();
        $rowsHtml = '';

        foreach ($testcases as $item) {
            $id = (int) $item['id'];
            $problemTitle = $this->escape((string) $item['problem_title']);
            $input = nl2br($this->escape((string) $item['input']));
            $expectedOutput = nl2br($this->escape((string) $item['expected_output']));

            $rowsHtml .= "<tr>
                <td>{$problemTitle}</td>
                <td><code>{$input}</code></td>
                <td><code>{$expectedOutput}</code></td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=testcase&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=testcase&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus testcase ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Testcases';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{testcase_rows}}' => $rowsHtml ?: '<tr><td colspan="4">Data kosong</td></tr>',
        ]);
    }

    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $testcase = $id !== null ? $this->testcaseModel->getById($id) : null;
        $isEdit = $testcase !== null;

        $selectedProblemId = $isEdit ? (int) $testcase['problem_id'] : null;

        $problemOptions = '';
        foreach ($this->problemModel->getAll() as $problem) {
            $problemId = (int) $problem['id'];
            $selected = $problemId === $selectedProblemId ? ' selected' : '';
            $label = $this->escape((string) $problem['title']) . ' (' . $this->escape((string) $problem['difficulty']) . ')';
            $problemOptions .= "<option value=\"{$problemId}\"{$selected}>{$label}</option>";
        }

        $formTitle = $isEdit ? 'Edit Testcase' : 'Tambah Testcase';
        $formAction = $isEdit
            ? 'index.php?entity=testcase&action=update&id=' . (int) $testcase['id']
            : 'index.php?entity=testcase&action=save';
        $input = $isEdit ? $this->escape((string) $testcase['input']) : '';
        $expectedOutput = $isEdit ? $this->escape((string) $testcase['expected_output']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{problem_options}}' => $problemOptions,
            '{{input}}' => $input,
            '{{expected_output}}' => $expectedOutput,
        ]);
    }

    public function addTestcase(int $problemId, string $input, string $expectedOutput): bool
    {
        return $this->testcaseModel->create($problemId, $input, $expectedOutput);
    }

    public function updateTestcase(int $id, int $problemId, string $input, string $expectedOutput): bool
    {
        return $this->testcaseModel->update($id, $problemId, $input, $expectedOutput);
    }

    public function deleteTestcase(int $id): bool
    {
        return $this->testcaseModel->delete($id);
    }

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

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
