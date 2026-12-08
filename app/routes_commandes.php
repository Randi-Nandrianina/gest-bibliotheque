<?php
// Étape 2 : commandes et lignes de commande.
// Étape 3 : tri, recherche, filtres (statut, dates) et pagination côté serveur.
//
// Règles :
//  - le prix unitaire est COPIÉ dans la ligne (unit_price) : changer le prix d'un produit plus tard ne modifie pas les commandes passées ;
//  - le total est recalculé (recalc_total) après chaque modification des lignes ;
//  - les lignes ne sont modifiables qu'en brouillon ;
//  - passage à « validée » : le stock est décrémenté (refus si stock insuffisant) ; annuler une commande validée le restitue ;
//  - un utilisateur ne voit et ne modifie que SES commandes ; le gestionnaire (admin) voit tout et seul il annule / livre.

// Charge une commande ; 404 si absente, 403 si elle appartient à un autre utilisateur (sauf gestionnaire).
function load_order($id): array {
    $st = db()->prepare('SELECT o.*, c.nom AS client_nom, c.prenom AS client_prenom, u.login AS user_login
                         FROM orders o
                         JOIN clients c ON c.id = o.client_id
                         JOIN users u ON u.id = o.user_id
                         WHERE o.id = ?');
    $st->execute([$id]);
    $o = $st->fetch();
    if (!$o) Flight::halt(404, 'Commande introuvable.');
    if (!is_admin() && (int)$o['user_id'] !== (int)user()['id']) {
        Flight::halt(403, 'Accès refusé : cette commande appartient à un autre utilisateur.');
    }
    return $o;
}
function load_draft_order($id): array {
    $o = load_order($id);
    if ($o['status'] !== 'draft') Flight::halt(409, 'Seule une commande en brouillon peut être modifiée.');
    return $o;
}
function render_order_form(?string $erreur, array $old = []): void {
    page('orders/form', [
        'clients'  => db()->query('SELECT id, nom, prenom FROM clients ORDER BY nom, prenom')->fetchAll(),
        'products' => db()->query('SELECT id, name, price, stock FROM products ORDER BY name')->fetchAll(),
        'erreur'   => $erreur, 'old' => $old,
    ], 'Nouvelle commande');
}

// ---------- Liste (tri / recherche / filtres / pagination) ----------
Flight::route('GET /commandes', function () {
    require_login();
    $q      = trim((string)($_GET['q'] ?? ''));
    $statut = (string)($_GET['statut'] ?? '');
    $from   = (string)($_GET['from'] ?? '');
    $to     = (string)($_GET['to'] ?? '');
    $isDate = fn($d) => (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $d);

    $where = []; $args = [];
    if (!is_admin())                    { $where[] = 'o.user_id = :uid'; $args[':uid'] = (int)user()['id']; }
    if ($q !== '')                      { $where[] = '(c.nom LIKE :q OR c.prenom LIKE :q OR CAST(o.id AS TEXT) LIKE :q)'; $args[':q'] = "%$q%"; }
    if (isset(ORDER_STATUSES[$statut])) { $where[] = 'o.status = :st'; $args[':st'] = $statut; } else { $statut = ''; }
    if ($isDate($from))                 { $where[] = 'date(o.created_at) >= :from'; $args[':from'] = $from; } else { $from = ''; }
    if ($isDate($to))                   { $where[] = 'date(o.created_at) <= :to';   $args[':to']   = $to;   } else { $to = ''; }
    $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    [$sort, $dir, $orderSql] = order_by(
        ['id' => 'o.id', 'client' => 'c.nom', 'status' => 'o.status', 'total' => 'o.total', 'date' => 'o.created_at'],
        'date', 'desc');

    $st = db()->prepare("SELECT COUNT(*) FROM orders o JOIN clients c ON c.id = o.client_id $w");
    $st->execute($args);
    $p = paginate((int)$st->fetchColumn());

    $st = db()->prepare("SELECT o.*, c.nom AS client_nom, c.prenom AS client_prenom, u.login AS user_login
                         FROM orders o
                         JOIN clients c ON c.id = o.client_id
                         JOIN users u ON u.id = o.user_id
                         $w ORDER BY $orderSql, o.id
                         LIMIT " . (int)$p['per'] . " OFFSET " . (int)$p['offset']);
    $st->execute($args);

    page('orders/list', [
        'rows' => $st->fetchAll(), 'p' => $p, 'q' => $q, 'statut' => $statut, 'from' => $from, 'to' => $to,
        'sort' => $sort, 'dir' => $dir,
        'filtered' => ($q !== '' || $statut !== '' || $from !== '' || $to !== ''),
    ], 'Commandes');
});

// ---------- Création d'une commande avec plusieurs lignes ----------
Flight::route('GET /commandes/new', function () {
    require_login();
    render_order_form(null);
});
Flight::route('POST /commandes', function () {
    require_login(); check_csrf();
    $clientId = (int)($_POST['client_id'] ?? 0);
    $pids = (array)($_POST['product_id'] ?? []);
    $qtys = (array)($_POST['quantity'] ?? []);

    // Regroupe les lignes par produit (un même produit saisi deux fois = quantités additionnées)
    $lines = [];
    foreach ($pids as $i => $pid) {
        $pid = (int)$pid; $qty = (int)($qtys[$i] ?? 0);
        if ($pid <= 0 || $qty < 1) continue;
        $lines[$pid] = ($lines[$pid] ?? 0) + $qty;
    }

    $pdo = db();
    $st = $pdo->prepare('SELECT COUNT(*) FROM clients WHERE id = ?');
    $st->execute([$clientId]);
    if (!$st->fetchColumn()) return render_order_form('Choisissez un client.', ['client_id' => $clientId]);
    if (!$lines)            return render_order_form('Ajoutez au moins une ligne (produit et quantité ≥ 1).', ['client_id' => $clientId]);

    $prices = [];
    $st = $pdo->prepare('SELECT price FROM products WHERE id = ?');
    foreach ($lines as $pid => $qty) {
        $st->execute([$pid]);
        $price = $st->fetchColumn();
        if ($price === false) return render_order_form('Produit invalide.', ['client_id' => $clientId]);
        $prices[$pid] = (int)$price;       // prix copié dans la ligne
    }

    $pdo->beginTransaction();
    try {
        $pdo->prepare("INSERT INTO orders (client_id, user_id, status, total) VALUES (?,?, 'draft', 0)")
            ->execute([$clientId, (int)user()['id']]);
        $oid = (int)$pdo->lastInsertId();
        $ins = $pdo->prepare('INSERT INTO order_lines (order_id, product_id, quantity, unit_price) VALUES (?,?,?,?)');
        foreach ($lines as $pid => $qty) $ins->execute([$oid, $pid, $qty, $prices[$pid]]);
        recalc_total($oid);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
    Flight::redirect('/commandes/' . $oid);
});

// ---------- Détail ----------
Flight::route('GET /commandes/@id', function ($id) {
    require_login();
    $o = load_order($id);
    $st = db()->prepare('SELECT ol.*, p.name FROM order_lines ol JOIN products p ON p.id = ol.product_id
                         WHERE ol.order_id = ? ORDER BY p.name');
    $st->execute([$o['id']]);
    page('orders/show', [
        'o' => $o, 'lines' => $st->fetchAll(),
        'products'    => db()->query('SELECT id, name, price, stock FROM products ORDER BY name')->fetchAll(),
        'editable'    => $o['status'] === 'draft',
        'transitions' => allowed_transitions($o['status'], is_admin()),
    ], 'Commande n° ' . (int)$o['id']);
});

// ---------- Lignes (brouillon seulement) ----------
Flight::route('POST /commandes/@id/lignes', function ($id) {
    require_login(); check_csrf();
    $o = load_draft_order($id);
    $pid = (int)($_POST['product_id'] ?? 0);
    $qty = (int)($_POST['quantity'] ?? 0);
    if ($qty < 1) Flight::halt(400, 'Quantité invalide.');
    $st = db()->prepare('SELECT price FROM products WHERE id = ?');
    $st->execute([$pid]);
    $price = $st->fetchColumn();
    if ($price === false) Flight::halt(400, 'Produit invalide.');
    // Même produit déjà présent : on additionne les quantités (le prix de la 1re ligne est conservé)
    db()->prepare('INSERT INTO order_lines (order_id, product_id, quantity, unit_price) VALUES (?,?,?,?)
                   ON CONFLICT(order_id, product_id) DO UPDATE SET quantity = quantity + excluded.quantity')
        ->execute([$o['id'], $pid, $qty, (int)$price]);
    recalc_total((int)$o['id']);
    Flight::redirect('/commandes/' . (int)$o['id']);
});
Flight::route('POST /commandes/@id/lignes/@lid', function ($id, $lid) {
    require_login(); check_csrf();
    $o = load_draft_order($id);
    $qty = (int)($_POST['quantity'] ?? 0);
    if ($qty < 1) Flight::halt(400, 'Quantité invalide.');
    db()->prepare('UPDATE order_lines SET quantity = ? WHERE id = ? AND order_id = ?')->execute([$qty, $lid, $o['id']]);
    recalc_total((int)$o['id']);
    Flight::redirect('/commandes/' . (int)$o['id']);
});
Flight::route('POST /commandes/@id/lignes/@lid/delete', function ($id, $lid) {
    require_login(); check_csrf();
    $o = load_draft_order($id);
    db()->prepare('DELETE FROM order_lines WHERE id = ? AND order_id = ?')->execute([$lid, $o['id']]);
    recalc_total((int)$o['id']);
    Flight::redirect('/commandes/' . (int)$o['id']);
});

// ---------- Changement de statut ----------
Flight::route('POST /commandes/@id/statut', function ($id) {
    require_login(); check_csrf();
    $o  = load_order($id);
    $to = (string)($_POST['to'] ?? '');
    if (!in_array($to, allowed_transitions($o['status'], is_admin()), true)) {
        Flight::halt(409, 'Changement de statut non autorisé.');
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $st = $pdo->prepare('SELECT ol.product_id, ol.quantity, p.name
                             FROM order_lines ol JOIN products p ON p.id = ol.product_id WHERE ol.order_id = ?');
        $st->execute([$o['id']]);
        $lines = $st->fetchAll();

        if ($to === 'validated') {
            if (!$lines) { $pdo->rollBack(); Flight::halt(409, 'Une commande vide ne peut pas être validée.'); }
            $dec = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
            foreach ($lines as $l) {
                $dec->execute([$l['quantity'], $l['product_id'], $l['quantity']]);
                if ($dec->rowCount() !== 1) {
                    $pdo->rollBack();
                    Flight::halt(409, 'Stock insuffisant pour « ' . $l['name'] . ' ».');
                }
            }
        } elseif ($to === 'cancelled' && $o['status'] === 'validated') {
            $inc = $pdo->prepare('UPDATE products SET stock = stock + ? WHERE id = ?');
            foreach ($lines as $l) $inc->execute([$l['quantity'], $l['product_id']]);
        }

        $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$to, $o['id']]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
    Flight::redirect('/commandes/' . (int)$o['id']);
});
