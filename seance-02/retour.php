<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée : POST requis.');
}

$pret_id = (int) ($_POST['pret'] ?? 0);

$pdo = connecter();
$stmt = $pdo->prepare('SELECT equipement_id, date_retour_effective FROM prets WHERE id = ?');
$stmt->execute([$pret_id]);
$pret = $stmt->fetch();

$equipement_id = $pret !== false ? (int) $pret['equipement_id'] : 0;

if ($pret === false || $pret['date_retour_effective'] !== null) {
    header('Location: detail.php?id=' . $equipement_id);
    exit;
}

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
    $stmt->execute([date('Y-m-d'), $pret_id]);

    $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
    $stmt->execute([$equipement_id]);

    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
}

header('Location: detail.php?id=' . $equipement_id);
exit;
