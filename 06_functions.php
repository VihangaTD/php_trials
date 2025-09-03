<?php
function registerUser($email){
    echo $email . ' registered';
}

// registerUser('Brad');

function sum($n1 =4,$n2= 5){  //<---default value
    return $n1+$n2;
}

$number = sum(); //not a problem because of default values
// echo $number;

$substract = function($n1,$n2){
    return $n1-$n2;
};

// echo $substract(10,5);

//arrow function
$multify = fn($n1,$n2) => $n1*$n2;

echo $multify(9,9);