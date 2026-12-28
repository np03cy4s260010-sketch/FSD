-- Run once in phpMyAdmin (select your database, then the SQL tab).
CREATE TABLE IF NOT EXISTS Course (
    CourseID   INT AUTO_INCREMENT PRIMARY KEY,
    CourseName VARCHAR(150) NOT NULL
);

CREATE TABLE IF NOT EXISTS Resource (
    ResourceID  INT AUTO_INCREMENT PRIMARY KEY,
    Title       VARCHAR(255) NOT NULL,
    Description TEXT NULL,
    CourseID    INT NULL,
    Image       VARCHAR(255) NULL,
    FOREIGN KEY (CourseID) REFERENCES Course(CourseID)
);

INSERT INTO Course (CourseName) VALUES
    ('HTML & CSS Fundamentals'),
    ('JavaScript Basics'),
    ('PHP Development');

INSERT INTO Resource (Title, Description, CourseID) VALUES
    ('HTML and CSS guide', 'Learn how to build and style beautiful websites.',
        (SELECT CourseID FROM Course WHERE CourseName = 'HTML & CSS Fundamentals' LIMIT 1)),
    ('JavaScript notes', 'Understand programming and interactive websites.',
        (SELECT CourseID FROM Course WHERE CourseName = 'JavaScript Basics' LIMIT 1)),
    ('PHP handbook', 'Learn server-side programming using PHP.',
        (SELECT CourseID FROM Course WHERE CourseName = 'PHP Development' LIMIT 1));
