# Documentation des fichiers et méthodes du projet Smart Discount Engine+

## Structure des dossiers

- **/public**
  - `index.php` : Point d'entrée unique de l'application, initialise le routeur, démarre la session, charge les contrôleurs et les vues.
  - `assets/` : Fichiers statiques (CSS, images).

- **/app/Controllers**
  - `BaseController.php` : Contrôleur parent, contient la méthode `render()` pour charger les vues avec le layout principal.
  - `CheckoutController.php` :
    - `show()` : Affiche la page du panier (checkout), gère l'affichage et la modification du panier.
    - `calculate()` : Traite le formulaire client, applique les remises, codes promo, calcule la facture et affiche l'aperçu.
    - `reset()` : Réinitialise le panier et redirige vers la page d'accueil.
  - `TransactionController.php` :
    - `confirm()` : Enregistre la transaction en base, vide le panier, affiche un message de confirmation.
    - `history()` : Affiche l'historique des transactions de l'utilisateur.
    - `details()` : Affiche les détails d'une transaction spécifique (facture).
    - `render()` : (hérité de BaseController) pour charger les vues.
  - `ProductController.php` :
    - `list()` : Affiche la liste des produits disponibles.
    - `addToCart()` : Ajoute un produit au panier (session).

- **/app/Models**
  - `CartCalculator.php` :
    - `totalHT($cart)` : Calcule le total hors taxes du panier.
    - `getDiscountRate($typeClient, $totalHT)` : Retourne le taux de remise selon le profil client et le montant.
    - `applyPromo($promoCode, $totalAfterDiscount, $typeClient)` : Applique un code promo et retourne le montant de la promo, la livraison gratuite, et un message.
    - `calculateInvoice($totalHT, $discountRate, $promoAmount, $shipping)` : Calcule la facture finale (remises, promo, TVA, livraison, total TTC).
  - `Product.php` :
    - `getAll()` : Retourne tous les produits de la base.
    - `getById($id)` : Retourne un produit par son id.
  - `TransactionRepository.php` :
    - `saveTransaction(...)` : Enregistre une transaction en base.
    - `saveItems(...)` : Enregistre les articles d'une transaction.
    - `findLast($limit)` : Retourne les dernières transactions.
    - `findById($id)` : Retourne une transaction par son id.

- **/app/Views**
  - `checkout.php` : Vue du panier, formulaire client, affichage des sous-totaux.
  - `confirm.php` : Vue d'aperçu de la facture avant confirmation.
  - `history.php` : Vue de l'historique des transactions.
  - `details.php` : Vue des détails d'une transaction (facture).
  - `products.php` : Vue de la liste des produits.
  - `layout/main.php` : Layout principal (header, footer, navigation).
  - `pdf_invoice.php` : Vue utilisée pour générer la facture PDF.

- **/app/Core**
  - `Router.php` : Routeur personnalisé, gère la correspondance entre les URLs et les contrôleurs/méthodes.

- **/app/Config**
  - `Database.php` : Configuration de la connexion à la base de données (si utilisé).

- **/database.sql** : Script SQL pour créer les tables nécessaires (transactions, transaction_items, product).

## Résumé des méthodes principales
- **Contrôleurs** : orchestrent les actions utilisateur, appellent les modèles, chargent les vues.
- **Modèles** : centralisent la logique métier et l'accès aux données.
- **Vues** : affichent les données préparées, sans logique métier ni SQL.

Chaque méthode est documentée dans son fichier source pour plus de détails.
