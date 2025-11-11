<?php
include_once "../../models/ReclamationC.php";

$reclamationC = new ReclamationC();

// On récupère toutes les réclamations
$reclamations = $reclamationC->afficherReclamations();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reclamations.csv');

$output = fopen('php://output', 'w');

fputcsv($output, array('ID', 'Nom', 'Email', 'Téléphone', 'Sujet', 'Message', 'Réponse', 'Date'));


foreach ($reclamations as $row) {
    fputcsv($output, array(
        $row['id'],
        $row['nom'],
        $row['mail'],
        $row['tel'],
        $row['subject'],
        $row['message'],
        $row['reponse'],
        $row['date_creation']
    ));
}

fclose($output);
exit;
?>
