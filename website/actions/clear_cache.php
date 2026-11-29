<?php

require_once __DIR__ . '/../config/paths.php';

file_put_contents(LOGS_FILE, '');

$targetFilePath = DETECTIONS_DIR;
$targetFilePathExp1 = $targetFilePath . DIRECTORY_SEPARATOR . 'exp1';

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

supprimerToutContenuDossier($targetFilePath);

if (!file_exists($targetFilePathExp1)) {
    mkdir($targetFilePathExp1, 0777, true);
}

?>