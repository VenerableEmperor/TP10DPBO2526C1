<?php
require_once __DIR__ . '/../Models/PackageModel.php';

class PackageViewModel {
    private PackageModel $model;

    public function __construct(PDO $db) {
        $this->model = new PackageModel($db);
    }

    private function esc(string $val): string {
        return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
    }

    public function handleRequest(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $package_name = trim($_POST['package_name'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $duration_days = (int)($_POST['duration_days'] ?? 30);

            if ($action === 'create') {
                $this->model->create($package_name, $price, $duration_days);
            } elseif ($action === 'update') {
                $id = (int)($_POST['id'] ?? 0);
                $this->model->update($id, $package_name, $price, $duration_days);
            }
            header("Location: index.php?page=packages");
            exit;
        }

        if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
            $this->model->delete((int)$_GET['id']);
            header("Location: index.php?page=packages");
            exit;
        }
    }

    public function render(): string {
        $this->handleRequest();

        $editData = ['id' => '', 'package_name' => '', 'price' => '', 'duration_days' => ''];
        $formAction = 'create';
        $btnLabel = 'Tambah Paket';

        if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
            $found = $this->model->getById((int)$_GET['id']);
            if ($found) {
                $editData = $found;
                $formAction = 'update';
                $btnLabel = 'Update Paket';
            }
        }

        $rowsHtml = '';
        foreach ($this->model->getAll() as $row) {
            $id = (int)$row['id'];
            $formattedPrice = "Rp " . number_format((float)$row['price'], 0, ',', '.');
            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td>" . $this->esc($row['package_name']) . "</td>
                <td>" . $this->esc($formattedPrice) . "</td>
                <td>" . $this->esc((string)$row['duration_days']) . " Hari</td>
                <td>
                    <a href='index.php?page=packages&action=edit&id={$id}' class='btn btn-edit'>Edit</a>
                    <a href='index.php?page=packages&action=delete&id={$id}' class='btn btn-del' onclick=\"return confirm('Hapus paket ini?')\">Hapus</a>
                </td>
            </tr>";
        }

        $template = file_get_contents(__DIR__ . '/../Views/package.html');
        return str_replace(
            ['{{form_action}}', '{{id}}', '{{package_name}}', '{{price}}', '{{duration_days}}', '{{btn_label}}', '{{table_rows}}'],
            [$formAction, $this->esc((string)$editData['id']), $this->esc($editData['package_name']), $this->esc((string)$editData['price']), $this->esc((string)$editData['duration_days']), $btnLabel, $rowsHtml],
            $template
        );
    }
}