<?php
/**
 * API Router for Ajax requests
 */

require_once __DIR__ . '/app/Models/ProductRepository.php';
require_once __DIR__ . '/app/Controllers/ProductController.php';

use App\Controllers\ProductController;

$controller = new ProductController();
$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

switch ($action) {
    case 'store':
        $controller->store();
        break;
    case 'update':
        $controller->update();
        break;
    case 'delete':
        $controller->destroy();
        break;
    case 'list':
    default:
        $controller->index();
        break;
}
