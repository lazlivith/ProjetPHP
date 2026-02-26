<?php
declare(strict_types=1);

session_start();

// Autoloader (à remplacer par un autoloader PSR-4 complet si possible)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;

use App\Controllers\CheckoutController;
use App\Controllers\TransactionController;
use App\Controllers\ProductController;

$router = new Router();


$router->add('GET', '/', [ProductController::class, 'list']);

// Routes du panier
$router->add('GET', '/cart', [CheckoutController::class, 'show']);
$router->add('POST', '/cart', [CheckoutController::class, 'show']);
$router->add('POST', '/calculate', [CheckoutController::class, 'calculate']);
$router->add('GET', '/empty-cart', [CheckoutController::class, 'emptyCart']);
$router->add('GET', '/reset', [CheckoutController::class, 'reset']);

// Routes de transaction
$router->add('POST', '/confirm', [TransactionController::class, 'confirm']);
$router->add('GET', '/history', [TransactionController::class, 'history']);
$router->add('GET', '/details', [TransactionController::class, 'details']);

// Routes produits
$router->add('POST', '/add-to-cart', [ProductController::class, 'addToCart']);

$router->dispatch();