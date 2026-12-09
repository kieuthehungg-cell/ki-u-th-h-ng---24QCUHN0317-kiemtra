<?php
// Front controller: điều hướng theo tham số ?action=
session_start();
require_once __DIR__ . '/controllers/ProductController.php';

$controller = new ProductController();
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'create': $controller->create(); break;
    case 'store':  $controller->store();  break;
    case 'edit':   $controller->edit();   break;
    case 'update': $controller->update(); break;
    case 'delete': $controller->delete(); break;
    default:       $controller->index();
}
