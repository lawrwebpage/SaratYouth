<?php
session_start();

require_once __DIR__ . '/config/config.php';

spl_autoload_register(function ($class_name) {
    $file_name = lcfirst($class_name) . '.php';
    
    $paths = [
        __DIR__ . '/controllers/' . $file_name,
        __DIR__ . '/models/' . $file_name,
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

 //router
$controller = $_GET['controller'] ?? 'auth';
$action = $_GET['action'] ?? 'login';

//controller names to class names
$controller_map = [
    'auth' => 'AuthController',
    'post' => 'PostController',
    'issue' => 'IssueController',
    'mail' => 'MailController',
    'admin' => 'AdminController',
    'chart' => 'ChartController',
    'user' => 'UserController'
];

$controller_class = $controller_map[$controller] ?? 'AuthController';
$controller_file = __DIR__ . '/controllers/' . lcfirst($controller_class) . '.php';

if (file_exists($controller_file)) {
    require_once $controller_file;
    
    if (class_exists($controller_class)) {
        $controller_obj = new $controller_class();
        
        if (method_exists($controller_obj, $action)) {
            $controller_obj->$action();
        } else {
            die("Action '$action' not found in controller '$controller_class'");
        }
    } else {
        die("Controller class '$controller_class' not found");
    }
} else {
    die("Controller file '$controller_file' not found");
}
?>