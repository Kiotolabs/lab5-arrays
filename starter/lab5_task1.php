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
$temperatures = [36.5, 37.1, 38.4, 36.9, 39.2, 37.8];

print_r($temperatures);
echo "3rd element: " . $temperatures[2] . "\n";
echo "5th element: " . $temperatures[4] . "\n";

for($i = 0; $i < count($temperatures); $i++) {
    echo "Reading [" . $i . "]: " . $temperatures[$i] . "°C\n";
}

foreach($temperatures as $index => $temp) {
    echo "Reading [" . $index . "]: " . $temp . "°C\n";
}

// EXERCISE B
$student = [
    "name" => "Kelvin Mwenda Mutwiri",
    "reg_number" => "ENE212-0067/2023",
    "course" => "BSc Electronics",
    "year" => 3,
    "gpa" => 3.7
];

print_r($student);
echo "Name: " . $student['name'] . "\n";
echo "GPA: " . $student['gpa'] . "\n";

foreach($student as $key => $val) {
    echo $key . ": " . $val . "\n";
}

// EXERCISE C
$fruits = ["mango", "banana", "avocado"];

echo "Count before: " . count($fruits) . "\n";
array_push($fruits, "pawpaw");
echo "Count after array_push: " . count($fruits) . "\n";
print_r($fruits);

$fruits[] = "guava";
echo "Count after []: " . count($fruits) . "\n";
print_r($fruits);

$removed = array_pop($fruits);
echo "Removed " . $removed . " using array_pop. Count now: " . count($fruits) . "\n";
print_r($fruits);

$pos = array_search("banana", $fruits);
unset($fruits[$pos]);
echo "Removed banana. Count now: " . count($fruits) . "\n";
print_r($fruits);

// EXERCISE D
$lab_results = [
    ["name" => "John Doe", "cat_total" => 20, "exam" => 50],
    ["name" => "Jane Smith", "cat_total" => 25, "exam" => 60],
    ["name" => "Mike Johnson", "cat_total" => 22, "exam" => 55]
];

foreach($lab_results as $res) {
    $total = $res['cat_total'] + $res['exam'];
    echo "Name: " . $res['name'] . " - Total Marks: " . $total . "\n";
}
?>