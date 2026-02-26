<?php
namespace App\Controllers;

use App\Models\Product;

class ProductController extends BaseController
{
    private $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    public function list()
    {
        $products = $this->productModel->getAll();
        $flash_message = $_SESSION['flash_message'] ?? null;
        unset($_SESSION['flash_message']);

        $this->render('products', [
            'products' => $products,
            'flash_message' => $flash_message
        ]);
    }

    public function addToCart()
    {
        $productId = $_POST['product_id'] ?? null;
        $quantityToAdd = (int)($_POST['quantity'] ?? 1);

        if (!$productId || $quantityToAdd <= 0) {
            header('Location: /');
            exit;
        }

        $product = $this->productModel->getById($productId);

        if ($product) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            $itemIndex = -1;
            foreach ($_SESSION['cart'] as $index => $item) {
                if ($item['name'] === $product['name']) {
                    $itemIndex = $index;
                    break;
                }
            }

            $currentQtyInCart = ($itemIndex !== -1) ? $_SESSION['cart'][$itemIndex]['qty'] : 0;

            if (($currentQtyInCart + $quantityToAdd) > $product['stock']) {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'message' => 'Stock insuffisant pour le produit "' . htmlspecialchars($product['name']) . '". ' . $product['stock'] . ' article(s) disponible(s).'
                ];
            } else {
                if ($itemIndex !== -1) {
                    $_SESSION['cart'][$itemIndex]['qty'] += $quantityToAdd;
                } else {
                    $_SESSION['cart'][] = [
                        'name' => $product['name'],
                        'price' => (float)$product['price'],
                        'qty' => $quantityToAdd
                    ];
                }
            }
        }

        header('Location: /');
        exit;
    }
}