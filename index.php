<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Http\CommandeController;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = CommandeController::getInstance();
    echo $controller->enregistrer($_POST);
    exit;
}

require __DIR__ . '/src/View/commande_form.html.php';