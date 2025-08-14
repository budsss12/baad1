<?php
$item = "Ballpen";
$quantity = 10;
$PricePerItem = 20;
$discountt = 0.10;
$AmountPaid = 300;

$total = $quantity * $PricePerItem;
$discount = $total * $discountt;
$final_amount = $total - $discount;
$change = $AmountPaid - $final_amount;


echo "<center>
▄▀█ █▀▀ ▀█▀ █ █░█ █ ▀█▀ █▄█   ▀█<br> 
█▀█ █▄▄ ░█░ █ ▀▄▀ █ ░█░ ░█░   █▄<br></center>";

echo "<b>Purchase Summary<br><br></b>";
echo "<b>Item: $item<br></b>";
echo "<b>Quantity: $quantity<br></b>";
echo "<b>Price per item: P$PricePerItem<br></b>";
echo "<b?Total before discount: P$total<br></b>";                       
echo "<b>Discount (10%): P$discount<br>";
echo "<b>Total after discount: P$final_amount<br></b>";
echo "<b>Amount paid: P$AmountPaid<br></b>";
echo "<b>Change: P$change<br></b>";
?>