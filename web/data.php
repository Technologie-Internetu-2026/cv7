<?php
// ROLA: výpis tabuliek a vytváranie kategórií a štítkov.
require 'db.php';
$title = 'Databáza'; $active = 'data'; $content = 'content/data.php';
$notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $table = $_POST['table'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $allowed = ['categories' => 'Kategória', 'tags' => 'Štítok'];
    if (isset($allowed[$table]) && $name !== '') {
        $check = $pdo->prepare("SELECT id FROM {$table} WHERE name = ?");
        $check->execute([$name]);
        if ($check->fetch()) $notice = 'duplicate';
        else {
            $insert = $pdo->prepare("INSERT INTO {$table} (name) VALUES (?)");
            $insert->execute([$name]);
            $notice = 'created';
        }
    } else $notice = 'invalid';
}
$categories = $pdo->query('SELECT id, name, description FROM categories ORDER BY id')->fetchAll();
$tags = $pdo->query('SELECT id, name FROM tags ORDER BY id')->fetchAll();
$predictions = $pdo->query('SELECT id, category_id, title, target_name, period_start, forecast_date, actual_value, predicted_value, error_value FROM predictions ORDER BY id')->fetchAll();
$links = $pdo->query('SELECT prediction_id, tag_id FROM prediction_tags ORDER BY prediction_id, tag_id')->fetchAll();
include 'template.php';