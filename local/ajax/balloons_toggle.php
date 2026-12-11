<?php
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

header('Content-Type: application/json; charset=utf-8');

if (!$USER->IsAdmin()) {
    echo json_encode(['success' => false, 'error' => 'access_denied']);
    die();
}

// enabled
if (isset($_POST['enabled'])) {
    $enabled = $_POST['enabled'] === 'Y' ? 'Y' : 'N';
    COption::SetOptionString('main', 'balloons_enabled', $enabled);
}

// size
if (isset($_POST['size'])) {
    $size = (int) $_POST['size'];
    $size = max(30, min(110, $size));
    COption::SetOptionString('main', 'balloons_size', (string) $size);
}

// count
if (isset($_POST['count'])) {
    $count = (int) $_POST['count'];
    $count = max(2, min(16, $count));
    COption::SetOptionString('main', 'balloons_count', (string) $count);
}

echo json_encode(['success' => true]);