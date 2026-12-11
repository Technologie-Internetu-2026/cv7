<?php
// ROLA: formulár a CREATE operácia hlavnej entity prediction.
require 'db.php';
$title = 'Nová predikcia'; $active = 'add'; $content = 'content/add-prediction.php';
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$tags = $pdo->query('SELECT id, name FROM tags ORDER BY name')->fetchAll();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $titleValue = trim($_POST['title'] ?? '');
    $targetName = trim($_POST['target_name'] ?? '');
    $periodStart = $_POST['period_start'] ?? '';
    $forecastDate = $_POST['forecast_date'] ?? '';
    $actual = filter_input(INPUT_POST, 'actual_value', FILTER_VALIDATE_FLOAT);
    $predicted = filter_input(INPUT_POST, 'predicted_value', FILTER_VALIDATE_FLOAT);
    $selectedTags = array_values(array_filter(array_map('intval', $_POST['tags'] ?? [])));
    if (!$categoryId || $titleValue === '' || $targetName === '' || !$periodStart || !$forecastDate || $actual === false || $predicted === false) $errors[] = 'Vyplň všetky povinné hodnoty.';
    if (!$errors) {
        $pdo->beginTransaction();
        $insert = $pdo->prepare('INSERT INTO predictions (category_id, title, target_name, period_start, forecast_date, actual_value, predicted_value, error_value) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $insert->execute([$categoryId, $titleValue, $targetName, $periodStart, $forecastDate, $actual, $predicted, abs($actual - $predicted)]);
        $predictionId = (int) $pdo->lastInsertId();
        $link = $pdo->prepare('INSERT INTO prediction_tags (prediction_id, tag_id) VALUES (?, ?)');
        foreach ($selectedTags as $tagId) $link->execute([$predictionId, $tagId]);
        $pdo->commit();
        header('Location: predictions.php?msg=created'); exit;
    }
}
include 'template.php';