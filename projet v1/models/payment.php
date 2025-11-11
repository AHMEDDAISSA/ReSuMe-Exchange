<?php
class Payment {
    private $id; 
    private $fullname;   
    private $email;      
    private $address;    
    private $city;       
    private $zipcode;    

    public function __construct($fullname, $email, $address, $city, $zipcode,$id = null){
        $this->id = $id;
        $this->fullname = $fullname;
        $this->email = $email;
        $this->address = $address;
        $this->city = $city;
        $this->zipcode = $zipcode;
    }

    public function getId(){
        return $this->id;
    }

    public function getFullname(){
        return $this->fullname;
    }

    public function getEmail(){
        return $this->email;
    }

    public function getAddress(){
        return $this->address;
    }

    public function getCity(){
        return $this->city;
    }

    public function getZipcode(){
        return $this->zipcode;
    }

 
    public function setFullname($fullname){
        $this->fullname = $fullname;
    }

    public function setEmail($email){
        $this->email = $email;
    }

    public function setAddress($address){
        $this->address = $address;
    }

    public function setCity($city){
        $this->city = $city;
    }

    public function setZipcode($zipcode){
        $this->zipcode = $zipcode;
    }
}
?>
