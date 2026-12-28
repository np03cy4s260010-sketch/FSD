<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'LearnHub';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <h1><?= h($pageTitle) ?></h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="add.php">Add resource</a>
        <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php">Logout</a>
        <?php endif; ?>
    </nav>
</header>
<main>
