<?php
session_start();
require_once __DIR__ . '/../app/models/ProductModel.php';

$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Xác định controller
$controllerName = !empty($url[0])
    ? ucfirst($url[0]) . 'Controller'
    : 'DefaultController';

// Xác định action
$action = !empty($url[1])
    ? $url[1]
    : 'index';

// Đường dẫn controller
$controllerPath = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

// Kiểm tra controller tồn tại
if (!file_exists($controllerPath)) {
    die('Controller not found');
}

// Load controller
require_once $controllerPath;

// Tạo object controller
$controller = new $controllerName();

// Kiểm tra action tồn tại
if (!method_exists($controller, $action)) {
    die('Action not found');
}

// Gọi action
call_user_func_array([$controller, $action], array_slice($url, 2));