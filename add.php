<?php
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $unit = $_POST['unit'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $sql = "INSERT INTO materials (name, unit, quantity, price) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $unit, $quantity, $price]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить материал</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Добавить материал</h2>
        <form method="post">
            <label>Название:</label> <input type="text" name="name" required>
            <label>Ед. измерения:</label> <input type="text" name="unit" required>
            <label>Количество:</label> <input type="number" name="quantity" step="0.01" required>
            <label>Цена:</label> <input type="number" name="price" step="0.01" required>
            <button type="submit" class="btn">Сохранить</button>
            <a href="index.php" class="btn">Назад</a>
        </form>
    </div>
</body>
</html>