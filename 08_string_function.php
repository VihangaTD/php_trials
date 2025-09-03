<?php

$string = 'Hello World';

//length
echo strlen($string);

//position first occurrence of a substrong in a string
echo strpos($string,'o');

//position first occurrence of a substrong in a string
echo strrpos($string,'o');

//reverse
echo strrev($string);

//lowercase
echo strtolower($string);

//uppercase
echo strtoupper($string);

//uppercase first charcter of each word
echo ucwords($string);

//String replace
echo str_replace('World','Everyone',$string);

//return portion of a string specified by the offset and length
echo substr($string,0,5);
echo substr($string,5);

//starts with
if(str_starts_with($string,'Hello')){
    echo 'Yes';
}

//ends with
if(str_ends_with($string,'ld')){
    echo 'Yes';
}

$string3 = '<h1>Hello</h1>';
echo $string3;

$string2 = '<script>alert(1)</script>';
echo htmlspecialchars($string2);

printf('%s likes to %s','Brad','John');
printf('1+1=%0.2f', 1+1);