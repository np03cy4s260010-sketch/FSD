<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $error): ?>
        <li><?= h($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= h($title) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description"><?= h($description) ?></textarea>

    <label for="course_id">Course</label>
    <select id="course_id" name="course_id">
        <option value="">Choose a course</option>
        <?php foreach ($courses as $c): ?>
            <option value="<?= (int) $c['CourseID'] ?>" <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                <?= h($c['CourseName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

    <button type="submit"><?= h($buttonText) ?></button>
    <a href="index.php">Cancel</a>
</form>
