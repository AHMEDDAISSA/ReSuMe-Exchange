<?php
require_once __DIR__ . '/../models/cart.php';
require_once __DIR__ . '/../Bd.php';

class CartC {
     
    public function afficherCart()
    {
        $sql = "SELECT * FROM cart"; 
        $db = Bd::getConnexion();
        try {
            $liste = $db->query($sql);
            return $liste->fetchAll();
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }
    public function ajouterCart($cart) {
        // On n'insère QUE userName, MySQL générera idC automatiquement
        $sql = "INSERT INTO cart (userName) VALUES (:userName)";
        $db = Bd::getConnexion();
        try {
            $req = $db->prepare($sql);
            $req->bindValue(':userName', $cart->getUserName());
            $req->execute();
            return true;
        } catch (Exception $e) {
            // Pour debug : affiche l'erreur
            die('Erreur ajouterCart: '.$e->getMessage());
        }
    }

    public function afficherCarts() {
        $sql = "SELECT * FROM cart";
        $db = Bd::getConnexion();
        try {
            $liste = $db->query($sql);
            $carts = [];
            foreach ($liste as $row) {
                $carts[] = new Cart(
                    $row['idC'],
                    $row['userName']
                );
            }
            return $carts;
        } catch (Exception $e) {
            die('Erreur afficherCarts: '.$e->getMessage());
        }
    }

   public function rechercherCarts($keyword) {
    $sql = "SELECT * FROM cart WHERE userName LIKE :keyword ORDER BY idC DESC";
    $db = Bd::getConnexion();
    try {
        $req = $db->prepare($sql);
        $req->bindValue(':keyword', "%$keyword%");
        $req->execute();

        $carts = [];
        foreach ($req as $row) {
            $carts[] = new Cart(
                $row['idC'],
                $row['userName']
            );
        }
        return $carts;
    } catch (Exception $e) {
        die('❌ Erreur lors de la recherche : '.$e->getMessage());
    }
}


    public function supprimerCart($idC) {
        $sql = "DELETE FROM cart WHERE idC = :idC";
        $db = Bd::getConnexion();
        $req = $db->prepare($sql);
        $req->bindValue(':idC', $idC, PDO::PARAM_INT);
        try {
            $req->execute();
            return true;
        } catch (Exception $e) {
            die('Erreur supprimerCart: '.$e->getMessage());
        }
    }

    public function modifierCart($cart) {
        $sql = "UPDATE cart SET userName = :userName WHERE idC = :idC";
        $db = Bd::getConnexion();
        try {
            $req = $db->prepare($sql);
            $req->bindValue(':userName', $cart->getUserName());
            $req->bindValue(':idC', $cart->getIdC(), PDO::PARAM_INT);
            $req->execute();
            return true;
        } catch (Exception $e) {
            die('Erreur modifierCart: '.$e->getMessage());
        }
    }
}
?>
