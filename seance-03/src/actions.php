<?php
require_once __DIR__ . '/helpers.php';

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();
    $q = trim((string) ($_GET['q'] ?? ''));

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $stmt->execute(['%' . $q . '%']);
    $equipements = $stmt->fetchAll();

    vue('liste', ['equipements' => $equipements, 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable (id=' . $id . ').');
    }

    $stmt = $pdo->prepare(
        'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective, remarques
         FROM prets
         WHERE equipement_id = ?
         ORDER BY date_sortie DESC, id DESC'
    );
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();

    $titre = $equipement['reference'] . ' · ' . $equipement['designation'];
    vue('detail', ['equipement' => $equipement, 'prets' => $prets], $titre);
}

function equipements_disponibles(PDO $pdo): array
{
    return $pdo
        ->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
        ->fetchAll();
}

function action_formulaire(): void
{
    $pdo = connecter();

    $valeurs = [
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => (string) (int) ($_GET['equipement'] ?? 0),
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ];

    vue('formulaire', [
        'erreurs'     => [],
        'valeurs'     => $valeurs,
        'equipements' => equipements_disponibles($pdo),
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $erreurs = [];
    $valeurs = [
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ];

    foreach (array_keys($valeurs) as $champ) {
        $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = 'Le nom de l\'emprunteur est obligatoire.';
    }

    if ($valeurs['email'] === '') {
        $erreurs[] = 'L\'e-mail est obligatoire.';
    } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L\'e-mail est invalide.';
    }

    if ($valeurs['date_sortie'] === '') {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }

    if ($valeurs['date_retour'] === '') {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    } elseif ($valeurs['date_sortie'] !== '' && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
    }

    if ($valeurs['equipement'] === '') {
        $erreurs[] = 'Choisissez un équipement.';
    } else {
        $stmt = $pdo->prepare('SELECT id, etat FROM equipements WHERE id = ?');
        $stmt->execute([(int) $valeurs['equipement']]);
        $equipement = $stmt->fetch();
        if ($equipement === false) {
            $erreurs[] = 'Équipement inexistant.';
        } elseif ($equipement['etat'] !== 'Disponible') {
            $erreurs[] = 'Cet équipement n\'est pas disponible.';
        }
    }

    if ($erreurs !== []) {
        vue('formulaire', [
            'erreurs'     => $erreurs,
            'valeurs'     => $valeurs,
            'equipements' => equipements_disponibles($pdo),
        ], 'Nouveau prêt');
        return;
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            (int) $valeurs['equipement'],
            $valeurs['emprunteur'],
            $valeurs['email'],
            $valeurs['date_sortie'],
            $valeurs['date_retour'],
            $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
        ]);

        $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
        $stmt->execute(['Prêté', (int) $valeurs['equipement']]);

        $pdo->commit();
        flash_definir('Prêt enregistré.');
        rediriger('/equipements/' . (int) $valeurs['equipement']);
    } catch (Throwable $e) {
        $pdo->rollBack();
        $erreurs[] = 'Une erreur est survenue lors de l\'enregistrement.';
        vue('formulaire', [
            'erreurs'     => $erreurs,
            'valeurs'     => $valeurs,
            'equipements' => equipements_disponibles($pdo),
        ], 'Nouveau prêt');
    }
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT equipement_id, date_retour_effective FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if ($pret === false) {
        erreur(404, 'Prêt introuvable.');
    }

    $equipement_id = (int) $pret['equipement_id'];

    if ($pret['date_retour_effective'] !== null) {
        flash_definir('Ce prêt était déjà retourné.', 'info');
        rediriger('/equipements/' . $equipement_id);
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $stmt->execute([date('Y-m-d'), $id]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $stmt->execute([$equipement_id]);

        $pdo->commit();
        flash_definir('Retour enregistré.');
    } catch (Throwable $e) {
        $pdo->rollBack();
        flash_definir('Erreur lors de l\'enregistrement du retour.', 'danger');
    }

    rediriger('/equipements/' . $equipement_id);
}
