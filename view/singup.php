<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($name === '' || $email === '' || $password === '') {
        $_SESSION['message'] = 'Les champs  requis.';
        header('Location: singup.php');
        exit();
    }

    $pdo = new PDO('mysql:host=localhost;dbname=user_db', 'root', '');
    $sth = $pdo->prepare('INSERT INTO user_test (name, email, password) VALUES (?, ?, ?)');
    $sth->execute([$name, $email, $password]);

    $_SESSION['message'] = "Hello M $name";
    header('Location: userList.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <form action="/view/singup.php" method="POST">
        <div class="name">
            <label for="name">Nom</label>
            <input type="text" name="name">
        </div>
        <div class="email">
            <label for="email">Email</label>
            <input type="text" name="email">
        </div>
        <div class="password">
            <label for="password">Password</label>
            <input type="text" name="password">
        </div>
        <input type="submit" value="Register">
    </form>
</body>
</html>