<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 1: Array Declaration, Initialisation & Traversal [6 marks]
 *
 * @author     [Collins Muchiri]
 * @student    [ENE212-0059/2023]
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       [23/04/2026]
 */

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Indexed Array: Sensor Readings
// ══════════════════════════════════════════════════════════════
// Declare an indexed array $temperatures with 6 float values:
// 36.5, 37.1, 38.4, 36.9, 39.2, 37.8
// 1. Print the array using print_r()
// 2. Access and print the 3rd and 5th elements by index
// 3. Traverse using a for loop — print each value with its index:
//    "Reading [0]: 36.5°C"
// 4. Traverse using foreach — same output format

// TODO: Exercise A — your code here

$temperatures = [36.5, 37.1, 38.4, 36.9, 39.2, 37.8];

// Print array
print_r($temperatures);
echo "<br>";

// Access 3rd and 5th elements
echo "3rd: " . $temperatures[2] . "<br>";
echo "5th: " . $temperatures[4] . "<br>";

// For loop traversal
for ($i = 0; $i < count($temperatures); $i++) {
    echo "Reading [$i]: {$temperatures[$i]}°C<br>";
}

// Foreach traversal
foreach ($temperatures as $index => $value) {
    echo "Reading [$index]: {$value}°C<br>";
}
// ══════════════════════════════════════════════════════════════
// EXERCISE B — Associative Array: Student Record
// ══════════════════════════════════════════════════════════════
// Declare an associative array $student with keys:
// "name", "reg_number", "course", "year", "gpa"
// Use your own details as values.
// 1. Print the full array with print_r()
// 2. Access and print name and gpa individually
// 3. Traverse with foreach (key => value) and print:
//    "name: Jane Wanjiku"
//    "reg_number: SCT212-0001/2024"  etc.

// TODO: Exercise B — your code here

$student = [
    "name" => "Collins Muchiri",
    "reg_number" => "ENE212-0059/2023",
    "course" => "BSc.ECE",
    "year" => "3.2",
    "gpa" => "3.2"
];

// Print full array
print_r($student);
echo "<br>";

// Access specific values
echo "Name: " . $student["name"] . "<br>";
echo "GPA: " . $student["gpa"] . "<br>";

// Traverse and print key-value pairs
foreach ($student as $key => $value) {
    echo "$key : $value<br>";
}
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

$fruits = ["mango", "banana", "avocado"];

echo "Initial count: " . count($fruits) . "<br>";

// Add pawpaw
array_push($fruits, "pawpaw");
print_r($fruits); echo "<br>";
echo "Count: " . count($fruits) . "<br>";

// Add guava
$fruits[] = "guava";
print_r($fruits); echo "<br>";
echo "Count: " . count($fruits) . "<br>";

// Remove last element
$last = array_pop($fruits);
echo "Popped: $last<br>";
echo "Count: " . count($fruits) . "<br>";

// Remove banana
$key = array_search("banana", $fruits);
if ($key !== false) {
    unset($fruits[$key]);
}

print_r($fruits); echo "<br>";
echo "Count: " . count($fruits) . "<br>";

// ══════════════════════════════════════════════════════════════
// EXERCISE D — Nested Array
// ══════════════════════════════════════════════════════════════
// Declare a nested associative array $lab_results with
// at least 3 students, each having: name, cat_total, exam
// Traverse with nested foreach and print a formatted
// result for each student showing name and total marks.

// TODO: Exercise D — your code here
$lab_results = [
    ["name" => "Jane", "cat_total" => 45, "exam" => 45],
    ["name" => "John", "cat_total" => 40, "exam" => 30],
    ["name" => "Mary", "cat_total" => 40, "exam" => 48],
];

foreach ($lab_results as $student) {
    $total = $student["cat_total"] + $student["exam"];
    echo "{$student['name']} | CAT: {$student['cat_total']} | Exam: {$student['exam']} | Total: $total<br>";
}

?>