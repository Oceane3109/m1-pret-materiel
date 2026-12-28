<?php
require_once __DIR__ . '/helpers.php';

function action_accueil(): void
{
    echo 'action_accueil';
}

function action_liste(): void
{
    echo 'action_liste';
}

function action_detail(int $id): void
{
    echo 'action_detail avec id=' . $id;
}

function action_formulaire(): void
{
    echo 'action_formulaire';
}

function action_enregistrer(): void
{
    echo 'action_enregistrer';
}

function action_retour(int $id): void
{
    echo 'action_retour avec id=' . $id;
}
