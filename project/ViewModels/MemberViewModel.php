<?php
require_once __DIR__ . '/../Models/MemberModel.php';

class MemberViewModel {
    private MemberModel $model;

    public function __construct(PDO $db) {
        $this->model = new MemberModel($db);
    }

    private function esc(string $val): string {
        return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
    }

    public function handleRequest(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $name = trim($_POST['name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $join_date = $_POST['join_date'] ?? '';

            if ($action === 'create') {
                $this->model->create($name, $phone, $join_date);
            } elseif ($action === 'update') {
                $id = (int)($_POST['id'] ?? 0);
                $this->model->update($id, $name, $phone, $join_date);
            }
            header("Location: index.php?page=members");
            exit;
        }

        if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
            $this->model->delete((int)$_GET['id']);
            header("Location: index.php?page=members");
            exit;
        }
    }

    public function render(): string {
        $this->handleRequest();

        $editData = ['id' => '', 'name' => '', 'phone' => '', 'join_date' => date('Y-m-d')];
        $formAction = 'create';
        $btnLabel = 'Tambah Member';

        if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
            $found = $this->model->getById((int)$_GET['id']);
            if ($found) {
                $editData = $found;
                $formAction = 'update';
                $btnLabel = 'Update Member';
            }
        }

        $rowsHtml = '';
        foreach ($this->model->getAll() as $row) {
            $id = (int)$row['id'];
            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td>" . $this->esc($row['name']) . "</td>
                <td>" . $this->esc($row['phone']) . "</td>
                <td>" . $this->esc($row['join_date']) . "</td>
                <td>
                    <a href='index.php?page=members&action=edit&id={$id}' class='btn btn-edit'>Edit</a>
                    <a href='index.php?page=members&action=delete&id={$id}' class='btn btn-del' onclick=\"return confirm('Hapus member ini?')\">Hapus</a>
                </td>
            </tr>";
        }

        $template = file_get_contents(__DIR__ . '/../Views/member.html');
        return str_replace(
            ['{{form_action}}', '{{id}}', '{{name}}', '{{phone}}', '{{join_date}}', '{{btn_label}}', '{{table_rows}}'],
            [$formAction, $this->esc((string)$editData['id']), $this->esc($editData['name']), $this->esc($editData['phone']), $this->esc($editData['join_date']), $btnLabel, $rowsHtml],
            $template
        );
    }
}