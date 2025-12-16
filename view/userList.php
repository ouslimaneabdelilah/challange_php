<?php
session_start();

$pdo = new PDO('mysql:host=localhost;dbname=user_db', 'root', '');
$sth = $pdo->query('SELECT id, name, email FROM user_test ORDER BY id ASC LIMIT 1');
$users = $sth->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste user</title>
</head>
<body>
    <?php if (!empty($_SESSION['message'])): ?>
        <div>
            <p><?= htmlspecialchars($_SESSION['message']) ?></p>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>Name</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['id']) ?></td>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>