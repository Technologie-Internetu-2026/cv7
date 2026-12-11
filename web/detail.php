<?php
// ROLA: bezpečný detail jednej predikcie a jej štítkov.
require 'db.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$query = $pdo->prepare('SELECT p.*, c.name AS category FROM predictions p JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
$query->execute([$id ?: 0]);
$prediction = $query->fetch();
$tagQuery = $pdo->prepare('SELECT t.name FROM tags t JOIN prediction_tags pt ON pt.tag_id = t.id WHERE pt.prediction_id = ? ORDER BY t.name');
$tagQuery->execute([$id ?: 0]);
$predictionTags = $tagQuery->fetchAll();
$title = 'Detail predikcie'; $active = 'predictions'; $content = 'content/detail.php';
include 'template.php';