<?php
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/includes/functions.php';

$page  = $_GET['page'] ?? 'landing';
$error = $_GET['error'] ?? '';

$publicRoutes = ['landing', 'catalog', 'course-detail', 'register'];

$routeMap = [
    'landing'           => 'modules/public/landing.php',
    'catalog'           => 'modules/public/catalog.php',
    'course-detail'     => 'modules/public/course-detail.php',
    'register'          => 'modules/public/register.php',
    'logout'            => null,
    'student-dashboard' => 'modules/student/dashboard.php',
    'my-courses'        => 'modules/student/my-courses.php',
    'player'            => 'modules/student/player.php',
    'profile'           => 'modules/student/profile.php',
    'certificates'      => 'modules/student/certificates.php',
    'progress'          => 'modules/student/progress.php',
    'teacher-dashboard' => 'modules/teacher/dashboard.php',
    'teacher-courses'   => 'modules/teacher/courses.php',
    'syllabus'          => 'modules/teacher/syllabus.php',
    'earnings'          => 'modules/teacher/earnings.php',
    'teacher-profile'   => 'modules/teacher/profile.php',
    'admin-dashboard'   => 'modules/admin/dashboard.php',
    'admin-courses'     => 'modules/admin/courses.php',
    'users'             => 'modules/admin/users.php',
    'categories'        => 'modules/admin/categories.php',
    'pending-courses'   => 'modules/admin/pending-courses.php',
    'stats'             => 'modules/admin/stats.php',
    'moderator-dashboard' => 'modules/moderator/dashboard.php',
    'moderator-pending'   => 'modules/moderator/pending-courses.php',
    'moderator-categories'=> 'modules/moderator/categories.php',
];

$roleMap = [
    'student-dashboard' => [ROLE_STUDENT],
    'my-courses'        => [ROLE_STUDENT],
    'player'            => [ROLE_STUDENT],
    'profile'           => [ROLE_STUDENT],
    'certificates'      => [ROLE_STUDENT],
    'progress'          => [ROLE_STUDENT],
    'teacher-dashboard' => [ROLE_TEACHER],
    'teacher-courses'   => [ROLE_TEACHER],
    'syllabus'          => [ROLE_TEACHER],
    'earnings'          => [ROLE_TEACHER],
    'teacher-profile'   => [ROLE_TEACHER],
    'admin-dashboard'   => [ROLE_ADMIN, ROLE_MODERATOR],
    'admin-courses'     => [ROLE_ADMIN, ROLE_MODERATOR],
    'users'             => [ROLE_ADMIN],
    'categories'        => [ROLE_ADMIN, ROLE_MODERATOR],
    'pending-courses'   => [ROLE_ADMIN, ROLE_MODERATOR],
    'stats'             => [ROLE_ADMIN],
    'moderator-dashboard' => [ROLE_MODERATOR],
    'moderator-pending'   => [ROLE_MODERATOR],
    'moderator-categories'=> [ROLE_MODERATOR],
];

if ($page === 'logout') {
    logout();
    redirect(BASE_URL . '/index.php');
}

if (isset($roleMap[$page]) && !isLoggedIn()) {
    redirect(BASE_URL . '/index.php?error=login_required');
}

if (isset($roleMap[$page])) {
    $userRole = currentUserRole();
    if (!in_array($userRole, $roleMap[$page], true)) {
        redirect(BASE_URL . '/index.php?error=forbidden');
    }
}

// Handle registration POST before rendering layout (to allow redirect before output)
$registerError = '';
if ($page === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = getDB();
    $stmt = $pdo->prepare('INSERT INTO usuarios (nombre_completo, email, password, rol) VALUES (?, ?, ?, ?)');
    try {
        $stmt->execute([
            $_POST['full_name'],
            $_POST['email'],
            password_hash($_POST['password'], PASSWORD_DEFAULT),
            'estudiante'
        ]);
        login($_POST['email'], $_POST['password']);
        redirect(BASE_URL . '/index.php?page=student-dashboard');
    } catch (PDOException $e) {
        $registerError = 'El email ya está registrado.';
    }
}

$pageTitle = ucfirst(str_replace('-', ' ', $page));
$extraCss  = '';
$extraJs   = '';

$contentFile = $routeMap[$page] ?? 'modules/public/landing.php';
$needsLayout = in_array($page, $publicRoutes) || isset($roleMap[$page]);

if ($needsLayout) {
    include __DIR__ . '/includes/head.php';
    include __DIR__ . '/includes/header.php';
    include __DIR__ . '/includes/sidebar.php';
    echo '<div class="main-content">';
    require $contentFile;
    echo '</div>';
    include __DIR__ . '/includes/footer.php';
} else {
    require $contentFile;
}
