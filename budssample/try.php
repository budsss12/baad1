<?php
$age = 16;
$gender = "female";


if ($gender == "female") {
    if ($age == 18){
        echo "you are a female Dubutant";
    }
    else{
        echo "You Are Not Debutant";
    }
}
elseif ($gender == "male" ) {
    if($age == 21){
        echo "You Are Male Debutant";
    }
    else {
        echo "You Are Not Debutant";
    }
}
else {
    echo "failed";
}



?>