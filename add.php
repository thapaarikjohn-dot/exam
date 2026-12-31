<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (?,?, ?)');
    $stmt->execute([$_POST['hotel_name'], $_POST['price'], $_POST['city_id']]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Hotel</h1>   

    <form method="post">
        <label>Hotel name: <input type="text" name="hotel_name" required></label>
        
        <label>price: <input type="number" name="price" required></label>
        <label>city id : <input type="number" name="city_id" required></label>
        <button type="submit">Add</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>
