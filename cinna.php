<?php require header.php?>

<?php
$user = "Hazel";
$greet = "Hello, Dear!";

if ($user) {
    $greet = "Hello, Dear " . $user . "! What would you like to sweetly taste?";
};

$product = "Original Cinnamonrolls";
$cost = 10;

for ($i = 1; $i <= 15; $i++) {
    $subtotal = $cost * $i;
    $discount = $cost / 100 * ($i*4);
    $totals = $subtotal - $discount;
}
?>

<!-- foreach  -->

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

    <h1><?php echo $greet ?></h1>

    <h2>Original Cinnamonrolls</h2>

    <table>
        <caption>Cinnamon rolls</caption>
        <th>
            <td>Original</td>
        </th>
        <th>Price</th>
    </table>
  
    <footer>&copy; <?php echo date('Y')?></footer>
  </body>
</html>

<?php require footer.php?>
