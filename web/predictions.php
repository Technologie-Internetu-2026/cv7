<?php
// ROLA: zoznam hlavnej entity prediction; poskytuje čítanie a GET filter.
require 'db.php';
$title = 'Zoznam predikcií'; $active = 'predictions'; $content = 'content/predictions.php';
$categoryId = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT) ?: 0;
$categoryQuery = $pdo->query('SELECT id, name FROM categories ORDER BY name');
$sql = 'SELECT p.id, p.title, p.target_name, p.forecast_date, p.error_value, c.name AS category FROM predictions p JOIN categories c ON c.id = p.category_id';
$statement = $categoryId ? $pdo->prepare($sql . ' WHERE c.id = ? ORDER BY p.forecast_date DESC') : $pdo->prepare($sql . ' ORDER BY p.forecast_date DESC');
$statement->execute($categoryId ? [$categoryId] : []);
$predictions = $statement->fetchAll();
include 'template.php';