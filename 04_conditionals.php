<?php
$age = 20;

// if($age>=18){
//     echo 'You are old enough to vote';
// }else{
//     echo 'Sorry you not enogh old';
// }

$t = date("H");

// echo $t;

// if($t< 12){
//     echo 'Good morning!';
// }elseif($t<17){
//     echo 'Good afternoon!';
// }else{
//     echo 'Good evening!';
// }

$posts = ['First post'];

// if(!empty($posts)){
//     echo $posts[0];
// }

// echo !empty($posts) ? $posts[0] : 'No posts';
// $first_post = !empty($posts) ? $posts[0] : 'No posts';

// $first_post = $posts[0] ?? null;
// echo $first_post;

$favcolor = 'red';

switch($favcolor){
    case 'red':
        echo 'Fav color is red';
        break;
    case 'blue':
        echo 'Fav color is blue';
        break;
    default:
        echo 'Fav clor is not red';
}