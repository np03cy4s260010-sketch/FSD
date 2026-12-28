<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$errors      = [];
$title       = '';
$description = '';
$courseId    = 0;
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
                'INSERT INTO Resource (Title, Description, CourseID, Image)
                 VALUES (:title, :description, :course_id, :image)'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'course_id'   => $courseId,
                'image'       => $imageFile, // NULL when no file was chosen
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeImage($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$buttonText = 'Add';
require __DIR__ . '/header.php';
?>

<h2>Add resource</h2>
<?php require __DIR__ . '/form.php'; ?>

<?php require __DIR__ . '/footer.php'; ?>
