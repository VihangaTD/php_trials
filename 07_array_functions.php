<?php
$fruits = ['apple','orange','pear'];

//get lenght
// echo count($fruits);

//search array
//var_dump(in_array('apple',$fruits));

//Add to array
$fruits[] = 'grape';
array_push($fruits,'blueberry','stawberry');
array_unshift($fruits,'mango');

//remove from the array
array_pop($fruits);  //remove end
array_shift($fruits);  //remove begining
// unset($fruits[2]);  --> remove index aswell

//split into 2 chunks
// $chunked_array = array_chunk($fruits,3);

// print_r($chunked_array);

//print_r($fruits);

//Merge arrays
$arr1 = [1,2,3];
$arr2 = [4,5,6];

$arr3 = array_merge($arr1,$arr2);
$arr4 = [...$arr1,...$arr2];
   
//print_r($arr4);

//Combined arrays
$a = ['green','red','yellow'];
$b = ['avacado','apple','orange'];

$c = array_combine($a,$b);

// print_r($c);  --> $a as keys

$keys = array_keys($c);
//print_r($keys);

//Flip array
$flipped = array_flip($c);
// print_r($flipped);  --> $b as keys

$numbers  = range(1,20);
// print_r($numbers);

$newNumbers = array_map(function($number){
    return "Number ${number}";
},$numbers);
// print_r($newNumbers);

$lessThan10 = array_filter($numbers,fn($number) => $number <=10);
// print_r($lessThan10);

$sum = array_reduce($numbers,fn($carry,$number) => $carry+$number);
var_dump($sum);