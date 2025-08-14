<?php

$rate = 550;
$subject1_units = 1;
$subject2_units = 1;
$subject3_units = 1;
$total_units = $subject1_units + $subject2_units + $subject3_units;
$total_tuition = $total_units * $rate;

    if ($total_tuition >= 5000) 
    {
        $discount = $total_tuition * 0.05;
    } 
    elseif ($total_tuition >=8000) 
    {
        $discount = $total_tuition * 0.10;
    }
    elseif ($total_tuition >=10000) 
    {
        $discount = $total_tuition * 0.05;
    }
    else
    {
        $discount = 0;
    }

    $final_tuition = $total_tuition - $discount;
    
    echo "total units: ($total_units)<br>";
    echo "total tuition: ₱{$total_tuition}<br>";
    echo "discount applied: ₱ $discount<br>";
    echo "final tuition to pay: ₱{$final_tuition}<br>";


?>