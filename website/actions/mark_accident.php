<?php

require_once __DIR__ . '/../config/paths.php';


$dossierSource = PENDING_DIR;
$dossierDestination = HISTORY_DIR . DIRECTORY_SEPARATOR . 'accident';
$dossierDestination2 = ARCHIVE_DIR . DIRECTORY_SEPARATOR . 'accident';

if (!is_dir($dossierSource)) {
    die();
}
if (!is_dir($dossierDestination)) {
    die();
}
if (!is_dir($dossierDestination2)) {
    die();
}

$fichiers = array_diff(scandir($dossierSource), array('..', '.'));

if (empty($fichiers)) {
    die();
}

$plusAncienFichier = null;
$plusAncienTemps = time();

foreach ($fichiers as $fichier) {
    $cheminFichier = $dossierSource . DIRECTORY_SEPARATOR . $fichier;
    $tempsModification = filemtime($cheminFichier);

    if ($tempsModification < $plusAncienTemps) {
        $plusAncienTemps = $tempsModification;
        $plusAncienFichier = $fichier;
    }
}

if ($plusAncienFichier !== null) {
    $cheminAncienFichier = $dossierSource . DIRECTORY_SEPARATOR . $plusAncienFichier;
    $cheminDestination = $dossierDestination . DIRECTORY_SEPARATOR . $plusAncienFichier;
    $cheminDestination2 = $dossierDestination2 . DIRECTORY_SEPARATOR . $plusAncienFichier;

    copy($cheminAncienFichier, $cheminDestination2);
    
    if (copy($cheminAncienFichier, $cheminDestination)) {
        unlink($cheminAncienFichier);
    }
}

?>
