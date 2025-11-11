<?php
class Reclamation {
    private $id;
    private $nom;
    private $mail;
    private $tel;
    private $subject;
    private $message;
    private $date_creation;
    private $reponse; // ✅ ajout


    public function __construct($nom = "", $mail = "", $tel = "", $subject = "", $message = "",$reponse ="") {
        $this->nom = $nom;
        $this->mail = $mail;
        $this->tel = $tel;
        $this->subject = $subject;
        $this->message = $message;
        $this->reponse = $reponse;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getNom() { return $this->nom; }
    public function getMail() { return $this->mail; }
    public function getTel() { return $this->tel; }
    public function getSubject() { return $this->subject; }
    public function getMessage() { return $this->message; }
    public function getDateReclamation() { return $this->date_reclamation; }
    public function getReponse() { return $this->reponse; }
    // Setters
    public function setNom($nom) { $this->nom = $nom; }
    public function setMail($mail) { $this->mail = $mail; }
    public function setTel($tel) { $this->tel = $tel; }
    public function setSubject($subject) { $this->subject = $subject; }
    public function setMessage($message) { $this->message = $message; }
    public function setReponse($reponse) { 
        $this->reponse = $reponse; 
    }
}
?>