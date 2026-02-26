<?php
namespace App\Controllers;

use App\Models\TransactionRepository;

class TransactionController extends BaseController
{
    /**
     * Affiche la page de l'historique des transactions.
     */
    public function history()
    {
        $repo = new TransactionRepository();

        // Récupérer le terme de recherche depuis l'URL
        $searchTerm = filter_input(INPUT_GET, 'customer_name', FILTER_SANITIZE_SPECIAL_CHARS);

        if (!empty($searchTerm)) {
            // Si un terme de recherche est fourni, on filtre
            $transactions = $repo->findByCustomerName($searchTerm);
        } else {
            // Sinon, on affiche les dernières transactions
            $transactions = $repo->findLast(20);
        }

        $this->render('history', [
            'transactions' => $transactions,
            'searchTerm' => $searchTerm ?? '' // Passer le terme de recherche à la vue
        ]);
    }

    /**
     * Affiche les détails d'une transaction.
     */
    public function details()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /history');
            exit;
        }

        $repo = new TransactionRepository();
        $transaction = $repo->findById($id);

        if (!$transaction) {
            echo "Transaction introuvable.";
            return;
        }

        $this->render('details', [
            'transaction' => $transaction
        ]);
    }

    /**
     * Confirme la commande et l'enregistre en base de données.
     */
    public function confirm()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['invoice']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
            header('Location: /cart');
            exit;
        }

        $invoice = $_SESSION['invoice'];
        $clientData = $_SESSION['client_data'];
        $cart = $_SESSION['cart'];

        $repo = new TransactionRepository();

        $transactionData = [
            'customer_name' => $clientData['customer_name'],
            'delivery_address' => $clientData['delivery_address'],
            'phone_number' => $clientData['phone_number'],
            'client_type' => $clientData['typeClient'],
            'total_ht' => $invoice['totalHT'],
            'discount_amount' => $invoice['discountAmount'],
            'promo_code' => $clientData['promoCode'],
            'promo_amount' => $invoice['promoAmount'],
            'shipping_cost' => $invoice['shipping'],
            'status' => 'payé',
            'total_ttc' => $invoice['totalTTC']
        ];

        try {
            $transactionId = $repo->saveTransaction($transactionData);
            $repo->saveItems($transactionId, $cart);

            // Vider la session après confirmation
            unset($_SESSION['invoice'], $_SESSION['client_data'], $_SESSION['promo_message'], $_SESSION['cart']);
            header('Location: /history');
            exit;
        } catch (\Exception $e) {
            // En production, on loggerait l'erreur
            die("Erreur lors de la sauvegarde : " . $e->getMessage());
        }
    }

}