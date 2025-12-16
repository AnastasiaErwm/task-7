<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'Database.php';
require_once 'User.php';

$db = new Database();
$user = new User($db);

if (!empty($_POST['name']) && !empty($_POST['email'])) {
    try {
        $user->addUser($_POST['name'], $_POST['email']);
        $message = "Пользователь добавлен!";
    } catch (Exception $e) {
        $message = "Ошибка: " . $e->getMessage();
    }
}
$users = $db->getAllUsers();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Работа с базой данных</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
            background: #f0f0f0;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        button {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 3px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Управление пользователями</h1>
        
        <h2>Добавить нового пользователя</h2>
        <?php if (isset($message)): ?>
            <div class="message <?php echo strpos($message, 'Ошибка') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Имя пользователя:</label>
                <input type="text" name="name" placeholder="Введите имя" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" placeholder="Введите email" required>
            </div>
            <button type="submit">Добавить</button>
        </form>
        
        <h2> Список пользователей</h2>
        <?php if (empty($users)): ?>
            <p>Пользователей пока нет</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Email</th>
                </tr>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo $user['name']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
        
        <p style="margin-top: 30px; color: #666; font-size: 12px;">
            Всего пользователей: <?php echo count($users); ?>
        </p>
    </div>
</body>
</html>