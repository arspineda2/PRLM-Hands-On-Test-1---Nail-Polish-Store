<?php
$user = " Angel!";
$pagbati = "Welcome back, ";
// computations and prices are inaccurate
if ($user){
    $pagbati = $pagbati . $user;
}

$product = "Nail Polish";
$cost = 6;
$i = 0; 

for ($i; $i <= 15; $i++)
{
    $subtotal = $cost * $i;
    $discount = $cost / 100;
    $totals = [$i => ($cost - $discount)]; 
}
?>

<?php require ("DWEBPrelim/includes/header.php"); ?>
<body>
    <h1><?= $pagbati ?></h1>
    <h2><?= $product ?></h2>

    <table>
        <?php foreach($totals as $quantity => $price){
            $quantity? '':'s';
        }?>
        <tr>
            <th>PACKS</th>
            <th>PRICE</th>
        </tr>
        <tr>
            <td> <?= $quantity ?> pack </td>
            <td>  <?= $price ?> </td>
        </tr>
        <tr>
            <td> <?= $quantity ?> pack </td>
            <td>  <?= $price ?> </td>
        </tr>
        <tr>
            <td> <?= $quantity ?> pack </td>
            <td>  <?= $price ?> </td>
        </tr>
        <tr>
            <td> <?= $quantity ?> pack </td>
            <td>  <?= $price ?> </td>
        </tr>
    </table>

</body>

<?php require ("DWEBPrelim/includes/footer.php");?>