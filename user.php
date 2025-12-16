<?php

class User
{
    private $db;
    
    public function __construct($db)
    {
        $this->db = $db;
    }
    
    public function addUser($name, $email)
    {
        if (empty($name) || empty($email)) {
            throw new Exception("Имя и email обязательны для заполнения");
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Некорректный формат email");
        }
        return $this->db->addUser($name, $email);
    }
}