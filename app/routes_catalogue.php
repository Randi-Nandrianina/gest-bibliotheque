<?php
// Étape 1 : catégories et produits.
// Droits : lecture pour tout utilisateur connecté, écriture réservée au gestionnaire (rôle admin).
// Étape 3 : tri, recherche, filtres et pagination côté serveur sur la liste des produits.

function categories_all(): array {
    return db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
}
function categories_with_count(): array {
    return db()->query('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS nb
                        FROM categories c ORDER BY c.name')->fetchAll();
}

// ---------- Catégories ----------
Flight::route('GET /categories', function () {
    require_login();
    page('categories/list', ['cats' => categories_with_count(), 'erreur' => null], 'Catégories');
});
Flight::route('POST /categories', function () {
    require_login('admin'); check_csrf();
    $d = Flight::request()->data;
    $name = trim((string)$d->name);
    if ($name === '') {
        $erreur = 'Le nom est obligatoire.';
    } else {
        try {
            db()->prepare('INSERT INTO categories (name, description) VALUES (?,?)')
                ->execute([$name, trim((string)$d->description) ?: null]);
            return Flight::redirect('/categories');
        } catch (PDOException $ex) {
            $erreur = 'Cette catégorie existe déjà.';
        }
    }
    page('categories/list', ['cats' => categories_with_count(), 'erreur' => $erreur], 'Catégories');
});
Flight::route('GET /categories/@id/edit', function ($id) {
    require_login('admin');
    $st = db()->prepare('SELECT * FROM categories WHERE id = ?'); $st->execute([$id]);
    $cat = $st->fetch() ?: Flight::halt(404, 'Catégorie introuvable');
    page('categories/form', ['cat' => $cat, 'erreur' => null], 'Modifier la catégorie');
});
Flight::route('POST /categories/@id', function ($id) {
    require_login('admin'); check_csrf();
    $d = Flight::request()->data;
    $cat = ['id' => (int)$id, 'name' => trim((string)$d->name), 'description' => trim((string)$d->description)];
    if ($cat['name'] === '') {
        return page('categories/form', ['cat' => $cat, 'erreur' => 'Le nom est obligatoire.'], 'Modifier la catégorie');
    }
    try {
        db()->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?')
            ->execute([$cat['name'], $cat['description'] ?: null, $id]);
    } catch (PDOException $ex) {
        return page('categories/form', ['cat' => $cat, 'erreur' => 'Cette catégorie existe déjà.'], 'Modifier la catégorie');
    }
    Flight::redirect('/categories');
});
Flight::route('POST /categories/@id/delete', function ($id) {
    require_login('admin'); check_csrf();
    try {
        db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
    } catch (PDOException $ex) {
        Flight::halt(409, 'Suppression impossible : cette catégorie contient des produits.');
    }
    Flight::redirect('/categories');
});

// ---------- Produits ----------
// Lit et valide le formulaire produit. Renvoie [données, message d'erreur ou null].
function product_input($d): array {
    $p = ['name' => trim((string)$d->name), 'description' => trim((string)$d->description),
          'price' => $d->price, 'stock' => $d->stock, 'category_id' => $d->category_id];
    $err = null;
    if ($p['name'] === '') {
        $err = 'Le nom est obligatoire.';
    } elseif (filter_var($p['price'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $err = 'Le prix doit être un entier positif ou nul.';
    } elseif (filter_var($p['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $err = 'Le stock doit être un entier positif ou nul.';
    } else {
        $st = db()->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $st->execute([$p['category_id']]);
        if (!$st->fetchColumn()) $err = 'Choisissez une catégorie valide.';
    }
    return [$p, $err];
}

Flight::route('GET /produits', function () {
    require_login();
    $q     = trim((string)($_GET['q'] ?? ''));
    $cat   = (int)($_GET['cat'] ?? 0);
    $stock = in_array($_GET['stock'] ?? '', ['ok', 'out'], true) ? $_GET['stock'] : '';

    $where = []; $args = [];
    if ($q !== '')     { $where[] = '(p.name LIKE :q OR p.description LIKE :q)'; $args[':q'] = "%$q%"; }
    if ($cat > 0)      { $where[] = 'p.category_id = :cat'; $args[':cat'] = $cat; }
    if ($stock === 'ok')  $where[] = 'p.stock > 0';
    if ($stock === 'out') $where[] = 'p.stock = 0';
    $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    [$sort, $dir, $orderSql] = order_by(
        ['name' => 'p.name', 'category' => 'c.name', 'price' => 'p.price', 'stock' => 'p.stock'], 'name');

    $st = db()->prepare("SELECT COUNT(*) FROM products p $w");
    $st->execute($args);
    $p = paginate((int)$st->fetchColumn());

    $st = db()->prepare("SELECT p.*, c.name AS category FROM products p
                         JOIN categories c ON c.id = p.category_id
                         $w ORDER BY $orderSql, p.id
                         LIMIT " . (int)$p['per'] . " OFFSET " . (int)$p['offset']);
    $st->execute($args);

    page('products/list', [
        'rows' => $st->fetchAll(), 'p' => $p, 'cats' => categories_all(),
        'q' => $q, 'cat' => $cat, 'stock' => $stock, 'sort' => $sort, 'dir' => $dir,
        'filtered' => ($q !== '' || $cat > 0 || $stock !== ''),
    ], 'Produits');
});
Flight::route('GET /produits/new', function () {
    require_login('admin');
    page('products/form', ['p' => ['id' => null, 'name' => '', 'description' => '', 'price' => 0, 'stock' => 0, 'category_id' => ''],
                           'cats' => categories_all(), 'erreur' => null], 'Nouveau produit');
});
Flight::route('POST /produits', function () {
    require_login('admin'); check_csrf();
    [$p, $err] = product_input(Flight::request()->data);
    if ($err) {
        return page('products/form', ['p' => $p + ['id' => null], 'cats' => categories_all(), 'erreur' => $err], 'Nouveau produit');
    }
    db()->prepare('INSERT INTO products (name, description, price, stock, category_id) VALUES (?,?,?,?,?)')
        ->execute([$p['name'], $p['description'] ?: null, (int)$p['price'], (int)$p['stock'], (int)$p['category_id']]);
    Flight::redirect('/produits/' . (int)db()->lastInsertId());
});
Flight::route('GET /produits/@id/edit', function ($id) {
    require_login('admin');
    $st = db()->prepare('SELECT * FROM products WHERE id = ?'); $st->execute([$id]);
    $p = $st->fetch() ?: Flight::halt(404, 'Produit introuvable');
    page('products/form', ['p' => $p, 'cats' => categories_all(), 'erreur' => null], 'Modifier le produit');
});
Flight::route('GET /produits/@id', function ($id) {
    require_login();
    $st = db()->prepare('SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
    $st->execute([$id]);
    $p = $st->fetch() ?: Flight::halt(404, 'Produit introuvable');
    page('products/show', ['p' => $p], 'Produit');
});
Flight::route('POST /produits/@id', function ($id) {
    require_login('admin'); check_csrf();
    [$p, $err] = product_input(Flight::request()->data);
    if ($err) {
        return page('products/form', ['p' => $p + ['id' => (int)$id], 'cats' => categories_all(), 'erreur' => $err], 'Modifier le produit');
    }
    db()->prepare('UPDATE products SET name=?, description=?, price=?, stock=?, category_id=? WHERE id=?')
        ->execute([$p['name'], $p['description'] ?: null, (int)$p['price'], (int)$p['stock'], (int)$p['category_id'], $id]);
    Flight::redirect('/produits/' . (int)$id);
});
