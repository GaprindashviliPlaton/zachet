<?php
require_once 'db.php';
$id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = $_POST['quantity'];
    $sql = "UPDATE materials SET quantity = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$quantity, $id]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM materials WHERE id = ?");
$stmt->execute([$id]);
$material = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$material) die("Материал не найден");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Изменить остаток</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Изменить остаток: <?= htmlspecialchars($material['name']) ?></h2>
        <form method="post">
            <label>Текущее количество: <?= $material['quantity'] ?> <?= htmlspecialchars($material['unit']) ?></label>
            <label>Новое количество:</label>
            <input type="number" name="quantity" step="0.01" value="<?= $material['quantity'] ?>" required>
            <button type="submit" class="btn">Обновить</button>
            <a href="index.php" class="btn">Отмена</a>
        </form>
    </div>
</body>
</html>