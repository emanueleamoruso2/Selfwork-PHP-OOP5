<?php

abstract class Category{
    public $namecategory;
    abstract public function getMyCategory();
}

class Attualità extends Category{
    public function __construct(){
        $this->namecategory="Attualità";
    }
    public function getMyCategory(){
        return "La mia categoria è $this->namecategory \n";
    }
}

class Sport extends Category{
    public function __construct(){
        $this->namecategory="Sport";
    }
    public function getMyCategory(){
        return "La mia categoria è $this->namecategory \n";
    }
}

class Gossip extends Category{
    public function __construct(){
        $this->namecategory="Gossip";
    }
    public function getMyCategory(){
        return "La mia categoria è $this->namecategory \n";
    }
}

class Storia extends Category{
    public function __construct(){
        $this->namecategory="Storia";
    }
    public function getMyCategory(){
        return "La mia categoria è $this->namecategory \n";
    }
}

                        
                    
$att1= new Attualità();
echo $att1->getMyCategory();

$sport= new Sport();
echo $sport->getMyCategory();