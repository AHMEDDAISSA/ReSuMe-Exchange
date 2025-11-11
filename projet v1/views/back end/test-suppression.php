<?php
// test-suppression.php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test de Suppression</h1>";

try {
    require_once '../../controllers/vetementC.php';
    $controller = new vetementC();
    
    // Récupérer tous les vêtements
    $vetements = $controller->afficherVetement();
    
    echo "<h2>Vêtements disponibles :</h2>";
    
    if (empty($vetements)) {
        echo "<p>Aucun vêtement trouvé</p>";
    } else {
        echo "<table border='1' style='width: 100%; border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Nom</th><th>Prix</th><th>Test Suppression</th><th>URL Complète</th></tr>";
        
        foreach ($vetements as $vetement) {
            $id = $vetement->getIdProduit();
            $nom = $vetement->getNom();
            $prix = $vetement->getPrix();
            $url_suppression = "delete-vetement.php?id=$id&confirm=yes";
            
            echo "<tr>";
            echo "<td style='padding: 10px;'>$id</td>";
            echo "<td style='padding: 10px;'>$nom</td>";
            echo "<td style='padding: 10px;'>$prix DNT</td>";
            echo "<td style='padding: 10px;'><a href='$url_suppression' onclick='return confirm(\"Supprimer $nom ?\")'>TEST SUPPRIMER</a></td>";
            echo "<td style='padding: 10px; font-size: 12px;'>$url_suppression</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
}

echo "<h2>Test Direct SQL :</h2>";
echo "<form method='POST'>";
echo "<input type='number' name='test_id' placeholder='ID à supprimer'>";
echo "<button type='submit' name='test_suppression'>Tester Suppression SQL</button>";
echo "</form>";

if (isset($_POST['test_suppression']) && !empty($_POST['test_id'])) {
    try {
        require_once '../Bd.php';
        $db = Bd::getConnexion();
        
        $test_id = (int)$_POST['test_id'];
        
        // Vérifier si existe
        $sql_check = "SELECT * FROM vetement WHERE id = :id OR id_produit = :id";
        $req_check = $db->prepare($sql_check);
        $req_check->bindValue(':id', $test_id, PDO::PARAM_INT);
        $req_check->execute();
        $result = $req_check->fetch();
        
        echo "<h3>Résultat vérification ID $test_id :</h3>";
        echo "<pre>";
        print_r($result);
        echo "</pre>";
        
        if ($result) {
            // Tester la suppression
            $sql_delete = "DELETE FROM vetement WHERE id = :id OR id_produit = :id";
            $req_delete = $db->prepare($sql_delete);
            $req_delete->bindValue(':id', $test_id, PDO::PARAM_INT);
            $req_delete->execute();
            
            $rows_deleted = $req_delete->rowCount();
            echo "<p style='color: " . ($rows_deleted > 0 ? 'green' : 'red') . ";'>";
            echo "Lignes supprimées : $rows_deleted";
            echo "</p>";
        } else {
            echo "<p style='color: red;'>Aucun enregistrement trouvé avec cet ID</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Erreur SQL: " . $e->getMessage() . "</p>";
    }
}

echo "<p><a href='view_vetement.php'>Retour aux vêtements</a></p>";
?>