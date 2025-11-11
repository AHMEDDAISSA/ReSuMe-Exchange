<?php
class Cart{
        private $idC;
        private $userName; 
        private $items=[]; 

        public function __construct($idC, $userName){
            $this->idC= $idC;    
            $this->userName = $userName;
            $this->items = []; 
        }
        public function getIdC(){    
            return $this->idC;
        }
        public function getUserName(){
            return $this->userName;
        }
        public function getItems(){
            return $this->items;
        }
   
        public function setIdC($idC){
            $this->idC = $idC;
        }
        public function setUserName($userName){
            $this->userName = $userName;
        }
        public function setItems($cartItem){
            $this->items[] = $cartItem;
        }



        



}