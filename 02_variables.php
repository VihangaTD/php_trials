<!-- PHP data types -->

<!-- 
String
Integer
Float
Boolean
Array
Object
NULL
Resource
 -->

<!-- Variables rules  -->

<!-- Variables must be prefixed with $ -->

<?php

$name = 'Brad';
$age = 25;
$has_kids = true;
$cash_on_hand = 20.45;

//echo $name . ' is ' . $age . ' years old';
//echo "$name is $age years old";
//echo "${name} is ${age} years old";

$x = '5'+'5';
// var_dump($x);
//echo 10-5
//echo 10/5
//echo 10*5
//echo 10%5


//const
define('HOST','localhost');
define('DB_NAME','dev_db');

echo HOST;
