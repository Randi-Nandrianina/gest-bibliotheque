<?php
// Génère beaucoup de données pour tester les performances (étape 3).
// Usage : php tools/seed_bulk.php 10000      (10 000 produits et 10 000 commandes)
require __DIR__ . '/../app/db.php';

$n = max(1, (int)($argv[1] ?? 10000));
$pdo = db();
$t0 = microtime(true);

$cats    = $pdo->query('SELECT id FROM categories')->fetchAll(PDO::FETCH_COLUMN);
$clients = $pdo->query('SELECT id FROM clients')->fetchAll(PDO::FETCH_COLUMN);
$users   = $pdo->query('SELECT id FROM users')->fetchAll(PDO::FETCH_COLUMN);
if (!$cats || !$clients || !$users) { fwrite(STDERR, "Base vide : lancez d'abord l'application une fois.\n"); exit(1); }

$statuses = ['draft', 'validated', 'delivered', 'cancelled'];
$pdo->beginTransaction();

$ins = $pdo->prepare('INSERT INTO products (name, description, price, stock, category_id) VALUES (?,?,?,?,?)');
for ($i = 1; $i <= $n; $i++) {
    $ins->execute(['Produit test ' . $i, 'Généré automatiquement', mt_rand(5, 200) * 500, mt_rand(0, 100), $cats[array_rand($cats)]]);
}
$products = $pdo->query('SELECT id, price FROM products')->fetchAll(PDO::FETCH_KEY_PAIR);
$ids = array_keys($products);

$insO = $pdo->prepare('INSERT INTO orders (client_id, user_id, status, total, created_at) VALUES (?,?,?,?,?)');
$insL = $pdo->prepare('INSERT INTO order_lines (order_id, product_id, quantity, unit_price) VALUES (?,?,?,?)');
for ($i = 1; $i <= $n; $i++) {
    $date = date('Y-m-d H:i:s', time() - mt_rand(0, 365 * 86400));
    $insO->execute([$clients[array_rand($clients)], $users[array_rand($users)], $statuses[array_rand($statuses)], 0, $date]);
    $oid = (int)$pdo->lastInsertId();
    $total = 0;
    foreach ((array)array_rand($ids, mt_rand(1, 4)) as $k) {
        $pid = $ids[$k]; $q = mt_rand(1, 5); $price = (int)$products[$pid];
        $insL->execute([$oid, $pid, $q, $price]);
        $total += $q * $price;
    }
    $pdo->prepare('UPDATE orders SET total = ? WHERE id = ?')->execute([$total, $oid]);
}
$pdo->commit();
printf("%d produits et %d commandes créés en %.1f s\n", $n, $n, microtime(true) - $t0);
