<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class TransactionRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    public function saveTransaction(array $data): int
    {
        $sql = "INSERT INTO transactions (customer_name, delivery_address, phone_number, client_type, total_ht, discount_amount, promo_code, promo_amount, shipping_cost, status, total_ttc) 
                VALUES (:customer_name, :delivery_address, :phone_number, :client_type, :total_ht, :discount_amount, :promo_code, :promo_amount, :shipping_cost, :status, :total_ttc)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':customer_name' => $data['customer_name'],
            ':delivery_address' => $data['delivery_address'],
            ':phone_number' => $data['phone_number'],
            ':client_type' => $data['client_type'],
            ':total_ht' => $data['total_ht'],
            ':discount_amount' => $data['discount_amount'],
            ':promo_code' => !empty($data['promo_code']) ? $data['promo_code'] : null,
            ':promo_amount' => $data['promo_amount'],
            ':shipping_cost' => $data['shipping_cost'],
            ':status' => $data['status'],
            ':total_ttc' => $data['total_ttc']
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function saveItems(int $transactionId, array $items): void
    {
        $sql = "INSERT INTO transaction_items (transaction_id, name, price, qty) VALUES (:tid, :name, :price, :qty)";
        $stmt = $this->pdo->prepare($sql);

        foreach ($items as $item) {
            $stmt->execute([
                ':tid' => $transactionId,
                ':name' => $item['name'],
                ':price' => $item['price'],
                ':qty' => $item['qty']
            ]);
        }
    }

    public function findLast(int $limit = 10): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM transactions ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findByCustomerName(string $name): array
    {
        // Utilisation de LIKE pour une recherche partielle
        $searchTerm = '%' . $name . '%';
        $stmt = $this->pdo->prepare("SELECT * FROM transactions WHERE customer_name LIKE :name ORDER BY created_at DESC");
        $stmt->execute([':name' => $searchTerm]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM transactions WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $transaction = $stmt->fetch();

        if (!$transaction) return null;

        $stmtItems = $this->pdo->prepare("SELECT * FROM transaction_items WHERE transaction_id = :id");
        $stmtItems->execute([':id' => $id]);
        $transaction['items'] = $stmtItems->fetchAll();

        return $transaction;
    }
}