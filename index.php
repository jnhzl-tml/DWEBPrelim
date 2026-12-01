<?php require header.php?>

<?php
$username = "Hazel";
$pagbati = "Hello, Dear " . $username . "!";
$offer = ["Original Cinnamonrolls", 2, 240, 80];

$reg_price = 240;
$offer_price = 2 * 80;
$saving = $reg_price - $offer_price;
?>

<!DOCTYPE html>
<html>
  <head>
    <title>The Rollo</title>
    <link rel="stylesheet" href="css/styles.css">
  </head>
  <body>
    <h1>The Rollo</h1>
    <nav>
      <a href="index.php">Home</a> | 
      <a href="cinna.php">Cinnamonrolls</a>
    </nav>

    <h1><?php echo $pagbati ?></h1>

    <p>You have to buy 2 Original Cinnamonrolls to avail the offer! <br> from <?php echo $reg_price ?> pesos to <?php echo $offer_price ?> pesos! Saving upto <?php echo $saving ?> pesos YIPEE! <br> What are you waiting for?  Buy now! Limited offer!</p>
    
    <footer>&copy; <?php echo date('Y')?></footer>
</body>
</html>

<?php require footer.php?>