<?php
//simple array
$numbers = [1, 2, 34, 5];
$fruits = array('apple', 'orange', 'pear');

// print_r($numbers);
// echo $fruits[1];

//associate arrays
$nmbs = [
    1 => 'red',
    4 => 'green',
    8 => 'blue'
];

// echo $nmbs[4];

$hex = [
    'red' => '#f00',
    'blue' => '#0f0',
    'green' => '#00f'
];

// echo $hex['red'];

$person = [
    'first_name' => 'Vihanga',
    'last_name' => 'Tharuka',
    'email' => 'vihanga@gmail.com'
];

// echo $person['last_name'];

$people = [
    [
        'first_name' => 'Vihanga',
        'last_name' => 'Tharuka',
        'email' => 'vihanga@gmail.com'
    ],
    [
        'first_name' => 'Vibodha',
        'last_name' => 'Tharuka',
        'email' => 'vih@gmail.com'
    ],
    [
        'first_name' => 'nga',
        'last_name' => 'uka',
        'email' => 'anga@gmail.com'
    ]
];

// echo $people[1]['first_name'];
var_dump(json_encode($people));
