<?php

/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 1: Array Declaration, Initialisation & Traversal [6 marks]
 *
 * @author     David Kimutai
 * @student    ENE212-0062/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23/04/2026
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


$temperatures = [36.5, 37.1, 38.4, 36.9, 39.2, 37.8];


echo "--- 1. Array Structure ---\n";
print_r($temperatures);
echo "\n";


echo "--- 2. Specific Elements ---\n";
echo "3rd element: " . $temperatures[2] . "\n";
echo "5th element: " . $temperatures[4] . "\n\n";


echo "--- 3. For Loop Output ---\n";
for ($i = 0; $i < count($temperatures); $i++) {
    echo "Reading [$i]: " . $temperatures[$i] . "°C\n";
}
echo "\n";


echo "--- 4. Foreach Loop Output ---\n";
foreach ($temperatures as $index => $value) {
    echo "Reading [$index]: " . $value . "°C\n";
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



$student = [
    "name" => "David Kimutai",
    "reg_number" => "ENE212-0062/2023",
    "course" => "ECE",
    "year" => 3,
    "gpa" => 3.8
];


echo "--- 1. Full Student Record ---\n";
print_r($student);
echo "\n";


echo "--- 2. Individual Access ---\n";
echo "Student Name: " . $student['name'] . "\n";
echo "Current GPA: " . $student['gpa'] . "\n\n";


echo "--- 3. Formatted Foreach Output ---\n";
foreach ($student as $key => $value) {
    // Ucwords or ucfirst can be used to make the keys look like titles
    echo $key . ": " . $value . "\n";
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



$fruits = ["mango", "banana", "avocado"];

echo "--- Initial State ---\n";
echo "Count: " . count($fruits) . "\n";
print_r($fruits);
echo "\n";


array_push($fruits, "pawpaw");
echo "--- 1. After array_push('pawpaw') ---\n";
echo "Count: " . count($fruits) . "\n";
print_r($fruits);
echo "\n";


$fruits[] = "guava";
echo "--- 2. After [] syntax ('guava') ---\n";
echo "Count: " . count($fruits) . "\n";
print_r($fruits);
echo "\n";


$removed = array_pop($fruits);
echo "--- 4. After array_pop() ---\n";
echo "Removed element: $removed\n";
echo "Count: " . count($fruits) . "\n";
print_r($fruits);
echo "\n";


unset($fruits[1]);
echo "--- 5. After unset(\$fruits[1]) ---\n";
echo "Count: " . count($fruits) . "\n";
print_r($fruits);



// ══════════════════════════════════════════════════════════════
// EXERCISE D — Nested Array
// ══════════════════════════════════════════════════════════════
// Declare a nested associative array $lab_results with
// at least 3 students, each having: name, cat_total, exam
// Traverse with nested foreach and print a formatted
// result for each student showing name and total marks.



$lab_results = [
    "student1" => [
        "name" => "Brian Otieno",
        "cat_total" => 28,
        "exam" => 55
    ],
    "student2" => [
        "name" => "Sarah Kwamboka",
        "cat_total" => 24,
        "exam" => 62
    ],
    "student3" => [
        "name" => "David Mwangi",
        "cat_total" => 19,
        "exam" => 48
    ]
];

echo "--- Student Lab Results ---\n";

// Traverse with nested foreach
foreach ($lab_results as $student_id => $details) {
    echo "Processing $student_id...\n";

    // Internal variables to track total
    $current_name = "";
    $total_marks = 0;

    foreach ($details as $key => $value) {
        if ($key == "name") {
            $current_name = $value;
        }
        if ($key == "cat_total" || $key == "exam") {
            $total_marks += $value;
        }
    }

    echo "Student: $current_name | Total Marks: $total_marks\n";
    echo "---------------------------\n";
}
