<?php

/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 1: Array Declaration, Initialisation & Traversal [6 marks]
 *
 * @author     [Seth Almas Wanyonyi]
 * @student    [ENE 212-0222/2023]
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       [Date completed]
 */
?>
// ══════════════════════════════════════════════════════════════
// EXERCISE A — Indexed Array: Sensor Readings
// ══════════════════════════════════════════════════════════════
// Declare an indexed array $temperatures with 6 float values:
// 36.5, 37.1, 38.4, 36.9, 39.2, 37.8
// 1. Print the array using print_r()
// 2. Access and print the 3rd and 5th elements by index
// 3. Traverse using a for loop — print each value with its index:
// "Reading [0]: 36.5°C"
// 4. Traverse using foreach — same output format

// TODO: Exercise A — your code here
<?php
$temperature = [36.5, 37.1, 38.4, 36.9, 39.2, 37.8];
print_r($temperature);
echo " 3rd" . ($temperature[2]) . "<br>";
echo " 5rd" . ($temperature[4]) . "<br>";

for ($i = 0; $i < 6; $i++) {
    echo "Reading[$i] " . ":" . $temperature[$i]  . "°C<br>";
}
foreach ($temp as $temperature => $val) {
    echo "Reading[[$index]:" . $val . "C<br>";
}

?>

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Associative Array: Student Record
// ══════════════════════════════════════════════════════════════
// Declare an associative array $student with keys:
// "name", "reg_number", "course", "year", "gpa"
// Use your own details as values.
// 1. Print the full array with print_r()
// 2. Access and print name and gpa individually
// 3. Traverse with foreach (key => value) and print:
// "name: Jane Wanjiku"
// "reg_number: SCT212-0001/2024" etc.

// TODO: Exercise B — your code here
<?php
$student = [
    "name" => "Seth Almas",
    "reg_number" => "ENE212-0222/2023",
    "course" => "ECE",
    "year" => "3.2",
    "gpa" => "3.06"
];
print_r($student);
echo "<br>";
echo "Name: " . ($student[0]) . "<br>";
echo "GPA: " . ($student[4]) . "<br>";
foreach ($student as $k => $v) {
    echo "$k : $v<br>";
}

?>

// ══════════════════════════════════════════════════════════════
// EXERCISE C — Array Modification
// ══════════════════════════════════════════════════════════════
// Start with: $fruits = ["mango", "banana", "avocado"];
// 1. Add "pawpaw" using array_push()
// 2. Add "guava" using the [] syntax
// 3. Print the array after each addition
// 4. Remove the last element using array_pop() — print result
// 5. Remove "banana" using unset() — print result
// 6. Print count() before and after each modification

// TODO: Exercise C — your code here
<?php
$fruits = ["mango", "banana", "avocado"];
echo "Initial count: " . count($fruits) . "<br>";

array_push($fruits, "pawpaw");
print_r($fruits) . "<br>";
echo "New count: " . count($fruits) . "<br>";

$fruits[] = "guava";
print_r($fruits) . "<br>";
echo "New count: " . count($fruits) . "<br>";

$last = array_pop($fruits);
echo "Popped: " . $last . "|Count: " . count($fruits) . "<br>";

unset($fruits["banana"]);
print_r($fruits);
echo count($fruits) . "<br>";
?>

// ══════════════════════════════════════════════════════════════
// EXERCISE D — Nested Array
// ══════════════════════════════════════════════════════════════
// Declare a nested associative array $lab_results with
// at least 3 students, each having: name, cat_total, exam
// Traverse with nested foreach and print a formatted
// result for each student showing name and total marks.

// TODO: Exercise D — your code here
<?php
$execrise = [
    [
        "name" => "Jane",
        "cat_total" => 45,
        "exam" => 45
    ],
    [
        "name" => "John",
        "cat_total" => 40,
        "exam" => 30
    ],
    [
        "name" => "Jane",
        "cat_total" => 40,
        "exam" => 48
    ],
];

foreach ($execrise  as $val) {
    $total = $val["cat_total"] + $val["exam"];
    echo $val["name"] . " total: " . $total . "<br>";
}

?>