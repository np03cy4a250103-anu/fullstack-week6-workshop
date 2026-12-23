<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
require __DIR__ . '/functions.php';

// --- Search, Filter & Pagination ---
$search = trim($_GET['q'] ?? '');
$courseId = filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Resources r INNER JOIN Courses c ON r.CourseID = c.CourseID';

// Count total matching records
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Fetch resources for the current page
$sql = 'SELECT r.ResourceID, r.Title, r.ResourceType, c.CourseName, r.ThumbnailFile'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

// Fetch courses for the filter dropdown & courses section
$courses = $pdo->query('SELECT CourseID, CourseName, Description FROM Courses ORDER BY CourseName')->fetchAll();

// Course images saved in images/
$courseImages = [
    'Computer Networking'        => 'images/cm.jpg',
    'Cyber Security'             => 'images/cs.jpg',
    'Database Management'        => 'images/DB.jpg',
    'Full Stack Web Development' => 'images/wd.jpg',
];

echo $blade->run('index', [
    'search'       => $search,
    'courseId'     => $courseId,
    'page'         => $page,
    'totalPages'   => $totalPages,
    'resources'    => $resources,
    'courses'      => $courses,
    'courseImages' => $courseImages,
]);