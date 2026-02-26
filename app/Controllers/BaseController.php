<?php
namespace App\Controllers;

/**
 * Contrôleur de base pour partager la logique commune, comme le rendu des vues.
 * Cette classe est 'abstract' car elle n'est pas destinée à être instanciée directement.
 */
abstract class BaseController
{
    /**
     * Affiche une vue en l'intégrant dans le layout principal.
     *
     * @param string $view Le nom du fichier de la vue (sans .php)
     * @param array $data Les données à extraire et à rendre disponibles dans la vue
     */
    protected function render(string $view, array $data = [])
    {
        // Extrait les variables du tableau $data pour les rendre accessibles directement dans la vue
        extract($data);

        // Démarre la mise en mémoire tampon de la sortie pour capturer le rendu de la vue
        ob_start();
        require __DIR__ . "/../Views/{$view}.php";
        $content = ob_get_clean();

        // Inclut le layout principal, qui utilisera la variable $content
        require __DIR__ . '/../Views/layout/main.php';
    }
}