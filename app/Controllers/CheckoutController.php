<?php
namespace App\Controllers;

use App\Models\CartCalculator;

class CheckoutController extends BaseController
{
    public function __construct()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    // Méthode pour afficher la page de checkout
    public function show()
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Gestion de la mise à jour des quantités
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
            $this->updateCart();
        }

        $this->render('checkout', [
            'cart' => $_SESSION['cart'],
            'csrf_token' => $_SESSION['csrf_token']
        ]);
    }

    private function updateCart()
    {
        if (!isset($_POST['qty']) || !is_array($_POST['qty'])) return;
        
        foreach ($_POST['qty'] as $index => $qty) {
            if (isset($_SESSION['cart'][$index])) {
                $_SESSION['cart'][$index]['qty'] = max(0, (int)$qty);
            }
        }
        // Rediriger pour éviter la resoumission du formulaire en cas de F5
        header('Location: /cart');
        exit;
    }

    // Méthode pour calculer la facture et afficher la page de confirmation
    public function calculate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
            header('Location: /cart');
            exit;
        }

        $cart = $_SESSION['cart'] ?? [];
        $customerName = filter_input(INPUT_POST, 'customer_name', FILTER_SANITIZE_SPECIAL_CHARS) ?: 'Anonyme';
        $deliveryAddress = filter_input(INPUT_POST, 'delivery_address', FILTER_SANITIZE_SPECIAL_CHARS) ?: 'Non fournie';
        $phoneNumber = filter_input(INPUT_POST, 'phone_number', FILTER_SANITIZE_SPECIAL_CHARS) ?: 'Non fourni';
        $typeClient = filter_input(INPUT_POST, 'typeClient', FILTER_SANITIZE_SPECIAL_CHARS) ?: 'standard';
        $promoCode = filter_input(INPUT_POST, 'promoCode', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
        $isFreeShippingSelected = isset($_POST['freeShipping']);

        $calculator = new CartCalculator();

        $totalHT = $calculator->totalHT($cart);
        $discountRate = $calculator->getDiscountRate($typeClient, $totalHT);
        $totalAfterDiscount = $totalHT - ($totalHT * $discountRate);
        $promoResult = $calculator->applyPromo($promoCode, $totalAfterDiscount, $typeClient);
        
        $shippingCost = ($isFreeShippingSelected || $promoResult['freeShipping']) ? 0.0 : 35.0;

        $invoice = $calculator->calculateInvoice(
            $totalHT,
            $discountRate,
            $promoResult['promoAmount'],
            $shippingCost
        );

        // Stocker les résultats en session pour la page de confirmation
        $_SESSION['invoice'] = $invoice;
        $_SESSION['client_data'] = [
            'customer_name' => $customerName,
            'delivery_address' => $deliveryAddress,
            'phone_number' => $phoneNumber,
            'typeClient' => $typeClient,
            'promoCode' => $promoCode
        ];
        $_SESSION['promo_message'] = $promoResult['message'];

        $this->render('confirm', [
            'invoice' => $invoice,
            'promo_message' => $_SESSION['promo_message'],
            'csrf_token' => $_SESSION['csrf_token']
        ]);
    }

    /**
     * Vide uniquement le panier, en conservant le reste de la session.
     */
    public function emptyCart()
    {
        unset($_SESSION['cart']);
        // On redirige vers la page du panier pour voir le résultat
        header('Location: /cart');
        exit;
    }

    // Méthode pour réinitialiser le panier
    public function reset()
    {
        unset($_SESSION['cart']);
        unset($_SESSION['invoice']);
        unset($_SESSION['client_data']);
        unset($_SESSION['promo_message']);
        header('Location: /');
        exit;
    }
}