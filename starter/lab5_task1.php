<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 1: Array Declaration, Initialisation & Traversal [6 marks]
 *
 * @author     Kelvin Mwenda Mutwiri
 * @student    ENE212-0067/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23 April 2026
 */

// EXERCISE A
echo "<b>EXERCISE A</b><br>";
$temperatures = [36.5, 37.1, 38.4, 36.9, 39.2, 37.8];

echo "<pre>"; print_r($temperatures); echo "</pre>";
echo "3rd element: " . $temperatures[2] . "<br>";
echo "5th element: " . $temperatures[4] . "<br><br>";

for($i = 0; $i < count($temperatures); $i++) {
    echo "Reading [" . $i . "]: " . $temperatures[$i] . "°C<br>";
}
echo "<br>";

foreach($temperatures as $index => $temp) {
    echo "Reading [" . $index . "]: " . $temp . "°C<br>";
}
echo "<br>";

// EXERCISE B
echo "<b>EXERCISE B</b><br>";
$student = [
    "name" => "Kelvin Mwenda Mutwiri",
    "reg_number" => "ENE212-0067/2023",
    "course" => "BSc Electronics",
    "year" => 3,
    "gpa" => 3.7
];

echo "<pre>"; print_r($student); echo "</pre>";
echo "Name: " . $student['name'] . "<br>";
echo "GPA: " . $student['gpa'] . "<br><br>";

foreach($student as $key => $val) {
    echo $key . ": " . $val . "<br>";
}
echo "<br>";

// EXERCISE C
echo "<b>EXERCISE C</b><br>";
$fruits = ["mango", "banana", "avocado"];

echo "Count before: " . count($fruits) . "<br>";
array_push($fruits, "pawpaw");
echo "Count after array_push: " . count($fruits) . "<br>";
echo "<pre>"; print_r($fruits); echo "</pre>";

$fruits[] = "guava";
echo "Count after []: " . count($fruits) . "<br>";
echo "<pre>"; print_r($fruits); echo "</pre>";

$removed = array_pop($fruits);
echo "Removed " . $removed . " using array_pop. Count now: " . count($fruits) . "<br>";
echo "<pre>"; print_r($fruits); echo "</pre>";

$pos = array_search("banana", $fruits);
unset($fruits[$pos]);
echo "Removed banana. Count now: " . count($fruits) . "<br>";
echo "<pre>"; print_r($fruits); echo "</pre>";

// EXERCISE D
echo "<b>EXERCISE D</b><br>";
$lab_results = [
    ["name" => "John Doe", "cat_total" => 20, "exam" => 50],
    ["name" => "Jane Smith", "cat_total" => 25, "exam" => 60],
    ["name" => "Mike Johnson", "cat_total" => 22, "exam" => 55]
];

foreach($lab_results as $res) {
    $total = $res['cat_total'] + $res['exam'];
    echo "Name: " . $res['name'] . " - Total Marks: " . $total . "<br>";
}
echo "<br>";
?>