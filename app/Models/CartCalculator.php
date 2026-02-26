<?php
namespace App\Models;

class CartCalculator {
    private float $tvaRate = 0.20; // 20% selon le sujet

    // Calcule le total Hors Taxe du panier
    public function totalHT(array $items): float {
        $total = 0;
        foreach ($items as $item) {
            if (is_array($item) && isset($item['price'], $item['qty'])) {
                $total += $item['price'] * $item['qty'];
            }
        }
        return $total;
    }

   // Détermine le taux de remise selon le profil et le montant
    public function getDiscountRate(string $clientType, float $totalHT): float {
        // Utilisation du 'match' (PHP 8+) comme suggéré dans ton cours
        $rate = match ($clientType) {
            'student' => 0.20,
            'loyal'   => 0.10,
            default   => 0.00,
        };

        // Bonus supplémentaire de 15% si achat > 1000
        if ($totalHT > 1000) {
            $rate += 0.15;
        }

        // Plafonnement à 30% (Règle métier)
        return min($rate, 0.30);
    }

   // Gère l'application des codes promotionnels.
    public function applyPromo(string $promoCode, float $totalAfterDiscount, string $typeClient): array
    {
        $code = trim($promoCode);
        $promoAmount = 0.0;
        $freeShipping = false;
        $message = "";

        switch ($code) {
            case 'WELCOME10':
                $promoAmount = min($totalAfterDiscount * 0.10, 150.0);
                $message = "Code WELCOME10 appliqué (-10%, max 150 DH).";
                break;
            case 'FREESHIP':
                $freeShipping = true;
                $message = "Livraison gratuite activée !";
                break;
            case 'VIP25':
                if ($typeClient === 'loyal') {
                    $promoAmount = $totalAfterDiscount * 0.25;
                    $message = "Code VIP25 appliqué (-25%).";
                } else {
                    $message = "Code VIP25 réservé aux clients fidèles.";
                }
                break;
            default:
                if (!empty($code)) {
                    $message = "Code promo invalide.";
                }
                break;
        }

        return [
            "promoAmount" => $promoAmount,
            "freeShipping" => $freeShipping,
            "message" => $message
        ];
    }

    // Consolide tous les calculs pour générer une facture finale complète.
    public function calculateInvoice(float $totalHT, float $discountRate, float $promoAmount, float $shipping): array
    {
        $discountAmount = $totalHT * $discountRate;
        $totalAfterDiscount = $totalHT - $discountAmount;
        $baseForTva = $totalAfterDiscount - $promoAmount;
        $tva = $baseForTva * $this->tvaRate;
        $totalTTC = $baseForTva + $tva + $shipping;

        return [
            'totalHT' => $totalHT,
            'discountAmount' => $discountAmount,
            'promoAmount' => $promoAmount,
            'totalAfterDiscount' => $totalAfterDiscount,
            'shipping' => $shipping,
            'tva' => $tva,
            'totalTTC' => $totalTTC
        ];
    }
}