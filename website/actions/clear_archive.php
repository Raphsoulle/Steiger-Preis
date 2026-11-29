<?php

require_once __DIR__ . '/../config/paths.php';

function supprimerToutContenuDossier($dossier) {
    if (!is_dir($dossier)) {
        return;
    }

    $fichiers = scandir($dossier);

    foreach ($fichiers as $fichier) {
        if ($fichier !== "." && $fichier !== "..") {
            $cheminComplet = $dossier . DIRECTORY_SEPARATOR . $fichier;

            if (is_dir($cheminComplet)) {
                supprimerToutContenuDossier($cheminComplet);
                rmdir($cheminComplet);
            } else {
                unlink($cheminComplet);
            }
        }
    }
}

supprimerToutContenuDossier(ARCHIVE_DIR . DIRECTORY_SEPARATOR . 'accident');
supprimerToutContenuDossier(ARCHIVE_DIR . DIRECTORY_SEPARATOR . 'safe');
