<?php

require_once __DIR__ . '/../config/paths.php';


$dossier = PENDING_DIR;

if (is_dir($dossier)) {
    
    foreach (scandir($dossier) as $fichier) {

        $cheminFichier = $dossier . DIRECTORY_SEPARATOR . $fichier;

        if (is_file($cheminFichier) && preg_match('/\.(jpg|jpeg|png|gif|bmp|webp)$/i', $fichier)) {
            unlink($cheminFichier);
        }
    }
}

$dossier = HISTORY_DIR . DIRECTORY_SEPARATOR . 'accident';

if (is_dir($dossier)) {
    
    foreach (scandir($dossier) as $fichier) {

        $cheminFichier = $dossier . DIRECTORY_SEPARATOR . $fichier;

        if (is_file($cheminFichier) && preg_match('/\.(jpg|jpeg|png|gif|bmp|webp)$/i', $fichier)) {
            unlink($cheminFichier);
        }
    }
}

$dossier = HISTORY_DIR . DIRECTORY_SEPARATOR . 'safe';

if (is_dir($dossier)) {
    
    foreach (scandir($dossier) as $fichier) {

        $cheminFichier = $dossier . DIRECTORY_SEPARATOR . $fichier;

        if (is_file($cheminFichier) && preg_match('/\.(jpg|jpeg|png|gif|bmp|webp)$/i', $fichier)) {
            unlink($cheminFichier);
        }
    }
}
