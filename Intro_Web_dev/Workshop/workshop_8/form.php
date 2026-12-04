<?php
include "includes/db.php";
// Welk product wordt besteld? bestellen.php?id=1
$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>
 
<link rel="stylesheet" type="text/css" href="stylesheet/style.css">
</head>
<body>

<?php if (!$product) { ?>
    <p>Dit product kon niet worden gevonden.</p>
    <a href="index.php">Terug naar het overzicht</a>
<?php } else { ?>


    <p class="divider"></p>
    <h2 class="moveForm">Bestellen: <?php echo htmlspecialchars($product['naam'], ENT_QUOTES, 'UTF-8'); ?></h2>

    <form action="bedankt.php" method="post" class="moveForm">
        <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
        <div>
            <label for="voornaam">Voornaam</label>
            <input type="text" id="voornaam" name="voornaam" required>
        </div>

        <div>
            <label for="aantal">Aantal</label>
            <input type="number" id="aantal" name="aantal" min="1" step="1" value="1" required>
        </div>

        <div>
            <label for="email">E-mailadres</label>
            <input type="email" id="email" name="email" required>
        </div>

        <button type="submit">Bestelling plaatsen</button>
        <a href="index.php">Terug naar het overzicht</a>
    </form>
<?php } ?>

</body>
</html>