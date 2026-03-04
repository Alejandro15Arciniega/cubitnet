<?php
// nav_helper.php - Utilidad mínima de navegación sin tocar diseño/CSS
// Obtiene el nombre del archivo actual (e.g., w1.php)
$currentPage = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

/**
 * Devuelve 'active' si la página actual coincide con $page.
 * No altera estilos existentes; se asume que la clase 'active' ya está estilizada en tu CSS.
 */
function is_active(string $page, string $currentPage): string {
    return $currentPage === $page ? 'active' : '';
}

/**
 * Devuelve 'active' si la página actual está dentro del grupo dado.
 * Útil para marcar "Colaboración" activo en w3–w6.
 */
function is_active_group(array $pages, string $currentPage): string {
    return in_array($currentPage, $pages, true) ? 'active' : '';
}
