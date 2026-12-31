<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_hotels (hotel_name, price, city_id ) VALUES (?, ? ,?)');
    $stmt->execute([$_POST['hotel_name'], $_POST['price'] ,$_POST['city_id']]);
    header('Location: index.php');
    exit;
}

$hotels = $pdo->query('SELECT * FROM exam_hotels')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotels</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Hotels</h1>

    <form method="post">
        <label>Hotel Name: <input type="text" name="hotel_name" required></label>
        
        <label>price: <input type="number" name="price" required></label>
        <label>city id: <input type="number" name="city_id" required></label> <br>
        <button type="submit">Add</button>
    </form>
  <div class="cards">
        <?php foreach ($hotels as $hotel): ?>
            <div class="card">
                <p>hotel name: <?= htmlspecialchars($hotel['hotel_name']) ?></p>
                <p>price: <?= htmlspecialchars($hotel['price']) ?></p>
                <p>city id: <?= htmlspecialchars($hotel['city_id']) ?></p>
                
              
            </div>
        <?php endforeach; ?>
    </div>
    
</body>
</html>
