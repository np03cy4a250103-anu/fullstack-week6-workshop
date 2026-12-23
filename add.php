<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
require __DIR__ . '/functions.php';

$errors = [];$title = '';
$resourceType = '';$courseId = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $resourceType = trim($_POST['resource_type'] ?? '');
    $courseId = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);

    // Match VARCHAR(100) and VARCHAR(50) in your schema
    if ($title === '' || mb_strlen($title) > 100) {$errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if ($resourceType === '' || mb_strlen($resourceType) > 50) {$errors[] = 'Resource type is required and must be 50 characters or fewer.';
    }
    if ($courseId === false || $courseId < 1) {$errors[] = 'Please choose a valid course.';
    } else {
        $check =$pdo->prepare('SELECT COUNT(*) FROM Courses WHERE CourseID = :id');
        $check->execute(['id' =>$courseId]);
        if (!$check->fetchColumn()) {$errors[] = 'Please choose an existing course.';
        }
    }

    // Validate image upload
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [ 'image/jpeg' => 'jpg', 'image/png'  => 'png', 'image/webp' => 'webp', ];$thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;
    $file =$_FILES['file'] ?? null;

    if ($file !== null &&$file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {$errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {$errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);$mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';$mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {$thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' .$thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'],$uploadedPath)) {
            $errors[] = 'The image could not be saved.';$thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare( 'INSERT INTO Resources (Title, ResourceType, CourseID, ThumbnailFile) VALUES (:title, :type, :course, :thumbnail)' );$stmt->execute([
                'title'     => $title,
                'type'      => $resourceType,
                'course'    => $courseId,
                'thumbnail' => $thumbnailFile,
            ]);
            header('Location: index.php#resources');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }
            error_log($e->getMessage());$errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$courses =$pdo->query('SELECT CourseID, CourseName FROM Courses ORDER BY CourseName')->fetchAll();

echo $blade->run('add', [
    'errors'       => $errors,
    'title'        => $title,
    'resourceType' => $resourceType,
    'courseId'     => $courseId,
    'courses'      => $courses,
]);