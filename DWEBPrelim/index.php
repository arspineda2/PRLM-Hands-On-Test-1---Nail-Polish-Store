<?php
include ("DWEBPrelim/includes/header.php");
// computations and prices are inaccurate
$user = " Angel";
$pagbati = "Hello, " . $user . "!";

$offer = [
    "Gel Polish", 5, 35, 50, 
    "Light Polish", 5, 35, 50
];

    //$item => "Nail Polish",
    //$quantity => 10,
    //$price => 50,
    //$discounted => 3
    
$quantity = $offer[1];
$price = $offer[2];
$discounted = $offer[3];
$reg_price = $quantity * $price;
$offer_price = $quantity * $discounted;
$saving = $offer_price - $reg_price;

?>

<!DOCTYPE html>
<html>
  <head>
    <title>The Nail Polish Store</title>
    <link rel="stylesheet" href="css/styles.css">
  </head>
  
  <body>
    <h1><?= $pagbati ?></h1> <!--GREETING-->
  
    <p>Buy 5 Nail Polish for <?= $offer_price ?> </p> <!--OFFER DETAILS IN P-->
    <p>Original price: <?= $reg_price ?></h1></p>

    <div class ="circle"> <!--SAVING - CIRCLE-->
        <p> Save <?= $saving ?> %</p>
    </div>

  </body>



<?php
include ("DWEBPrelim/includes/footer.php");
?>