<?php
require_once __DIR__ . '/config.php';

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Authentication Check
$isLoggedIn = isset($_SESSION['user_id']);

// redirect to dashboard if already logged in and trying to access login or register
if ($isLoggedIn && ($request == '/admin/login' || $request == '/admin/register')) {
    header("Location: " . BASE_URL . "admin/dashboard");
    exit();
}

// redirect to login if not logged in and trying to access dashboard
if (! $isLoggedIn && strpos($request, '/admin/dashboard') !== false) {
    header("Location: " . BASE_URL . "admin/login");
    exit();
}

/**
 * ✅ Dynamic Blog Details Route: /blog/slug
 */
if (preg_match('#^/blog/([a-zA-Z0-9\-]+)$#', $request, $matches)) {
    $_GET['slug'] = $matches[1];
    require_once __DIR__ . '/frontend/blog-details.php';
    exit();
}

// Router Logic
switch ($request) {
    case '/':
    case '/':
        require_once __DIR__ . '/backend/dashboard.php';
        break;

    // backend route
    case '/admin/login':
        require_once __DIR__ . '/backend/login.php';
        break;
    case '/admin/logout':
        require_once __DIR__ . '/backend/logout.php';
        break;
    case '/admin/register':
        require_once __DIR__ . '/backend/register.php';
        break;
    case '/admin/dashboard':
        case '/admin':
        require_once __DIR__ . '/backend/dashboard.php';
        break;
    case '/admin/contact-list':
        require_once __DIR__ . '/backend/contact/contact-list.php';
        break;

    // category route
    case '/admin/categories':
        require_once __DIR__ . '/backend/categories/index.php';
        break;
    case '/admin/category/create':
        require_once __DIR__ . '/backend/categories/create.php';
        break;
    case '/admin/category/edit':
        require_once __DIR__ . '/backend/categories/edit.php';
        break;
    case '/admin/category/delete':
        require_once __DIR__ . '/backend/categories/delete.php';
        break;

    // blog route
    case '/admin/blogs':
        require_once __DIR__ . '/backend/blogs/index.php';
        break;
    case '/admin/blog/create':
        require_once __DIR__ . '/backend/blogs/create.php';
        break;
    case '/admin/blog/edit':
        require_once __DIR__ . '/backend/blogs/edit.php';
        break;
    case '/admin/blog/delete':
        require_once __DIR__ . '/backend/blogs/delete.php';
        break;


    // member route 
    case '/admin/members':
        require_once __DIR__ . '/backend/members/index.php';
        break;

    case '/admin/members/create':
        require_once __DIR__ . '/backend/members/create.php';
        break;
    
    case '/admin/members/edit':
        require_once __DIR__ . '/backend/members/edit.php';
        break;

    case '/admin/members/delete':
        require_once __DIR__ . '/backend/members/delete.php';
        break;


    case '/admin/members/vdp':
        require_once __DIR__ . '/backend/members/vdp.php';
        break;

    case '/admin/members/anser':
        require_once __DIR__ . '/backend/members/anser.php';
        break;

    case '/admin/members/undefined':
        require_once __DIR__ . '/backend/members/undefined.php';
        break;



    // group route
    case '/admin/groups':
        require_once __DIR__ . '/backend/groups/index.php';
        break;
    case '/admin/groups/create':
        require_once __DIR__ . '/backend/groups/create.php';
        break;
    case '/admin/groups/edit':
        require_once __DIR__ . '/backend/groups/edit.php';
        break;


    // bulk upload route
    case '/admin/bulk/upload':
        require_once __DIR__ . '/backend/bulk/index.php';
        break;
    case '/admin/bulk/list':
        require_once __DIR__ . '/backend/bulk/list.php';
        break;

    case '/admin/bulk/preview':
        require_once __DIR__ . '/backend/bulk/preview.php';
        break;

    // run migration
    case '/admin/db-migration':
        require_once __DIR__ . '/backend/migrations/migrate.php';
        break;

    default:
        http_response_code(404);
        require_once __DIR__ . '/frontend/404.php';
        break;
}
