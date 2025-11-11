<?php
class Account{
        private $id; 
        private $Fname; 
        private $email; 
        private $pass;
        public function __construct($id, $Fname, $email, $pass){
            $this->id = $id;    
            $this->Fname = $Fname;
            $this->email = $email;
            $this->pass = $pass;  
        }
        public function getId(){    
            return $this->id;
        }
        public function getFname(){
            return $this->Fname;
        }
        public function getEmail(){
            return $this->email;
        }
        public function getPass(){
            return $this->pass;
        }
        public function setId($id){
            $this->id = $id;
        }
        public function setFname($Fname){
            $this->Fname = $Fname;
        }
        public function setEmail($email){
            $this->email = $email;
        }
        public function setPass($pass){
            $this->pass = $pass;
        }


        



}