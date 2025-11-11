<?php
class Bd {
    private static $instance = NULL;

    public static function getConnexion() {
        $servername = "localhost";
        $username = "root";       
        $password = "";           
        $dbname = "bd";         

        if (!isset(self::$instance)) {
            try {
                self::$instance = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (Exception $e) {
                die('❌ Erreur de connexion à la base de données : ' . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
?>
