# Smart Discount Engine+

## Présentation
Smart Discount Engine+ est une boutique en ligne moderne avec un moteur intelligent de calcul de prix, basé sur une architecture MVC stricte.

## Fonctionnalités principales
- Calcul dynamique des remises selon le profil client et le montant du panier
- Gestion et validation des codes promotionnels
- Calcul précis de la TVA
- Frais de livraison ajustables
- Historique des transactions et détails de facture
- Interface web moderne et responsive
- Sécurité renforcée (CSRF, validation, protection XSS)

## Structure du projet
```
/app
  /Controllers
  /Models
  /Views
  /Config
  /Core
/public
  index.php
  assets/
/database.sql
```

## Installation
1. Cloner le projet
2. Importer le fichier `database.sql` dans MySQL
3. Lancer le serveur PHP :
   ```
   php -S localhost:8000 -t public
   ```
4. Accéder à http://localhost:8000/

## Utilisation
- Naviguer sur la page produits
- Ajouter des produits au panier
- Calculer la facture avec remises, codes promo, livraison
- Confirmer la commande et consulter l’historique

## Technologies
- PHP 8
- MySQL
- PDO
- HTML/CSS (aucune librairie externe)

## Auteur
Projet B2 - Smart Discount Engine+
