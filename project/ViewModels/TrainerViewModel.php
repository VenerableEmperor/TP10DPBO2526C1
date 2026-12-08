<?php
require_once __DIR__ . '/../Models/TrainerModel.php';

class TrainerViewModel {
    private TrainerModel $model;

    public function __construct(PDO $db) {
        $this->model = new TrainerModel($db);
    }

    private function esc(string $val): string {
        return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
    }

    public function handleRequest(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $trainer_name = trim($_POST['trainer_name'] ?? '');
            $specialty = trim($_POST['specialty'] ?? '');

            if ($action === 'create') {
                $this->model->create($trainer_name, $specialty);
            } elseif ($action === 'update') {
                $id = (int)($_POST['id'] ?? 0);
                $this->model->update($id, $trainer_name, $specialty);
            }
            header("Location: index.php?page=trainers");
            exit;
        }

        if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
            $this->model->delete((int)$_GET['id']);
            header("Location: index.php?page=trainers");
            exit;
        }
    }

    public function render(): string {
        $this->handleRequest();

        $editData = ['id' => '', 'trainer_name' => '', 'specialty' => ''];
        $formAction = 'create';
        $btnLabel = 'Tambah Trainer';

        if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
            $found = $this->model->getById((int)$_GET['id']);
            if ($found) {
                $editData = $found;
                $formAction = 'update';
                $btnLabel = 'Update Trainer';
            }
        }

        $rowsHtml = '';
        foreach ($this->model->getAll() as $row) {
            $id = (int)$row['id'];
            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td>" . $this->esc($row['trainer_name']) . "</td>
                <td>" . $this->esc($row['specialty']) . "</td>
                <td>
                    <a href='index.php?page=trainers&action=edit&id={$id}' class='btn btn-edit'>Edit</a>
                    <a href='index.php?page=trainers&action=delete&id={$id}' class='btn btn-del' onclick=\"return confirm('Hapus trainer ini?')\">Hapus</a>
                </td>
            </tr>";
        }

        $template = file_get_contents(__DIR__ . '/../Views/trainer.html');
        return str_replace(
            ['{{form_action}}', '{{id}}', '{{trainer_name}}', '{{specialty}}', '{{btn_label}}', '{{table_rows}}'],
            [$formAction, $this->esc((string)$editData['id']), $this->esc($editData['trainer_name']), $this->esc($editData['specialty']), $btnLabel, $rowsHtml],
            $template
        );
    }
}