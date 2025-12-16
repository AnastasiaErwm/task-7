<?php

require_once 'Database.php';
require_once 'User.php';

$database = new Database();
$user = new User($database);

$options = getopt("", ["action:", "name:", "email:"]);

if (isset($options['action'])) {
    $action = $options['action'];
    
    if ($action === 'add') {
        if (!isset($options['name']) || !isset($options['email'])) {
            echo "Ошибка: Необходимо указать --name и --email\n";
            exit(1);
        }
        
        $name = $options['name'];
        $email = $options['email'];
        
        try {
            $user->addUser($name, $email);
            echo "Пользователь успешно добавлен\n";
        } catch (Exception $e) {
            echo "Ошибка: " . $e->getMessage() . "\n";
            exit(1);
        }
        
    } elseif ($action === 'list') {
        $users = $database->getAllUsers();
        
        echo "Список пользователей:\n";
        echo "=====================\n";
        
        foreach ($users as $user) {
            echo "ID: " . $user['id'] . "\n";
            echo "Имя: " . $user['name'] . "\n";
            echo "Email: " . $user['email'] . "\n";
            echo "---------------------\n";
        }
        
    } else {
        echo "Неизвестное действие. Используйте: add или list\n";
    }
} else {
    echo "Использование:\n";
    echo "  Добавить пользователя: php console.php --action=add --name='Имя' --email='email@example.com'\n";
    echo "  Список пользователей: php console.php --action=list\n";
}