```php
<?php
require_once 'models/account.php';

class AccountC {
    public function ajouterAccount($account) {
        $sql = "INSERT INTO account (Fname, email, pass) VALUES (:Fname, :email, :pass)";
        try {
            $db = Bd::getConnexion();
            $req = $db->prepare($sql);
            $req->bindValue(':Fname', $account->getFname());
            $req->bindValue(':email', $account->getEmail());
            $req->bindValue(':pass', $account->getPass());
            $req->execute();
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    public function afficherAccounts() {
        $sql = "SELECT * FROM account";
        try {
            $db = Bd::getConnexion();
            $liste = $db->query($sql);
            $accounts = [];
            foreach ($liste as $row) {
                $accounts[] = new Account(
                    $row['id'],
                    $row['Fname'],
                    $row['email'],
                    $row['pass']
                );
            }
            return $accounts;
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    public function supprimerAccount($id) {
        $sql = "DELETE FROM account WHERE id = :id";
        try {
            $db = Bd::getConnexion();
            $req = $db->prepare($sql);
            $req->bindValue(':id', $id);
            $req->execute();
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    public function modifierAccount($account) {
        $sql = "UPDATE account SET Fname = :Fname, email = :email, pass = :pass WHERE id = :id";
        try {
            $db = Bd::getConnexion();
            $req = $db->prepare($sql);
            $req->bindValue(':Fname', $account->getFname());
            $req->bindValue(':email', $account->getEmail());
            $req->bindValue(':pass', $account->getPass());
            $req->bindValue(':id', $account->getId());
            $req->execute();
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }
}
?>
```
