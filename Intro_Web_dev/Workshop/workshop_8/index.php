
<?php
include "includes/db.php";
// Haal alle producten uit de database
$producten = $pdo->query("SELECT * FROM producten")->fetchAll();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=>, initial-scale=1.0">
    <title>index</title>
    <link rel="stylesheet" type="text/css" href="stylesheet/style.css?<?php echo time(); ?>"/>

<?php include "includes/header.php"; ?>
    

<p class="divider"></p>


    <div class="producten">
        <?php foreach ($producten as $product) { ?>
           <div class="product">
                

                 <div class="productImgBox">
                    <img src="images/<?php echo $product['afbeelding']; ?>"
                    alt="<?php echo $product['naam']; ?>">
                 </div>

                 <h3><?php echo $product['naam']; ?></h3>
                 <p class="prijs">
                 €<?php echo number_format($product['prijs'], 2, ',', '.'); ?>
                 </p>
                 <a href="item.php?id=<?php echo $product['id']; ?>" class="knop">Bekijk</a>
            </div>
     <?php } ?>
    </div>


</body>
</html>