<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT Title, Image FROM Resource WHERE ResourceID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Resource WHERE ResourceID = :id');
        $del->execute(['id' => $id]);
        removeImage($record['Image']);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>

<?php require __DIR__ . '/header.php'; ?>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<p>Are you sure you want to delete
   <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

<form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
</form>

<?php require __DIR__ . '/footer.php'; ?>