<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/ViewModels/MemberViewModel.php';
require_once __DIR__ . '/ViewModels/PackageViewModel.php';
require_once __DIR__ . '/ViewModels/TrainerViewModel.php';
require_once __DIR__ . '/ViewModels/SubscriptionViewModel.php';

$database = new Database();
$db = $database->getConnection();

$page = $_GET['page'] ?? 'subscriptions';

switch ($page) {
    case 'members':
        $viewModel = new MemberViewModel($db);
        break;
    case 'packages':
        $viewModel = new PackageViewModel($db);
        break;
    case 'trainers':
        $viewModel = new TrainerViewModel($db);
        break;
    case 'subscriptions':
    default:
        $viewModel = new SubscriptionViewModel($db);
        break;
}

$pageContent = $viewModel->render();
$layout = file_get_contents(__DIR__ . '/Views/layout.html');

echo str_replace('{{content}}', $pageContent, $layout);