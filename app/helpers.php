<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function user(): ?array { return $_SESSION['user'] ?? null; }

// Exige une connexion, et éventuellement un rôle précis.
function require_login(?string $role = null): void {
    if (!user()) { Flight::redirect('/login'); exit; }
    if ($role && user()['role'] !== $role) {
        Flight::halt(403, 'Accès refusé : rôle « ' . $role . ' » requis.');
    }
}

function csrf_token(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
}
function check_csrf(): void {
    $t = Flight::request()->data->csrf ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $t)) Flight::halt(400, 'Jeton CSRF invalide.');
}

// Rend une vue dans le gabarit commun.
function page(string $view, array $data = [], string $title = 'Bibliothèque'): void {
    Flight::render($view, $data, 'body');
    Flight::render('layout', ['title' => $title]);
}

// =====================================================================
// Niveau 2 : rôles, argent, statuts, tri / filtres / pagination
// =====================================================================
const CURRENCY = 'Ar';   // changer ici pour une autre unité monétaire

function is_admin(): bool { return (user()['role'] ?? '') === 'admin'; }   // "gestionnaire"

function money($n): string { return number_format((int)$n, 0, ',', ' ') . ' ' . CURRENCY; }

const ORDER_STATUSES = ['draft' => 'Brouillon', 'validated' => 'Validée', 'delivered' => 'Livrée', 'cancelled' => 'Annulée'];
function status_label(string $s): string { return ORDER_STATUSES[$s] ?? $s; }

// Changements de statut permis depuis $status.
//   brouillon -> validée (propriétaire ou gestionnaire) ; annulation réservée au gestionnaire
//   validée   -> livrée / annulée (gestionnaire seulement) ; livrée et annulée sont définitives
function allowed_transitions(string $status, bool $isAdmin): array {
    return match ($status) {
        'draft'     => $isAdmin ? ['validated', 'cancelled'] : ['validated'],
        'validated' => $isAdmin ? ['delivered', 'cancelled'] : [],
        default     => [],
    };
}

// Recalcule le total d'une commande à partir de ses lignes (à appeler après chaque modification).
function recalc_total(int $orderId): void {
    db()->prepare('UPDATE orders SET total = COALESCE(
                       (SELECT SUM(quantity * unit_price) FROM order_lines WHERE order_id = ?), 0)
                   WHERE id = ?')->execute([$orderId, $orderId]);
}

function current_path(): string { return strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/'; }

// Chaîne de requête = paramètres actuels + modifications ; null/'' retire le paramètre.
function qs(array $changes = []): string {
    $p = array_filter(array_merge($_GET, $changes), fn($v) => $v !== null && $v !== '');
    return $p ? '?' . http_build_query($p) : '';
}

// Tri : liste blanche de colonnes (clé d'URL => fragment SQL). Renvoie [clé, sens, "col SENS"].
function order_by(array $allowed, string $default, string $defaultDir = 'asc'): array {
    $sort = $_GET['sort'] ?? $default;
    if (!isset($allowed[$sort])) $sort = $default;
    $dir = strtolower((string)($_GET['dir'] ?? $defaultDir)) === 'desc' ? 'desc' : 'asc';
    return [$sort, $dir, $allowed[$sort] . ' ' . strtoupper($dir)];
}

function sort_link(string $label, string $col, string $sort, string $dir): string {
    $next  = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
    $arrow = $sort === $col ? ($dir === 'asc' ? ' ▲' : ' ▼') : '';
    return '<a href="' . e(current_path() . qs(['sort' => $col, 'dir' => $next, 'page' => null])) . '">' . e($label) . $arrow . '</a>';
}

function paginate(int $total, int $per = 20): array {
    $pages = max(1, (int)ceil($total / $per));
    $page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
    return ['page' => $page, 'pages' => $pages, 'per' => $per, 'offset' => ($page - 1) * $per, 'total' => $total];
}

function pager(array $p): string {
    if ($p['pages'] <= 1) return '';
    $h = '<p class="pager">';
    if ($p['page'] > 1) $h .= '<a href="' . e(current_path() . qs(['page' => $p['page'] - 1])) . '">« Précédent</a> ';
    $h .= 'Page ' . (int)$p['page'] . ' / ' . (int)$p['pages'];
    if ($p['page'] < $p['pages']) $h .= ' <a href="' . e(current_path() . qs(['page' => $p['page'] + 1])) . '">Suivant »</a>';
    return $h . '</p>';
}
