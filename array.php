<?php

// $n = 12;
// $students =array(
//     "rahim",
//     "karim",
//     123,
//     "monir"
// );

// echo $students["3"];
// echo count($students);
// var_dump($students);

// $n = count($students);

// for ($i = 0; $i < $n; $i++){
//     echo $students[$i]. "\n";
// };

// for ($i = $n-1; $i >= 0; $i--){
//     echo $students[$i]. "\n";
// };


// *mutable

$n = 12;
$students = [
    "rahim",
    "karim",
    123,
    "monir"
];

$students[2] = "shafik";

// $n = count($students);
// for ($i = 0; $i < $n; $i++) {
//     echo $students[$i] . "\n";
// }

// $student = array_pop($students);
$student = array_shift($students);

// $n = count($students);
// for ($i = 0; $i < $n; $i++) {
//     echo $students[$i] . "\n";
// }

$students[] ="jamal";
array_push($students, "kamal");
array_unshift($students, "sorif");
array_unshift($students, "fatema");

$n = count($students);
for ($i = 0; $i < $n; $i++) {
    echo $students[$i] . "\n";
}
