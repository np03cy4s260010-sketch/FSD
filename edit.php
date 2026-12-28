<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT Title, Description, CourseID, Image FROM Resource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$errors      = [];
$title       = $record['Title'];
$description = $record['Description'] ?? '';
$courseId    = (int) $record['CourseID'];
$courses     = $pdo->query('SELECT CourseID, CourseName FROM Course')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $courseId    = (int) ($_POST['course_id'] ?? 0);

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'Title is required and must be 255 characters or fewer.';
    }
    if (!in_array($courseId, array_map('intval', array_column($courses, 'CourseID')), true)) {
        $errors[] = 'Please choose a course.';
    }

    $imageFile = uploadImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Resource
                 SET Title = :title, Description = :description,
                     CourseID = :course_id, Image = COALESCE(:image, Image)
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'course_id'   => $courseId,
                'image'       => $imageFile, // NULL keeps the current image
                'id'          => $id,
            ]);
            if ($imageFile !== null) {
                removeImage($record['Image']);
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeImage($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

<h2>Edit resource</h2>
<?php require __DIR__ . '/form.php'; ?>

<?php require __DIR__ . '/footer.php'; ?>
