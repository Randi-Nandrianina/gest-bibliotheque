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
