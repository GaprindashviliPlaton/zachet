<?php
require_once 'db.php';
$stmt = $pdo->query("SELECT * FROM materials ORDER BY name");
$materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Склад стройматериалов</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Склад стройматериалов</h1>
        <a href="add.php" class="btn">+ Добавить материал</a>
        <table>
            <thead>
                <tr><th>ID</th><th>Название</th><th>Ед. изм.</th><th>Количество</th><th>Цена (₽)</th><th>Действия</th></tr>
            </thead>
            <tbody>
                <?php foreach ($materials as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['unit']) ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $row['price'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-small">Изменить остаток</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Удалить?')" class="btn-small red">Удалить</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>