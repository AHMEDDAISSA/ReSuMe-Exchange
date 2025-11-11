<?php
require_once __DIR__ . '/../models/CartItem.php';
require_once __DIR__ . '/../bd.php';

class CartItemC {
    public function ajouterCartItem($cartId, $cartItem) {
        $sql = "INSERT INTO cart_item (cartId, product, quantity) 
                VALUES (:cartId, :product, :quantity)";
        $db = Bd::getConnexion();
        try {
            $req = $db->prepare($sql);
            $req->bindValue(':cartId', $cartId);
            $req->bindValue(':product', $cartItem->getProduct());
            $req->bindValue(':quantity', $cartItem->getQuantity());
            $req->execute();
            return true;
        } catch (Exception $e) {
            die('Erreur: '.$e->getMessage());
        }
    }

    public function afficherCartItems($cartId) {
        $sql = "SELECT * FROM cart_item WHERE cartId = :cartId";
        $db = Bd::getConnexion();
        try {
            $req = $db->prepare($sql);
            $req->bindValue(':cartId', $cartId);
            $req->execute();
            $rows = $req->fetchAll();
            $cartItems = [];
            foreach ($rows as $row) {
                $cartItems[] = new CartItem(
                    $row['product'],
                    $row['quantity']
                );
            }
            return $cartItems;
        } catch (Exception $e) {
            die('Erreur: '.$e->getMessage());
        }
    }

    public function supprimerCartItem($idItem) {
        $sql = "DELETE FROM cart_item WHERE idItem = :idItem";
        $db = Bd::getConnexion();
        $req = $db->prepare($sql);
        $req->bindValue(':idItem', $idItem);
        try {
            $req->execute();
        } catch (Exception $e) {
            die('Erreur: '.$e->getMessage());
        }
    }

    public function modifierCartItem($idItem, $cartItem) {
    $sql = "UPDATE cart_item SET quantity = :quantity WHERE idItem = :idItem";
    $db = Bd::getConnexion();
    try {
        $req = $db->prepare($sql);
        $req->bindValue(':quantity', $cartItem->getQuantity());
        $req->bindValue(':idItem', $idItem, PDO::PARAM_INT);
        $req->execute();
    } catch (Exception $e) {
        die('Erreur: '.$e->getMessage());
    }
}
}
?>
