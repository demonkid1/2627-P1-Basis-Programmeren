<?php
include "includes/db.php";
// Welk product wordt besteld? bestellen.php?id=1
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="stylesheet/style.css">
    <title>Document</title>
</head>
<body>
    <p class="divider"></p>
    <h2 class = "moveForm">Bestellen: <?php echo $product['naam']; ?></h2>
    
    
    
    <form class="moveForm">
    <input type="hidden" name="product_id" value="<?php echo$product['id']; ?>">
    <div>
    <label for="voornaam">Voornaam</label>
    <input type="text" name="voornaam" required> 
    
    </div>

    <div>
    <label for="Achternaam">Achternaam</label>
    <input type="text" name="Achternaam" required> 

    </div>

    <div>
    <label for="email">E-mail</label>
    <input type="email" name="email" required> 
    <input href="bedankt.php" type="submit" value="Versturen">
    </div>

    <button><a href="index.php">Back</a></button>
    
</form>
</body>
</html>