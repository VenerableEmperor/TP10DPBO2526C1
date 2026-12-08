<?php
require_once __DIR__ . '/../Models/SubscriptionModel.php';
require_once __DIR__ . '/../Models/MemberModel.php';
require_once __DIR__ . '/../Models/PackageModel.php';
require_once __DIR__ . '/../Models/TrainerModel.php';

class SubscriptionViewModel {
    private SubscriptionModel $subModel;
    private MemberModel $memberModel;
    private PackageModel $packageModel;
    private TrainerModel $trainerModel;

    public function __construct(PDO $db) {
        $this->subModel = new SubscriptionModel($db);
        $this->memberModel = new MemberModel($db);
        $this->packageModel = new PackageModel($db);
        $this->trainerModel = new TrainerModel($db);
    }

    private function esc(string $val): string {
        return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
    }

    public function handleRequest(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $member_id = (int)($_POST['member_id'] ?? 0);
            $package_id = (int)($_POST['package_id'] ?? 0);
            $trainer_id = (int)($_POST['trainer_id'] ?? 0);
            $start_date = $_POST['start_date'] ?? '';
            $status = trim($_POST['status'] ?? 'Active');

            if ($action === 'create') {
                $this->subModel->create($member_id, $package_id, $trainer_id, $start_date, $status);
            } elseif ($action === 'update') {
                $id = (int)($_POST['id'] ?? 0);
                $this->subModel->update($id, $member_id, $package_id, $trainer_id, $start_date, $status);
            }
            header("Location: index.php?page=subscriptions");
            exit;
        }

        if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
            $this->subModel->delete((int)$_GET['id']);
            header("Location: index.php?page=subscriptions");
            exit;
        }
    }

    public function render(): string {
        $this->handleRequest();

        $editData = ['id' => '', 'member_id' => 0, 'package_id' => 0, 'trainer_id' => 0, 'start_date' => date('Y-m-d'), 'status' => 'Active'];
        $formAction = 'create';
        $btnLabel = 'Simpan Langganan';

        if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
            $found = $this->subModel->getById((int)$_GET['id']);
            if ($found) {
                $editData = $found;
                $formAction = 'update';
                $btnLabel = 'Update Langganan';
            }
        }

        // Dropdown Options Binding
        $memberOptions = '';
        foreach ($this->memberModel->getAll() as $m) {
            $sel = ((int)$m['id'] === (int)$editData['member_id']) ? 'selected' : '';
            $memberOptions .= "<option value='{$m['id']}' {$sel}>" . $this->esc($m['name']) . "</option>";
        }

        $packageOptions = '';
        foreach ($this->packageModel->getAll() as $p) {
            $sel = ((int)$p['id'] === (int)$editData['package_id']) ? 'selected' : '';
            $packageOptions .= "<option value='{$p['id']}' {$sel}>" . $this->esc($p['package_name']) . "</option>";
        }

        $trainerOptions = '';
        foreach ($this->trainerModel->getAll() as $t) {
            $sel = ((int)$t['id'] === (int)$editData['trainer_id']) ? 'selected' : '';
            $trainerOptions .= "<option value='{$t['id']}' {$sel}>" . $this->esc($t['trainer_name']) . "</option>";
        }

        $selActive = ($editData['status'] === 'Active') ? 'selected' : '';
        $selExpired = ($editData['status'] === 'Expired') ? 'selected' : '';

        // Table Rows Binding
        $rowsHtml = '';
        foreach ($this->subModel->getAll() as $row) {
            $id = (int)$row['id'];
            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td>" . $this->esc($row['member_name']) . "</td>
                <td>" . $this->esc($row['package_name']) . "</td>
                <td>" . $this->esc($row['trainer_name']) . "</td>
                <td>" . $this->esc($row['start_date']) . "</td>
                <td>" . $this->esc($row['status']) . "</td>
                <td>
                    <a href='index.php?page=subscriptions&action=edit&id={$id}' class='btn btn-edit'>Edit</a>
                    <a href='index.php?page=subscriptions&action=delete&id={$id}' class='btn btn-del' onclick=\"return confirm('Hapus langganan ini?')\">Hapus</a>
                </td>
            </tr>";
        }

        $template = file_get_contents(__DIR__ . '/../Views/subscription.html');
        return str_replace(
            ['{{form_action}}', '{{id}}', '{{member_options}}', '{{package_options}}', '{{trainer_options}}', '{{start_date}}', '{{sel_active}}', '{{sel_expired}}', '{{btn_label}}', '{{table_rows}}'],
            [$formAction, $this->esc((string)$editData['id']), $memberOptions, $packageOptions, $trainerOptions, $this->esc($editData['start_date']), $selActive, $selExpired, $btnLabel, $rowsHtml],
            $template
        );
    }
}