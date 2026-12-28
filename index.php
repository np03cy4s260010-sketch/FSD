<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$where   = [];
$params  = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'r.CourseID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Resource r LEFT JOIN Course c ON r.CourseID = c.CourseID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalPages = max(1, (int) ceil((int) $count->fetchColumn() / $perPage));
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
    'SELECT r.ResourceID, r.Title, r.Description, r.Image, c.CourseName'
    . $fromSql . $whereSql
    . ' ORDER BY r.ResourceID DESC LIMIT :limit OFFSET :offset'
);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

$courses = $pdo->query('SELECT CourseID, CourseName FROM Course ORDER BY CourseName')->fetchAll();

require __DIR__ . '/header.php';
?>

<form method="get" action="index.php" class="search-form">
    <input type="search" name="q" placeholder="Search by title" value="<?= h($search) ?>">
    <select name="filter">
        <option value="">All courses</option>
        <?php foreach ($courses as $c): ?>
            <option value="<?= (int) $c['CourseID'] ?>" <?= $filter === (string) $c['CourseID'] ? 'selected' : '' ?>>
                <?= h($c['CourseName']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
</form>

<?php if (!$resources): ?>
    <p>No records found.</p>
<?php endif; ?>

<section class="resource-grid">
<?php foreach ($resources as $row): ?>
    <article class="card">
        <?php if (!empty($row['Image'])): ?>
            <img src="uploads/<?= rawurlencode($row['Image']) ?>" alt="<?= h($row['Title']) ?>">
        <?php endif; ?>
        <h3><?= h($row['Title']) ?></h3>
        <p><?= h($row['Description']) ?></p>
        <p><?= h($row['CourseName']) ?></p>
        <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
        <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
    </article>
<?php endforeach; ?>
</section>

<nav class="pagination">
<?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <?php
    $link = ['page' => $i];
    if ($search !== '') { $link['q'] = $search; }
    if ($filter !== '') { $link['filter'] = $filter; }
    ?>
    <a href="<?= h('index.php?' . http_build_query($link)) ?>" <?= $i === $page ? 'class="current"' : '' ?>><?= $i ?></a>
<?php endfor; ?>
</nav>

<?php require __DIR__ . '/footer.php'; ?>
