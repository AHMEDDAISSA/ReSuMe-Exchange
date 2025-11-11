<?php
require_once __DIR__ . '/../models/payment.php';
//require_once __DIR__ . '/../controllers/paymentC.php';
require_once __DIR__ . '/../bd.php';

class PaymentC {

    // ✅ Ajouter un paiement
    public function ajouterPayment($payment) {
        $sql = "INSERT INTO payment (fullname, email, address, city, zipcode) 
                VALUES (:fullname, :email, :address, :city, :zipcode)";
        $db = Bd::getConnexion();
        try {
            $req = $db->prepare($sql);
            $req->bindValue(':fullname', $payment->getFullname());
            $req->bindValue(':email', $payment->getEmail());
            $req->bindValue(':address', $payment->getAddress());
            $req->bindValue(':city', $payment->getCity());
            $req->bindValue(':zipcode', $payment->getZipcode());
            //$req->bindValue(':total', $payment->getTotal());
            $req->execute();
        } catch (Exception $e) {
            die('❌ Erreur lors de l’ajout du paiement : '.$e->getMessage());
        }
    }

    public function afficherPayments() {
        $sql = "SELECT * FROM payment ORDER BY id DESC";
        $db = Bd::getConnexion();
        try {
            $liste = $db->query($sql);
            $payments = [];
            foreach ($liste as $row) {
                $payments[] = new Payment(
                    $row['fullname'],
                    $row['email'],
                    $row['address'],
                    $row['city'],
                    $row['zipcode'],
                    $row['id'] 
                    //$row['total']
                );
            }
            return $payments;
        } catch (Exception $e) {
            die('❌ Erreur lors de l’affichage : '.$e->getMessage());
        }
    }

    public function rechercherPayments($keyword) {
    $sql = "SELECT * FROM payment WHERE fullname LIKE :keyword ORDER BY id DESC";
    $db = Bd::getConnexion();
    try {
        $req = $db->prepare($sql);
        $req->bindValue(':keyword', "%$keyword%");
        $req->execute();

        $payments = [];
        foreach ($req as $row) {
            $payments[] = new Payment(
                $row['fullname'],
                $row['email'],
                $row['address'],
                $row['city'],
                $row['zipcode'],
                $row['id']
            );
        }
        return $payments;
    } catch (Exception $e) {
        die('❌ Erreur lors de la recherche : '.$e->getMessage());
    }
}


    // ✅ Supprimer un paiement
    public function supprimerPayment($id) {
        $sql = "DELETE FROM payment WHERE id = :id";
        $db = Bd::getConnexion();
        try {
            $req = $db->prepare($sql);
            $req->bindValue(':id', $id);
            $req->execute();
        } catch (Exception $e) {
            die('❌ Erreur lors de la suppression : '.$e->getMessage());
        }
    }

    // ✅ Modifier un paiement
    public function modifierPayment($id, $payment) {
        $sql = "UPDATE payment 
                SET fullname = :fullname, email = :email, address = :address, city = :city, zipcode = :zipcode
                WHERE id = :id";
        $db = Bd::getConnexion();
        try {
            $req = $db->prepare($sql);
            $req->bindValue(':fullname', $payment->getFullname());
            $req->bindValue(':email', $payment->getEmail());
            $req->bindValue(':address', $payment->getAddress());
            $req->bindValue(':city', $payment->getCity());
            $req->bindValue(':zipcode', $payment->getZipcode());
            //$req->bindValue(':total', $payment->getTotal());
            $req->bindValue(':id', $id);
            $req->execute();
        } catch (Exception $e) {
            die('❌ Erreur lors de la modification : '.$e->getMessage());
        }
    }

    // ✅ Ajouter via formulaire (depuis cart.php)
    public function traiterFormulaire() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $fullname = $_POST['fullname'];
            $email = $_POST['email'];
            $address = $_POST['address'];
            $city = $_POST['city'];
            $zipcode = $_POST['zipcode'];
            //$total = $_POST['total'];

            if (!empty($fullname) && !empty($email) && !empty($address) && !empty($city) && !empty($zipcode)) {
                $payment = new Payment($fullname, $email, $address, $city, $zipcode);
                $this->ajouterPayment($payment);
                echo "<script>alert('✅ Merci pour votre confiance ! Votre commande a été enregistrée.');</script>";
            } else {
                echo "<script>alert('⚠️ Veuillez remplir tous les champs.');</script>";
            }
        }
    }
    public function updatePaymentAddress($id, $address) {
        $sql = "UPDATE payment SET address = :address WHERE id = :id";
        $db = Bd::getConnexion();
        try {
            $req = $db->prepare($sql);
            $req->bindValue(':address', $address);
            $req->bindValue(':id', $id, PDO::PARAM_INT);
            $req->execute();
        } catch (Exception $e) {
            die('❌ Erreur lors de la mise à jour de l\'adresse : ' . $e->getMessage());
        }
    }
}


  

?>
