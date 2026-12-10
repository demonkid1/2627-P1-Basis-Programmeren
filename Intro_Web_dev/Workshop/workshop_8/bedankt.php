<?php
include "includes/db.php";

$voornaam = trim($_POST['voornaam'] ?? '');
$productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$aantal = filter_var($_POST['aantal'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

$product = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $productId !== false && $aantal !== false) {
    $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
}
?>
<?php include "includes/header.php"; ?>

<link rel="stylesheet" type="text/css" href="stylesheet/style.css">
<div class="moveitem">
<?php if (!$product) { ?>
    <h2>Bestelling niet gelukt</h2>
    <p>De bestelling is ongeldig of het product kon niet worden gevonden. Probeer het opnieuw.</p>
    <a href="index.php">Terug naar het overzicht</a>
<?php } else { ?>
    <h2>Bedankt, <?php echo htmlspecialchars($voornaam, ENT_QUOTES, 'UTF-8'); ?>!</h2>
    <p>Je bestelling van de <strong><?php echo htmlspecialchars($product['naam'], ENT_QUOTES, 'UTF-8'); ?></strong> is ontvangen.</p>

    <?php $totaal = $aantal * $product['prijs']; ?>
    <p>
        Aantal: <?php echo $aantal; ?><br>
        Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
    </p>
<?php } ?>
</div>