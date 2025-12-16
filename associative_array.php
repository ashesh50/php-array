<?php

$foods = [
    'vegetables' => 'brinjal, brocolli, carrot, capsicam',
    'fruith' => 'banana, apple, orange',
    'drinks' => 'water, milk',
];

$foods['drinks'] .=", orange juice";

// echo $foods['vegetables'];

// foreach($foods as $key=>$value){
//     echo $key,"=". $value."\n";
// }

// $keys = array_keys($foods);
// print_r($keys);

$keys = array_keys($foods);
for($i=0;$i<count($keys);$i++){
    $key = $keys[$i];
    echo $foods[$key]."\n";
}

$values = array_values($foods);
for($i=0;$i<count($values);$i++){
    $value = $values[$i];
    echo $value."\n";
}

